<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Lead_status extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
}
