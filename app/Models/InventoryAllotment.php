<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryAllotment extends Model
{
    use HasFactory;
    protected $fillable = [
        'inventory_id',
        'doctor_id',
        'quantity',
        'location',
        'date'
    ];

    public function doctor()
    {
        return $this->belongsTo(DoctorDetail::class);
    }
    // public function categories()
    // {
    //     return $this->belongsTo(HospitalInventory::class);
    // }
    // public function inventory()
    // {
    //     return $this->hasMany(HospitalInventory::class,'inventory_id');
    // }
    public function inventory()
    {
        return $this->belongsTo(HospitalInventory::class);
    }
    
}
