<?php

namespace App\Http\Controllers;
use App\Models\ApplicationSetting;
use App\Mail\NewAppointment;
use App\Mail\NewUserCredential;
use App\Models\DoctorSchedule;

use App\Models\DoctorDetail;
use App\Models\PatientAppointment;
use App\Models\paid_payment;
use App\Models\Prescription;
use App\Models\User;
use App\Models\Invoice;
use Carbon\Carbon;
use App\Models\Company;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\appointmentExport;

class PatientAppointmentController extends Controller
{
    /**
     * Constructor
     *
     * @return void
     */
    // function __construct()
    // {
    //     $this->middleware('permission:patient-appointment-read|patient-appointment-create|patient-appointment-update|patient-appointment-delete', ['only' => ['index', 'show', 'print', 'getAppointmentDoctorWise']]);
    //     $this->middleware('permission:patient-appointment-create', ['only' => ['create', 'store']]);
    //     $this->middleware('permission:patient-appointment-update', ['only' => ['edit', 'update']]);
    //     $this->middleware('permission:patient-appointment-delete', ['only' => ['destroy']]);
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function report(Request $request)
    {
        $doctor_name= null;
        $patientAppointments = null;
        $doctors = User::role('Doctor')->where('status', '1')->get(['id', 'name']);
        // $new_date_to_filter = null;
        // $new_date_from_filter = null;
        $currency = Currency::where('enabled',1)->first();
        if($request->date == null){
            $date= date('Y-m-1');
            $date_filter=Carbon::parse($date)
            ->toDateTimeString();
        }
        else{
            $date= $request->date;
            $date_filter=Carbon::parse($date)
            ->toDateTimeString();
        }

        $company = Company::find(1);
        if($company != null)
        $company->setSettings();

        $data = ApplicationSetting::where('id',1)->first();
        $doctor_id = $request->doctor_id;
        if(isset($doctor_id)){
            $user = User::where('id',$doctor_id)->first();
            $doctor_name = $user->name;
            $patientAppointments=PatientAppointment::where('doctor_id',$doctor_id)
                                                    ->where('appointment_date',$date)->get();
                            // dd( $patientAppointments);
                            // exit;
        }
        else{
            $doctor_name = null; 
            $doctor_id = 0;
            $patientAppointments= null;
        }
     
        return view('patient-appointment.report', compact('doctor_id','date_filter','doctor_name','date','data','company','patientAppointments','currency','doctors') );
   }

    public function index(Request $request)
    {

        if ($request->export)
            return $this->doExport($request);

        $patientAppointments = $this->filter($request)->paginate(10);

        if (auth()->user()->hasRole('Doctor'))
            $doctors = User::role('Doctor')->where('id', auth()->id())->where('status', '1')->get(['id', 'name']);
        else
            $doctors = User::role('Doctor')->where('status', '1')->get(['id', 'name']);

        if (auth()->user()->hasRole('Patient'))
            $patients = User::role('Patient')->where('id', auth()->id())->where('status', '1')->get(['id', 'name']);
        else
            $patients = User::role('Patient')->where('status', '1')->get(['id', 'name']);

        return view('patient-appointment.index', compact('patientAppointments', 'patients', 'doctors'));
    }


    


    private function doExport(Request $request)
    {
        return Excel::download(new appointmentExport($request), 'appointments.xlsx');
    }

    /**
     * Filter function
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    private function filter(Request $request)
    {
        $query = PatientAppointment::query();

        if (auth()->user()->hasRole('Doctor'))
            $query->where('doctor_id', auth()->id());
        elseif ($request->doctor_id)
            $query->where('doctor_id', $request->doctor_id);

        if (auth()->user()->hasRole('Patient'))
            $query->where('user_id', auth()->id());
        elseif ($request->user_id)
            $query->where('user_id', $request->user_id);

        if ($request->appointment_date)
            $query->where('appointment_date', $request->appointment_date);

        return $query;
    }

    /**
     * Get doctorwise appointment slots
     *
     * @param Request
     * @return \Illuminate\Http\Response
     */
    public function getScheduleDoctorWise(Request $request)
    {
        if ($request->lang)
            app()->setLocale($request->lang);

        $request->validate([
            'userId' => ['required', 'integer', 'exists:users,id'],
            'appointmentDate' => ['required', 'date']
        ]);
        $weekday = date('l', strtotime($request->appointmentDate));
        $doctor = User::role('Doctor')->where('id', $request->userId)->where('status', '1')->first();
        $schedule = [];
        if ($doctor)
            $schedule = $doctor->doctorSchedules()->where('weekday', $weekday)->where('status', '1')->first();
            
        $slots = '<option value="">' . __('Appointment Not Found') . '</option>';

       
        if ($schedule)
            $slots = $this->makeSlots($request, $schedule);
            // dd( $slots);
            // exit;
        return response()->json($slots, 200);
    }






