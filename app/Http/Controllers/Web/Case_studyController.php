<?php

namespace App\Http\Controllers\Web;
use App\Model\WebCase_study;
use App\Model\WebVisa_list;
use App\Model\WebCaseVisa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class Case_studyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
         $page_name      =   "Case Study";
        $page_title     =   "Revinr WEB || Case Study";
        $case_study = WebCase_study::orderBy('created_at', 'desc')->get();

        $webvisalist = WebVisa_list::orderBy('name', 'asc')->get();
        return view('admin.web.case_study.index',compact('page_name','page_title','case_study', 'webvisalist'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Case Create";
        $page_title     =   "Revinr WEB || Case Create";

        $webvisalist = WebVisa_list::orderBy('name', 'asc')->get();
        return view('admin.web.case_study.create',compact('page_name','page_title', 'webvisalist'));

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
            'title' => 'required',
            'description' => 'required'
        ]);

        //    create case
        $web_case_study = new WebCase_study;
        $web_case_study->title = $request->input('title');
        $web_case_study->description = $request->input('description');

        $web_case_study->slug = Str::slug($request->get('title'));


        if($request->image !=''){
            $destinationPath =   public_path('/site/img/case_study');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_case_study->image = $fileName;
        }
        $web_case_study->save();


        foreach ($request->visa_id as $value) {
            $webcasevisa = new WebCaseVisa;
            $webcasevisa->web_case_id = $web_case_study->id;
            $webcasevisa->webvisa_id = $value;
            $webcasevisa->save();
        }


        return redirect()->action('Web\Case_studyController@index')->with('success','Successfully Updated!');
    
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

        $page_name      =   "Faq Update";
        $page_title     =   "Revinr WEB || Country Faq";
        $case_study = WebCase_study::find($id);

        $visa_type= WebCaseVisa::where('web_case_id', $id)->pluck('webvisa_id')->toArray();

        $webvisa= WebVisa_list::get();

     //   $webvisalist = WebVisa_list::orderBy('name', 'asc')->get();
        return view('admin.web.case_study.edit',compact('page_name','page_title','case_study', 'webvisalist', 'webvisa', 'visa_type'));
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
        $web_case_study = WebCase_study::find($id);
      /*  $webfaq->title = $request->input('title');
        $webfaq->details = $request->input('details');*/
        $web_case_study->title = $request->input('title');
        $web_case_study->description = $request->input('description');
        $web_case_study->slug = $request->input('slug');




        if($request->image !=''){
            $destinationPath =   public_path('/site/img/case_study');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $web_case_study->image = $fileName;
        }
        $web_case_study->update();


        WebCaseVisa::where('web_case_id',$id)->delete();

        foreach ($request->visa_id as $value) {



            $webcasevisa = new WebCaseVisa;
            $webcasevisa->web_case_id = $web_case_study->id;
            $webcasevisa->webvisa_id = $value;
            $webcasevisa->save();
        }


        return redirect()->action('Web\Case_studyController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $case_study= WebCase_study::find($id);

        WebCaseVisa::where('web_case_id', $id)->delete();

        $case_study->delete();

        return redirect()->action('Web\Case_studyController@index')->with('success','Successfully Deleted!');
    }
}
