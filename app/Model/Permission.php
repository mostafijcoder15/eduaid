<?php

namespace App\Model;

use Zizaco\Entrust\EntrustPermission;

class Permission extends EntrustPermission
{
    //
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
}
