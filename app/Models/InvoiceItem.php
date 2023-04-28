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


    
}
