<?php

namespace App\Http\Controllers;
use App\Models\Uom;
use Illuminate\Http\Request;

class UomController extends Controller
{
    


    public function index(Request $request)
    {
       
        $uom = Uom::paginate(15);
        
        return view('uom.index', compact('uom'));
    }


    public function create()
    {
        
        return view('uom.create');
    }

    public function store(Request $request)
    {
        $this->validation($request);
        $data = $request->only(['name',]);
        // $accountHeader = AccountHeader::find($request->account_name);
        // $data['account_name'] = $accountHeader->name;
        // $data['account_type'] = $accountHeader->type;
        
        // $data['company_id'] = session('company_id');
        Uom::create($data);
        return redirect()->route('uom-index')->with('success', trans('UOM Added Successfully'));
    }

    public function edit($id)
    {
        $uom=Uom::find($id);
        return view('uom.edit',compact('uom'));
    }





    public function update(Request $request, $id){

        $data = Uom::find($id);
        // dd($data);
        $input = $request->only(['name']);
        // if($image = $req->file('image')){
        //     $path= 'image';
        //     $ImageName = date('YmdHis') . ".". $image->getclientOriginalExtension();
        //     $image->move($path,$ImageName);
        //     $input['image']="$ImageName";
        // }
        
        $data->update($input);
        return redirect('/uom-index');
    
         }
    
        //  function showData($id){
        //     $data=hotelbooking::find($id);
        //     return view('hoteladmin.update',['data'=>$data]);
        //     }
        public function delete($id)
        {
            // if ($hospitalInventory->doctorDetails()->exists())
                // return redirect()->route('hospital-inventory.index')->with('error', trans('Inventory cannot be deleted'));
                $data = Uom::find($id);
                $data->delete();
            return redirect()->route('uom-index')->with('success', trans('UOM Deleted Successfully'));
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
