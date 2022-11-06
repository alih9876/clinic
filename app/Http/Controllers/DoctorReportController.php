<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorDetail;
use App\Models\PatientAppointment;
use App\Models\paid_payment;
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
    //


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
        ->selectRaw('COUNT(doctor_id) as total')
        ->get();
        }
    else{
        $docs =  paid_payment::groupBy('doctor_id')
        ->whereBetween('created_at', [$date_from, $date_to])
        ->selectRaw('sum(payment) as sum, doctor_id')
        ->selectRaw('COUNT(doctor_id) as total')
        ->get();
    }

        // dd($docs);
        return view('doctor-reports.index', compact('docs','currency','doctors') );
   }


   
  
}
