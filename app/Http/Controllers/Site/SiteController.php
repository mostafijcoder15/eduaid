<?php

namespace App\Http\Controllers\Site;
use App\Model\WebCase_study;
use App\Model\WebCaseVisa;
use App\Model\WebKnowledge;
use App\Model\WebKnowledgeVisa;
use App\Model\WebNews;
use App\Model\WebBlog;
use App\Model\WebOccupation;
use App\Model\WebRelatedVisa;
use App\Model\WebSpecialVisa;
use App\Model\WebTestimonial;
use App\Model\WebFaq;
use App\Model\WebCountry;
use App\Model\Occupation;
use App\Model\WebProgram_type;
use App\Model\WebCourse_group;
use App\Model\WebCourse;
use App\Model\WebUniversity;
use App\Model\WebAbout_us;
use App\Model\WebTeam;
use App\Model\WebVisa_list;
use App\Expert;
use App\Model\AgentQuestion;
use App\Model\WebState;
use App\Model\WebStateOccupation;
use App\Model\WebPage_seo;
use App\Model\WebPackage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Sitemap\SitemapGenerator;
use App\Model\WebGallery;
use App\Model\PreRegister;
use App\Model\WebSlider;
use App\Model\Nletter;
use App\Model\NletterDetail;
use App\Model\Subscribe;
use App\Model\Lead;
use App\Model\Lead_service;
use App\ContactMessage;
use App\WebPartner;
use App\User;

use Mail;
use Auth;
use Session;
use Illuminate\Support\Str;
use DB;

class SiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // homepage
    public function index()
    {
        //
        //return view('site.index');
        $page_name="Home";
        $page_title="Eduaid || Home";
        $news = WebNews::orderBy('updated_at', 'desc')->take(10)->get();
        $testimonials = WebTestimonial::orderBy('id', 'desc')->take(5)->get();
        $countries = WebCountry::orderBy('name', 'asc')->get();
        $web_countries = WebCountry::where('id',16)->where('status',1)->orderBy('name', 'asc')->get();
        $occupations = WebOccupation::orderBy('title', 'asc')->get();
        $program_types = WebProgram_type::orderBy('id', 'asc')->get();
        $course_groups = WebCourse_group::orderBy('name', 'asc')->get();
        $seo = WebPage_seo::where('id', 1)->orderBy('id', 'desc')->get();
        $au_parent_visa = WebVisa_list::where('parent_id', 0)->where('country_id',16)->orderBy('id', 'asc')->get();
        $ca_parent_visa = WebVisa_list::where('parent_id', 0)->where('country_id',2)->orderBy('id', 'asc')->get();
        $web_sliders = WebSlider::where('status', true)->orderBy('serial', 'asc')->get();

        //$a_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 16)->orderBy('id', 'asc')->get();
        $a_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('menushow',1)->orderBy('id', 'asc')->get();
        //$c_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 2)->orderBy('id', 'asc')->get();
        
        return view('site.index',compact('page_name','page_title', 'news','testimonials','countries','web_countries','occupations','program_types','course_groups','seo','au_parent_visa','ca_parent_visa','web_sliders','a_parent_visa_list'));
    }
    
    public function mobile_index(){
        $page_name="Home";
        $page_title="Eduaid || Home";
        $news = WebNews::orderBy('updated_at', 'desc')->take(10)->get();
        $testimonials = WebTestimonial::orderBy('id', 'desc')->take(5)->get();
        $countries = WebCountry::orderBy('name', 'asc')->get();
        $web_countries = WebCountry::where('id',16)->where('status',1)->orderBy('name', 'asc')->get();
        $occupations = WebOccupation::orderBy('title', 'asc')->get();
        $program_types = WebProgram_type::orderBy('id', 'asc')->get();
        $course_groups = WebCourse_group::orderBy('name', 'asc')->get();
        $seo = WebPage_seo::where('id', 1)->orderBy('id', 'desc')->get();
        $au_parent_visa = WebVisa_list::where('parent_id', 0)->where('country_id',16)->orderBy('id', 'asc')->get();
        $ca_parent_visa = WebVisa_list::where('parent_id', 0)->where('country_id',2)->orderBy('id', 'asc')->get();
        $web_sliders = WebSlider::where('status', true)->orderBy('id', 'asc')->get();

        $a_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 16)->orderBy('id', 'asc')->get();
        $c_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 2)->orderBy('id', 'asc')->get();
        return view('site.mobile_version.index',compact('page_name','page_title', 'news','testimonials','countries','web_countries','occupations','program_types','course_groups','seo','au_parent_visa','ca_parent_visa','web_sliders','a_parent_visa_list','c_parent_visa_list'));
    }

    // page about
    public function about()
    {
        //
        $page_name="About Us";
        $page_title="Eduaid || About Us";


        $about_us = WebAbout_us::where('id', 2)->orderBy('id', 'desc')->get();
        $teams = WebTeam::orderBy('id', 'desc')->get();
        // meta keyword and description
        $seo = WebPage_seo::where('id', 2)->orderBy('id', 'desc')->get();

        $visa_list = WebVisa_list::where('parent_id', 0)->orderBy('id', 'asc')->get();
        $a_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 16)->orderBy('id', 'asc')->get();
        $c_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 2)->orderBy('id', 'asc')->get();

        return view('site.about',compact('page_name','page_title', 'about_us','teams','visa_list','seo','a_parent_visa_list','c_parent_visa_list'));
    }
    
    public function privacy_policy()
    {
        //
        $page_name="Privacy Policy";
        $page_title="Eduaid || Privacy Policy";


        $about_us = WebAbout_us::where('id', 2)->orderBy('id', 'desc')->get();
        $teams = WebTeam::orderBy('id', 'desc')->get();
        // meta keyword and description
        $seo = WebPage_seo::where('id', 2)->orderBy('id', 'desc')->get();

        $visa_list = WebVisa_list::where('parent_id', 0)->orderBy('id', 'asc')->get();
        $a_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 16)->orderBy('id', 'asc')->get();
        $c_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 2)->orderBy('id', 'asc')->get();

        return view('site.privacy_policy',compact('page_name','page_title', 'about_us','teams','visa_list','seo','a_parent_visa_list','c_parent_visa_list'));
    }
    
    
    public function video_gallery()
    {
        $seo = WebPage_seo::where('id', 10)->orderBy('id', 'desc')->first();
        $page_name="Video Gallery";
        $page_title="Eduaid || Video Gallery";
        $galleries=WebGallery::where('status',1)->OrderBy('serial','ASC')->paginate(50);
     
        return view('site.video_gallery',compact('page_name','page_title', 'galleries','seo'));
    }
    // registration
    public function registration()
    {
        $seo = WebPage_seo::where('id', 12)->orderBy('id', 'desc')->first();
        $page_name="Registration";
        $page_title="Eduaid || Registration";
        $countries = WebCountry::orderBy('name', 'asc')->get();
        $occupations    =       WebOccupation::where('status',1)->get();
        return view('site.pre_registration',compact('page_name','page_title','countries','seo','occupations'));
    }
    public function registration_store(Request $request)
    {
        if($request->action == 'businessMigrate')
        {    
            $request->validate([
                'name1' => 'required|max:190',
                'number1' => 'required|max:190',
                //'g-recaptcha-response' => 'required|captcha',
                //'email' => 'required|max:190',
                //'pref_country' => 'required|max:190',
                //'file' => 'required|max:190',
               // 'msg' => 'required|max:1000',
    
            ],[
                'name1.required' => 'The name field is required',
                'number1.required' => 'The number field is required',
            ]);
            

            if(isset($request->email1) && !empty($request->email1)){
                $request->validate([
                    'email1' => 'required|max:190|',
                ],[
                    'email1.required' => 'The email field is required'
                ]);
            }

            if(isset($request->msg1) && !empty($request->msg1)){
                $request->validate([
                    'msg1' => 'required|max:1000',
                ],[
                    'msg1.required' => 'The message field is required'
                ]);
            }
            
            // if($request->bsg_hiddenRecaptcha ==1){
                
            //      $request->validate([
            //         'g-recaptcha-response' => 'required|captcha',
            //     ],[
            //         'g-recaptcha-response.required' => 'Please verify that you are not a robot.'
            //     ]);
            // }
 
            
            $request->name = $request->name1;
            $request->number = $request->number1;
            $request->email = $request->email1;
            $request->msg = $request->msg1;
            $pref_service = implode(', ', $request->pref_service_business);
            $service_id =4;
        }else{
 

            $request->validate([
                'name2' => 'required|max:190',
                'number2' => 'required|max:190',
                //'g-recaptcha-response' => 'required|captcha',
                //'email' => 'required|max:190',
                //'pref_country' => 'required|max:190',
                //'file' => 'required|max:190',
               // 'msg' => 'required|max:1000',
    
            ],[
                'name2.required' => 'The name field is required',
                'number2.required' => 'The number field is required',
            ]);
            

            if(isset($request->email2) && !empty($request->email2)){
                $request->validate([
                    'email2' => 'required|max:190|',
                ],[
                    'email2.required' => 'The email field is required'
                ]);
            }

            if(isset($request->msg2) && !empty($request->msg2)){
                $request->validate([
                    'msg2' => 'required|max:1000',
                ],[
                    'msg2.required' => 'The message field is required'
                ]);
            }
            
            // if($request->skl_hiddenRecaptcha ==2){
            //      $request->validate([
            //         'g-recaptcha-response' => 'required|captcha',
            //     ],[
            //         'g-recaptcha-response.required' => 'Please verify that you are not a robot.'
            //     ]);
            // }

            
            
            $request->name = $request->name2;
            $request->number = $request->number2;
            $request->email = $request->email2;
            $request->msg = $request->msg2;
            $pref_service = implode(', ', $request->pref_service_skill);
            $service_id =3;
        }
        
        $pre_register=new PreRegister;
        $pre_register->name=$request->name;
        $pre_register->contact=$request->number;
        $pre_register->pref_service=$pref_service;

        $pre_register->age_range=$request->age_range;
        $pre_register->education=$request->education;
        $pre_register->english=$request->english;
        $pre_register->experience=$request->experience;
        $pre_register->city=$request->city;
        $pre_register->email=$request->email;
       
        $pre_register->status=1;
        

        if($request->attached_file !=''){
            $this->validate(request(),[ 
                'attached_file.*' => 'required|mimes:jpeg,bmp,png,pdf,doc,docx|size:5120',
            ]);
            
            $destinationPath =   public_path('/site/pre-register-attached');
            $file = $request->attached_file;
            $ext = $request->attached_file->getClientOriginalExtension();
            $fileName = date('Y_m_d_H_i').'_'.rand(100,10000).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $pre_register->file = $fileName;
        }
        $pre_register->message=$request->msg;
        $pre_register->save();
        
        //return redirect()->back()->with('success','Thank you for your interest. One of our team members will get back to you soon!');
        // new code
        
        $data['name'] = $pre_register->name;
        $data['email'] = $pre_register->email;
        $data['contact'] = $pre_register->contact;
        $data['pref_service'] = $pre_register->pref_service;
        $data['msg'] = $pre_register->message;
        $data['file'] = $request->attached_file;

        $subject = 'Registration';
        $from = 'immigration@eduaid.net';
        $to = 'info@eduaid.net';
        $to2 = 'haque.reazul@eduaid.net';
        $file= $request->attached_file;

        Mail::send('site.email_template.pre_register', $data, function ($message) use ($subject, $to,$to2, $from,$file) {
            $message->from($from);
            $message->to($to)->subject($subject);
            $message->to($to2)->subject($subject);
        });

       
        if( count(Mail::failures()) > 0 ){
            $msg = "Mail not sent. Try again ..";
            $data['result'] = "";
        }else{
            $msg = "Mail sent successfully!";
            $data['result'] = "Thank you for your interest. One of our team members will get back to you soon!";
        }


        // Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = $pre_register->name;
        $lead->email= $pre_register->email;
        $lead->phone= $pre_register->contact;
        $lead->city= $pre_register->city;
        $lead->age_range= $pre_register->age_range;
        $lead->highest_edu= $pre_register->education;
        $lead->prof_level= $pre_register->english ?? 0;
        $lead->job_exp= $pre_register->experience;
        $lead->lead_url= $request->lead_url;
        // $lead->occupation= $request->occupation;
        $lead->company= $request->company;
        $lead->designation= $request->designation;
        $lead->country              =   21;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($pre_register->name, '-');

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
        
        //Notification 
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotify = User::whereIn('id',$admin_role_user_id)->get();  

        if(count($userToNotify)>0){ 
            foreach ($userToNotify as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($lead,"Registered"));
            } 
             
        }

        $lead_service               =   new Lead_service;
        $lead_service->lead_id      =   $lead->id;
        $lead_service->service_id   =   $service_id;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();
        
        return view('site.result',$data)->with('msg',$msg);
        
    
    }
    //---------------------------------------------------------------------------------------------------
    public function became_a_partner()
    {
        $seo = WebPage_seo::where('id', 10)->orderBy('id', 'desc')->first();
        $page_name="Became A Partner";
        $page_title="Eduaid || Became A Partner";
        $countries = WebCountry::orderBy('name', 'asc')->get();
        return view('site.became_affiliate',compact('page_name','page_title','countries','seo'));
    }
    public function became_a_partner_store(Request $request)
    {
        $data['company_name'] = $request->company_name;
        $data['email'] = $request->email;
        $data['number'] = $request->number;
        $data['country'] = $request->country;
        $data['offer_our_services'] = $request->offer_our_services;

        

        $subject = 'Expression of interest';
        $from = 'immigration@eduaid.net';
        $to = 'info@eduaid.net';
        $to2 = 'haque.reazul@eduaid.net';
        Mail::send('site.email_template.home_partner', $data, function ($message) use ($subject, $to,$to2, $from) {
            $message->from($from);
            $message->to($to)->subject($subject);
            $message->to($to2)->subject($subject);
        });

       
        if( count(Mail::failures()) > 0 ){
            $msg = "Mail not sent. Try again ..";
            $data['result'] = "";
        }else{
            $msg = "Mail sent successfully!";
            $data['result'] = "Thank you for your interest. One of our team members will get back to you soon!";
        }

        // save to database
         $request->validate([
            'name' => 'required',
            'company_name' => 'required',
            'email' => 'required|unique:web_partners',
            'number' => 'required',
            'country' => 'required',
            'offer_our_services' => 'required',
            
        ]);

        $web_partner=new WebPartner;
        $web_partner->name=$request->name;
        $web_partner->company_name=$request->company_name;
        $web_partner->email=$request->email;
        $web_partner->contact=$request->number;
        $web_partner->country_id=$request->country;
        $web_partner->offer_our_services=$request->offer_our_services;
        $web_partner->status=1;
        
        $web_partner->save();
        
        // Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = $web_partner->name;
        $lead->email= $web_partner->email;
        $lead->phone= $web_partner->contact;  
       
        $lead->country              =  $web_partner->country_id;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($web_partner->name, '-');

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
        $lead_service->service_id   =   3;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();

        return view('site.result',$data)->with('msg',$msg);
    }
    // page news
    public function news()
    {
        $page_name      =   "News";
        $page_title     =   "Eduaid || News";
        $last_news= WebNews::orderBy('updated_at', 'desc')->take(1)->get();
        $webnews= WebNews::orderBy('created_at', 'desc')->take(100)->get();
        $recentnews= WebNews::orderBy('id', 'desc')->take(5)->get();
        $seo = WebPage_seo::where('id', 4)->orderBy('id', 'desc')->get();
        return view('site.news',compact('page_name','page_title', 'webnews','last_news','seo', 'recentnews'));
        // return view('site.news');
    }
    public function sidebar1()
    {
        //sidebar news
        $webnews = WebNews::orderBy('created_at', 'desc')->take(10)->get();
        return view('site.sidebar.news-sidebar',compact('webnews'));
    }





