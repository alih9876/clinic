<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Procedure;
use Validator;
use App\Models\Uom;
use Illuminate\Support\Facades\DB;
use App\Models\procedureCategory;
class ProcedureController extends Controller
{
    public $Procedure_id = null;
     public $Procedure_price = null;
    public function index(Request $request)
    {
    //    dd(2);
        $data = Procedure::all();
        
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




         public function storeNewProcedure(Request $request){

         
            $validator = Validator::make($request->all(), [
                'procedure_name' => ['required', 'string', 'max:255'],   // required and email format validation
                'price' => ['required', 'string', 'max:255'],
                'doctor_share' => ['required', 'integer'],
                'uom_id' => ['required', 'integer'],
                'category_id' => ['required', 'integer'],
    
            ]); // create the validations
    
    
            if ($validator->fails())   //check all validations are fine, if not then redirect and show error messages
            {
                return response()->json($validator->errors(),422);
              
            }
    
            $procedureData = $request->only(['price','doctor_share']);
            if ($request->procedure_name) {
                $procedureData['name'] = $request->procedure_name;
            }
            if ($request->uom_id) {
                $procedureData['uom_id'] = $request->uom_id;
            }
            if ($request->category_id) {
                $procedureData['category_id'] = $request->category_id;
            }
            $date = \Carbon\Carbon::now()->toDateTimeString();
            $procedureData['created_at'] = $date;
            $procedureData['updated_at'] = $date;
    
             
               try {
        DB::transaction(function () use ($request,$procedureData) {
            $procedure = Procedure::create($procedureData);
             $this->Procedure_id = $procedure->id;
             $this->Procedure_price = $procedure->price;
    
                });
    } catch (Exception $e) {
        return response()->json("Procedure Not Added Successfully.Something Went Wrong",422); 
    }
    $procedure_array = array();
    $procedures = Procedure::all();
    foreach ($procedures as $key => $value) {
        $procedure_array[] = [
            'id'=>$value->id,
            'name'=>$value->name,
        ];
    }
    
    return response()->json(["status"=>true,'procedure_id'=>$this->Procedure_id,'procedure_price'=>$this->Procedure_price,'procedures'=>$procedure_array,"message" => __('Procedure Added Successfully')]);
    
    
        }


}
