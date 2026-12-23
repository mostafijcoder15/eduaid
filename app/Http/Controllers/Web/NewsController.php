<?php

namespace App\Http\Controllers\Web;

use App\Model\WebNews;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "News";
        $page_title     =   "Revinr WEB || News";

        $webnews = WebNews::orderBy('created_at', 'desc')->get();
        return view('admin.web.news.index',compact('page_name','page_title' , 'webnews'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Create News";
        $page_title     =   "Revinr WEB || Create News";
        return view('admin.web.news.create',compact('page_name','page_title'));
       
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
            'title' => 'required',

        ]);

        //    create listing


        $webnews = new WebNews;

        $webnews->title = $request->input('title');
        $webnews->meta_keyword = $request->input('meta_keyword');
        $webnews->meta_description = $request->input('meta_description');
        $webnews->news = $request->input('news');
        $webnews->alt_tag = $request->input('alt_tag');
        $webnews->news_tag = $request->input('news_tag');

        $webnews->slug = Str::slug($request->get('title'));


        $webnews->save();



        if($request->image !=''){
            $destinationPath =   public_path('/site/img/news');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webnews->image = $fileName;
            $webnews->update();

        }



        return redirect()->action('Web\NewsController@index')->with('success','Successfully Updated!');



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
        $page_name      =   "Update News";
        $page_title     =   "Revinr WEB || News Update";



        $webnews = WebNews::find($id);
        return view('admin.web.news.edit',compact('page_name','page_title', 'webnews'));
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
        $webnews = WebNews::find($id);

        $webnews->title = $request->input('title');
        $webnews->meta_keyword = $request->input('meta_keyword');
        $webnews->meta_description = $request->input('meta_description');
        $webnews->news = $request->input('news');
        $webnews->alt_tag = $request->input('alt_tag');
        $webnews->slug = $request->input('slug');
        $webnews->news_tag = $request->input('news_tag');



        if($request->image !=''){
            $destinationPath =   public_path('/site/img/news');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webnews->image = $fileName;


        }

        $webnews->update();

        return redirect()->action('Web\NewsController@index')->with('success','Successfully Updated!');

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
        $webnews = WebNews::find($id);
        $webnews->delete();
        return redirect()->action('Web\NewsController@index')->with('success','Successfully Deleted!');

    }

}
