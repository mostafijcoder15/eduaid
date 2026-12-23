<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\WebBlog;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "Blog";
        $page_title     =   "Revinr WEB || Blog";

        $webBlog = WebBlog::orderBy('created_at', 'desc')->get();
        return view('admin.web.blog.index',compact('page_name','page_title' , 'webBlog'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Create Blog";
        $page_title     =   "Revinr WEB || Create Blog";
        return view('admin.web.blog.create',compact('page_name','page_title'));
       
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


        $webBlog = new WebBlog;

        $webBlog->title = $request->input('title');
        $webBlog->meta_keyword = $request->input('meta_keyword');
        $webBlog->meta_description = $request->input('meta_description');
        $webBlog->details = $request->input('details');
        $webBlog->alt_tag = $request->input('alt_tag');
        $webBlog->blog_tag = $request->input('blog_tag');

        $webBlog->slug = Str::slug($request->get('title'));

        $webBlog->save();


        if($request->image !=''){
            $destinationPath =   public_path('/site/img/blog');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webBlog->image = $fileName;
            $webBlog->update();

        }

        return redirect()->action('Web\BlogController@index')->with('success','Successfully Updated!');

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
        $page_name      =   "Update Blog";
        $page_title     =   "Revinr WEB || Blog Update";



        $webBlog = WebBlog::find($id);
        return view('admin.web.blog.edit',compact('page_name','page_title', 'webBlog'));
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
        $webBlog = WebBlog::find($id);

        $webBlog->title = $request->input('title');
        $webBlog->meta_keyword = $request->input('meta_keyword');
        $webBlog->meta_description = $request->input('meta_description');
        $webBlog->details = $request->input('details');
        $webBlog->alt_tag = $request->input('alt_tag');
        $webBlog->slug = $request->input('slug');
        $webBlog->blog_tag = $request->input('blog_tag');



        if($request->image !=''){
            $destinationPath =   public_path('/site/img/blog');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webBlog->image = $fileName;
        }

        $webBlog->update();

        return redirect()->action('Web\BlogController@index')->with('success','Successfully Updated!');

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
        $webBlog = WebBlog::find($id);
        $webBlog->delete();
        return redirect()->action('Web\BlogController@index')->with('success','Successfully Deleted!');

    }
}
