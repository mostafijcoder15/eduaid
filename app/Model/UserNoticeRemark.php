<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserNoticeRemark extends Model
{
   public function user_name(){
    	return $this->belongsTo('App\User','added_by','id');
    }
}
