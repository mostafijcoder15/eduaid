<?php

namespace App\Http\Controllers\Web;
use App\Model\WebAbout_us;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "about";
        $page_title     =   "Revinr WEB || about";

        $about = WebAbout_us::where('id', 2)->orderBy('id', 'desc')->get();
        return view('admin.web.about.index',compact('page_name','page_title','about'));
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

        $page_name      =   "About Update";
        $page_title     =   "Revinr WEB || About";
        $about = WebAbout_us::find($id);
        return view('admin.web.about.edit',compact('page_name','page_title','about'));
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
        $about = WebAbout_us::find($id);

        $about->title = $request->input('title');
        $about->tab_1 = $request->input('tab_1');
        $about->tab_2 = $request->input('tab_2');
        $about->tab_3 = $request->input('tab_3');
        $about->video_txt = $request->input('video_txt');
        $about->video_url = $request->input('video_url');
        $about->about_us = $request->input('about_us');

        if($request->tab_img !=''){
            $destinationPath =   public_path('/site/img/about');
            $file = $request->tab_img;
            $ext = $request->tab_img->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $about->tab_img = $fileName;
        }
        $about->update();
        return redirect()->action('Web\AboutController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $about= WebAbout_us::find($id);

        $about->delete();

        return redirect()->action('Web\aboutController@index')->with('success','Successfully Deleted!');
    }
}
