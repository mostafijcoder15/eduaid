<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ExpertCategory extends Model
{
    protected $table = "expert_categories";

    public function user(){
    	return $this->belongsTo('App\Expert','expert_id','id');
    }

    public function category(){
    	return $this->belongsTo('App\Model\WebVisa_list','category_id','id');
    }
}
