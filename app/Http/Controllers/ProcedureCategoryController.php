<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\procedureCategory;
class ProcedureCategoryController extends Controller
{
    public function index(Request $request)
    {
    //    dd(2);
        $data = procedureCategory::paginate(15);
        
        return view('procedure_category.index', compact('data'));
    }


    public function create()
    {
        
        return view('procedure_category.create');
    }


    public function store(Request $request)
    {
        $this->validation($request);
        $data = $request->only(['name',]);
       
        procedureCategory::create($data);
        return redirect()->route('procedurecategory-index')->with('success', trans('Procedure Category Added Successfully'));
    }


    public function edit($id)
    {
        $data=procedureCategory::find($id);
        return view('procedure_category.edit',compact('data'));
    }

    public function update(Request $request, $id){

        $data = procedureCategory::find($id);
        // dd($data);
        $input = $request->only(['name']);
      
        
        $data->update($input);
        return redirect('/procedurecategory-index')->with('success', trans('Procedure Category Updated Successfully'));
    
         }


         public function delete($id)
         {
                     $data = procedureCategory::find($id);
                 $data->delete();
             return redirect()->route('procedurecategory-index')->with('success', trans('Procedure Category Deleted Successfully'));
         }



    private function validation(Request $request, $id = 0)
    {
        $request->validate([
            // 'name' => ['required', 'unique:hospital_inventory,name,'.$id, 'string', 'max:255'],
            // 'quantity' => ['nullable', 'string', 'max:1000'],
            'name' => ['required', 'string', 'max:1000'],

            // 'status' => ['required', 'in:0,1']
        ]);
    }
}
