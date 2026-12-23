<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Course_group extends Model
{



    public function program_type(){
    	return $this->belongsTo('App\Model\Program_type','program_type_id','id');
    }
}
