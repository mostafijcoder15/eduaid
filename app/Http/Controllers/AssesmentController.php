<?php

namespace App\Http\Controllers;

use App\Model\WebCountry;
use App\Model\WebCourse_group;
use App\Model\WebNews;
use App\Model\WebProgram_type;
use App\Model\WebTestimonial;
use App\Model\WebUniversity;
use App\Model\WebVisa_list;


use App\Model\Lead;
use App\Model\Lead_service;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Contracts\Filesystem\Factory;
use App\Http\Requests;

use DB;

use Redirect;

class AssesmentController extends Controller
{
    public function index()
    {
        $data['title'] = "Home";
        $data['country'] = WebCountry::all();
        $data['pref_country'] = WebCountry::where('status',2)->get();
        $data['prog_type'] = WebProgram_type::all();
        $data['course_group'] = WebCourse_group::orderBy('name','asc')->get();
        $data['testimonial'] = WebTestimonial::all();
        return view('index',$data);
    }

    public function testimonial($id)
    {

        $data['title'] = "Testimonials";
        $data['country'] = WebCountry::all();

        if($id==0)
        {
            $data['info'] = WebTestimonial::take(1)->first();
            $data['all'] = WebTestimonial::skip(1)->take(4)->get();
        }
        else{
            $data['info'] = WebTestimonial::find($id);
            $data['all'] = WebTestimonial::where('id','!=',$id)->take(4)->get();
        }


        return view('testimonial',$data);
    }

