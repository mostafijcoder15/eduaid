<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebStateOccupation extends Model
{
    protected $table = "web_state_occupations";


    public function states(){
        return $this->belongsTo('App\Model\WebState','states_id','id');
    }

    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','visatype_id','id');
    }

    public function check_state($visa, $occupation, $state){
        $result =  WebStateOccupation::where('visatype_id',$visa)->where('occupations_id',$occupation)->where('states_id',$state)->first();

        if($result){
            return true;
        }else{
            return false;
        }
    }
}
