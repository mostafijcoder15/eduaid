<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use App\Model\Service;
use App\Model\Service_status;
use App\Model\Lead_status;
use App\Model\Country;
class ServiceStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        $service_statuses = Service_status::with(['service'])->orderBy('id','DESC')->get();
        $page_name="Service Statuses";
        $page_title="Revinr CRM || Service Statuses";
        return view('admin.service_status.index',compact('service_statuses','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $services = Service::where('parent_id',0)->where('status',1)->orderBy('id','DESC')->get();
        $page_name="Service Status Create";
        $countries=Country::where('service_country',1)->get();
        $lead_status=Lead_status::where('status',1)->get();
        $page_title="Revinr CRM || Service Status Create";
        return view('admin.service_status.create',compact('services','page_name','page_title','countries','lead_status'));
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
                'service_id' => 'required',
                'lead_status' => 'required',
            ],[
                'name.required' => 'Documnet Name is Required !',
                'service_id.required' => 'Service Selection is Required !',
            ]
        );
        $service_status                     =   new Service_status;
        $service_status->name               =   $request->name;
        if($request->sub_group !=0){
            $service_status->service_id         =   $request->sub_group;
        } else {
            $service_status->service_id         =   $request->service_id;
        }
        $service_status->serial             =   100;
        $service_status->status             =   0;
        $service_status->lead_status        = $request->lead_status;
        $service_status->created_by         =   Auth::id();
        $service_status->created_at         =   date('Y-m-d h:i:s',time());
        $service_status->save();
        return redirect()->action('Admin\ServiceStatusController@index')->with('success','Service Status created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name= "Service Status Edit";
        $lead_status=Lead_status::where('status',1)->get();
        $service_status = Service_status::find($id);
        $service  = $service_status->service_id;
        $service_details= Service::find($service);
        if($service_details->parent_id ==0){
            $service_id = $service_details->id;
            $sub_id     = 0;
        } else {
            $service_id = $service_details->parent_id;
            $sub_id     = $service_details->id;
        }
        $country_id = $service_details->country_id;
        $services = Service::where('parent_id',0)->where('status',1)->orderBy('id','DESC')->get();
        $sub_groups = Service::where('parent_id','=',$service_id)->where('status',1)->orderBy('id','DESC')->get();
        $page_title="Revinr CRM || Service Status Edit";
        $countries=Country::where('service_country',1)->get();
        return view('admin.service_status.edit',compact('services','page_name','page_title','service_status','countries','service_id','country_id','sub_groups','sub_id','lead_status'));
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
                'service_id' => 'required',
                'lead_status' => 'required',
            ],[
                'name.required' => 'Documnet Name is Required !',
                'service_id.required' => 'Service Selection is Required !',
            ]
        );
        $service_status                     =   Service_status::find($id);
        $service_status->name               =   $request->name;
        //dd($request->sub_group);
        if($request->sub_group !=0){
            $service_status->service_id         =   $request->sub_group;
        } else {
            $service_status->service_id         =   $request->service_id;
        }
        $service_status->lead_status        = $request->lead_status;
        $service_status->updated_at         =   date('Y-m-d h:i:s',time());
        $service_status->update();
        return redirect()->action('Admin\ServiceStatusController@index')->with('success','Service Status Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $service_status =   Service_status::find($id);
        $service_status->delete();
        return redirect()->route('service_status')->with('success','Service Status deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('service_statuses')->where('id',$id)->update(array($field_name=>$value));
    }
    public function get_sub_group_by_service($id){
        $services = Service::where('parent_id',$id)->get();
        $val =0;
        $str ="<option value=".$val.">Select A Group</option>";
        foreach($services as $service){
            $str .="<option value=". $service->id.">".$service->name."</option>";
        }
        echo $str;
    }


    
}
