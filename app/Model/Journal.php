<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    function debit()
    {
    	return $this->belongsTo('App\Model\Account_head','debit_account');
    }

    function credit()
    {
        return $this->belongsTo('App\Model\Account_head','credit_account');
    }

   	function user()
   	{
    	return $this->belongsTo('App\User','created_by');
   	}

    function purpose()
    {
        return $this->belongsTo('App\Model\Account_head','ref_id');
    }
    
    function client()
    {
        return $this->belongsTo('App\Model\Lead','client_id','id');
    }
}
