<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'company_id',
        'account_name',
        'account_type',
        'payment_date',
        'receiver_name',
        'gst_tax',
        'gst_price',
        'latest_minus_gst',
        'description',
        'amount'
    ];

    public function getGstPriceAttribute()
    {
    $payment_id = $this->id;
            $payment =  Payment::where('id', $payment_id)
            ->select('*')
            ->first();
        $original_price = $payment->amount;
        $setting = ApplicationSetting::find(1);
        $gst_tax = $setting->gst_tax;
        if($gst_tax){
            $temp = $gst_tax/100;
            $gst_price = $temp*$original_price;
        }
        else{
            return 0;
        }

        return $gst_price; 
    }


    public function getGstTotalAttribute()
    {
    $payment_id = $this->id;
            $payment =  Payment::where('id', $payment_id)
            ->select('*')
            ->first();
        $original_price = $payment->amount;
        $setting = ApplicationSetting::find(1);
        $gst_tax = $setting->gst_tax;
        if($gst_tax){
            $temp = $gst_tax/100;
            $gst_price = $temp*$original_price;
            $gst_total = $original_price - $gst_price;
        }
        else{
            return 0;
        }

        return $gst_total; 
    }

}