    public function aus_online_assessment(Request $request)
    {
        if($request->aus_name==null){
        $data['result'] = "Please fill up all the information";
            $result_mail = "Eligible";  
            $msg='Not sent';
            
        return view('site.result',$data)->with('msg',$msg);
        }

        // $this->validate($request, [ 
        //     'g-recaptcha-response' => 'required|captcha',
        // ]); 
        
        
        $aus_country = $request->aus_country;
        $aus_name = $request->aus_name;
        $aus_day = $request->aus_day;
        $aus_month = $request->aus_month;
        $aus_year = $request->aus_year;
        $aus_email = $request->aus_email;
        $aus_mob = $request->aus_mob;
        $can_age_range = $request->can_age_range;  

        if($request->can_age_range=='0-17'){
            $can_age_range_value =0; 
        }elseif($request->can_age_range=='18-24'){
            $can_age_range_value =12; 
        }elseif($request->can_age_range=='25-32'){
            $can_age_range_value =12; 
        }elseif($request->can_age_range=='33-36'){
            $can_age_range_value =11; 
        }elseif($request->can_age_range=='37-39'){
            $can_age_range_value =9; 
        }elseif($request->can_age_range=='40-44'){
            $can_age_range_value =7; 
        }elseif($request->can_age_range=='45-55'){
            $can_age_range_value =3; 
        }elseif($request->can_age_range=='45-55'){
            $can_age_range_value =2; 
        }elseif($request->can_age_range=='55+'){
            $can_age_range_value =1; 
        } 


        $aus_age_range = $request->aus_age_range;

        if($request->aus_age_range){
            if($request->aus_age_range=='18-24'){
                $aus_age_range_value =25; 
            }elseif($request->aus_age_range=='25-32'){
                $aus_age_range_value =30; 
            }elseif($request->aus_age_range=='33-36'){
                $aus_age_range_value =25; 
            }elseif($request->aus_age_range=='37-39'){
                $aus_age_range_value =25; 
            }elseif($request->aus_age_range=='40-44'){
                $aus_age_range_value =15; 
            }
        }

        $aus_occupation = $request->aus_occupation;
        $file = $request->file('aus_file');
        $aus_eng_lan = $request->aus_eng_lan; 

        if($request->aus_eng_lan){
            if($request->aus_eng_lan=='N/A'){
                 $aus_eng_lan_value =0;
            }elseif($request->aus_eng_lan==4.5){
                 $aus_eng_lan_value =4;
            }elseif($request->aus_eng_lan==5){
                 $aus_eng_lan_value =5;
            }if($request->aus_eng_lan==5.5){
                 $aus_eng_lan_value =6;
            }elseif($request->aus_eng_lan==6){
                 $aus_eng_lan_value =8;
            }elseif($request->aus_eng_lan==6.5){
                 $aus_eng_lan_value =10;
            }elseif($request->aus_eng_lan==7){
                 $aus_eng_lan_value =10;
            }elseif($request->aus_eng_lan==7.5){
                 $aus_eng_lan_value =20;
            }elseif($request->aus_eng_lan==8){
                 $aus_eng_lan_value =20;
            }elseif($request->aus_eng_lan==8.5){
                 $aus_eng_lan_value =20;
            }elseif($request->aus_eng_lan==9){
                 $aus_eng_lan_value =20;
            }
           
        }
 

        $can_eng_lan =$request->can_eng_lan; 

        if($request->can_eng_lan){
            if($request->can_eng_lan=='N/A'){
                 $can_eng_lan_value =0;
            }elseif($request->can_eng_lan==4.5){
                 $can_eng_lan_value =4;
            }elseif($request->can_eng_lan==5){
                 $can_eng_lan_value =5;
            }if($request->can_eng_lan==5.5){
                 $can_eng_lan_value =6;
            }elseif($request->can_eng_lan==6){
                 $can_eng_lan_value =16;
            }elseif($request->can_eng_lan==6.5){
                 $can_eng_lan_value =16;
            }elseif($request->can_eng_lan==7){
                 $can_eng_lan_value =20;
            }elseif($request->can_eng_lan==7.5){
                 $can_eng_lan_value =20;
            }elseif($request->can_eng_lan==8){
                 $can_eng_lan_value =24;
            }elseif($request->can_eng_lan==8.5){
                 $can_eng_lan_value =24;
            }elseif($request->can_eng_lan==9){
                 $can_eng_lan_value =24;
            }
           
        }
        $aus_skill = $request->aus_skill;
        $can_skill = $request->can_skill;
        $aus_qualification = $request->aus_qualification;
        $can_qualification = $request->can_qualification;
       
        $aus_aus_skill = $request->aus_aus_skill;
        $can_aus_skill = $request->can_aus_skill;
        $aus_study = $request->aus_study;
        $can_study = $request->can_study;
        $aus_area = $request->aus_area;
        $can_area = $request->can_area;
        if($request->aus_prof_year)
        $aus_prof_year = $request->aus_prof_year;
        else 
        $aus_prof_year =0;
        if($request->can_prof_year)
        {
        $can_prof_year = $request->can_prof_year;
            
        }
        else{
        $can_prof_year = 0;
        }
        $aus_part_ielts =$request->aus_part_ielts;
        $can_part_ielts =$request->can_part_ielts;
        $aus_relative = $request->aus_relative;
        $can_relative = $request->can_relative;
        $which_country = $request->service_id;
        if($which_country ==10){

        //$age_range_selected = $request->can_age_range_value;
        $age_range_selected = $can_age_range_value;
        $occupation_selected = $request->occupation_value;
        $point = $age_range_selected+$can_eng_lan_value+$can_skill+$can_qualification+$can_aus_skill+$can_study+$can_area+$can_prof_year + $can_part_ielts + $can_relative;
        

       

        if($point >= 65)
        {
            $data['result'] = "Congratulations you might be eligible for skilled migration. One of our counsellors will contact you soon.";
            $result_mail = "Eligible";
        }
        else
        {
            $data['result'] = "Sorry it seems like you are not eligible at this moment. One of our counsellors will contact you soon to give you guideline.";
            $result_mail = "Not Eligible";
        }

        $file_name = $this->upload_file($request,$file,'aus_file');
        $data['aus_eng_lan']=$can_eng_lan;
        $data['email'] = $aus_email;
        $data['name'] = $aus_name;
        $data['mob'] = $aus_mob;
        $data['bday'] = "$aus_day-$aus_month-$aus_year";
        //$data['age_range'] = $age_range_selected;
        $data['age_range'] = $age_range_selected;
        $data['aus_age_range'] = $request->can_age_range;
        $data['canada_age_range'] = $request->can_age_range;
        $data['occupation'] = $occupation_selected;
        
        if($can_qualification==15){
            $data['qualification']      =   "Hons 1 Year";
        } else if($can_qualification==19) {
            $data['qualification']      =   "Hons 2 Years";
        }
        
        else if($can_qualification==21) {
            $data['qualification']      =   "Bachelors";
        }
        else if($can_qualification==22) {
            $data['qualification']      =   "PGD";
        }
        
        else if($can_qualification==23) {
            $data['qualification']      =   "Masters";
        } else if($can_qualification==25) {
            $data['qualification']      =   "Doctorate";
        }
        $data['skill'] = $aus_skill;
        $data['aus_skill'] = $aus_aus_skill;
        $data['study'] = $aus_study;
        $data['area'] = $aus_area;
        $data['prof_year'] = $aus_prof_year;
        $country=WebCountry::find($aus_country);
        $data['country'] =$country?$country->name:'';
        $data['file_name'] = $file_name;
        $data['status'] = $result_mail;
        $data['point']=$point ;

        }

        else{


        //$age_range_selected = $request->age_range_value;
        $age_range_selected = $aus_age_range_value;
        $occupation_selected = $request->occupation_value;
        $point = $age_range_selected+$aus_eng_lan_value+$aus_skill+$aus_qualification+$aus_aus_skill+$aus_study+$aus_area+$aus_prof_year+20;
        //$point = $aus_eng_lan+$aus_skill+$aus_qualification+$aus_aus_skill+$aus_study+$aus_area+$aus_prof_year+20;


        $mod=$point%5;



        if($mod>0){
            $point=$point-$mod;
        }

        if($point >= 65)
        {
            $data['result'] = "Congratulations you might be eligible for skilled migration. One of our counsellors will contact you soon.";
            $result_mail = "Eligible";
        }
        else
        {
            $data['result'] = "Sorry it seems like you are not eligible at this moment. One of our counsellors will contact you soon to give you guideline.";
            $result_mail = "Not Eligible";
        }

        $file_name = $this->upload_file($request,$file,'aus_file');
       // $file_name ='reza_cv.jpg';
        $data['aus_eng_lan']=$aus_eng_lan;
        $data['email'] = $aus_email;
        $data['name'] = $aus_name;
        $data['mob'] = $aus_mob;
        $data['bday'] = "$aus_day-$aus_month-$aus_year";
        $data['age_range'] = $age_range_selected;
        $data['occupation'] = $occupation_selected;
        if($aus_qualification==10){
            $data['qualification']      =   "Diploma or Trade";
        } else if($aus_qualification==15) {
            $data['qualification']      =   "Atleast A Bachelor Degree";
        } else if($aus_qualification==20) {
            $data['qualification']      =   "Doctorate";
        }
        $data['skill'] = $aus_skill;
        $data['aus_skill'] = $aus_aus_skill;
        $data['study'] = $aus_study;
        $data['area'] = $aus_area;
        $data['prof_year'] = $aus_prof_year;
        $country=WebCountry::find($aus_country);
        $data['country'] =$country?$country->name:'';
        $data['file_name'] = $file_name;
        $data['status'] = $result_mail;
        $data['point']=$point ;
        $data['service_id']=$which_country;
        }
      


        //Create Lead
        //$check_user_email = Lead::where('email',$aus_email)->count();
        //if($check_user_email == 0){
            $lead               = new Lead;
            $lead->first_name   = $aus_name;
            $lead->email= $aus_email;
            //$lead->dob= date('Y-m-d H:i:s',strtotime($data['bday']));
            $lead->phone= $aus_mob;
            if($aus_country)
            $lead->country = $aus_country;
            else
            $lead->country = 21;
            
            
            $lead->age_range = $aus_age_range;
            
            $lead->score                =   $point;
            if($aus_qualification==10){
                $lead->highest_edu      =   1;
            } else if($aus_qualification==15) {
                $lead->highest_edu      =   2;
            } else if($aus_qualification==20) {
                $lead->highest_edu      =   3;
            }
            $lead->occupation           =   $aus_occupation;
            if($aus_eng_lan){
                $lead->prof_level           =   $aus_eng_lan; 
            }

            if($can_eng_lan){
                $lead->prof_level           =   $can_eng_lan; 
            }
           
            $lead->source_id            =   1;
            $lead->status_id            =   1;
            $lead->assigned_to          =   1;
            $temp = Str::slug($aus_name, '-');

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
            $lead->lead_url             = $request->lead_url;
            $lead->created_by           =   1;
            $lead->created_at           =   date('Y-m-d H:i:s',time());
            $lead->save();



            $lead_service               =   new Lead_service;
            $lead_service->lead_id      =   $lead->id;
            $lead_service->service_id   =   $request->service_id;
            $lead_service->created_by   =   1;
            $lead_service->created_at   =   date('Y-m-d H:i:s',time());
            $lead_service->save();
        //}

        
        // Australia assesment
        if($request->service_id==3){
            Mail::send('emails.aus_online_asses', $data, function($message) use($file_name,$aus_email )
            {
                $message->from('immigration@eduaid.net', 'Eduaid online assesment(Australia)');
                $message->to('assessment@eduaid.net')
                    ->subject('Online Assesment Australia')
                    ->bcc('helaldu@gmail.com')
                    ->cc('haque.reazul@eduaid.net');

                if($file_name != 'error')
                {
                    $message->attach("assets/upload/".$file_name);
                }
            });
        }
        // canada assesment
        if($request->service_id==10){
            Mail::send('emails.canada_online_asses', $data, function($message) use($file_name,$aus_email )
            {
                $message->from('immigration@eduaid.net', 'Eduaid online assesment(Canada)');
                $message->to('canada@eduaid.net')
                    ->subject('Online Assesment Canada')
                    ->bcc('helaldu@gmail.com')
                    ->cc('haque.reazul@eduaid.net');

                if($file_name != 'error')
                {
                    $message->attach("assets/upload/".$file_name);
                }
            });
        }
 
        

        // mail to client
        /*Mail::send('emails.aus_online_asses_client', $data, function($message) use($file_name,$aus_email )
        {
            
          
            $message->from('immigration@eduaid.net', 'Eduaid online assesment');
            $message->to($aus_email)
                ->subject('Online Assesment Australia')
                ->cc('assessment@eduaid.net');

            if($file_name != 'error')
            {
                $message->attach("assets/upload/".$file_name);
            }
        });
        */

        if (Storage::exists('upload/'.$file_name) && !empty($file_name))
        {
            Storage::delete('upload/'.$file_name);
        }

        if( count(Mail::failures()) > 0 )
        {
            $msg = "Mail not send. Try again ..";
        }
        else
        {
            $msg = "Mail sent successfully!";
        }

        $msg = "Thank You";
        $data['country'] = WebCountry::all();

        return view('site.result',$data)->with('msg',$msg);

    }

