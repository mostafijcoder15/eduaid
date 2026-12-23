<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = "messages";


    public function conversation_details(){
    	return $this->belongsTo('App\Model\Conversation','conversation_id','id');
    }

}
