<?php

namespace App\Http\Controllers\Web;
use App\Model\WebGeneralSettings;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GeneralController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "General Settings";
        $page_title     =   "Revinr WEB || General Settings";

        $general = WebGeneralSettings::where('id', 1)->orderBy('id', 'desc')->get();
        return view('admin.web.general.index',compact('page_name','page_title','general'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response


   
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)


    {

        $page_name      =   "General Settings";
        $page_title     =   "Revinr WEB || General Settings";
        $general = WebGeneralSettings::find($id);
        return view('admin.web.general.edit',compact('page_name','page_title','general'));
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
        $general = WebGeneralSettings::find($id);

        $general->slider_text = $request->input('slider_text');
        $general->facebook = $request->input('facebook');
        $general->twitter = $request->input('twitter');
        $general->google_plus = $request->input('google_plus');
        $general->linkedin = $request->input('linkedin');
        $general->youtube = $request->input('youtube');



        if($request->slider_image !=''){
            $destinationPath =   public_path('/site/img/general');
            $file = $request->slider_image;
            $ext = $request->slider_image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $general->slider_image = $fileName;
        }
        if($request->logo !=''){
            $destinationPath =   public_path('/site/img/general');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $general->logo = $fileName;
        }
        $general->update();
        return redirect()->action('Web\GeneralController@index')->with('success','Successfully Updated!');
    }

}
