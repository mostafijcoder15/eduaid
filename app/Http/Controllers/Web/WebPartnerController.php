<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\WebPartner;

class WebPartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name      =   "Web Partner ";
        $page_title     =   "eduaid WEB || Partners";
        $web_partners = WebPartner::orderBy('id', 'DESC')->paginate(10);
        
        return view('admin.web.web_partner.index',compact('page_name','page_title', 'web_partners'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $page_name      =   "Web Partner ";
        $page_title     =   "eduaid WEB || Partners";
        $web_partner=WebPartner::find($id);
        if($web_partner){
            return view('admin.web.web_partner.view',compact('web_partner','page_name','page_title'));
        }
       else{
        return view('errors.404');
       }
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
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id){
        WebPartner::find($id)->delete();
        return redirect()->action('Web\WebPartnerController@index')->with('success','Successfully Deleted!');
    }

    public function status(Request $request,$id){
        $web_partner=WebPartner::find($id);
        if(isset($request->status)){
            $web_partner->status=1;
            $web_partner->save();
            return redirect()->back()->with('success','Status Activate Successfully !');
        }
        else{
             $web_partner->status=0;
             $web_partner->save();
             return redirect()->back()->with('success','Status Deactivate Successfully !');
        }
    }
}
