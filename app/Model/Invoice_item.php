<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Invoice_item extends Model
{
    function invoice()
   	{
   		return $this->belongsTo('App\Model\Invoice','invoice_id','id');
   	}

   	function service()
   	{
   		return $this->belongsTo('App\Model\Service','service_id','id');
   	}
   	function currency()
   	{
   		return $this->belongsTo('App\Model\Currency','currency','id');
   	}

      function cur()
      {
         return $this->belongsTo('App\Model\Currency','currency','id');
      }
}
