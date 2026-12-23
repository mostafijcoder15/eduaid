<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;

class WebVisa_list extends Model
{

    use Notifiable;
    use Searchable;

    protected $table = "web_visa_types";

    public function country(){
        return $this->belongsTo('App\Model\WebCountry','country_id','id');
    }


    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','parent_id','id');
    }

    public function related_visa(){
        return $this->hasMany('App\Model\WebRelatedVisa','web_visalist_id');
    }


    public function web_related_visa(){
        return $this->hasMany('App\Model\WebRelatedVisa','web_visalist_id' , 'id');
    }



    public function childs(){
        return $this->hasMany('App\Model\WebVisa_list','parent_id');
    }

    public function searchableAs()
    {
        return 'web_visa';
    }


}
