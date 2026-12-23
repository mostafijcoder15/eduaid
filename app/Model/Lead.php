<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Lead_document;

class Lead extends Model
{
    public function user(){
    	return $this->belongsTo('App\User','created_by','id');
    }

    public function source(){
    	return $this->belongsTo('App\Model\Lead_source','source_id','id');
    }

    public function status(){
    	return $this->belongsTo('App\Model\Lead_status','status_id','id');
    }

    public function country(){
    	return $this->belongsTo('App\Model\Country','country','id');
    }

    public function occupation(){
    	return $this->belongsTo('App\Model\Occupation','occupation','id');
    }

    public function leaddocument(){
        return $this->hasMany('App\Model\Lead_document','lead_id','id');
    }
    
    public function assigned_user(){
        return $this->belongsTo('App\User','assigned_to','id');
    }

    public function leadtag(){
        return $this->hasMany('App\Model\Lead_tag','lead_id','id');
    }
    
    public function leadservice(){
        return $this->hasMany('App\Model\Lead_service','lead_id','id');
    }

    public function check_download($lead,$doc){

        $check = Lead_document::where('lead_id',$lead)->where('document_id',$doc)->first();
        if($check != null){
            return $check->name;
        }else{
            return false;
        }
    }
    
    public function critical_user(){
        return $this->belongsTo('App\User','critical_by','id');
    }

    public function agrement_user(){
        return $this->belongsTo('App\User','agrement_by','id');
    }
    
     public function surveyer_name(){
        return $this->belongsTo('App\Model\SurveyerList','surveyer_id','id');
    }
    
    public function fca_name(){
        return $this->belongsTo('App\Model\Fca','fca_id','id');
    }
    
    public function payment_info(){
    	return $this->hasMany('App\Model\PaymentNote','lead_id','id');
    }

    
}
