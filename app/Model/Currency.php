<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    public function country(){
    	return $this->belongsTo('App\Model\Country','country_id','id');
    }
}
