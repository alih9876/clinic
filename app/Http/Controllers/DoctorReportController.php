<?php

namespace App\Http\Controllers;
use App\Models\ApplicationSetting;
use Illuminate\Http\Request;
use App\Models\DoctorDetail;
use App\Models\PatientAppointment;
use App\Models\paid_payment;
use App\Models\Invoice;
use App\Exports\ReportExport;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Company;
use App\Models\User;

use Carbon\Carbon;
use DB;
use App\Models\Currency;
use Maatwebsite\Excel\Facades\Excel;

class DoctorReportController extends Controller
{
   

    public function index(Request $request)
    {
        $doctors = User::role('Doctor')->where('status', '1')->get(['id', 'name']);
        $doctor_name = null;
        $new_date_to_filter = null;
        $new_date_from_filter = null;
        $currency = Currency::where('enabled',1)->first();
        $date_from = Carbon::parse($request->date_from)
        ->toDateTimeString();
        $date_to = Carbon::parse($request->date_to)
        ->toDateTimeString();
        if($request->date_from != null)
        $new_date_from =  date('Y-m-d', strtotime($request->date_from));
        else{
        $new_date_from = date('Y-m-1');
        $new_date_from_filter = Carbon::parse($new_date_from)
        ->toDateTimeString();
        }

        if($request->date_to != null)
        $new_date_to =  date('Y-m-d', strtotime($request->date_to));
        else{
        $new_date_to = date('Y-m-d');
        $new_date_to_filter = Carbon::parse($new_date_to)
        ->toDateTimeString();
        }

        // dd(  $new_date_to);
        // exit;
        $company = Company::find(1);
        if($company != null)
        $company->setSettings();

        $data = ApplicationSetting::where('id',1)->first();
        $doctor_id = $request->doctor_id;
      
        if(isset($doctor_id)) {
           
            
            $user = User::where('id',$doctor_id)->first();
           
            $doctor_name = $user->name;

            $docs =  paid_payment::where('invoice_id', null)
            ->join('patient_appointments', 'patient_appointments.id', '=', 'paid_payments.appointment_id')
            ->whereBetween('date',[$new_date_from, $new_date_to])
            ->where('paid_payments.doctor_id', $doctor_id)
            ->select('paid_payments.*','patient_appointments.*')
            ->selectRaw('sum(paid_payments.payment) as sum')
            ->selectRaw('sum(paid_payments.paid) as paid')
            ->selectRaw('sum(paid_payments.unpaid) as unpaid')
            ->selectRaw('COUNT(paid_payments.doctor_id) as total')
            ->groupBy('paid_payments.doctor_id')
            ->groupBy('patient_appointments.doctor_share')
            ->get();

            // dd( $docs);
            $sum=0;
            $share=0;
            $paid=0;
            $total=0;
            $unpaid=0;
            $gstprice = 0;
            $gsttotal = 0;
            $gsttax = 0;
            $doc_id=0;
            $doctor_name='';
            if(!$docs->isEmpty()){
             
                     foreach($docs as $item ){
                         $id[] = $item->doctor_id;
                //   $id = $item->doctor_id;
                     }
                     $id=array_unique($id);
            
                    //  dd($id);
            
                     foreach($id as $i ){
                        foreach($docs as $item ){
                            
                  if($item->doctor_id==$i){
                    $sum += $item->sum;
                    $doc_id = $item->doctor_id;
                    $gsttax = $item->gst_tax;
                    $doctor_name = $item->doctor->name;
                    $paid += $item->paid;
                    $total += $item->total;
                    $unpaid += $item->unpaid;
                    // $gstprice += isset($item->appointment_ids) ? $item->appointment_ids->GstPrice:0;
                    // $gsttotal += isset($item->appointment_ids) ? $item->appointment_ids->GstTotal:0;

                    $gstprice += isset($item->gst_price) ? $item->gst_price:0;
                    $gsttotal += isset($item->total_minus_gst) ? $item->total_minus_gst:0;
                //   $share += ($item->doc_share->doctor_share /100 ) * $item->sum;
                //   $share += ($item->doc_share->doctor_share /100 ) * $item->appointment_ids->GstTotal;
                  $share += ($item->doc_share->doctor_share /100 ) * $item->total_minus_gst;
                
                }
                 }
                // $temp =$id;
                $appoint[] = [
                    'doctor_id' => $doc_id,
                    'doctor_name' => $doctor_name,
                    'total' => $total,
                    'sum' => $sum,
                    'gstprice' => $gstprice,
                    'gsttax' => $gsttax,
                    'gsttotal' => $gsttotal,
                    'paid' => $paid,
                    'unpaid' => $unpaid,
                    'doctor_share' => $share,
                    
                    ];
            $sum=0;
            $share =0;
            $paid=0;
            $doc_id=0;
            $total=0;
            $unpaid=0;
            $gstprice = 0;
            $gsttotal = 0;
            $doctor_name='';
                     }

                    }
                    else{
                        $appoint=[];
                    }
                    // dd("3");
$invoices =  paid_payment::where('paid_payments.appointment_id', 0)
->where('invoice_items.inventory_id', null)
// ->join('invoices', 'invoices.id', '=', 'paid_payments.invoice_id')
->join('invoice_items', 'invoice_items.invoice_id', '=', 'paid_payments.invoice_id')
->whereBetween('date', [$new_date_from, $new_date_to])
// ->where('invoice_items.inventory_id', null)
->where('paid_payments.doctor_id', $doctor_id)
->select('paid_payments.*','invoice_items.*')
->selectRaw('sum(invoice_items.total) as sum')
// ->selectRaw('sum(paid_payments.paid) as paid')
->selectRaw('sum(paid_payments.unpaid) as unpaid')
->selectRaw('COUNT(paid_payments.doctor_id) as total')
->groupBy('paid_payments.doctor_id')
->groupBy('paid_payments.invoice_id')
->groupBy('invoice_items.doctor_share')
// ->groupBy('invoice_items.invoice_id')
->get();

// dd($invoices);

$sum=0;
$share=0;
$paid=0;
$total=0;
$unpaid=0;
$gstprice=0;
$gsttotal=0;
$gsttax=0;
$doc_id=0;
$doctor_name='';
        if(!$invoices->isEmpty()){
         foreach($invoices as $item ){
             $id_invoice[] = $item->doctor_id;
    //   $id = $item->doctor_id;
         }
         $id_invoice=array_unique($id_invoice);

         foreach($invoices as $item ){
            $invoice_ids[] = $item->invoice_id;
   
        }
        $invoice_ids=array_unique($invoice_ids);
         

        //  dd($invoice_ids);
         foreach($id_invoice as $i ){
            foreach($invoice_ids as $in ){
            foreach($invoices as $item ){
                
      if($item->doctor_id==$i && $item->invoice_id==$in){
        // if($item->invoice_id == $in){
        $sum += $item->sum;
        $doc_id = $item->doctor_id;
        $gsttax = $item->gst_tax;
        $doctor_name = $item->doctor->name;
        $paid += $item->paid;
        $total += $item->total;
        $unpaid += $item->unpaid;
        // $gstprice += isset($item->invoice) ? $item->invoice->GstPrice:0;
        // $gsttotal += isset($item->invoice) ? $item->invoice->GstTotal:0;

        $gstprice += isset($item->gst_price) ? $item->gst_price:0;
        $gsttotal += isset($item->total_minus_gst) ? $item->total_minus_gst:0;
    //   $share += ($item->doctor_share /100 ) * $item->sum;
    //   $share += ($item->doctor_share /100 ) * $item->invoice->GstTotal;
      $share += ($item->doctor_share /100 ) * $item->total_minus_gst;
    
    // }
}
            }
     }
    
    // $temp =$id;
    $all_invoices[] = [
        'doctor_id' => $doc_id,
        'doctor_name' => $doctor_name,
        'total' => $total,
        'sum' => $sum,
        'gstprice' => $gstprice,
        'gsttotal' => $gsttotal,
        'gsttax' => $gsttax,
        'paid' => $paid,
        'unpaid' => $unpaid,
        'doctor_share' => $share,
        
        ];

      
$sum=0;
$share =0;
$paid=0;
$doc_id=0;
$gstprice=0;
$gsttotal=0;
$gsttax=0;
$total=0;
$unpaid=0;
$doctor_name='';
         }

        }else{
            $all_invoices=[];  
        }

        // $invoices =  paid_payment::groupBy('doctor_id')
        // ->whereBetween('date', [$new_date_from, $new_date_to])
        // ->where('appointment_id', 0)
        // ->where('doctor_id', $doctor_id)
        // ->select('invoice_id','payment')
        // ->selectRaw('sum(payment) as sum, doctor_id')
        // ->selectRaw('sum(paid) as paid, doctor_id')
        // ->selectRaw('sum(unpaid) as unpaid, doctor_id')
        // ->selectRaw('COUNT(doctor_id) as total')
        
        // ->get();
        }


    else{
        $doctor_name = null;
        $docs =  paid_payment::where('invoice_id', null)
        ->join('patient_appointments', 'patient_appointments.id', '=', 'paid_payments.appointment_id')
        ->whereBetween('date',[$new_date_from, $new_date_to])
        ->select('paid_payments.*','patient_appointments.*')
        ->selectRaw('sum(paid_payments.payment) as sum')
        ->selectRaw('sum(paid_payments.paid) as paid')
        ->selectRaw('sum(paid_payments.unpaid) as unpaid')
        ->selectRaw('COUNT(paid_payments.doctor_id) as total')
        ->groupBy('paid_payments.doctor_id')
        ->groupBy('patient_appointments.doctor_share')
        ->get(); 
// dd($docs);
$sum=0;
$share=0;
$paid=0;
$total=0;
$unpaid=0;
$gstprice=0;
$gsttotal=0;
$gsttax=0;
$doc_id=0;
$doctor_name='';
         foreach($docs as $item ){

             $id[] = $item->doctor_id;
    //   $id = $item->doctor_id;
         }
         if(empty($id)){
            $appoint=[];
         }else{
         $id=array_unique($id);

        //  dd($id);

         foreach($id as $i ){
            foreach($docs as $item ){
                
      if($item->doctor_id==$i){
        $sum += $item->sum;
        $doc_id = $item->doctor_id;
        $gsttax = $item->gst_tax;
        $doctor_name = $item->doctor->name;
        $paid += $item->paid;
        $total += $item->total;
        $unpaid += $item->unpaid;
        // $gstprice += isset($item->appointment_ids) ? $item->appointment_ids->GstPrice:0;
        $gstprice += isset($item->gst_price) ? $item->gst_price:0;
        // $gsttotal += isset($item->appointment_ids) ? $item->appointment_ids->GstTotal:0;
        $gsttotal += isset($item->total_minus_gst) ? $item->total_minus_gst:0;
    //   $share += ($item->doc_share->doctor_share /100 ) * $item->sum;
    //   $share += ($item->doc_share->doctor_share /100 ) * $item->appointment_ids->GstTotal;
      $share += ($item->doc_share->doctor_share /100 ) * $item->total_minus_gst;
    
    }
     }
    // $temp =$id;
    $appoint[] = [
        'doctor_id' => $doc_id,
        'doctor_name' => $doctor_name,
        'total' => $total,
        'sum' => $sum,
        'paid' => $paid,
        'unpaid' => $unpaid,
        'gstprice' => $gstprice,
        'gsttax' => $gsttax,
        'gsttotal' => $gsttotal,
        'doctor_share' => $share,
        
        ];
$sum=0;
$share =0;
$paid=0;
$doc_id=0;
$gstprice=0;
$gsttotal=0;
$total=0;
$unpaid=0;
$doctor_name='';
         }
    }
        
    
//    dd($appoint);



$invoices =  paid_payment::where('paid_payments.appointment_id', 0)

// ->join('invoices', 'invoices.id', '=', 'paid_payments.invoice_id')
->join('invoice_items', 'invoice_items.invoice_id', '=', 'paid_payments.invoice_id')
->whereBetween('date', [$new_date_from, $new_date_to])
->where('invoice_items.inventory_id', null)
->select('paid_payments.*','invoice_items.*')
->selectRaw('sum(invoice_items.total) as sum')
->selectRaw('sum(paid_payments.payment) as sum2')
// ->selectRaw('sum(paid_payments.payment) as payment')
->selectRaw('sum(paid_payments.paid) as paid')
->selectRaw('sum(paid_payments.unpaid) as unpaid')
->selectRaw('COUNT(paid_payments.doctor_id) as total')
->groupBy('paid_payments.doctor_id')
// ->groupBy('paid_payments.invoice_id')
->groupBy('invoice_items.doctor_share')
// ->groupBy('invoice_items.invoice_id')
->get();

// dd($invoices);

$sum=0;
$share=0;
$paid=0;
$total=0;
$unpaid=0;
$gstprice=0;
$gsttax=0;
$gsttotal=0;
$doc_id=0;
$doctor_name='';
         foreach($invoices as $item ){
             $id_invoice[] = $item->doctor_id;
    //   $id = $item->doctor_id;
         }
         if(empty($id_invoice)){
            $all_invoices=[];
        }else{
         
         $id_invoice=array_unique($id_invoice);

        //  foreach($invoices as $item ){
        //     $invoice_ids[] = $item->invoice_id;
   
        // }
       
         

        //  dd($invoice_ids);
         foreach($id_invoice as $i ){
          
            foreach($invoices as $item ){
                
      if($item->doctor_id==$i){
        // if($item->invoice_id == $in){
        $sum += $item->sum;
        $doc_id = $item->doctor_id;
        $gsttax = $item->gst_tax;
        $doctor_name = $item->doctor->name;
        $paid += $item->paid;
        $total += $item->total;
        $unpaid += $item->unpaid;
        // $gstprice = isset($item->invoice) ? $item->invoice->GstPrice:0;
        $gstprice += isset($item->gst_price) ? $item->gst_price:0;
        // $gsttotal = isset($item->invoice) ? $item->invoice->GstTotal:0;
        $gsttotal += isset($item->total_minus_gst) ? $item->total_minus_gst:0;
    //   $share += ($item->doctor_share /100 ) * $item->sum;
    //   $share = ($item->doctor_share /100 ) *$item->invoice->GstTotal;
    //   $share = ($item->doctor_share /100 ) *$item->invoice->GstTotal;
      $share += ($item->doctor_share /100 ) *$item->total_minus_gst;
    
    // }
}
            }
     
    //  dd($item->total);
    
    // $temp =$id;
    $all_invoices[] = [
        'doctor_id' => $doc_id,
        'doctor_name' => $doctor_name,
        'total' => $total,
        'sum' => $sum,
        'gstprice' => $gstprice,
        'gsttotal' => $gsttotal,
        'gsttax' => $gsttax,
        'paid' => $paid,
        'unpaid' => $unpaid,
        'doctor_share' => $share,
        
        ];
$sum=0;
$share =0;
$paid=0;
$doc_id=0;
$gstprice=0;
$gsttotal=0;
$total=0;
$unpaid=0;
$doctor_name='';
         }
        }


// dd($all_invoices);

        // $invoices =  paid_payment::groupBy('doctor_id')
        // ->whereBetween('date', [$new_date_from, $new_date_to])
        // ->where('appointment_id', 0)
        // ->select('invoice_id', 'payment')
        // ->selectRaw('sum(payment) as sum, doctor_id')
        // ->selectRaw('sum(paid) as paid, doctor_id')
        // ->selectRaw('sum(unpaid) as unpaid, doctor_id')
        // ->selectRaw('COUNT(doctor_id) as total')
        // ->with('invoice')
        // ->get();
         

    //   dd($docs);

        
     }
   
     $data = ApplicationSetting::where('id',1)->first();
        $gst_tax = $data->gst_tax;
        return view('doctor-reports.index', compact('gst_tax','doctor_id','doctor_name','new_date_from','new_date_to','new_date_from_filter','new_date_to_filter','company','data','docs','currency','doctors','invoices','appoint','all_invoices') );
   }




