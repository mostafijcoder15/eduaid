<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\Model\Lead_status;

class LeadStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::id()==1){
           $lead_status = Lead_status::with(['user'])->orderBy('id','DESC')->get(); 
        } else {
            $lead_status = Lead_status::with(['user'])->where('created_by',Auth::id())->orderBy('id','DESC')->get(); 
        }
        $page_name="Lead Status";
        $page_title="Revinr CRM || Lead Status";
        return view('admin.lead_status.index',compact('lead_status','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name="Lead Status Create";
        $page_title="Revinr CRM || Lead Status Create";
        return view('admin.lead_status.create',compact('page_name','page_title'));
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
            ],[
                'name.required' => 'Lead Status Name is Required !',
            ]
        );
        $new_lead_status                =   Lead_status::where('status',1)->orderBy('serial','desc')->first();
        $lead_status                    =   new Lead_status;
        $lead_status->name              =   $request->name;
        $lead_status->serial            =   $new_lead_status->serial+1;
        $lead_status->status            =   0;
        $lead_status->created_by        =   Auth::id();
        $lead_status->created_at        =   date('Y-m-d h:i:s',time());
        $lead_status->save();
        return redirect()->action('Admin\LeadStatusController@index')->with('success','Lead Status created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name= "Lead Status Edit";
        $lead_status = Lead_status::find($id);
        $page_title="Revinr CRM || Lead Status Edit";
        return view('admin.lead_status.edit',compact('lead_status','page_name','page_title'));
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
            ],[
                'name.required' => 'Lead Status Name is Required !',
            ]
        );
        $lead_status                    =   Lead_status::find($id);
        $lead_status->name              =   $request->name;
        $lead_status->updated_at        =   date('Y-m-d h:i:s',time());
        $lead_status->save();
        return redirect()->action('Admin\LeadStatusController@index')->with('success','Lead Status updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $lead_status= Lead_status::find($id);
        $lead_status->delete();
        return redirect()->route('lead_status_list')->with('success','Lead Status deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('lead_statuses')->where('id',$id)->update(array($field_name=>$value));
    }
}
