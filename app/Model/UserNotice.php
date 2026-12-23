<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserNotice extends Model
{
    public function user_name(){
    	return $this->belongsTo('App\User','user_id','id');
    }
}
