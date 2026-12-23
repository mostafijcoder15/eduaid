<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\LeadDocumentRelation;

class LeadDocumentSetting extends Model
{
    protected $table = "lead_document_setting";

    public function service(){
    	return $this->belongsTo('App\Model\Service','service_id','id');
    }

    public function check_download($lead,$service,$doc){

        $check = LeadDocumentRelation::where('lead_id',$lead)->where('service_id',$service)->where('file_id',$doc)->first();
        if($check != null){
            return $check;
        }else{
            return false;
        }
    }
}
