<?php

namespace App\Http\ViewComposers;
use Auth;
use DB;
use App\Model\Lead;
use Illuminate\Contracts\View\View;
use App\Model\Task;
use App\Model\Lead_task;
use App\Model\RelationOfficer;

class NotificationComposer {

    public function compose(View $view){
        if(Auth::id() ==1){
            $lead_all 	=	Lead::where('source_id','1')->where('assigned_to',1)->where('id','>',5186)->orderBy('id','desc')->get();
            $count 		=	Lead::where('source_id','1')->where('id','>',5186)->where('assigned_to',1)->count();
            $task_all 	=	Task::where('status',0)->whereDate('due_date', '=', date('Y-m-d'))->orWhereDate('call_date', '=', date('Y-m-d'))->get();
            $task_count =	Task::where('status',0)->whereDate('due_date', '=', date('Y-m-d'))->orWhereDate('call_date', '=', date('Y-m-d'))->count();
        } else {
            //$lead_all 	=	Lead::where('source_id','1')->where('id','>',5186)->where('assigned_to',Auth::id())->where('is_seen',0)->orderBy('id','desc')->get();
            //$count 		=	Lead::where('source_id','1')->where('id','>',5186)->where('assigned_to',Auth::id())->where('is_seen',0)->count();
            
            $lead_assign_ids 	=	Lead::where('assigned_to',Auth::id())->pluck('id')->toArray();

            $relation_officer_lead_id = RelationOfficer::where('user_id',Auth::id())->pluck('lead_id')->toArray(); 

            $lead_relation_ids  =Lead::whereIn('id',$relation_officer_lead_id)->pluck('id')->toArray();  
            
            $lead_critical_ids = Lead::where('critical_by',Auth::id())->pluck('id')->toArray();
            

            $lead_all   =   Lead::where(
                'source_id','1'
            )->where(
                'id','>',5186
            )->whereIn(
                'id',array_merge($lead_assign_ids, $relation_officer_lead_id, $lead_critical_ids)
            )->where(
                'is_seen',0
            )->orderBy(
                'id','desc'
            )->get();
            
            //dd($lead_all);
            
            
            
            $count      =   Lead::where(
                'source_id','1'
            )->where(
                'id','>',5186
            )->whereIn(
                'id',array_merge($lead_assign_ids, $relation_officer_lead_id, $lead_critical_ids)
            )->where(
                'is_seen',0
            )->count();
            
            $lead_ids 	=	Lead::where('assigned_to',Auth::id())->pluck('id')->toArray();

            $task_all 	=	Task::where('status',0)->whereIn('lead_id',$lead_ids)->whereDate('due_date', '=', date('Y-m-d'))->orWhereDate('call_date', '=', date('Y-m-d'))->get();
            $task_count =	Task::where('status',0)->whereIn('lead_id',$lead_ids)->whereDate('due_date', '=', date('Y-m-d'))->orWhereDate('call_date', '=', date('Y-m-d'))->count();
        }

        $view->with('web_lead_notifi',$lead_all);
        $view->with('web_lead_notifi_count',$count);

        $view->with('task_notifi',$task_all);
        $view->with('task_notifi_count',$task_count);
    }
}

?>