    public function online_visa(Request $request)
    {
        $aus_name = $request->aus_name;
        $aus_email = $request->aus_email;
        $aus_mob = $request->aus_mob;
        $aus_country = $request->aus_country;
        $file = $request->file('aus_file');

        $program = $request->program;
        $institution = $request->institution;
        $state = $request->state;
        $package_type = $request->package_type;

        if($package_type == 'Onshore'){
            $change_program = $request->change_program;
            $change_provider = $request->change_provider;
            $enrol_year = $request->enrol_year;
        }

        if($request->ielts != '' || $request->ielts != null){
            $ielts = $request->ielts;
        }
        $msg = $request->msg;

        //$check_user_email = Lead::where('email',$aus_email)->count();
        //if($check_user_email == 0){
            $lead               = new Lead;
            $lead->first_name   = $aus_name;
            $lead->email= $aus_email;
            $lead->phone= $aus_mob;
            $lead->country              =   $aus_country;
            $lead->source_id            =   1;
            $lead->status_id            =   1;
            $lead->assigned_to          =   1;
            $temp = Str::slug($aus_name, '-');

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
            $lead->created_by           =   1;
            $lead->created_at           =   date('Y-m-d H:i:s',time());
            $lead->save();

            $lead_service               =   new Lead_service;
            $lead_service->lead_id      =   $lead->id;
            $lead_service->service_id   =   9;
            $lead_service->created_by   =   1;
            $lead_service->created_at   =   date('Y-m-d H:i:s',time());
            $lead_service->save();
        //}

        $data['country']=$aus_country;
        $data['email'] = $aus_email;
        $data['name'] = $aus_name;
        $data['mobile'] = $aus_mob;

        $data['program'] = $program;
        $data['institution'] = $institution;
        $data['state'] = $state;
        $data['msg'] = $msg;
        $data['package_type'] = $package_type;
        if($package_type == 'Onshore'){
            $data['change_program'] = $change_program;
            $data['change_provider'] = $change_provider;
            $data['enrol_year'] = $enrol_year;
        }

        if($request->ielts != '' || $request->ielts != null){
            $data['ielts'] = $ielts;
        }

        Mail::send('emails.online_visa', $data, function($message) use($file)
        {
            $message->from('immigration@eduaid.net', 'Eduaid Online Student Visa');

            $message->to('haque.reazul@eduaid.net')
                ->subject('Online Student Visa')
                ->bcc('helaldu@gmail.com')
                ->cc('assessment@eduaid.net');

            if($file) {
                $message->attach($file->getRealPath(), array(      
                    'as' => 'Resume',      
                    'mime' => $file->getMimeType())
                );
            }

        });

        Mail::send('emails.online_visa', $data, function($message) use($file,$aus_email )
        {
            $message->from('immigration@eduaid.net', 'Eduaid Online Student Visa');
            $message->to($aus_email)
                ->subject('Online Student Visa Confirmation')
                ->cc('assessment@eduaid.net');

            if($file) {
                $message->attach($file->getRealPath(), array(      
                    'as' => 'Resume',      
                    'mime' => $file->getMimeType())
                );
            }
        });

        $result = "Congratulations! One of our counsellors will contact you soon.";

        return view('site.result',compact('result'));

    }

