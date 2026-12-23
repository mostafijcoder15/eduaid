<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Course_group;
use App\Model\Program_type;
use Auth;
use DB;
use Illuminate\Http\Request;

class CourseGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $course_groups  =   Course_group::with(['program_type'])->orderBy('name','asc')->get();
        //dd($course_groups); 
        $page_name      =   "Course Groups";
        $page_title     =   "Revinr CRM || Course Groups";
        return view('admin.course_group.index',compact('course_groups','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $program_types      =    Program_type::all();
        $page_name          =   "Course Group Create";
        $page_title         =   "Revinr CRM || Course Group Create";
        return view('admin.course_group.create',compact('page_name','page_title','program_types'));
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
            ],[
                'name.required' => 'Service Name is Required !',
                'program_type_id.required' => 'Program Type is Required !',
            ]
        );
        $course_group                       =   new Course_group;
        $course_group->name                 =   $request->name;
        $course_group->program_type_id      =   $request->program_type_id;
        $course_group->status               =   0;
        $course_group->created_at           =   date('Y-m-d h:i:s',time());
        $course_group->save();
        return redirect()->action('Admin\CourseGroupController@index')->with('success','Course Group created successfully');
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
        $course_group       =    Course_group::find($id);
        $program_types      =    Program_type::all();
        $page_name          =    "Course Group Create";
        $page_title         =    "Revinr CRM || Course Group Create";
        return view('admin.course_group.edit',compact('page_name','page_title','program_types','course_group'));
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
            ],[
                'name.required' => 'Service Name is Required !',
                'program_type_id.required' => 'Program Type is Required !',
            ]
        );
        $course_group                       =   Course_group::find($id);
        $course_group->name                 =   $request->name;
        $course_group->program_type_id      =   $request->program_type_id;
        $course_group->updated_at           =   date('Y-m-d h:i:s',time());
        $course_group->save();
        return redirect()->action('Admin\CourseGroupController@index')->with('success','Course Group Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $course_group = Course_group::find($id);
        $course_group->delete();
        return redirect()->route('course_group_list')->with('success','Course Group deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('course_groups')->where('id',$id)->update(array($field_name=>$value));
    }
}
