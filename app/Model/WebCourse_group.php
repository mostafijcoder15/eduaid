<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebCourse_group extends Model
{
    //
    
    protected $table = "web_course_groups";
     public function web_program_types()
	{
	    return $this->belongsTo('App\Model\WebProgram_type', 'program_type_id','id');
	}
}
