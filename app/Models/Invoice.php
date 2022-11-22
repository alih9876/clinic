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

}
