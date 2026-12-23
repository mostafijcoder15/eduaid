<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebCourse extends Model
{
    protected $table = "web_courses";

    public function university(){
        return $this->belongsTo('App\Model\WebUniversity','university_id','id');
    }

    public function program(){
        return $this->belongsTo('App\Model\WebProgram_type','program_type_id','id');
    }
}
