<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Activity_log;
use App\Model\Country;
use App\Model\Lead;
use App\Model\Lead_document;
use App\Model\Lead_note;
use App\Model\Lead_service;
use App\Model\Lead_source;
use App\Model\Lead_status;
use App\Model\Lead_tag;
use App\Model\Occupation;
use App\Model\Service;
use App\Model\Tag;
use App\Model\Task;
use App\Model\LocalUniversity;
use App\Model\LeadEmployement;
use App\Model\LeadEducation;
use App\Model\WebOccupation;
use App\Model\WebState;
use App\Model\Lead_remark; 
use App\Model\RelationOfficer; 
use App\Model\SurveyerList; 
use App\Model\Fca;
use App\User;
use App\Webstudent;
use Auth;
use DB;
use Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index_OLD()
    { 

        $user = Auth::user(); 
        
        if($user->hasRole('Admin')){
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->orderBy('id','DESC')->paginate(40);
            

        }elseif($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
            $leads  =   Lead::with(['user','source','status','leadtag','assigned_user'])->whereIn('id',$all_lead_ids)->orderBy('id','DESC')->paginate(40);
            
        }else{
            $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
           $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->whereIn('id',$all_lead_ids)->orderBy('id','DESC')->paginate(40);
            
            
        }
        $tags           =       Tag::all();
        $lead_sources   =       Lead_source::where('status',1)->get();
        $countries      =       Country::orderBy('country_name','asc')->get();
        $statuses       =       Lead_status::where('status',1)->orderBy('serial','ASC')->get();
        $preferred_states=      WebState::orderBy('name','ASC')->get();
        // $occupations    =       Occupation::where('status',1)->get();
        $occupations    =       WebOccupation::where('status',1)->get();
        $service_countries =    Country::where('service_country',1)->get();
        $assigned_users =       User::where('status',1)->orderBy('name','ASC')->get();
        $surveyer       =       SurveyerList::orderBy('name','ASC')->get();
        $fca            =       Fca::orderBy('name','ASC')->get();
        $page_name="Leads";
        $page_title="Revinr CRM || Leads";
        return view('admin.lead.index',compact('leads','page_name','page_title','tags','lead_sources','countries','statuses','occupations','service_countries','assigned_users','preferred_states','surveyer','fca'));
    }
    
    
    public function index(Request $request)
    { 

        $request->flash(); 

        $user = Auth::user(); 
        
        if($user->hasRole('Admin')){
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->orderBy('id','DESC'); 

        }elseif($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
            $leads  =   Lead::with(['user','source','status','leadtag','assigned_user'])->whereIn('id',$all_lead_ids)->orderBy('id','DESC');
        }else{
            $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
           $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->whereIn('id',$all_lead_ids)->orderBy('id','DESC');
        }

        if($request->from != '' && $request->from != null && $request->to != '' && $request->to != null ){
           
            $leads->whereDate(
                'created_at','>=', Carbon::parse($request->from)
            )->whereDate('created_at','<=',Carbon::parse($request->to)); 
        } 

        if($request->source_id !=0){
            
            $leads->where('source_id',$request->source_id);
        }
        
        if($request->agrement_sent){
            
            $leads->where('agrement_sent',$request->agrement_sent);
        }

        // if($status_id !=0){
            
        //     $sql->where('status_id',$status_id);
        // }
        
        if($request->nationality !=0){
            
            $leads->where('country',$request->nationality);
        }

        if($request->country_id !=0){

            $survice_ids  =Service::where('country_id',$request->country_id)->pluck('id'); 

            $lead_ids =Lead_service::whereIn('service_id',$survice_ids)->pluck('lead_id'); 
            
            $leads->whereIn('id',$lead_ids);
        }
         

        if($request->name){
            
            $leads->where('first_name','LIKE', '%'.$request->name.'%');
        }

        if($request->dob){
            
            $leads->whereDate('dob','=',Carbon::parse($request->dob));
        }

        if($request->age_range){
             
            $leads->where('age_range','LIKE', '%'.$request->age_range.'%');
        }

        if($request->email){
             
            $leads->where('email','LIKE', '%'.$request->email.'%');
        }

        if($request->phone){
             
             $leads->where('phone','LIKE', '%'.$request->phone.'%');
        }
        
        if($request->address){
             
             $leads->where('address','LIKE', '%'.$request->address.'%');
        }

        if($request->remarks){

            $lead_ids_rmks =Lead_remark::where('remarks','LIKE', '%'.$request->remarks.'%')->pluck('lead_id')->toArray();
            
            $lead_ids_note =Lead_note::where('note','LIKE', '%'.$request->remarks.'%')->pluck('lead_id')->toArray(); 

            $leads->whereIn('id',array_merge($lead_ids_rmks,$lead_ids_note));
        } 
        
        if($request->priority){
            $leads->where('priority',$request->priority);
        }

        if($request->srv_id){
            $leads->where('surveyer_id',$request->srv_id);
        }

        if($request->fca_id){
            $leads->where('fca_id',$request->fca_id);
        }
        
        if($request->critical_date != '' && $request->critical_date != null ){
           
            $leads->whereDate(
                'critical_date','<=', Carbon::parse($request->critical_date)
            )->where('status',1); 
        }
        
        
        if($request->status_id !=0){
            
            //$sql->where('status_id',$status_id);
            
            if($request->status_id == 1){
                $service_lead_ids = Lead_service::whereIn('service_status_id',[6,15,30,45])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 2){
                 $service_lead_ids = Lead::where('status_id','>',1)->pluck('id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 3){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[9,18,33,47])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 4){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[48])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 5){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[49])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 6){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[50])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 7){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[51])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 8){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[12,21,36,52])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 9){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[13,22,37,61])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 10){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[14,23,38,53])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 11){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[54,62,63,64])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 12){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[55])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 13){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[56])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 14){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[65])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 15){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[66])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 16){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[67])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }
        }


        if($request->service_id){
            $service_id =$request->service_id;
            $service_ids=[];

            if($service_id ==1){

                $service_ids =[4,11];

            }elseif ($service_id==2) {

                $service_ids=[3,6,7,8,10];
                
            }

            $service_lead_ids=Lead_service::whereIn('service_id',$service_ids)->pluck('lead_id')->toArray();

            $leads->whereIn('id',$service_lead_ids);
        }
        

        if($request->business_exp !='' && $request->business_exp !=null){

            $lead_ids = DB::table('business_information')->where('applicant_time_main',$request->business_exp)->pluck('lead_id')->toArray(); 

            $leads =$leads->whereIn('id',$lead_ids);  
        }

        if($request->total_asset !='' && $request->total_asset !=null){

            $lead_ids = DB::table('business_information')->where('financial_assets_sec',$request->total_asset)->pluck('lead_id')->toArray();

            $leads =$leads->whereIn('id',$lead_ids);  
        }

        if($request->business_turnover !='' && $request->business_turnover !=null){

            $lead_ids = DB::table('business_information')->where('business_turnover',$request->business_turnover)->pluck('lead_id')->toArray(); 

            $leads =$leads->whereIn('id',$lead_ids); 
        }
 

        if($request->user_id !=0){
             
             $leads->where('assigned_to',$request->user_id); 
        }
        
        
        
        if($request->relation_id !=0) {  
            
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $request->relation_id)->pluck('lead_id')->toArray();  
             
            $leads->whereIn('id',$relation_lead_ids);
        }
        
        

        if($request->preferred_state){
             
             $leads->where('preferred_state',$request->preferred_state);
        }

        if($request->highest_edu){
            
             $leads->where('highest_edu',$request->highest_edu);
        }

        if($request->skill_occupation_id !=0){
            
             $leads->where('occupation',$request->skill_occupation_id);
        }

        if($request->eng_proficiency){
            
             $leads->where('prof_level',$request->eng_proficiency);
        }

        if($request->work_exp){
            
             $leads->where('job_exp',$request->work_exp);
        }

        if($request->skill_score !=0){
             
             $leads->where('score',$request->skill_score);
        }

        if($request->tags !=''){  

             $leads->where('tags','LIKE', '%'.$request->tags.'%');
        }
        
        $user = Auth::user();
        
        if($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            
             
         $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
            $leads->whereIn('id',$all_lead_ids);
        }
        


        $leads =$leads->paginate(50);
        $page_sl=new \App\Helpers\PageSL($leads);
        $tags           =       Tag::all();
        $lead_sources   =       Lead_source::where('status',1)->get();
        $countries      =       Country::orderBy('country_name','asc')->get();
        $statuses       =       Lead_status::where('status',1)->orderBy('serial','ASC')->get();
        $preferred_states=      WebState::orderBy('name','ASC')->get();
        // $occupations    =       Occupation::where('status',1)->get();
        $occupations    =       WebOccupation::where('status',1)->get();
        $service_countries =    Country::where('service_country',1)->get();
        $assigned_users =       User::where('status',1)->orderBy('name','ASC')->get();
        $surveyer       =       SurveyerList::orderBy('name','ASC')->get();
        $fca            =       Fca::orderBy('name','ASC')->get();
        $page_name="Leads";
        $page_title="Revinr CRM || Leads";
        return view('admin.lead.index',compact('leads','page_name','page_title','tags','lead_sources','countries','statuses','occupations','service_countries','assigned_users','preferred_states','surveyer','fca','page_sl'));
    }


    public function lead_list_export(Request $request){
        // $page = $request->page;
        
        
        $user = Auth::user();
         
        
        if($user->hasRole('Admin')){
            $leads =  Lead::with(['user','source','status','leadtag','assigned_user']);

        }elseif($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            $leads = Lead::with(['user','source','status','leadtag','assigned_user'])->where('assigned_to',$user->id)->orWhere('created_by',$user->id);
        }
        
        
        if($request->from != '' && $request->from != null && $request->to != '' && $request->to != null ){
           
            $leads->whereDate(
                'created_at','>=', Carbon::parse($request->from)
            )->whereDate('created_at','<=',Carbon::parse($request->to)); 
        } 

        if($request->source_id !=0){
            
            $leads->where('source_id',$request->source_id);
        }
        
        if($request->agrement_sent){
            
            $leads->where('agrement_sent',$request->agrement_sent);
        } 
        
        if($request->nationality !=0){
            
            $leads->where('country',$request->nationality);
        }

        if($request->country_id !=0){

            $survice_ids  =Service::where('country_id',$request->country_id)->pluck('id'); 

            $lead_ids =Lead_service::whereIn('service_id',$survice_ids)->pluck('lead_id'); 
            
            $leads->whereIn('id',$lead_ids);
        }
         

        if($request->name){
            
            $leads->where('first_name','LIKE', '%'.$request->name.'%');
        }

        if($request->dob){
            
            $leads->whereDate('dob','=',Carbon::parse($request->dob));
        }

        if($request->age_range){
             
            $leads->where('age_range','LIKE', '%'.$request->age_range.'%');
        }

        if($request->email){
             
            $leads->where('email','LIKE', '%'.$request->email.'%');
        }

        if($request->phone){
             
             $leads->where('phone','LIKE', '%'.$request->phone.'%');
        }
        
        if($request->address){
             
             $leads->where('address','LIKE', '%'.$request->address.'%');
        }

        if($request->remarks){

            $lead_ids_rmks =Lead_remark::where('remarks','LIKE', '%'.$request->remarks.'%')->pluck('lead_id')->toArray();
            
            $lead_ids_note =Lead_note::where('note','LIKE', '%'.$request->remarks.'%')->pluck('lead_id')->toArray(); 

            $leads->whereIn('id',array_merge($lead_ids_rmks,$lead_ids_note));
        } 
        
        if($request->priority){
            $leads->where('priority',$request->priority);
        }

        if($request->srv_id){
            $leads->where('surveyer_id',$request->srv_id);
        }

        if($request->fca_id){
            $leads->where('fca_id',$request->fca_id);
        }
        
        if($request->critical_date != '' && $request->critical_date != null ){
           
            $leads->whereDate(
                'critical_date','<=', Carbon::parse($request->critical_date)
            )->where('status',1); 
        }
        
        
        if($request->status_id !=0){
            
            //$sql->where('status_id',$status_id);
            
            if($request->status_id == 1){
                $service_lead_ids = Lead_service::whereIn('service_status_id',[6,15,30,45])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 2){
                 $service_lead_ids = Lead::where('status_id','>',1)->pluck('id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 3){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[9,18,33,47])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 4){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[48])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
                
            }elseif($request->status_id == 5){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[49])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 6){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[50])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 7){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[51])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 8){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[12,21,36,52])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 9){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[13,22,37,61])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 10){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[14,23,38,53])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 11){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[54,62,63,64])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 12){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[55])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 13){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[56])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 14){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[65])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 15){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[66])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }elseif($request->status_id == 16){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[67])->pluck('lead_id')->toArray();
                $leads->whereIn('id',$service_lead_ids);
            }
        }


        if($request->service_id){
            $service_id =$request->service_id;
            $service_ids=[];

            if($service_id ==1){

                $service_ids =[4,11];

            }elseif ($service_id==2) {

                $service_ids=[3,6,7,8,10];
                
            }

            $service_lead_ids=Lead_service::whereIn('service_id',$service_ids)->pluck('lead_id')->toArray();

            $leads->whereIn('id',$service_lead_ids);
        }
        

        if($request->business_exp !='' && $request->business_exp !=null){

            $lead_ids = DB::table('business_information')->where('applicant_time_main',$request->business_exp)->pluck('lead_id')->toArray(); 

            $leads =$leads->whereIn('id',$lead_ids);  
        }

        if($request->total_asset !='' && $request->total_asset !=null){

            $lead_ids = DB::table('business_information')->where('financial_assets_sec',$request->total_asset)->pluck('lead_id')->toArray();

            $leads =$leads->whereIn('id',$lead_ids);  
        }

        if($request->business_turnover !='' && $request->business_turnover !=null){

            $lead_ids = DB::table('business_information')->where('business_turnover',$request->business_turnover)->pluck('lead_id')->toArray(); 

            $leads =$leads->whereIn('id',$lead_ids); 
        }
 

        if($request->user_id !=0){
             
             $leads->where('assigned_to',$request->user_id); 
        }
        
        
        
        if($request->relation_id !=0) {  
            
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $request->relation_id)->pluck('lead_id')->toArray();  
             
            $leads->whereIn('id',$relation_lead_ids);
        }
        
        

        if($request->preferred_state){
             
             $leads->where('preferred_state',$request->preferred_state);
        }

        if($request->highest_edu){
            
             $leads->where('highest_edu',$request->highest_edu);
        }

        if($request->skill_occupation_id !=0){
            
             $leads->where('occupation',$request->skill_occupation_id);
        }

        if($request->eng_proficiency){
            
             $leads->where('prof_level',$request->eng_proficiency);
        }

        if($request->work_exp){
            
             $leads->where('job_exp',$request->work_exp);
        }

        if($request->skill_score !=0){
             
             $leads->where('score',$request->skill_score);
        }

        if($request->tags !=''){  

             $leads->where('tags','LIKE', '%'.$request->tags.'%');
        }
        
         
        
        if($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            
             
         $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
            $leads->whereIn('id',$all_lead_ids);
        }

        $leads =$leads->orderBy('id','DESC')->get();
        
       

        $data=[];

        foreach ($leads as $key => $value) {
            
            $lead_service_id =Lead_service::where(
                'lead_id',$value->id
            )->pluck('service_id')->toArray(); 

            $service =Service::whereIn('id',$lead_service_id)->pluck('name'); 
            
            $s_name='';
    
            if($service){
                foreach ($service as $key => $name) {
                 $s_name .=$name. ', ';  
                }  
            } 

            $data[]=[
                'name'         =>$value->first_name .' '. $value->last_name,
                'phone'        =>$value->phone,
                'source'       =>$value->source->name ?? '', 
                'service_name' =>$s_name,  
                'lead_url'     =>$value->lead_url ?? '',  
                'assigned_user'=>$value->assigned_user->name ?? '', 
                'created_at'   =>date('d/m/Y',strtotime($value->created_at)),
                'status'       =>$value->status->name ?? 'N/A',  
           ];
        }


        $leads = collect($data);

        return (new FastExcel($leads))->download('leads.xlsx', function ($row) {
                                                                         
            return [
                'Name'          => $row['name'],
                'Phone'         => $row['phone'],
                'Source'        => $row['source'], 
                'Service'       => $row['service_name'],
                'Url'           => $row['lead_url'],
                'Assigned User' => $row['assigned_user'], 
                'Created At' => $row['created_at'], 
                'Status' => $row['status'],  
            ];
        });


    }



    public function lead_checked_list_delete(Request $request){ 
         
         $myArray = explode(',', $request->lead_list_id);
         $ids = collect($myArray)->toArray();

         $leads = Lead::whereIn('id',$ids)->get();
        

         if (count($leads)>0) {
            foreach ($leads as $key => $value) {
                $lead = Lead::find($value->id); 
                $lead->delete();

                LeadEducation::where('lead_id',$lead->id)->delete(); 
                
                LeadEmployement::where('lead_id',$lead->id)->delete(); 

                Lead_service::where('lead_id',$lead->id)->delete(); 

                DB::table('business_information')->where('lead_id',$lead->id)->delete();

                DB::table('business_finance')->where('lead_id',$lead->id)->delete();

                DB::table('business_finance_sec')->where('lead_id',$lead->id)->delete(); 
            }

         }
    }
    
    
    public function lead_checked_list_user_update(Request $request){  
        
         $admin =Auth::user();

         $myArray = explode(',', $request->lead_list_id);
         $ids = collect($myArray)->toArray();

         $assigned_to =$request->user_id;  

         $leads = Lead::whereIn('id',$ids)->get(); 

         if (count($leads)>0) {
            foreach ($leads as $key => $value) {
                $lead = Lead::find($value->id); 
                $lead->assigned_to =$assigned_to;
                $lead->update();
            }

         }
         
         $assign_leads = Lead::whereIn('id',$ids)->orderBy('id','ASC')->first(); 
         
         
         
         
         //Assigned User
        $userToNotify = User::where('id',$assigned_to)->where('status',1)->where('active_status',1)->first();  
        
        if(!empty($userToNotify)){

            $notification =\Notification::send($userToNotify, new \App\Notifications\UserNotification($leads,"Assigned",$admin));
            
            
            $data['name'] = $userToNotify->name; 
            $data['slug'] = $assign_leads->slug;
            $user_mail =$userToNotify->email;
            $from = 'immigration@eduaid.net';
            //$user_mail = 'mostafijcoder15@gmail.com';
    
            Mail::send('admin.email_template.assigned_user_email',$data, function ($message) use ($user_mail,$from) {
                $message->from($from);
                $message->to($user_mail)->subject('New Lead Assigned to you');
            });
        }
        
        // All Admin User
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotifyAdmin  = User::whereIn('id',$admin_role_user_id)->where('status',1)->where('active_status',1)->get();  

        if(count($userToNotifyAdmin)>0){ 
            foreach ($userToNotifyAdmin as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($leads,"Assigned",$admin));
                
                $data['name'] = $user->name; 
                $data['slug'] = $assign_leads->slug;
                $user_mail =$user->email;
                $from = 'immigration@eduaid.net';
                 
        
                Mail::send('admin.email_template.assigned_user_email',$data, function ($message) use ($user_mail,$from) {
                    $message->from($from);
                    $message->to($user_mail)->subject('New Lead Assigned to you');
                });
            } 
        }
        
        
        // Relation Officer
        $assigned_user_id =RelationOfficer::whereIn('lead_id',$ids)->pluck('user_id');

        if($assigned_user_id){

            $userToNotifyAssigned = User::whereIn('id',$assigned_user_id)->where('status',1)->where('active_status',1)->get();   
            
            if(count($userToNotifyAssigned)>0){ 
                foreach ($userToNotifyAssigned as $key => $user) {
                    \Notification::send($user, new \App\Notifications\UserNotification($leads,"Assigned",$admin));
                    
                    $data['name'] = $user->name; 
                    $data['slug'] = $assign_leads->slug;
                    $user_mail =$user->email;
                    $from = 'immigration@eduaid.net'; 
            
                    Mail::send('admin.email_template.assigned_user_email',$data, function ($message) use ($user_mail,$from) {
                        $message->from($from);
                        $message->to($user_mail)->subject('New Lead Assigned to you');
                    });
                }  
            }  
        } 
    }


         

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(Auth::id()==1){
            $sources    =       Lead_source::where('status',1)->orderBy('name','asc')->get();

            $users      =       User::all();
            $relation_officer = User::where('is_relation_office',1)->orderBy('name','ASC')->where('status',1)->get();
        }else{
            $sources    =       Lead_source::where('status',1)->orderBy('name','asc')->get();
            $users      =       User::where('id',Auth::id())->get();
            $relation_officer = User::where('is_relation_office',1)->orderBy('name','ASC')->where('status',1)->get();
        }
        $services       =       Service::with(['country'])->where('parent_id',0)->where('status',1)->orderBy('id','desc')->get();
        $statuses       =       Lead_status::where('status',1)->orderBy('serial','asc')->get();
        $tags           =       Tag::where('status',1)->get();
        $countries      =       Country::all();

        // $occupations    =       Occupation::where('status',1)->orderBy('name','asc')->get();
        $occupations    =       WebOccupation::where('status',1)->orderBy('title','asc')->get();
        $localUniversity =      LocalUniversity::orderBy('name','asc')->get();
        $preferred_states=      WebState::orderBy('name','ASC')->get();

        $yearList       =       [];
        for( $i= Date('Y')-4; $i <= Date('Y'); $i++ ) {
            array_push($yearList, $i);
        }
        // dd($yearList); exit;
        $page_name="Lead Create";
        $page_title="Revinr CRM || Lead Create";
        return view('admin.lead.create',compact(
            'page_name',
            'page_title',
            'sources',
            'statuses',
            'services',
            'countries',
            'occupations',
            'users',
            'tags',
            'localUniversity',
            'yearList',
            'preferred_states',
            'relation_officer'
        ));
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
                //'title' => 'required',
                'first_name' => 'required',
                // 'last_name' => 'required',
                //'dob' => 'required',
                //'email' => 'required|unique:leads',
                'email' => 'required',
                'phone' => 'required|numeric',
                // 'country' => 'required',
                // 'job_exp' => 'required',
                // 'occupation' => 'required',
                // 'prof_level' => 'required',
                // 'source_id' => 'required',
                // 'status_id' => 'required',
                 'service_id' => 'required',
            ],[
                //'title.required' => 'Title is Required !',
                'first_name.required' => 'First Name is Required !',
                // 'last_name.required' => 'Last Name is Required !',
                //'dob.required' => 'Date of Birth is Required !',
                'email.required' => 'Must Provide Valid Email',
                'phone.required' => 'Contact Number is Required',
                // 'country.required' => 'Country is Required',
                // 'job_exp.required' => 'Job Experience is Required',
                // 'occupation.required' => 'Occupation is Required',
                // 'prof_level.required' => 'English Proficiency Level is Required',
                // 'source_id.required' => 'Source is Required',
                // 'status_id.required' => 'Lead Status is Required !',
                 'service_id.required' => 'Service is Required',
            ]
        );

        $SaveSubmit = $request->input('savesubmit');
        $SaveSkip   = $request->input('saveskip');
        if ( $SaveSubmit == 'Save' || $SaveSkip == 'Skip & Save') {
            $lead = new Lead;
            $lead->title                =   $request->title;
            $lead->first_name           =   $request->first_name;
            $lead->last_name            =   $request->last_name;

            if(!empty($request->dob)){
               $lead->dob               =   date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->dob))); 
            }else{
                $lead->dob = NULL;
            }
            
            $lead->email                =   $request->email;
            $lead->phone                =   $request->phone;
            $lead->address              =   $request->address;
            $lead->city                 =   $request->city;
            $lead->zip                  =   $request->zip;
            $lead->country              =   $request->country;
            $lead->ielts                =   floatval($request->ielts);
            $lead->toffel               =   $request->toffel;
            $lead->gre                  =   $request->gre;
            $lead->gmat                 =   $request->gmat;
            $lead->score                =   $request->score;
            $lead->reference            =   $request->reference;
            $lead->job_exp              =   floatval($request->job_exp);
            $lead->highest_edu          =   $request->highest_edu;
            $lead->study_field          =   $request->study_field;
            $lead->cv_name              =   '';
            $lead->occupation           =   $request->occupation;
            $lead->preferred_state     =   $request->preferred_state;
            //$lead->prof_level         =   0;
            if($request->prof_level){
               $lead->prof_level       =   $request->prof_level; 
            }
         
            $lead->study_field          =   $request->study_field;
            $lead->source_id            =   $request->source_id;
            $lead->status_id            =   $request->status_id;
            //$lead->company              =   $request->company;
            $lead->tags                 =   $request->tags;

            $lead->mobile_country_code  =   $request->mobile_country_code;
            $lead->age_range            =   $request->age_range;
            //$lead->designation          =   $request->designation;
            //$lead->job_category_department =   $request->job_category_department;
            //$lead->duration             =   $request->duration;
            if(Auth::id()==1){
                $lead->assigned_to      =   $request->assigned_to;
            } else {
                $lead->assigned_to      =   Auth::id();
            }
            
            // if($request->relation_officer){ 
            //     $lead->relation_officer =  $request->relation_officer; 
            // }
            
            if($request->priority){
                $lead->priority         =   $request->priority;
            } else {
                $lead->priority         =   0;
            }
            //local university
            // if($request->local_university_id){ 
            //     $lead->local_university_id =$request->local_university_id;
            // }


            //Spouse Info

            if($request->is_married ==1){

                $lead->is_married  = $request->is_married;
                $lead->spouse_name = $request->spouse_name;
                $lead->spouse_age  = $request->spouse_age; 
                $lead->spouse_marrige_date  = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->spouse_marrige_date)));; 
                $lead->spouse_prof_level = $request->spouse_prof_level; 
            }else{
                $lead->is_married  = $request->is_married;
            }



            $lead->tags                 =   $request->tags;

            $temp = Str::slug($request->first_name, '-');


           // $temp = str_slug($request->first_name,'-');
            if(!Lead::all()->where('slug',$temp)->isEmpty()){
                $i = 1;
                $newslug = $temp . '-' . $i;
                while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                    $i++;
                    $newslug = $temp . '-' . $i;
                }
                $temp =  $newslug;
            }
            // $this->attributes['slug'] = $temp;


            $lead->slug                 =   $temp;
            $lead->description          =   $request->description;
            $lead->created_by           =   Auth::id();
            $lead->created_at           =   date('Y-m-d H:i:s',time());



            $lead->save();

            $lead_id                    =   $lead->id;

            $destinationPath            =   public_path('/cv');
            if($request->file('cv') !=''){
                $file=$request->file('cv');
                //$originalName =$file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileName='lead_resume_'.$lead_id.'.'.$extension;
                $file->move($destinationPath, $fileName);
                $pdf_name=$fileName;
                DB::table('leads')->where('id','=',$lead_id)->update(array('cv_name'=>$pdf_name));
            }

            if ( !empty( $request->service_id )) {
                foreach ($request->service_id as $key1 => $value1) {
                    $lead_service               =   new Lead_service;
                    $lead_service->lead_id      =   $lead_id;
                    $lead_service->service_id   =   $value1;
                    $lead_service->created_by   =   Auth::id();
                    $lead_service->created_at   =   date('Y-m-d H:i:s',time());
                    $lead_service->save();
                }
            }  
            
            if(!empty($request->relation_officer)) {
                foreach ($request->relation_officer as $key => $value) {
                    $relation_officer               =   new RelationOfficer;
                    $relation_officer->lead_id      =   $lead_id;
                    $relation_officer->user_id      =   $value;
                    $relation_officer->created_by   =   Auth::id();
                    $relation_officer->created_at   =   date('Y-m-d H:i:s',time());
                    $relation_officer->save();
                }
                
               
                //Notification :: RelationOfficer
                    $userToNotify = User::whereIn('id',$request->relation_officer)->where('status',1)->where('active_status',1)->get();  
                    $created_name = $lead->user->name;
        
                    if (count($userToNotify)>0) {
                        foreach ($userToNotify as $key => $user) {
                            \Notification::send($user, new \App\Notifications\UserNotification($lead,"Assigned",$admin));
                            
                            $data['name'] = $user->name; 
                            $data['slug'] = $lead->slug;
                            $data['created_name']=$created_name;
                            $user_mail =$user->email;
                            $from = 'immigration@eduaid.net';
                            //$user_mail = 'mostafijcoder15@gmail.com';
                    
                            Mail::send('admin.email_template.relation_officer_user_email',$data, function ($message) use ($user_mail,$from) {
                                $message->from($from);
                                $message->to($user_mail)->subject('A new Client assigned to you');
                            });
                        }
                    }
            } 
            
            $admin =Auth::user();
            if(!empty($lead->assigned_to)){
                
                $userToNotify = User::where('id',$lead->assigned_to)->first();  
    
                if(!empty($userToNotify)){
    
                    $notification =\Notification::send($userToNotify, new \App\Notifications\UserNotification($lead,"Assigned",$admin));
                }
    
            }



            //Academic Details

            if(!empty($request->academic)){  

                $condition = $request->academic;

                foreach ($condition as $key => $row) {
                    if($row['level_id'] !='' || $row['university_id'] !='' || $row['subject'] !='' || $row['result'] !='' || $row['paasing_year'] !=''){

                        $data = new LeadEducation;
                        $data->lead_id       = $lead_id;
                        $data->is_spouse     = 0;
                        $data->level_id      = $row['level_id'];
                        $data->university_id = $row['university_id'];  
                        $data->subject       = $row['subject'];
                        $data->result        = $row['result'];
                        $data->paasing_year  = $row['paasing_year'];
                        $data->save();

                    }
                     
                }
            }

            //Current Employment Details

            if(!empty($request->employeement)){  

                $condition = $request->employeement; 
                foreach ($condition as $key => $row) { 

                    if($row['designation'] !='' || $row['job_category_department'] !='' || $row['start_date'] !='' || $row['end_date'] !='' || $row['company'] !='' || $row['company_address'] !=''){ 

                        $data = new LeadEmployement;
                        $data->lead_id     = $lead_id;
                        $data->is_spouse   = 0;
                        $data->designation = $row['designation'];
                        $data->job_category_department = $row['job_category_department'];
                        //$data->duration = $row['duration'];
                        if($row['start_date'] !='' || $row['end_date'] !=''){

                            $data->start_date = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['start_date'])));
                            $data->end_date  = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['end_date']))); 
                        }else{
                            $data->start_date =NULL;
                            $data->end_date =NULL; 
                        }

                        $data->company         = $row['company'];
                        $data->company_address = $row['company_address'];
                        $data->save(); 

                    } 
                }
            }


       if($request->is_married ==1){  
            // Spouse Academic Details 

            if($request->sp_subject !='' || $request->sp_result !='' || $request->sp_university_id !='' || $request->sp_level_id !='' || $request->sp_paasing_year !=''){

                $academicData =[
                    'lead_id'      => $lead_id,
                    'is_spouse'    => 1,
                    //'edu_name'     => $request->sp_edu_name,
                    'subject'      => $request->sp_subject,
                    'result'       => $request->sp_result, 
                    'university_id'=> $request->sp_university_id,
                    'level_id'     => $request->sp_level_id,
                    'paasing_year' => $request->sp_paasing_year, 
                ]; 

                $result = LeadEducation::insert($academicData); 

            }
            
            
            //Spouse Employment Details   
            if($request->sp_designation !='' || $request->sp_job_category_department !='' || $request->sp_start_date !='' || $request->sp_end_date !='' || $request->sp_company !='' || $request->sp_company_address !=''){

                $employmentData =[
                     'lead_id'                => $lead_id,
                     'is_spouse'              => 1,
                     'designation'            => $request->sp_designation,
                     'job_category_department'=> $request->sp_job_category_department, 
                     'start_date'             => date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->sp_start_date))) ?? '',  
                     'end_date'               => date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->sp_end_date))) ?? '',
                     'company'                => $request->sp_company,
                     'company_address'        => $request->sp_company_address
                ]; 

                $result = LeadEmployement::insert($employmentData);

            }

           

        }
  


    }

        // $business_information = $request->input('business_information');
        // if ( $business_information == 'Save With Business') {

        //     $data = [
        //         'lead_id'               => $lead->id,
        //         'business_name_main'    => $request->input('business_name_main'),
        //         'trading_name_main'     => $request->input('trading_name_main'),
        //         'tel_main'              => $request->input('tel_main'),
        //         'fax_main'              => $request->input('fax_main'),
        //         'website_main'          => $request->input('website_main'),
        //         'address_main'          => $request->input('address_main'),
        //         'share_percent_main'    => $request->input('share_percent_main'),
        //         'share_details_main'    => $request->input('share_details_main'),
        //         'business_name_sec'     => $request->input('business_name_sec'),
        //         'trading_name_sec'      => $request->input('trading_name_sec'),
        //         'fax_sec'               => $request->input('fax_sec'),
        //         'tel_sec'               => $request->input('tel_sec'),
        //         'website_sec'           => $request->input('website_sec'),
        //         'address_sec'           => $request->input('address_sec'),
        //         'share_percent_sec'     => $request->input('share_percent_sec'),
        //         'share_details_sec'     => $request->input('share_details_sec'),
        //         'applicant_position_main'   => $request->input('applicant_position_main'),
        //         'applicant_time_main'       => $request->input('applicant_time_main'),
        //         'trading_start_year_main'   => $request->input('trading_start_year_main'),
        //         'type_of_business_main'         => $request->input('type_of_business_main'),
        //         'number_of_employee_main'         => $request->input('number_of_employee_main'),
        //         'applicant_position_sec'        => $request->input('applicant_position_sec'),
        //         'applicant_time_sec'            => $request->input('applicant_time_sec'),
        //         'trading_start_year_sec'        => $request->input('trading_start_year_sec'),
        //         'number_of_employee_sec'        => $request->input('number_of_employee_sec'),
        //         'type_of_business_sec'          => $request->input('type_of_business_sec'),
        //         'business_career_sec'           => $request->input('business_career_sec'),
        //         'criminal_offense_sec'          => $request->input('criminal_offense_sec'),
        //         'financial_assets_sec'          => $request->input('financial_assets_sec'),
        //         'additional_information_sec'    => $request->input('additional_information_sec'),
        //     ];

        //     $dataInsert = DB::table('business_information')
        //                     ->insert($data);
        // }

        /*foreach ($req_tags as $key => $value) {
            $tag_chcek                  =   Tag::where('name',$value)->first();
            if(count($tag_chcek)>0){
                $lead_tags              =   new Lead_tag;
                $lead_tags->lead_id     =   $lead_id;
                $lead_tags->tag_id      =   $tag_chcek->id;
                $lead_tags->created_by  =   Auth::id();
                $lead_tags->created_at  =   date('Y-m-d H:i:s',time());
                $lead_tags->save();
            } else {
                $new_tag                =   new Tag;
                $new_tag->name          =   $value;
                $new_tag->status        =   0;
                $new_tag->created_by    =   Auth::id();
                $new_tag->created_at    =   date('Y-m-d H:i:s',time());
                $new_tag->save();
                if($new_tag->id){
                    $lead_tags              =   new Lead_tag;
                    $lead_tags->lead_id     =   $lead_id;
                    $lead_tags->tag_id      =   $new_tag->id;
                    $lead_tags->created_by  =   Auth::id();
                    $lead_tags->created_at  =   date('Y-m-d H:i:s',time());
                    $lead_tags->save();
                }
            }
        }*/

         $notification =[
                'message'=>'Lead created successfully',
                'alert-type'=>'success'
           ];


        return redirect()->action('Admin\LeadController@index')->with($notification);
    }
 


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if(Auth::id()==1){
            $sources    =       Lead_source::where('status',1)->orderBy('name','asc')->get();
            $services   =       Service::where('status',1)->orderBy('id','desc')->get();
            $users      =       User::where('is_relation_office',0)->orderBy('name','ASC')->where('status',1)->get();
            $relation_officer = User::where('is_relation_office',1)->orderBy('name','ASC')->where('status',1)->get();
        }else{
            // $sources    =       Lead_source::where('created_by',Auth::id())->where('status',1)->orderBy('name','asc')->get();
            $sources    =       Lead_source::where('status',1)->orderBy('name','asc')->get();
            $services   =       Service::where('status',1)->orderBy('id','desc')->get();
            $users      =       User::where('is_relation_office',0)->orderBy('name','ASC')->where('status',1)->get();
            $relation_officer = User::where('is_relation_office',1)->orderBy('name','ASC')->where('status',1)->get();
            
        }
        $statuses       =       Lead_status::where('status',1)->orderBy('serial','asc')->get();
        $countries      =       Country::all();
        // $occupations    =       Occupation::where('status',1)->orderBy('name','asc')->get();
        $occupations    =       WebOccupation::where('status',1)->orderBy('title','asc')->get();
        $lead           =       Lead::find($id);

        $localUniversity =      LocalUniversity::orderBy('name','asc')->get();

        $employeement   =       LeadEmployement::where(
                                                'lead_id',$lead->id
                                            )->where(
                                                'is_spouse',0
                                            )->get();
        //dd($employeement);                                  
        
        $lead_service   =       Lead_service::where('lead_id',$id)->first();
        // dd($employeement);
        $preferred_states=      WebState::orderBy('name','ASC')->get();
        if($lead_service){
            $service_id     =       $lead_service->service_id;
        } else {
            $service_id     =       0;
        }


        $lead_tags      =       explode(',',$lead->tags);
        $lead_services  =       Lead_service::where('lead_id',$id)->pluck('service_id')->toArray();
        $relation_off  =RelationOfficer::where('lead_id',$lead->id)->pluck('user_id')->toArray();
        $tags           =       Tag::where('status',1)->get();
        $yearList       =       [];
        for( $i= Date('Y')-4; $i <= Date('Y'); $i++ ) {
            array_push($yearList, $i);
        }

        $academic= LeadEducation::with('university')->where('lead_id', $id)->where('is_spouse',0)->get();

        $spouse_academic  = LeadEducation::with('university')->where('lead_id', $id)->where('is_spouse',1)->first();

        $spouse_employment  = LeadEmployement::where('lead_id', $id)->where('is_spouse',1)->orderBy('id','DESC')->first();
        //dd($spouse_employment);



        $data['EducationData'] = DB::table('education_lead')
            ->where('lead_id',$id)
            ->get();

        $data['business_finance'] = DB::table('business_finance')
            ->where('lead_id',$id)
            ->get();

        $data['business_finance_sec'] = DB::table('business_finance_sec')
            ->where('lead_id',$id)
            ->get();


        // echo floatval( $data['business_finance_sec'][0]->amount_sec);
        // echo "<pre>";
        // print_r ($data['business_finance_sec']);
        // echo "</pre>";
        // exit;
        $businessInfo = DB::table('business_information')
            ->where('lead_id',$id)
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

        $page_name      =       "Lead Edit";
        $page_title     =       "Revinr CRM || Lead Edit";
        return view('admin.lead.edit',compact(
            'page_name',
            'page_title',
            'sources',
            'statuses',
            'services',
            'countries',
            'occupations',
            'lead',
            'service_id',
            'users',
            'lead_tags',
            'tags',
            'yearList',
            'lead_services',
            'localUniversity',
            'employeement',
            'spouse_academic',
            'academic',
            'preferred_states',
            'spouse_employment',
            'relation_officer',
            'relation_off'

        ))->with($data);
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
        
         //dd($request->status_id);

       //dd($request->prof_level);

        $this->validate($request,
            [
                //'title' => 'required',
                'first_name' => 'required',
                // 'last_name' => 'required',
                //'dob' => 'required',
                'email' => 'required|email',
                'phone' => 'required|numeric',
                // 'country' => 'required',
                // 'job_exp' => 'required',
                // 'occupation' => 'required',
                // 'prof_level' => 'required',
                // 'source_id' => 'required',
                // 'status_id' => 'required',
                // 'service_id' => 'required',
            ],[
                //'title.required' => 'Title is Required !',
                'first_name.required' => 'First Name is Required !',
                // 'last_name.required' => 'Last Name is Required !',
                //'dob.required' => 'Date of Birth is Required !',
                'email.required' => 'Must Provide Valid Email',
                'phone.required' => 'Contact Number is Required',
                // 'country.required' => 'Country is Required',
                // 'job_exp.required' => 'Job Experience is Required',
                // 'occupation.required' => 'Occupation is Required',
                // 'prof_level.required' => 'English Proficiency Level is Required',
                // 'source_id.required' => 'Source is Required',
                // 'status_id.required' => 'Lead Status is Required !',
                // 'service_id.required' => 'Service is Required',
            ]
        );
        $lead                       =   Lead::find($id);
        
        $check_assigned = $lead->assigned_to; 

        $destinationPath            =   public_path('/cv');

        $older_pdf= DB::table('leads')->select('cv_name')->where('id', '=', $id)->first();
        if($request->file('cv') !=''){
            if($older_pdf->cv_name !=''){
                @unlink($destinationPath.'/'.$older_pdf->cv_name);
            }
        } else {
            $lead->cv_name          =   $older_pdf->cv_name;
        }

        $lead->title                =   $request->title;
        $lead->first_name           =   $request->first_name;
        $lead->last_name            =   $request->last_name;
        if(!empty($request->dob)){
           $lead->dob               =   date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->dob)));  
        }else{
            $lead->dob=NULL;
        }
        
        $lead->email                =   $request->email;
        $lead->phone                =   $request->phone;
        $lead->address              =   $request->address;
        $lead->city                 =   $request->city;
        $lead->zip                  =   $request->zip;
        $lead->country              =   $request->country;
        $lead->ielts                =   floatval($request->ielts);
        $lead->toffel               =   $request->toffel;
        $lead->gre                  =   $request->gre;
        $lead->gmat                 =   $request->gmat;
        $lead->score                =   $request->score;
        $lead->reference            =   $request->reference;
        $lead->job_exp              =   floatval($request->job_exp);
        $lead->highest_edu          =   $request->highest_edu;
        $lead->study_field          =   $request->study_field;
        $lead->occupation           =   $request->occupation;
        //$lead->prof_level           =   $request->prof_level;
        if($request->prof_level){
            $lead->prof_level       =   $request->prof_level; 
        }
        $lead->study_field          =   $request->study_field;
        $lead->source_id            =   $request->source_id;
        //$lead->status_id            =   $request->status_id;
        //$lead->company              =   $request->company;


        $lead->mobile_country_code  =   $request->mobile_country_code;
        $lead->age_range            =   $request->age_range;
        //$lead->designation          =   $request->designation;
        //$lead->job_category_department =   $request->job_category_department;
       //$lead->duration             =   $request->duration;
        $lead->listening            =   $request->listening;
        $lead->reading              =   $request->reading;
        $lead->writing              =   $request->writing;
        $lead->speaking             =   $request->speaking;
        $lead->is_ielts             =   $request->is_ielts;
        $lead->preferred_state      =   $request->preferred_state;
        $lead->created_by           =   Auth::id();


        if($request->assigned_to){
            if(Auth::id()==1){
                $lead->assigned_to      =   $request->assigned_to;
            } else {
                $lead->assigned_to      =   Auth::id();
            }
        }
        
        // if($request->relation_officer){ 
        //     $lead->relation_officer =  $request->relation_officer; 
        // }
        
        if($request->priority){
            $lead->priority         =   $request->priority;
        } else {
            $lead->priority         =   0;
        }


        //Spouse Info  
        if($request->is_married ==1){

            $lead->is_married  = $request->is_married;
            $lead->spouse_name = $request->spouse_name;
            $lead->spouse_age  = $request->spouse_age;
            if(!empty($request->spouse_marrige_date)){
                $lead->spouse_marrige_date  = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->spouse_marrige_date))); 
            }else{
                $lead->spouse_marrige_date =NULL;
            }
           
            $lead->spouse_prof_level = $request->spouse_prof_level; 
        }else{
            $lead->is_married  = $request->is_married;
        }



        $lead->tags                 =   $request->tags;
        
        $temp = Str::slug($request->first_name, '-');
        if(!Lead::all()->where('slug',$temp)->isEmpty()){
            $i = 1;
            $newslug = $temp . '-' . $i;
            while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                $i++;
                $newslug = $temp . '-' . $i;
            }
            $temp =  $newslug;
        }
        $lead->slug                 =   $temp;
        $lead->description          =   $request->description;
        $lead->updated_at           =   date('Y-m-d H:i:s',time());

        $lead->save();
        
        $admin =Auth::user();
        
        //Notification
        
        if($check_assigned != $lead->assigned_to){
            $userToNotify = User::where('id',$lead->assigned_to)->first();  

            if(!empty($userToNotify)){

                $notification =\Notification::send($userToNotify, new \App\Notifications\UserNotification($lead,"Assigned",$admin));
            }

        }

        $lead_id                    =   $lead->id;


        if($request->file('cv') !=''){
            $file=$request->file('cv');
            $originalName =$file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName='lead_resume_'.$lead_id.'.'.$extension;
            $file->move($destinationPath, $fileName);
            $pdf_name=$fileName;
            DB::table('leads')->where('id','=',$lead_id)->update(array('cv_name'=>$pdf_name));
        }
        
        
        if(Auth::user()->is_relation_office !=1){
           $old_lead_services  =   Lead_service::where('lead_id',$lead_id)->pluck('service_id')->toArray();
            //my service id
    
            foreach ($old_lead_services as $key2 => $value2) {
                Lead_service::where('lead_id',$lead_id)->where('service_id',$value2)->delete();
            }
    
            if(!empty($request->service_id)){
    
                foreach ($request->service_id as $key1 => $value1) {
                    $lead_service               =   new Lead_service;
                    $lead_service->lead_id      =   $lead_id;
                    $lead_service->service_id   =   $value1;
                    $lead_service->created_by   =   Auth::id();
                    $lead_service->created_at   =   date('Y-m-d H:i:s',time());
                    $lead_service->save();
                } 
            } 
            
        }


        
        
        $findData = \DB::table('relation_officers')->where(
                    'lead_id',$lead_id
                )->delete();
        
        if(!empty($request->relation_officer)) { 

            foreach ($request->relation_officer as $key => $value) {
                $relation_officer               =   new RelationOfficer;
                $relation_officer->lead_id      =   $lead_id;
                $relation_officer->user_id      =   $value;
                $relation_officer->created_by   =   Auth::id();
                $relation_officer->created_at   =   date('Y-m-d H:i:s',time());
                $relation_officer->save(); 
            } 
             
            
            //Notification :: RelationOfficer
            $userToNotify = User::whereIn('id',$request->relation_officer)->where('status',1)->where('active_status',1)->get();   
            
            $created_name = $lead->user->name;

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\UserNotification($lead,"Assigned",$admin));
                    
                    $data['name'] = $user->name; 
                    $data['slug'] = $lead->slug;
                    $data['created_name']=$created_name;
                    $user_mail =$user->email;
                    $from = 'immigration@eduaid.net';
                    //$user_mail = 'mostafijcoder15@gmail.com';
            
                    Mail::send('admin.email_template.relation_officer_user_email',$data, function ($message) use ($user_mail,$from) {
                        $message->from($from);
                        $message->to($user_mail)->subject('A new Client assigned to you');
                    });
                }
            }
        }

        

        if ( !empty( $request->degree )) {
            $findData = DB::table('education_lead')->
            where('lead_id',$lead_id)
                ->delete();

            foreach ($request->degree as $key=>$rData ) {
                $data = [
                    'lead_id'           => $lead_id,
                    'degree'            => $request->degree[$key],
                    'university'        => $request->university[$key],
                    'program_duration'  => $request->program_duration[$key],
                    'updated_by'        => Auth::id(),
                    'ip_address'        => $request->ip(),
                    'machine_name'      => php_uname('n')
                ];

                $dataInsert = DB::table('education_lead')->insert($data);
            }
        }


        if ( !empty( $request->amount )) {
            $findData = DB::table('business_finance')->
            where('lead_id',$lead_id)
                ->delete();

            foreach ($request->amount as $amountkey=>$aData ) {
                $data = [
                    'lead_id'             => $lead_id,
                    'finance_time_main'   => $request->finance_time_main[$amountkey],
                    'amount'              => $request->amount[$amountkey],
                    'updated_by'          => Auth::id(),
                    'ip_address'          => $request->ip(),
                    'machine_name'        => php_uname('n')
                ];
                $dataInsert = DB::table('business_finance')->insert($data);

            }
        }

        if ( !empty( $request->amount_sec )) {
            $findData = DB::table('business_finance_sec')->
            where('lead_id',$lead_id)
                ->delete();

            foreach ($request->amount_sec as $amount_seckey=>$asData ) {
                $data = [
                    'lead_id'             => $lead_id,
                    'finance_time_sec'    => $request->finance_time_sec[$amount_seckey],
                    'amount_sec'          => $request->amount_sec[$amount_seckey],
                    'updated_by'          => Auth::id(),
                    'ip_address'          => $request->ip(),
                    'machine_name'        => php_uname('n')
                ];
                $dataInsert = DB::table('business_finance_sec')->insert($data);

            }
        }

        // $findAcademicData =LeadEducation::where('lead_id',$lead_id)->where('is_spouse',0)->delete();

        //     $academicData =[
        //          'lead_id'      => $lead_id,
        //          'is_spouse'    => 0,
        //          'edu_name'     => $request->edu_name,
        //          'subject'      => $request->subject,
        //          'result'       => $request->result, 
        //          'university_id'=> $request->university_id,
        //          'level_id'     => $request->level_id,
        //          'paasing_year' => $request->paasing_year, 
        //       ];  

        //       $result = LeadEducation::insert($academicData);

        //Academic Details
        
            $findAcademicData =LeadEducation::where('lead_id',$lead_id)->where('is_spouse',0)->delete();

            if(!empty($request->academic)){   

                $condition = $request->academic;  

                foreach ($condition as $key => $row) {
                    if($row['level_id'] !='' || $row['university_id'] !='' || $row['subject'] !='' || $row['result'] !='' || $row['paasing_year'] !=''){
                        
                        $data = new LeadEducation;
                        $data->lead_id       = $lead_id;
                        $data->is_spouse     = 0;
                        $data->level_id      = $row['level_id'];
                        $data->university_id = $row['university_id'];  
                        $data->subject       = $row['subject'];
                        $data->result        = $row['result'];
                        $data->paasing_year  = $row['paasing_year'];
                        $data->save(); 
                    }
                }
            }


              if($request->is_married ==1){ 

                $findAcademicData =LeadEducation::where('lead_id',$lead_id)->where('is_spouse',1)->delete();

                if($request->sp_subject !='' || $request->sp_result !='' || $request->sp_university_id !='' || $request->sp_level_id !='' || $request->sp_paasing_year !=''){

                    $academicData =[
                         'lead_id'      => $lead_id,
                         'is_spouse'    => 1,
                         //'edu_name'     => $request->sp_edu_name,
                         'subject'      => $request->sp_subject,
                         'result'       => $request->sp_result, 
                         'university_id'=> $request->sp_university_id,
                         'level_id'     => $request->sp_level_id,
                         'paasing_year' => $request->sp_paasing_year, 
                      ];


                    $result = LeadEducation::insert($academicData);
                }     

            }


            if($request->is_married ==1){ 

              $findEmpData =LeadEmployement::where('lead_id',$lead_id)->where('is_spouse',1)->delete();

              if($request->sp_designation !='' || $request->sp_job_category_department !='' || $request->sp_start_date !='' || $request->sp_end_date !='' || $request->sp_company !='' || $request->sp_company_address !=''){ 

                    $employmentData =[
                         'lead_id'                => $lead_id,
                         'is_spouse'              => 1,
                         'designation'            => $request->sp_designation,
                         'job_category_department'=> $request->sp_job_category_department, 
                         'start_date'             => date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->sp_start_date))) ?? '',  
                         'end_date'               => date('Y-m-d H:i:s',strtotime(str_replace("/","-",$request->sp_end_date))) ?? '',
                         'company'                => $request->sp_company,
                         'company_address'        => $request->sp_company_address
                        ]; 

                    $result = LeadEmployement::insert($employmentData);
                }

            }

          //employeement
         $findData = DB::table('lead_employements')->
                 where('lead_id',$lead_id)->where('is_spouse',0)
                ->delete();
                
        if(!empty($request->employeement)){   

            $condition = $request->employeement;

            foreach ($condition as $key => $row) {

                if($row['designation'] !='' || $row['job_category_department'] !='' || $row['start_date'] !='' || $row['end_date'] !='' || $row['company'] !='' || $row['company_address'] !=''){ 

                     //$emp_start_date = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['start_date'])));
                     //$emp_end_date = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['end_date'])));

                    $data = new LeadEmployement;
                    $data->lead_id = $lead->id;
                    $data->is_spouse = 0;
                    $data->designation = $row['designation'];
                    $data->job_category_department = $row['job_category_department'];
                    $data->start_date = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['start_date'])));
                    $data->end_date  = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['end_date']))); 
                    //$data->duration = $row['duration'];

                    //if($row['start_date'] !=''){

                        //$data->start_date = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['start_date'])));
                        
                    //}else{
                       // $data->start_date =NULL;
                        
                    //}

                    //if($row['end_date'] !=''){
                       // $data->end_date  = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$row['end_date']))); 
                    //}else{
                        
                       // $data->end_date =NULL; 
                    //}
                    //$data->start_date = $emp_start_date ;
                    //$data->end_date = $emp_end_date;
                    $data->company = $row['company'];
                    $data->company_address = $row['company_address'];
                    $data->save(); 
                }
            }
        }





        // Business Information
        $businessInformation = $request->business_information;
        if ( !empty( $businessInformation ) && $businessInformation == 'Update With Business Information') {
            $findData = DB::table('business_information')->
            where('lead_id',$lead_id)
                ->delete();
            $data = [
                'lead_id'                       => $lead->id,
                'business_name_main'            => $request->input('business_name_main'),
                'trading_name_main'             => $request->input('trading_name_main'),
                'tel_main'                      => $request->input('tel_main'),
                'fax_main'                      => $request->input('fax_main'),
                'website_main'                  => $request->input('website_main'),
                'address_main'                  => $request->input('address_main'),
                'share_percent_main'            => $request->input('share_percent_main'),
                'is_share_main'                 => $request->input('is_share_main'),
                'share_details_main'            => $request->input('share_details_main'),
                'business_name_sec'             => $request->input('business_name_sec'),
                'trading_name_sec'              => $request->input('trading_name_sec'),
                'fax_sec'                       => $request->input('fax_sec'),
                'tel_sec'                       => $request->input('tel_sec'),
                'website_sec'                   => $request->input('website_sec'),
                'address_sec'                   => $request->input('address_sec'),
                'share_percent_sec'             => $request->input('share_percent_sec'),
                'is_share_sec'                  => $request->input('is_share_sec'),
                'share_details_sec'             => $request->input('share_details_sec'),
                'applicant_position_main'       => $request->input('applicant_position_main'),
                'applicant_time_main'           => $request->input('applicant_time_main'),
                'trading_start_year_main'       => $request->input('trading_start_year_main'),
                'type_of_business_main'         => $request->input('type_of_business_main'),
                'number_of_employee_main'       => $request->input('number_of_employee_main'),
                'applicant_position_sec'        => $request->input('applicant_position_sec'),
                'applicant_time_sec'            => $request->input('applicant_time_sec'),
                'trading_start_year_sec'        => $request->input('trading_start_year_sec'),
                'number_of_employee_sec'        => $request->input('number_of_employee_sec'),
                'type_of_business_sec'          => $request->input('type_of_business_sec'),
                'business_career_sec'           => $request->input('business_career_sec'),
                'criminal_offense_sec'          => $request->input('criminal_offense_sec'),
                'financial_assets_sec'          => $request->input('financial_assets_sec'),
                'additional_information_sec'    => $request->input('additional_information_sec'),
                'business_turnover'    => $request->input('business_turnover'),
            ];


            $dataInsert = DB::table('business_information')
                ->insert($data);

        }

