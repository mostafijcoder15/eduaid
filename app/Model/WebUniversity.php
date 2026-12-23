<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebUniversity extends Model
{
    protected $table = "web_universities";

    public function country(){
        return $this->belongsTo('App\Model\WebCountry','country_id','id');
    }

    public function states(){
        return $this->belongsTo('App\Model\WebState','states_id','id');
    }


}
