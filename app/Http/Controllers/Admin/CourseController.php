<?php

namespace App\Http\Controllers\Admin;

use DB;
use Auth;
use App\Http\Controllers\Controller;
use App\Model\Course;
use App\Model\Course_group;
use App\Model\Program_type;
use App\Model\University;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $courses        =   Course::with(['program_type','course_group','uni'])->orderBy('id','desc')->get(); 
        $page_name      =   "Courses";
        $page_title     =   "Revinr CRM || Courses";
        return view('admin.course.index',compact('courses','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $program_types      =    Program_type::all();
        $course_groups      =    Course_group::where('status',1)->get();
        $universities       =    University::where('status',1)->get();
        $page_name          =   "Course Create";
        $page_title         =   "Revinr CRM || Course Create";
        return view('admin.course.create',compact('page_name','page_title','program_types','course_groups','universities'));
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
                'name' => 'required',
                'program_type_id' => 'required',
                'course_group_id' => 'required',
                'university_id' => 'required',
                'duration' => 'required',
                'requirement' => 'required',
                'credit' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'program_type_id.required' => 'Program Type is Required !',
                'course_group_id.required' => 'Course Group is Required !',
                'university_id.required' => 'University is Required !',
                'duration.required' => 'Duration is Required !',
                'requirement.required' => 'Requirement is Required !',
                'credit.required' => 'Credit is Required !',
            ]
        );
        $course                       =   new Course;
        $course->name                 =   $request->name;
        $course->program_type_id      =   $request->program_type_id;
        $course->university_id        =   $request->university_id;
        $course->course_group_id      =   $request->course_group_id;
        $course->duration             =   $request->duration;
        $course->requirement          =   $request->requirement;
        $course->credit               =   $request->credit;
        $course->status               =   0;
        $course->created_at           =   date('Y-m-d h:i:s',time());
        $course->save();
        return redirect()->action('Admin\CourseController@index')->with('success','Course created successfully');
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
        $course             =    Course::find($id);
        $program_types      =    Program_type::all();
        $course_groups      =    Course_group::where('status',1)->get();
        $universities       =    University::where('status',1)->get();
        $page_name          =   "Course Create";
        $page_title         =   "Revinr CRM || Course Create";
        return view('admin.course.edit',compact('page_name','page_title','program_types','course_groups','universities','course'));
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
        $this->validate($request, 
            [
                'name' => 'required',
                'program_type_id' => 'required',
                'course_group_id' => 'required',
                'university_id' => 'required',
                'duration' => 'required',
                'requirement' => 'required',
                'credit' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'program_type_id.required' => 'Program Type is Required !',
                'course_group_id.required' => 'Course Group is Required !',
                'university_id.required' => 'University is Required !',
                'duration.required' => 'Duration is Required !',
                'requirement.required' => 'Requirement is Required !',
                'credit.required' => 'Credit is Required !',
            ]
        );
        $course                       =   Course::find($id);
        $course->name                 =   $request->name;
        $course->program_type_id      =   $request->program_type_id;
        $course->university_id        =   $request->university_id;
        $course->course_group_id      =   $request->course_group_id;
        $course->duration             =   $request->duration;
        $course->requirement          =   $request->requirement;
        $course->credit               =   $request->credit;
        $course->updated_at           =   date('Y-m-d h:i:s',time());
        $course->save();
        return redirect()->action('Admin\CourseController@index')->with('success','Course Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $course = Course::find($id);
        $course->delete();
        return redirect()->route('course_list')->with('success','Course deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('courses')->where('id',$id)->update(array($field_name=>$value));
    }
}
