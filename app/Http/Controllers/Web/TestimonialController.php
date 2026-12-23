<?php

namespace App\Http\Controllers\Web;
use App\Model\WebTestimonial;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name      =   "Testimonial";
        $page_title     =   "eduaid WEB || Testimonial";
        $testimonials = WebTestimonial::orderBy('created_at', 'desc')->get();
        return view('admin.web.testimonial.index',compact('page_name','page_title', 'testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
         $page_name      =   "Add New Testimonial";
        $page_title     =   "Revinr WEB || Add New Testimonial";

        $testimonials = WebTestimonial::orderBy('created_at', 'desc')->get();
        return view('admin.web.testimonial.create',compact('page_name','page_title','testimonials'));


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
        //return('Store Testimonial');
        $page_name      =   "Add New Testimonial";
        $page_title     =   "Revinr WEB || Store Testimonial";

         $request->validate([
            'quoter_name' => 'required',
            'quote' => 'required'
        ]);
        $testimonials = new WebTestimonial; 

        $testimonials->quoter_name = $request->input('quoter_name');
        $testimonials->designation = $request->input('designation');
        $testimonials->address = $request->input('address');
        $testimonials->work_experience = $request->input('work_experience');
        $testimonials->academic_qualification = $request->input('academic_qualification');
        $testimonials->quote = $request->input('quote');
        $testimonials->excerpt = $request->input('excerpt');
        // image upload
        if($request->image !=''){
            $destinationPath =   public_path('/site/img/testimonial');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $testimonials->image = $fileName;
        }
        $testimonials->save();
        return redirect()->action('Web\TestimonialController@index')->with('success','Successfully Updated!');


   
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
        $page_name      =   "Testimonail Edit";
        $page_title     =   "Revinr WEB || University Semister Update";
        $program_types = WebTestimonial::orderBy('created_at', 'desc')->get();
        $testimonials = WebTestimonial::find($id);
        return view('admin.web.testimonial.edit',compact('page_name','page_title','countries', 'testimonials'));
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
        $page_name      =   "Testimonial Update";
        $page_title     =   "Revinr WEB || Testimonia Update";
        //return view('admin.web.testimonial.edit',compact('page_name','page_title'));
        $testimonials = WebTestimonial::orderBy('created_at', 'desc')->get();
        $testimonials = WebTestimonial::find($id);

        $testimonials->quoter_name = $request->input('quoter_name');
        $testimonials->designation = $request->input('designation');
        $testimonials->address = $request->input('address');
        $testimonials->work_experience = $request->input('work_experience');
        $testimonials->academic_qualification = $request->input('academic_qualification');
        $testimonials->quote = $request->input('quote');
        $testimonials->excerpt = $request->input('excerpt');
        // image upload
        if($request->image !=''){
            $destinationPath =   public_path('/site/img/testimonial');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $testimonials->image = $fileName;
        }

        $testimonials->update();
        return redirect()->action('Web\TestimonialController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $testimonials = WebTestimonial::orderBy('created_at', 'desc')->get();
        $testimonials= WebTestimonial::find($id);
        $testimonials->delete();
        return redirect()->action('Web\TestimonialController@index')->with('success','Successfully Deleted!');
    }
}