   public function DailyReport(Request $request)
    {

       
        $currency = Currency::where('enabled',1)->first();
        $new_date_to_filter = null;
        $new_date_from_filter = null;
        $date = $request->date;
        $date_from = Carbon::parse($request->date_from)
        ->toDateTimeString();
        $date_to = Carbon::parse($request->date_to)
        ->toDateTimeString();
        if($request->date_from != null)
        $new_date_from =  date('Y-m-d', strtotime($request->date_from));
        
        else{
        $new_date_from = date('Y-m-1');
        $new_date_from_filter = Carbon::parse($new_date_from)
        ->toDateTimeString();
        }
      
        // $docs =  Invoice::where('invoice_date', $date)->get();
        // // dd($docs);
        // $first_id =  Invoice::where('invoice_date', $date)->first();
        // if($first_id == !null){
        // $invoice_id = $first_id->id;
        // }

        if($request->date_to != null)
        $new_date_to =  date('Y-m-d', strtotime($request->date_to));
        else{
        $new_date_to = date('Y-m-d');
        $new_date_to_filter = Carbon::parse($new_date_to)
        ->toDateTimeString();
        }
    
  
        $company_id=0;
       
      
        // if($date == null)
        //     $date = date('d-m-Y');
        // else
        //      $date =  date('d-m-Y', strtotime($date));
             

        $docs =  Invoice::whereBetween('invoice_date',[$new_date_from, $new_date_to])->get();
     
        //   dd( $docs);
        // exit;
        $first_id =  Invoice::whereBetween('invoice_date',[$new_date_from, $new_date_to])->first();
        if($first_id == !null){
        // $invoice_id = $first_id->id;
        $company_id = $first_id->company_id;
        }
        $company = Company::find($company_id);
        
        if($company != null){
        $company->setSettings();
        }
        else{
        $company = Company::find(1);
        $company->setSettings();
        }

        if($first_id == !null){
        $summary =  paid_payment::groupBy('collected_by')
        ->whereBetween('date',[$new_date_from, $new_date_to])
        ->selectRaw('sum(payment) as sum, collected_by')
        // ->where('date', $date)
        // ->selectRaw('sum(paid) as sum, date')
        ->first();
        }
       
        else{
            $summary =  null; 
        }
        // dd($summary);
if($new_date_from != null && $new_date_to != null){
        $appointment =  paid_payment::whereBetween('date', [$new_date_from, $new_date_to])->where('invoice_id', null)->get();
        // $first_id =  paid_payment::where('date', $date)->first();
        // dd( $appointment);
    }
    else{
        $appointment = null;
    }

        $debit =  Payment::groupBy('payment_date')
        ->whereBetween('payment_date',[$new_date_from, $new_date_to])
        ->selectRaw('sum(amount) as debit, payment_date')
        ->first();

    //   dd($appointment->doc_share);
        $data = ApplicationSetting::where('id',1)->first();
        $gst_tax = $data->gst_tax;
        return view('daily-report.index' ,compact('gst_tax','appointment','new_date_from_filter','new_date_to_filter','new_date_from','new_date_to','date','company','data','docs','currency', 'summary','debit') );
    }
}

