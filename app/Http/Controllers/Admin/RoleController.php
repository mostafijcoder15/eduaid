<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Role;
use App\Model\Permission;
use DB;
use Auth;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(Auth::id()==1){
            $roles= Role::with(['user'])->orderBy('id','DESC')->get();
        }
        else{
            $roles= Role::with(['user'])->where('created_by',Auth::id())->orderBy('id','DESC')->get();
        }
        $page_name="Roles";
        $page_title="Revinr CRM || Roles";
        return view('admin.role.index',compact('roles','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name="Role Create";
        $page_title="Revinr CRM || Role Create";
        if(Auth::id()==1){
            $permissions= Permission::where('status',1)->orderBy('id','desc')->get();
        } else {
            $permissions= Permission::where('status',1)->where('created_by',Auth::id())->orderBy('id','desc')->get();
        }
        return view('admin.role.create',compact('page_name','permissions','page_title'));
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
                'permissions' => 'required',
            ],[
                'name.required' => 'Name is Required !',
                'display_name.required' => 'Display Name is Required !',
                'permissions.required' => 'Permissions are Required !',
            ]
        );
        $role = new Role;
        $role->name           =   $request->name;
        $role->display_name   =   $request->display_name;
        $role->description    =   $request->description;
        $role->status         =   0;
        $role->created_by     =   Auth::id();
        $role->created_at     =   date('Y-m-d h:i:s',time());
        $role->save();
        foreach ($request->permissions as $key => $value) {
            $role->attachPermission($value);
        }
        
        return redirect()->action('Admin\RoleController@index')->with('success','Role created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name= "Role Edit";
        $page_title="Revinr CRM || Role Edit";
        $role = Role::find($id);
        if(Auth::id()==1){
            $permissions= Permission::where('status',1)->orderBy('id','desc')->get();
        } else {
            $permissions= Permission::where('status',1)->where('created_by',Auth::id())->orderBy('id','desc')->get();
        }
        $rolePermissions = DB::table("permission_role")->where("permission_role.role_id",$id)
            ->pluck('permission_role.permission_id','permission_role.permission_id')->toArray();
        return view('admin.role.edit',compact('rolePermissions','permissions','page_name','role','page_title'));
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
                'permissions' => 'required',
            ],[
                'name.required' => 'Name is Required !',
                'display_name.required' => 'Display Name is Required !',
                'permissions.required' => 'Permissions are Required !',
            ]
        );
        $role = Role::find($id);

        $role->name           =   $request->name;
        $role->display_name   =   $request->display_name;
        $role->description    =   $request->description;
        $role->updated_at     =   date('Y-m-d h:i:s',time());
        $role->save();
        DB::table("permission_role")->where("permission_role.role_id",$id)
            ->delete();
        foreach ($request->permissions as $key => $value) {
            $role->attachPermission($value);
        }
        
        return redirect()->action('Admin\RoleController@index')->with('success','Role updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("roles")->where('id',$id)->delete();
        return redirect()->route('role_list')
                        ->with('success','Role deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('roles')->where('id',$id)->update(array($field_name=>$value));
    }
}
