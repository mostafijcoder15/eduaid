<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ComposerServiceProvider extends ServiceProvider{

    public function boot(){ 
        
        view()->composer('admin.layout.master','App\Http\ViewComposers\UserNotificationComposer');

    }
    

    public function register(){}
    

}
