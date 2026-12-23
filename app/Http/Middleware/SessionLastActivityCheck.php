<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
use Illuminate\Session\Store;
use App\User;

class SessionLastActivityCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    protected $session;
    public function __construct(Store $session){
        $this->session = $session;
    }
    public function handle($request, Closure $next)
    {
        date_default_timezone_set("Asia/Dhaka");
        $last_time = date('Y-m-d H:i:s',time());
        if(! session('lastActivityTime')){
            $this->session->put('lastActivityTime', $last_time);
        } else {
            $this->session->forget('lastActivityTime');
        }
        $user_id                =   Auth::id();
        $user                   =   User::find($user_id);
        $user->last_activity    =   $last_time;
        $user->save();
        return $next($request);
    }
}
