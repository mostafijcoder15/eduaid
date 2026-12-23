<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    public function country(){
    	return $this->belongsTo('App\Model\Country','country_id','id');
    }

    public function state(){
    	return $this->belongsTo('App\Model\State','states_id','id');
    }
}