//    public function visa_sidebar()
//    {
//
//        $webknowledge = WebKnowledge::orderBy('created_at', 'desc')->take(10)->get();
//        return view('site.sidebar.visa-sidebar',compact('webknowledge'));
//    }


    // news details
    public function news_details($slug)
    {
        //  $webnews = WebNews::find($id);
        $webnews = WebNews::where('slug',$slug)->first();
        $sidenews=[];    
        

        if($webnews){
            $news = WebNews::where('id','!=',$webnews->id)->orderBy('id', 'desc')->take(5)->get();
            if($webnews->news_tag != null){
                $news_tags = explode(',', $webnews->news_tag);
            }else{
                $news_tags = array();
            }

            $related_news = array();
            if(count($news_tags) > 0){
                foreach ($news_tags as $value) {
                    $result = WebNews::where('id','!=',$webnews->id)->where('news_tag','like','%'.$value.'%')->orderBy('id', 'desc')->take(2)->get();
                    if($result){
                        foreach ($result as $key => $row) {
                            $related_news[] = $row;
                        }
                    }
                }
            }
            return view('site.news-details',compact('webnews', 'sidenews', 'news','news_tags','related_news'));
        }
        else{
            return redirect('/');
        }
        
    }
    
    // news_details remove number in url
    
    public function news_details_none($slug, $string=NULL)
    {
        
            return redirect('/');
    
    }


    // page news letter
    public function newsLetter()
    {
        $page_name      =   "News";
        $page_title     =   "Eduaid || Newsletter"; 
        $webNewsLetter= Nletter::where('status',1)->orderBy('created_at', 'DESC')->take(100)->get();  
        $last_news= Nletter::orderBy('id', 'desc')->take(1)->get();

        $recentNewsLetter= Nletter::orderBy('id', 'desc')->take(5)->get();
        $seo = WebPage_seo::where('id', 4)->orderBy('id', 'desc')->get();

        return view('site.news_letter',compact('page_name','page_title', 'webNewsLetter','last_news','seo', 'recentNewsLetter'));
       
    }


     // news letter details
    public function newsLetterDetails($slug)
    {
        $sidenews=[];
        $webNewsLetter = Nletter::with('news_details')->where('slug',$slug)->first(); 
        
        if($webNewsLetter){
            
            $newsLetterDetails =NletterDetail::where('nletter_id',$webNewsLetter->id)->orderBy('serial','ASC')->get(); 
            $news = Nletter::where('id','!=',$webNewsLetter->id)->orderBy('id', 'desc')->take(5)->get(); 
        
            
        }
        
        else 
        
        return redirect('/');
       
        return view('site.news_letter_details',compact('webNewsLetter', 'sidenews', 'news','newsLetterDetails')); 
    }

    public function newsLetterSubscribe(Request $request){

        $page_name      =   "Newsletter Subscribe";
        $page_title     =   "Eduaid || Newsletter Subscribe"; 

         $seo = WebPage_seo::where('id', 5)->orderBy('id', 'desc')->get();

        return view('site.newsletter_subscribe',compact('page_name','page_title','seo'));

    }




    public function blogs()
    {
        
        $page_name      =   "Blog";
        $page_title     =   "Eduaid || Blog";
        $last_blog= WebBlog::orderBy('updated_at', 'desc')->take(1)->get();
        $webBlog= WebBlog::orderBy('created_at', 'desc')->take(100)->get();
        $recentblog= WebBlog::orderBy('id', 'desc')->take(5)->get();
        $seo = WebPage_seo::where('id', 5)->orderBy('id', 'desc')->get();
        return view('site.blogs',compact('page_name','page_title', 'webBlog','last_blog','seo', 'recentblog'));
    }


    public function blog_details($slug)
    {
        $webBlog = WebBlog::where('slug',$slug)->first();
        $blogs = WebBlog::where('id','!=',$webBlog->id)->orderBy('id', 'desc')->take(5)->get();

        if($webBlog->blog_tag != null){
            $blog_tags = explode(',', $webBlog->blog_tag);
        }else{
            $blog_tags = array();
        }

        $related_blogs = array();
        if(count($blog_tags) > 0){
            foreach ($blog_tags as $value) {
                $result = WebBlog::where('id','!=',$webBlog->id)->where('blog_tag','like','%'.$value.'%')->orderBy('id', 'desc')->take(2)->get();
                if($result){
                    foreach ($result as $key => $row) {
                        $related_blogs[] = $row;
                    }
                }
            }
            array_unique($related_blogs);
        }
        //dd($related);
        return view('site.blog-details',compact('webBlog', 'blogs','blog_tags','related_blogs'));
    }

    // page contact
    
    public function contacts()
    {
        // contact
        $news=array();
        $seo = WebPage_seo::where('id', 3)->orderBy('id', 'desc')->get();
        return view('site.contact',compact('news', 'seo'));
    }
    
    public function contact()
    {
        // contact
        $news=array();
        $seo = WebPage_seo::where('id', 3)->orderBy('id', 'desc')->get();
        return view('site.contact',compact('news', 'seo'));
    }

    public function contact_msg(Request $request)
    {

        $this->validate($request, [
            'name' => 'required|max:190',
            'email' => 'required|max:190',
            'service_id' => 'required',
            'g-recaptcha-response' => 'required|captcha',
        ]); 
       

        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['mobile'] = $request->mobile;
        $data['msg'] = $request->msg;

        $file = $request->file('file');

       


        $subject = 'Contact Message';
        $from = 'immigration@eduaid.net';
        $to = 'immigration@eduaid.net';



      // cc('immigration@eduaid.net')->bcc('shamim@revinr.com')->bcc('helaldu@gmail.com');


        Mail::send('site.email_template.contact_msg', $data, function ($message) use ($subject, $to, $from, $file) {
            $message->from($from);
            $message->to($to)->subject($subject)->cc('haque.reazul@eduaid.net');

            if($file) {
                $message->attach($file->getRealPath(), array(      
                    'as' => 'Resume',      
                    'mime' => $file->getMimeType())
                );
            }
        });

        $user_mail =$request->email;

        Mail::send('site.email_template.to_user',$data, function ($message) use ($user_mail,$from) {
            $message->from($from);
            $message->to($user_mail)->subject('Thank you from eduaid');
        });


          // save to database
        $message=new ContactMessage;
        $message->name=$request->name;
        $message->email=$request->email;
        $message->phone=$request->mobile;
        $message->mesage=$request->msg;
        $message->status='pending';
        // file
        if($request->file !=''){
             $request->validate([
                'file' => 'required|mimes:jpg,png,pdf,doc,docx|max:2048',
                
            ]);
            $destinationPath =   public_path('/site/img/contact');
            $file = $request->file;
            $ext = $request->file->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $message->at_file = $fileName;
            
        } 
         
        $message->save();
        // end save to database
        $msg = "Mail sent successfully!";
        $data['result'] = "Thank you for contacting us. One of our team members will get back to you soon!";

        // Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = $request->name;
        $lead->email= $request->email;
        $lead->phone= $request->mobile;
        $lead->lead_url= $request->lead_url;
        $lead->country              =   21;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($request->name, '-');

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
        
        //Notification 
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotify = User::whereIn('id',$admin_role_user_id)->get();  

        if(count($userToNotify)>0){ 
            foreach ($userToNotify as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($lead,"Registered"));
            } 
             
        }

        $lead_service               =   new Lead_service;
        $lead_service->lead_id      =   $lead->id;
        $lead_service->service_id   =   $request->service_id;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();
 

        return view('site.result',$data)->with('msg',$msg);

       // return redirect()->back()->with('success', 'Thank you for contacting us. One of our team members will get back to you soon!');
    }
    public function find_university(Request $request)
    {
        $country = $request->country;
        $program_type = $request->program_type;
        $course_group = $request->course_group;

        $universities = array();
        $all_courses = array();
        $program_types = array();
        $course_groups = array();
        $result = array();

        if($country != null || $country != ''){
            $universities = WebUniversity::where('country_id',$country)->pluck('id')->toArray();
        }else{
            $universities = WebUniversity::pluck('id')->toArray();
        }

        if(count($universities) > 0){

            $all_courses = WebCourse::whereIn('university_id',$universities)->pluck('id')->toArray();

            if($program_type != null || $program_type != ''){
                $program_types = WebCourse::whereIn('university_id',$universities)->where('program_type_id',$program_type)->pluck('id')->toArray();
            }else{
                $program_types = $all_courses;
            }

            if($course_group != null || $course_group != ''){
                $course_groups = WebCourse::whereIn('university_id',$universities)->where('course_group_id',$course_group)->pluck('id')->toArray();
            }else{
                $course_groups = $all_courses;
            }

            $ids = array_intersect($program_types,$course_groups);

            $result = WebCourse::with(['university'])->whereIn('id',$ids)->get();
        }

        return view('site.find_university',compact('result'));
    }

    public function uni_details($slug)
    {
        $university = WebUniversity::where('slug',$slug)->first();

        return view('site.uni-details',compact('university'));
    }

    public function online_assesment()
    {
        // assesment
        return view('site.online_assesment');
    }
    // service parent
    public function services()
    {
        //visa_list
        $a_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 16)->orderBy('id', 'asc')->get();
        $c_parent_visa_list = WebVisa_list::where('parent_id', 0)->where('country_id', 2)->orderBy('id', 'asc')->get();
        $seo = WebPage_seo::find(7);
        return view('site.services',compact('a_parent_visa_list','c_parent_visa_list','seo'));
    }
    // service parent
    public function service_parent()
    {
        //
        return view('site.service_parent');
    }
    // service details
    public function service_details($slug)
    {
        
        if(empty($slug))
            return redirect('/');
        $page_name="service details";
        $page_title="eduaid || service details";
        $visaa_id=WebVisa_list::where('slug',$slug)->first();
        $occupation=Array();
        if($visaa_id){

        $webvisa = WebVisa_list::where('id',$visaa_id->id)->with(['childs','related_visa', 'web_related_visa.visatype'])->first();

        $visa= WebVisa_list::where('id',$visaa_id->id)->orderBy('id', 'desc')->take(5)->skip(1)->get();

        $casestudy= WebCaseVisa::with(['case_study'])->where('webvisa_id',$webvisa->id)->orderBy('id', 'desc')->take(3)->get();

        $webknowledge= WebKnowledgeVisa::with(['knowledge'])->where('webvisa_id',$webvisa->id)->orderBy('id', 'desc')->take(5)->get();


        $webspecialvisa = WebSpecialVisa::orderBy('id', 'asc')->take(6)->get();
        $webrelatedvisa=[];


        return view('site.service-details',compact('page_name','page_title','webvisa', 'webknowledge', 'visa', 'casestudy', 'webrelatedvisa','occupation', 'webspecialvisa'));


        }
       
       else 

        return redirect('/');
    }
    
    
    public function service_details_none($slug, $string=NULL)
    {
        return redirect('/');
    }




    // special details
    public function specialvisa_details($slug, $string=NULL)
    {
        //  $webnews = WebNews::find($id);
      

        $specialvisa = WebSpecialVisa::where('slug',$slug)->first();

        if($specialvisa){
            
        $webvisa=array();
        //$webvisa = WebVisa_list::where('slug',$slug)->with(['childs','related_visa' ])->find($id);
        $webspecialvisa = WebSpecialVisa::where('id','!=',$specialvisa->id)->orderBy('id', 'desc')->get();

        $weboccupations = WebOccupation::where('type',$specialvisa->occupation_type)->orderBy('title', 'asc')->get();

        $weboccupation = WebOccupation::orderBy('title', 'asc')->get();
        $list = array();
        $webcasevisa=array();

        foreach ($weboccupation as $key => $value) {
            array_push($list, $value->anzseo.': '.$value->title);
        }
        

        return view('site.specialvisa-details',compact('specialvisa', 'webcasevisa', 'webvisa', 'webspecialvisa','weboccupations','list'));

        }
        
        else 
            return redirect('/');
    }





    // knowledge details
    public function knowledge_details($slug)
    {
        
        if(empty($slug))
            return redirect('/');
        $knowledges = WebKnowledge::where('slug',$slug)->first();

        if($knowledges){
        $webknowledge = WebKnowledge::where('id','!=',$knowledges->id)->orderBy('id', 'desc')->take(10)->get();

        return view('site.knowledge-details',compact('knowledges', 'webknowledge'));

        }

        else {
            return redirect('/');
        }
        
    }

    public function find_occupation($item){
        $code = explode(': ', $item);

        $occupation = WebOccupation::where('anzseo',$code[0])->where('title',$code[1])->first();

        return redirect()->action('Site\SiteController@occupation_details', ['id' => $occupation->id, 'slug' => $occupation->slug]);
    }



    // occupation details
    public function occupation_details($slug)
    {
        //  $webnews = WebNews::find($id);
        $occupation = WebOccupation::where('slug',$slug)->first();
        if($occupation != null)
        {
          $weboccupation = WebOccupation::orderBy('title', 'asc')->get();
        $list = array();

        $visa_list = WebVisa_list::where('parent_id', 1)->orderBy('name', 'asc')->get();
        $states = WebState::orderBy('name','asc')->get();

        foreach ($weboccupation as $key => $value) {
            array_push($list, $value->anzseo.': '.$value->title);
        }

        $state_occupation = new WebStateOccupation;

        return view('site.occupation-details',compact('occupation', 'list','visa_list','states','state_occupation'));   
        }

        else 
            return view('errors.404');
       
    }

    public function occupation_search($item){
        $code = explode(': ', $item);
        $occupation = WebOccupation::where('anzseo',$code[0])->where('title',$code[1])->first();

        $visa_list = WebVisa_list::where('parent_id', 1)->orderBy('name', 'asc')->get();
        $states = WebState::orderBy('name','asc')->get();
        $state_occupation = new WebStateOccupation;
        return view('site.occupation-search',compact('occupation','visa_list','states','state_occupation'));
    }


    // knowledge details
    public function case_details($slug)
    {
        //  $webnews = WebNews::find($id);
        $casevisa = WebCase_study::where('slug',$slug)->first();

        $webcase = WebCase_study::where('id','!=',$casevisa->id)->orderBy('id', 'desc')->take(5)->get();
        $webcasevisa=array();


        return view('site.case-details',compact('casevisa', 'webcasevisa', 'webvisa', 'webcase'));
    }


    // TESTIMONIALS
    public function testimonials()
    {
        //
        $page_name="testimonials";
        $page_title="eduaid || testimonials";
        // return view('site.testimonials');
        $testimonials = WebTestimonial::orderBy('created_at', 'desc')->get();

        $seo = WebPage_seo::find(6);

        return view('site.testimonials',compact('page_name','page_title','testimonials','seo'));
    }
    // faq
    public function faq()
    {
        //
        //return view('site.faq');
        $seo = WebPage_seo::find(8);
        $faqs = WebFaq::orderBy('created_at', 'asc')->get();
        return view('site.faq',compact('faqs','seo'));
    }
    // faq
    public function forum()
    {
        //
        return view('site.forum');
    }


    public function agentlist()
    {


        return view('site.agent_list');
    }
    public function agent_form()
    {


        return view('site.agent-form');
    }

    public function occupation_learn_more(Request $request)
    { 
        $occupation = WebOccupation::find($request->occupation);

        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['mobile'] = $request->mobile;
        $data['occupation'] = $occupation->title;
        $data['anzseo'] = $occupation->anzseo;

        $subject = 'Need to know more about '.$occupation->title;
        $from = 'immigration@eduaid.net';
        $to = 'haque.reazul@eduaid.net';

        Mail::send('site.email_template.occupation_learn_more', $data, function ($message) use ($subject, $to, $from) {
            $message->from($from);
            $message->to($to)->subject($subject);
        });

        return redirect()->action('Site\SiteController@occupation_details', ['id' => $occupation->id, 'slug' => $occupation->slug])->with('success', 'Email Sent Successfully!');
    }

    public function free_consultation(Request $request)
    {
        // save to database
        $request->validate([
            'name' => 'required|max:190',
            'email' => 'required|max:190',
            'service_id' => 'required',
            'g-recaptcha-response' => 'required|captcha',
            
        ]);

        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['mobile'] = $request->mobile;
        $data['details'] = $request->details;

        $file = $request->file('file');

        $subject = 'Free Consultation';
        $from = 'immigration@eduaid.net';
        $to = 'haque.reazul@eduaid.net';

        Mail::send('site.email_template.consultation', $data, function ($message) use ($subject, $to, $from, $file) {
            $message->from($from);
            $message->to($to)->subject($subject);

            if($file) {
                $message->attach($file->getRealPath(), array(
                    //'as' => $file->getClientOriginalName(),      
                    'as' => 'Resume',      
                    'mime' => $file->getMimeType())
                );
            }
        });

        $user_mail =$request->email;

        Mail::send('site.email_template.to_user',$data, function ($message) use ($user_mail,$from) {
            $message->from($from);
            $message->to($user_mail)->subject('Thank you from eduaid');
        });

        // Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = $request->name;
        $lead->email= $request->email;
        $lead->phone= $request->mobile;
        $lead->lead_url= $request->lead_url;
        $lead->country              =   21;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($request->name, '-');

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
        
        //Notification 
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotify = User::whereIn('id',$admin_role_user_id)->get();  

        if(count($userToNotify)>0){ 
            foreach ($userToNotify as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($lead,"Registered"));
            } 
             
        }

        $lead_service               =   new Lead_service;
        $lead_service->lead_id      =   $lead->id;
        $lead_service->service_id   =   $request->service_id;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();


        return redirect()->back()->with('success', 'Email Sent Successfully!');
    }



    public function home_contact(Request $request)
    {
       

        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['mobile'] = $request->mobile;
        $data['country'] = $request->country;
        $data['msg'] = $request->msg;

        $file = $request->file('file');

        $subject = 'Contact Message from Homepage';
        $from = 'immigration@eduaid.net';
        $to = 'haque.reazul@eduaid.net';
        // save to database 

        $this->validate($request, [
            'name' => 'required|max:190',
            'email' => 'required|max:190',
            'service_id' => 'required',
             
        ]); 

          // save to database
        $message=new ContactMessage;
        $message->name=$request->name;
        $message->email=$request->email;
        $message->phone=$request->mobile;
        $message->mesage=$request->msg;
        $message->country_id=$request->country;
        $message->status='pending';
        // file
        if($request->file !=''){
             $request->validate([
                'file' => 'required|mimes:jpg,png,pdf,doc,docx|max:2048',
                
            ]);
            $destinationPath =   public_path('/site/img/contact');
            $file = $request->file;
            $ext = $request->file->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $message->at_file = $fileName;
            
        }
        $message->save();
        // end save to database

        Mail::send('site.email_template.home_contact', $data, function ($message) use ($subject, $to, $from, $file) {
            $message->from($from);
            $message->to($to)->subject($subject);

            if($file) {
                $message->attach($file->getRealPath(), array(      
                    'as' => 'Resume',      
                    'mime' => $file->getMimeType())
                );
            }
        });

        $user_mail =$request->email;

        Mail::send('site.email_template.to_user',$data, function ($message) use ($user_mail,$from) {
            $message->from($from);
            $message->to($user_mail)->subject('Thank you from eduaid');
        });

        if( count(Mail::failures()) > 0 ){
            $msg = "Mail not sent. Try again ..";
            $data['result'] = "";
        }else{
            $msg = "Mail sent successfully!";
            $data['result'] = "Thank you for contacting us. One of our team members will get back to you soon!";
        }

        // Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = $message->name;
        $lead->email= $message->email;
        $lead->phone= $message->phone;
        $lead->lead_url= $request->lead_url;
        $lead->country              =   $message->country_id;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($message->name, '-');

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
        
        //Notification 
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotify = User::whereIn('id',$admin_role_user_id)->get();  

        if(count($userToNotify)>0){ 
            foreach ($userToNotify as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($lead,"Registered"));
            } 
             
        }

        $lead_service               =   new Lead_service;
        $lead_service->lead_id      =   $lead->id;
        $lead_service->service_id   =   $request->service_id;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();



        return view('site.result',$data)->with('msg',$msg);
    }

    public function package($id)
    {
        $page_name      =   "Package";
        $page_title     =   "Eduaid || Package";

        $package = WebPackage::find($id);

        if($package->price == 0){
            $countries = WebCountry::orderBy('name', 'asc')->get();
            $occupations = WebOccupation::orderBy('title', 'asc')->get();
            return view('site.free_package',compact('page_name','page_title','package','countries','occupations'));
        }else{
            return view('site.paid_package',compact('page_name','page_title','package'));
        }
    }

    public function package_payment($id)
    {
        if(Auth::guard('webstudent')->check() == true){
            $student = Auth::guard('webstudent')->user();
            if($student->current_plan == $id){
                return redirect()->action('Web\WebStudentController@package')->with('successPayment','This package is currently running.');
            }else{
                Session::put('to_buy', $id);
                return redirect()->action('AddMoneyController@postPaymentWithpaypal');
            }
        }else{
            $package = WebPackage::find($id);
            Session::put('to_buy', $id);
            return view('webstudent.auth.register',compact('package'));
        }
    }


    public function ask_agent()
    {
        $page_name      =   "Ask an Agent";
        $page_title     =   "Eduaid || Ask an Agent";
          $seo = WebPage_seo::where('id', 10)->orderBy('id', 'desc')->first();
        $experts = Expert::where('status', 1)->get();
        $categories= WebVisa_list::where('parent_id','!=',0)->orderBy('name','asc')->get();

        return view('site.ask_agent',compact('page_name','page_title','experts','categories','seo'));
    }

    public function ask_agent_question(Request $request)
    {
        $page_name      =   "Ask an Agent";
        $page_title     =   "Eduaid || Ask an Agent";

        $question = new AgentQuestion;
        $question->question = $request->question;
        $question->category = $request->category;
        $question->callback = $request->callback;
        $question->paid = 0;
        $question->save();

        if($request->file){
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

        $id = $question->id;

        // Lead info save in database
        // $lead  = new Lead;
        // $lead->first_name   = $message->name;
        // $lead->email= $message->email;
        // $lead->phone= $message->phone;
        // $lead->country              =   21;
        // $lead->source_id            =   1;
        // $lead->status_id            =   1;
        // $lead->assigned_to          =   1;
        // $temp = Str::slug($message->name, '-');

        // if(!Lead::all()->where('slug',$temp)->isEmpty()){
        //     $i = 1;
        //     $newslug = $temp . '-' . $i;
        //     while(!Lead::all()->where('slug',$newslug)->isEmpty()){
        //         $i++;
        //         $newslug = $temp . '-' . $i;
        //     }
        //     $temp =  $newslug;
        // }


        // $lead->slug                 =   $temp;
        // $lead->created_by           =   1;
        // $lead->created_at           =   date('Y-m-d H:i:s',time());
        // $lead->save();

        // $lead_service               =   new Lead_service;
        // $lead_service->lead_id      =   $lead->id;
        // $lead_service->service_id   =   9;
        // $lead_service->created_by   =   1;
        // $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        // $lead_service->save();

        return view('site.question_pay',compact('page_name','page_title','id'));
    }

    public function ask_agent_question_to_pay($id)
    {
        Session::put('to_buy', 'answer');
        Session::put('question', $id);

        if(Auth::guard('webstudent')->check() == true){
            return redirect()->action('AddMoneyController@postPaymentWithpaypal');
        }else{
            return view('webstudent.auth.register');
        }
    }

    
    public function expert_details($id)
    {
        $page_name      =   "Expert Details";
        $page_title     =   "Eduaid || Expert Details";

        $expert = Expert::with(['categories'])->find($id);

        return view('site.expert-details',compact('page_name','page_title','expert'));
    }

    public function footer_widget()
    {
        return view('site.footer_widget');
    }

    // public function sitemap()
    // {
    //     $url = url('https://eduaid.net/');
    //     $path = public_path('/sitemap.xml');
    //     SitemapGenerator::create($url)->writeToFile($path);
    // }

    public function webSubscribe(Request $request){

        $this->validate($request, 
            [
                'email' => 'required', 
                // 'g-recaptcha-response' => 'required|captcha',
            ],[
                'email.required' => 'Email is Required !', 
            ]
        );

        $input = $request->all();  
        Subscribe::create($input);
         $notification =[
               'message'=>'Subscribe Successfully',
                'alert-type'=>'success'
           ];
            return redirect('/')->with($notification);

       /* try {
             
            //Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = 'From Subscriber Section';
        $lead->email= $sql->email; 
        $lead->phone= '01700000000'; 
        $lead->country              =   21;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($lead->first_name, '-');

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
        $lead_service->service_id   =   3;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();
            
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        
        
        
        if ($bug == 0) {
            $notification =[
                'message'=>'Subscribe Successfully',
                'alert-type'=>'success'
           ];
            return redirect('/')->with($notification);
        }elseif ($bug == 1062) {
            $notification =[
                'message'=>'Subscribe is Found Duplicate',
                'alert-type'=>'error'
           ];
            return redirect('/')->with($notification);
        }
        else {
             $notification =[
                'message'=>'Something Error Found !, Please try again.',
                'alert-type'=>'error'
           ];
            return redirect('/')->with($notification);
        } */

    }


    //Business Migration Registration

    public function businessMigrationRegistration()
    {
        $seo = WebPage_seo::where('id', 12)->orderBy('id', 'desc')->first();
        $page_name="Business Migration Registration";
        $page_title="Eduaid || Business Migration Registration";
        $countries = WebCountry::orderBy('name', 'asc')->get(); 
        $occupations    =       WebOccupation::where('status',1)->get(); 
        return view('site.business_migration_registration',compact('page_name','page_title','countries','seo','occupations'));
    }


    public function webinrRegistration(){
        $seo = WebPage_seo::where('id', 12)->orderBy('id', 'desc')->first();
        $page_name="Business Migration Registration";
        $page_title="Eduaid || Business Migration Registration";
        $countries = WebCountry::orderBy('name', 'asc')->get();
        return view('site.webinar_registration',compact('page_name','page_title','countries','seo'));
        
    }

    public function businessMigrationRegistrationStore(Request $request)
    {
                
        $request->validate([
            'name1' => 'required|max:190',
            'number1' => 'required|max:190',
            //'g-recaptcha-response' => 'required|captcha',
            //'email' => 'required|max:190',
            //'pref_country' => 'required|max:190',
            //'file' => 'required|max:190',
           // 'msg' => 'required|max:1000',

        ],[
            'name1.required' => 'The name field is required',
            'number1.required' => 'The number field is required',
        ]);
        

        if(isset($request->email1) && !empty($request->email1)){
            $request->validate([
                'email1' => 'required|max:190|',
            ],[
                'email1.required' => 'The email field is required'
            ]);
        }

        if(isset($request->msg1) && !empty($request->msg1)){
            $request->validate([
                'msg1' => 'required|max:1000',
            ],[
                'msg1.required' => 'The message field is required'
            ]);
        }
        
        $request->name = $request->name1;
        $request->number = $request->number1;
        $request->email = $request->email1;
        $request->msg = $request->msg1;
        
        if($request->pref_service_business){
           $pref_service = implode(', ', $request->pref_service_business); 
        }
        
        
        
        $pre_register=new PreRegister;
        $pre_register->name=$request->name;
        $pre_register->contact=$request->number;
        $pre_register->pref_service=$pref_service ?? ''; 
        $pre_register->email=$request->email; 
        $pre_register->status=1; 
         
        $pre_register->message=$request->msg;
        $pre_register->save();
         
        
        $data['name'] = $pre_register->name;
        $data['email'] = $pre_register->email;
        $data['contact'] = $pre_register->contact;
        $data['pref_service'] = $pre_register->pref_service;
        $data['msg'] = $pre_register->message; 

        $subject = 'Registration';
        $from = 'immigration@eduaid.net';
        $to = 'info@eduaid.net';
        $to2 = 'haque.reazul@eduaid.net'; 

        Mail::send('site.email_template.business_register', $data, function ($message) use ($subject, $to,$to2, $from) {
            $message->from($from);
            $message->to($to)->subject($subject);
            $message->to($to2)->subject($subject);
        });

       
        if( count(Mail::failures()) > 0 ){
            $msg = "Mail not sent. Try again ..";
            $data['result'] = "";
        }else{
            $msg = "Mail sent successfully!";
            $data['result'] = "Thank you for your interest. One of our team members will get back to you soon!";
        }

        // Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = $pre_register->name;
        $lead->email= $pre_register->email;
        $lead->phone= $pre_register->contact; 
        $lead->lead_url= $request->lead_url;
        // $lead->occupation= $request->occupation;
        $lead->company= $request->company;
        $lead->designation= $request->designation;
        $lead->country              =   21;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($pre_register->name, '-');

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
        
        //Notification 
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotify = User::whereIn('id',$admin_role_user_id)->get();  

        if(count($userToNotify)>0){ 
            foreach ($userToNotify as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($lead,"Registered"));
            } 
             
        }

        $lead_service               =   new Lead_service;
        $lead_service->lead_id      =   $lead->id;
        $lead_service->service_id   =   4;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();
        
        return view('site.result',$data)->with('msg',$msg);
        
    
    }


    //Skill Migration Registration

    public function skillMigrationRegistration()
    {
        $seo = WebPage_seo::where('id', 12)->orderBy('id', 'desc')->first();
        $page_name="Skill Migration Registration";
        $page_title="Eduaid || Skill Migration Registration";
        $countries = WebCountry::orderBy('name', 'asc')->get();
        return view('site.skill_migration_registration',compact('page_name','page_title','countries','seo'));
    }


    public function skillMigrationRegistrationStore(Request $request)
    { 
        $request->validate([
            'name2' => 'required|max:190',
            'number2' => 'required|max:190',
            'g-recaptcha-response' => 'required|captcha',
            //'email' => 'required|max:190',
            //'pref_country' => 'required|max:190',
            //'file' => 'required|max:190',
           // 'msg' => 'required|max:1000',

        ],[
            'name2.required' => 'The name field is required',
            'number2.required' => 'The number field is required',
        ]);
        

        if(isset($request->email2) && !empty($request->email2)){
            $request->validate([
                'email2' => 'required|max:190|',
            ],[
                'email2.required' => 'The email field is required'
            ]);
        }

        if(isset($request->msg2) && !empty($request->msg2)){
            $request->validate([
                'msg2' => 'required|max:1000',
            ],[
                'msg2.required' => 'The message field is required'
            ]);
        }
        
        $request->name = $request->name2;
        $request->number = $request->number2;
        $request->email = $request->email2;
        $request->msg = $request->msg2; 
        

        if($request->pref_service_skill){
         $pref_service = implode(', ', $request->pref_service_skill);   
        }
        
       
        
        $pre_register=new PreRegister;
        $pre_register->name=$request->name;
        $pre_register->contact=$request->number;
        $pre_register->pref_service=$pref_service ?? '';

        $pre_register->age_range=$request->age_range;
        $pre_register->education=$request->education;
        $pre_register->english=$request->english;
        $pre_register->experience=$request->experience;
        $pre_register->city=$request->city;
        $pre_register->email=$request->email;
       
        $pre_register->status=1;
        

        if($request->attached_file !=''){
            $this->validate(request(),[ 
                'attached_file.*' => 'required|mimes:jpeg,bmp,png,pdf,doc,docx|size:5120',
            ]);
            
            $destinationPath =   public_path('/site/pre-register-attached');
            $file = $request->attached_file;
            $ext = $request->attached_file->getClientOriginalExtension();
            $fileName = date('Y_m_d_H_i').'_'.rand(100,10000).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $pre_register->file = $fileName;
        }
        $pre_register->message=$request->msg;
        $pre_register->save();  
        
        $data['name'] = $pre_register->name;
        $data['email'] = $pre_register->email;
        $data['contact'] = $pre_register->contact;
        $data['pref_service'] = $pre_register->pref_service;
        $data['msg'] = $pre_register->message;
        $data['file'] = $request->attached_file;

        $subject = 'Registration';
        $from = 'immigration@eduaid.net';
        $to = 'info@eduaid.net';
        $to2 = 'haque.reazul@eduaid.net';
        $file= $request->attached_file;

        Mail::send('site.email_template.skill_register', $data, function ($message) use ($subject, $to,$to2, $from,$file) {
            $message->from($from);
            $message->to($to)->subject($subject);
            $message->to($to2)->subject($subject);
        });

       
        if( count(Mail::failures()) > 0 ){
            $msg = "Mail not sent. Try again ..";
            $data['result'] = "";
        }else{
            $msg = "Mail sent successfully!";
            $data['result'] = "Thank you for your interest. One of our team members will get back to you soon!";
        }

        // Lead info save in database
        $lead  = new Lead;
        $lead->first_name   = $pre_register->name;
        $lead->email= $pre_register->email;
        $lead->phone= $pre_register->contact;
        $lead->city= $pre_register->city;
        $lead->age_range= $pre_register->age_range;
        $lead->highest_edu= $pre_register->education;
        $lead->prof_level= $pre_register->english ?? 0;
        $lead->job_exp= $pre_register->experience;
        $lead->country              =   21;
        $lead->source_id            =   1;
        $lead->status_id            =   1;
        $lead->assigned_to          =   1;
        $temp = Str::slug($pre_register->name, '-');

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
        
        //Notification 
        $admin_role_user_id = DB::table('role_user')->where('role_id',5)->pluck('user_id');  
        $userToNotify = User::whereIn('id',$admin_role_user_id)->get();  

        if(count($userToNotify)>0){ 
            foreach ($userToNotify as $key => $user) {
                \Notification::send($user, new \App\Notifications\UserNotification($lead,"Registered"));
            } 
             
        }

        $lead_service               =   new Lead_service;
        $lead_service->lead_id      =   $lead->id;
        $lead_service->service_id   =   3;
        $lead_service->created_by   =   1;
        $lead_service->created_at   =   date('Y-m-d H:i:s',time());
        $lead_service->save();
        
        return view('site.result',$data)->with('msg',$msg);  
    }
    
    public function business_migration(){
        $page_name="Business Migration";
        $page_title="Eduaid || Business Migration";
        $occupations = WebOccupation::where('status',1)->get();
        return view('site.business_migration',compact('page_name','page_title','occupations'));
    }

    public function business_migration_to_canada(){
        $page_name="Business Migration to Canada";
        $page_title="Eduaid || Business Migration to Canada";
        return view('site.business_migration_to_canada',compact('page_name','page_title'));
    }

    public function business_migration_to_australia(){
        $page_name="Business Migration to Australia";
        $page_title="Eduaid ||Business Migration to Australia";
        return view('site.business_migration_to_australia',compact('page_name','page_title'));
    }
    
    
    public function immigration_event(){
        $page_name="Immigration Event";
        $page_title="Eduaid ||Business Migration to Australia";
        $seo = WebPage_seo::where('id', 13)->orderBy('id', 'desc')->first();
        return view('site.immigration_event',compact('page_name','page_title','seo'));
    }

}