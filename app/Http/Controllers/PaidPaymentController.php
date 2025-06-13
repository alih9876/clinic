<?php

namespace App\Http\Controllers;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Models\paid_payment;
use App\Models\Invoice;
use App\Models\PatientAppointment;
class PaidPaymentController extends Controller
{
    public function index(){
    
                // $paidpayments = paid_payment::paginate(10);
                $paidpayments = paid_payment::where('appointment_id',0)->where('invoice_id','<>',0)->orderBy('id','DESC')->paginate(10);
                $data = PatientAppointment::all();
                $currency = Currency::where('enabled',1)->first();
                return view('paid-payments.index',compact('paidpayments','data','currency'));
    }

            public function destroy(paid_payment $paidPayment)
            {
                $invoice_id = $paidPayment->invoice_id;
                $checkInvoice = Invoice::where('id',$invoice_id)->first();
                if($checkInvoice){
                    $checkInvoice->paid -= $paidPayment->paid;
                    $checkInvoice->due += $paidPayment->paid;
                    $checkInvoice->save();
                }
                $paidPayment->delete();
                return redirect()->route('paid-payment.index')->with('success', trans('Patient Appointment Deleted Successfully'));
            }

            public function show(paid_payment $paidPayment)
            {
                $data = PatientAppointment::all();
                $currency = Currency::where('enabled',1)->first();
                // $item = paid_payment::all();

                // dd($item);
                return view('paid-payments.show', compact('paidPayment','data','currency'));
            }



              public function show_info(paid_payment $paidPayment)
            {
                $data = PatientAppointment::all();
                $currency = Currency::where('enabled',1)->first();
                // $item = paid_payment::all();

                // dd($item);
                return view('paid-payments.show', compact('paidPayment','data','currency'));
            }


}
