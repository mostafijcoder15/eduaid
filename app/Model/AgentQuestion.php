<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AgentQuestion extends Model
{
    protected $table = "agent_questions";

    public function assigned(){
    	return $this->belongsTo('App\Expert','assigned_expert','id');
    }

    public function category_data(){
    	return $this->belongsTo('App\Model\WebVisa_list','category','id');
    }

    public function user(){
    	return $this->belongsTo('App\Webstudent','user_id','id');
    }
}
