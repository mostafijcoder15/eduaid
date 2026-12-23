<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebMigration_summary extends Model
{
    //
    protected $table = "web_migration_summaries";


    public function country(){
        return $this->belongsTo('App\Model\WebCountry','country_id','id');
    }
    
}
