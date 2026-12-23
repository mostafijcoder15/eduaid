<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Service_status extends Model
{
    public function service(){
    	return $this->belongsTo('App\Model\Service','service_id','id');
    }

    public function lead_service_status(){
    	return $this->belongsTo('App\Model\Lead_service','service_id','id');
    }
}
