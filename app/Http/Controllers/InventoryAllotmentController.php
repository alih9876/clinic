<?php

namespace App\Http\Controllers;
use App\Models\HospitalInventory;
use App\Models\InventoryAllotment;

use App\Models\InventoryCategory;
use App\Models\DoctorDetail;
use Illuminate\Support\Carbon;

use Illuminate\Http\Request;

class InventoryAllotmentController extends Controller
{
    /**
     * Constructor
     */
    // function __construct()
    // {
    //     $this->middleware('permission:hospital-inventory-read|hospital-inventory-create|hospital-inventory-update|hospital-inventory-delete', ['only' => ['index','show']]);
    //     $this->middleware('permission:hospital-inventory-create', ['only' => ['create','store']]);
    //     $this->middleware('permission:hospital-inventory-update', ['only' => ['edit','update']]);
    //     $this->middleware('permission:hospital-inventory-delete', ['only' => ['destroy']]);
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
     {
        // $data = HospitalInventory::all();
        // return veiw('hospital-inventory.index', ['HospitalInventory'=>$data]);
        $inventoryallotments = InventoryAllotment::paginate(15);
        return view('inventory-allotment.index',compact('inventoryallotments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


     
    public function create()
    {
        $data = DoctorDetail::all();
$pick = HospitalInventory::all();
        return view('inventory-allotment.create',['data'=>$data], ['pick'=>$pick]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // $this->validation($request);

        $data = $request->only(['inventory_id', 'quantity','location' , 'doctor_id','date']);
        $pick = HospitalInventory::find($request->inventory_id);
        if($request->quantity <= $pick->quantity  ){

        InventoryAllotment::create($data);
        return redirect()->route('inventory-allotment.index')->with('success', trans('inventory Created Successfully'));
    }
        else{
            return redirect()->back()->withErrors(['quantity' => 'The quantity you entered is not available']);
    
}
}

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InventoryAllotment  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function show(InventoryAllotment $inventoryAllotment)
    {
        return view('inventory-allotment.show',compact('inventoryAllotment'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InventoryAllotment  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function edit(InventoryAllotment $inventoryAllotment)
    {
        $data = DoctorDetail::all();
        $pick = HospitalInventory::all();

        return view('inventory-allotment.edit',compact('inventoryAllotment','pick','data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InventoryAllotment  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InventoryAllotment $inventoryAllotment)
    {
        $this->validation($request, $inventoryAllotment->id);
        // $data = $request->all();
        $data = $request->only([ 'inventory_id','location', 'quantity',  'date', 'doctor_id']);
        $pick = HospitalInventory::find($request->inventory_id);
        if($request->quantity <= $pick->quantity  ){
      $item =  $inventoryAllotment->update($data);
        // $item = $inventoryAllotment;
        // dd($data);
        return redirect()->route('inventory-allotment.index')->with('success', trans('Inventory Updated Successfully'));
    }
    else{
        return redirect()->back()->withErrors(['quantity' => 'The quantity you entered is not available']);
    }
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InventoryAllotment  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(InventoryAllotment $inventoryAllotment)
    {
        // if ($hospitalInventory->doctorDetails()->exists())
            // return redirect()->route('hospital-inventory.index')->with('error', trans('Inventory cannot be deleted'));

            $inventoryAllotment->delete();
        return redirect()->route('inventory-allotment.index')->with('success', trans('Inventory Deleted Successfully'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    private function validation(Request $request, $id = 0)
    {
        $request->validate([
            // 'name' => ['required', 'unique:hospital_inventory,name,'.$id, 'string', 'max:255'],
            // 'quantity' => ['nullable', 'string', 'max:1000'],
            'Category' => ['nullable', 'text', 'max:1000'],

            // 'status' => ['required', 'in:0,1']
        ]);
    }
}
