<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public function course_group(){
    	return $this->belongsTo('App\Model\Course_group','course_group_id','id');
    }

    public function program_type(){
    	return $this->belongsTo('App\Model\Program_type','program_type_id','id');
    }

    public function uni(){
    	return $this->belongsTo('App\Model\University','university_id','id');
    }
}
