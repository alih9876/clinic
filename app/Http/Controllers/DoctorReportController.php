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
        // dd($doctor);

       

       

        if(isset($doctor)) {
        $docs =  paid_payment::groupBy('doctor_id')
        ->whereBetween('created_at', [$date_from, $date_to])
        ->where('doctor_id', $doctor)
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
       
        ->selectRaw('COUNT(doctor_id) as total')
        ->get();
        }
    else{
        $docs =  paid_payment::groupBy('doctor_id')
        ->whereBetween('created_at', [$date_from, $date_to])
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('sum(paid) as paid, doctor_id')
        ->selectRaw('sum(unpaid) as unpaid, doctor_id')
       

        // ->where('status', 1)
        // ->selectRaw('sum(payment) as paid, doctor_id')
        ->selectRaw('COUNT(doctor_id) as total')
        ->get();
        
        // $unpaid =  paid_payment::groupBy('doctor_id')
        // ->whereBetween('created_at', [$date_from, $date_to])
        // ->where('status', 0)
        // ->selectRaw('sum(payment) as unpaid, doctor_id')
        // ->get();
        // $paid =  paid_payment::groupBy('doctor_id')
        // ->whereBetween('created_at', [$date_from, $date_to])
        // ->where('status', 1)
        // ->selectRaw('sum(payment) as paid, doctor_id')
        // ->get();
    }
    
   
        return view('doctor-reports.index', compact('docs','currency','doctors') );
   }




   public function DailyReport(Request $request)
    {

       
        // $doctors = User::role('Doctor')->where('status', '1')->get(['id', 'name']);
        $currency = Currency::where('enabled',1)->first();
        $date = Carbon::parse($request->date)
        ->toDateTimeString();
      

        $docs =  Invoice::where('invoice_date', $date)->get();

        $summary =  Invoice::groupBy('invoice_date')
        ->where('invoice_date', $date)
        ->selectRaw('sum(total) as sum, invoice_date')
        ->selectRaw('sum(paid) as paid, invoice_date')
        ->selectRaw('sum(due) as due, invoice_date')
        ->first();

        $credit =  Payment::groupBy('payment_date')
        ->where('payment_date', $date)
        ->selectRaw('sum(amount) as credit, payment_date')
       
        ->first();
// dd($credit);

        return view('daily-report.index' ,compact('docs','currency', 'summary','credit') );
   }
   
  
}