    public function canada_online_assessment(Request $request)
    {
        $c_country = $request->c_country;
        $c_name = $request->c_name;
        $c_day = $request->c_day;
        $c_month = $request->c_month;
        $c_year = $request->c_year;
        $c_email = $request->c_email;
        $c_mob = $request->c_mob;
        $c_age_range = $request->c_age_range;
        $c_occupation = $request->c_occupation;
        $c_eng_lan_pro = $request->c_eng_lan_pro;
        $c_fren_lan = $request->c_fren_lan;
        $c_overseas = $request->c_overseas;
        $c_qualification = $request->c_qualification;
        $c_emp_canada = $request->c_emp_canada;
        $c_relative = $request->c_relative;
        $file = $request->file('canada_file');

        $point = $c_age_range+$c_eng_lan_pro+$c_fren_lan+$c_overseas+$c_qualification+$c_emp_canada+$c_relative;

        if($point > 60)
        {
            $data['result'] = "Congratulations you are eligible for skilled migration. One of our counsellors will contact you soon.";
            $result_mail = "Eligible";
        }
        else
        {
            $data['result'] = "Sorry it seems like you are not eligible at this moment. One of our counsellors will contact you soon to give you guideline.";
            $result_mail = "Not eligible";
        }

        $file_name = $this->upload_file($request,$file,'canada_file');
        //echo $file_name;
        $data['email'] = $c_email;
        $data['name'] = $c_name;
        $data['mob'] = $c_mob;
        $data['bday'] = "$c_day-$c_month-$c_year";
        $data['age_range'] = $c_age_range;
        $data['occupation'] = $c_occupation;
        $data['eng_lan_pro'] = $c_eng_lan_pro;
        $data['fren_lan'] = $c_fren_lan;
        $data['overseas'] = $c_overseas;
        $data['qualification'] = $c_qualification;
        $data['emp_canada'] = $c_emp_canada;
        $data['relative'] = $c_relative;
        $data['country'] = WebCountry::find($c_country)->name;
        $data['file_name'] = $file_name;
        $data['status'] = $result_mail;

        Mail::send('emails.canada_online_asses', $data, function($message) use($file_name)
        {
            $message->from('info@eduaid.net', 'Eduaid online assesment Canada');
            $message->to('haque.reazul@eduaid.net')->subject('Online Assesment Canada From Mobile')->bcc('helaldu@gmail.com');
            if($file_name != 'error'){
                $message->attach("assets/upload/".$file_name);
            }
        });

        if (Storage::exists('upload/'.$file_name) && !empty($file_name))
        {
            Storage::delete('upload/'.$file_name);
        }

        if( count(Mail::failures()) > 0 )
        {
            $msg = "Mail not send. Try again ..";
        }
        else
        {
            $msg = "Mail sent successfully!";
        }

        $data['country'] = WebCountry::all();

        return view('site.result',$data)->with('msg',$msg);

    }

