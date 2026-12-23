<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Account_head;
use App\Model\Country;
use App\Model\Service;
use App\Model\Service_status;
use Auth;
use DB;
use Illuminate\Http\Request;
class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(Auth::id()==1){
            $services = Service::with(['user','country','parent','acc_head'])->orderBy('id','DESC')->get(); 
        } else {
            $services = Service::with(['user','country','parent','acc_head'])->where('created_by',Auth::id())->orderBy('id','DESC')->get();
        }
        //dd($services);
        $page_name="Services";
        $page_title="Revinr CRM || Services";
        return view('admin.service.index',compact('services','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $account_heads  =       Account_head::where('type_id',4)->get();
        $countries      =       Country::where('service_country',1)->get();
        $parents        =       Service::where('parent_id',0)->get();
        $page_name="Service Create";
        $page_title="Revinr CRM || Service Create";
        return view('admin.service.create',compact('page_name','page_title','countries','parents','account_heads'));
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
                'description' => 'required',
                'country_id' => 'required',
                'account_id' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'description.required' => 'Service Description is Required !',
                'country_id.required' => 'Country is Required !',
                'account_id.required' => 'Account Head is Required !',
            ]
        );
        $service = new Service;
        $service->name              =   $request->name;
        $service->description       =   $request->description;
        $service->country_id        =   $request->country_id;
        $service->account_id        =   $request->account_id;
        $service->parent_id         =   $request->parent_id;
        $service->status            =   0;
        $service->created_by        =   Auth::id();
        $service->created_at        =   date('Y-m-d h:i:s',time());
        $service->save();
        return redirect()->action('Admin\ServiceController@index')->with('success','Service created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $account_heads  =       Account_head::where('type_id',4)->get();
        $page_name= "Service Edit";
        $service = Service::find($id);
        $countries      =       Country::where('service_country',1)->get();
        $parents        =       Service::where('parent_id',0)->get();
        $page_title="Revinr CRM || Service Edit";
        return view('admin.service.edit',compact('service','page_name','page_title','countries','parents','account_heads'));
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
                'description' => 'required',
                'account_id' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'description.required' => 'Service Description is Required !',
                'country_id.required' => 'Country is Required !',
                'account_id.required' => 'Account Head is Required !',
            ]
        );
        $service = Service::find($id);
        $service->name              =   $request->name;
        $service->description       =   $request->description;
        if($request->country_id){
            $service->country_id    =   $request->country_id;
        }
        if($request->parent_id){
            $service->parent_id     =   $request->parent_id;
        }
        $service->account_id        =   $request->account_id;
        $service->updated_at        =   date('Y-m-d h:i:s',time());
        $service->save();
        return redirect()->action('Admin\ServiceController@index')->with('success','Service Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $service= Service::find($id);
        $service->delete();
        return redirect()->route('service_list')->with('success','Service deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('services')->where('id',$id)->update(array($field_name=>$value));
    }

    public function service_order($id){
        $service = Service::find($id);
        $page_name  ="Service Order for ".$service->name;
        $page_title ="Revinr CRM || Service Order";
        $service_statuses = Service_status::where('service_id',$id)->orderBy('serial','ASC')->where('status','=',1)->get();
        return view('admin.service.service_order',compact('service_statuses','page_name','page_title'));
    }

    public function order_update(Request $request){
        $itemIndex=$request->itemIndex;
        foreach ($itemIndex as $key=>$id){
            DB::table('service_statuses')->where('id','=',$id)->update(array('serial'=>$key));
        }
        return response()->json(['success'=>'Service Status Order Updated !']);
    }
}
