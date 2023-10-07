<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\PatientAppointment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class PatientDetailController extends Controller
{
    public $User_id = null;
    /**
     * Constructor
     */
    function __construct()
    {
        $this->middleware('permission:patient-detail-read|patient-detail-create|patient-detail-update|patient-detail-delete', ['only' => ['index','show']]);
        $this->middleware('permission:patient-detail-create', ['only' => ['create','store']]);
        $this->middleware('permission:patient-detail-update', ['only' => ['edit','update']]);
        $this->middleware('permission:patient-detail-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->export)
            return $this->doExport($request);

        $patientDetails = $this->filter($request)->paginate(10);
        return view('patient-detail.index', compact('patientDetails'));
    }

    /**
     * Performs exporting
     *
     * @param Request $request
     * @return void
     */
    private function doExport(Request $request)
    {
        return Excel::download(new UserExport($request, 'Patient'), 'Patients.xlsx');
    }

    /**
     * Filter function
     *
     * @param Request $request
     * @return Illuminate\Database\Eloquent\Builder
     */
    private function filter(Request $request)
    {
        if (auth()->user()->hasRole('Patient'))
            $query = User::role('Patient')->where('company_id', session('company_id'))->where('id', auth()->id())->latest();
        else
            $query = User::role('Patient')->where('company_id', session('company_id'))->latest();

        if ($request->name)
            $query->where('name', 'like', $request->name.'%');

        if ($request->phone)
            $query->where('phone', 'like', $request->phone.'%');

        if ($request->email)
            $query->where('email', 'like', $request->email.'%');

        return $query;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('patient-detail.create');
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
        $userData = $request->only(['name','email','phone','address','gender','blood_group','status']);
        $userData['company_id'] = session('company_id');
        $userData['password'] = bcrypt($request->password);
        if ($request->photo) {
            $userData['photo'] = 'storage/'.$request->photo->store('user-images');
        }
        if ($request->date_of_birth) {
            $userData['date_of_birth'] = Carbon::parse($request->date_of_birth);
        }

        if ($request->age) {
            $userData['age'] = $request->age;
        }

        if ($request->cnic) {
            $userData['cnic'] = $request->cnic;
        }

        DB::transaction(function () use ($userData) {
            $user = User::create($userData);
            $role = Role::where('name', 'Patient')->first();
            $user->assignRole([$role->id]);
            $user->companies()->attach(session('company_id'));
        });
        return redirect()->route('patient-details.index')->with('success', trans('Patient Added Successfully'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $patientDetail
     * @return \Illuminate\Http\Response
     */
    public function show(User $patientDetail)
    {
        if (auth()->user()->hasRole('Patient') && auth()->id() != $patientDetail->id)
            return redirect()->route('dashboard');

            $patient_id = $patientDetail->id;
            $patientappointments = PatientAppointment::where('user_id',$patient_id)->get();
            // $followup = PatientAppointment::where('user_id',$patient_id)->where('folloup_date')->get();
            
            $patientinvoices = Invoice::where('user_id',$patient_id)->get();
            // dd(  $patientappointments);
        return view('patient-detail.show', compact('patientDetail','patientappointments','patientinvoices'));

       
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $patientDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(User $patientDetail)
    {
        return view('patient-detail.edit',compact('patientDetail'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $patientDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $patientDetail)
    {
        $this->validation($request, $patientDetail->id);

        $userData = $request->only(['name','email','phone','address','gender','blood_group','status',]);
        if ($request->password)
            $userData['password'] = bcrypt($request->password);

        if ($request->photo)
            $userData['photo'] = 'storage/'.$request->photo->store('user-images');

        if ($request->date_of_birth)
            $userData['date_of_birth'] = Carbon::parse($request->date_of_birth);

        if ($request->age)
            $userData['age'] = $request->age;

            if ($request->cnic)
            $userData['cnic'] = $request->cnic;

        DB::transaction(function () use ($patientDetail, $userData) {
            $patientDetail->update($userData);
        });

        return redirect()->route('patient-details.index')->with('success', trans('Patient Updated Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $patientDetail
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $patientDetail)
    {
        $patientDetail->delete();
        return redirect()->route('patient-details.index')->with('success', trans('Patient Deleted Successfully'));
    }

    /**
     * validation check for create & edit
     *
     * @param Request $request
     * @param integer $id
     * @return void
     */
    private function validation(Request $request, $id = 0)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$id, 'max:255'],
            'phone' => ['nullable', 'string', 'max:14'],
            'gender' => ['nullable', 'in:male,female'],
            'blood_group' => ['nullable', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'address' => ['nullable', 'string', 'max:1000'],
            'date_of_birth' => ['nullable', 'date'],
            'status' => ['required', 'in:0,1']
        ]);

        if (empty($id)) {
            $request->validate([
                'password' => ['required', 'string', 'min:8', 'max:255']
            ]);
        } else {
            $request->validate([
                'password' => ['nullable', 'string', 'min:8', 'max:255']
            ]);
        }
    }


    public function storeNewPatient(Request $request){

         
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],   // required and email format validation
            'gender' => ['required', 'in:male,female,other'],

        ]); // create the validations


        if ($validator->fails())   //check all validations are fine, if not then redirect and show error messages
        {
            return response()->json($validator->errors(),422);
          
        }

        $userData = $request->only(['name','phone','gender']);
        $userData['company_id'] = session('company_id');
        if ($request->age) {
            $userData['age'] = $request->age;
        }
        if ($request->date_of_birth) {
            $userData['date_of_birth'] = $request->date_of_birth;
        }
        
        if ($request->cnic) {
            $exists = User::where('cnic',$request->cnic)->first();
            if($exists){
                return response()->json(['message'=>'CNIC Already Exists'],422);  
            }
            $userData['cnic'] = $request->cnic;
        }
           $userData['status'] = '1';

         
           try {
    DB::transaction(function () use ($request,$userData) {
        $user = User::create($userData);
        $role = Role::where('name', 'Patient')->first();
        $user->assignRole([$role->id]);
        $user->companies()->attach(session('company_id'));
         $this->User_id = $user->id;

            });
} catch (Exception $e) {
    return response()->json("Patient Not Added Successfully.Something Went Wrong",422); 
}
$patient_array = array();
$patients = User::role('Patient')->where('company_id', session('company_id'))->orderBy('name')->get(['id', 'name']);
foreach ($patients as $key => $value) {
    $patient_array[] = [
        'id'=>$value->id,
        'name'=>$value->name,
    ];
}

return response()->json(["status"=>true,'user_id'=>$this->User_id,'patients'=>$patient_array,"message" => __('Patient Added Successfully')]);


    }
}
