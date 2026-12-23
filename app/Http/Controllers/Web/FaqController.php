<?php

namespace App\Http\Controllers\Web;


use App\Model\WebCountry;
use App\Model\WebFaq;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
         $page_name      =   "Faq";
        $page_title     =   "Revinr WEB || Faq";
        $webfaq = WebFaq::orderBy('created_at', 'desc')->get();
        return view('admin.web.faq.index',compact('page_name','page_title', 'webfaq'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Faq Create";
        $page_title     =   "Revinr WEB || Faq Create";
        return view('admin.web.faq.create',compact('page_name','page_title'));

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
            'title' => 'required'
        ]);

        //    create listing


        $webfaq = new WebFaq;

        $webfaq->title = $request->input('title');
        $webfaq->details = $request->input('details');




        $webfaq->save();


        return redirect()->action('Web\FaqController@index')->with('success','Successfully Updated!');
    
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

        $page_name      =   "Faq Update";
        $page_title     =   "Revinr WEB || Country Faq";


        $webfaq = WebFaq::find($id);


        return view('admin.web.faq.edit',compact('page_name','page_title', 'webfaq'));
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
        $webfaq = WebFaq::find($id);
        $webfaq->title = $request->input('title');
        $webfaq->details = $request->input('details');

        $webfaq->update();
        return redirect()->action('Web\FaqController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {


        $webfaq= WebFaq::find($id);

        $webfaq->delete();

        return redirect()->action('Web\FaqController@index')->with('success','Successfully Deleted!');






    }
}
