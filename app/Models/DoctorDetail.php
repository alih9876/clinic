<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorDetail extends Model
{
    protected $fillable = [
        'hospital_department_id',
        'user_id',
        'specialist',
        'designation',
        'biography',
        'doctor_share',
        'doctor_fees',
        'cnic',
        'license_no',

    ];

    public function hospitalDepartment()
    {
        return $this->belongsTo(HospitalDepartment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCompanyIdAttribute()
    {
        return $this->user->company_id;
    }
    public function inventories()
    {
        return $this->hasMany(InventoryAllotment::class);
    }

    public function Invoice()
    {
        return $this->hasMany(Invoice::class);
    }

    public function doctor_details()
    {
        return $this->hasMany(paid_payment::class);
    }

    public function share()
    {
        return $this->hasOne(paid_payment::class);
    }
}
