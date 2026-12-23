<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LeadEducation extends Model
{
	protected $table ="lead_educations";
    protected $fillable =['lead_id','is_spouse','edu_name','subject','result','university_id','level_id','paasing_year'];


     public function university(){
        return $this->belongsTo('App\Model\LocalUniversity','university_id');
    }

    public function level(){
        return $this->belongsTo('App\Model\LocalUniversity','university_id');
    }
}
