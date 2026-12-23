<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebState extends Model
{
    protected $table = "web_states";


    public function country(){
        return $this->belongsTo('App\Model\WebCountry','country_id','id');
    }


}
