<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paid_payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'doctor_id',
        'user_id',
        'appointment_id',
        'invoice_id',
        // 'appointment_date',
        'payment',
        'collected_by',
        'status',
        'paid',
        'unpaid',
    ];
    public function appointment_ids()
    {
        return $this->belongsTo(PatientAppointment::class,'appointment_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }


    public function doctor()
    {
        return $this->belongsTo(User::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function collected()
    {
        return $this->belongsTo(User::class,'collected_by');
    }


    public function share()
    {
        return $this->belongsTo(DoctorDetail::class,'doctor_id');
    }

}
