<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;

class WebDocument extends Model
{



    protected $table = "webcustomerdocuments";


    public function customer(){
        return $this->belongsTo('App\Webcustomer','web_customer_id','id');
    }



}
