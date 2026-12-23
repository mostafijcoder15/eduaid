<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
class User extends Authenticatable{

    use Notifiable;
    use EntrustUserTrait;

    protected $fillable = [
        'name', 'email', 'password','created_by','allowed_user',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function user_name(){
        return $this->belongsTo('App\User', 'created_by');
    }

    public function services(){
        return $this->belongsToMany('App\Model\Service');
    }

}
