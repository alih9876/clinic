<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class procedureCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
       
    ];

    public function procedures(){
        return $this->hasMany(Procedure::class);
    }
}
