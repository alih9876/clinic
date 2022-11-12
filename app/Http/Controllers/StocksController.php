<?php

namespace App\Http\Controllers;
use App\Models\Stock;
use App\Models\HospitalInventory;

use Illuminate\Http\Request;

class StocksController extends Controller
{
    //
    // function __construct()
    // {
    //     parent::__construct();
    // }


    public function index($inventory_id)
    {
    //    $stocks = Stock::paginate(10);
       $stocks = Stock::where('inventory_id',$inventory_id)->get();
       $data = HospitalInventory::where('id',$inventory_id)->first();
       
       return view('stock.index',compact('stocks','inventory_id','data'));
   }

   public function create($inventory_id)
   {
      
    //    $data = HospitalInventory::where('id',$inventory_id)->get();
       $data = HospitalInventory::where('id',$inventory_id)->first();
       return view('stock.create', ['data'=>$data,'inventory_id' => $inventory_id]);
   }

   public function store(Request $request,$inventory_id)
   {
    $sum=0;
    //    $data['company_id'] = session('company_id');
       $data['quantity'] = (int)$request->quantity;
       $data['price'] =$request->price;
       $data['inventory_id'] =(int)$inventory_id;
       $data['cost'] =  $data['price']/ $data['quantity'];
       $data['sale_price'] =$request->sale_price;
       $data['user_id'] =auth()->user()->id;
       $data['date'] =$request->date;
       $data['sale_price'] =$request->sale_price;

       $inventory = HospitalInventory::find($inventory_id);
       $in_quantity=$inventory->quantity;
       $data2['cost']= (String)$data['cost'];
       $data2['price']= $data['sale_price'];
       $quantity=(int)$data['quantity'];
       $data2['quantity'] = $in_quantity + $quantity;
    //    dd(  $data2);
    //    exit;
         $inventory->update($data2);
       Stock::create($data);

       return redirect()->route('stock.index',$inventory_id)->with('success', trans('Stock Created Successfully'));
   }




   public function edit($id,$inventory_id)
   {
    // dd($inventory_id);
    // exit;
    //    $data = HospitalInventory::where('id',$inventory_id)->get();
       $data = HospitalInventory::where('id',$inventory_id)->first();
    //    $stock= Stock::where('id',$id)->get();
       $stock= Stock::where('id',$id)->first();
       return view('stock.edit',compact('stock','data','id','inventory_id'));
   }

   public function update(Request $request,$id,$inventory_id)
   {
        $total=0;
       $this->validation($request, $id);
       $stock = Stock::find($id);
       $old_quantity = (int)$request->old_quantity;
    //    dd($old_quantity);
    //    exit;
       $data['quantity'] = (int)$request->quantity;
       $data['price'] =$request->price;
       $data['inventory_id'] =(int)$inventory_id;
       $data['cost'] =  $data['price']/ $data['quantity'];
       $data['sale_price'] =$request->sale_price;
       $data['user_id'] =auth()->user()->id;
       $data['date'] =$request->date;
       $data['sale_price'] =$request->sale_price;
  
       $inventory = HospitalInventory::find($inventory_id);
       $in_quantity=$inventory->quantity;
       $data2['cost']= (String)$data['cost'];
       $data2['price']= $data['sale_price'];
       $quantity=(int)$data['quantity'];
       if($quantity > $old_quantity){
        $total= $quantity - $old_quantity;
        $data2['quantity'] = $in_quantity + $total;
       }
       else if($quantity < $old_quantity){
        $total= $old_quantity - $quantity;
        $data2['quantity'] = $in_quantity - $total;
       }
       else{
        $data2['quantity'] = $in_quantity;
       }
    //    dd($data2);
    //    exit;
       $inventory->update($data2);
       $stock->update($data);
       return redirect()->route('stock.index',$inventory_id)->with('success', trans('Stock Updated Successfully'));
   }


   public function destroy($id,$inventory_id)
   {
       $net_quantity = 0;
       $inventory = HospitalInventory::find($inventory_id);
       $in_quantity=$inventory->quantity;
       $stock = Stock::find($id);
       $stock_quantity = $stock->quantity;
       $net_quantity = $in_quantity - $stock_quantity;
       $data['quantity'] = $net_quantity;
       $inventory->update($data);
    //    dd( $net_quantity);
    //    exit;
       $stock->delete();
       return redirect()->route('stock.index',$inventory_id)->with('success', trans('Stock Deleted Successfully'));
   }




   private function validation(Request $request, $id = 0)
    {
        $request->validate([
            'quantity' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'string', 'max:1000'],
            'sale_price' => ['required', 'string', 'max:1000'],
        ]);
    }

}
