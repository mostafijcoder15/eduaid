<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Lead_remark extends Model
{
    public function rmk_user(){
        return $this->belongsTo('App\User','created_by');
    }
}
