<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Nletter extends Model
{
    protected $fillable =['id','title','slug','image','status'];

    public function get_news_details(){

    	return $this->hasMany('App\Model\NletterDetail','nletter_id')->orderBy('id','ASC')->limit(1);
    }

    public function news_details(){

    	return $this->hasMany('App\Model\NletterDetail','id','nletter_id');
    }
}
