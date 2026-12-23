<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\Model\Tag;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::id()==1){
            $tags = Tag::with(['user'])->orderBy('id','DESC')->get();
        } else {
            $tags = Tag::with(['user'])->where('id',Auth::id())->orderBy('id','DESC')->get();
        }
        $page_name="Tags";
        $page_title="Revinr CRM || Tags";
        return view('admin.tag.index',compact('tags','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name="Tag Create";
        $page_title="Revinr CRM || Tag Create";
        return view('admin.tag.create',compact('page_name','page_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, 
            [
                'name' => 'required',
            ],[
                'name.required' => 'Tag Name is Required !',
            ]
        );
        $tag = new Tag;
        $tag->name              =   $request->name;
        $tag->status            =   0;
        $tag->created_by        =   Auth::id();
        $tag->created_at        =   date('Y-m-d h:i:s',time());
        $tag->save();
        return redirect()->action('Admin\TagController@index')->with('success','Tag created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name= "Tag Edit";
        $tag = Tag::find($id);
        $page_title="Revinr CRM || Tag Edit";
        return view('admin.tag.edit',compact('page_name','page_title','tag'));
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
        $this->validate($request, 
            [
                'name' => 'required',
            ],[
                'name.required' => 'Tag Name is Required !',
            ]
        );
        $tag                    =  Tag::find($id);
        $tag->name              =   $request->name;
        $tag->updated_at        =   date('Y-m-d h:i:s',time());
        $tag->save();
        return redirect()->action('Admin\TagController@index')->with('success','Tag Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tag =   Tag::find($id);
        $tag->delete();
        return redirect()->route('tag_list')->with('success','Tag deleted successfully');
    }
    public function update_status($id,$value,$field_name){
        DB::table('tags')->where('id',$id)->update(array($field_name=>$value));
    }
}
