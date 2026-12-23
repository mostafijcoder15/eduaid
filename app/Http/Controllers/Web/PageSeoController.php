<?php

namespace App\Http\Controllers\Web;
use App\Model\WebPage_seo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageSeoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name      =   "Page Seo";
        $page_title     =   "eduaid WEB || Page Seo";
        $page_seo = WebPage_seo::orderBy('created_at', 'desc')->get();
        return view('admin.web.page_seo.index',compact('page_name','page_title', 'page_seo'));
    }

  
    
    public function edit($id)
    {
        //
        $page_name      =   "Seo Edit";
        $page_title     =   "Revinr WEB || Seo  Edit";
        $page_seo = WebPage_seo::orderBy('created_at', 'desc')->get();
        $page_seo = WebPage_seo::find($id);
        return view('admin.web.page_seo.edit',compact('page_name','page_title','page_seo'));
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
      
        $page_seo = WebPage_seo::orderBy('created_at', 'desc')->get();
        $page_seo = WebPage_seo::find($id);
        //$team->name = $request->input('name');
        $page_seo->keyword = $request->input('keyword');
        $page_seo->page_title = $request->input('page_title');
        $page_seo->description = $request->input('description');
        // image upload
        if($request->image !=''){
            $destinationPath =   public_path('/site/img/seo');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $page_seo->image = $fileName;
        }

        $page_seo->update();
        return redirect()->action('Web\PageSeoController@index')->with('success','Successfully Updated!');
    }
   
}
