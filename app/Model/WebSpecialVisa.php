<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebSpecialVisa extends Model
{
    protected $table = "web_special_visas";

    public function country(){
        return $this->belongsTo('App\Model\WebCountry','country_id','id');
    }

    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','parent_id','id');
    }


}
