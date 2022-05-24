<?php

namespace App\Exports;

use App\Models\PatientAppointment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;

class appointmentExport implements FromView
{
    protected $appointments;

    public function __construct(Request $request)
    {
        $query = PatientAppointment::query();
        
        $this->appointments = $query->get();
    }

    /**
     * Undocumented function
     *
     * @return Illuminate\Contracts\View\View
     */
    public function view(): View
    {
        return view('exports.appointments', [
            'appointments' => $this->appointments
        ]);
    }
}
