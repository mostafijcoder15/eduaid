<?php

namespace App\Http\Controllers\WebstudentAuth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Hesto\MultiAuth\Traits\LogsoutGuard;

use App\Webstudent;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers, LogsoutGuard {
        LogsoutGuard::logout insteadof AuthenticatesUsers;
    }

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    public $redirectTo = '/web-profile/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('webstudent.guest', ['except' => 'logout']);
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('webstudent.auth.login');
    }

    public function login(Request $request)
    {
        $details = Webstudent::where('email',$request->email)->first();
        if(!$details){
            return redirect('/web-profile/login')->with('error','Unknown Email address!');
        }else{
            if($details->status == '0'){
                return redirect('/web-profile/login')->with('error','Incomplete Payment Process. Account Status is not Activated!');
            }else{
                $credentials = [
                    'email' => $request->email,
                    'password' => $request->password,
                    'status' => '1'
                ];

                if (Auth::guard('webstudent')->attempt($credentials)) {
                    return redirect('/web-profile/home');
                }else{
                    return redirect('/web-profile/login')->with('error','Wrong Email/Password combination');
                }
            }
        }
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('webstudent');
    }

    public function logout(){
        Auth::guard('webstudent')->logout();
        return redirect('/web-profile/login');
    }
}
