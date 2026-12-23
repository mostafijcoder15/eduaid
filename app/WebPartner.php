<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WebPartner extends Model
{
    public function country(){
    	return $this->belongsTo('App\Model\Country','country_id','id');
    }
}
