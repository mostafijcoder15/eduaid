<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\ContactMessage;
class ContactMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name="Contact Message";
        $page_title="Contact Message";
        $messages=ContactMessage::orderBy('id','DESC')->where('status','pending')->get();
        $done_messages=ContactMessage::orderBy('id','DESC')->where('status','done')->get();
        return view('admin.web.contact-message.index',compact('messages','page_name','page_title','done_messages'));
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
        $page_name="Contact Message";
        $page_title="Contact Message";
        $message=ContactMessage::find($id);
        if($message){
            return view('admin.web.contact-message.edit',compact('message','page_name','page_title'));
        }
       else{
        return view('errors.404');
       }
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
        //
    }

    public function status_done($id){

        $status_done=\App\ContactMessage::find($id);
        $status_done->status="done";
        $status_done->save();

        return back();
    }

    public function status_pending($id){

        $status_done=\App\ContactMessage::find($id);
        $status_done->status="pending";
        $status_done->save();

        return back();
    }
}
