<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Lead_source extends Model
{
	protected $table = "lead_sources";
	
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
}
