<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Permission;
use Auth;
use DB;
class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $permissions = Permission::with(['user'])->orderBy('id','DESC')->get();
        $page_name="Permissions";
        $page_title="Revinr CRM || Permissions";
        return view('admin.permission.index',compact('permissions','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name="Permission Create";
        $page_title="Revinr CRM || Permission Create";
        return view('admin.permission.create',compact('page_name','page_title'));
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
                'display_name' => 'required',
            ],[
                'name.required' => 'Name is Required !',
                'display_name.required' => 'Display Name is Required !',
            ]
        );
        $permission = new Permission;
        $permission->name           =   $request->name;
        $permission->display_name   =   $request->display_name;
        $permission->description    =   $request->description;
        $permission->status         =   0;
        $permission->created_by     =   Auth::id();
        $permission->created_at     =   date('Y-m-d h:i:s',time());
        $permission->save();
        return redirect()->action('Admin\PermissionController@index')->with('success','Permission created successfully');
    }

    

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name= "Permission Edit";
        $permission = Permission::find($id);
        $page_title="Revinr CRM || Permission Edit";
        return view('admin.permission.edit',compact('permission','page_name','page_title'));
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
                'display_name' => 'required',
            ],[
                'name.required' => 'Name is Required !',
                'display_name.required' => 'Display Name is Required !',
            ]
        );
        $permission                 =   Permission::find($id);
        $permission->name           =   $request->name;
        $permission->display_name   =   $request->display_name;
        $permission->description    =   $request->description;
        $permission->updated_at     =   date('Y-m-d h:i:s',time());
        $permission->save();
        return redirect()->action('Admin\PermissionController@index')->with('success','Permission Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $permission= Permission::find($id);
        $permission->delete();
        return redirect()->route('permission_list')->with('success','Permission deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('permissions')->where('id',$id)->update(array($field_name=>$value));
    }
}
