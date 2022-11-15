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
        'category_id',
        'type',
        'cost',
        'uom_id',
        'quantity_consumed',
        'quantity_available',
        'price'
    ];

    public function inventoryconsumes()
    {
        return $this->hasMany(InventoryConsume::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function uom()
    {
        return $this->belongsTo(Uom::class);
    }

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

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
