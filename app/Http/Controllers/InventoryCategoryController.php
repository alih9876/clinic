<?php

namespace App\Http\Controllers;
use App\Models\InventoryCategory;

use Illuminate\Http\Request;

class InventoryCategoryController extends Controller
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
        $InventoryCategorys = InventoryCategory::paginate(10);
        
    
        return view('inventory-categories.index',compact('InventoryCategorys'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('inventory-categories.create');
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

        $data = $request->only(['name']);
        // $data['company_id'] = session('company_id');
        InventoryCategory::create($data);

        return redirect()->route('inventory-category.index')->with('success', trans('inventory Created Successfully'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InventoryCategory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function show(InventoryCategory $inventoryCategory)
    {
        return view('inventory-categories.show',compact('inventoryCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\HospitalInventory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function edit(InventoryCategory $inventoryCategory)
    {
        return view('inventory-categories.edit',compact('inventoryCategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InventoryCategory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InventoryCategory $inventoryCategory)
    {
        $this->validation($request, $inventoryCategory->id);
        // $data = $request->all();
        $data = $request->only(['name']);
        $inventoryCategory->update($data);
        return redirect()->route('inventory-category.index')->with('success', trans('Inventory category Updated Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\HospitalInventory  $hospitalInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(InventoryCategory $inventoryCategory)
    {
        // if ($InventoryCategorys->doctorDetails()->exists())
            // return redirect()->route('inventory-category.index')->with('error', trans('Inventory cannot be deleted'));

            $inventoryCategory->delete();
        return redirect()->route('inventory-category.index')->with('success', trans('Inventory category Deleted Successfully'));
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

