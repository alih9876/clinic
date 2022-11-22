<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientAppointment extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'doctor_id',
        'sequence',
        'start_time',
        'end_time',
        'appointment_date',
        'problem',
        'status',
        'payment',
        'followup_id',
        'doctor_share'
    ];

    // user = patient
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class);
    }

    public function patient()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function appointment_id()
    {
        return $this->hasMany(paid_payment::class,'appointment_id');
    }

    public function doc_share()
    {
        return $this->hasMany(paid_payment::class);
    }

    public function doct_share()
    {
        return $this->hasMany(paid_payment::class,'doctor_id');
    }

    public function appointment()
    {
        return $this->hasOne(Prescription::class,'appointment_id');
    }
}
