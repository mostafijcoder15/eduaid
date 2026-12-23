<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\PreRegister;
class PreRegistration extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$page_name      =   "Pre Registration";
		$page_title     =   "eduaid WEB || Pre Registration";
		$p_registrations=PreRegister::orderBy('id','DESC')->get();
		return view('admin.web.pre-registration.index',compact('page_name','page_title','p_registrations'));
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
		
		$page_name      =   "Edit Pre Registration";
		$page_title     =   "eduaid WEB || Edit Pre Registration";
		
		$data=PreRegister::find($id);
		return view('admin.web.pre-registration.edit',compact('page_name','page_title','data'));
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
			'name' => 'required|max:190',
			'number' => 'required|max:190',
			//'email' => 'required|max:190',
			//'pref_country' => 'required|max:190',
			//'file' => 'required|max:190',
		   // 'msg' => 'required|max:1000',

		]);
		  
		$pre_register=PreRegister::find($id);
		$pre_register->name=$request->name;
		$pre_register->contact=$request->number;
		$pre_register->pref_country=$request->pref_country;
		
		if(!empty($request->pref_service)){
			$pre_register->pref_service=$request->pref_service;
		}

		
	   
		$pre_register->status=1;

		if(isset($request->email) && !empty($request->email)){
			$request->validate([
				'email' => 'required|max:190|',
			]);
			$pre_register->email=$request->email;
		}
		

		if($request->attached_file !=''){
			$this->validate(request(),[ 
				'attached_file.*' => 'required|mimes:jpeg,bmp,png,pdf,doc,docx|size:5120',
			]);
			
			$destinationPath =   public_path('/site/pre-register-attached');
			$file = $request->attached_file;
			$ext = $request->attached_file->getClientOriginalExtension();
			$fileName = date('Y_m_d_H_i').'_'.rand(100,10000).'.'.$ext;
			if(file_exists($destinationPath.'/'.$fileName)){
				@unlink($destinationPath.'/'.$fileName);
			}
			$file->move($destinationPath, $fileName);
			$pre_register->file = $fileName;
		}

		if(isset($request->msg) && !empty($request->msg)){
			$request->validate([
				'msg' => 'required|max:1000',
			]);
			$pre_register->message=$request->msg;
		}
		$pre_register->update();
		return redirect()->route('pre-registration.index')->with('success','Successfully Updated');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		return ('Deleted');
	}
	public function delete($id)
	{
		$data=PreRegister::find($id);
		$data->delete();
		return redirect()->back()->with('success','Successfully Deleted');
	}
}
