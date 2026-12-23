<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\Model\Task;
use Carbon\Carbon;

class CalenderController extends Controller
{
    public function view_calendar(){ 
    	// if(Auth::id()==1){
     //        $tasks = Task::with(['comments','user'])->where('status',0)->orderBy('id','DESC');
     //    } else {
     //        $tasks = Task::with(['comments','user'])->where('status',0)->where('created_by',Auth::id())->orderBy('id','DESC')->get();
     //    }

      $tasks = Task::with(['comments','user'])->where('status',0)->orderBy('id','DESC');

      if(Auth::id()==1){
        $task_ids = Task::where('status',0)->where('type','!=', 4)->pluck('id')->toArray();

        $personal_task_ids = Task::where('status',0)->where('type', 4)->where('created_by', Auth::id())->pluck('id')->toArray();

        $all_task_ids = array_merge($task_ids,$personal_task_ids);

        $tasks->whereIn('id',$all_task_ids);


      }else{
        $tasks =$tasks->where('created_by',Auth::id());
      }

      $tasks =$tasks->get();


    	$page_name="Calendar";
      $page_title="Revinr CRM || Calendar";
      return view('admin.calender.calender',compact('page_name','page_title','tasks'));
    }

    public function addTask(Request $request)
    {
        
       $this->validate($request, 
                   [
                       'name'           => 'required',
                       'description'    => 'required',
                       'due_date'       => 'required',
                       'type'           => 'required',
                   ],[
                       'name.required' => 'Title is Required !',
                       'description.required' => 'Description is Required !',
                       'date.required' => 'Due Date is Required !',
                       'type.required' => 'Task Type is Required !',
                   ]
               );
        $task               =   new Task;
        $task->name         =   $request->name;
        $task->due_date     =   Carbon::createFromFormat('d/m/Y H:i', $request->due_date)->format('Y-m-d H:i:s');
        $task->type         =   $request->type;
        $task->description  =   $request->description;
        $task->created_by   =   Auth::id();
        $task->created_at   =   date('Y-m-d H:i:s',time());
        $task->save();

        return redirect('crm/task_calendar')->with('FlsMsg','Task Added Successfully !');
    }
}
