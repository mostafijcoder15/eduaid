<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Account_head;
use App\Model\Account_type;
use DB;
use Illuminate\Http\Request;

class AccountHeadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $account_heads = Account_head::with(['parent','acc_type'])->orderBy('id','DESC')->get();

        // echo "<pre>";
        // print_r ($account_heads);
        // echo "</pre>";
        // exit;
        $page_name="Account Heads";
        $page_title="Revinr CRM || Account Heads";
        return view('admin.account_head.index',compact('account_heads','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $account_types  =   Account_type::all();
        $parents        =   Account_head::where('parent_head','!=',0)->get();
        $page_name      =   "Account Head Create";
        $page_title     =   "Revinr CRM || Account Head Create";
        return view('admin.account_head.create',compact('account_types','page_name','page_title','parents'));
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
                'account_type_id' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'account_type_id.required' => 'Account Type is Required !',
            ]
        );
        $account_head                       =   new Account_head;
        $account_head->name                 =   $request->name;
        $account_head->type_id              =   $request->account_type_id;
        $account_head->parent_head          =   $request->parent_id;
        $account_head->opening_balance      =   $request->opening_balance;
        $account_head->status               =   0;
        $account_head->created_at           =   date('Y-m-d h:i:s',time());
        $account_head->save();
        return redirect()->action('Admin\AccountHeadController@index')->with('success','Account Head Created successfully');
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
        $account_head   =   Account_head::find($id);

        $account_types  =   Account_type::all();
        $parents        =   Account_head::where('parent_head','!=',0)->get();
        // echo "<pre>";
        // print_r ($account_types);
        // echo "</pre>";
        // exit;
        $page_name      =   "Account Head Edit";
        $page_title     =   "Revinr CRM || Account Head Edit";
        return view('admin.account_head.edit',compact('account_types','page_name','page_title','parents','account_head'));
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
                'account_type_id' => 'required',
            ],[
                'name.required' => 'Service Name is Required !',
                'account_type_id.required' => 'Account Type is Required !',
            ]
        );
        $account_head                       =   Account_head::find($id);
        $account_head->name                 =   $request->name;
        $account_head->type_id              =   $request->account_type_id;
        $account_head->parent_head          =   $request->parent_id;
        $account_head->opening_balance      =   $request->opening_balance;
        $account_head->updated_at           =   date('Y-m-d h:i:s',time());
        $account_head->save();
        return redirect()->action('Admin\AccountHeadController@index')->with('success','Account Head Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $account_head   = Account_head::find($id);
        $account_head->delete();
        return redirect()->route('account_head_list')->with('success','Account Head Deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('account_heads')->where('id',$id)->update(array($field_name=>$value));
    }
}
