<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Procedure;
use App\Models\Uom;
use App\Models\procedureCategory;
class ProcedureController extends Controller
{
    public function index(Request $request)
    {
    //    dd(2);
        $data = Procedure::paginate(15);
        
        return view('procedure.index', compact('data'));
    }



    public function create()
    {
        $Uom = Uom::all();
        $procedureCategory = procedureCategory::all();
        // dd($procedureCategory);
        return view('procedure.create', compact('Uom' , 'procedureCategory'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'price' => 'required',
            'uom_id' => 'required',
            'category_id' => 'required',
        ]);
       

        $data = $request->all();
       
        Procedure::create($data);
        return redirect()->route('procedure-index')->with('success', trans('Procedure Added Successfully'));
    }


    public function edit($id)
    {
        $data=Procedure::find($id);
        $Uom = Uom::all();
        $procedureCategory = procedureCategory::all();
        return view('procedure.edit',compact('data','Uom','procedureCategory'));
    }


    public function update(Request $request, $id){

        $data = Procedure::find($id);
        // dd($data);
        $input = $request->all();
      
        
        $data->update($input);
        return redirect('/procedure-index')->with('success', trans('Procedure Updated Successfully'));
    
         }

         public function delete($id)
         {
                     $data = Procedure::find($id);
                 $data->delete();
             return redirect()->route('procedure-index')->with('success', trans('Procedure Deleted Successfully'));
         }

}
