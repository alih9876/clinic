<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Procedure extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'price',
        'uom_id',
        'category_id',
        'doctor_share',
        
    ];


    public function uom(){
        return $this->belongsTo(Uom::class);
    }

    public function category(){
        return $this->belongsTo(procedureCategory::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
   
}
