<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorDetail;
use App\Models\PatientAppointment;
use App\Models\paid_payment;
use App\Models\Invoice;
use App\Exports\ReportExport;
use App\Models\InvoiceItem;
use App\Models\Payment;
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
        $currency = Currency::where('enabled',1)->first();
        $date_from = Carbon::parse($request->date_from)
        ->toDateTimeString();
        $date_to = Carbon::parse($request->date_to)
        ->toDateTimeString();

        $doctor = $request->doctor_id;
      
        if(isset($doctor)) {
        $docs =  paid_payment::groupBy('doctor_id')
        ->whereBetween('date', [$date_from, $date_to])
        ->where('doctor_id', $doctor)
        ->where('invoice_id', null)
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
       
        ->selectRaw('COUNT(doctor_id) as total')
        ->get();


        $invoices =  paid_payment::groupBy('doctor_id')
        ->whereBetween('date', [$date_from, $date_to])
        ->where('appointment_id', 0)
        ->where('doctor_id', $doctor)
        ->select('invoice_id')
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
        ->selectRaw('COUNT(doctor_id) as total')
        
        ->get();
        }
     else{
        $docs =  paid_payment::groupBy('doctor_id')
        ->whereBetween('date', [$date_from, $date_to])
        ->where('invoice_id', null)
       
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
        ->selectRaw('COUNT(doctor_id) as total')
        ->get(); 

        $invoices =  paid_payment::groupBy('doctor_id')
        ->whereBetween('date', [$date_from, $date_to])
        ->where('appointment_id', 0)
        ->select('invoice_id')
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
        ->selectRaw('COUNT(doctor_id) as total')
        
        ->get();
         

        // dd($invoices);
        // exit;

        // dd($invoices);
     }
   
    
        return view('doctor-reports.index', compact('docs','currency','doctors','invoices') );
   }




   public function DailyReport(Request $request)
    {
        $currency = Currency::where('enabled',1)->first();
        $date = $request->date;
       
        $docs =  Invoice::where('invoice_date', $date)->get();
        // dd($docs);
        $first_id =  Invoice::where('invoice_date', $date)->first();
        if($first_id == !null){
        $invoice_id = $first_id->id;
        }
        if($first_id == !null){
        $summary =  paid_payment::groupBy('date')
        ->where('date', $date)
        ->selectRaw('sum(paid) as sum, date')
        ->first();
        }
        else{
            $summary =  null; 
        }
if($date != null){
        $appointment =  paid_payment::where('date', $date)->where('invoice_id', null)->get();
        // $first_id =  paid_payment::where('date', $date)->first();
        // dd( $appointment);
    }
    else{
        $appointment = null;
    }

        $debit =  Payment::groupBy('payment_date')
        ->where('payment_date', $date)
        ->selectRaw('sum(amount) as debit, payment_date')
        ->first();
        return view('daily-report.index' ,compact('docs','currency', 'summary','debit','appointment') );
   }
   
  
}