//update log track
        $lead_ids = $lead_id;
        if($request->service_id){
            $service_ids = DB::table('services')->where('id', $request->service_id)->first()->name;
        }else{
            $service_ids =0;
        }
        
        $service_statuss = 'Initiated';

        $assigned_tos = DB::table('users')->find($lead->assigned_to); 
        
            if(!empty($assigned_tos)){
               $leads_logs = [
                'lead_id' => $lead_ids,
                'service_id' => $service_ids,
                'services_status' => $service_statuss,
                'assigned_user' => $assigned_tos->name,
                'created_at' => date('Y-m-d H:i:s',time()),
            ];
    
            $logInsert = DB::table('leads_logs')->insert($leads_logs); 
        }

        


        //leads_logs
        // $lead_id; done 1283
        // $request->service_id; done 4
        // defult set service status done Initiated
        // $request->assigned_to // done by admin






        /*$old_lead_tags  =   Lead_tag::where('lead_id',$lead_id)->pluck('tag_id')->toArray();
        foreach ($old_lead_tags as $key3 => $value3) {
            Lead_tag::where('lead_id',$lead_id)->where('tag_id',$value3)->delete();
        }

        foreach ($req_tags as $key => $value) {
            $tag_chcek                  =   Tag::where('name',$value)->first();
            if(count($tag_chcek)>0){
                $lead_tags              =   new Lead_tag;
                $lead_tags->lead_id     =   $lead_id;
                $lead_tags->tag_id      =   $tag_chcek->id;
                $lead_tags->created_by  =   Auth::id();
                $lead_tags->created_at  =   date('Y-m-d H:i:s',time());
                $lead_tags->save();
            } else {
                $new_tag                =   new Tag;
                $new_tag->name          =   $value;
                $new_tag->status        =   0;
                $new_tag->created_by    =   Auth::id();
                $new_tag->created_at    =   date('Y-m-d H:i:s',time());
                $new_tag->save();
                if($new_tag->id){
                    $lead_tags              =   new Lead_tag;
                    $lead_tags->lead_id     =   $lead_id;
                    $lead_tags->tag_id      =   $new_tag->id;
                    $lead_tags->created_by  =   Auth::id();
                    $lead_tags->created_at  =   date('Y-m-d H:i:s',time());
                    $lead_tags->save();
                }
            }
        }*/

         $notification =[
                'message'=>'Lead Updated successfully',
                'alert-type'=>'success'
           ];

        //return redirect()->action('Admin\LeadController@index')->with($notification);
        return redirect()->back()->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $destinationPath            =   public_path('/cv');
        Lead_service::where('lead_id',$id)->delete();
        Lead_tag::where('lead_id',$id)->delete();
        Task::where('lead_id',$id)->delete();
        Lead_note::where('lead_id',$id)->delete();

        $all_docs=Lead_document::where('lead_id',$id)->pluck('name');
        foreach ($all_docs as $key => $value) {
            $d_path     =   public_path('/documents');
            @unlink($d_path.'/'.$value);
        }
        Lead_document::where('lead_id',$id)->delete();
        Activity_log::where('lead_id',$id)->delete();
        $lead                       =   Lead::find($id);
        @unlink($destinationPath.'/'.$lead->cv_name);
        if($lead->source_id == 4){
            Webstudent::where('lead_id',$id)->delete();
        }
        $lead->delete();
        return redirect()->action('Admin\LeadController@index')->with('success','Lead Deleted successfully');
    }

    public function notification_seen(){
        if(Auth::id() ==1){
            Lead::where('source_id','1')->where('assigned_to',1)->update(['is_seen' => 1]);
        } else {
            Lead::where('source_id','1')->where('assigned_to',Auth::id())->update(['is_seen' => 1]);
        }
    }

    public function lead_unassigned(){
        if(Auth::id()==1){
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->whereIn('source_id',['1','4'])->where('assigned_to',1)->orderBy('id','DESC')->paginate(10);

        } else {
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->where('source_id',['1','4'])->where('assigned_to',Auth::id())->orWhere('created_by',Auth::id())->orderBy('id','DESC')->paginate(10);
        }

        // echo $leads[0]->occupation; exit;
        //printR($BookingData);
        if(count($leads)>0){
            foreach ($leads as  $value) {
                //$x=new stdClass;
                $value->OccupationName = DB::table('occupations')
                    ->select('name')
                    ->where('id',$value->occupation)
                    ->get();

            }

        }

        //printR($BookingData);

        $leads = $leads;

        $tags           =       Tag::all();
        $services       =       Service::with(['country'])->where('status',1)->orderBy('id','desc')->get();
        $users          =       User::where('id','!=',1)->get();
        $countries      =       Country::where('service_country',1)->get();
        $page_name="Leads";
        $page_title="Revinr CRM || Unassigned Lead";
        return view('admin.lead.unassigned',compact('leads','page_name','page_title','tags','users','services','countries'));
    }

    public function assign_user(Request $request){
        $lead               =   Lead::find($request->lead_id);
        $lead->assigned_to  =   $request->user;
        if($lead->save()){
            return response()->json(['success'=>'Successfully Lead Assigned !']);
        } else {
            return response()->json(['error'=>'Lead Assign Unsuccessful !']);
        }
    }

    public function api_lead($name,$email,$date,$country,$mobile,$occupation,$prof_level,$high_edu,$age,$skill,$aus_aus_skill,$aus_study,$aus_area,$aus_prof_year,$aus_occupation){
        //$check_user_name = Lead::where('first_name',$name)->count();
        $check_user_email = Lead::where('email',$email)->count();
        if($check_user_email ==0){
            $lead               = new Lead;
            $lead->first_name   = $name;
            $lead->email= $email;
            $lead->dob= date('Y-m-d H:i:s',strtotime($date));
            $lead->phone= $mobile;
            $lead->country              =   $country;
            $point = $age+$prof_level+$skill+$high_edu+$aus_aus_skill+$aus_study+$aus_area+$aus_prof_year+20;
            $mod=$point%5;

            if($mod>0){
                $point=$point-$mod;
            }
            $lead->score                =   $point;
            if($high_edu==10){
                $lead->highest_edu      =   "Diploma or Trade";
            } else if($high_edu==15) {
                $lead->highest_edu      =   "Atleast A Bachelor Degree";
            } else if($high_edu==20) {
                $lead->highest_edu      =   "Doctorate";
            }
            $lead->occupation           =   1014;
            $lead->prof_level           =   $prof_level;
            $lead->source_id            =   1;
            $lead->status_id            =   1;
            $lead->assigned_to          =   1;
            $temp = Str::slug($name, '-');
            // $temp = str_slug($request->first_name,'-');
            if(!Lead::all()->where('slug',$temp)->isEmpty()){
                $i = 1;
                $newslug = $temp . '-' . $i;
                while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                    $i++;
                    $newslug = $temp . '-' . $i;
                }
                $temp =  $newslug;
            }
            // $this->attributes['slug'] = $temp;


            $lead->slug                 =   $temp;
           // $lead->slug                 =   str_slug($name,'-');
            $lead->created_by           =   1;
            $lead->created_at           =   date('Y-m-d H:i:s',time());
            $lead->save();

            $lead_service               =   new Lead_service;
            $lead_service->lead_id      =   $lead->id;
            $lead_service->service_id   =   3;
            $lead_service->created_by   =   1;
            $lead_service->created_at   =   date('Y-m-d H:i:s',time());
            $lead_service->save();
        }
    }

    public function contact_lead($name,$email,$country,$mobile,$message){
        //$check_user_name = Lead::where('first_name',$name)->count();
        $check_user_email = Lead::where('email',$email)->count();
        if($check_user_email ==0){
            $lead               = new Lead;
            $lead->first_name= $name;
            $lead->email	= $email;
            $lead->phone	= $mobile;
            $lead->country  = $country;
            $lead->description= $message;
            $lead->remarks= $message;
            $lead->source_id            =   1;
            $lead->status_id            =   1;
            $lead->assigned_to          =   1;
            $temp = Str::slug($name, '-');
            // $temp = str_slug($request->first_name,'-');
            if(!Lead::all()->where('slug',$temp)->isEmpty()){
                $i = 1;
                $newslug = $temp . '-' . $i;
                while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                    $i++;
                    $newslug = $temp . '-' . $i;
                }
                $temp =  $newslug;
            }
            // $this->attributes['slug'] = $temp;


            $lead->slug                 =   $temp;
            //$lead->slug                 =   str_slug($name,'-');
            $lead->created_by           =   1;
            $lead->created_at           =   date('Y-m-d H:i:s',time());
            $lead->save();
            $lead_service               =   new Lead_service;
            $lead_service->lead_id      =   $lead->id;
            $lead_service->service_id   =   3;
            $lead_service->created_by   =   1;
            $lead_service->created_at   =   date('Y-m-d H:i:s',time());
            $lead_service->save();
        }
    }

    public function business_migration($name,$email,$mobile){
        //$check_user_name = Lead::where('first_name',$name)->count();
        $check_user_email = Lead::where('email',$email)->count();
        if($check_user_email ==0){
            $lead               = new Lead;
            $lead->first_name= $name;
            $lead->email	= $email;
            $lead->phone	= $mobile;
            $lead->country  = 21;
            $lead->source_id            =   1;
            $lead->status_id            =   1;
            $lead->assigned_to          =   1;
            $temp = Str::slug($name, '-');
            // $temp = str_slug($request->first_name,'-');
            if(!Lead::all()->where('slug',$temp)->isEmpty()){
                $i = 1;
                $newslug = $temp . '-' . $i;
                while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                    $i++;
                    $newslug = $temp . '-' . $i;
                }
                $temp =  $newslug;
            }
            // $this->attributes['slug'] = $temp;


            $lead->slug                 =   $temp;
            //$lead->slug                 =   str_slug($name,'-');
            $lead->created_by           =   1;
            $lead->created_at           =   date('Y-m-d H:i:s',time());
            $lead->save();
            $lead_service               =   new Lead_service;
            $lead_service->lead_id      =   $lead->id;
            $lead_service->service_id   =   4;
            $lead_service->created_by   =   1;
            $lead_service->created_at   =   date('Y-m-d H:i:s',time());
            $lead_service->save();
        }
    }

    public function api_lead_with_score($name,$email,$country,$mobile,$occupation,$prof_level,$high_edu,$score){
        //$check_user_name = Lead::where('first_name',$name)->count();
        $check_user_email = Lead::where('email',$email)->count();
        if($check_user_email ==0){
            $lead               = new Lead;
            $lead->first_name   = $name;
            $lead->email= $email;
            $lead->phone= $mobile;
            $lead->country              =   $country;

            $lead->score                =   $score;
            if($high_edu==10){
                $lead->highest_edu      =   "Diploma or Trade";
            } else if($high_edu==15) {
                $lead->highest_edu      =   "Atleast A Bachelor Degree";
            } else if($high_edu==20) {
                $lead->highest_edu      =   "Doctorate";
            }
            $lead->occupation           =   1014;
            $lead->prof_level           =   $prof_level;
            $lead->source_id            =   1;
            $lead->status_id            =   1;
            $lead->assigned_to          =   1;
            $temp = Str::slug($name, '-');
            // $temp = str_slug($request->first_name,'-');
            if(!Lead::all()->where('slug',$temp)->isEmpty()){
                $i = 1;
                $newslug = $temp . '-' . $i;
                while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                    $i++;
                    $newslug = $temp . '-' . $i;
                }
                $temp =  $newslug;
            }
            // $this->attributes['slug'] = $temp;


            $lead->slug                 =   $temp;
            //$lead->slug                 =   str_slug($name,'-');
            $lead->created_by           =   1;
            $lead->created_at           =   date('Y-m-d H:i:s',time());
            $lead->save();

            $lead_service               =   new Lead_service;
            $lead_service->lead_id      =   $lead->id;
            $lead_service->service_id   =   3;
            $lead_service->created_by   =   1;
            $lead_service->created_at   =   date('Y-m-d H:i:s',time());
            $lead_service->save();
        }
    }

    public function post_migration_to_revinr($name,$email,$mobile){
        //$check_user_name = Lead::where('first_name',$name)->count();
        $check_user_email = Lead::where('email',$email)->count();
        if($check_user_email ==0){
            $lead               = new Lead;
            $lead->first_name= $name;
            $lead->email    = $email;
            $lead->phone    = $mobile;
            $lead->country  = 21;
            $lead->source_id            =   1;
            $lead->status_id            =   1;
            $lead->assigned_to          =   1;
            $temp = Str::slug($name, '-');
            // $temp = str_slug($request->first_name,'-');
            if(!Lead::all()->where('slug',$temp)->isEmpty()){
                $i = 1;
                $newslug = $temp . '-' . $i;
                while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                    $i++;
                    $newslug = $temp . '-' . $i;
                }
                $temp =  $newslug;
            }
            // $this->attributes['slug'] = $temp;


            $lead->slug                 =   $temp;
            //$lead->slug                 =   str_slug($name,'-');
            $lead->created_by           =   1;
            $lead->created_at           =   date('Y-m-d H:i:s',time());
            $lead->save();
            $lead_service               =   new Lead_service;
            $lead_service->lead_id      =   $lead->id;
            $lead_service->service_id   =   3;
            $lead_service->created_by   =   1;
            $lead_service->created_at   =   date('Y-m-d H:i:s',time());
            $lead_service->save();
        }
    }

    public function search_lead(Request $request){
        $search_text =  $request->search_text;
        $user= Auth::user();
    
        if($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            
             
            $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
        }else {
            $all_lead_ids = Lead::pluck('id')->toArray();
        }
        
        
        $sql =Lead::where('first_name', 'like', '%' . $search_text . '%')
        ->orWhere('last_name', 'like', '%' . $search_text . '%')
        ->orWhere('email', 'like', '%' . $search_text . '%')
        ->orWhere('phone', 'like', '%' . $search_text . '%')
        ->orWhere('address', 'like', '%' . $search_text . '%')
        ->orWhere('city', 'like', '%' . $search_text . '%')
        ->orWhere('zip', 'like', '%' . $search_text . '%')
        ->orWhere('reference', 'like', '%' . $search_text . '%')
        ->orWhere('highest_edu', 'like', '%' . $search_text . '%')
        ->orWhere('company', 'like', '%' . $search_text . '%')->pluck('id')->toArray();
        
        $searched_items = Lead::with(['user','source','status','leadtag','assigned_user'])
        ->whereIn('id', $all_lead_ids)
        ->whereIn('id', $sql)->get();
        $search_item_count=count($searched_items);
        $str = '';
        if($search_item_count >0){

            $str .='<thead>';
            $str .=     '<tr class="text-center"><th colspan="2"><h5>Total Results :'.$search_item_count.'</h5></th></tr>';
            $str .=     '<tr>';
            $str .=         '<th class="text-center">SL.</th>';
            $str .=         '<th class="text-center">Name</th>';
            $str .=         '<th class="text-center">Phone</th>';
            $str .=         '<th class="text-center">Source</th>';
            $str .=         '<th class="text-center">Assigned User</th>';
            $str .=         '<th class="text-center">Created At</th>';
            $str .=         '<th class="text-center">Status</th>';
            $str .=         '<th class="text-center">Action</th>';
            $str .=         '</tr>';
            $str .='</thead>';

            foreach ($searched_items as $i=>$value) { 
                
                $str .='<tr>';
                $sl = ++$i;
                $str .=   '<td class="text-center">'.$sl.'</td>';
                $str .=   '<td class="text-center"><a href="'.url("crm/lead-details").'/'.$value->slug.'" style="text-decoration: none;cursor: pointer;">'.$value->first_name.' '.$value->last_name.'</a></td>';
                $str .=   '<td class="text-center">'.$value->phone.'</td>';
                $str .=   '<td class="text-center">'.$value->source->name.'</td>';
                $str .=   '<td class="text-center">'.$value->assigned_user->name.'</td>';
                $dt   =     date('d/m/y',strtotime($value->created_at));
                $str .=   '<td class="text-center">'.$dt.'</td>';
                
                $lead_service_id =Lead_service::where(
                                'lead_id',$value->id
                              )->pluck('service_id')->toArray();

                $service =Service::whereIn(
                                'id',$lead_service_id
                              )->select('id','name')->first();
                              
                $str .=   '<td class="text-center">'.$service->name.'</td>';
                $str .=   '<td class="text-center"><a class="btn badge badge-pill badge-info  waves-effect waves-light" href="'.route("lead-edit", $value->id).'">Edit</a></td>';
                $str .='</tr>';
            }
        } else {
            $tag = Tag::where('name', 'like', '%' . $search_text . '%')->first();
            $tag_search = Lead_tag::where('tag_id',$tag->id)->pluck('lead_id');
            $leads = Lead::with(['user','source','status','leadtag','assigned_user'])->whereIn('id',$tag_search)->get();
            if(count($leads)>0){
                $str .='<thead>';
                $str .=     '<tr>';
                $str .=         '<th class="text-center">SL.</th>';
                $str .=         '<th class="text-center">Name</th>';
                $str .=         '<th class="text-center">Phone</th>';
                $str .=         '<th class="text-center">Source</th>';
                $str .=         '<th class="text-center">Assigned User</th>';
                $str .=         '<th class="text-center">Created At</th>';
                $str .=         '<th class="text-center">Status</th>';
                $str .=         '<th class="text-center">Action</th>';
                $str .=         '</tr>';
                $str .='</thead>';
                foreach ($leads as $i=>$value) { 
                              
                    $str .='<tr>';
                    $sl = ++$i;
                    $str .=   '<td class="text-center">'.$sl.'</td>';
                    $str .=   '<td class="text-center"><a href="'.url("crm/lead-details").'/'.$value->slug.'" style="text-decoration: none;cursor: pointer;">'.$value->first_name.' '.$value->last_name.'</a></td>';
                    $str .=   '<td class="text-center">'.$value->phone.'</td>';
                    $str .=   '<td class="text-center">'.$value->source->name.'</td>';
                    $str .=   '<td class="text-center">'.$value->assigned_user->name.'</td>';
                    $dt   =     date('d/m/y',strtotime($value->created_at));
                    $str .=   '<td class="text-center">'.$dt.'</td>';
                    
                    $lead_service_id =Lead_service::where(
                                'lead_id',$value->id
                              )->pluck('service_id')->toArray();

                    $service =Service::whereIn(
                                'id',$lead_service_id
                              )->select('id','name')->first();
                              
                    $str .=   '<td class="text-center">'.$service->name.'</td>';
                    $str .=   '<td class="text-center"><a class="btn badge badge-pill badge-info  waves-effect waves-light" href="'.route("lead-edit", $value->id).'">Edit</a></td>';
                    $str .='</tr>';
                }
            } else {
                $str .='<span class="text-center" style="color:red"><h3>Nothing Found</h3></span>';
            }
        }
        return $str;
    }

    public function search_lead_advanced(Request $request){  
        $source_id      =   $request->source_id; 
        $status_id      =   $request->status_id;
        $nationality    =   $request->nationality; 
        $country_id     =   $request->country_id;
        $service_id     =   $request->service_id; 
        //$from           =   date('Y-m-d H:i:s',strtotime($request->from));
        $from           =   Carbon::parse($request->from);
        $to             =   Carbon::parse($request->to);
        //$to             =   date('Y-m-d H:i:s',strtotime($request->to));
        $name           =   $request->name; 
        $dob            =   Carbon::parse($request->dob); 
        $age_range      =   $request->age_range;
        $email          =   $request->email; 
        $phone          =   $request->phone;
        $user_id        =   $request->user_id; 
        $relation_id    =  $request->relation_id; 
        $business_exp   =   $request->business_exp; //applicant_time_main 
        $business_turnover =$request->business_turnover; //business_information :: business_turnover
        $remarks        =   $request->remarks; 
        $total_asset    =   $request->total_asset;//financial_assets_sec
        $preferred_state=   $request->preferred_state;
        //info($preferred_state);
        $highest_edu    =   $request->highest_edu; 
        $skill_occupation_id = $request->skill_occupation_id;
        $eng_proficiency = $request->eng_proficiency; // Eng Proficiency
        $work_exp        = $request->work_exp; //job_exp
        $skill_score    = $request->skill_score; // score
        $priority       = $request->priority;
        $srv_id       =  $request->srv_id;
        
        $fca            = $request->fca;
        $str            =   '';
        $tags           =   $request->tags;

        $sql = Lead::whereNotNull('slug'); 
        
        if($request->from != '' && $request->from != null && $request->to != '' && $request->to != null ){
           
            $sql->whereDate(
                'created_at','>=', $from
            )->whereDate('created_at','<=',$to); 
        } 

        if($source_id !=0){
            
            $sql->where('source_id',$source_id);
        }

        // if($status_id !=0){
            
        //     $sql->where('status_id',$status_id);
        // }
        
        if($nationality !=0){
            
            $sql->where('country',$nationality);
        }

        if($country_id !=0){

            $survice_ids  =Service::where('country_id',$country_id)->pluck('id'); 

            $lead_ids =Lead_service::whereIn('service_id',$survice_ids)->pluck('lead_id'); 
            
            $sql->whereIn('id',$lead_ids);
        }
         

        if($name){
            
            $sql->where('first_name','LIKE', '%'.$name.'%');
        }

        if($request->dob != '' && $request->dob != null){
            
            $sql->whereDate('dob','=',$dob);
        }

        if($age_range){
             
            $sql->where('age_range','LIKE', '%'.$age_range.'%');
        }

        if($email){
             
            $sql->where('email','LIKE', '%'.$email.'%');
        }

        if($phone){
             
             $sql->where('phone','LIKE', '%'.$phone.'%');
        }

        if($remarks){

            $lead_ids_rmks =Lead_remark::where('remarks','LIKE', '%'.$remarks.'%')->pluck('lead_id')->toArray();
            
            $lead_ids_note =Lead_note::where('note','LIKE', '%'.$remarks.'%')->pluck('lead_id')->toArray(); 

            $sql->whereIn('id',array_merge($lead_ids_rmks,$lead_ids_note));
        } 
        
        if($priority){
            $sql->where('priority',$priority);
        }
        
        
        if($srv_id !='' && $srv_id !=null){
            $sql->where('surveyer_id',$srv_id);
        }

        if($fca !='' && $fca !=null){
            $sql->where('fca_id',$fca);
        }
        
        if($status_id !=0){
            
            //$sql->where('status_id',$status_id);
            
            if($status_id == 1){
                $service_lead_ids = Lead_service::whereIn('service_status_id',[6,15,30,45])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
                
            }elseif($status_id == 2){
                //  $service_lead_ids = Lead_service::whereIn('service_status_id',[7,16,31,46])->pluck('lead_id')->toArray();
                 $service_lead_ids = Lead::where('status_id','>',1)->pluck('id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
                
            }elseif($status_id == 3){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[9,18,33,47])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
                
            }elseif($status_id == 4){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[48])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
                
            }elseif($status_id == 5){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[49])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 6){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[50])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 7){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[51])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 8){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[12,21,36,52])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 9){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[13,22,37,61])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 10){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[14,23,38,53])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 11){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[54,62,63,64])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 12){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[55])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 13){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[56])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 14){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[65])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 15){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[66])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }elseif($status_id == 16){
                 $service_lead_ids = Lead_service::whereIn('service_status_id',[67])->pluck('lead_id')->toArray();
                $sql->whereIn('id',$service_lead_ids);
            }
        }


        if($service_id){
            $service_ids=[];

            if($service_id ==1){

                $service_ids =[4,11];

            }elseif ($service_id==2) {

                $service_ids=[3,6,7,8,10];
                
            }

            $service_lead_ids=Lead_service::whereIn('service_id',$service_ids)->pluck('lead_id')->toArray();

            $sql->whereIn('id',$service_lead_ids);
        }
        

        if($business_exp !='' && $business_exp !=null){

            $lead_ids = DB::table('business_information')->where('applicant_time_main',$business_exp)->pluck('lead_id')->toArray(); 

            $sql =$sql->whereIn('id',$lead_ids);  
        }

        if($total_asset !='' && $total_asset !=null){

            $lead_ids = DB::table('business_information')->where('financial_assets_sec',$total_asset)->pluck('lead_id')->toArray();

            $sql =$sql->whereIn('id',$lead_ids);  
        }

        if($business_turnover !='' && $business_turnover !=null){

            $lead_ids = DB::table('business_information')->where('business_turnover',$business_turnover)->pluck('lead_id')->toArray(); 

            $sql =$sql->whereIn('id',$lead_ids); 
        }
 

        if($user_id !=0){
             
             $sql->where('assigned_to',$user_id); 
        }
        
        
        
        if($relation_id !=0) {  
            
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $relation_id)->pluck('lead_id')->toArray();  
             
            $sql->whereIn('id',$relation_lead_ids);
        }
        
        

        if($preferred_state){
             
             $sql->where('preferred_state',$preferred_state);
        }

        if($highest_edu){
            
             $sql->where('highest_edu',$highest_edu);
        }

        if($skill_occupation_id !=0){
            
             $sql->where('occupation',$skill_occupation_id);
        }

        if($eng_proficiency){
            
             $sql->where('prof_level',$eng_proficiency);
        }

        if($work_exp){
            
             $sql->where('job_exp',$work_exp);
        }

        if($skill_score !=0){
             
             $sql->where('score',$skill_score);
        }

        if($tags !=''){  

             $sql->where('tags','LIKE', '%'.$tags.'%');
        }
        
        $user = Auth::user();
        
        if($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            
             
            $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids);  
            
            $sql->whereIn('id',$all_lead_ids);
        }
        
        
        
        $sql =$sql->orderBy('id','DESC')->get();
        
        $searched_items=$sql;
        //info($searched_items);
        $search_item_count=count($searched_items);
        if($search_item_count >0){
            
            $str .='<thead>';
            $str .=     '<tr class="text-center"><th colspan="2"><h5>Total Results :'.$search_item_count.'</h5></th></tr>';
            $str .=     '<tr>';
            $str .=         '<th class="text-center" width="4%">SL.</th>';
            $str .=         '<th class="text-center">Name</th>';
            $str .=         '<th class="text-center">Phone</th>';
            $str .=         '<th class="text-center">Source</th>';
            $str .=         '<th class="text-center">Assigned User</th>';
            $str .=         '<th class="text-center">Created At</th>';
            $str .=         '<th class="text-center">Status</th>';
            $str .=         '<th class="text-center">Action</th>';
            $str .=         '</tr>';
            $str .='</thead>';
            foreach ($searched_items as $i=>$value) {
                $str .='<tr>';
                $sl = ++$i;
                $str .=   '<td class="text-center" width="4%">'.$sl.'</td>';
                $str .=   '<td class="text-center"><a href="'.url("crm/lead-details").'/'.$value->slug.'" style="text-decoration: none;cursor: pointer;">'.$value->first_name.' '.$value->last_name.'</a></td>';
                $str .=   '<td class="text-center">'.$value->phone.'</td>';

                $source = Lead_source::where('id',$value->source_id)->first();
                if($source){
                    $source_name =$source->name;
                }else{
                   $source_name =''; 
                }
                $str .=   '<td class="text-center">'.$source_name.'</td>';

                $assigned_user= User::where('id',$value->assigned_to)->first();
                if($assigned_user){
                    $assigned_user =$assigned_user->name;
                }else{
                   $assigned_user =''; 
                }
                $str .=   '<td class="text-center">'.$assigned_user.'</td>';

                $dt   =     date('d/m/y',strtotime($value->created_at));
                $str .=   '<td class="text-center">'.$dt.'</td>';

                $status = Lead_status::where('id',$value->status_id)->first();
                if($status){
                    $status =$status->name;
                }else{
                   $status =''; 
                }
                $str .=   '<td class="text-center">'.$status.'</td>';

                $str .=   '<td class="text-center"><a class="btn badge badge-pill badge-info text-center waves-effect waves-light" href="'.route("lead-edit", $value->id).'">Edit</a></td>';
                $str .='</tr>';
            }
        } else {
            $str .='<span class="text-center" style="color:red"><h3>Nothing Found</h3></span>';
        }
        return $str;
    }

    public function search_lead_advanced_old(Request $request){  
        $source_id      =   $request->source_id;
        $status_id      =   $request->status_id;
        $nationality    =   $request->nationality;
        // $occupation_id  =   $request->occupation_id;
        // $ielts          =   $request->ielts;
        // $score          =   $request->score;
        $country_id     =   $request->country_id;
        $service_id     =   $request->service_id;
        // $sub_group      =   $request->sub_group;
        $from           =   date('Y-m-d H:i:s',strtotime($request->from));
        $to             =   date('Y-m-d H:i:s',strtotime($request->to));
        $name           =   $request->name;
        
        $dob            =   date('Y-m-d H:i:s',strtotime($request->dob));
       
        $age_range      =   $request->age_range;
        $email          =   $request->email;

        $phone          =   $request->phone;
        $user_id        =   $request->user_id;
         
        $business_exp   =   $request->business_exp; //applicant_time_main
        info($business_exp);
        // $business_owner =   $request->business_owner; 
        $business_turnover =$request->business_turnover; //business_information :: business_turnover
        $remarks        =   $request->remarks; 
        $total_asset    =   $request->total_asset;//financial_assets_sec
        $preferred_state=   $request->preferred_state;
        //info($preferred_state);
        $highest_edu    =   $request->highest_edu; 
        $skill_occupation_id = $request->skill_occupation_id;
        $eng_proficiency = $request->eng_proficiency; // Eng Proficiency
        $work_exp        = $request->work_exp; //job_exp
        $skill_score    = $request->skill_score; // score
        $str            =   '';
        $tags           =   $request->tags;
        $sql="SELECT * FROM leads where slug is not null "; 
         
        // if($service_id !=0 && $service_id !=null){
        //     $lead_ids       = Lead_service::where('service_id',$service_id)->pluck('lead_id')->toArray();
        //     $count = count($lead_ids);
        //     if($count>0){
        //         $sql.=" AND id IN (";
        //         foreach($lead_ids as $i=>$lead_id){
        //             $sql.= $lead_id;
        //             if($i<$count-1){
        //                 $sql.= ",";
        //             }
        //         }
        //         $sql.=")";
        //     }
        // }
        // if($sub_group !=0 && $sub_group !=null){
        //     $lead_ids       = Lead_service::where('service_id',$sub_group)->pluck('lead_id')->toArray();
        //     //$sql.=" AND WHERE IN id =".$lead_ids;
        //     $count = count($lead_ids);
        //     if($count>0){
        //         $sql.=" AND id IN (";
        //         foreach($lead_ids as $i=>$lead_id){
        //             $sql.= $lead_id;
        //             if($i<$count-1){
        //                 $sql.= ",";
        //             }
        //         }
        //         $sql.=")";
        //     }
        // }
        if($request->from != '' && $request->from != null && $request->to != '' && $request->to != null ){
            $sql.=" AND DATE(created_at) >= '".$from."'  AND DATE(created_at) <= '".$to."'";
        }
        if($source_id !=0){
            $sql.=" AND source_id=".$source_id;
        }
        if($status_id !=0){
            $sql.=" AND status_id=".$status_id;
        }
        if($nationality !=0){
            $sql.=" AND country=".$nationality;
        }

        if($country_id !=0){
            $sql.=" AND country=".$country_id;
        }
        // if($occupation_id !=0){
        //     $sql.=" AND occupation=".$occupation_id;
        // }
        // if($ielts !=0){
        //     $sql.=" AND ielts=".$ielts;
        // }
        // if($score !=0){
        //     $sql.=" AND score=".$score;
        // }

        if($name !=''){
            $sql.=" AND first_name='{$name}'";
        }

        if($request->dob != '' && $request->dob != null){
            $sql.=" AND DATE(dob)='{$dob}'";
        }

        if($age_range !=0){
            $sql.=" AND age_range='{$age_range}'";
        }

        if($email !=''){
            $sql.=" AND email ='{$email}'";
        }

        if($phone !=0){
            $sql.=" AND phone='{$phone}'";
        }

        if($remarks){
            $sql.=" AND remarks='{$remarks}'";
        } 
        // need discuss

        if($business_exp !=0 && $business_exp !=null){
            $lead_ids = DB::table('business_information')->where('applicant_time_main',$business_exp)->pluck('lead_id')->toArray();


           
            $count = count($lead_ids);
            info($count);
            if($count>0){
                $sql.=" AND id IN (";
                foreach($lead_ids as $i=>$lead_id){
                    $sql.= $lead_id;
                    if($i<$count-1){
                        $sql.= ",";
                    }
                }
                $sql.=")";
            }
        }

        if($total_asset !=0 && $total_asset !=null){
            $lead_ids = DB::table('business_information')->where('financial_assets_sec',$total_asset)->pluck('lead_id')->toArray();
           
            $count = count($lead_ids);
            if($count>0){
                $sql.=" AND id IN (";
                foreach($lead_ids as $i=>$lead_id){
                    $sql.= $lead_id;
                    if($i<$count-1){
                        $sql.= ",";
                    }
                }
                $sql.=")";
            }
        }

        if($business_turnover !=0 && $business_turnover !=null){
            $lead_ids = DB::table('business_information')->where('business_turnover',$business_turnover)->pluck('lead_id')->toArray();
           
            $count = count($lead_ids);
            if($count>0){
                $sql.=" AND id IN (";
                foreach($lead_ids as $i=>$lead_id){
                    $sql.= $lead_id;
                    if($i<$count-1){
                        $sql.= ",";
                    }
                }
                $sql.=")";
            }
        }

        

        if($user_id){
            $sql.=" AND assigned_to=".$user_id;
        }

        

        // if($business_owner !=0){
        //     $sql.=" AND reference=".$business_owner;
        // }
 

        if($preferred_state !=0){
            $sql.=" AND preferred_state=".$preferred_state;
        }

        if($highest_edu){
            $sql.=" AND highest_edu=".$highest_edu;
        }

        if($skill_occupation_id){
            $sql.=" AND occupation=".$skill_occupation_id;
        }

        if($eng_proficiency){
            $sql.=" AND prof_level=".$eng_proficiency;
        }

        if($work_exp){
            $sql.=" AND job_exp=".$work_exp;
        }

        if($skill_score){
            $sql.=" AND score='{$skill_score}'";
        }

        if($tags !=''){
            $sql.=" AND FIND_IN_SET('".strtolower($tags)."', LOWER(tags))";
        }
        $sql.=" order by id desc";
        $searched_items=\DB::select($sql);
        info($searched_items);
        $search_item_count=count($searched_items);
        if($search_item_count >0){
            $str .='<thead>';
            $str .=     '<tr class="text-center"><th class="text-center"><h5>Total Results :'.$search_item_count.'</h5></th></tr>';
            $str .=     '<tr>';
            $str .=         '<th class="text-center">SL.</th>';
            $str .=         '<th class="text-center">Name</th>';
            $str .=         '<th class="text-center">Phone</th>';
            $str .=         '<th class="text-center">Source</th>';
            $str .=         '<th class="text-center">Assigned User</th>';
            $str .=         '<th class="text-center">Created At</th>';
            $str .=         '<th class="text-center">Status</th>';
            //$str .=         '<th class="text-center">Action</th>';
            $str .=         '</tr>';
            $str .='</thead>';
            foreach ($searched_items as $i=>$value) {
                $str .='<tr>';
                $sl = ++$i;
                $str .=   '<td class="text-center">'.$sl.'</td>';
                $str .=   '<td class="text-center"><a href="'.url("crm/lead-details").'/'.$value->slug.'" style="text-decoration: none;cursor: pointer;">'.$value->first_name.' '.$value->last_name.'</a></td>';
                $str .=   '<td class="text-center">'.$value->phone.'</td>';

                $source = Lead_source::where('id',$value->source_id)->first();
                if($source){
                    $source_name =$source->name;
                }else{
                   $source_name =''; 
                }
                $str .=   '<td class="text-center">'.$source_name.'</td>';

                $assigned_user= User::where('id',$value->assigned_to)->first();
                if($assigned_user){
                    $assigned_user =$assigned_user->name;
                }else{
                   $assigned_user =''; 
                }
                $str .=   '<td class="text-center">'.$assigned_user.'</td>';

                $dt   =     date('d/m/y',strtotime($value->created_at));
                $str .=   '<td class="text-center">'.$dt.'</td>';

                $status = Lead_status::where('id',$value->status_id)->first();
                if($status){
                    $status =$status->name;
                }else{
                   $status =''; 
                }
                $str .=   '<td class="text-center">'.$status.'</td>';

                //$str .=   '<td><a class="btn btn-primary waves-effect waves-light" href="'.route("lead-edit", $value->id).'">Edit</a></td>';
                $str .='</tr>';
            }
        } else {
            $str .='<span class="text-center" style="color:red"><h3>Nothing Found</h3></span>';
        }
        return $str;
    }

    public function client_list()
    {
        $user = Auth::user();
        if($user->hasRole('Admin')){
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->where('status_id','>',1)->orderBy('id','DESC')->get();

        }elseif($user->hasRole('Counselor') || $user->hasRole('AccountCounselor')) {
            
            $assigned_list = Lead::where('status_id','>',1)->where('assigned_to',$user->id)->pluck('id')->toArray();
            $officer_list = DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            $all_lead_ids= array_merge($assigned_list,$officer_list);
            $leads      =       Lead::with(['user','source','status','leadtag','assigned_user'])->whereIn('id', $all_lead_ids)->orderBy('id','DESC')->get();
        }
        $tags           =       Tag::all();
        $lead_sources   =       Lead_source::where('status',1)->get();
        $countries      =       Country::orderBy('country_name','asc')->get();
        $statuses       =       Lead_status::where('status',1)->get();
        $occupations    =       Occupation::where('status',1)->get();
        $service_countries =    Country::where('service_country',1)->get();
        $page_name="Leads";
        $page_title="Eduaid CRM || Leads";
        return view('admin.lead.client',compact('leads','page_name','page_title','tags','lead_sources','countries','statuses','occupations','service_countries'));
    }
}
