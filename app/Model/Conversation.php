<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $table = "conversations";


    public function admin(){
    	return $this->belongsTo('App\Webcustomer','user_id','id');
    }

    public function customer(){
    	return $this->belongsTo('App\Webcustomer','customer_id','id');
    }

}