    public function upload_file(Request $request,$file,$f_name)
    {
        if($request->hasFile($f_name)){

            $extension = $file->getClientOriginalExtension();

            $newFileName = "cv_".date('d_m_y_h_m_s').".".$extension;
            $fileee = $file->move('assets/upload/', $newFileName);
            //echo $newFileName;
            if(Storage::exists('upload/'.$newFileName)){
                return $newFileName;
            }
            else{
                return 'error';
            }

        }
        else{
            return "error";
        }
    }

    public function news(){
        $data['country'] = WebCountry::all();

        $data['title'] = "News and Events";
        $data['all'] = WebNews::where('active',1)->orderBy('created','desc')->paginate(5);
        return view('news',$data);
    }

    public function news_details($id){
        $data['country'] = WebCountry::all();

        $data['title'] = "Details";
        $data['info'] = WebNews::find($id);
        $data['more_news'] = WebNews::where('active',1)->orderBy('created','desc')->take(4)->get();
        //var_dump($data['more_news']);
        return view('news_details',$data);
    }

    public function versity_list(Request $request){

        $data['title'] = "Universities";

        $u_country = $request->u_country;
        $u_pre_country = $request->u_pre_country;
        $u_prog_type = $request->u_prog_type;
        //var_dump($u_prog_type);
        $u_course_group = $request->u_course_group;
        $ielts = $request->ielts;
        $tofel_type = $request->tofel_type;
        $tofel = $request->tofel;
        $sat = $request->sat;
        $gmat = $request->gmat;
        $gre = $request->gre;

        //echo "$u_country -- $u_pre_country -- $u_prog_type -- $u_course_group -- $ielts -- $tofel_type -- $tofel -- $sat -- $gmat -- $gre";
        if(empty($ielts)){$ielts=0;}
        if(empty($tofel)){$tofel=0;}
        if(empty($sat)){$sat=0;}
        if(empty($gmat)){$gmat=0;}
        if(empty($gre)){$gre=0;}

        $data['country'] = WebCountry::all();



        $sql="SELECT courses.id AS c_id,courses.name AS c_name, courses. * ,universities.name AS u_name, universities.id AS u_id, universities. *
            FROM courses
            JOIN universities ON courses.university_id = universities.id
            WHERE courses.program_type_id = $u_prog_type
            AND courses.course_group_id = $u_course_group
            AND universities.country_id = $u_pre_country";
        //echo $sql;
        $data['all'] = DB::select( DB::raw($sql) );


        return view('versity_list',$data);
    }

