<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
    public function country(){
    	return $this->belongsTo('App\Model\Country','country_id','id');
    }

    public function parent(){
    	return $this->belongsTo('App\Model\Service','parent_id','id');
    }

    public function child(){
        return $this->hasMany('App\Model\Service','parent_id','id');
    }

    public function acc_head(){
        return $this->belongsTo('App\Model\Account_head','account_id','id');
    }

    public function users(){
        return $this->belongsToMany('App\User');
    }
}
