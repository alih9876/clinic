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
        'doctor_share',
        'payment_mode',
        'card_tax',
        'card_tax_payment',
        'total_plus_card',
        'total_minus_gst',
        'gst_tax',
        'gst_price',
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

    public function getGstPriceAttribute()
    {
    $appointment_id = $this->id;
            $patient_appointment =  PatientAppointment::where('id', $appointment_id)
            ->select('*')
            ->first();
        $original_price = $patient_appointment->payment;
        $setting = ApplicationSetting::find(1);
        $gst_tax = $setting->gst_tax;
        if($gst_tax){
            $temp = $gst_tax/100;
            $gst_price = $temp*$original_price;
        }
        else{
            return 0;
        }

        return $gst_price; 
    }


    // public function getDoctorShareAttribute(){
    //     $appointment_id = $this->id;
    //     $patient_appointment =  PatientAppointment::where('id', $appointment_id)
    //     ->select('*')
    //     ->first();
    //     $doc_shares = $patient_appointment->doctor_share;
    //     // dd($doctor_shares);
    //     $original_price = $patient_appointment->payment;
    //     $setting = ApplicationSetting::find(1);
    //     $gst_tax = $setting->gst_tax;
     
    //     if($doc_shares &&  $gst_tax){
    //         $temp = $gst_tax/100;
    //         $gst_price = $temp*$original_price;
    //         $gst_total = $original_price - $gst_price;
    //         $doc_share_per = $doctor_share/100;
    //         $doctor_share =  $doc_share_per * $gst_total;
    //     }
    //     else{
    //         return 0;
    //     }
    //     return $doctor_share;
    // }

    public function getGstTotalAttribute()
    {
    $appointment_id = $this->id;
            $patient_appointment =  PatientAppointment::where('id', $appointment_id)
            ->select('*')
            ->first();
        $original_price = $patient_appointment->payment;
        $setting = ApplicationSetting::find(1);
        $gst_tax = $setting->gst_tax;
        if($gst_tax){
            $temp = $gst_tax/100;
            $gst_price = $temp*$original_price;
            $gst_total = $original_price - $gst_price;
        }
        else{
            return 0;
        }

        return $gst_total; 
    }


}
