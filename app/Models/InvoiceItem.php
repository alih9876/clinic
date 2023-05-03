<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'company_id',
        'invoice_id',
        'invoice_type',
        'procedure_id',
        'inventory_id',
        'account_name',
        'description',
        'account_type',
        'quantity',
        'price',
        'doctor_share',
        'total_minus_gst',
        'gst_tax',
        'gst_price',
        'card_tax',
        'card_tax_payment',
        'total_plus_card',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function procedure()
    {
        return $this->belongsTo(Procedure::class);
    }

    public function inventory()
    {
        return $this->belongsTo(HospitalInventory::class);
    }


    public function getGstPriceAttribute()
    {
        // $share = $this->invoiceItems()->pluck('invoice_id');
    $invoice_id = $this->id;
            $invoice_item =  InvoiceItem::where('id', $invoice_id)
            ->select('*')
            ->first();
        $original_price = $invoice_item->price;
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
            $invoice_item =  InvoiceItem::where('id', $invoice_id)
            ->select('*')
            ->first();
        $original_price = $invoice_item->price;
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
