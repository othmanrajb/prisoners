<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prisoner;
class Prisonerscontroller extends Controller
{
   public function index(Request $request)
   {
        $search = $request->input('search');
        if($search){
            $prisoners = Prisoner::where('first_name', 'like', "%{$search}%")->get();
        }else{
            $prisoners = Prisoner::all();
        }
        return view ('index', compact('prisoners'));
   }
   public function create()
   {
    return view ('create');
   }
   public function store(Request $request)
   {

     
 $data = $request->validate( [
        'first_name'=> 'required',
        'last_name' => 'required|min:5',
        'national_id'=>'required',
        'prisoner_number'=> 'required',
        'cri_type'=> 'required',
        'entry_date'=> 'required',
        'date_of_birth'=> 'required',
        'phone_number'=> 'required',
        'prisoner_card_id'=> 'required|numeric',
        'prisoner_number'=> 'required',
        
           
    ]);

    Prisoner::create($data); 
 return redirect('/prisoners' );
}
public function show($id)
{
$pres = Prisoner::find($id);
 return view ('show',compact('pres'));
}


public function edit($id){
   $prisoner = prisoner::find($id);
   return view('edit',compact('prisoner'));
}

public  function update(request $request,$id){
   $data = $request->validate([
      'first_name'=>'required',
      'last_name'=> 'required|min:5',
      'national_id'=>'required|numeric',
      'prisoner_number'=>'required|numeric',
      'prisoner_card_id'=>'nullable|numeric',
      'phone_number'=>'required|numeric',
      'date_of_birth'=>'date',
      'is_active'=>'nullable|boolean',
      'prison_name'=>'required|numeric',
      'cri_type'=>'required|numeric',
   ]);
   // if($request->fails()){
   //    return redirect ()->back()->withErrors($request)->withInput();
   // }
 $prisoner = prisoner::find($id);
 $prisoner->update($data);
 return redirect('/prisoners');     
}
public  function destory($id){
   $prisoner = prisoner::find($id);
   $prisoner->delete();
   return redirect('/prisoners')->with('error','تم الحدف بنجاح');

}


}
