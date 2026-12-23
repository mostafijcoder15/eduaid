<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\WebSlider;
class SliderController extends Controller
{
    public function index(){
        $page_name      =   "Web Slider ";
        $page_title     =   "eduaid WEB || Sliders";
        $sliders = WebSlider::orderBy('serial', 'ASC')->get();
        
        return view('admin.web.sliders.index',compact('page_name','page_title', 'sliders'));
    }

    public function create(){
        $page_name      =   "Web Slider ";
        $page_title     =   "eduaid WEB || Sliders";

        return view('admin.web.sliders.create',compact('page_name','page_title'));
    }

    public function store(Request $request){
    	$request->validate([
            'title' => 'required',
            'type' => 'required',
            'serial' => 'required',
            'image' => 'mimes:jpg,jpeg,png,bmp |max:1024'
        ]);

        $web_slider = new WebSlider;

        $web_slider->title = $request->input('title');
        $web_slider->type = $request->input('type');
        $web_slider->category_id = 1;
        $web_slider->description = $request->input('description');
        $web_slider->serial = $request->input('serial');
        $web_slider->src = $request->input('video');
        $web_slider->status = 0;
        $web_slider->url = $request->input('url');

        $web_slider->save();

        if($request->image !=''){
            $destinationPath =   public_path('/site/img/slider');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = uniqid().'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_slider->src = $fileName;
            $web_slider->update();
        }

        return redirect()->action('Web\SliderController@index')->with('success','Successfully Added!');
    }

    public function status(Request $request,$id){
        $web_slider=WebSlider::find($id);
        if(isset($request->status)){
            $web_slider->status=1;
            $web_slider->save();
            return redirect()->back()->with('success','Status Activate Successfully !');
        }
        else{
             $web_slider->status=0;
             $web_slider->save();
             return redirect()->back()->with('success','Status Deactivate Successfully !');
        }
    }

    public function edit($id){
        $page_name      =   "Web Slider ";
        $page_title     =   "eduaid WEB || Sliders";
        $web_slider=WebSlider::find($id);

        return view('admin.web.sliders.edit',compact('page_name','page_title','web_slider'));
    }

    public function update(Request $request, $id){
    	$request->validate([
            'image' => 'mimes:jpg,jpeg,png,bmp |max:1024',
        ]);

        $web_slider = WebSlider::find($id);

        $web_slider->title = $request->input('title');
        $web_slider->type = $request->input('type');
        $web_slider->category_id = 1;
        $web_slider->description = $request->input('description');
        $web_slider->serial = $request->input('serial');
        $web_slider->src = $request->input('video');
        $web_slider->url = $request->input('url');

        $web_slider->update();


        if($request->image !=''){
            $destinationPath =   public_path('/site/img/slider');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = uniqid().'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_slider->src = $fileName;
            $web_slider->update();

        }

        return redirect()->action('Web\SliderController@index')->with('success','Successfully Updated!');
    }

    public function destroy($id){
    	WebSlider::find($id)->delete();
        return redirect()->action('Web\SliderController@index')->with('success','Successfully Deleted!');
    }
}