    public function versity_details($id){

        $data['title'] = "Details";
        $data['country'] = WebCountry::all();
        $data['info'] = WebUniversity::find($id);
        return view('versity_details',$data);
    }

    public function skill_posted(Request $request){

        $country = $request->con_country;
        $name = $request->con_name;
        $email = $request->con_email;
        $mob = $request->con_mob;
        $msg = $request->con_msg;
        $file = $request->file('con_file');

        $file_name = $this->upload_file($request,$file,'con_file');

        $data['email'] = $email;
        $data['name'] = $name;
        $data['mob'] = $mob;
        $data['msg'] = $msg;
        $data['country'] = WebCountry::find($country)->name;
        $data['file_name'] = $file_name;

        \Mail::send('emails.contact', $data, function($message) use($file_name)
        {
            $message->from('immigration@eduaid.net', 'Eduaid Contact');
            $message->to('haque.reazul@eduaid.net')->subject('Contact From Mobile')->bcc('shamim@revinr.com')->bcc('helaldu@gmail.com');
            if($file_name != 'error'){
                $message->attach("assets/upload/".$file_name);
            }
        });

        \Mail::send('emails.contact_aknowledgement', $data, function($message) use($file_name,$email)
        {
            $message->from('immigration@eduaid.net', 'Eduaid Contact');
            $message->to($email)->subject('Thank you for contacting with us')->cc('immigration@eduaid.net')->bcc('shamim@revinr.com')->bcc('helaldu@gmail.com');
            /*if($file_name != 'error'){
                $message->attach("assets/upload/".$file_name);
            } */
        });

        if (Storage::exists('upload/'.$file_name) && !empty($file_name))
        {
            Storage::delete('upload/'.$file_name);
        }

        if( count(Mail::failures()) > 0 )
        {
            $msg = "Mail not send. Try again ..";
        }
        else
        {
            $msg = "Mail sent successfully!";
        }

        return redirect('/#contact')->with('msg',$msg);
    }

