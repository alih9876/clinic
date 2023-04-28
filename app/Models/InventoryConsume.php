<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryConsume extends Model
{
    use HasFactory;

    protected $fillable = [
        'quantity',
        'price',
        'inventory_id',
        'invoice_id',
        'total',
        'user_id',
        'patient_id',
     ];

     public function inventory()
     {
         return $this->belongsTo(HospitalInventory::class);
     }


     public function invoice()
     {
         return $this->belongsTo(Invoice::class);
     }


}
