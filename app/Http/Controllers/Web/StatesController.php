<?php

namespace App\Http\Controllers\Web;


use App\Model\WebCountry;
use App\Model\WebState;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StatesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "States";
        $page_title     =   "Revinr WEB || States";
        $webstate = WebState::orderBy('created_at', 'desc')->get();
        return view('admin.web.states.index',compact('page_name','page_title', 'webstate'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "States Create";
        $page_title     =   "Revinr WEB || States Create";

        $webcountry = WebCountry::orderBy('id', 'desc')->get();

        return view('admin.web.states.create',compact('page_name','page_title', 'webcountry'));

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

        //    create listing


        $webstate = new WebState;

        $webstate->name = $request->input('name');
        $webstate->country_id = $request->input('country_id');




        $webstate->save();


        return redirect()->action('Web\StatesController@index')->with('success','Successfully Updated!');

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

        $page_name      =   "Country Update";
        $page_title     =   "Revinr WEB || Country Update";

        $webcountry = WebCountry::orderBy('id', 'desc')->get();


        $webstate = WebState::find($id);


        return view('admin.web.states.edit',compact('page_name','page_title', 'webstate', 'webcountry'));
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
        $webstate = WebState::find($id);
        $webstate->name = $request->input('name');
        $webstate->country_id = $request->input('country_id');
        $webstate->update();
        return redirect()->action('Web\StatesController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {


        $webstate= WebState::find($id);

        $webstate->delete();

        return redirect()->action('Web\StatesController@index')->with('success','Successfully Deleted!');






    }
}
