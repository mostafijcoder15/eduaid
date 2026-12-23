<?php

namespace App\Http\Controllers\Site;
use App\Model\WebNews;
use App\Model\WebTestimonial;
use App\Model\WebFaq;
use App\Model\WebCountry;
use App\Model\Occupation;
use App\Model\WebProgram_type;
use App\Model\WebCourse_group;
use App\Model\WebAbout_us;
use App\Model\WebVisa_list;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MenuController extends Controller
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
        $news = WebNews::orderBy('created_at', 'desc')->get();
        $testimonials = WebTestimonial::orderBy('created_at', 'desc')->take(5)->get();
        $countries = WebCountry::orderBy('name', 'desc')->get();
        $occupations = Occupation::orderBy('name', 'desc')->get();
        $program_types = WebProgram_type::orderBy('name', 'desc')->get();
        $course_groups = WebCourse_group::orderBy('name', 'desc')->get();
        $webvisalist = WebVisa_list::orderBy('name', 'desc')->get();
        return view('site.layout',compact('page_name','page_title', 'news','testimonials','countries','occupations','program_types','course_groups', 'webvisalist'));
    }
    // page about
    public function about()
    {
        //
        $page_name="About Us";
        $page_title="Eduaid || About Us";
        

        $about_us = WebAbout_us::where('id', 2)->orderBy('id', 'desc')->get();
        return view('site.about',compact('page_name','page_title', 'about_us'));
    }
    // page news
    public function news()
    {
        //
        $page_name      =   "News";
        $page_title     =   "Eduaid || News";
        $webnews= WebNews::orderBy('created_at', 'desc')->get();
        return view('site.news',compact('page_name','page_title', 'webnews'));
       // return view('site.news');
    }
    public function sidebar1()
    {
        //sidebar news
        $sidenews = WebNews::orderBy('created_at', 'desc')->take(10)->get();
        return view('site.sidebar.sidebar1',compact('sidenews'));
    }
    // news details
    public function news_details($id)
    {
        $webnews = WebNews::find($id);

        return view('site.news-details',compact('webnews'));
       // return view('site.news-details');
    }
    // page contact
    public function contact()
    {
        // contact
        return view('site.contact');
    }
    public function find_university()
    {
        // find university
        return view('site.find_university');
    }
    public function online_assesment()
    {
        // assesment
        return view('site.online_assesment');
    }
    // service parent
    public function services()
    {
        //
        return view('site.services');
    }
    // service parent
    public function service_parent()
    {
        //
        return view('site.service_parent');
    }
    // service details
    public function service_details()
    {
        //
        return view('site.service-details');
    } 
    // TESTIMONIALS
    public function testimonials()
    {
        //
        $page_name="testimonials";
        $page_title="eduaid || testimonials";
       // return view('site.testimonials');
        $testimonials = WebTestimonial::orderBy('created_at', 'desc')->get();
        return view('site.testimonials',compact('page_name','page_title','testimonials'));
    }
    // faq
    public function faq()
    {
        //
        //return view('site.faq');
        $faqs = WebFaq::orderBy('created_at', 'desc')->get();
        return view('site.faq',compact('faqs'));
    } 
    // faq
    public function forum()
    {
        //
        return view('site.forum');
    }
   
}
