<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Service;
use Auth;
use DB;
use App\Model\Client;
use App\User;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $services = Service::where('status',1)->where('parent_id',0)->orWhere('id',9)->get();
        if(Auth::id()==1){
            $clients = Client::with(['counselor'])->orderBy('id','DESC')->get();
        } else {
            $clients = Client::with(['counselor'])->where('counselor',Auth::id())->orderBy('id','DESC')->get();
        }

        $page_name="Clients";
        $page_title="Revinr CRM || Clients";
        return view('admin.client.index',compact('services','page_name','page_title','clients'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $services = Service::where('status',1)->where('parent_id',0)->orWhere('id',9)->get();
        if(Auth::id()==1){
            $counselors = User::orderBy('id','DESC')->get();
        } else {
            $counselors = User::find(Auth::id());
        }
        $page_name="Client Create";
        $page_title="Revinr CRM || Client Create";
        return view('admin.client.create',compact('services','page_name','page_title','counselors'));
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
                'email1' => 'required',
                'mob1' => 'required|numeric',
                'address' => 'required',
                'counselor' => 'required',
                'service_required' => 'required',
            ],[
                'name.required' => 'Client Name is Required !',
                'email1.required' => 'Client Email is Required !',
                'mobile1.required' => 'Client Phone No is Required !',
                'mobile1.numeric' => 'Client Phone No Invalid !',
                'address.required' => 'Address is Required !',
                'counselor.required' => 'Select Counselor !',
                'service_required.required' => 'Select Required Service !',
            ]
        );
        $client                         =   new Client;
        $client->name                   =   $request->name;
        $client->email1                 =   $request->email1;
        $client->email2                 =   $request->email2;
        $client->mob1                   =   $request->mob1;
        $client->mob2                   =   $request->mob2;
        $client->web                    =   $request->web;
        $client->address                =   $request->address;
        $client->details                =   $request->details;
        $client->remarks                =   $request->remarks;
        $client->counselor              =   $request->counselor;
        $client->service_required       =   implode(',',$request->service_required);
        $client->status                 =   0;
        $client->display                =   0;
        $client->created_at             =   date('Y-m-d h:i:s',time());
        $client->save();
        return redirect()->action('Admin\ClientController@index')->with('success','Client Created successfully');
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
        $client = Client::find($id);
        $services = Service::where('status',1)->where('parent_id',0)->orWhere('id',9)->get();
        if(Auth::id()==1){
            $counselors = User::orderBy('id','DESC')->get();
        } else {
            $counselors = User::find(Auth::id());
        }
        $page_name="Client Edit";
        $page_title="Revinr CRM || Client Edit";
        return view('admin.client.edit',compact('services','page_name','page_title','counselors','client'));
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
                'email1' => 'required',
                'mob1' => 'required|numeric',
                'address' => 'required',
                'counselor' => 'required',
                'service_required' => 'required',
            ],[
                'name.required' => 'Client Name is Required !',
                'email1.required' => 'Client Email is Required !',
                'mobile1.required' => 'Client Phone No is Required !',
                'mobile1.numeric' => 'Client Phone No Invalid !',
                'address.required' => 'Address is Required !',
                'counselor.required' => 'Select Counselor !',
                'service_required.required' => 'Select Required Service !',
            ]
        );
        $client                         =   Client::find($id);
        $client->name                   =   $request->name;
        $client->email1                 =   $request->email1;
        $client->email2                 =   $request->email2;
        $client->mob1                   =   $request->mob1;
        $client->mob2                   =   $request->mob2;
        $client->web                    =   $request->web;
        $client->address                =   $request->address;
        $client->details                =   $request->details;
        $client->remarks                =   $request->remarks;
        $client->counselor              =   $request->counselor;
        $client->service_required       =   implode(',',$request->service_required);
        $client->updated_at             =   date('Y-m-d h:i:s',time());
        $client->save();
        return redirect()->action('Admin\ClientController@index')->with('success','Client Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $client   = Client::find($id);
        $client->delete();
        return redirect()->route('client_list')->with('success','Client Deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('clients')->where('id',$id)->update(array($field_name=>$value));
    }
}