    public function visa_detail($country,$visa_type){

        $data['country'] = WebCountry::all();

        $data['title'] = "Visa Details";
        $data['info'] = WebVisa_list::where('country_id',$country)->where('visa_type_id',$visa_type)->first();
        $v_type= WebVisa_list::find($visa_type);
        $data['visa_type'] =$v_type?$v_type->name:'';

        return view('visa_detail',$data);
    }

    function skill_visa_details_general()
    {
        $data['country'] = WebCountry::all();
        $data['title'] = "Visa Details";
        return view('skill_visa_details_general',$data);
    }

    function skill_visa_details_it()
    {
        $data['country'] = WebCountry::all();
        $data['title'] = "Visa Details";
        return view('skill_visa_details_it',$data);
    }


    function skill_visa_details_engineer()
    {
        $data['country'] = WebCountry::all();
        $data['title'] = "Visa Details";
        return view('skill_visa_details_engineer',$data);
    }


    function migration()
    {
        return view('errors.404');
    }

    function migration_email(Request $request)
    {

        $user_email=$request->get('email');
        $data['user_email']=$user_email;
        $name=$request->get('name');
        $data['name']=$name;
        $phone=$request->get('phone');
        $data['phone']=$phone;
        $file = $request->file('file');

        $file_name = $this->upload_file($request,$file,'file');

        $sent= \Mail::send('emails.migration', $data, function($message) use($user_email,$file_name ){
            $message->from('immigration@eduaid.net', 'Eduaid Immigration');
            $message->to('immigration@eduaid.net');
            $message->to('haque.reazul@eduaid.net')->subject('Eduaid Migration user email.')->bcc('shamim@revinr.com')->bcc('helaldu@gmail.com');
            if($file_name != 'error'){
                $message->attach("assets/upload/".$file_name);
            }
        });


        $request->session()->flash('success','Thank you for contacting with us .');
        return redirect()->back();
    }


