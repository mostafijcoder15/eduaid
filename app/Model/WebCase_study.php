<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;

class WebCase_study extends Model
{
    use Notifiable;
    use Searchable;

    protected $table = "web_case_study";

  /*  public function country(){
        return $this->belongsTo('App\Model\WebCountry','country_id','id');
    }


    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','parent_id','id');
    }*/


    public function searchableAs()
    {
        return 'web_casestudy';
    }

    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','webvisa_id','id');
    }

}
