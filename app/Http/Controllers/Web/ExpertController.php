<?php

namespace App\Http\Controllers\Web;
use App\Expert;
use App\Model\ExpertCategory;
use App\Model\WebVisa_list;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use DB;
use Auth;
use Hash;
use Mail;

class ExpertController extends Controller
{
    public function index()
    {
        $experts= Expert::with(['categories'])->orderBy('id','DESC')->get();
        $page_name="Experts";
        $page_title="Revinr CRM || Experts";
        return view('admin.web.expert.index',compact('experts','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name="Expert Create";
        $page_title="Revinr CRM || Expert Create";
        $categories= WebVisa_list::where('parent_id','!=',0)->orderBy('name','asc')->get();
        return view('admin.web.expert.create',compact('page_name','categories','page_title'));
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
            'email' => 'required|email|unique:experts,email',
            'password' => 'required|same:confirm-password',
        ],[
            'name.required' => 'Name is Required !',
            'email.required' => 'Email is Required !',
            'password.required' => 'Password is Required !',
        ]);

        $expert = new Expert;
        $expert->name         = $request->name;
        $expert->mobile         = $request->mobile;
        $expert->bio         = $request->bio;
        $expert->experience         = $request->experience;
        $expert->license         = $request->license;
        $expert->email        = $request->email;
        $expert->password     = Hash::make($request->password);
        $expert->status       = 0;
        $expert->save();

        if($request->photo !=''){
            $destinationPath =   public_path('/experts');
            $file = $request->photo;
            $ext = $request->photo->getClientOriginalExtension();
            $fileName = 'expert_'.$expert->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $expert->photo = $fileName;
            $expert->update();
        }

        foreach ($request->categories as $value) {
            $expert_category = new ExpertCategory;
            $expert_category->expert_id = $expert->id;
            $expert_category->category_id = $value;
            $expert_category->save();
        }

        $subject = 'Expert/Lowyer Registration';
        $from = 'immigration@eduaid.net';
        $to = $request->email;

        $value['name'] = $request->name;
        $value['email'] = $request->email;
        $value['password'] = $request->password;
        $value['login_link'] = url('/expert');


        Mail::send('site.email_template.register', $value, function ($message) use ($subject, $to, $from) {
            $message->from($from);
            $message->to($to)->subject($subject);
        });

        return redirect()->route('expert_list')
                        ->with('success','Expert created successfully');
    }

    

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page_name="Expert Create";
        $page_title="Revinr CRM || Expert Create";
        $categories= WebVisa_list::where('parent_id','!=',0)->orderBy('name','asc')->get();
        $expert = Expert::with('categories')->find($id);
        
        $expertCategory = $expert->categories->pluck('category_id')->toArray();
        return view('admin.web.expert.edit',compact('categories','expertCategory','expert','page_name','page_title'));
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
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email'
        ],[
            'name.required' => 'Name is Required !',
            'email.required' => 'Email is Required !',
        ]);

        $expert = Expert::find($id);
        $expert->name         = $request->name;
        $expert->mobile         = $request->mobile;
        $expert->bio         = $request->bio;
        $expert->experience         = $request->experience;
        $expert->license         = $request->license;
        $expert->email        = $request->email;
        if($expert->password != ''){
            $expert->password     = Hash::make($request->password);
        }
        $expert->update();

        if($request->photo !=''){
            $destinationPath =   public_path('/experts');
            $file = $request->photo;
            $ext = $request->photo->getClientOriginalExtension();
            $fileName = 'expert_'.$expert->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $expert->photo = $fileName;
            $expert->update();
        }
        ExpertCategory::where('expert_id',$id)->delete();
        foreach ($request->categories as $value) {
            $expert_category = new ExpertCategory;
            $expert_category->expert_id = $expert->id;
            $expert_category->category_id = $value;
            $expert_category->save();
        }

        return redirect()->route('expert_list')
                        ->with('success','Expert Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Expert::where('id',$id)->delete();
        ExpertCategory::where('expert_id',$id)->delete();
        return redirect()->route('expert_list')
                        ->with('success','Expert deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('experts')->where('id',$id)->update(array($field_name=>$value));
    }
}
