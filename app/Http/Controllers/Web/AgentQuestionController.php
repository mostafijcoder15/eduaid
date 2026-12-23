<?php

namespace App\Http\Controllers\Web;

use App\Expert;
use App\Model\ExpertCategory;
use App\Model\WebVisa_list;
use App\Model\AgentQuestion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use DB;
use Auth;
use Mail;
class AgentQuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name="Questions";
        $page_title="Revinr CRM || Questions";

        $questions = AgentQuestion::with(['category_data','assigned','user'])->orderBy('id','DESC')->get();
        $experts= Expert::with(['categories'])->where('status',1)->orderBy('name','ASC')->get();
        return view('admin.web.expert.questions',compact('experts','page_name','page_title','questions'));
    }

    public function assign_expert(Request $request){

        $expert = Expert::find($request->expert);
        $question               =   AgentQuestion::with(['category_data'])->find($request->question);
        $question->assigned_expert  =   $request->expert;

        $subject = 'New Question Assigned';
        $from = 'immigration@eduaid.net';
        $to = $expert->email;

        $value['question'] = $question->question;
        $value['category'] = $question->category_data->name;


        Mail::send('site.email_template.assign_question', $value, function ($message) use ($subject, $to, $from) {
            $message->from($from);
            $message->to($to)->subject($subject);
        });
        
        if($question->update()){
            return response()->json(['success'=>'Successfully Assigned !']);
        } else {
            return response()->json(['error'=>'Assign Unsuccessful !']);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        AgentQuestion::where('id',$id)->delete();
        return redirect()->back()
                        ->with('success','Question deleted successfully');
    }
}
