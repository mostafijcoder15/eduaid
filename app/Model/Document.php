<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }
    public function service(){
        return $this->belongsTo('App\Model\Service','service_id','id');
    }

    public function country(){
    	return $this->belongsTo('App\Model\Country','market_id','id');
    }

    public function parent(){
    	return $this->belongsTo('App\Model\Service','service_id','id');
    }

    public function doc_details(){
        return $this->belongsTo('App\Model\DocumentList','document_list_id','id');
    }
}
