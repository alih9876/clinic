<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paid_payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'doctor_id',
        'user_id',
        'appointment_id',
        'invoice_id',
        // 'appointment_date',
        'payment',
        'collected_by',
        'gst_tax',
        'gst_price',
        'total_minus_gst',
        'card_tax',
        'card_tax_price',
        'total_plus_card',
        'payment_mode',
        'status',
        'paid',
        'unpaid',
    ];

 

    public function appointment_ids()
    {
        return $this->belongsTo(PatientAppointment::class,'appointment_id','id');
    }


    public function doc_share()
    {
        return $this->belongsTo(PatientAppointment::class,'appointment_id','id');
    }

    public function doct_share()
    {
        return $this->belongsTo(PatientAppointment::class,'doctor_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // public function invoice()
    // {
    //     return $this->belongsTo(Invoice::class);
    // }


    public function doctor()
    {
        return $this->belongsTo(User::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function collected()
    {
        return $this->belongsTo(User::class,'collected_by');
    }


    public function share()
    {
        return $this->belongsTo(DoctorDetail::class,'doctor_id');
    }


    public function doctor_details()
    {
        return $this->belongsTo(DoctorDetail::class,'doctor_id', 'user_id');
    }


    // public function getSumAttribute()
    // {
    //         $id= $this->doctor_id;
    //         $Sum =  paid_payment::groupBy('doctor_id')
    //         // ->whereBetween('created_at', [$date_from, $date_to])
    //         ->where('invoice_id', $id)
    //         // ->where('inventory_id', null)
    //         ->selectRaw('sum(payment) as sum, doctor_id')
    //         ->get();
    //     return $Sum; 
    // }



    // public function getGstPriceAttribute()
    // {
    //     // $share = $this->invoiceItems()->pluck('invoice_id');
    // $paid_id = $this->id;
    // // dd($this->id);
    //         $paid =  paid_payment::where('id', $paid_id)
    //         ->select('*')
    //         ->first();
    //         // dd($paid);
    //     $original_price = $paid->payment;
    //     $setting = ApplicationSetting::find(1);
    //     $gst_tax = $setting->gst_tax;
    //     if($gst_tax){
    //         $temp = $gst_tax/100;
    //         $gst_price = $temp*$original_price;
    //     }
    //     else{
    //         return 0;
    //     }

    //     return $gst_price; 
    // }




    // public function getGstTotalAttribute()
    // {
    //     // $share = $this->invoiceItems()->pluck('invoice_id');
    // $paid_id = $this->id;
    //         $paid =  paid_payment::where('id', $paid_id)
    //         ->select('*')
    //         ->first();
    //     $original_price = $paid->payment;
    //     $setting = ApplicationSetting::find(1);
    //     $gst_tax = $setting->gst_tax;
    //     if($gst_tax){
    //         $temp = $gst_tax/100;
    //         $gst_price = $temp*$original_price;
    //         $gst_total = $original_price - $gst_price;
    //     }
    //     else{
    //         return 0;
    //     }

    //     return $gst_total; 
    // }



    
// public function getShareAttribute()
// {

//     $share = $this->invoiceItems()->pluck('invoice_id');
//     $Sharee = $this->id;
//         $Share =  InvoiceItem::groupBy('invoice_id')
//         ->where('invoice_id', $Sharee)
//         ->where('inventory_id', null)
//         ->selectRaw('sum(total) as sum, invoice_id')
//         ->first();

//     return $Sharee; 
// }
}
