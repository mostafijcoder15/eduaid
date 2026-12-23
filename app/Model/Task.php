<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    public function comments(){
        return $this->hasMany('App\Model\Task_comment','task_id','id');
    }
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
}
