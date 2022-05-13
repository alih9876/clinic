<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\paid_payment;
use App\Models\PatientAppointment;
class PaidPaymentController extends Controller
{
    public function index(){
    
                $paidpayments = paid_payment::paginate(10);
                $data = PatientAppointment::all();
                return view('paid-payments.index',compact('paidpayments','data'));
            }

            public function destroy(paid_payment $paidPayment)
            {
                $paidPayment->delete();
                return redirect()->route('paid-payment.index')->with('success', trans('Patient Appointment Deleted Successfully'));
            }

            public function show(paid_payment $paidPayment)
            {
                $data = PatientAppointment::all();
                // $item = paid_payment::all();

                // dd($item);
                return view('paid-payments.show', compact('paidPayment','data'));
            }
}
