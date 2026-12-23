<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\WebGallery;
class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name      =   "Manage Galleries";
        $page_title     =   "Revinr WEB || Manage Galleries";
        $galleries=WebGallery::OrderBy('serial','ACS')->get();
        return view('admin.web.galleries.index',compact('page_name','page_title','galleries'));

       
       
    }
   /* public function serial(){
        $page_name      =   "Manage Galleries";
        $page_title     =   "Revinr WEB || Manage Galleries";
        $galleries=WebGallery::OrderBy('id','DESC')->get();
        return view('admin.web.galleries.index',compact('page_name','page_title','galleries'));

       
       
    }*/
    public function serial(Request $request)
    {
       
        $input = $request->all();
        if ($input['menu'] !='') {
            foreach ($input['menu'] as $key => $value) {
                $gallery = WebGallery::find($input['menu'][$key]);
                $gallery->serial = ++$key;
                $gallery->update();
            }
        }
        return redirect()->back()->with('success','Successfully Updated!');
    }

    public function status($id)
    {
        $gallery= WebGallery::find($id);
        if ($gallery->status ==1) {
            $gallery->status = 0;
        }
        else{
            $gallery->status = 1;
        }
        $gallery->update();

        return redirect()->back()->with('success','Successfully Updated!');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Add New Gallery Item";
        $page_title     =   "Revinr WEB || New Gallery Item";
        return view('admin.web.galleries.create',compact('page_name','page_title'));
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
            'title' => 'required|max:190',
            'video_id' => 'required|max:190',
            //'description' => 'required'
        ]);

        $gallery= new WebGallery;
        $gallery->title=$request->title;
        $gallery->file=$request->video_id;
        $gallery->description=$request->description;
        $gallery->save();
        return redirect()->route('web-galleries')->with('success','Successfully Added');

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
        $page_name      =   "EditGallery Item";
        $page_title     =   "Revinr WEB || Edit Gallery Item";
        $gallery=WebGallery::find($id);
        return view('admin.web.galleries.edit',compact('page_name','page_title','gallery'));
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
        $request->validate([
            'title' => 'required|max:190',
            'video_id' => 'required|max:190',
        ]);

        $gallery= WebGallery::find($id);
        $gallery->title=$request->title;
        $gallery->file=$request->video_id;
        $gallery->description=$request->description;
        $gallery->update();
        return redirect()->route('web-galleries')->with('success','Successfully Updated');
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
    }
}
