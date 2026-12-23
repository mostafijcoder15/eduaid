<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Lead_note extends Model
{
    public function note_user(){
        return $this->belongsTo('App\User','created_by');
    }
}
