<?php

namespace App\Http\Controllers\WebstudentAuth;

use App\Webstudent;
use App\Model\Lead;
use App\Model\Lead_service;
use App\Model\WebPackage;
use Illuminate\Support\Str;
use Mail;
use Validator;
use Session;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    protected $redirectTo = '/web-profile/addmoneypaypal';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('webstudent.guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:webstudents',
            'password' => 'required|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return Webstudent
     */
    protected function create(array $data)
    {
        $package_id = Session::get('to_buy');

        if($package_id != 'answer'){
            $package = WebPackage::find($package_id);

            $lead_check = Lead::where('email', $data['email'])->first();

            if($lead_check){
                $data['name'] = $lead_check->first_name;
                $data['email'] = $lead_check->email;

                $lead_id = $lead_check->id;
            }else{
                $lead = new Lead;
                $lead->first_name = $data['name'];
                $lead->email = $data['email'];
                $lead->dob = date('Y-m-d H:i:s',strtotime(str_replace("/","-",$data['dob'])));
                $lead->phone = $data['phone'];
                $lead->source_id = 4;
                $lead->assigned_to = 1;
                $lead->status_id = 1;

                $temp = Str::slug($data['name'], '-');
                if(!Lead::all()->where('slug',$temp)->isEmpty()){
                    $i = 1;
                    $newslug = $temp . '-' . $i;
                    while(!Lead::all()->where('slug',$newslug)->isEmpty()){
                        $i++;
                        $newslug = $temp . '-' . $i;
                    }
                    $temp =  $newslug;
                }


                $lead->slug = $temp;
                $lead->created_by  =  1;
                $lead->is_client  =  1;
                $lead->save();

                $lead_id = $lead->id;

                $service = new Lead_service;
                $service->lead_id = $lead->id;
                if($package->package_for == 'Skilled-Migration'){
                    $service->service_id = 3;
                }else{
                    $service->service_id = 9;
                }
                $service->save();
            }

            $subject = 'Account Registration';
            $from = 'immigration@eduaid.net';
            $to = $data['email'];

            $value['name'] = $data['name'];
            $value['email'] = $data['email'];
            $value['password'] = $data['password'];
            $value['login_link'] = url('/web-profile/login');


            Mail::send('site.email_template.register', $value, function ($message) use ($subject, $to, $from) {
                $message->from($from);
                $message->to($to)->subject($subject);
            });

            return Webstudent::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'status' => 0,
                'lead_id' => $lead_id,
                'current_plan' => $package_id,
                'ask_agent' => 0,
                'password' => bcrypt($data['password']),
            ]);

        }else{

            $subject = 'Account Registration';
            $from = 'immigration@eduaid.net';
            $to = $data['email'];

            $value['name'] = $data['name'];
            $value['email'] = $data['email'];
            $value['password'] = $data['password'];
            $value['login_link'] = url('/web-profile/login');


            Mail::send('site.email_template.register', $value, function ($message) use ($subject, $to, $from) {
                $message->from($from);
                $message->to($to)->subject($subject);
            });
            
            return Webstudent::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'status' => 0,
                'lead_id' => 0,
                'current_plan' => 0,
                'ask_agent' => 0,
                'password' => bcrypt($data['password']),
            ]);
        }
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm()
    {
        return view('webstudent.auth.register');
    }

    /**
     * Get the guard to be used during registration.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('webstudent');
    }
}
