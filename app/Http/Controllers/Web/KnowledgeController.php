<?php

namespace App\Http\Controllers\Web;
use App\Model\WebKnowledge;
use App\Model\WebKnowledgeVisa;
use App\Model\WebRelatedVisa;
use App\Model\WebVisa_list;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class KnowledgeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
         $page_name      =   "Knowledge";
        $page_title     =   "Revinr WEB || Knowledge";
        $knowledge = WebKnowledge::orderBy('created_at', 'desc')->get();
        return view('admin.web.knowledge.index',compact('page_name','page_title','knowledge'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Knowledge";
        $page_title     =   "Revinr WEB || Knowledge Create";


        $webvisalist = WebVisa_list::orderBy('name', 'asc')->get();
        return view('admin.web.knowledge.create',compact('page_name','page_title', 'webvisalist'));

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

        //    create Knowledge
        $knowledge = new WebKnowledge;
        $knowledge->title = $request->input('title');
        $knowledge->description = $request->input('description');

        $knowledge->slug = Str::slug($request->get('title'));


        if($request->image !=''){
            $destinationPath =   public_path('/site/img/knowledge');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $knowledge->image = $fileName;
        }

        $knowledge->save();

        foreach ($request->visa_id as $value) {
            $webknowledgevisa = new WebKnowledgeVisa;
            $webknowledgevisa->web_knowledges_id = $knowledge->id;
            $webknowledgevisa->webvisa_id = $value;
            $webknowledgevisa->save();
        }



        return redirect()->action('Web\KnowledgeController@index')->with('success','Successfully Updated!');
    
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
        $knowledge = WebKnowledge::find($id);

        $visa_type= WebKnowledgeVisa::where('web_knowledges_id', $id)->pluck('webvisa_id')->toArray();

        $webvisa= WebVisa_list::get();

      //  $webvisalist = WebVisa_list::orderBy('name', 'asc')->get();
        return view('admin.web.knowledge.edit',compact('page_name','page_title','knowledge', 'webvisalist', 'webvisa', 'visa_type'));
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
        $knowledge = WebKnowledge::find($id);
      /*  $webfaq->title = $request->input('title');
        $webfaq->details = $request->input('details');*/
        $knowledge->title = $request->input('title');
        $knowledge->description = $request->input('description');
        $knowledge->slug = $request->input('slug');




        if($request->image !=''){
            $destinationPath =   public_path('/site/img/knowledge');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $knowledge->image = $fileName;
        }
        $knowledge->update();

        WebKnowledgeVisa::where('web_knowledges_id',$id)->delete();

        foreach ($request->visa_id as $value) {




            $webknowledgevisa = new WebKnowledgeVisa;
            $webknowledgevisa->web_knowledges_id = $knowledge->id;
            $webknowledgevisa->webvisa_id = $value;
            $webknowledgevisa->save();
        }

        return redirect()->action('Web\KnowledgeController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $knowledge= WebKnowledge::find($id);

        $knowledge->delete();

        return redirect()->action('Web\KnowledgeController@index')->with('success','Successfully Deleted!');
    }
}
