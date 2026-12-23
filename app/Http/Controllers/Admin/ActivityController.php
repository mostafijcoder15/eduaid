<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Activity_log;
use Auth;
class ActivityController extends Controller
{
	public function index(){
		if(Auth::id()==1){
	        $activities = Activity_log::with(['task','user','lead'])->orderBy('id','DESC')->get();
	    } else {
	        $activities = Activity_log::with(['task','user','lead'])->where('created_by',Auth::id())->orderBy('id','DESC')->get();
	    }
		$page_name="User Activity Log";
	    $page_title="Revinr CRM || User Activity Log";
	    $extra_info = '';
	    return view('admin.activity.index',compact('page_name','page_title','activities','extra_info'));
	}

	public function search_log(Request $request){
		$from 	= date('Y-m-d H:i:s',strtotime($request->from));
		$to 	= date('Y-m-d H:i:s',strtotime($request->to));
		$activities = Activity_log::with(['task','user','lead'])->whereBetween('created_at',array($from,$to))->orderBy('id','DESC')->get();
		$page_name="User Activity Log";
	    $page_title="Revinr CRM || User Activity Log";
	    $extra_info = "Activity Log From ".date('F j,Y',strtotime($from)).' To '.date('F j,Y',strtotime($to));
	    return view('admin.activity.index',compact('page_name','page_title','activities','extra_info'));
	}
}
