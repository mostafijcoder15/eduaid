<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Model\Role;
use DB;
use Auth;
use Hash;
use Image;

class UserController extends Controller{

    public function index(){

        if(Auth::id()==1){

            $users= User::orderBy('id','DESC')->get();

        }else{

            $users= User::where('created_by', Auth::id())->orderBy('id', 'DESC')->get();

        }

        $data=[
            'users'=>$users,
            'page_name'=>"Users",
            'page_title'=>"Revinr CRM || Users",
            'services'=>\App\Model\Service::whereIn('id', [3, 4, 10, 11])->select('id', 'name')->get()
        ];

        return view('admin.user.index', $data);

    }

    public function create()
    {
        $page_name="User Create";
        $page_title="Revinr CRM || User Create";
        if(Auth::id()==1){
            $roles= Role::where('status',1)->orderBy('id','desc')->get();
        } else {
            $roles= Role::where('status',1)->where('created_by',Auth::id())->orderBy('id','desc')->get();
        }
        return view('admin.user.create',compact('page_name','roles','page_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required',
        ],[
            'name.required' => 'Name is Required !',
            'email.required' => 'Email is Required !',
            'password.required' => 'Password is Required !',
            'roles.required' => 'Roles are Required !',
        ]);
        $user= new User;
        $user->name         = $request->name;
        $user->email        = $request->email;
        $user->mobile        = $request->mobile;
        $user->password     = Hash::make($request->password);

        $user->status       = 0;
        $user->created_by   = Auth::id();
        $user->created_at   = date('Y-m-d h:i:s',time());
        $user->save();
        foreach ($request->input('roles') as $key => $value) {
            $user->attachRole($value);
        }

        return redirect()->route('user_list')
                        ->with('success','User created successfully');
    }

    

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name= "User Edit";
        $page_title="Revinr CRM || User Edit";
        $user = User::find($id);
        if(Auth::id()==1){
            $roles= Role::where('status',1)->orderBy('id','desc')->get();
        } else {
            $roles= Role::where('status',1)->where('created_by',Auth::id())->orderBy('id','desc')->get();
        }
        $userRole = $user->roles->pluck('id','id')->toArray();
        $offices=\App\Model\Office::all();

        return view('admin.user.edit',compact('userRole','roles','page_name','user','page_title', 'offices'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id){

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email'
        ],[
            'name.required' => 'Name is Required !',
            'email.required' => 'Email is Required !',
            'password.required' => 'Password is Required !',
            'roles.required' => 'Roles are Required !',
        ]);

        $user= User::find($id);

        $user->name=$request->name;
        $user->email=$request->email;
        $user->office_id=$request->office_id;
        $user->mobile=$request->mobile;

        if($request->password){
            $user->password=Hash::make($request->password);
        }
        $user->updated_at=date('Y-m-d h:i:s',time());

        $user->save();

        DB::table("role_user")->where("role_user.user_id",$id)
            ->delete();

        foreach ($request->input('roles') as $key => $value) {
            $user->attachRole($value);
        }

        return redirect()->route('user_list')
                        ->with('success','User Updated successfully');
    }

    public function update_user_service(Request $request){

        $user=\App\User::find($request->user_id);

        if((bool) $request->status){

            $user->services()->attach($request->service_id);

        }else{

            $user->services()->detach($request->service_id);

        }

        return response(['msg'=>'Service status updated successfully!.']);

    }

    public function destroy($id)
    {
        DB::table("users")->where('id',$id)->delete();
        return redirect()->route('user_list')
                        ->with('success','User deleted successfully');
    }

    public function update_status($id, $value, $field_name){

        DB::table('users')->where('id', $id)->update([$field_name=>$value]);

    }

    public function profile(){
        $user = User::find(Auth::id());
        $page_name="Profile";
        $page_title="Revinr CRM || Profile";
        return view('admin.user.profile',compact('user','page_name','page_title'));
    }

    public function profile_update(Request $request){
        $this->validate($request, [
            'old' => 'required',
            'password' => 'required|min:6',
            'confirm-password' => 'required|same:password',
        ]);
 
        $user = User::find(Auth::id());
        $hashedPassword = $user->password;
 
        if (Hash::check($request->old, $hashedPassword)) {
            // $user->fill([
            //     'email'=> $request->email,
            //     'name'=> $request->name,
            //     'password' => Hash::make($request->password)
            // ])->save();
            
            $user->email =$request->email;
            $user->name =$request->name;
            $user->password =Hash::make($request->password);

            $image = $request->file('photo');  
            if($image){
                $imgName=md5(str_random(30).time().'_'.$request->file('photo')).'.'.$request->file('photo')->getClientOriginalExtension();
                Image::make($request->file('photo'))->resize(600, 600)->save(public_path('uploads/') . $imgName);
                $user->photo=$imgName;
            }

            $user->update();
 
            $request->session()->flash('success', 'Your Profile Has Been Updated.');
 
            return back();
        }
 
        $request->session()->flash('failure', 'Your Old Password Is Incorrect');
 
        return back();
    }
}
