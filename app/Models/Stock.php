<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'quantity',
        'price',
        'cost',
        'sale_price',
        'inventory_id',
        'user_id',
        'date',
     ];
     public function inventory()
     {
         return $this->belongsTo(HospitalInventory::class);
     }

}
