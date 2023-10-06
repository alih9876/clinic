<?php

namespace App\Http\Controllers;

use App\Models\AccountHeader;
use App\Models\Company;
use App\Models\Insurance;
use App\Models\Procedure;
use App\Models\Uom;
use App\Models\procedureCategory;
use App\Models\paid_payment;
use App\Models\HospitalInventory;
use App\Models\ApplicationSetting;
use App\Models\InventoryConsume;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;
use App\Models\PatientAppointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class InvoiceController extends Controller
{

    public function getData(Request $request){
        $id=$request->id;
        // dd( $id);
        // exit;
        if($id == 'Procedures'){
            $html='<option value="">'.__("Select").'</option>';
            // $procedure = Procedure::all();
            $procedure = Procedure::orderBy('name')->get();
            foreach( $procedure as $p){
            $html.='<option value="'.$p->id.'">'.$p->name.'</option>';
            }
            $output = array(
                'html' =>  $html,
                'check'=>$id
            );
            return response()->json($output);
        }
        else{
            $html='<option value="">'.__("Select").'</option>';
            $inventory = HospitalInventory::where('type','Consumable')->orderBy('name')->get();
            foreach( $inventory as $i){
                $html.='<option value="'.$i->id.'">'.$i->name.'</option>';
                }
                $output = array(
                    'html' =>  $html,
                    'check'=>$id
                );
                return response()->json($output);
            // dd($html);
            // exit;
        }

        // dd($id);
        // exit;
    }


    public function getPrice(Request $request){
        $price =0;
        $consume =0;
        $stock=0;
        $available=0;
        $id=$request->id;
        $check=$request->check;
        $check2= 0;
        $uom='';
      
        // dd( $check);
        // exit; 
        if($check == "Inventories"){
            $inventory=HospitalInventory::where('id',$id)->first();
            $inventory_consume = InventoryConsume::where('inventory_id',$id)->get();
            if( $inventory_consume != null){
            foreach ( $inventory_consume as $key2 => $value) {
            $consume += $value->quantity;
            }
            }
            if($inventory != null){
                $stock = $inventory->quantity;
                $available = $stock-$consume;
                if($stock == $consume){
                    $check2 = 1;
                    $price = $inventory->cost;
                    if($inventory->uom != null){
                    $uom = $inventory->uom->name;
                    }
                    else{
                    $uom= '';
                    }
                    // $per = $price.''.$uom;
                }
                else{
                    $check2 = 0;
                    $price = $inventory->cost;
                    if($inventory->uom != null){
                    $uom = $inventory->uom->name;
                    }
                    else{
                    $uom =  '' ;
                    }
                    // $per = $price.''.$uom;
                }
              
            }
        }
        else if($check == "Procedures"){
          
            $procedure=Procedure::where('id',$id)->first();
         
            if($procedure != null){
                $price = $procedure->price;
                $uom = $procedure->uom->name;
                // $per = $price.''.$uom;
            }
        }
     

        $output = array(
            'price' =>  $price,
            'check' => $check2,
            'stock' => $stock,
            'consume' => $consume,
            // 'per' => $per,
            'uom' => $uom,
            'available' => $available
        );
        return response()->json($output);

       
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasRole('Patient'))
            $patients = User::role('Patient')->where('id', auth()->id())->where('status', '1')->get(['id', 'name']);
        else
            $patients = User::role('Patient')->where('status', '1')->get(['id', 'name']);
        
        $invoices = $this->filter($request)->paginate(10);
        return view('invoices.index', compact('invoices', 'patients'));
    }


    public function myindex(Request $request, $id)
    {
    //   dd($id);
        if (auth()->user()->hasRole('Patient'))
            $patients = User::role('Patient')->where('id', auth()->id())->where('status', '1')->get(['id', 'name']);
        else
            $patients = User::role('Patient')->where('status', '1')->get(['id', 'name']);
            $invoices = Invoice::where('appointment_id', $id)->get();
            $appointment = PatientAppointment::all();
            // dd($invoices);
        // $invoices = $this->filter($request)->paginate(10);
        return view('invoices.index', compact('invoices', 'patients','appointment'));
    }

    /**
     * Filter function
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    private function filter(Request $request)
    {
        $query = Invoice::where('company_id', session('company_id'));

        if (auth()->user()->hasRole('Patient'))
            $query->where('user_id', auth()->id());
        elseif ($request->user_id)
            $query->where('user_id', $request->user_id);

        if ($request->invoice_date)
            $query->where('invoice_date', $request->invoice_date);

        return $query;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $accountHeaders = AccountHeader::where('type', 'Debit')->where('status', '1')->get();
        $insurances = Insurance::where('status', '1')->get();
        $doctors = User::role('Doctor')->where('status', '1')->orderBy('name')->get(['id', 'name']);
        $procedures = Procedure::orderBy('name')->get();
        $id = null;
        $appointment = PatientAppointment::all();
        $da = ApplicationSetting::where('id',1)->first();
        if($da->card_payment_tax){
        $card_tax = $da->card_payment_tax;
        }
        else{
            $card_tax = 0;  
        }

        $uoms = Uom::all();
        $procedure_categories = procedureCategory::all();

        $patients = User::role('Patient')->where('company_id', session('company_id'))->orderBy('name')->get(['id', 'name']);
        return view('invoices.create', compact('card_tax','accountHeaders','uoms','procedure_categories', 'insurances', 'patients','procedures','doctors','appointment','id'));
    }

    public function mycreate(Request $request , $id)
    {
        // dd($id);
        $accountHeaders = AccountHeader::where('type', 'Debit')->where('status', '1')->get();
        $insurances = Insurance::where('status', '1')->get();
        $doctors = User::role('Doctor')->where('status', '1')->orderBy('name')->get(['id', 'name']);
        
        $appointment = PatientAppointment::all();
        $patients = User::role('Patient')->where('company_id', session('company_id'))->orderBy('name')->get(['id', 'name']);
        return view('invoices.create', compact('accountHeaders', 'insurances', 'patients','doctors','appointment','id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(Invoice $invoice)
    {
        if (auth()->user()->hasRole('Patient') && auth()->id() != $invoice->user_id)
            return redirect()->route('dashboard');
        
        $company = Company::find($invoice->company_id);
        $data = ApplicationSetting::where('id',1)->first();
        $gst_tax = $data->gst_tax;
        $company->setSettings();
        return view('invoices.show', compact('company', 'invoice','data','gst_tax'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit(Invoice $invoice)
    {
        $invoice_count=0;
        $invoice_id = $invoice->id;
        $inventory_consumes=InventoryConsume::where('invoice_id',$invoice_id)->get();
        if( $inventory_consumes != null){
        foreach ( $inventory_consumes as $key => $consume) {
            $consume_del=$consume->quantity;
            $current_inventory = HospitalInventory::where('id',$consume->inventory_id)->first();
            $used = (int)$current_inventory->quantity_consumed;
            $left = (int)$current_inventory->quantity_available;
            $new_used = $used - $consume_del;
            $new_left = $left + $consume_del;
            $array=[
            'id' => $consume->inventory_id,
            'quantity_consumed' => $new_used,
            'quantity_available' => $new_left,
            ]; 
            $current_inventory->update($array);
            $consume->delete();
          
        }
    }
      
        // $inventories = HospitalInventory::all();
        $inventories = HospitalInventory::orderBy('name')->get();
        $invoice_items = InvoiceItem::where('invoice_id',$invoice_id)->get();

     
        if(!$invoice_items->isEmpty()){
            $invoice_count=count($invoice_items)-1;
            }
            else{
            $invoice_count=count($invoice_items);
            }
      
        $accountHeaders = AccountHeader::where('type', 'Debit')->where('status', '1')->get();
        $insurances = Insurance::where('status', '1')->get();
        // $procedures = Procedure::all();
        $procedures = Procedure::orderBy('name')->get();
        $doctors = User::role('Doctor')->where('status', '1')->orderBy('name')->get(['id', 'name']);
        $patients = User::role('Patient')->where('company_id', session('company_id'))->orderBy('name')->get(['id', 'name']);
        // $patients = User::role('Patient')->where('company_id', session('company_id'))->where('status', '1')->get(['id', 'name']);
        return view('invoices.edit', compact('invoice_count','inventories','procedures','accountHeaders', 'insurances', 'invoice', 'patients','doctors'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Invoice $invoice)
    {
        $this->validation($request);

        $invoice->invoiceItems()->delete();
        $this->storeInvoice($request, $invoice);

        return redirect()->route('invoices.index')->with('success', trans('Invoice Updated Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->invoiceItems()->delete();
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', trans('Invoice Removed Successfully'));
    }

    /**
     * Stores invoce data
     *
     * @param Request $request
     * @param Invoice $invoice
     * @return void
     */

    public function store(Request $request)
    {
        $this->validation($request);
      $check= 0;
    //   $invoic_id = 0;
        DB::transaction(function () use ($request) {
            $invoice = Invoice::create([
                'company_id' => session('company_id'),
                'user_id' => (int)$request->user_id,
                'doctor_id' => (int)$request->doctor_id,
                'invoice_date' => Carbon::parse($request->invoice_date)
            ]);
        //   $invoic_id = $invoice->id;
           $this->storeInvoice($request,$invoice);
        //    dd($invoic_id);
        });
       
        $invoice=Invoice::all()->last();
        // dd($invoice);
        return redirect()->route('invoices.show',$invoice)->with('success', trans('Invoice Added Successfully'));
        // return redirect()->route('invoices.index')->with('success', trans('Invoice Added Successfully'));
     
      
       
    }


    private function storeInvoice(Request $request,Invoice $invoice)
    {
    
   
      
        DB::transaction(function () use ($request,$invoice) {
            $invoiceItems = [];
            $inventories = [];
            $total = 0;
            $available = 0;
          
            $payment_mode = $request->payment_mode;
            foreach ($request->account_name as $key => $value) {
                if($value == "Procedures"){
                    // $invoice = Invoice::create([
                    //     'company_id' => session('company_id'),
                    //     'user_id' => (int)$request->user_id,
                    //     'invoice_type' => "Procedure",
                    //     'doctor_id' => (int)$request->doctor_id,
                    //     'invoice_date' => Carbon::parse($request->invoice_date)
                    // ]);
                $itemTotal = round(($request->quantity[$key] * $request->price[$key]), 2);
            $idd= $request->procedure_id[$key];
       
            // dd( $payment_mode);
             $doctor_share = Procedure::where('id', $idd)->first();
             $da = ApplicationSetting::where('id',1)->first();
             $gst_tax = $da->gst_tax;
         
             $temp = $gst_tax/100;
        
             if($itemTotal &&  $gst_tax){
             $payment_price = $itemTotal;
             $gst_price = $temp*$payment_price;
             $total_minus_gst = $payment_price-$gst_price;
             }
             else{
             $gst_price = 0;  
             $total_minus_gst = 0;
             }
             if($payment_mode == "Card"){
                $card_tax = $da->card_payment_tax;
                $temp_card = $card_tax/100;
                if($itemTotal &&  $card_tax){
                    $payment_price = $itemTotal;
                    $card_price = $temp_card*$payment_price;
                    $total_plus_card = $payment_price+$card_price;
                }
                else{
                    $card_price = Null;  
                    $total_plus_card = Null; 
                    $card_tax = Null;  
                }
             }
             else{
                $card_price = Null;  
                $total_plus_card = Null; 
                $card_tax = Null;  
             }

            //  dd($doctor_share->doctor_share);
                $invoiceItems = [
                    'company_id' => session('company_id'),
                    'invoice_id' => $invoice->id,
                    'account_name' => 'None',
                    'invoice_type' => $request->account_name[$key],
                    'procedure_id' => $request->procedure_id[$key],
                    'doctor_share' => $doctor_share->doctor_share,
                    'account_type' => 'Debit',
                    'gst_tax' => $gst_tax,
                    'gst_price' => $gst_price,
                    'total_minus_gst' => $total_minus_gst,
                    'card_tax' => $card_tax,
                    'card_tax_payment' => $card_price,
                    'total_plus_card' => $total_plus_card,
                    'quantity' => round($request->quantity[$key], 2),
                    'price' => round($request->price[$key], 2),
                    'total' => round($itemTotal, 2),
                    'created_at' => now(),
                    'updated_at' => now()
                ];

                $total += $itemTotal;
              
          
            InvoiceItem::insert($invoiceItems);

        
            $grandTotal = round($total, 2);
            $totalDiscount = round($request->total_discount, 2);
            if ($request->discount_percentage > 0)
                $totalDiscount = ($request->discount_percentage / 100) * $total;
            $grandTotal -= round($totalDiscount, 2);

            if($grandTotal &&  $gst_tax){
                $payment_price = $grandTotal;
                $gst_price = $temp*$payment_price;
                $total_minus_gst = $payment_price-$gst_price;
                }
                else{
                $gst_price = 0;  
                $total_minus_gst = 0;
            }

            if($grandTotal &&  $card_tax){
                $payment_price = $grandTotal;
                $card_price = $temp_card*$payment_price;
                $total_plus_card = $payment_price+$card_price;
                }
                else{
                    $card_price = Null;  
                    $total_plus_card = Null; 
                    $card_tax = Null;  
            }

            // $totalVat = round($request->total_vat, 2);
            // if ($request->vat_percentage > 0)
            //     $totalVat = ($request->vat_percentage / 100) * $grandTotal;
            // $grandTotal += round($totalVat, 2);
// dd($gst_price);

            $invoice->update([
                'doctor_id' => $request->doctor_id,
                'appointment_id' => $request->appointment_id,
                'gst_tax' => $gst_tax,
                'gst_price' => $gst_price,
                'payment_mode' => $payment_mode,
                'total_minus_gst' => $total_minus_gst,
                'card_tax' => $card_tax,
                'card_tax_payment' => $card_price,
                'total_plus_card' => $total_plus_card,
                'total' => round($total, 2),
                'discount_percentage' => round($request->discount_percentage, 2),
                'total_discount' => round($totalDiscount, 2),
                // 'vat_percentage' => round($request->vat_percentage, 2),
                // 'total_vat' => round($totalVat, 2),
                'grand_total' => round($grandTotal, 2),
                'paid' => round($request->paid, 2),
                'due' => round(($grandTotal - $request->paid), 2)
            ]);
          
        }
        else if($value == "Inventories"){
            $stock = 0;
            $old=0;
            $old2=0;
            $available=0;
          
            // dd($request->check_consume[$key]);
            // exit;
          $inventoryconsume= InventoryConsume::where('inventory_id',$request->in_id[$key])->first();
          $inventorystock= HospitalInVentory::where('id',$request->in_id[$key])->first();
          if($inventorystock != null){
            $stock = $inventorystock->quantity;
          }
    
          if($inventoryconsume == null){
          
            if($stock >= (int)$request->quantity[$key]){
                // dd( (int)$request->quantity[$key]);
                // exit;
                // $invoice = Invoice::create([
                //     'company_id' => session('company_id'),
                //     'user_id' => (int)$request->user_id,
                //     'invoice_type' => "Inventory",
                //     'doctor_id' => (int)$request->doctor_id,
                //     'invoice_date' => Carbon::parse($request->invoice_date)
                // ]);
            $itemTotal = round(($request->quantity[$key] * $request->price[$key]), 2);

            $da = ApplicationSetting::where('id',1)->first();
            $gst_tax = $da->gst_tax;
        
            $temp = $gst_tax/100;
       
            if($itemTotal &&  $gst_tax){
            $payment_price = $itemTotal;
            $gst_price = $temp*$payment_price;
            $total_minus_gst = $payment_price-$gst_price;
            }
            else{
            $gst_price = 0;  
            $total_minus_gst = 0;
            }
            if($payment_mode == "Card"){
               $card_tax = $da->card_payment_tax;
               $temp_card = $card_tax/100;
               if($itemTotal &&  $card_tax){
                   $payment_price = $itemTotal;
                   $card_price = $temp_card*$payment_price;
                   $total_plus_card = $payment_price+$card_price;
               }
               else{
                $card_price = Null;  
                $total_plus_card = Null; 
                $card_tax = Null;  
               }
            }
            else{
                $card_price = Null;  
                $total_plus_card = Null; 
                $card_tax = Null;  
             }

         $inventories = [
             'user_id' =>auth()->user()->id,
            'invoice_id' => $invoice->id,
            'patient_id' => (int)$request->user_id,
            'inventory_id' => $request->in_id[$key],
            'quantity' => $request->quantity[$key],
            'price' => $request->price[$key],
            'total' => $itemTotal,
            'created_at' => now(),
            'updated_at' => now()
        ];
       
        $total += $itemTotal;

        $invoiceItems2 = [
            'company_id' => session('company_id'),
            'invoice_id' => $invoice->id,
            'account_name' => 'None',
            'invoice_type' => $request->account_name[$key],
            'inventory_id' => $request->in_id[$key],
            'account_type' => 'Debit',
            'gst_tax' => $gst_tax,
            'gst_price' => $gst_price,
            'total_minus_gst' => $total_minus_gst,
            'card_tax' => $card_tax,
            'card_tax_payment' => $card_price,
            'total_plus_card' => $total_plus_card,
            'doctor_share' => $doctor_share->doctor_share,
            'quantity' => round($request->quantity[$key], 2),
            'price' => round($request->price[$key], 2),
            'total' => round($itemTotal, 2),
            'created_at' => now(),
            'updated_at' => now()
        ];

        InvoiceItem::insert($invoiceItems2);
     
        InventoryConsume::insert($inventories); 

        $hospital_inventories = HospitalInventory::where('id',$request->in_id[$key])->first();
        $hospital_consumes = InventoryConsume::where('inventory_id',$request->in_id[$key])->get();
    
     
        if($hospital_consumes != null){

            foreach ($hospital_consumes as $key => $value) {
               $old +=$value->quantity;
            }
         
        }
        if( $hospital_inventories != null){
            $stock= $hospital_inventories->quantity;
            $available = $stock - $old;

            $array=[
                'quantity_consumed' => $old,
                'quantity_available' => $available,
            ];

          
        $hospital_inventories->update($array);
        }

       
      

        $grandTotal = round($total, 2);
        $totalDiscount = round($request->total_discount, 2);
        if ($request->discount_percentage > 0)
            $totalDiscount = ($request->discount_percentage / 100) * $total;
        $grandTotal -= round($totalDiscount, 2);

        if($grandTotal &&  $gst_tax){
            $payment_price = $grandTotal;
            $gst_price = $temp*$payment_price;
            $total_minus_gst = $payment_price-$gst_price;
            }
            else{
            $gst_price = 0;  
            $total_minus_gst = 0;
        }

        if($grandTotal &&  $card_tax){
            $payment_price = $grandTotal;
            $card_price = $temp_card*$payment_price;
            $total_plus_card = $payment_price+$card_price;
            }
            else{
                $card_price = Null;  
                $total_plus_card = Null; 
                $card_tax = Null;  
        }
        // $totalVat = round($request->total_vat, 2);
        // if ($request->vat_percentage > 0)
        //     $totalVat = ($request->vat_percentage / 100) * $grandTotal;
        // $grandTotal += round($totalVat, 2);

        $invoice->update([
            'doctor_id' => $request->doctor_id,
            'total' => round($total, 2),
            'appointment_id' => $request->appointment_id,
            'discount_percentage' => round($request->discount_percentage, 2),
            'total_discount' => round($totalDiscount, 2),
            'gst_tax' => $gst_tax,
            'gst_price' => $gst_price,
            'payment_mode' => $payment_mode,
            'total_minus_gst' => $total_minus_gst,
            'card_tax' => $card_tax,
            'card_tax_payment' => $card_price,
            'total_plus_card' => $total_plus_card,
            // 'vat_percentage' => round($request->vat_percentage, 2),
            // 'total_vat' => round($totalVat, 2),
            'grand_total' => round($grandTotal, 2),
            'paid' => round($request->paid, 2),
            'due' => round(($grandTotal - $request->paid), 2)
        ]);

     }
    //  else{
    // // return redirect()->route('invoices.index')->with('error', trans('Consumes exceeds stocks of inventory'));
    //     return redirect()->back()->withError('Consumes exceeds stocks of some inventories');
    //  }
    }
    else if($inventoryconsume != null){
      
        $old_consume =0;
        $itemTotal = round(($request->quantity[$key] * $request->price[$key]), 2);
        $inventory_consume = InventoryConsume::where('inventory_id',(int)$request->in_id[$key])->get();
        // $inventory_consume = InventoryConsume::find((int)$request->in_id[$key]);
        foreach ( $inventory_consume as $key2 => $value) {
        $old_consume += $value->quantity;
        }
       
        $total_consumes= $old_consume + $request->quantity[$key];
        // $old_price= $inventory_consume->price;
        // $old_total= $inventory_consume->total;
        // $total_price= $old_price + $request->price[$key];
        // $grand_total= $old_total + $itemTotal;
        // $grand_total= $old_total *  $total_consumes;
        if($stock >= $total_consumes){
          
           

            // $invoice = Invoice::create([
            //     'company_id' => session('company_id'),
            //     'user_id' => (int)$request->user_id,
            //     'invoice_type' => "Inventory",
            //     'doctor_id' => (int)$request->doctor_id,
            //     'invoice_date' => Carbon::parse($request->invoice_date)
            // ]);
            $in_data = [
                'user_id' =>auth()->user()->id,
               'invoice_id' => $invoice->id,
               'patient_id' => (int)$request->user_id,
               'inventory_id' => $request->in_id[$key],
               'quantity' =>$request->quantity[$key],
               'price' => $request->price[$key],
               'total' => $itemTotal,
               'created_at' => now(),
               'updated_at' => now()
           ];

           $da = ApplicationSetting::where('id',1)->first();
           $gst_tax = $da->gst_tax;
       
           $temp = $gst_tax/100;
      
           if($itemTotal &&  $gst_tax){
           $payment_price = $itemTotal;
           $gst_price = $temp*$payment_price;
           $total_minus_gst = $payment_price-$gst_price;
           }
           else{
           $gst_price = 0;  
           $total_minus_gst = 0;
           }
           if($payment_mode == "Card"){
              $card_tax = $da->card_payment_tax;
              $temp_card = $card_tax/100;
              if($itemTotal &&  $card_tax){
                  $payment_price = $itemTotal;
                  $card_price = $temp_card*$payment_price;
                  $total_plus_card = $payment_price+$card_price;
              }
              else{
                $card_price = Null;  
                $total_plus_card = Null; 
                $card_tax = Null;  
              }
           }
           else{
            $card_price = Null;  
            $total_plus_card = Null; 
            $card_tax = Null;  
         }

           $invoiceItems3 = [
            'company_id' => session('company_id'),
            'invoice_id' => $invoice->id,
            'account_name' => 'None',
            'invoice_type' => $request->account_name[$key],
            'inventory_id' => $request->in_id[$key],
            'account_type' => 'Debit',
            'gst_tax' => $gst_tax,
            'gst_price' => $gst_price,
            'total_minus_gst' => $total_minus_gst,
            'card_tax' => $card_tax,
            'card_tax_payment' => $card_price,
            'total_plus_card' => $total_plus_card,
            // 'doctor_share' => $doctor_share->doctor_share,
            'quantity' => round($request->quantity[$key], 2),
            'price' => round($request->price[$key], 2),
            'total' => round($itemTotal, 2),
            'created_at' => now(),
            'updated_at' => now()
        ];

        InvoiceItem::insert($invoiceItems3);
        //    dd(  $grand_total);
        //    exit;
        InventoryConsume::insert( $in_data); 

        $total += $itemTotal;
        
        $hospital_inventories = HospitalInventory::where('id',$request->in_id[$key])->first();
        $hospital_consumes = InventoryConsume::where('inventory_id',$request->in_id[$key])->get();
        if($hospital_consumes != null){
            foreach ($hospital_consumes as $key => $value) {
               $old2 +=$value->quantity;
            }
        }
        if( $hospital_inventories != null){
            $stock= $hospital_inventories->quantity;
            $available = $stock - $old2;

            $array=[
                'quantity_consumed' => $old2,
                'quantity_available' => $available,
            ];

        $hospital_inventories->update($array);
        }
      
      

        $grandTotal = round($total, 2);
        $totalDiscount = round($request->total_discount, 2);
        if ($request->discount_percentage > 0)
            $totalDiscount = ($request->discount_percentage / 100) * $total;
        $grandTotal -= round($totalDiscount, 2);


        if($grandTotal &&  $gst_tax){
            $payment_price = $grandTotal;
            $gst_price = $temp*$payment_price;
            $total_minus_gst = $payment_price-$gst_price;
            }
            else{
            $gst_price = 0;  
            $total_minus_gst = 0;
        }

        if($grandTotal &&  $card_tax){
            $payment_price = $grandTotal;
            $card_price = $temp_card*$payment_price;
            $total_plus_card = $payment_price+$card_price;
            }
            else{
                $card_price = Null;  
                $total_plus_card = Null; 
                $card_tax = Null;  
        }

        // $totalVat = round($request->total_vat, 2);
        // if ($request->vat_percentage > 0)
        //     $totalVat = ($request->vat_percentage / 100) * $grandTotal;
        // $grandTotal += round($totalVat, 2);

        $invoice->update([
            'doctor_id' => $request->doctor_id,
            'total' => round($total, 2),
            'appointment_id' => $request->appointment_id,
            'discount_percentage' => round($request->discount_percentage, 2),
            'total_discount' => round($totalDiscount, 2),
            'gst_tax' => $gst_tax,
            'gst_price' => $gst_price,
            'payment_mode' => $payment_mode,
            'total_minus_gst' => $total_minus_gst,
            'card_tax' => $card_tax,
            'card_tax_payment' => $card_price,
            'total_plus_card' => $total_plus_card,
            // 'vat_percentage' => round($request->vat_percentage, 2),
            // 'total_vat' => round($totalVat, 2),
            'grand_total' => round($grandTotal, 2),
            'paid' => round($request->paid, 2),
            'due' => round(($grandTotal - $request->paid), 2)
        ]);
        }
        // else{
          
        //     // return redirect()->route('invoices.index')->with('error', trans('Consumes exceeds stocks of inventory'));
        //     return redirect()->back()->withError('Consumes exceeds stocks of inventories');
        //     // return redirect()->route('invoices.index')->with('success', trans('Invoice Added Successfully'));
        // }
    }
        }
        }
   
      if($invoice->id != null){
        if($grandTotal - $request->paid == 0 || $grandTotal - $request->paid == '0'){
            $status = '1';
        }
        else{
            $status = '0';
        }
        $status = 0;
        // $da = ApplicationSetting::where('id',1)->first();
        // $gst_tax = $da->gst_tax;
        // $temp = $gst_tax/100;
        // if($grandTotal &&  $gst_tax){
        // $payment_price = $grandTotal;
        // $gst_price = $temp*$payment_price;
        // $total_minus_gst = $payment_price-$gst_price;
        // }
        // else{
        // $gst_price = 0; 
        // $total_minus_gst = 0; 
        // }


        // if($payment_mode == "Card"){
        //     $card_tax = $da->card_payment_tax;
        //     $temp_card = $card_tax/100;
        //     if($itemTotal &&  $card_tax){
        //         $payment_price = $itemTotal;
        //         $card_price = $temp_card*$payment_price;
        //         $total_plus_card = $payment_price+$card_price;
        //     }
        //     else{
        //         $card_price = Null;  
        //         $total_plus_card = Null; 
        //         $card_tax = Null;  
        //     }
        //  }
        //  else{
        //     $card_price = Null;  
        //     $total_plus_card = Null; 
        //     $card_tax = Null;  
        //  }

        $paid_data = [
            'user_id' => (int)$request->user_id,
           'doctor_id' => $request->doctor_id,
           'invoice_id' => $invoice->id,
           'appointment_id' => 0,
           'payment' => $grandTotal,
           'collected_by' => auth()->user()->id,
           'paid' =>$request->paid,
           'gst_tax' =>$gst_tax,
           'gst_price' =>$gst_price,
           'total_minus_gst' =>$total_minus_gst,
           'card_tax' =>$card_tax,
           'card_tax_payment' =>$card_price,
           'total_plus_card' =>$total_plus_card,
        //    'paid' => 0,
           'unpaid' =>$grandTotal - $request->paid,
           'status' => $status,
           'date' => Carbon::parse($request->invoice_date),
           'created_at' => now(),
           'updated_at' => now()
       ];
       paid_payment::insert($paid_data);
    //    return $invoice->id;
      }
     
        });
    }

    /**
     * Validation function
     *
     * @param Request $request
     * @return void
     */
    private function validation(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'insurance_id' => ['nullable', 'integer', 'exists:insurances,id'],
            'invoice_date' => ['required', 'date'],
            'doctor_id' => ['required', 'integer'],
            'vat_percentage' => ['required', 'numeric'],
            'total_vat' => ['required', 'numeric'],
            'discount_percentage' => ['required', 'numeric'],
            'total_discount' => ['required', 'numeric'],
            'paid' => ['required', 'numeric'],
            'account_name' => ['required', 'array'],
            // 'description' => ['required', 'array'],
            
            'quantity' => ['required', 'array'],
            'price' => ['required', 'array']
        ]);
    }
}
