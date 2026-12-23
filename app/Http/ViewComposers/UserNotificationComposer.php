<?php

namespace App\Http\ViewComposers;
use Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Notification;

class UserNotificationComposer{
    public function compose(View $view){

		$user = Auth::user();

        $notifications = $user->notifications->take(5);
        $unreadnotifications = $user->unreadnotifications;

        $view->with('notifications',$notifications);
        $view->with('unreadnotifications',$unreadnotifications);
    }
}

?>