<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalInventory extends Model
{
    use HasFactory;
    protected $fillable = [
        // 'company_id',
        'name',
        'quantity',
        'category_id'
    ];
    public function category()
    {
        return $this->belongsTo(InventoryCategory::class);
    }
    // public function inventories()
    // {
    //     return $this->hasMany(InventoryAllotment::class);
    // }
    public function allotment()
    {
        return $this->hasOne(InventoryAllotment::class);
    }
}
