<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\SurveyerList;

class SurveyerController extends Controller
{
     
    public function index()
    {
        $surveyer         =   SurveyerList::orderBy('name','DESC')->get();
        $page_name      =   "Surveyer List";
        $page_title     =   "Revinr CRM || Surveyer List";
        return view('admin.surveyer.index',compact('surveyer','page_name','page_title'));
    }

     
    public function create()
    {
        $page_name      =   "Surveyer List";
        $page_title     =   "Revinr CRM || Surveyer Create";  
        return view('admin.surveyer.create',compact('page_name','page_title'));
    }

    
    public function store(Request $request)
    {
       $this->validate($request, 
            [
                'name' => 'required',
                
            ],[
                'name.required' => 'Surveyer Name is Required !',
               
            ]
        );
        $surveyer                      =   new SurveyerList;
        $surveyer->name                =   $request->name;
        $surveyer->company_name        =   $request->company_name;
        $surveyer->created_at          =   date('Y-m-d h:i:s',time());
        $surveyer->save();
        return redirect()->action('Admin\SurveyerController@index')->with('success','surveyer created successfully');
    }

    
    public function show($id)
    {
        
    }

    
    public function edit($id)
    {
        $page_name      =   "Surveyer Edit";
        $surveyer        =   SurveyerList::find($id); 
        $page_title     =   "Revinr CRM || Surveyer Edit";
        return view('admin.surveyer.edit',compact('surveyer','page_name','page_title'));
    }

   
    public function update(Request $request, $id)
    {
        $this->validate($request, 
            [
                'name' => 'required',
                
            ],[
                'name.required' => 'Surveyer Name is Required !',
               
            ]
        );
        $surveyer                      =   SurveyerList::find($id);
        $surveyer->name                =   $request->name;
        $surveyer->company_name        =   $request->company_name;
        $surveyer->updated_at          =   date('Y-m-d h:i:s',time());
        $surveyer->save();
        return redirect()->action('Admin\SurveyerController@index')->with('success','Surveyer Updated successfully');
    }

     
    public function destroy($id)
    {
        $surveyer= SurveyerList::find($id);
        $surveyer->delete();
        return redirect()->route('surveyer-list')->with('success','Surveyer deleted successfully');
    }


    public function update_status($id,$value,$field_name){
        \DB::table('surveyer_lists')->where('id',$id)->update(array($field_name=>$value));
    }
}
