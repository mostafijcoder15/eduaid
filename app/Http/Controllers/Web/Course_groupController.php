<?php

namespace App\Http\Controllers\web;
use App\Model\WebCourse_group;
use App\Model\WebProgram_type;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Course_groupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "University Course Groups";
        $page_title     =   "Revinr WEB || University Course Groups";
        $course_groups = WebCourse_group::with(['web_program_types'])->orderBy('created_at', 'desc')->get();
        return view('admin.web.course-groups.index',compact('page_name','page_title','course_groups'));


       
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "University Course Group";
        $page_title     =   "Revinr WEB || University Course Group";



        $course_groups = WebCourse_group::orderBy('created_at', 'desc')->get();
        return view('admin.web.course-groups.create',compact('page_name','page_title','course_groups'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {



        $request->validate([
            'name' => 'required'
        ]);
        $course_groups = new WebCourse_group;     
        $course_groups->name = $request->input('name');
        //$course_groups->program_type_id = $request->input('program_type_id');
        $course_groups->save();
        return redirect()->action('Web\Course_groupController@index')->with('success','Successfully Updated!');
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
        $page_name      =   "University Course Group Edit";
        $page_title     =   "Revinr WEB || University Course Group Edit";

        $course_groups = WebCourse_group::find($id);      
        return view('admin.web.course-groups.edit',compact('page_name','page_title','countries', 'course_groups'));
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

        $course_groups = WebCourse_group::find($id);
        $course_groups->name = $request->input('name');
     //   $course_groups->program_type_id = $request->input('program_type_id');
        $course_groups->update();
        return redirect()->action('Web\Course_groupController@index')->with('success','Successfully Updated!');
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
        $course_groups= WebCourse_group::find($id);
        $course_groups->delete();
        return redirect()->action('Web\Course_groupController@index')->with('success','Successfully Deleted!');
    }
}
