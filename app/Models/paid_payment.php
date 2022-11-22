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
        return $this->belongsTo(PatientAppointment::class,'appointment_id','id');
    }


    public function doc_share()
    {
        return $this->belongsTo(PatientAppointment::class,'appointment_id','id');
    }

    public function doct_share()
    {
        return $this->belongsTo(PatientAppointment::class,'doctor_id',);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // public function invoice()
    // {
    //     return $this->belongsTo(Invoice::class);
    // }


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


    public function doctor_details()
    {
        return $this->belongsTo(DoctorDetail::class,'doctor_id', 'user_id');
    }


    // public function getSuumAttribute()
    // {
    //         $id= $this->doctor_id;
    //         $Sum =  paid_payment::groupBy('doctor_id')
    //         // ->whereBetween('created_at', [$date_from, $date_to])
    //         ->where('invoice_id', $id)
    //         ->where('inventory_id', null)
    //         ->selectRaw('sum(payment) as sum, doctor_id')
    //         ->get();
    //     return $Sum; 
    // }




    
// public function getShareAttribute()
// {

//     $share = $this->invoiceItems()->pluck('invoice_id');
//     $Sharee = $this->id;
//         $Share =  InvoiceItem::groupBy('invoice_id')
//         ->where('invoice_id', $Sharee)
//         ->where('inventory_id', null)
//         ->selectRaw('sum(total) as sum, invoice_id')
//         ->first();

//     return $Sharee; 
// }
}
