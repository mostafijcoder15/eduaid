<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebKnowledgeVisa extends Model
{
    protected $table = "web_knowledge_visas";

    public function knowledge(){
       return $this->belongsTo('App\Model\WebKnowledge','web_knowledges_id','id');
    }

    public function visatype(){
        return $this->belongsTo('App\Model\WebVisa_list','webvisa_id','id');
    }


}
