<?php 
namespace App\Http\Controllers\web;
use App\Model\WebSemister;
use App\Model\WebCountry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SemisterController extends Controller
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
        //return "Hello web university controller";
        $page_name      =   "Web University Semister";
        $page_title     =   "eduaid WEB || University Semister";
        $semisters = WebSemister::with(['country'])->orderBy('created_at', 'desc')->get();
        $countries = WebCountry::orderBy('created_at', 'desc')->get();
        return view('admin.web.semister.index',compact('page_name','page_title', 'semisters', 'countries'));
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "University Semister Create";
        $page_title     =   "Revinr WEB || Semister Create";
        $countries = WebCountry::orderBy('created_at', 'desc')->get();
        return view('admin.web.semister.create',compact('page_name','page_title','countries'));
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
            'name' => 'required'
        ]);
        $semister = new WebSemister;      
        $semister->title = $request->input('name');
        $semister->country_id = $request->input('country_id');
        $semister->save();
        return redirect()->action('Web\SemisterController@index')->with('success','Successfully Updated!');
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
        $page_name      =   "University Semister Update";
        $page_title     =   "Revinr WEB || University Semister Update";
        $semisters = WebSemister::find($id);
         $countries = WebCountry::orderBy('created_at', 'desc')->get();
        return view('admin.web.semister.edit',compact('page_name','page_title','countries', 'semisters'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $id = $request->id;


        $semister = WebSemister::find($id);
        $semister->title = $request->input('name');
        $semister->country_id = $request->input('country_id');
        $semister->update();
        return redirect()->action('Web\SemisterController@index')->with('success','Successfully Updated!');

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
        $semister= WebSemister::find($id);
        $semister->delete();
        return redirect()->action('Web\SemisterController@index')->with('success','Successfully Deleted!');
    }
}
