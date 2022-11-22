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
// dd($docs);

        $invoices =  paid_payment::groupBy('doctor_id')
        ->whereBetween('date', [$new_date_from, $new_date_to])
        ->where('appointment_id', 0)
        ->where('doctor_id', $doctor_id)
        ->select('invoice_id','payment')
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
        ->selectRaw('COUNT(doctor_id) as total')
        
        ->get();
        // dd($invoices);
        // exit;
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
$doc_id=0;
$doctor_name='';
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
        $doctor_name = $item->doctor->name;
        $paid += $item->paid;
        $total += $item->total;
        $unpaid += $item->unpaid;
      $share += ($item->doc_share->doctor_share /100 ) * $item->sum;
    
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
        'doctor_share' => $share,
        
        ];
$sum=0;
$share =0;
$paid=0;
$doc_id=0;
$total=0;
$unpaid=0;
$doctor_name='';
         }
        
        
 
//    dd($appoint);
         
        $invoices =  paid_payment::groupBy('doctor_id')
        ->whereBetween('date', [$new_date_from, $new_date_to])
        ->where('appointment_id', 0)
        ->select('invoice_id', 'payment')
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
        ->selectRaw('COUNT(doctor_id) as total')
        ->with('invoice')
        ->get();
         

    //   dd($docs);

        
     }
   
    
        return view('doctor-reports.index', compact('doctor_id','doctor_name','new_date_from','new_date_to','new_date_from_filter','new_date_to_filter','company','data','docs','currency','doctors','invoices','appoint') );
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
        $summary =  paid_payment::groupBy('date')
        ->whereBetween('date',[$new_date_from, $new_date_to])
        ->selectRaw('sum(payment) as sum, date')
        // ->where('date', $date)
        // ->selectRaw('sum(paid) as sum, date')
        ->first();
        }
        else{
            $summary =  null; 
        }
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

      
        $data = ApplicationSetting::where('id',1)->first();
        return view('daily-report.index' ,compact('appointment','new_date_from_filter','new_date_to_filter','new_date_from','new_date_to','date','company','data','docs','currency', 'summary','debit') );
    }
}

