<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LocalUniversity extends Model
{
    
    public function get_country(){
    	return $this->belongsTo('App\Model\Country','country_id');
    }
}
