<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\Model\Lead_source;

class LeadSourceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(Auth::id()==1){
            $lead_sources = Lead_source::with(['user'])->orderBy('id','DESC')->get();
        }else{
            $lead_sources = Lead_source::with(['user'])->where('created_by',Auth::id())->orderBy('id','DESC')->get();
        }
        
        $page_name="Lead Sources";
        $page_title="Revinr CRM || Lead Sources";
        return view('admin.lead_source.index',compact('lead_sources','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name="Lead Source Create";
        $page_title="Revinr CRM || Lead Source Create";
        return view('admin.lead_source.create',compact('page_name','page_title'));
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
                'name.required' => 'Lead Source Name is Required !',
            ]
        );
        $lead_source                    =   new Lead_source;
        $lead_source->name              =   $request->name;
        $lead_source->status            =   0;
        $lead_source->created_by        =   Auth::id();
        $lead_source->created_at        =   date('Y-m-d h:i:s',time());
        $lead_source->save();
        return redirect()->action('Admin\LeadSourceController@index')->with('success','Lead Source created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name      =   "Lead Source Edit";
        $lead_source    =   Lead_source::find($id);
        $page_title="Revinr CRM || Lead Source Edit";
        return view('admin.lead_source.edit',compact('lead_source','page_name','page_title'));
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
                'name.required' => 'Lead Source Name is Required !',
            ]
        );
        $lead_source                    =   Lead_source::find($id);
        $lead_source->name              =   $request->name;
        $lead_source->updated_at        =   date('Y-m-d h:i:s',time());
        $lead_source->save();
        return redirect()->action('Admin\LeadSourceController@index')->with('success','Lead Source Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $lead_source   =   Lead_source::find($id);
        $lead_source->delete();
        return redirect()->route('lead_source_list')->with('success','Lead deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('lead_sources')->where('id',$id)->update(array($field_name=>$value));
    }
}
