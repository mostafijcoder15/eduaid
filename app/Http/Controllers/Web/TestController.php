<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Model\Country;
use App\Model\State;
use App\Model\University;
use Auth;
use DB;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $universities   =   University::with(['country','state'])->orderBy('id','DESC')->get();
        $page_name      =   "Universities";
        $page_title     =   "Revinr CRM || Universities";
        return view('admin.web.university.index',compact('universities','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $states         =   State::where('status',1)->orderBy('id','DESC')->get();
        $countries      =   Country::where('service_country',1)->get();
        $page_name      =   "University Create";
        $page_title     =   "Revinr CRM || University Create";
        return view('admin.web.university.create',compact('states','page_name','page_title','countries'));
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
                'description' => 'required',
                'country_id' => 'required',
                'state_id' => 'required',
                'logo' => 'required',
                'banner' => 'required',
                'address' => 'required'
            ],[
                'name.required' => 'University Name is Required !',
                'description.required' => 'Document Description is Required !',
                'country_id.required' => 'Country is Required !',
                'state_id.required' => 'State is Required !',
                'logo.required' => 'Logo is Required !',
                'banner.required' => 'Banner is Required !',
                'address.required' => 'Address is Required !'
            ]
        );
        //dd($request->file('logo'));
        $university                     =   new University;
        $university->name               =   $request->name;
        $university->details            =   $request->description;
        $university->country_id         =   $request->country_id;
        $university->states_id          =   $request->state_id;
        $university->address            =   $request->address;
        $university->ielts              =   $request->ielts;
        $university->tofel              =   $request->tofel;
        $university->sat                =   $request->sat;
        $university->gmat               =   $request->gmat;
        $university->gre                =   $request->gre;
        $university->logo               =   '';
        $university->banner             =   '';
        $university->status             =   0;
        $university->created_at         =   date('Y-m-d h:i:s',time());
        $university->save();

        $id                         =   $university->id;
        $destinationPath            =   public_path('/university');
        if($request->file('logo') !=''){
            $file=$request->file('logo');
            $originalName =$file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName='uni_logo_'.$id.'.'.$extension;
            $file->move($destinationPath, $fileName);
            $logo=$fileName;
            DB::table('universities')->where('id','=',$id)->update(array('logo'=>$logo));
        }
        if($request->file('banner') !=''){
            $file=$request->file('banner');
            $originalName =$file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName='uni_banner_'.$id.'.'.$extension;
            $file->move($destinationPath, $fileName);
            $banner=$fileName;
            DB::table('universities')->where('id','=',$id)->update(array('banner'=>$banner));
        }
        return redirect()->action('Admin\UniversityController@index')->with('success','University created successfully');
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
        $states         =   State::where('status',1)->orderBy('id','DESC')->get();
        $countries      =   Country::where('service_country',1)->get();
        $university     =   University::find($id);
        $page_name      =   "University Create";
        $page_title     =   "Revinr CRM || University Create";
        return view('admin.web.university.edit',compact('states','page_name','page_title','countries','university'));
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
                'description' => 'required',
                'country_id' => 'required',
                'state_id' => 'required',
                'logo' => 'required',
                'banner' => 'required',
                'address' => 'required'
            ],[
                'name.required' => 'University Name is Required !',
                'description.required' => 'Description is Required !',
                'country_id.required' => 'Country is Required !',
                'state_id.required' => 'State is Required !',
                'logo.required' => 'Logo is Required !',
                'banner.required' => 'Banner is Required !',
                'address.required' => 'Address is Required !'
            ]
        );
        $university                     =   University::find($id);

        $destinationPath                =   public_path('/university');

        $older_logo                     =   DB::table('universities')->select('logo')->where('id', '=', $id)->first();
        if($request->file('logo') !=''){
            if($older_logo->logo !=''){
                @unlink($destinationPath.'/'.$older_logo->logo);
            }
        } else {
            $university->logo           =   $older_logo->logo;
        }

        $older_banner                     =   DB::table('universities')->select('banner')->where('id', '=', $id)->first();
        if($request->file('banner') !=''){
            if($older_banner->banner !=''){
                @unlink($destinationPath.'/'.$older_banner->banner);
            }
        } else {
            $university->banner           =   $older_banner->banner;
        }

        $university->name               =   $request->name;
        $university->details            =   $request->description;
        $university->country_id         =   $request->country_id;
        $university->states_id          =   $request->state_id;
        $university->address            =   $request->address;
        $university->ielts              =   $request->ielts;
        $university->tofel              =   $request->tofel;
        $university->sat                =   $request->sat;
        $university->gmat               =   $request->gmat;
        $university->gre                =   $request->gre;
        $university->save();

        
        if($request->file('logo') !=''){
            $file=$request->file('logo');
            $originalName =$file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName='uni_logo'.$id.'.'.$extension;
            $file->move($destinationPath, $fileName);
            $logo=$fileName;
            DB::table('universities')->where('id','=',$id)->update(array('logo'=>$logo));
        }
        if($request->file('banner') !=''){
            $file=$request->file('banner');
            $originalName =$file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName='uni_banner'.$id.'.'.$extension;
            $file->move($destinationPath, $fileName);
            $banner=$fileName;
            DB::table('universities')->where('id','=',$id)->update(array('banner'=>$banner));
        }
        return redirect()->action('Web\UniversityController@index')->with('success','University Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $university     =   University::find($id);
        $destinationPath =   public_path('/university');
        @unlink($destinationPath.'/'.$university->logo);
        @unlink($destinationPath.'/'.$university->banner);
        $university->delete();
        return redirect()->route('university_list')->with('success','University deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('universities')->where('id',$id)->update(array($field_name=>$value));
    }
}
