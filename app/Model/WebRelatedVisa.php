<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebRelatedVisa extends Model
{
    protected $table = "web_related_visas";

    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','webvisa_id','id');
    }





}
