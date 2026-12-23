<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AppointmentNote extends Model
{
  	 public function appointment(){
    	return $this->belongsTo('App\Model\Appointment','apt_id','id');
    }

 	public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
}
