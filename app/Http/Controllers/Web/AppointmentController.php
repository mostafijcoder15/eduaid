<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Appointment;
use App\Model\AppointmentNote;
use Auth;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $user = Auth::user();
        if($user->hasRole('Admin') || $user->hasRole('Limited Access')){
            $appointments      =       Appointment::orderBy('id', 'DESC')->paginate(20);

        }else {
       //    $appointments      =     Appointment::where('office_id',Auth::user()->office_id)->orderBy('id', 'DESC')->paginate(20);
           
           
           $appointments      =   Appointment::where('counsellor_id',Auth::user()->id)->orWhere('counsellor_id',0)->where('office_id',Auth::user()->office_id)->orderBy('id', 'DESC')->paginate(20);
        
        }        
        $page_name      =   "Appointment ";
        $page_title     =   "eduaid || Appointments";
      
        return view('admin.web.appointments.index',compact('page_name','page_title', 'appointments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       $page_name      =   "Appointment ";
       $page_title     =   "eduaid || Appointments";
       $appointment = Appointment::find($id);
       $remark_notes = AppointmentNote::where('apt_id',$id)->get();
       return view('admin.web.appointments.view', compact('appointment', 'page_title', 'page_name','remark_notes'));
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
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Appointment::find($id)->delete();
        return redirect()->action('Web\AppointmentController@index')->with('success','Successfully Deleted!');
    }

    public function status(Request $request,$id){
        $appointment=Appointment::find($id);
        if(isset($request->status)){
            $appointment->status=1;
            $appointment->save();
            return redirect()->back()->with('success','Status Activate Successfully !');
        }
        else{
             $appointment->status=0;
             $appointment->save();
             return redirect()->back()->with('success','Status Deactivate Successfully !');
        }
    }

    public function take_the_lead($id){

        $user=auth()->user();
        $appointment=\App\Model\Appointment::find($id);
        $appointment->counsellor_id=$user->id;
        $appointment->save();

        return back();
    }

    public function appointment_note(Request $request, $id){
        $request->validate([
            'remarks' => 'required'
        ]);

        $user=auth()->user();
        $appointment_id=Appointment::find($id);
        $remark_note = new AppointmentNote;
        $remark_note->note = $request->input('remarks');
        $remark_note->apt_id = $appointment_id->id;
        $remark_note->created_by = $user->id;
        $remark_note->save();

        return redirect()->action('Web\AppointmentController@show',$appointment_id)->with('success','Successfully Added!');
    }



}
