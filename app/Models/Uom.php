<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Uom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
       
    ];

    public function procedures(){
        return $this->hasMany(Procedure::class);
    }

    public function inventories()
     {
         return $this->hasMany(HospitalInventory::class);
     }

}
