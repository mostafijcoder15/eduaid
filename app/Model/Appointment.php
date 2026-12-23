<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model{

	protected $guarded=['id'];

	public function counsellor(){
		return $this->belongsTo('App\User', 'counsellor_id');
	}

	public function office(){
		return $this->belongsTo('App\Model\Office', 'office_id');
	}

	public function service(){
		return $this->belongsTo('App\Model\Service', 'service_id');
	}

	public function notes(){

	return $this->hasMany('App\Model\AppointmentNote','apt_id');
	}

}
