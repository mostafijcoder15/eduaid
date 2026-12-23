<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Task;
use App\User;
use Auth;
use DB;
use App\Model\Note;
class UserTaskController extends Controller
{
    public function get_tasks(){

    	//$tasks 		=	Task::with(['comments','user'])->where('type','>=',4)->where('created_by',Auth::id())->orderBy('status','asc')->orderBy('created_at','desc')->get();
    	$tasks      =   Task::with(['comments','user'])->where(
                        'created_by',Auth::id()
                    )->where(
                        'type',4
                    )->orderBy(
                        'status','asc'
                    )->orderBy('created_at','desc')->get();
    	$users 		= 	User::all();
        return view('admin.task.task',compact('tasks','users'))->render();
    }
    
    public function get_tasks_app(){

        // $tasks       =   Task::with(['comments','user'])->where('type','>=',4)->where('created_by',Auth::id())->orderBy('status','asc')->orderBy('created_at','desc')->get();

        $tasks      =   Task::with(['comments','user'])->where(
                        'created_by',Auth::id()
                    )->where(
                        'type',5
                    )->orderBy(
                        'status','asc'
                    )->orderBy('created_at','desc')->get();
        $users      =   User::all();
        return view('admin.task.task',compact('tasks','users'))->render();
    }

    public function index(){
    	$page_name="Tasks";
        $page_title="Revinr CRM || User Tasks";
    	return view('admin.task.details',compact('page_name','page_title'));
    }

    public function get_task_add_form(){
    	//$lead=Lead::find($lead_id);
    	return view('admin.task.task_add')->render();
    }

    public function task_add(Request $request){
    	$response='';
    	$this->validate($request, 
            [
                'name' => 'required',
                'description' => 'required',
                'date' => 'required',
            ],[
                'name.required' => 'Title is Required !',
                'description.required' => 'Description is Required !',
                'date.required' => 'Due Date is Required !',
            ]
        );
        $task 				=	new Task;
        $task->name 		=   $request->name;
        $task->description 	=   $request->description;
        $task->type 		=   $request->type;
        $task->location 	=   $request->location;
        
        if($request->type == 2){
        	$task->call_date 	=   date("Y-m-d H:i:s", strtotime($request->date));
        } else {
        	$task->due_date =   date("Y-m-d H:i:s", strtotime($request->date));
        }
        $task->lead_id 		=   0;
        $task->created_by 	=   Auth::id();
        $task->created_at   =	date('Y-m-d h:i:s',time());
        $task->save();
        if($task->id){
        	/*$user_name				=	User::find(Auth::id());
        	$lead					=	Lead::find($lead_id);
        	$acc_log 				=	new Activity_log;
        	$acc_log->task_id 		=	$task->id;
        	$acc_log->lead_id 		=	$lead_id;
        	$acc_log->description 	=	"Task created by ".$user_name->name." for ".$lead->first_name;
        	$acc_log->created_by 	=	Auth::id();
        	$acc_log->created_at   	=	date('Y-m-d h:i:s',time());
        	$acc_log->save();
        	$response 		= 	"yes";*/
        	return response()->json(['success'=>'Task Added Successfully !']);
        } else {
        	//$response 		= 	"no";
        	return response()->json(['error'=>'Task Entry Unsuccessful !']);
        }
        
    }

    public function change_priority($task_id,$value){
    	if(DB::table('tasks')->where('id',$task_id)->update(array('priority_level'=>$value))){
    		$user_name				=	User::find(Auth::id());
        	$task					=	Task::find($task_id);
        	if($value == 0){
        		$stat_text 			=	"Low";
        	} else if($value == 1) {
        		$stat_text 			=	"Medium";
        	} else {
        		$stat_text 			=	"High";
        	}
        	return response()->json(['success'=>$task->name.' Priority Changed To '.$stat_text]);
    	}
    	else{
    		return response()->json(['error'=>'Somthing went wrong. Please Try Again!']);
    	}
    }

    public function task_edit(Request $request,$task_id){
        $response='';
        if($request->type !=2){
            $this->validate($request, 
                [
                    'name' => 'required',
                    'description' => 'required',
                    'date' => 'required',
                ],[
                    'name.required' => 'Title is Required !',
                    'description.required' => 'Description is Required !',
                    'date.required' => 'Due Date is Required !',
                ]
            );
        } else {
            $this->validate($request, 
                [
                    'name' => 'required',
                    'description' => 'required',
                    'date' => 'required',
                    'location' => 'required',
                ],[
                    'name.required' => 'Title is Required !',
                    'description.required' => 'Description is Required !',
                    'date.required' => 'Call Time is Required !',
                    'location.required' => 'Location is Required !',
                ]
            );
        }
        
        $task               =   Task::find($task_id);
        $task->name         =   $request->name;
        $task->description  =   $request->description;
        $task->location     =   $request->location;
        
        if($request->type == 2){
            $task->call_date    =   date("Y-m-d H:i:s", strtotime($request->date));
        } else {
            $task->due_date =   date("Y-m-d H:i:s", strtotime($request->date));
        }
        $task->updated_at   =   date('Y-m-d h:i:s',time());
        $task->save();
        if($task->id){
            /*$user_name              =   User::find(Auth::id());
            $lead                   =   Lead::find($lead_id);
            $acc_log                =   new Activity_log;
            $acc_log->task_id       =   $task->id;
            $acc_log->lead_id       =   $lead_id;
            $acc_log->description   =   $task->name." updated by ".$user_name->name." for ".$lead->first_name;
            $acc_log->created_by    =   Auth::id();
            $acc_log->created_at    =   date('Y-m-d h:i:s',time());
            $acc_log->save();
            $response       =   "yes";*/
            return response()->json(['success'=>'Task Updated Successfully !']);
        } else {
            //$response       =   "no";
            return response()->json(['error'=>'Task Upgradation Unsuccessful !']);
        }
        
    }

