<?php

namespace App\Http\Controllers\Web;
use App\Model\WebMigration_summary;
use App\Model\WebCountry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Migration_summariesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "Migration Summaries";
        $page_title     =   "Revinr WEB || Migration Summaries";
        $migration_summaries = WebMigration_summary::orderBy('created_at', 'desc')->get();
         $countries = WebCountry::orderBy('created_at', 'desc')->get();
        return view('admin.web.migration_summaries.index',compact('page_name','page_title','migration_summaries','countries'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "Create Migration Summarie";
        $page_title     =   "Revinr WEB || Create Migration Summarie";
        $migration_summaries = WebMigration_summary::orderBy('created_at', 'desc')->get();
        $countries = WebCountry::orderBy('created_at', 'desc')->get();

         return view('admin.web.migration_summaries.create',compact('page_name','page_title','migration_summaries','countries'));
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

            'country_id' => 'required',
            'migration_summary' => 'required',
            'page_title' => 'required'
        ]);
        $migration_summaries = new WebMigration_summary;      

        $migration_summaries->country_id = $request->input('country_id');
        $migration_summaries->summary = $request->input('migration_summary');
        $migration_summaries->meta_keyword = $request->input('meta_key');
        $migration_summaries->meta_description = $request->input('meta_des');
        $migration_summaries->page_title = $request->input('page_title');
        $migration_summaries->save();
        return redirect()->action('Web\Migration_summariesController@index')->with('success','Successfully Updated!');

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
        $page_name      =   "Create Migration Summarie";
        $page_title     =   "Revinr WEB || Create Migration Summarie";


        $countries = WebCountry::orderBy('created_at', 'desc')->get();

        $migration_summaries = WebMigration_summary::find($id);

        return view('admin.web.migration_summaries.edit',compact('page_name','page_title', 'university', 'migration_summaries', 'countries'));
       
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
        $migration_summaries = WebMigration_summary::find($id);

        $migration_summaries->country_id = $request->input('country_id');
        $migration_summaries->summary = $request->input('migration_summary');
        $migration_summaries->meta_keyword = $request->input('meta_key');
        $migration_summaries->meta_description = $request->input('meta_des');
        $migration_summaries->page_title = $request->input('page_title');


       $migration_summaries->update();


        return redirect()->action('Web\Migration_summariesController@index')->with('success','Successfully Updated!');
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
        $migration_summaries = WebMigration_summary::find($id);
        $migration_summaries->delete();
        return redirect()->action('Web\Migration_summariesController@index')->with('success','Successfully Deleted!');
    }
}
