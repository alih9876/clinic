<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryCategory extends Model
{
    protected $fillable = [
        'name'
    ];
    use HasFactory;
    public function taxes()
    {
        return $this->hasOne(HospitalInventory::class);
    }
    public function inventories()
    {
        return $this->hasMany(HospitalInventory::class);
    }
}
