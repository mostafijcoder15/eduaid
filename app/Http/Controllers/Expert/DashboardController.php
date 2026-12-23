<?php

namespace App\Http\Controllers\Expert;

use App\Model\AgentQuestion;
use App\Model\ExpertCategory;
use App\Model\WebVisa_list;
use App\Expert;
use App\Webstudent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Auth;
use Hash;
use Mail;
class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $expert = Auth::guard('expert')->user();

        $page_name      =   "Dashboard";
        $page_title     =   "Revinr Experts || Dashboard";

        $questions = AgentQuestion::with(['category_data','assigned','user'])->where('assigned_expert', $expert->id)->orderBy('id','DESC')->get();

        return view('expert.home',compact('page_name','page_title','questions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $expert = Auth::guard('expert')->user();

        $page_name      =   "Dashboard";
        $page_title     =   "Revinr Experts || Dashboard";

        $question = AgentQuestion::with(['category_data','assigned','user'])->find($id);

        return view('expert.question',compact('page_name','page_title','question'));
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
        $question = AgentQuestion::with(['category_data'])->find($id);
        $question->answer = $request->answer;
        $question->update();



        if($request->answer != null){
            $user = Webstudent::find($question->user_id);
            $subject = 'Answer has been submitted || eduaid.net';
            $from = 'immigration@eduaid.net';
            $to = $user->email;

            $value['question'] = $question->question;
            $value['category'] = $question->category_data->name;
            $value['answer'] = $question->answer;


            Mail::send('site.email_template.answered_question', $value, function ($message) use ($subject, $to, $from) {
                $message->from($from);
                $message->to($to)->subject($subject);
            });

            $to = 'info@eduaid.net';

            Mail::send('site.email_template.answered_question', $value, function ($message) use ($subject, $to, $from) {
                $message->from($from);
                $message->to($to)->subject($subject);
            });
        }

        return redirect()->route('expert-home')->with('success','Updated successfully');
    }

    public function profile()
    {
        $expert = Auth::guard('expert')->user();

        $page_name      =   "Profile";
        $page_title     =   "Revinr Experts || Profile";

        $expert = Expert::with('categories')->find($expert->id);
        
        $expertCategory = $expert->categories->pluck('category_id')->toArray();
        $categories= WebVisa_list::where('parent_id','!=',0)->orderBy('name','asc')->get();

        return view('expert.profile',compact('page_name','page_title','expert','expertCategory','categories'));
    }


    public function profile_update(Request $request)
    {
        $expert_data = Auth::guard('expert')->user();

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email'
        ],[
            'name.required' => 'Name is Required !',
            'email.required' => 'Email is Required !',
        ]);

        $expert = Expert::find($expert_data->id);
        $expert->name         = $request->name;
        $expert->mobile         = $request->mobile;
        $expert->bio         = $request->bio;
        $expert->experience         = $request->experience;
        $expert->license         = $request->license;
        $expert->email        = $request->email;
        if($expert->password != ''){
            $expert->password     = Hash::make($request->password);
        }
        $expert->update();

        if($request->photo !=''){
            $destinationPath =   public_path('/experts');
            $file = $request->photo;
            $ext = $request->photo->getClientOriginalExtension();
            $fileName = 'expert_'.$expert->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $expert->photo = $fileName;
            $expert->update();
        }

        ExpertCategory::where('expert_id',$expert_data->id)->delete();
        foreach ($request->categories as $value) {
            $expert_category = new ExpertCategory;
            $expert_category->expert_id = $expert->id;
            $expert_category->category_id = $value;
            $expert_category->save();
        }

        return redirect()->route('expert-profile')
                        ->with('success','Updated successfully');
    }
}
