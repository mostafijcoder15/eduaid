<?php

namespace App\Model;

use Zizaco\Entrust\EntrustRole;
class Role extends EntrustRole
{
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
}
