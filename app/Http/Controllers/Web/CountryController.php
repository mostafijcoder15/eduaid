<?php

namespace App\Http\Controllers\Web;


use App\Model\WebCountry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
         $page_name      =   "Country";
        $page_title     =   "Revinr WEB || Country";
        $country = WebCountry::orderBy('created_at', 'desc')->get();
        return view('admin.web.country.index',compact('page_name','page_title', 'country'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Country Create";
        $page_title     =   "Revinr WEB || Country Create";
        return view('admin.web.country.create',compact('page_name','page_title'));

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


        $country = new WebCountry;

        $country->name = $request->input('name');
        $country->status = $request->input('status');




        $country->save();


        return redirect()->action('Web\CountryController@index')->with('success','Successfully Updated!');
    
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


        $country = WebCountry::find($id);


        return view('admin.web.country.edit',compact('page_name','page_title', 'country'));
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
        $country = WebCountry::find($id);
        $country->name = $request->input('name');
        $country->status = $request->input('status');
        $country->update();
        return redirect()->action('Web\CountryController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {


        $country= WebCountry::find($id);

        $country->delete();

        return redirect()->action('Web\CountryController@index')->with('success','Successfully Deleted!');






    }
}
