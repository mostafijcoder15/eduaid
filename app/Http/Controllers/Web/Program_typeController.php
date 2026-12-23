<?php

namespace App\Http\Controllers\web;
use App\Model\WebProgram_type;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Program_typeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        //
        $page_name      =   "University Program Types";
        $page_title     =   "Revinr WEB || University Program Types";
        $program_types = WebProgram_type::orderBy('created_at', 'desc')->get();
        return view('admin.web.program_type.index',compact('states','page_name','page_title','program_types'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
       $page_name="Program Types";
       $page_title="Eduaid || Program Types";
        $program_types = WebProgram_type::orderBy('created_at', 'desc')->get();
        return view('admin.web.program_type.create',compact('page_name','page_title','program_types'));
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
        $request->validate([
            'program_name' => 'required'
        ]);
        $page_name      =   "University Program Type Create";
        $page_title     =   "Revinr WEB || University Program Type Create";
        $program_types = new WebProgram_type;      
        $program_types->name = $request->input('program_name');
        $program_types->save();
        return redirect()->action('Web\Program_typeController@index')->with('success','Successfully Updated!');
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
        $page_name      =   "Program Type Edit";
        $page_title     =   "Revinr WEB || Program Type Edit";      
        $program_types = WebProgram_type::orderBy('created_at', 'desc')->get();
        $program_types = WebProgram_type::find($id);
        return view('admin.web.program_type.edit',compact('page_name','page_title','program_types'));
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
        $page_name      =   "University Program Type Update";
        $page_title     =   "Revinr WEB || University Program Type Update";

        
        $program_types = WebProgram_type::find($id);
        $program_types->name = $request->input('name');

        $program_types->update();
        return redirect()->action('Web\Program_typeController@index')->with('success','Successfully Updated!');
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

        $program_types= WebProgram_type::find($id);
        $program_types->delete();
        return redirect()->action('Web\Program_typeController@index')->with('success','Successfully Deleted!');

    }
}
