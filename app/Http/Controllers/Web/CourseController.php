<?php

namespace App\Http\Controllers\web;
use App\Model\WebCourse;
use App\Model\WebCourse_group;
use App\Model\WebProgram_type;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "Course";
        $page_title     =   "Revinr WEB || Course";
        $webcourse = WebCourse::orderBy('created_at', 'desc')->get();
        return view('admin.web.courses.index',compact('page_name','page_title','webcourse'));


       
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "Course";
        $page_title     =   "Revinr WEB || Course Create";



        $webcourse = WebCourse::orderBy('created_at', 'desc')->get();
        return view('admin.web.courses.create',compact('page_name','page_title','webcourse'));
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
        $webcourse = new WebCourse;
        $webcourse->name = $request->input('name');
        $webcourse->save();
        return redirect()->action('Web\CourseController@index')->with('success','Successfully Updated!');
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
        $page_name      =   "Course";
        $page_title     =   "Revinr WEB || Course Edit";

        $webcourse = WebCourse::find($id);
        return view('admin.web.courses.edit',compact('page_name','page_title','countries', 'webcourse'));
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

        $webcourse = WebCourse::find($id);
        $webcourse->name = $request->input('name');
        $webcourse->update();
        return redirect()->action('Web\CourseController@index')->with('success','Successfully Updated!');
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
        $webcourse = WebCourse::find($id);
        $webcourse->delete();
        return redirect()->action('Web\CourseController@index')->with('success','Successfully Deleted!');
    }
}
