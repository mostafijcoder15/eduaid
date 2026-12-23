<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Activity_log extends Model
{
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }

    public function task(){
    	return $this->belongsTo('App\Model\Task','task_id','id');
    }

    public function lead(){
    	return $this->belongsTo('App\Model\Lead','lead_id','id');
    }
}
