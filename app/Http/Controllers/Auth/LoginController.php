<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Model\User_log;
use Auth;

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

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    function authenticated(Request $request, $user)
    {
        date_default_timezone_set("Asia/Dhaka");
        $user->last_login = date('Y-m-d H:i:s',time());
        $user->last_login_ip = $request->getClientIp();
        $user->active_status = 1;
        $user->save();

        $user_log                   =   new User_log;
        $user_log->user_id          =   $user->id;
        $user_log->last_login       =   $user->last_login;
        $user_log->last_login_ip    =   $user->last_login_ip;
        $user_log->save();
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}
