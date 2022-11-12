<?php

namespace App\Http\Controllers;
use App\Models\HospitalInventory;
use App\Models\InventoryCategory;
use App\Models\Uom;


use Illuminate\Http\Request;

class HospitalInventoryController extends Controller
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
        $hospitalInventorys = HospitalInventory::paginate(10);
        
    
        return view('hospital-inventory.index',compact('hospitalInventorys'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


     
    public function create()
    {
        $data = InventoryCategory::all();
        $Uom = Uom::all();

        return view('hospital-inventory.create', ['data'=>$data,'Uom' => $Uom]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $this->validation($request);

        $data = $request->only(['name','category_id']);
    
        $data['company_id'] = session('company_id');
        $data['quantity'] = 0;
        $data['cost'] = 0;
        $data['price'] = 0;
        $data['type'] = $request->in_type;
        $data['uom_id'] = $request->uom_id;
        // dd($data);
        // exit;
        HospitalInventory::create($data);

        return redirect()->route('hospital-inventory.index')->with('success', trans('inventory Created Successfully'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\HospitalInventory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function show(HospitalInventory $hospitalInventory)
    {
        return view('hospital-inventory.show',compact('hospitalInventory'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\HospitalInventory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function edit(HospitalInventory $hospitalInventory)
    {
        $data = InventoryCategory::all();
        $Uom = Uom::all();
       

        return view('hospital-inventory.edit',compact('hospitalInventory','data','Uom'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\HospitalInventory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, HospitalInventory $hospitalInventory)
    {
        $this->validation($request, $hospitalInventory->id);
        // $data = $request->all();
        $data = $request->only(['name', 'category_id']);
        // $data['quantity'] = 0;
        $data['cost'] = 0;
        $data['price'] = 0;
        $data['type'] = $request->in_type;
        $data['uom_id'] = $request->uom_id;
        // dd( $data);
        // exit;
        $hospitalInventory->update($data);
        return redirect()->route('hospital-inventory.index')->with('success', trans('Inventory Updated Successfully'));
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\HospitalInventory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(HospitalInventory $hospitalInventory)
    {
        // if ($hospitalInventory->doctorDetails()->exists())
        //     return redirect()->route('hospital-inventory.index')->with('error', trans('Inventory cannot be deleted'));

        $hospitalInventory->delete();
        return redirect()->route('hospital-inventory.index')->with('success', trans('Inventory Deleted Successfully'));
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
            'name' => ['required', 'unique:hospital_inventory,name,'.$id, 'string', 'max:255'],
            'quantity' => ['nullable', 'string', 'max:1000'],
            'Category' => ['nullable', 'text', 'max:1000'],

            // 'status' => ['required', 'in:0,1']
        ]);
    }
}

