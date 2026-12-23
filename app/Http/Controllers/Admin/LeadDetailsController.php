<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Country;
use App\Model\Course;
use App\Model\Course_group;
use App\Model\Document;
use App\Model\Lead;
use App\Model\Invoice;
use App\Model\Lead_document;
use App\Model\Lead_service;
use App\Model\Lead_source;
use App\Model\Lead_status;
use App\Model\LeadDocumentSetting;
use App\Model\LeadDocumentRelation;
use App\Model\Occupation;
use App\Model\Service;
use App\Model\Service_status;
use App\Model\Student_detail;
use App\Model\University;
use App\Model\StudentMessage;
use App\Model\StudentConversation;
use App\Model\LeadEducation;
use App\Model\WebState;
use App\Model\LocalUniversity;
use App\Model\WebOccupation;
use App\Model\PaymentNote;
use App\Model\RelationOfficer;
use App\Model\LeadPayment;

use App\Webstudent;
use App\User;
use Auth;
use DB;
use Mail;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LeadDetailsController extends Controller
{
    public function index($slug){
    	$lead 			=	    Lead::with(['user','source','status','country','occupation'])->where('slug',$slug)->first();
        $created_by     =       User::find($lead->created_by);
        $lead_services  =       Lead_service::where('lead_id',$lead->id)->pluck('service_id');
        $lead_service_id  =     Lead_service::where('lead_id',$lead->id)->first();

        $cur_status     =       Lead_service::with(['current_status'])->where('lead_id',$lead->id)->whereIn('service_id',$lead_services)->get()->pluck('service_status_id');
        $lead_services_status=  Service_status::whereIn('id',$cur_status)->get();
        $services       =       Service::with(['child'])->where('parent_id',0)->whereIn('id',$lead_services)->get();
        
        $lead_sources   =       Lead_source::where('status',1)->get();
    	$lead_statuses 	=	    Lead_status::where('status',1)->get();
    	$countries      =       Country::all();
    	//$occupations    =       Occupation::where('status',1)->orderBy('name','asc')->get();
        $occupations    =       WebOccupation::where('status',1)->orderBy('title','asc')->get();
        $documents      =       Document::where('for_lead',1)->get();
        $spouse_accademic =     LeadEducation::where('lead_id',$lead->id)->where('is_spouse',1)->first();
        $accademic_info      =  LeadEducation::with('university')->where('lead_id',$lead->id)->where('is_spouse',0)->get();

        $local_university      =  LocalUniversity::where('type','university')->get(); 
         
        $preferred_states=      WebState::orderBy('name','ASC')->get();

        $data['EducationData'] = DB::table('education_lead')
                            ->where('lead_id',$lead->id)
                            ->get();

        $data['business_finance'] = DB::table('business_finance')
                            ->where('lead_id',$lead->id)
                            ->get();

        $data['business_finance_sec'] = DB::table('business_finance_sec')
                            ->where('lead_id',$lead->id)
                            ->get();
        $businessInfo = DB::table('business_information')
                        ->where('lead_id',$lead->id)
                        ->get();
        if( !empty( $businessInfo )) {
        // $data = '';
            foreach ($businessInfo as $row ) {
                $data['business_name_main']         = $row->business_name_main;
                $data['trading_name_main']          = $row->trading_name_main;
                $data['tel_main']                   = $row->tel_main;
                $data['fax_main']                   = $row->fax_main;
                $data['website_main']               = $row->website_main;
                $data['address_main']               = $row->address_main;
                $data['share_percent_main']         = $row->share_percent_main;
                $data['is_share_main']              = $row->is_share_main;
                $data['share_details_main']         = $row->share_details_main;
                $data['business_name_sec']          = $row->business_name_sec;
                $data['trading_name_sec']           = $row->trading_name_sec;
                $data['tel_sec']                    = $row->tel_sec;
                $data['fax_sec']                    = $row->fax_sec;
                $data['website_sec']                = $row->website_sec;
                $data['address_sec']                = $row->address_sec;
                $data['share_percent_sec']          = $row->share_percent_sec;
                $data['is_share_sec']               = $row->is_share_sec;
                $data['share_details_sec']          = $row->share_details_sec;
                $data['applicant_position_main']    = $row->applicant_position_main;
                $data['applicant_time_main']        = $row->applicant_time_main;
                $data['trading_start_year_main']    = $row->trading_start_year_main;
                $data['number_of_employee_main']    = $row->number_of_employee_main;
                $data['type_of_business_main']      = $row->type_of_business_main;
                $data['applicant_position_sec']     = $row->applicant_position_sec;
                $data['applicant_time_sec']         = $row->applicant_time_sec;
                $data['trading_start_year_sec']     = $row->trading_start_year_sec;
                $data['number_of_employee_sec']     = $row->number_of_employee_sec;
                $data['type_of_business_sec']       = $row->type_of_business_sec;
                $data['business_career_sec']        = $row->business_career_sec;
                $data['criminal_offense_sec']       = $row->criminal_offense_sec;
                $data['financial_assets_sec']       = $row->financial_assets_sec;
                $data['additional_information_sec'] = $row->additional_information_sec;
                $data['business_turnover']          = $row->business_turnover;
            }
            
        }

        if ( empty( $data )) {
            $data = '';
        }


        $query = (new Invoice)->newQuery();

        $query->with(['items','items.service','client','user','conv_rate']);
        $query->where('client_id',$lead->id);
        $code='';
        $status='';
        $sel_client='';
        $sel_counsellor='';
        $user=Auth::user();

        if(!$user->hasRole('Admin'))
        {
            $uid=\Auth::user()->id;
            $query->where('created_by',$uid);
        }
        $invoices = $query->orderBy('id','desc')->get();

       

        $conversations = array();
        $customer_details = array();

        if($lead->source_id == 4){
            $customer_details = Webstudent::where('lead_id',$lead->id)->first();
            $conversations = StudentConversation::where('lead_id', $lead->id)->where('student_id', $customer_details->id)->orderBy('id','desc')->get();
        }

    	$page_name="Lead Details";
        $page_title="Revinr CRM || Lead Details";
        //dd($lead_services_status[0]->lead_status);
        return view('admin.lead.details',compact('page_name','page_title','lead','lead_statuses','countries','occupations','lead_sources','created_by','services','documents','lead_services_status','invoices','conversations','customer_details','lead_service_id','spouse_accademic','preferred_states','accademic_info','local_university'))->with($data);
    }

    public function file_upload(Request $request,$lead_id,$document_id){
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
                $new_lead_doc->created_by   = Auth::id();
                $new_lead_doc->created_at   = date('Y-m-d h:i:s',time());
                $new_lead_doc->save();
                $response = "success";
            }
        }
        return $response;
    }


    public function lead_details_by_service($slug,$id){
        $lead           =       Lead::with(['user','source','status','country','occupation'])->where('slug',$slug)->first();
        $created_by     =       User::find($lead->created_by);
        $lead_services  =       Lead_service::where('lead_id',$lead->id)->pluck('service_id');

        $cur_status     =       Lead_service::with(['current_status'])->where('lead_id',$lead->id)->whereIn('service_id',$lead_services)->get()->pluck('service_status_id');

        $lead_services_status=  Service_status::whereIn('id',$cur_status)->get();
        $services       =       Service::with(['child'])->where('parent_id',0)->whereIn('id',$lead_services)->get();
        $service        =       Service::find($id);
        $special_info   =       '';
        if($service->id == 9){
            $special    =       Lead_service::where('lead_id',$lead->id)->where('service_id',$service->id )->first();
            $special_info =     Student_detail::find($special->special_service_id);
        }
        $universities   =       University::all();
        $course_groups  =       Course_group::all();
        $courses        =       Course::all();
        $lead_sources   =       Lead_source::where('status',1)->get();
        $lead_statuses  =       Lead_status::where('status',1)->get();
        $countries      =       Country::all();
        $service_countries      =       Country::where('service_country',1)->get();
        $occupations    =       Occupation::where('status',1)->orderBy('name','asc')->get();
        $documents      =       Document::with(['doc_details'])->where('service_id',$id)->where('for_lead',0)->where('market_id',16)->where('status',1)->get();
        /*$data['leadDocumentFile'] = DB::table('lead_document_setting AS lds')
                                    ->leftJoin('lead_documents_relation AS ldr', 'ldr.file_id', '=', 'lds.id')
                                    ->select('lds.id AS DocumentId', 'lds.title', 'lds.document AS MainDocument', 'ldr.document','ldr.file_id', 'ldr.status AS ColorStatus')
                                    ->where('ldr.lead_id',$lead->id)
                                    ->where('lds.service_id',$service->id)
                                    ->get();*/
        $data['leadServiceForm'] = LeadDocumentSetting::where('service_id',$service->id)->get();
        // echo "<pre>";
        // print_r ($data['leadDocumentFile']);
        // echo "</pre>";
        // exit;
        $serv_id        =       $service->id;
        $page_name="Lead Details Service Wise";
        $page_title="Revinr CRM || Lead Details Service Wise";
        return view('admin.lead.service_details',compact('page_name','page_title','lead','lead_statuses','countries','occupations','lead_sources','created_by','services','service','serv_id','documents','lead_services_status','special_info','universities','course_groups','courses','service_countries'))->with($data);
    }


    public function message_store(Request $request){
        $lead = Lead::find($request->lead_id);

        $conversation = new StudentConversation;
        $conversation->lead_id = $request->lead_id;
        $conversation->student_id = $request->student_id;
        $conversation->subject = $request->subject;
        $conversation->status = 0;
        $conversation->save();

        $message = new StudentMessage;
        $message->conversation_id = $conversation->id;
        $message->message = $request->message;
        $message->msg_from = 0;
        $message->is_seen = 0;
        $message->save();

        return redirect()->action('Admin\LeadDetailsController@index',['slug' => $lead->slug])->with('success', 'Message Sent Successfully!');
    }

    public function message($id)
    {
        $page_name="Lead Conversation";
        $page_title="Revinr CRM || Lead Conversation";

        $conversation = StudentConversation::find($id);

        $lead = Lead::find($conversation->lead_id);
        
        $messages = StudentMessage::with('conversation')->where('conversation_id',$id)->get();

        return view('admin.lead.message',compact('page_name','page_title','conversation','lead','messages'));
    }

    public function message_resend(Request $request){
        $message = new StudentMessage;
        $message->conversation_id = $request->conversation_id;
        $message->message = $request->message;
        $message->msg_from = 0;
        $message->is_seen = 0;
        $message->save();

        return redirect()->action('Admin\LeadDetailsController@message',['id' => $request->conversation_id])->with('success', 'Message Sent Successfully!');
    }


    public function payment_note_add(Request $request ,$id){ 

        date_default_timezone_set("Asia/Dhaka");
        
        $this->validate($request,
            [
                'note' => 'required', 
            ],[
                'note.required' => 'This field is Required !', 
            ]
        );
        $payment_note               =   new PaymentNote;
        $payment_note->note         =   $request->note;  
        $payment_note->lead_id      =   $id;
        $payment_note->created_by   =   Auth::id();
        $payment_note->created_at   =   date('Y-m-d H:i:s',time());
        $payment_note->save(); 

        return response()->json(['success'=>'Payment Note Entry Unsuccessful !']);
       

    }


    public function get_payment_note($id){ 

        $notes = PaymentNote::where(
                    'lead_id',$id
                )->orderBy(
                    'id','desc'
                )->limit(5)->get();

        return view('admin.lead.payment_note',compact('notes'));

    }
    
    public function agrement_info_add(Request $request ,$id){   
        
        date_default_timezone_set("Asia/Dhaka");
        
        // $this->validate($request,
        //     [
        //         'agrement_note' => 'required', 
        //     ],[
        //         'agrement_note.required' => 'This field is Required !', 
        //     ]
        // );
        $agrement                =  Lead::find($id);
        $agrement->agrement_sent =   $request->agrement_sent ;   
        $agrement->agrement_note =   $request->note;   
        $agrement->agrement_date =   carbon::parse($request->date); 
        $agrement->agrement_by   =   Auth::id();
        $agrement->agrement_at   =   date('Y-m-d H:i:s',time());
        $agrement->update(); 

        return response()->json(['success'=>'Agrement Note Entry Successfully !']);
       

    }
    
    public function critical_info_add(Request $request ,$id){ 
        
        $admin =Auth::user();

        date_default_timezone_set("Asia/Dhaka");
        
        // $this->validate($request,
        //     [
        //         'critical_info' => 'required', 
        //     ],[
        //         'critical_info.required' => 'This field is Required !', 
        //     ]
        // );
        $agrement                =  Lead::find($id); 
        $agrement->critical_info =   $request->note;   
        $agrement->critical_date =   carbon::parse($request->date);
        $agrement->status        =   $request->status; 
        $agrement->critical_by   =   Auth::id();
        $agrement->critical_at   =   date('Y-m-d H:i:s',time());
        $agrement->update(); 
        
        //Notification
        
         
        
        
        // $userAssignedToNotify = User::where('id',$agrement->assigned_to)->first(); 

        // if(!empty($userAssignedToNotify)){

        //     $notification =\Notification::send($userAssignedToNotify, new \App\Notifications\UserNotification($agrement,"UserCriticalInfo",$admin));
            
        //     $data['name'] = $userAssignedToNotify->name; 
        //     $data['slug'] = $agrement->slug;
        //     $user_mail =$userAssignedToNotify->email;
             
        //     $from = 'immigration@eduaid.net';
             
    
        //     Mail::send('admin.email_template.assigned_user_email',$data, function ($message) use ($user_mail,$from) {
        //         $message->from($from);
        //         $message->to($user_mail)->subject('Critical Info');
        //     });
        // }
        
        
        //All Admin role User
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotifyAdmin  = User::whereIn('id',$admin_role_user_id)->where('status',1)->where('active_status',1)->get();  
        
        $critical_date_info =date('d M Y',strtotime($agrement->critical_date));

        if(count($userToNotifyAdmin)>0){ 
            foreach ($userToNotifyAdmin as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($agrement,"AdminUserCriticalInfo",$admin));
                
                $data['name'] = $user->name; 
                $data['slug'] = $agrement->slug; 
                $data['subject']=$agrement->critical_info;
                $data['created_name'] = $agrement->critical_user->name ?? '';
                $data['date'] = $critical_date_info; 
                $user_mail =$user->email; 
                $from = 'immigration@eduaid.net';
                  
        
                Mail::send('admin.email_template.critical_info_email',$data, function ($message) use ($user_mail,$from,$agrement) {
                    $message->from($from);
                    $message->to($user_mail)->subject("Deadline " . date('d M Y',strtotime($agrement->critical_date)));
                });
            } 
        }
        
        
        //All Counselor role User
        $counselor_role_user_id = DB::table('role_user')->where('role_id',7)->pluck('user_id');  
        $userToNotifyCounselor  = User::whereIn('id',$counselor_role_user_id)->where('status',1)->where('active_status',1)->get();   

        if(count($userToNotifyCounselor)>0){ 
            foreach ($userToNotifyCounselor as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($agrement,"AdminUserCriticalInfo",$admin));
                
                $data['name'] = $user->name; 
                $data['slug'] = $agrement->slug; 
                $data['created_name'] = $agrement->critical_user->name ?? '';
                $data['date'] = $critical_date_info; 
                $data['subject']=$agrement->critical_info;
                $user_mail =$user->email; 
                $from = 'immigration@eduaid.net';
                  
        
                Mail::send('admin.email_template.critical_info_email',$data, function ($message) use ($user_mail,$from,$agrement) {
                    $message->from($from);
                    $message->to($user_mail)->subject("Deadline " . date('d M Y',strtotime($agrement->critical_date)));
                });
            } 
        }
        
        // Relation office User
        
        $assigned_user_id =RelationOfficer::where('lead_id',$id)->pluck('user_id');

        if($assigned_user_id){

            $userToNotifyAssigned = User::whereIn('id',$assigned_user_id)->where('status',1)->where('active_status',1)->get();   
            
            if(count($userToNotifyAssigned)>0){ 
                foreach ($userToNotifyAssigned as $key => $user) {
                    \Notification::send($user, new \App\Notifications\UserNotification($agrement,"AdminUserCriticalInfo",$admin));
                    
                    $data['name'] = $user->name; 
                    $data['slug'] = $agrement->slug;
                    $data['date'] = $critical_date_info;
                    $data['subject']=$agrement->critical_info;
                    $user_mail =$user->email;
                    $from = 'immigration@eduaid.net'; 
            
                    Mail::send('admin.email_template.critical_info_email',$data, function ($message) use ($user_mail,$from,$agrement) {
                        $message->from($from);
                        $message->to($user_mail)->subject("Deadline " . date('d M Y',strtotime($agrement->critical_date)));
                    });
                }  
            }  
        } 

        return response()->json(['success'=>'Critical Note Entry Successfully !']);
       

    }
    
    
    public function surveyer_add(Request $request ,$id){ 
        
        //dd($request->surveyer_id);

        date_default_timezone_set("Asia/Dhaka");
        
        // $this->validate($request,
        //     [
        //         'agrement_note' => 'required', 
        //     ],[
        //         'agrement_note.required' => 'This field is Required !', 
        //     ]
        // );
        $surveyer                =  Lead::find($id);
        $surveyer->surveyer_id   =   $request->surveyer_id;    
        $surveyer->update(); 

        return response()->json(['success'=>'Surveyer Entry Successfully !']);
       

    }
    
    public function fca_add(Request $request ,$id){ 

        date_default_timezone_set("Asia/Dhaka");
        
        // $this->validate($request,
        //     [
        //         'agrement_note' => 'required', 
        //     ],[
        //         'agrement_note.required' => 'This field is Required !', 
        //     ]
        // );
        $fca                =  Lead::find($id);
        $fca->fca_id        =   $request->fca_id;    
        $fca->update(); 

        return response()->json(['success'=>'FCA Entry Successfully !']);
       

    }
    
    public function lead_payment_add(Request $request, $id){
        
       $lead_payment_info =Lead::find($id); 
       if($request->lead_payment_info !=''){
          $lead_payment_info->lead_payment_info =$request->lead_payment_info; 
          $lead_payment_info->update();
       }
       
       
       $payment = LeadPayment::where('lead_id',$id)->get();
       if(count($payment) > 0){
           foreach($payment as $row){
             $row->delete();
           }
       }
        
       $lead_payment_1 =new LeadPayment;
       $lead_payment_1->lead_id =$id;
       $lead_payment_1->stage_no =1;
       $lead_payment_1->sl_no =1;
       $lead_payment_1->stage_name =$request->stage_name_1;
       $lead_payment_1->amount =$request->stage_amount_1;
       $lead_payment_1->remarks =$request->stage_remarks_1;
       $lead_payment_1->created_by =Auth::user()->id;
       $lead_payment_1->save(); 
       
       $lead_payment_2 =new LeadPayment;
       $lead_payment_2->lead_id =$id;
       $lead_payment_2->stage_no =2;
       $lead_payment_2->sl_no =2;
       $lead_payment_2->stage_name =$request->stage_name_2;
       $lead_payment_2->amount =$request->stage_amount_2;
       $lead_payment_2->remarks =$request->stage_remarks_2;
       $lead_payment_2->created_by =Auth::user()->id;
       $lead_payment_2->save();
       
       $lead_payment_22 =new LeadPayment;
       $lead_payment_22->lead_id =$id;
       $lead_payment_22->stage_no =2;
       $lead_payment_22->sl_no =3;
       $lead_payment_22->stage_name =$request->stage_name_22;
       $lead_payment_22->amount =$request->stage_amount_22;
       $lead_payment_22->remarks =$request->stage_remarks_22;
       $lead_payment_22->created_by =Auth::user()->id;
       $lead_payment_22->save();
       
       $lead_payment_3 =new LeadPayment;
       $lead_payment_3->lead_id =$id;
       $lead_payment_3->stage_no =3;
       $lead_payment_3->sl_no =4;
       $lead_payment_3->stage_name =$request->stage_name_3;
       $lead_payment_3->amount =$request->stage_amount_3;
       $lead_payment_3->remarks =$request->stage_remarks_3;
       $lead_payment_3->created_by =Auth::user()->id;
       $lead_payment_3->save();
       
       
       $lead_payment_4 =new LeadPayment;
       $lead_payment_4->lead_id =$id;
       $lead_payment_4->stage_no =4;
       $lead_payment_4->sl_no =5;
       $lead_payment_4->stage_name =$request->stage_name_4;
       $lead_payment_4->amount =$request->stage_amount_4;
       $lead_payment_4->remarks =$request->stage_remarks_4;
       $lead_payment_4->created_by =Auth::user()->id;
       $lead_payment_4->save();
       
       $lead_payment_41 =new LeadPayment;
       $lead_payment_41->lead_id =$id;
       $lead_payment_41->stage_no =4;
       $lead_payment_41->sl_no =6;
       $lead_payment_41->stage_name =$request->stage_name_41;
       $lead_payment_41->amount =$request->stage_amount_41;
       $lead_payment_41->remarks =$request->stage_remarks_41;
       $lead_payment_41->created_by =Auth::user()->id;
       $lead_payment_41->save();
       
       
       $lead_payment_42 =new LeadPayment;
       $lead_payment_42->lead_id =$id;
       $lead_payment_42->stage_no =4;
       $lead_payment_42->sl_no =7;
       $lead_payment_42->stage_name =$request->stage_name_42;
       $lead_payment_42->amount =$request->stage_amount_42;
       $lead_payment_42->remarks =$request->stage_remarks_42;
       $lead_payment_42->created_by =Auth::user()->id;
       $lead_payment_42->save();
       
       $lead_payment_5 =new LeadPayment;
       $lead_payment_5->lead_id =$id;
       $lead_payment_5->stage_no =5;
       $lead_payment_5->sl_no =8;
       $lead_payment_5->stage_name =$request->stage_name_5;
       $lead_payment_5->amount =$request->stage_amount_5;
       $lead_payment_5->remarks =$request->stage_remarks_5;
       $lead_payment_5->created_by =Auth::user()->id;
       $lead_payment_5->save();
       
       return response()->json(['success'=>'Lead Payment Save Successfully !']);
    }
}
