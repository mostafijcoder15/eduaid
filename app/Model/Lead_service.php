<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Lead_service extends Model
{
    //
    public function current_status(){
    	return $this->belongsTo('App\Model\Service_status','service_id');
    }

    public function service(){
    	return $this->belongsTo('App\Model\Service','service_id','id');
    }
}
