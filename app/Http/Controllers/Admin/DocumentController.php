<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use App\Model\Service;
use App\Model\Document;
use App\Model\DocumentList;
use App\Model\Country;
class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::id()==1){
            $documents = Document::with(['user','service','doc_details','country'])->where('for_lead', 0)->orderBy('id','DESC')->get();
        } else {
            $documents = Document::with(['user','service','doc_details','country'])->where('for_lead', 0)->where('id',Auth::id())->orderBy('id','DESC')->get();
        }
        $page_name="Documents";
        $page_title="Revinr CRM || Documents";
        return view('admin.document.index',compact('documents','page_name','page_title'));
    }


    public function lead_docs()
    {
        $documents = Document::with(['doc_details'])->where('for_lead', 1)->orderBy('id','DESC')->get();
        $page_name="Lead Required Documents";
        $page_title="Revinr CRM || Lead Required Documents";
        return view('admin.document.lead_docs',compact('documents','page_name','page_title'));
    }


    public function lead_docs_edit()
    {
        $document_list = DocumentList::all();

        $selected = Document::where('for_lead', 1)->pluck('document_list_id')->toArray();

        $page_name="Lead Required Documents Update";
        $page_title="Revinr CRM || Lead Required Documents Update";
        return view('admin.document.lead_docs_edit',compact('document_list','selected','page_name','page_title'));
    }


    public function lead_docs_update(Request $request)
    {
        Document::where('for_lead', 1)->forcedelete();

        foreach ($request->doc_id as $key => $value) {
            $document = new Document;
            $document->document_list_id  =   $value;
            $document->service_id        =   0;
            $document->market_id         =   0;
            $document->status            =   0;
            $document->for_lead          =   1;
            $document->created_by        =   Auth::id();
            $document->created_at        =   date('Y-m-d h:i:s',time());
            $document->save();
        }
        
        return redirect()->action('Admin\DocumentController@lead_docs')->with('success','Lead Required Documents Updated successfully');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $services = Service::where('parent_id',0)->where('status',1)->orderBy('id','DESC')->get();
        $countries=Country::where('service_country',1)->get();

        $document_list = DocumentList::all();

        $page_name="Document Create";
        $page_title="Revinr CRM || Document Create";
        return view('admin.document.create',compact('services','page_name','page_title','countries','document_list'));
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
                'service_id' => 'required',
            ],[
                'service_id.required' => 'Service Selection is Required !',
            ]
        );

        if($request->sub_group !=0){
            $temp         =   $request->sub_group;
        } else {
            $temp         =   $request->service_id;
        }

        foreach ($request->doc_id as $key => $value) {
            $document = new Document;
            $document->document_list_id  =   $value;
            $document->service_id        =   $temp;
            $document->market_id         =   $request->country_id;
            $document->status            =   0;
            $document->for_lead          =   0;
            $document->created_by        =   Auth::id();
            $document->created_at        =   date('Y-m-d h:i:s',time());
            $document->save();
        }
        
        return redirect()->action('Admin\DocumentController@index')->with('success','Document created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name= "Document Edit";
        $document = Document::find($id);
        $service  = $document->service_id;
        $service_details= Service::find($service);
        if($service_details->parent_id ==0){
            $service_id = $service_details->id;
            $sub_id     = 0;
        } else {
            $service_id = $service_details->parent_id;
            $sub_id     = $service_details->id;
        }
        $service_country_id = $service_details->country_id;
        $services = Service::where('parent_id',0)->where('status',1)->orderBy('id','DESC')->get();
        $countries=Country::where('service_country',1)->get();
        $sub_groups = Service::where('parent_id','=',$service_id)->where('status',1)->orderBy('id','DESC')->get();

        $document_list = DocumentList::all();

        $page_title="Revinr CRM || Document Edit";
        return view('admin.document.edit',compact('services','page_name','page_title','document','countries','service_country_id','service_id','sub_id','sub_groups','document_list'));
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
        if($request->sub_group !=0){
            $temp         =   $request->sub_group;
        } else {
            $temp         =   $request->service_id;
        }

        $document                    =   Document::find($id);
        $document->document_list_id  =   $request->doc_id;
        $document->market_id         =   $request->country_id;
        $document->service_id        =   $temp;
        $document->updated_at        =   date('Y-m-d h:i:s',time());
        $document->save();
        return redirect()->action('Admin\DocumentController@index')->with('success','Document Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $document =   Document::find($id);
        $document->delete();
        return redirect()->route('document_list')->with('success','Document deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('documents')->where('id',$id)->update(array($field_name=>$value));
    }

    public function get_service_by_country($country_id){
        $services = Service::where('parent_id',0)->where('country_id',$country_id)->orWhere('id',9)->get();
        $val =0;
        $str ="<option value=".$val.">Select A Service</option>";
        foreach($services as $service){
            $str .="<option value=". $service->id.">".$service->name."</option>";
        }
        echo $str;
    }
}
