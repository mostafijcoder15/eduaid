<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Auth;
use App\User;
use Illuminate\Support\Facades\Request;

class LogOutLog
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  Logout  $event
     * @return void
     */
    public function handle(Logout $event)
    {
        date_default_timezone_set("Asia/Dhaka");

        $segment = Request::segment(1);
        if($segment == 'logout'){
            $user_id                =   Auth::id();
            $user                   =   User::find($user_id);
            $user->active_status    =   0;
            $user->last_logout      =   date('Y-m-d H:i:s',time());
            $user->save();
        }
    }
}