    public function get_task_edit_form($task_id){
        $task =     Task::find($task_id);
        return view('admin.task.task_edit',compact('task'))->render();
    }

    public function change_status($task_id,$value){
    	if(DB::table('tasks')->where('id',$task_id)->update(array('status'=>$value))){
    		
        	$task					=	Task::find($task_id);
        	if($value == 0){
        		$stat_text 			=	"Open";
        	} else {
        		$stat_text 			=	"Closed";
        	}
        	return response()->json(['success'=>$task->name.' Status Changed To '.$stat_text]);
    	}
    	else{
    		return response()->json(['error'=>'Somthing went wrong. Please Try Again!']);
    	}
    }

    public function get_app_add_form(){
        return view('admin.task.app_add')->render();
    }

    public function get_phone_add_form(){
        return view('admin.task.phone_add')->render();
    }
    public function msg_add_form(){
        return view('admin.task.msg_add')->render();
    }
    public function appointment_add(Request $request){
    	$response='';
    	$this->validate($request, 
            [
                'name1' => 'required',
                'description1' => 'required',
                'date1' => 'required',
                'location' => 'required',
            ],[
            ],[
                'name1.required' => 'Title is Required !',
                'description1.required' => 'Description is Required !',
                'date1.required' => 'Appointment Date is Required !',
                'location.required' => 'Appointment Location is Required !',
            ]
        );
        $task 				=	new Task;
        $task->name 		=   $request->name1;
        $task->description 	=   $request->description1;
        $task->type 		=   $request->type1;
        $task->location 	=   $request->location;
        if($request->type == 2){
        	$task->call_date 	=   date("Y-m-d H:i:s", strtotime($request->date));
        } else {
        	$task->due_date =   date("Y-m-d H:i:s", strtotime($request->date1));
        }
        $task->lead_id 		=   0;
        $task->created_by 	=   Auth::id();
        $task->created_at   =	date('Y-m-d h:i:s',time());
        $task->save();
        if($task->id){
        	/*$user_name				=	User::find(Auth::id());
        	$lead					=	Lead::find($lead_id);
        	$acc_log 				=	new Activity_log;
        	$acc_log->task_id 		=	$task->id;
        	$acc_log->lead_id 		=	$lead_id;
        	$acc_log->description 	=	"Appointment created by ".$user_name->name." for ".$lead->first_name;
        	$acc_log->created_by 	=	Auth::id();
        	$acc_log->created_at   	=	date('Y-m-d h:i:s',time());
        	$acc_log->save();
        	$response 		= 	"success";*/
        	return response()->json(['success'=>'Appointment Created Successfully !']);
        } else {
        	$response 		= 	"no";
        	return response()->json(['error'=>'Appointment Creation Unsuccessful !']);
        }
    }
    public function call_add(Request $request){
    	$response='';
    	$this->validate($request, 
            [
                'name' => 'required',
                'description' => 'required',
                'date' => 'required',
            ],[
                'name.required' => 'Title is Required !',
                'description.required' => 'Description is Required !',
                'date.required' => 'Call Date is Required !',
            ]
        );
        $task 				=	new Task;
        $task->name 		=   $request->name;
        $task->description 	=   $request->description;
        $task->type 		=   $request->type;
        $task->call_date 	=   date("Y-m-d H:i:s", strtotime($request->date));
        $task->lead_id 		=   0;
        $task->created_by 	=   Auth::id();
        $task->created_at   =	date('Y-m-d h:i:s',time());
        $task->save();
        if($task->id){
        	/*$user_name				=	User::find(Auth::id());
        	$lead					=	Lead::find($lead_id);
        	$acc_log 				=	new Activity_log;
        	$acc_log->task_id 		=	$task->id;
        	$acc_log->lead_id 		=	$lead_id;
        	$acc_log->description 	=	$user_name->name." Called ".$lead->first_name;
        	$acc_log->created_by 	=	Auth::id();
        	$acc_log->created_at   	=	date('Y-m-d h:i:s',time());
        	$acc_log->save();
        	$response 		= 	"success";*/
        	return response()->json(['success'=>'Called To Lead Task Creation Successful !']);
        } else {
        	//$response 		= 	"no";
        	return response()->json(['error'=>'Called To Lead Task Creation Unsuccessful !']);
        }
    }
}
