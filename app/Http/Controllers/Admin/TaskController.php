<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Activity_log;
use App\Model\Country;
use App\Model\Course;
use App\Model\Course_group;
use App\Model\Lead;
use App\Model\Lead_document;
use App\Model\Lead_note;
use App\Model\Lead_remark;
use App\Model\Lead_service;
use App\Model\Lead_source;
use App\Model\Lead_status;
use App\Model\Service;
use App\Model\Service_status;
use App\Model\State;
use App\Model\Status_map;
use App\Model\Student_detail;
use App\Model\Task;
use App\Model\Task_comment;
use App\Model\University;
use App\Model\LeadEducation;
use App\Model\LeadEmployement;
use App\Model\PaymentNote;
use App\Model\SurveyerList;
use App\Model\Fca;
use App\User;
use Auth;
use DB;
use Mail;
use Illuminate\Http\Request;
class TaskController extends Controller
{

    public function get_tasks($id){ 
        
        date_default_timezone_set("Asia/Dhaka");
        //$tasks 		=	Task::with(['comments','user'])->where('lead_id',$id)->orderBy('status','asc')->orderBy('created_at','desc')->get(); 

        $tasks      =   Task::with(['comments','user'])->where(
                        'lead_id',$id
                    )->where(
                        'type',0
                    )->orderBy(
                        'status','asc'
                    )->orderBy('created_at','desc')->get(); 

        $users 		= 	User::all();
        $lead_id	= $id;
        $lead		= Lead::find($id);
        return view('admin.lead.task',compact('tasks','lead_id','users','lead'))->render();
    }

    public function get_app_tasks($id){ 
        
        date_default_timezone_set("Asia/Dhaka");
        $tasks      =   Task::with(['comments','user'])->where(
                        'lead_id',$id
                    )->where(
                        'type',1
                    )->orderBy(
                        'status','asc'
                    )->orderBy('created_at','desc')->get(); 
        
        $users      =   User::all();
        $lead_id    = $id;
        $lead       = Lead::find($id);
        return view('admin.lead.task',compact('tasks','lead_id','users','lead'))->render();
    }


    public function get_phone_tasks($id){ 
        
        date_default_timezone_set("Asia/Dhaka");
        $tasks      =   Task::with(['comments','user'])->where(
                        'lead_id',$id
                    )->where(
                        'type',2
                    )->orderBy(
                        'status','asc'
                    )->orderBy('created_at','desc')->get(); 
        
        $users      =   User::all();
        $lead_id    = $id;
        $lead       = Lead::find($id);
        return view('admin.lead.task',compact('tasks','lead_id','users','lead'))->render();
    }

