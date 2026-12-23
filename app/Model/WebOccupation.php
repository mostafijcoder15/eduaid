<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;

class WebOccupation extends Model
{
    use Notifiable;
    use Searchable;

    protected $table = "web_occupations";


    public function states(){
        return $this->belongsTo('App\Model\WebState','states_id','id');
    }

    public function country(){
        return $this->belongsTo('App\Model\WebVisa_list','visatype_id','id');
    }


    public function searchableAs()
    {
        return 'web_occupation';
    }

}