    public function getSchedulee(Request $request)
    {
        if ($request->lang)
        app()->setLocale($request->lang);

        // dd(1);
        // exit;
        $request->validate([
            'id' => ['required', 'integer', 'exists:users,id'],
        ]);
       
        $doctor = User::role('Doctor')->where('id', $request->id)->where('status', '1')->first();
    
    
        $schedule = [];

        $days = array();
        if ($doctor)
            $schedule = $doctor->doctorSchedules()->where('status', '1')->get();
            
                   if ($schedule)
           
            foreach($schedule as $day){
    if($day->weekday =='Sunday')
     $day->weekday = 0;
     elseif($day->weekday =='Monday')
     $day->weekday = 1;
     elseif($day->weekday =='Tuesday')
     $day->weekday = 2;
     elseif($day->weekday =='Wednesday')
     $day->weekday = 3;
     elseif($day->weekday =='Thursday')
     $day->weekday = 4;
     elseif($day->weekday =='Friday')
     $day->weekday = 5;
     elseif($day->weekday =='Saturday')
     $day->weekday = 6;
     
            

                array_push($days,$day->weekday);
            }
        //    dd($days);
        //    exit;
        
        return response()->json($days);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $item=  DoctorDetail::all();
        $doctors = User::role('Doctor')->where('status', '1')->get(['id', 'name']);
    $id = null;
        $patients = User::role('Patient')->where('status', '1')->get(['id', 'name']);
        return view('patient-appointment.create', compact('doctors', 'patients','item','id'));
    }

