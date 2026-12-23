<?php

namespace App\Http\Controllers\Web;

use App\Model\StudentMessage;
use App\Model\StudentConversation;
use App\Model\WebStudentDocument;
use App\Model\Lead;
use App\Model\Country;
use App\Model\Document;
use App\Model\Lead_document;
use App\Model\WebPackage;
use App\Model\AgentQuestion;
use App\Model\WebVisa_list;
use App\Webstudent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


use App\Model\Invoice;
use App\Model\Invoice_item;

use Illuminate\Support\Str;
use Auth;
use Session;

class WebStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Session::has('to_buy')){
            return redirect()->action('AddMoneyController@postPaymentWithpaypal');
        }
        
        $page_name      =   "Profile";
        $page_title     =   "Eduaid || Profile";

        $page = "intro";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }

        return view('webstudent.home',compact('page_name','page_title','page'));
    }


    public function profile()
    {
        $page_name      =   "Profile";
        $page_title     =   "Eduaid || Profile";

        $page = "profile";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }

        $lead = Lead::find($student->lead_id);

        $country_list = Country::get();

        return view('webstudent.home',compact('page_name','page_title','page','lead','country_list'));
    }

    public function profile_user()
    {
        $page_name      =   "Profile";
        $page_title     =   "Eduaid || Profile";

        $page = "profile_q";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }

        return view('webstudent.home',compact('page_name','page_title','page','student'));
    }


    public function profile_update(Request $request)
    {
        $student = Auth::guard('webstudent')->user();

        $lead = Lead::find($student->lead_id);
        $lead->first_name = $request->name;
        $lead->email = $request->email;
        $lead->dob = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->dob)));
        $lead->phone = $request->phone;
        $lead->country = $request->country;
        $lead->update();

        if($request->password && $request->password == $request->password_confirmation){
            $change = Webstudent::find($student->id);
            $change->password = bcrypt($request->password);
            $change->update();

        }

        return redirect('web-profile/profile')->with('success','Successfully Updated!');
    }

    public function profile_user_update(Request $request)
    {
        $student = Auth::guard('webstudent')->user();
 
        $change = Webstudent::find($student->id);
        $change->name = $request->name;
        if($request->password && $request->password == $request->password_confirmation){
            $change->password = bcrypt($request->password);
        }
        $change->update();

        return redirect('web-profile/profile-user')->with('success','Successfully Updated!');
    }


    public function documents()
    {
        $page_name      =   "Profile";
        $page_title     =   "Eduaid || Profile";

        $page = "documents";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }

        $lead = Lead::find($student->lead_id);

        $package = WebPackage::find($student->current_plan);

        if($package->package_for == 'Skilled-Migration'){
            $documents = Document::with(['doc_details'])->where('service_id', 3)->where('market_id', 16)->where('status', 1)->get();
        }else{
            $documents = Document::with(['doc_details'])->where('service_id', 9)->where('market_id', 16)->where('status', 1)->get();
        }
        

        return view('webstudent.home',compact('page_name','page_title','page','lead','documents'));
    }

    public function doc_upload(Request $request,$lead_id,$document_id){
        $lead_doc = Lead_document::find($document_id);
        $response ='';
        $destinationPath            =   public_path('/documents');
        if($lead_doc){
            if($request->file('doc_'.$document_id) != ''){
                if($lead_doc->name !=''){
                    @unlink($destinationPath.'/'.$lead_doc->name);
                }
                $file=$request->file('doc_'.$document_id);
                $originalName =$file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileName='lead_doc_'.$lead_id.'_'.$document_id.'.'.$extension;
                $file->move($destinationPath, $fileName);
                $lead_doc->lead_id          = $lead_id;
                $lead_doc->document_id      = $document_id;
                $lead_doc->name             = $fileName;
                $lead_doc->updated_at       = date('Y-m-d h:i:s',time());
                $lead_doc->save();
                $response = "success";
            } 
        } else {
            $new_lead_doc = new Lead_document;
            if($request->file('doc_'.$document_id) !=''){
                $file=$request->file('doc_'.$document_id);
                $originalName =$file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileName='lead_doc_'.$lead_id.'_'.$document_id.'.'.$extension;
                $file->move($destinationPath, $fileName);
                $new_lead_doc->lead_id      = $lead_id;
                $new_lead_doc->document_id  = $document_id;
                $new_lead_doc->name         = $fileName;
                $new_lead_doc->created_by   = Auth::guard('webstudent')->id();
                $new_lead_doc->created_at   = date('Y-m-d h:i:s',time());
                $new_lead_doc->save();
                $response = "success";
            }
        }
        return $response;
    }

    public function inbox()
    {
        $page_name      =   "Inbox";
        $page_title     =   "Eduaid || Profile";

        $page = "messages";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }
        
        $messages = StudentConversation::where('lead_id', $student->lead_id)->where('student_id', $student->id)->orderBy('id','desc')->get();

        return view('webstudent.home',compact('page_name','page_title','page','messages'));
    }

    public function message_store(Request $request){
        $student = Auth::guard('webstudent')->user();

        $conversation = new StudentConversation;
        $conversation->lead_id = $student->lead_id;
        $conversation->student_id = $student->id;
        $conversation->subject = $request->subject;
        $conversation->status = 0;
        $conversation->save();

        $message = new StudentMessage;
        $message->conversation_id = $conversation->id;
        $message->message = $request->message;
        $message->msg_from = 1;
        $message->is_seen = 0;
        $message->save();

        return redirect()->action('Web\WebStudentController@message',['id' => $conversation->id])->with('success', 'Message Sent Successfully!');
    }

    public function message($id)
    {
        $page_name      =   "Inbox";
        $page_title     =   "Eduaid || Profile";

        $page = "message";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }

        $conversation = StudentConversation::find($id);
        
        $messages = StudentMessage::with('conversation')->where('conversation_id',$id)->get();

        return view('webstudent.home',compact('page_name','page_title','page','conversation','messages'));
    }

    public function message_resend(Request $request){
        $student = Auth::guard('webstudent')->user();

        $message = new StudentMessage;
        $message->conversation_id = $request->conversation_id;
        $message->message = $request->message;
        $message->msg_from = 1;
        $message->is_seen = 0;
        $message->save();

        return redirect()->action('Web\WebStudentController@message',['id' => $request->conversation_id])->with('success', 'Message Sent Successfully!');
    }

    public function package()
    {
        $page_name      =   "Package";
        $page_title     =   "Eduaid || Package";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }

        $current_package = WebPackage::find($student->current_plan);

        if($current_package->package_for == 'Skilled-Migration'){
            $page = "price_migration";
            return view('webstudent.home',compact('page_name','page_title','page','student'));
        }else{
            $page = "price_visa";
            return view('webstudent.home',compact('page_name','page_title','page','student'));
        }
    }
    public function invoice()
    {
        $student = Auth::guard('webstudent')->user();

        $invoice=Invoice::with(['items','items.service','items.currency','client','user','conv_rate'])->where('client_id', $student->lead_id)->orderBy('id','desc')->first();
        
        return view('webstudent.invoice',compact('invoice'));
    }


    public function answer()
    {
        if(Session::has('to_buy')){
            return redirect()->action('AddMoneyController@postPaymentWithpaypal');
        }
        
        $page_name      =   "Answers";
        $page_title     =   "Eduaid || Profile";

        $page = "answers";

        $student = Auth::guard('webstudent')->user();

        if($student->status == 0){
            Auth::guard('webstudent')->logout();
            return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
        }
        
        $questions = AgentQuestion::with(['category_data'])->where('user_id', $student->id)->orderBy('id','desc')->get();

        return view('webstudent.home',compact('page_name','page_title','page','questions'));
    }

    public function askagent()
    {
        $page_name      =   "Ask an Agent";
        $page_title     =   "Eduaid || Profile";

        $page = "askagent";

        $student = Auth::guard('webstudent')->user();
        $categories= WebVisa_list::where('parent_id','!=',0)->orderBy('name','asc')->get();

        return view('webstudent.home',compact('page_name','page_title','page','categories'));
    }

    public function askagent_question(Request $request)
    {
        $question = new AgentQuestion;
        $question->question = $request->question;
        $question->category = $request->category;
        $question->callback = $request->callback;
        $question->paid = 0;
        $question->save();

        if($request->file !=''){
            $destinationPath =   public_path('/user_question_files');
            $file = $request->file;
            $ext = $request->file->getClientOriginalExtension();
            $fileName = 'question_files_'.$question->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $question->file = $fileName;
            $question->update();
        }

        Session::put('to_buy', 'answer');
        Session::put('question', $question->id);

        return redirect()->action('AddMoneyController@postPaymentWithpaypal');
    }

    
}
