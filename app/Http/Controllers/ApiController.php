<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\InformAppointment;

class ApiController extends Controller{

	public function counsellor(Request $request, $office_id){

		return \App\User::has('services')->with(['services'])->where([
			'status'=>1,
			'active_status'=>1,
			'office_id'=>$office_id
		])->get();

	}

	public function appointment(Request $request){

		//\Log::info($request->all());
		//die;

		$rules=[
			'full_name'=>"required",
			'email'=>"nullable",
			'contact_number'=>"required",
			'preferred_country'=>"required",
			'service_id'=>"required",
			'office_id'=>"required",
			'counsellor_id'=>"required",
			'message'=>"nullable"
		];

		$messages=[];

		$validator = \Validator::make($request->all(), $rules, $messages);

		if($validator->fails()) {
			return response()->json($validator->errors(), 422);
		}

		$appointment=new \App\Model\Appointment;

		$appointment->fill($request->all());

		if($appointment->save()){

			$todays_appointments=\App\Model\Appointment::whereDate(
				'created_at', \Carbon\Carbon::now()->toDateString()
			)->where([
				'office_id'=>$appointment->office_id
			])->count();

            $appointment->appointment_number='000'.$todays_appointments;
            $appointment->save();

            /*
            Mail::to('asraful3161@gmail.com')
            	->queue(new InformAppointment($appointment));
            */

            $sms_number=NULL;
            
            if($appointment->counsellor()->exists()){

            	$sms_number=$appointment->counsellor->mobile;

            	Mail::to($appointment->counsellor->email)
            	->queue(new InformAppointment($appointment));

            }elseif($appointment->office()->exists() && $appointment->office->email){

            	$sms_number=$appointment->office->phone;

            	Mail::to($appointment->office->email)
            	->queue(new InformAppointment($appointment));

            }


            /*Code to send sms*/

            if($sms_number){

	            $sms_text="An appointment request is been created. Appointment Number: {$appointment->appointment_number}, From: {$appointment->full_name}";

		        $client=new \GuzzleHttp\Client;

	            $client->request('GET', 'http://bdhorizon.com/httpapi/sendsms',[
	                'query'=>[
	                    'userId'=>config('sms.user_id'),
	                    'password'=>config('sms.password'),
	                    'smsText'=>$sms_text,
	                    'commaSeperatedReceiverNumbers'=>$sms_number
	                ]
	            ]);

            }

            /*End of code to send sms*/
            

			return response(['msg'=>'Appointment created successfully!. Your serial number is: '.$appointment->appointment_number], 201);

		}

		return response(['msg'=>'Sorry!, failed to submit data. Please try again later.'], 409);

	}

}
