<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use App\Model\Country;
use App\Model\State;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $states         =   State::with(['country'])->orderBy('id','DESC')->get();
        $page_name      =   "States";
        $page_title     =   "Revinr CRM || States";
        return view('admin.state.index',compact('states','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries      =    Country::where('service_country',1)->get();
        $page_name      =   "State Create";
        $page_title     =   "Revinr CRM || State Create";
        return view('admin.state.create',compact('page_name','page_title','countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, 
            [
                'name' => 'required',
                'country_id' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'country_id.required' => 'Country is Required !',
            ]
        );
        $state                      =   new State;
        $state->name                =   $request->name;
        $state->country_id          =   $request->country_id;
        $state->created_at          =   date('Y-m-d h:i:s',time());
        $state->save();
        return redirect()->action('Admin\StateController@index')->with('success','State created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name      =   "State Edit";
        $state          =   State::find($id);
        $countries      =   Country::where('service_country',1)->get();
        $page_title     =   "Revinr CRM || State Edit";
        return view('admin.state.edit',compact('state','page_name','page_title','countries'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, 
            [
                'name' => 'required',
                'country_id' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'country_id.required' => 'Country is Required !',
            ]
        );
        $state                      =   State::find($id);
        $state->name                =   $request->name;
        $state->country_id          =   $request->country_id;
        $state->updated_at          =   date('Y-m-d h:i:s',time());
        $state->save();
        return redirect()->action('Admin\StateController@index')->with('success','State Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $state= State::find($id);
        $state->delete();
        return redirect()->route('state_list')->with('success','State deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('states')->where('id',$id)->update(array($field_name=>$value));
    }
}