    function business()
    {
        return redirect('/');
       /* $page_name="Business";
        $page_title="Eduaid | Business";
        return view('admin.report.business','page_name','page_title');*/
    }

    function business_email(Request $request)
    {
        $user_email=$request->get('email');
        $data['user_email']=$user_email;
        $name=$request->get('name');
        $data['name']=$name;
        $phone=$request->get('phone');
        $data['phone']=$phone;
        $file = $request->file('file');

        $file_name = $this->upload_file($request,$file,'file');

        $sent= \Mail::send('emails.migration', $data, function($message) use($user_email,$file_name ){
            $message->from('business@eduaid.net', 'Eduaid Business Migration');
            $message->to('business@eduaid.net');
            $message->to('haque.reazul@eduaid.net')->subject('Eduaid Business Migration user email.')->bcc('shamim@revinr.com')->bcc('helaldu@gmail.com');
            if($file_name != 'error'){
                $message->attach("assets/upload/".$file_name);
            }
        });

        $request->session()->flash('success','Thank you for contacting with us .');
        return redirect()->back();
    }
    public function test1(){
        $data['country'] = WebCountry::all();
        return view('test1',$data);
    }

    public function post_to_revinr(Request $request){

        $aus_country = $request->aus_country;
        $aus_name = $request->aus_name;
        $aus_day = $request->aus_day;
        $aus_month = $request->aus_month;
        $aus_year = $request->aus_year;
        $aus_email = $request->aus_email;
        $aus_mob = $request->aus_mob;
        $aus_age_range = $request->aus_age_range;
        $aus_occupation = $request->aus_occupation;
        //$aus_file = $request->aus_file;   //file
        $file = $request->file('aus_file');
        $aus_eng_lan = $request->aus_eng_lan;
        $aus_skill = $request->aus_skill;
        $aus_qualification = $request->aus_qualification;
        $aus_aus_skill = $request->aus_aus_skill;
        $aus_study = $request->aus_study;
        $aus_area = $request->aus_area;
        $aus_prof_year = $request->aus_prof_year;

        $point = $aus_age_range+$aus_eng_lan+$aus_skill+$aus_qualification+$aus_aus_skill+$aus_study+$aus_area+$aus_prof_year+20;
        $mod=$point%5;

        if($mod>0){
            $point=$point-$mod;
        }

        if($point >= 65)
        {
            $data['result'] = "Congratulations you are eligible for skilled migration. One of our counsellors will contact you soon.";
            $result_mail = "Eligible";
        }
        else
        {
            $data['result'] = "Sorry it seems like you are not eligible at this moment. One of our counsellors will contact you soon to give you guideline.";
            $result_mail = "Not Eligible";
        }


        //echo $file_name;
        $data['aus_eng_lan']=$aus_eng_lan;
        $data['email'] = $aus_email;
        $data['name'] = $aus_name;
        $data['mob'] = $aus_mob;
        $data['bday'] = "$aus_day-$aus_month-$aus_year";
        $data['age_range'] = $aus_age_range;
        $data['occupation'] = $aus_occupation;
        $data['qualification'] = $aus_qualification;
        $data['skill'] = $aus_skill;
        $data['aus_skill'] = $aus_aus_skill;
        $data['study'] = $aus_study;
        $data['area'] = $aus_area;
        $data['prof_year'] = $aus_prof_year;
        $country=WebCountry::find($aus_country);
        $data['country'] =$country?$country->name:'';
        $data['file_name'] = $file_name;
        $data['status'] = $result_mail;
        $data['point']=$point ;
    }


}
