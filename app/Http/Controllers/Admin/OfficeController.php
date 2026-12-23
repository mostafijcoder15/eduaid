<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Office;

class OfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_name      =   "Office ";
        $page_title     =   "eduaid WEB || Offices";
        $offices = Office::orderBy('name', 'ASC')->get();
        return view('admin.office.index', compact('page_name','page_title','offices'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Office ";
        $page_title     =   "eduaid WEB || Offices";
        return view('admin.office.create', compact('page_name','page_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:offices',
            'phone' => 'required',
            'telephone' => 'required',
            'address' => 'required',
        ]);

        $office = new Office;

        $office->name = $request->input('name');
        $office->email = $request->input('email');
        $office->phone = $request->input('phone');
        $office->telephone = $request->input('telephone');
        $office->address = $request->input('address');

        $office->save();

        return redirect()->action('Admin\OfficeController@index')->with('success','Successfully Added!');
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
        $page_name      =   "Office ";
        $page_title     =   "eduaid WEB || Offices";
        $office=Office::find($id);

        return view('admin.office.edit', compact('page_name','page_title','office'));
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
        $request->validate([
            //'email' => 'email|unique: offices, email'.$id
        ]);

        $office=Office::find($id);

        $office->name = $request->input('name');
        $office->email = $request->input('email');
        $office->phone = $request->input('phone');
        $office->telephone = $request->input('telephone');
        $office->address = $request->input('address');

        $office->update();

        return redirect()->action('Admin\OfficeController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Office::find($id)->delete();
        return redirect()->action('Admin\OfficeController@index')->with('success','Successfully Deleted!');
    }

    public function status(Request $request,$id){
        $office=Office::find($id);
        if(isset($request->status)){
            $office->status=1;
            $office->save();
            return redirect()->back()->with('success','Status Activate Successfully !');
        }
        else{
             $office->status=0;
             $office->save();
             return redirect()->back()->with('success','Status Deactivate Successfully !');
        }
    }
}
