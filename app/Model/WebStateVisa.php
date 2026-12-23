<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebStateVisa extends Model
{
    protected $table = "web_state_visas";


    public function states(){
        return $this->belongsTo('App\Model\WebState','states_id','id');
    }

    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','visatype_id','id');
    }

    public function occupation(){
        return $this->belongsTo('App\Model\WebOccupation','occupation_id','id');
    }


}