    public function followupCreate($id)
    {
        // dd($id);
        $item=  DoctorDetail::all();
        $doctors = User::role('Doctor')->where('status', '1')->get(['id', 'name']);
    
        $patients = User::role('Patient')->where('status', '1')->get(['id', 'name']);
        return view('patient-appointment.create', compact('doctors', 'patients','item','id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validation($request);
        // $data = new PatientAppointment;
        // $data->doctor_id=$req->doctor_id;
        // $data->appointment_date=$req->appointment_date->default(Carbon::now());
        // $data->problem=$req->problem;
        $userData = $request->only([ 'name', 'blood_group','phone','gender','address','age','mr_no','date_of_birth']);
        $userData['company_id'] = session('company_id');
        $userData['password'] = bcrypt($request->password);
       $check = $userData['mr_no'];
       $item = User::where('mr_no', $check)->first();


       if(isset($item->mr_no) && $item->mr_no != null)
       {
        $data = $request->only(['user_id', 'name',  'appointment_date', 'problem' ,'appointment_slot' ,'sequence','start_time','end_time','payment','status','followup_id']);
       
        $data['status'] = 1;
        $data['doctor_id'] = $request->doctor_id;
        $id=$data['doctor_id'];
        $doctor = DoctorDetail::where('user_id',$id)->first();
       $data['doctor_share'] = $doctor->doctor_share;
        $data['user_id'] = $item->id;
        $data['payment_mode'] = $request_payment_mode;
        $slots = explode('-', $request->appointment_slot);
        $data['start_time'] = $slots[1];
        $data['end_time'] = $slots[2];
        $data['sequence'] = $slots[0];
        $da = ApplicationSetting::where('id',1)->first();
        $gst_tax = $da->gst_tax;
        $card_tax = $da->card_payment_tax;
        $data['gst_tax'] = $gst_tax;
        $data['card_tax'] = $card_tax;
        $temp = $gst_tax/100;
        $temp_card = $card_tax/100;
        if($request->payment &&  $gst_tax){
        $payment_price = $request->payment;
        $gst_price = $temp*$payment_price;
        $data['gst_price'] = $gst_price;
        $data['total_minus_gst'] = $payment_price-$gst_price;
        }
        else{
        $gst_price = 0;  
        $data['gst_price'] = $gst_price;
        $data['total_minus_gst'] = 0;
        }

        if($request->payment &&  $card_tax){
            $payment_price = $request->payment;
            $card_price = $temp_card*$payment_price;
            $data['card_tax_payment'] = $card_price;
            $data['total_plus_card'] = $payment_price+$card_price;
        }
        else{
            $card_price = 0;  
            $data['card_tax_payment'] = $card_price;
            $data['total_plus_card'] = 0;
            }
        // dd( $data);
        $appointment = PatientAppointment::create($data);
        $item = PatientAppointment::all()->last();
        if($item->status==1){

        //   $dat = new paid_payment;
       
        //   $dat->payment=$item->payment;
        //   $dat->user_id=$item->user_id;
        //   $dat->gst_tax=$item->gst_tax;
        //   $dat->gst_price=$item->gst_price;
        //   $dat->total_minus_gst=$item->total_minus_gst;

        //   $dat->card_tax=$item->card_tax;
        //   $dat->card_tax_payment=$item->card_tax_payment;
        //   $dat->total_plus_card=$item->total_plus_card;

        //   $dat->doctor_id=$item->doctor_id;
          
        //   $dat->appointment_id=$item->id;
        //   $user = auth()->user();
        //   $dat->collected_by=$user->id;
        //   $dat->status = 0;
        //   $dat->paid=0;
        //     $dat->unpaid=$item->payment;
        //     $dat->date = Carbon::now()->format('Y-m-d');
        //   $dat->save();
        }
        Mail::to($appointment->user->email)
        ->queue(new NewAppointment($appointment));
       }
       else{

        $userData = $request->only([ 'name', 'blood_group','phone','gender','address','mr_no','age','date_of_birth']);
        $userData['company_id'] = session('company_id');
        $userData['password'] = bcrypt($request->password);
        if ($request->cnic)
        $userData['cnic'] = $request->cnic;
    //    $check = $userData['mr_no'];
    //    $item = User::where('mr_no', $check)->first();
       $data = $request->only(['user_id', 'name',  'appointment_date', 'problem' ,'appointment_slot' ,'sequence','start_time','end_time','payment','status','followup_id']);
       $data['status'] = 1;
       $data['doctor_id'] = $request->doctor_id;
       $id=$data['doctor_id'];
       $doctor = DoctorDetail::where('user_id',$id)->first();
       $data['doctor_share'] = $doctor->doctor_share;
        $slots = explode('-', $request->appointment_slot);
        $data['start_time'] = $slots[1];
        $data['payment_mode'] = $request->payment_mode;
        $data['end_time'] = $slots[2];
        $data['sequence'] = $slots[0];
        $da = ApplicationSetting::where('id',1)->first();
        $gst_tax = $da->gst_tax;
        $data['gst_tax'] = $gst_tax;
        $temp = $gst_tax/100;
        $card_tax = $da->card_payment_tax;
        $data['card_tax'] = $card_tax;
        $temp_card = $card_tax/100;
        if($request->payment &&  $gst_tax){
        $payment_price = $request->payment;
        $gst_price = $temp*$payment_price;
        $data['gst_price'] = $gst_price;
        $data['total_minus_gst'] = $payment_price-$gst_price;
        }
        else{
        $gst_price = 0;  
        $data['gst_price'] = $gst_price;
        $data['total_minus_gst'] = 0;
        }

        if($request->payment &&  $card_tax){
            $payment_price = $request->payment;
            $card_price = $temp_card*$payment_price;
            $data['card_tax_payment'] = $card_price;
            $data['total_plus_card'] = $payment_price+$card_price;
        }
        else{
            $card_price = 0;  
            $data['card_tax_payment'] = $card_price;
            $data['total_plus_card'] = 0;
            }

    
        DB::transaction(function () use ($userData, $data) {
           
            $user = User::create($userData);  
            $a = $user->id;
            $item = User::find($a);
            $mr_no = "SG-22-".str_pad($a, 4, '0', STR_PAD_LEFT);
            $array=[
                'mr_no' => $mr_no
            ];
            $item->update($array);
            $item2 = User::find($a);
            // dd( $item2);
            $role = Role::where('name', 'Patient')->first();
            $user->assignRole([$role->id]);
            $user->companies()->attach(session('company_id'));
           
          
            $data['user_id'] = $user->id;
            $appointment = PatientAppointment::create($data);

            $item = PatientAppointment::all()->last();
          
          if($item->status==1){
 
            // $dat = new paid_payment;
         
            // $dat->payment=$item->payment;
            // $dat->user_id=$item->user_id;
            // $dat->gst_tax=$item->gst_tax;
            // $dat->gst_price=$item->gst_price;
            // $dat->total_minus_gst=$item->total_minus_gst;

            // $dat->card_tax=$item->card_tax;
            // $dat->card_tax_payment=$item->card_tax_payment;
            // $dat->total_plus_card=$item->total_plus_card;

            // $dat->doctor_id=$item->doctor_id;
            
            // $dat->appointment_id=$item->id;
            // $user = auth()->user();
            // $dat->collected_by=$user->id;
            // $dat->status = 0;
            // $dat->paid=0;
            // $dat->unpaid=$item->payment;
            // $dat->date = Carbon::now()->format('Y-m-d');
            // $dat->save();
          }
            
            Mail::to($appointment->user->email)
            ->queue(new NewAppointment($appointment));
        });
       }

        // $data = $request->only(['user_id', 'name', 'doctor_id', 'appointment_date', 'problem' ,'appointment_slot' ,'sequence','end_time','end_time','payment','status']);

     


        // DB::transaction(function () use ($userData, $data) {
        //     $user = User::create($userData);  
        //     $role = Role::where('name', 'Patient')->first();
        //     $user->assignRole([$role->id]);
        //     $user->companies()->attach(session('company_id'));
        //     $data['user_id'] = $user->id;
        //     $appointment = PatientAppointment::create($data);

        //     $item = PatientAppointment::all()->last();
        //   if($item->status==1){
 
        //     $dat = new paid_payment;
         
        //     $dat->payment=$item->payment;
        //     $dat->user_id=$item->user_id;
   
        //     $dat->doctor_id=$item->doctor_id;
            
        //     $dat->appointment_id=$item->id;
        //     $user = auth()->user();
        //     $dat->collected_by=$user->id;
        //     $dat->status = 0;
        //     $dat->paid=0;
        //  $dat->unpaid=$item->payment;
        //  $dat->date = Carbon::now()->format('Y-m-d');
        //     // dd($dat);  
         
 
        //     $dat->save();
        //   }
            
        //     Mail::to($appointment->user->email)
        //     ->queue(new NewAppointment($appointment));
        // });

        

      $patientAppointmentss=PatientAppointment::all()->last();
    //   dd($patientAppointmentss);
        return redirect()->route('patient-appointments.show',$patientAppointmentss)->with('success', trans('Patient Appointment Created Successfully'));
        // return redirect()->route('patient-appointments.index')->with('success', trans('Patient Appointment Created Successfully'));
    }


public function calendar(){
    $events = array();
        $appointments=  PatientAppointment::all(); 
       
              foreach($appointments as $appointment){
                 $data[] = [
               
                'id' =>$appointment->id,
                'title' => $appointment->patient->name,
                'start' => $appointment->appointment_date.' '.$appointment->start_time,
                'end' => $appointment->appointment_date.' '.$appointment->end_time,
                'textColor' =>'#CBD5D4',
                ];
            }
         


         return view('patient-appointment.calendar', compact('data'));
}


    public function paidpayment($id)
    {
        
        $blog = PatientAppointment::findOrFail($id);
        // dd($blog);


        // $blog = PatientAppointment::find($id);
        $blog->status=1;
        $blog->save();
       
       
         $data = new paid_payment;
         
         $data->payment=$blog->payment;
         $data->user_id=$blog->user_id;

         $data->doctor_id=$blog->doctor_id;
         
         $data->appointment_id=$blog->id;
        //  $data->appointment_date=$blog->appointment_date;

         $user = auth()->user();
         $data->collected_by=$user->id;
         $data->status=0;
         $data->paid=0;
         $data->unpaid=$blog->payment;
         $data->date = Carbon::now()->format('Y-m-d');
// dd($user);
        //  dd($data);
         $data->save();
        return redirect()->route('patient-appointments.index')->with('success', trans('Paid payment Created Successfully'));
        
    }

    public function check_invoice($id)
    {


        $invoice = Invoice::where('appointment_id', $id)->get();
        // dd($invoice);
        if(!$invoice->isEmpty()){
            // dd(1);
        return redirect()->route('invoice2.index', [$id]);
        }
         else{
            // print('null');
        return redirect()->route('invoice2.create',$id);
             
         }
// dd($blog);
     
         
        // return redirect()->route('patient-appointments.index')->with('success', trans('Paid payment Created Successfully'));
        
    }


    public function check_perscription($id)
    {
        $user = Prescription::where('appointment_id', $id)->first();
        if(isset($user)){
            // print('exist');
            // {{ route('prescriptions.show', $prescription) }}
        return redirect()->route('prescriptions.show', $user);

        }
         else{
            // print('null');
        return redirect()->route('prescriptions.create',$id);
             
         }
// dd($blog);
     
         
        // return redirect()->route('patient-appointments.index')->with('success', trans('Paid payment Created Successfully'));
        
    }
    public function payment(Request $request)
    {
        $id = $request->id;
        $conversion = DoctorDetail::where('user_id',$id)->first();
        return ($conversion->doctor_fees);
    }

    public function patientdata(Request $request)
    {
        $no = $request->mr_no;
    //   dd( $no);
        $conversion = User::where('mr_no',$no )->orwhere('cnic',$no)->first();
        $array=[
        'name' => $conversion->name,
        'cnic' => $conversion->cnic,
        'age' => $conversion->age,
        'blood_group' => $conversion->blood_group,
        'phone' => $conversion->phone,
        'gender' => $conversion->gender,
        'address' => $conversion->address,
        
        ];
    return response()->json($array);
    }

    /**
     * Performs appointment booking
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bookAppointment(Request $request)
    {
        if ($request->lang)
            app()->setLocale($request->lang);

        $request->validate([
            'company_id' => ['required', 'integer'],
            // 'name' => ['required', 'string', 'max:255'],
            // 'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:14']
        ]);
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $request->request->add(['user_id' => $user->id]);
            $this->store($request);
        } else {
            $user = $this->registerNewPatient($request);
            $request->request->add(['user_id' => $user->id]);
            $this->store($request);
        }

        return response()->json(['message' => __('Appointment booked successfully!')], 200);
    }

    /**
     * Registers new patient
     *
     * @param Request $request
     * @return App\Models\User
     */
    private function registerNewPatient(Request $request)
    {
        $password = uniqid();
        $data = $request->only(['company_id', 'name', 'email', 'phone']);
        $data['status'] = '1';
        $data['password'] = bcrypt($password);
        $user = User::create($data);
        $role = Role::where('name', 'Patient')->first();
        $user->assignRole([$role->id]);
        $user->companies()->attach($user->company_id);

        Mail::to($user->email)
            ->queue(new NewUserCredential($user, $password));

        return $user;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PatientAppointment  $patientAppointment
     * @return \Illuminate\Http\Response
     */
    public function show(PatientAppointment $patientAppointment)
    {
       
        if ((auth()->user()->hasRole('Patient') && auth()->id() != $patientAppointment->user_id) || (auth()->user()->hasRole('Doctor') && auth()->id() != $patientAppointment->doctor_id))
            return redirect()->route('dashboard');
            $company = Company::find($patientAppointment->user->company_id);
           
            if($company != null){
            $company->setSettings();
            }
            $data = ApplicationSetting::where('id',1)->first();
            $gst_tax = $data->gst_tax;
            $currency = Currency::where('enabled',1)->first();
        return view('patient-appointment.show', compact('patientAppointment','company','data','currency','gst_tax'));
    }

   public function showevent($id){
    $patientAppointment = PatientAppointment::find($id);
    $company = Company::find(1);
    $company->setSettings();
    $data = ApplicationSetting::find(1);
    // dd($data);
    // echo $patientAppointment, $company;
    return view('patient-appointment.help', compact('patientAppointment','company','data'));
   }

   

    public function print($id)
    {
            $data = PatientAppointment::find($id);

            $company = Company::find($data->user->company_id);
            $company->setSettings();
        return view('patient-appointment.print', compact('data','company'));
    }

    public function delete_paid_payment(paid_payment $data){
        // dd("done");
        
        $data->delete();
        return redirect()->route('indexpaidpayments')->with('success', trans('Paid payment deleted Successfully'));
            }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PatientAppointment  $patientAppointment
     * @return \Illuminate\Http\Response
     */
    public function edit(PatientAppointment $patientAppointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PatientAppointment  $patientAppointment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PatientAppointment $patientAppointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PatientAppointment  $patientAppointment
     * @return \Illuminate\Http\Response
     */
    public function destroy(PatientAppointment $patientAppointment)
    {
        $patientAppointment->delete();
        return redirect()->route('patient-appointments.index')->with('success', trans('Patient Appointment Deleted Successfully'));
    }

    /**
     * makes time slots
     *
     * @param DoctorSchedule $doctorSchedule
     * @return \Illuminate\Http\Response
     */
    private function makeSlots(Request $request, DoctorSchedule $doctorSchedule)
    {
        $appointments = PatientAppointment::where('appointment_date', $request->appointmentDate)->get()->pluck('sequence')->all();
        $openTime = strtotime($doctorSchedule->start_time);
        $closeTime = strtotime($doctorSchedule->end_time);
        $avgAppointmentDuration = 60 * $doctorSchedule->avg_appointment_duration;
        $output = '<option value="">--' . __('Select') . '--</option>';

        $j = 0;
        // for ($i = $openTime; $i < $closeTime; $i += $avgAppointmentDuration) {
        //     $j++;
        //     if (in_array($j, $appointments))
        //         continue;
        //     if ($doctorSchedule->serial_type == 'Timestamp')
        //         $output .= '<option value="' . $j . '-' . date("H:i", $i) . '-' . date("H:i", $i + $avgAppointmentDuration) . '">' . date("H:i", $i) . ' - ' . date("H:i", $i + $avgAppointmentDuration) . '</option>';
        //     else
        //         $output .= '<option value="' . $j . '-' . date("H:i", $i) . '-' . date("H:i", $i + $avgAppointmentDuration) . '">' . $j . '</option>';
        // }

        for ($i = $openTime; $i < $closeTime; $i += $avgAppointmentDuration) {
            $j++;
            if (in_array($j, $appointments))
                continue;
            if ($doctorSchedule->serial_type == 'Timestamp')
                $output .= '<option value="' . $j . '-' . date("H:i", $i) . '-' . date("H:i", $i + $avgAppointmentDuration) . '">' . date("H:i", $i) . ' - ' . date("H:i", $i + $avgAppointmentDuration) . '</option>';
            else{
                // Format times in 12-hour with AM/PM
                $startTime = date("h:i A", $i);
                $endTime = date("h:i A", $i + $avgAppointmentDuration);
                $value = $j . '-' . $startTime . '-' . $endTime;
                $displayText = $value;

                $output .= '<option value="' . $j . '-' . date("H:i", $i) . '-' . date("H:i", $i + $avgAppointmentDuration) . '">' . $displayText . '</option>';
            }
              
        }


        return $output;
    }

    /**
     * validates form data
     *
     * @param Request $request
     * @return void
     */
    private function validation(Request $request)
    {
        $request->validate([
            // 'user_id' => ['required', 'integer', 'exists:users,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'appointment_date' => ['nullable', 'date', 'after_or_equal:today'],
            'appointment_slot' => ['required', 'string', function ($attribute, $value, $fail) {
                $times = explode('-', $value);
                if (sizeof($times) != 3 || !strtotime($times[1]) || !strtotime($times[2])) {
                    $fail('The ' . $attribute . ' is invalid.');
                }
            }],
            'problem' => ['nullable', 'string', 'max:1000']
        ]);
    }
}
