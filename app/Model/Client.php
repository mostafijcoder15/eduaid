<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    public function counselor(){
        return $this->belongsTo('App\User','counselor','id');
    }
}
