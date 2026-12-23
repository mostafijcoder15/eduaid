<?php

namespace App\Http\Controllers\Web;
use App\Model\WebRelatedVisa;
use App\Model\WebVisa_list;
use App\Model\WebCountry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class Visa_types_listController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "Visa Types List";
        $page_title     =   "Revinr WEB || Visa Types List";

        $countries = WebCountry::orderBy('created_at', 'desc')->get();


        $web_visa_list = WebVisa_list::orderBy('created_at', 'desc')->get();
        return view('admin.web.visa_types_list.index',compact('page_name','page_title', 'web_visa_list', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "Visa Types List Create";
        $page_title     =   "Revinr WEB || Visa Types List Create";
        $countries = WebCountry::orderBy('created_at', 'desc')->get();
        $visa_type_lists = WebVisa_list::orderBy('created_at', 'desc')->get();
        return view('admin.web.visa_types_list.create',compact('page_name','page_title','countries','visa_type_lists'));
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
         //
         $request->validate([
            'name' => 'required',
            'country_id' => 'required',
            'parent_id' => 'required',


        ]);


        $web_visa_list = new WebVisa_list;
        $web_visa_list->name = $request->input('name');
        $web_visa_list->details = $request->input('details');
        $web_visa_list->country_id = $request->input('country_id');
        $web_visa_list->parent_id = $request->input('parent_id');
        $web_visa_list->meta_keyword = $request->input('meta_keyword');
        $web_visa_list->alt_tag = $request->input('alt_tag');
        $web_visa_list->meta_description = $request->input('meta_description');
        $web_visa_list->menushow = $request->input('menushow');
        $web_visa_list->occupationshow = $request->input('occupationshow');
        $web_visa_list->specialvisashow = $request->input('specialvisashow');
        $web_visa_list->slug = Str::slug($request->get('name'));


        $web_visa_list->save();


        if($request->img !=''){
            $destinationPath =   public_path('/web/visatype');
            $file = $request->img;
            $ext = $request->img->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_visa_list->img = $fileName;
            $web_visa_list->update();

        }



        if($request->icon !=''){
            $destinationPath =   public_path('/web/icon');
            $file = $request->icon;
            $ext = $request->icon->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_visa_list->icon = $fileName;
            $web_visa_list->update();

        }

        if($request->visa_id){

            foreach ($request->visa_id as $value) {
                $webrelatedvisa = new WebRelatedVisa;
                $webrelatedvisa->web_visalist_id = $web_visa_list->id;
                $webrelatedvisa->webvisa_id = $value;
                $webrelatedvisa->save();
            }
        }

        return redirect()->action('Web\Visa_types_listController@index')->with('success','Successfully Updated!');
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
         $page_name      =   "Visa Types List Update";
        $page_title     =   "Revinr WEB || Visa Types List Update";
        $countries = WebCountry::orderBy('created_at', 'desc')->get();

        $visa_type= WebRelatedVisa::where('web_visalist_id', $id)->pluck('webvisa_id')->toArray();

        $webvisa= WebVisa_list::get();


        $web_visa_list = WebVisa_list::find($id);

        return view('admin.web.visa_types_list.edit',compact('page_name','page_title','countries','web_visa_list', 'visa_type', 'webvisa'));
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
            'name' => 'required',
            'country_id' => 'required',
            'parent_id' => 'required',

        ]);

        $web_visa_list = WebVisa_list::find($id);

        $web_visa_list->name = $request->input('name');

        if(isset($request->slug) && !empty($request->slug)){
            $web_visa_list->slug = Str::slug($request->slug); 
        }

        $web_visa_list->details = $request->input('details');
        $web_visa_list->country_id = $request->input('country_id');
        $web_visa_list->parent_id = $request->input('parent_id');
        $web_visa_list->meta_keyword = $request->input('meta_keyword');
        $web_visa_list->alt_tag = $request->input('alt_tag');
        $web_visa_list->meta_description = $request->input('meta_description');
        $web_visa_list->menushow = $request->input('menushow');
        $web_visa_list->occupationshow = $request->input('occupationshow');
        $web_visa_list->specialvisashow = $request->input('specialvisashow');
        //$web_visa_list->slug = Str::slug($request->input('name'));

        if($request->img !=''){
            $destinationPath =   public_path('/web/visatype');
            $file = $request->img;
            $ext = $request->img->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_visa_list->img = $fileName;


        }

        if($request->icon !=''){
            $destinationPath =   public_path('/web/icon');
            $file = $request->icon;
            $ext = $request->icon->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_visa_list->icon = $fileName;


        }

        $web_visa_list->update();


        WebRelatedVisa::where('web_visalist_id',$id)->delete();


        if($request->visa_id){

            foreach ($request->visa_id as $value) {
                $webrelatedvisa = new WebRelatedVisa;
                $webrelatedvisa->web_visalist_id = $web_visa_list->id;
                $webrelatedvisa->webvisa_id = $value;
                $webrelatedvisa->save();
            }
        }

        return redirect()->action('Web\Visa_types_listController@index')->with('success','Successfully Updated!');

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
        $web_visa_list = WebVisa_list::find($id);
        $web_visa_list ->delete();
        return redirect()->action('Web\Visa_types_listController@index')->with('success','Successfully Deleted!');
    }
}
