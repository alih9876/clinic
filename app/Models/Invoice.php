<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'insurance_id',
        'doctor_id',
        'invoice_date',
        'total',
        'vat_percentage',
        'total_vat',
        'discount_percentage',
        'total_discount',
        'grand_total',
        'paid',
        'due',
        'gst_tax',
        'gst_price',
        'payment_mode',
        'card_tax',
        'card_tax_payment',
        'total_plus_card',
        'total_minus_gst',
        'doctor_details',
        'appointment_id',
    ];

    public function inventoryconsumes()
    {
        return $this->hasMany(InventoryConsume::class);
    }
    // public function paidpayments()
    // {
    //     return $this->hasMany(paid_payment::class);
    // }


    public function paidpayments()
    {
        return $this->hasMany(paid_payment::class);
    }

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor_details()
    {
        return $this->belongsTo(DoctorDetail::class,'doctor_id', 'user_id');
    }

    

    public function insurance()
    {
        return $this->belongsTo(Insurance::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }




public function getShareAttribute()
    {
    
        // $share = $this->invoiceItems()->pluck('invoice_id');
        $Sharee = $this->id;
            $Share =  InvoiceItem::groupBy('invoice_id')
            ->where('invoice_id', $Sharee)
            ->where('inventory_id', null)
            ->select('procedure_id')
            ->selectRaw('sum(total) as sum, invoice_id')
            ->first();

        return $Share; 
    }


    public function getGstPriceAttribute()
    {
        // $share = $this->invoiceItems()->pluck('invoice_id');
    $invoice_id = $this->id;
            $invoice =  Invoice::where('id', $invoice_id)
            ->select('*')
            ->first();
        $original_price = $invoice->grand_total;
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
        // $share = $this->invoiceItems()->pluck('invoice_id');
    $invoice_id = $this->id;
            $invoice =  Invoice::where('id', $invoice_id)
            ->select('*')
            ->first();
        $original_price = $invoice->grand_total;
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
