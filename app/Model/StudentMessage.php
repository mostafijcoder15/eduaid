<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StudentMessage extends Model
{
    protected $table = "student_messages";

    
    public function conversation(){
    	return $this->belongsTo('App\Model\StudentConversation','conversation_id','id');
    }

}
