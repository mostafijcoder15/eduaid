<?php
namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class WebSemister extends Model
{
    protected $table = "web_semisters";

    public function country()
	{
	    return $this->belongsTo('App\Model\WebCountry', 'country_id','id');
	}
}
