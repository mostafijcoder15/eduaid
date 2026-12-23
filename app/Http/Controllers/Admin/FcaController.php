<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Fca;

class FcaController extends Controller
{
    
    public function index()
    {
        $fca         =   Fca::orderBy('name','DESC')->get();
        $page_name      =   "FCA List";
        $page_title     =   "Revinr CRM || FCA List";
        return view('admin.fca.index',compact('fca','page_name','page_title'));
    }

     
    public function create()
    {
        $page_name      =   "FCA Create";
        $page_title     =   "Revinr CRM || FCA Create";  
        return view('admin.fca.create',compact('page_name','page_title'));
    }

    
    public function store(Request $request)
    {
       $this->validate($request, 
            [
                'name' => 'required',
                
            ],[
                'name.required' => 'Name is Required !',
               
            ]
        );
        $fca                      =   new Fca;
        $fca->name                =   $request->name; 
        $fca->company_name        =   $request->company_name; 
        $fca->phone               =   $request->phone; 
        $fca->address              =   $request->address; 
        $fca->created_at          =   date('Y-m-d h:i:s',time());
        $fca->save();
        return redirect()->action('Admin\FcaController@index')->with('success','FCA created successfully');
    }

    
    public function show($id)
    {
        
    }

    
    public function edit($id)
    {
        $page_name      =   "FCA Edit";
        $fca        =   Fca::find($id); 
        $page_title     =   "Revinr CRM || FCA Edit";
        return view('admin.fca.edit',compact('fca','page_name','page_title'));
    }

     
    public function update(Request $request, $id)
    {
        $this->validate($request, 
            [
                'name' => 'required',
                
            ],[
                'name.required' => 'Name is Required !',
               
            ]
        );
        $fca                      =   Fca::find($id);
        $fca->name                =   $request->name;
        $fca->company_name        =   $request->company_name; 
        $fca->phone               =   $request->phone; 
        $fca->address              =   $request->address;
        $fca->updated_at          =   date('Y-m-d h:i:s',time());
        $fca->save();
        return redirect()->action('Admin\FcaController@index')->with('success','FCA Updated successfully');
    }

    
    public function destroy($id)
    {
        $fca= Fca::find($id);
        $fca->delete();
        return redirect()->route('fca-list')->with('success','FAC deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        \DB::table('fcas')->where('id',$id)->update(array($field_name=>$value));
    }
}
