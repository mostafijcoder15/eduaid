<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Account_head extends Model
{
    public function parent(){
    	return $this->belongsTo('App\Model\Account_head','parent_id','id');
    }

    public function acc_type(){
    	return $this->belongsTo('App\Model\Account_type','type_id','id');
    }
}
