<?php

namespace App\Http\Controllers\Web;
use App\Model\WebTeam;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name      =   "team";
        $page_title     =   "eduaid WEB || team";
        $teams = WebTeam::orderBy('created_at', 'desc')->get();
        return view('admin.web.team.index',compact('page_name','page_title', 'teams'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
         $page_name      =   "Add New team";
        $page_title     =   "Revinr WEB || Add New team";

        $team = WebTeam::orderBy('created_at', 'desc')->get();
        return view('admin.web.team.create',compact('page_name','page_title','team'));


    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        //return('Store team');
        $page_name      =   "Add New team";
        $page_title     =   "Revinr WEB || Store team";

         $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'excerpt' => 'required'
        ]);
        $team = new WebTeam; 

        $team->name = $request->input('name');
        $team->designation = $request->input('designation');
        $team->facebook = $request->input('facebook');
        $team->twitter = $request->input('twitter');
        $team->linkedin = $request->input('linkedin');
        $team->work_experience = $request->input('work_experience');
        $team->academic_qualification = $request->input('academic_qualification');
        $team->excerpt = $request->input('excerpt');
        $team->address = $request->input('address');
        // image upload
        if($request->image !=''){
            $destinationPath =   public_path('/site/img/team');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $team->image = $fileName;
        }
        $team->save();
        return redirect()->action('Web\TeamController@index')->with('success','Successfully Updated!');


   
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
        //
        $page_name      =   "team Edit";
        $page_title     =   "Revinr WEB || Team  Update";
          $program_types = WebTeam::orderBy('created_at', 'desc')->get();
        $team = WebTeam::find($id);
        return view('admin.web.team.edit',compact('page_name','page_title','countries', 'team'));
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
        $page_name      =   "team Update";
        $page_title     =   "Revinr WEB || Testimonia Update";
        //return view('admin.web.team.edit',compact('page_name','page_title'));
        $team = WebTeam::orderBy('created_at', 'desc')->get();
        $team = WebTeam::find($id);

        $team->name = $request->input('name');
        $team->designation = $request->input('designation');
        $team->facebook = $request->input('facebook');
        $team->twitter = $request->input('twitter');
        $team->linkedin = $request->input('linkedin');
        $team->address = $request->input('address');
        $team->work_experience = $request->input('work_experience');
        $team->academic_qualification = $request->input('academic_qualification');
        $team->excerpt = $request->input('excerpt');
        $team->address = $request->input('address');
        // image upload
        if($request->image !=''){
            $destinationPath =   public_path('/site/img/team');
            $file = $request->image;
            $ext = $request->image->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $team->image = $fileName;
        }

        $team->update();
        return redirect()->action('Web\TeamController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $team = WebTeam::orderBy('created_at', 'desc')->get();
        $team= WebTeam::find($id);
        $team->delete();
        return redirect()->action('Web\TeamController@index')->with('success','Successfully Deleted!');
    }
}
