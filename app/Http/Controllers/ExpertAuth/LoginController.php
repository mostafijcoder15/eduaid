<?php

namespace App\Http\Controllers\ExpertAuth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Hesto\MultiAuth\Traits\LogsoutGuard;
use Illuminate\Http\Request;

use App\Expert;
use Session;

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
    public $redirectTo = '/expert/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('expert.guest', ['except' => 'logout']);
    }

    public function login(Request $request)
    {
        $expert = Expert::where('email',$request->email)->first();
        if(!$expert){
            return redirect('expert')->with('error','Unknown Email address!');
        }else{
            if($expert->status == '0'){
                return redirect('expert')->with('error','Account Status is not Activated!');
            }else{
                $credentials = [
                    'email' => $request->email,
                    'password' => $request->password,
                    'status' => '1'
                ];

                if (Auth::guard('expert')->attempt($credentials)) {
                    return redirect('expert/home');
                }else{
                    return redirect('expert')->with('error','Wrong Email/Password combination');
                }
            }
        }
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('expert.auth.login');
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('expert');
    }

    public function logout(){
        Auth::guard('expert')->logout();
        return redirect('/expert');
    }
}