    public function get_sevice_tasks($lead_id,$service_id){
        date_default_timezone_set("Asia/Dhaka");
        $tasks      =   Task::with(['comments','user'])->where('lead_id',$lead_id)->where('service_id',$service_id)->orderBy('status','asc')->orderBy('created_at','desc')->get();
        $users      =   User::all();
        $lead_id    = $lead_id;
        $lead       = Lead::find($lead_id);
        return view('admin.lead.task',compact('tasks','lead_id','users','lead'))->render();
    }
    public function task_add(Request $request,$lead_id){
        date_default_timezone_set("Asia/Dhaka");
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
        if($request->service){
            $task->service_id       =   $request->service;
        }
        $task->lead_id 		=   $lead_id;
        $task->created_by 	=   Auth::id();
        $task->created_at   =	date('Y-m-d H:i:s',time());
        $task->save();
        if($task->id){
            $user_name				=	User::find(Auth::id());
            $lead					=	Lead::find($lead_id);
            
            $userAssignedToNotify = User::where('id',$lead->assigned_to)->first(); 

            if(!empty($userAssignedToNotify)){ 
                
                $data['name'] = $userAssignedToNotify->name; 
                $data['slug'] = $lead->slug; 
                $user_mail =$userAssignedToNotify->email; 
                $from = 'immigration@eduaid.net'; 
        
                Mail::send('admin.email_template.assigned_user_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('New Task');
                });
            }
            
            
            $acc_log 				=	new Activity_log;
            $acc_log->task_id 		=	$task->id;
            $acc_log->lead_id 		=	$lead_id;
            $acc_log->description 	=	"Task created by ".$user_name->name." for ".$lead->first_name;
            $acc_log->created_by 	=	Auth::id();
            $acc_log->created_at   	=	date('Y-m-d H:i:s',time());
            $acc_log->save();
            $response 		= 	"yes";
            return response()->json(['success'=>'Task Added Successfully !']);
        } else {
            $response 		= 	"no";
            return response()->json(['error'=>'Task Entry Unsuccessful !']);
        }

    }

    public function task_edit(Request $request,$lead_id,$task_id){
        date_default_timezone_set("Asia/Dhaka");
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
        $task->updated_at   =   date('Y-m-d H:i:s',time());
        $task->save();
        if($task->id){
            $user_name              =   User::find(Auth::id());
            $lead                   =   Lead::find($lead_id);
            $acc_log                =   new Activity_log;
            $acc_log->task_id       =   $task->id;
            $acc_log->lead_id       =   $lead_id;
            $acc_log->description   =   $task->name." updated by ".$user_name->name." for ".$lead->first_name;
            $acc_log->created_by    =   Auth::id();
            $acc_log->created_at    =   date('Y-m-d H:i:s',time());
            $acc_log->save();
            $response       =   "yes";
            return response()->json(['success'=>'Task Updated Successfully !']);
        } else {
            $response       =   "no";
            return response()->json(['error'=>'Task Upgradation Unsuccessful !']);
        }

    }
    public function appointment_add(Request $request,$lead_id){
        date_default_timezone_set("Asia/Dhaka");
        $response='';
        $this->validate($request,
            [
                'name1' => 'required',
                'description1' => 'required',
                'date1' => 'required',
                // 'location' => 'required',
            ],[
            ],[
                'name1.required' => 'Title is Required !',
                'description1.required' => 'Description is Required !',
                'date1.required' => 'Appointment Date is Required !',
                // 'location.required' => 'Appointment Location is Required !',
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
        if($request->service){
            $task->service_id       =   $request->service;
        }
        $task->lead_id 		=   $lead_id;
        $task->created_by 	=   Auth::id();
        $task->created_at   =	date('Y-m-d H:i:s',time());
        $task->save();
        if($task->id){
            $user_name				=	User::find(Auth::id());
            $lead					=	Lead::find($lead_id);
            
            $userAssignedToNotify = User::where('id',$lead->assigned_to)->first(); 

            if(!empty($userAssignedToNotify)){ 
                
                $data['name'] = $userAssignedToNotify->name; 
                $data['slug'] = $lead->slug;
                $user_mail =$userAssignedToNotify->email; 
                $from = 'immigration@eduaid.net'; 
        
                Mail::send('admin.email_template.assigned_user_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('New Task');
                });
            }
            
            $acc_log 				=	new Activity_log;
            $acc_log->task_id 		=	$task->id;
            $acc_log->lead_id 		=	$lead_id;
            $acc_log->description 	=	"Appointment created by ".$user_name->name." for ".$lead->first_name;
            $acc_log->created_by 	=	Auth::id();
            $acc_log->created_at   	=	date('Y-m-d H:i:s',time());
            $acc_log->save();
            $response 		= 	"success";
            return response()->json(['success'=>'Appointment Created Successfully !']);
        } else {
            $response 		= 	"no";
            return response()->json(['error'=>'Appointment Creation Unsuccessful !']);
        }
    }

    public function call_add(Request $request,$lead_id){
        date_default_timezone_set("Asia/Dhaka");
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
        if($request->service){
            $task->service_id       =   $request->service;
        }
        $task->name 		=   $request->name;
        $task->description 	=   $request->description;
        $task->type 		=   $request->type;
        $task->call_date 	=   date("Y-m-d H:i:s", strtotime($request->date));
        $task->lead_id 		=   $lead_id;
        $task->created_by 	=   Auth::id();
        $task->created_at   =	date('Y-m-d H:i:s',time());
        $task->save();
        if($task->id){
            $user_name				=	User::find(Auth::id());
            $lead					=	Lead::find($lead_id);
            $acc_log 				=	new Activity_log;
            $acc_log->task_id 		=	$task->id;
            $acc_log->lead_id 		=	$lead_id;
            $acc_log->description 	=	$user_name->name." Called ".$lead->first_name;
            $acc_log->created_by 	=	Auth::id();
            $acc_log->created_at   	=	date('Y-m-d H:i:s',time());
            $acc_log->save();
            $response 		= 	"success";
            return response()->json(['success'=>'Called To Lead Task Creation Successful !']);
        } else {
            $response 		= 	"no";
            return response()->json(['error'=>'Called To Lead Task Creation Unsuccessful !']);
        }
    }
    public function cahnge_priority($task_id,$value,$lead_id){
        date_default_timezone_set("Asia/Dhaka");
        if(DB::table('tasks')->where('id',$task_id)->update(array('priority_level'=>$value))){
            $user_name				=	User::find(Auth::id());
            $lead					=	Lead::find($lead_id);
            $task					=	Task::find($task_id);
            $acc_log 				=	new Activity_log;
            $acc_log->task_id 		=	$task->id;
            $acc_log->lead_id 		=	$lead_id;
            if($value == 0){
                $stat_text 			=	"Low";
            } else if($value == 1) {
                $stat_text 			=	"Medium";
            } else {
                $stat_text 			=	"High";
            }
            $acc_log->description 	=	$task->name." priority changed to ".$stat_text." created by ".$user_name->name." for ".$lead->first_name;
            $acc_log->created_by 	=	Auth::id();
            $acc_log->created_at   	=	date('Y-m-d H:i:s',time());
            $acc_log->save();
            return response()->json(['success'=>$task->name.' Priority Changed To '.$stat_text]);
        }
        else{
            return response()->json(['error'=>'Somthing went wrong. Please Try Again!']);
        }
    }

    public function change_status($task_id,$value,$lead_id){
        date_default_timezone_set("Asia/Dhaka");
        if(DB::table('tasks')->where('id',$task_id)->update(array('status'=>$value))){
            $user_name				=	User::find(Auth::id());
            $lead					=	Lead::find($lead_id);
            $task					=	Task::find($task_id);
            $acc_log 				=	new Activity_log;
            $acc_log->task_id 		=	$task->id;
            $acc_log->lead_id 		=	$lead_id;
            if($value == 0){
                $stat_text 			=	"Open";
            } else {
                $stat_text 			=	"Closed";
            }
            $acc_log->description 	=	$task->name." status changed to ".$stat_text." created by ".$user_name->name." for ".$lead->first_name;
            $acc_log->created_by 	=	Auth::id();
            $acc_log->created_at   	=	date('Y-m-d H:i:s',time());
            $acc_log->save();
            return response()->json(['success'=>$task->name.' Status Changed To '.$stat_text]);
        }
        else{
            return response()->json(['error'=>'Somthing went wrong. Please Try Again!']);
        }
    }

    public function get_task_add_form(){ 
        //$lead=Lead::find($lead_id);
        return view('admin.lead.task_add')->render();
    }
    public function msg_add_form($id){
        $lead=Lead::find($id);
        return view('admin.lead.msg_add',compact('lead'))->render();
    }
    public function service_task_add_form($id){
        $service=Service::find($id);
        return view('admin.lead.service_task_add',compact('service'))->render();
    }
    public function get_app_add_form(){
        return view('admin.lead.app_add')->render();
    }
    public function service_app_add_form($id){
        $service=Service::find($id);
        return view('admin.lead.service_app_add',compact('service'))->render();
    }
    public function get_phone_add_form(){
        return view('admin.lead.phone_add')->render();
    }
    public function service_phone_add_form($id){
        $service=Service::find($id);
        return view('admin.lead.service_phone_add',compact('service'))->render();
    }
    public function get_task_edit_form($lead_id,$task_id){
        $task =     Task::find($task_id);
        $lead =     Lead::find($lead_id);
        return view('admin.lead.task_edit',compact('task','lead'))->render();
    }

    public function comment_add(Request $request,$id){
        //dd($request);
        date_default_timezone_set("Asia/Dhaka"); //
        $task_comment 					=	new Task_comment;
        $task_comment->comment 			=	$request->input('comment');
        $task_comment->task_id 			=	$request->task_id;
        $task_comment->created_by 		=	Auth::id();
        $task_comment->created_at 		=	date('Y-m-d H:i:s',time());
        $task_comment->save();
        if($task_comment->id){
            return response()->json(['success'=>'Comment Added Successfully !']);
        } else{
            return response()->json(['error'=>'Comment Added Unsuccessful ']);
        }
    }

    public function get_activity($lead_id){
        $acc_logs 				=	Activity_log::where('lead_id',$lead_id)->orderBy('id','desc')->get();
        return view('admin.lead.acc_log',compact('acc_logs'))->render();
    }


    public function get_service_activity($lead_id,$service_id){
        //$task_ids               =   Task::where('service_id',$service_id)->pluck('id')->toArray();
        $acc_logs               =   Activity_log::where('lead_id',$lead_id)->orderBy('id','desc')->get();
        return view('admin.lead.acc_log',compact('acc_logs'))->render();
    }

    public function get_statuses($lead_id){
        $lead_statuses      =       Lead_status::where('status',1)->orderBy('serial','asc')->get();
        $lead           =       Lead::find($lead_id);
        $curr_service_status    =   Lead_service::where('lead_id',$lead_id)->pluck('service_status_id')->first();
        if($curr_service_status == 0){
            $temp = Service_status::orderBy('serial','asc')->first();
            $curr_lead_status       = $temp->id;
        }else{
            $temp       =       Service_status::find($curr_service_status);
            $curr_lead_status  = $temp->id;
        }

        $status_serial          =   $temp->serial;
        return view('admin.lead.lead_status',compact('lead_statuses','lead','status_serial','curr_lead_status'))->render();
    }

    public function change_lead_status($lead_id,$value){

        if(DB::table('leads')->where('id',$lead_id)->update(array('status_id'=>$value))){
            if($value >= 4){
                $lead               =   Lead::find($lead_id);
                $lead->is_client    =   1;
                $lead->save();
            }
            return response()->json(['success'=>'Lead Status Changed Successfully !']);
        }
        else{
            return response()->json(['error'=>'Lead Status Changing Unsuccessful !']);
        }
    }

    public function note_add(Request $request,$id){
        date_default_timezone_set("Asia/Dhaka");
        $lead_note 			=	new Lead_note;
        $lead_note->note 	=	$request->note;
        $lead_note->lead_id =	$id;
        if($request->service){
            $lead_note->service_id =   $request->service;
        }
        $lead_note->created_by   =	Auth::id();
        $lead_note->created_at    =	date('Y-m-d H:i:s',time());
        $lead_note->save();
        if($lead_note->id){
            return response()->json(['success'=>'Note Created Successfully !']);
        } else{
            return response()->json(['error'=>'Note Creation Unsuccessful ']);
        }
    }

    public function get_notes($lead_id){
        $notes	=  Lead_note::where('lead_id',$lead_id)->orderBy('id','desc')->get();
        return view('admin.lead.notes',compact('notes'))->render();
    }

    public function get_enrolled_services($lead_id){
        $lead =Lead::find($lead_id);
        $lead_service = Lead_service::where('lead_id',$lead_id)->first();

        return view('admin.lead.service',compact('lead_service','lead'))->render();
    }

    public function get_service_notes($lead_id,$service_id){
        $notes  =  Lead_note::where('lead_id',$lead_id)->orderBy('id','desc')->get();
        return view('admin.lead.notes',compact('notes'))->render();
    }


    public function lead_service_details($lead_id){

        $available_service =Lead_service::where('lead_id',$lead_id)->first(); 

        $all_services = Service::where('status',1)->where('parent_id',0)->get();

        $all_stages =[];

        if($available_service && $available_service->parent_id !=3){

            $all_stages =Service_status::where(
                'service_id',$available_service->service_id
                )->orderBy('serial','ASC')->get();
        }

        $skill_children =Service::where('status',1)->where('parent_id',3)->get(); 

        $service  = Service::find($available_service->service_id);

        $lead  = Lead::find($lead_id); 

        return view('admin.lead.service_status',compact('available_service','all_services','all_stages','lead','skill_children','service'))->render();  

    }

    protected function get_child_services($service_id){

        return Service::where('status',1)->where('parent_id',$service_id)->get();  

    }
 

    // public function get_service_statuses($lead_id,$service_id){ ///problem 

    //     $service_stage                      =   Service::where('parent_id',$service_id)->pluck('id')->toArray(); 
        
    //     if(count($service_stage)>0){ 
    //          $lead_stage                     =   Lead_service::where('lead_id',$lead_id)->where('active_state',1)->whereIn('service_id',$service_stage)->first(); 
    //         //$lead_stage                     =   Lead_service::where('lead_id',$lead_id)->where('active_state',1)->where('service_id',$service_id)->first(); 
            

    //         $old_stage                      =   Lead_service::where('lead_id',$lead_id)->where('active_state',0)->whereIn('service_id',$service_stage)->pluck('service_id');
    //         if($lead_stage != null){
                
    //             $service_statuses           =   Service_status::where('service_id',$lead_stage->service_id)->orderBy('serial','asc')->get();

    //             if($lead_stage->service_status_id !=0){
    //                 $current_status                 =   $lead_stage->service_status_id;
    //                 $status                         =   Service_status::find($current_status);
    //                 $status_serial                  =   $status->serial;
    //             } else {
    //                 $status_serial                  =   0;
    //             }
    //             //$active_service_satge       =   Service::find($lead_stage->service_id);
    //             $active_service_satge       =   Service::where(
    //                     'id',$lead_stage->service_id
    //                 )->where('parent_id',0)->get(); 

    //             info($active_service_satge);

    //             if(count($old_stage)>0){
    //                 $available_service_stage    =   Service::whereNotIn('id','!=',$old_stage)->where('parent_id',$service_id)->get();

    //             } else {
    //                 $available_service_stage    =   Service::where('id','!=',$lead_stage->service_id)->where('parent_id',$service_id)->get(); 
    //             }

    //         } else {
    //             $service_statuses           =   array();
    //             $active_service_satge       =   array();
    //             $available_service_stage    =   Service::where('parent_id',$service_id)->get();
    //         }
    //     } else {
    //         $lead_stage                     =   Lead_service::where('lead_id',$lead_id)->where('active_state',1)->where('service_id',$service_id)->first(); 
            
    //         $service_statuses               =   Service_status::where('service_id',$lead_stage->service_id)->orderBy('serial','asc')->get();
    //         if($lead_stage->service_status_id !=0){
    //             $current_status                 =   $lead_stage->service_status_id;
    //             $status                         =   Service_status::find($current_status);
    //             $status_serial                  =   $status->serial;
    //         } else {
    //             $status_serial                  =   0;
    //         }

    //         $active_service_satge           =   array();
    //         $available_service_stage        =   Service::where('parent_id',$service_id)->get();
    //     }
    //     $lead                               =       Lead::find($lead_id); 
    //     $service                            =       Service::find($service_id);

    //     return view('admin.lead.service_status',compact('service_statuses','lead','service','status_serial','service_stage','active_service_satge','available_service_stage'))->render();
    // }

    public function service_status_change($lead_id,$service_id,$value){
 
        if(DB::table('lead_services')->where('lead_id',$lead_id)->where('service_id',$service_id)->update(array('service_status_id'=>$value))){
// update log track
            $lead_assign_user_log = Lead::find($lead_id)->assigned_to;
            $lead_assign_user_logs = User::find($lead_assign_user_log)->name;

            $lead_log = DB::table('lead_services')->where('lead_id',$lead_id)->where('service_id',$service_id)->first();

            $services_log = Service::find($lead_log->service_id)->name;
            $status_log = Service_status::find($lead_log->service_status_id)->name;

            $insertLog = [
                'lead_id'   => $lead_id,
                'service_id'    => $services_log,
                'services_status'   => $status_log,
                'assigned_user' => $lead_assign_user_logs,
                'created_at' => date('Y-m-d H:i:s',time()),
            ];

            DB::table('leads_logs')->insert($insertLog);
//end

            //To set Lead Status
            $initial_id = DB::table('service_statuses')->where('service_id',$service_id)->orderBy('serial','asc')->first()->id;
            $closed_id = DB::table('service_statuses')->where('service_id',$service_id)->orderBy('serial','desc')->first()->id;

            $client_status_ids = DB::table('service_statuses')->where('service_id',$service_id)->where('id','!=',$initial_id)->where('id','!=',$closed_id)->orderBy('serial','desc')->pluck('id')->toArray();
            if(in_array($value,$client_status_ids)){
                DB::table('leads')->where('id',$lead_id)->update(array('is_client'=>1));
            }elseif($value == $closed_id){
                DB::table('leads')->where('id',$lead_id)->update(array('is_client'=>0));
            }

            $service_lead_stage =Service_status::find($value);
            $service_lead_stage_id =$service_lead_stage->lead_status;
            if($service_lead_stage_id){
                DB::table('leads')->where('id',$lead_id)->update(array('status_id'=>$service_lead_stage_id));
            }
            


            return response()->json(['success'=>'Service Status Changed Successfully !']);
        }
        else{
            return response()->json(['error'=>'Service Status Changing Unsuccessful !']);
        }
    }
    public function lead_service_add(Request $request,$id){
        date_default_timezone_set("Asia/Dhaka");
        $lead_service               =   new Lead_service;
        $lead_service->lead_id      =   $id;
        $lead_service->service_id   =   $request->service;
        $lead_service->active_state =   1;
        $lead_service->created_by   =   Auth::id();
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();
        if($lead_service->id){
            return response()->json(['success'=>'Service Added Successfully !']);
        } else{
            return response()->json(['error'=>'Service Add Unsuccessful ']);
        }
    }

    public function task_details($id){
        $task      =   Task::with(['comments','user'])->where('id',$id)->orderBy('status','asc')->orderBy('created_at','desc')->first();
        $users      =   User::all();
        $lead_id    = $id;
        $lead       = Lead::where('id',$task->lead_id)->first(); 

        $page_name="Task Details";
        $page_title="Revinr CRM || Task Details";
        return view('admin.task.task_details',compact('task','lead_id','users','lead','page_name','page_title'));
    }

    public function assign_stage(Request $request,$id){ 
         
        date_default_timezone_set("Asia/Dhaka");
        $lead_id = $id;
        $selected_service                   =   $request->service; 

        $old_service_id                     =   $request->old_service_id;
        $old_service_sub_stage              =   Service::where('parent_id',$old_service_id)->pluck('id');
        $old_service_details                =   Lead_service::where('lead_id',$id)->whereIn('service_id',$old_service_sub_stage)->first();
        $status = 0;
        if($old_service_details){
            $old_service_status                 =   $old_service_details->service_status_id;
            $match                              =   Status_map::where('state_id',$old_service_status)->orWhere('fam_id',$old_service_status)->orWhere('inv_id',$old_service_status)->first();
            $service_statuses                   =   Service_status::where('service_id',$selected_service)->orderBy('serial','asc')->pluck('id')->toArray();


            if(in_array($match->state_id, $service_statuses)){
                $status = $match->state_id;
            } elseif(in_array($match->fam_id, $service_statuses)) {
                $status = $match->fam_id;
            } else {
                $status = $match->inv_id;
            }
        } else {
            $selected_service_status        =   Service_status::where('service_id',$selected_service)->orderBy('serial')->first();
            $status                         =   $selected_service_status->id;
        }

        $other_service_stage                =   Service::where('parent_id',$request->parent_id)->where('id','!=',$request->service)->pluck('id');
        //DB::table('lead_services')->where('lead_id',$id)->whereIn('service_id',$other_service_stage)->delete();
        DB::table('lead_services')->where('lead_id',$id)->delete();

        $lead_service                       =   new Lead_service;
        $lead_service->lead_id              =   $lead_id;
        $lead_service->service_id           =   $selected_service;
        $lead_service->service_status_id    =   $status;
        $lead_service->active_state         =   1;
        $lead_service->created_by           =   Auth::id();
        $lead_service->created_at           =   date('Y-m-d H:i:s',time());
        $lead_service->save();
        if($lead_service->id){
            return response()->json(['success'=>'Stage Assigned Successfully !']);
        } else{
            return response()->json(['error'=>'Stage Assign Unsuccessful !']);
        }
    }

    public function get_country_uni($country_id){
        $universities = University::where('country_id',$country_id)->get();
        $val =0;
        $str ="<option value=".$val.">Select A University</option>";
        if(count($universities)>0){
            foreach($universities as $university){
                $str .="<option value=". $university->id.">".$university->name."</option>";
            }
        } else {
            $str = '';
        }
        echo $str;
    }

    public function get_uni_course_group($university_id){
        $uni_courses    =   Course::where('university_id',$university_id)->pluck('course_group_id');
        $course_groups  =   Course_group::whereIn('id',$uni_courses)->get();
        $val =0;
        $str ="<option value=".$val.">Select A Course Group</option>";
        foreach($course_groups as $course_group){
            $str .="<option value=". $course_group->id.">".$course_group->name."</option>";
        }
        echo $str;
    }

    public function get_uni_courses($university_id,$course_group_id){
        $courses = Course::where('university_id',$university_id)->where('course_group_id',$course_group_id)->get();
        $val =0;
        $str ="<option value=".$val.">Select A Course</option>";
        foreach($courses as $course){
            $str .="<option value=". $course->id.">".$course->name."</option>";
        }
        echo $str;
    }

    public function lead_special_service_add(Request $request,$lead_id){
        date_default_timezone_set("Asia/Dhaka");
        $response='';
        $this->validate($request,
            [
                'country_id' => 'required',
            ],[
                'country_id.required' => 'Country is Required !',
            ]
        );
        $student_details                    =   new Student_detail;
        $student_details->country_id        =   $request->country_id;
        $student_details->lead_id           =   $lead_id;
        $student_details->start_date        =   date("Y-m-d H:i:s", strtotime($request->date));
        $student_details->created_by        =   Auth::id();
        $student_details->created_at        =   date('Y-m-d H:i:s',time());
        $student_details->save();

        $lead_service                       =   new Lead_service;
        $lead_service->service_id           =   $request->service_id;
        $lead_service->lead_id              =   $lead_id;
        $lead_service->special_service_id   =   $student_details->id;
        $lead_service->created_by           =   Auth::id();
        $lead_service->created_at           =   date('Y-m-d H:i:s',time());
        $lead_service->save();

        if($lead_service->id){
            $user_name              =   User::find(Auth::id());
            $lead                   =   Lead::find($lead_id);
            $service                =   Service::find($request->service_id);
            $acc_log                =   new Activity_log;
            $acc_log->task_id       =   0;
            $acc_log->lead_id       =   $lead_id;
            $acc_log->description   =   $user_name->name." Added ".$service->name." for ".$lead->first_name;
            $acc_log->created_by    =   Auth::id();
            $acc_log->created_at    =   date('Y-m-d H:i:s',time());
            $acc_log->save();
            return response()->json(['success'=>'Service Added Successfully !']);
        } else {
            return response()->json(['error'=>'Service Added Unsuccessful !']);
        }
    }

    public function lead_special_service_update(Request $request,$id,$university_id,$course_id){
        date_default_timezone_set("Asia/Dhaka");
        $student_details                    =   Student_detail::find($id);
        $student_details->university_id     =   $university_id;
        $student_details->course_id         =   $course_id;
        $student_details->updated_at        =   date('Y-m-d H:i:s',time());
        $student_details->save();
        if($student_details->id){
            $user_name              =   User::find(Auth::id());
            $lead                   =   Lead::find($student_details->lead_id);
            $acc_log                =   new Activity_log;
            $acc_log->task_id       =   0;
            $acc_log->lead_id       =   $student_details->lead_id;
            $acc_log->description   =   $user_name->name." Updated student visa info for ".$lead->first_name;
            $acc_log->created_by    =   Auth::id();
            $acc_log->created_at    =   date('Y-m-d H:i:s',time());
            $acc_log->save();
            return response()->json(['success'=>'Service Updated Successfully !']);
        } else {
            return response()->json(['error'=>'Service Updated Unsuccessful !']);
        }
    }

    public function remark_add(Request $request,$id){
        date_default_timezone_set("Asia/Dhaka");
        $lead                       =   Lead::find($id);
        $lead_remark                =   new Lead_remark;
        $lead_remark->remarks       =   $request->remarks;
        $lead_remark->lead_id       =   $lead->id;
        $lead_remark->created_by    =   Auth::id();
        $lead_remark->created_at    =   date('Y-m-d H:i:s',time());
        $lead_remark->save();
        if($lead_remark->id){
            $acc_log                =   new Activity_log;
            $acc_log->task_id       =   0;
            $acc_log->lead_id       =   $lead->id;
            $acc_log->description   =   "Remark added by ".Auth::user()->name;
            $acc_log->created_by    =   Auth::id();
            $acc_log->created_at    =   date('Y-m-d H:i:s',time());
            $acc_log->save();
            return response()->json(['success'=>'Remarks Added Successfully !']);
        } else {
            return response()->json(['error'=>'Remarks Added Unsuccessful !']);
        }
    }

    public function payment_status(Request $request,$id){
        date_default_timezone_set("Asia/Dhaka");
        $lead                   =   Lead::find($id);
        $lead->payment_status   =   $request->payment_status;
        $lead->save();
        if($lead->id){
            $acc_log                =   new Activity_log;
            $acc_log->task_id       =   0;
            $acc_log->lead_id       =   $lead_id;
            $acc_log->description   =   $lead->first_name." Payment Status Changed";
            $acc_log->created_by    =   Auth::id();
            $acc_log->created_at    =   date('Y-m-d H:i:s',time());
            $acc_log->save();
            return response()->json(['success'=>'Payment Status Changed Successfully !']);
        } else {
            return response()->json(['error'=>'Payment Status Change Unsuccessful !']);
        }
    }

    public function pay_deadline_update(Request $request,$id){
        date_default_timezone_set("Asia/Dhaka");
        $lead                       =   Lead::find($id);
        $lead->payment_deadline     =   date('Y-m-d H:i:s',strtotime($request->pay_deadline));
        $lead->save();
        if($lead->id){
            $acc_log                =   new Activity_log;
            $acc_log->task_id       =   0;
            $acc_log->lead_id       =   $lead->id;
            $acc_log->description   =   $lead->first_name." Payment Deadline Changed";
            $acc_log->created_by    =   Auth::id();
            $acc_log->created_at    =   date('Y-m-d H:i:s',time());
            $acc_log->save();
            return response()->json(['success'=>'Payment Deadline Changed Successfully !']);
        } else {
            return response()->json(['error'=>'Payment Deadline Change Unsuccessful !']);
        }
    }

    public function get_state_by_country($country_id){
        $states = State::where('country_id',$country_id)->where('status',1)->get();
        $val =0;
        $str ="<option value=".$val.">Select A State</option>";
        foreach($states as $state){
            $str .="<option value=". $state->id.">".$state->name."</option>";
        }
        echo $str;
    }
    public function get_remark($id){
        $lead_remarks   = Lead_remark::where('lead_id',$id)->orderBy('id','desc')->get();
        return view('admin.lead.remarks',compact('lead_remarks'))->render();
    }
    public function load_lead_info($id){
        $lead           =       Lead::with(['user','source','status','country','occupation'])->where('id',$id)->first();
        $created_by     =       User::find($lead->created_by);
        $lead_services  =       Lead_service::where('lead_id',$lead->id)->pluck('service_id');
       
        $cur_status     =       Lead_service::with(['current_status'])->where('lead_id',$lead->id)->whereIn('service_id',$lead_services)->get()->pluck('service_status_id');
        $lead_services_status=  Service_status::whereIn('id',$cur_status)->get();
        $services       =       Service::with(['child'])->where('parent_id',0)->whereIn('id',$lead_services)->get();
       
        $available_service =    Lead_service::where('lead_id',$lead->id)->first(); 
        $lead_sources   =       Lead_source::where('status',1)->get();
        $lead_statuses  =       Lead_status::where('status',1)->get();
        $lead_remark    =       Lead_remark::where('lead_id',$id)->orderBy('id','desc')->first();
        $payment_note   =       PaymentNote::where('lead_id',$lead->id)->orderBy('id','desc')->first();
        $surveyer       =       SurveyerList::orderBy('name','ASC')->get();
        $fca            =       Fca::orderBy('name','ASC')->get();

        return view('admin.lead.info',compact('lead_remark','lead','lead_services','lead_services_status','lead_services_status','services','lead_sources','lead_statuses','cur_status','created_by','available_service','payment_note','surveyer','fca'))->render();
    }

    

    public function upload_doc(Request $request,$id){
        date_default_timezone_set("Asia/Dhaka");
        $lead                       =   Lead::find($id);
        $image                      =   $request->file('file');
        $imageName                  =   $image->getClientOriginalName();
        $load_document              =   new Lead_document;
        $load_document->name        =   $imageName;
        $load_document->lead_id     =   $lead->id;
        $load_document->document_id =   0;
        $load_document->created_by  =   Auth::id();
        $load_document->created_at  =   date('Y-m-d H:i:s',time());
        $load_document->save();
        $destinationPath            =   public_path('/documents');
        $image->move($destinationPath,$imageName);
        return response()->json(['success'=>"File Uploaded Successfully"]);
    }


    // public function upload_docleadfile(Request $request,$id,$serv_id){
    //     date_default_timezone_set("Asia/Dhaka");

    //     $documentUpload = $request->file('file');
    //     if ( !empty( $documentUpload )) {
    //         $documentname = $documentUpload->getClientOriginalName();
    //         $path = 'public/documentsLead/';
    //         $documentUpload->move($path,$documentname);
    //         $leadDocument = $documentname;
    //     } else {
    //         $leadDocument = '';
    //     }


    //     $data = [
    //         'lead_id'       => $id,
    //         'service_id'    => $serv_id,
    //         'file_id'       => $request->file_id,
    //         'document'      => $leadDocument,
    //         'status'        => 2,
    //         'created_by'    => Auth::id(),
    //         'ip_address'    => $request->ip(),
    //         'machine_name'  => php_uname('n')

    //     ];
    //     $InsertData = DB::table('lead_documents_relation')
    //                     ->insert($data);

    //     if ( $InsertData ) {
    //         $FlsMsg = "File Uploaded Successfully add";
    //     }else {
    //         $FlsMsg = "Try again";
    //     }


    //     return response()->json(['success'=>$FlsMsg]);
    // }


    public function upload_docleadfile(Request $request,$id,$serv_id){
        date_default_timezone_set("Asia/Dhaka");
        $lead                       =   Lead::find($id);

        $documentUpload = $request->file('file');

        //dd($request);
        if ( !empty( $documentUpload )) {
            $documentname = $documentUpload->getClientOriginalName();
            $path = base_path();
            $documentUpload->move($path,$documentname);
            $leadDocument = $documentname;

            $DataDelete = DB::table('lead_documents_relation')
                ->where('lead_id',$lead->id)
                ->where('service_id',$serv_id)
                ->where('file_id',$request->file_id)
                ->delete();

            if($request->file_id){
                $file_id = $request->file_id;
            }else{
                $file_id = 0;
            }

            $data = [
                'lead_id'       => $id,
                'service_id'    => $serv_id,
                'file_id'       => $file_id,
                'document'      => $leadDocument,
                'status'        => 2,
                'created_by'    => Auth::id(),
                'ip_address'    => $request->ip(),
                'machine_name'  => php_uname('n')

            ];

            $insertData = DB::table('lead_documents_relation')
                ->insert($data);

            if($insertData) {
                return redirect('/crm/lead_details_by_service/'.$lead->slug.'/'.$serv_id)->with('success', 'You have successfully upload a file');
            }else {
                return redirect('/crm/lead_details_by_service/'.$lead->slug.'/'.$serv_id)->with('wrong', 'Try again!');
            }
        } else {
            return redirect('/crm/lead_details_by_service/'.$lead->slug.'/'.$serv_id)->with('wrong', 'Please select a file first!');
        }

    }

    public function other_docs($id){
        $lead               =   Lead::find($id);
        $lead_documents     =   Lead_document::where('document_id',0)->where('lead_id',$lead->id)->get();
        return view('admin.lead.docs',compact('lead_documents'))->render();
    }

    public function lead_docs($id,$serv_id=null){
        $lead               =   Lead::find($id);

        $lead_documents     =   DB::table('lead_documents_relation')
            ->where('lead_id',$lead->id)
            ->where('service_id',$serv_id)
            ->get();

        return view('admin.lead.leadDoc',compact('lead_documents'))->render();
    }

    public function deadline_missed_admin(){
        $today      = date('Y-m-d H:i:s',time());
        $tasks = Task::with(['user'])->where('type','<',4)->where('status',0)->where('due_date','<',$today)->orWhere('call_date','<',$today)->orderBy('id','DESC')->orderBy('priority_level','DESC')->get();
        $msg='';
        $all_users=User::where('id','!=',1)->get();
        $page_name="Deadline Missed Tasks";
        $page_title="Revinr CRM || Deadline Missed Tasks";
        return view('admin.task.index',compact('page_name','page_title','tasks','all_users','msg'));
    }


    public function all_tasks(){
        // if(Auth::id()==1){
        //     $tasks = Task::with(['user'])->where('type','<',4)->orderBy('id','DESC')->orderBy('priority_level','DESC')->orderBy('status','ASC')->get();
        // } else {
        //     $tasks = Task::with(['user'])->where('created_by',Auth::id())->orderBy('id','DESC')->orderBy('priority_level','DESC')->orderBy('status','ASC')->get();
        // }
        
        $tasks = Task::with(['comments','user'])->where('status',0)->orderBy('id','DESC');
        
        if(Auth::user()->hasRole('Admin')){
            $task_ids = Task::where('status',0)->where('type','!=', 4)->pluck('id')->toArray();

            $personal_task_ids = Task::where('status',0)->where('type', 4)->where('created_by', Auth::id())->pluck('id')->toArray();

            $all_task_ids = array_merge($task_ids,$personal_task_ids);

            $tasks->whereIn('id',$all_task_ids);


        }else{
            $tasks =$tasks->where('created_by',Auth::id());
        }

        $tasks =$tasks->get();
        
        $msg='';
        $page_name="All Tasks";
        $page_title="Revinr CRM || All Tasks";
        return view('admin.task.index',compact('page_name','page_title','tasks','msg'));
    }

    public function get_academic_info($lead_id){  
        $lead = Lead::find($lead_id); 
        $academicDetails= LeadEducation::with('university')->where('lead_id', $lead_id)->where('is_spouse',0)->get(); 
        $spouse_academic_details  = LeadEducation::with('university')->where('lead_id', $lead_id)->where('is_spouse',1)->first(); 
        return view('admin.lead.lead_education',compact('lead','academicDetails','spouse_academic_details'))->render(); 
    }

     public function get_emplployment_info($lead_id){  
        $lead = Lead::find($lead_id); 
        $employment  = LeadEmployement::where('lead_id', $lead_id)->where('is_spouse',0)->get();
         
        $spouse_employment  = LeadEmployement::where('lead_id', $lead_id)->where('is_spouse',1)->first();
       
        return view('admin.lead.lead_employment_details',compact('lead','employment','spouse_employment'))->render(); 
    }
    
    public function document_verified(Request $request ,$id){ 

        date_default_timezone_set("Asia/Dhaka"); 
         
        $document                =  Lead_document::find($id);
        $document->is_verified   =   $request->verified ;  
        $document->verified_by   =   Auth::id();
        $document->verified_at   =   date('Y-m-d H:i:s',time());
        $document->update(); 

        return response()->json(['success'=>'Document Checked Successfully !']); 
    }
    
    public function documents_remarks_update(Request $request ,$id){ 

        date_default_timezone_set("Asia/Dhaka"); 
         
        $document                =  Lead_document::find($id);
        $document->documents_remarks   =   $request->documents_remarks ;  
        $document->remarks_by   =   Auth::id();
        $document->remarks_at   =   date('Y-m-d H:i:s',time());
        $document->update(); 

        return response()->json(['success'=>'Document Note Successfully Updated !']); 
    }
    
    public function required_document_verified(Request $request ,$id){ 

        date_default_timezone_set("Asia/Dhaka"); 
         
        $document                =  Lead_document::where(
            'lead_id',$request->lead_id
        )->where(
            'document_id',$id
        )->first();
        //dd($document);
        $document->is_verified   =   $request->is_verified ;  
        $document->verified_by   =   Auth::id();
        $document->verified_at   =   date('Y-m-d H:i:s',time());
        $document->update(); 

        return response()->json(['success'=>'Document save Successfully !']); 
    }


    public function req_documents_remarks_update(Request $request ,$id){ 

        date_default_timezone_set("Asia/Dhaka"); 
         
        $document                =  Lead_document::find($id);
        $document->documents_remarks   =   $request->documents_remarks ;  
        $document->remarks_by   =   Auth::id();
        $document->remarks_at   =   date('Y-m-d H:i:s',time());
        $document->update(); 

        return response()->json(['success'=>'Document Note Successfully Updated !']); 
    }



}
