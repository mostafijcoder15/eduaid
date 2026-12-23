<?php

namespace App\Http\Controllers\Web;
use App\Model\WebSpecialVisa;
use App\Model\WebVisa_list;
use App\Model\WebCountry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class SpecialVisaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "Special Visa List";
        $page_title     =   "Revinr WEB || Special Visa List";

        $countries = WebCountry::orderBy('created_at', 'desc')->get();


        $webspecialvisa = WebSpecialVisa::orderBy('created_at', 'desc')->get();
        return view('admin.web.specialvisa.index',compact('page_name','page_title', 'webspecialvisa', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "Special Visa List Create";
        $page_title     =   "Revinr WEB || Special Visa List Create";
        $countries = WebCountry::orderBy('created_at', 'desc')->get();
        $webspecialvisa = WebSpecialVisa::orderBy('created_at', 'desc')->get();
        return view('admin.web.specialvisa.create',compact('page_name','page_title','countries','webspecialvisa'));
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


        $webspecialvisa = new WebSpecialVisa;
        $webspecialvisa->name = $request->input('name');
        $webspecialvisa->details = $request->input('details');
        $webspecialvisa->country_id = $request->input('country_id');
        $webspecialvisa->parent_id = $request->input('parent_id');
        $webspecialvisa->meta_keyword = $request->input('meta_keyword');
        $webspecialvisa->alt_tag = $request->input('alt_tag');
        $webspecialvisa->meta_description = $request->input('meta_description');
        $webspecialvisa->slug = Str::slug($request->get('name'));


        $webspecialvisa->save();




        if($request->img !=''){
            $destinationPath =   public_path('/web/visatype');
            $file = $request->img;
            $ext = $request->img->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webspecialvisa->img = $fileName;
            $webspecialvisa->update();

        }


        return redirect()->action('Web\SpecialVisaController@index')->with('success','Successfully Updated!');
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
         $page_name      =   "Special Visa List Update";
        $page_title     =   "Revinr WEB || Special Visa List Update";
        $countries = WebCountry::orderBy('created_at', 'desc')->get();

        $visa_type= WebSpecialVisa::orderBy('created_at', 'desc')->get();

        $webspecialvisa = WebSpecialVisa::find($id);

        return view('admin.web.specialvisa.edit',compact('page_name','page_title','countries','webspecialvisa', 'visa_type'));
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

        $webspecialvisa = WebSpecialVisa::find($id);



        $webspecialvisa->name = $request->input('name');
        $webspecialvisa->details = $request->input('details');
        $webspecialvisa->country_id = $request->input('country_id');
        $webspecialvisa->parent_id = $request->input('parent_id');
        $webspecialvisa->meta_keyword = $request->input('meta_keyword');
        $webspecialvisa->alt_tag = $request->input('alt_tag');
        $webspecialvisa->meta_description = $request->input('meta_description');
        $webspecialvisa->slug = $request->input('slug');


        if($request->img !=''){
            $destinationPath =   public_path('/web/visatype');
            $file = $request->img;
            $ext = $request->img->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webspecialvisa->img = $fileName;


        }



        $webspecialvisa->update();





        return redirect()->action('Web\SpecialVisaController@index')->with('success','Successfully Updated!');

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
        $webspecialvisa = WebSpecialVisa::find($id);
        $webspecialvisa ->delete();
        return redirect()->action('Web\SpecialVisaController@index')->with('success','Successfully Deleted!');
    }
}
