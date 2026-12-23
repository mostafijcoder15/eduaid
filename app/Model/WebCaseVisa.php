<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebCaseVisa extends Model
{
    protected $table = "web_case_visas";

    public function case_study(){
        return $this->belongsTo('App\Model\WebCase_study','web_case_id','id');
    }

    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','webvisa_id','id');
    }


}
