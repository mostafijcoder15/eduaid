<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
   protected $table = "invoices";
    function user()
   	{
   		return $this->belongsTo('App\User','created_by','id');
   	}

   	function items()
   	{
   		return $this->hasMany('App\Model\Invoice_item','invoice_id');
   	}

   	function client()
   	{
   		return $this->belongsTo('App\Model\Lead','client_id','id');
   	}

      function conv_rate()
      {
         return $this->belongsTo('App\Model\Currency','currency','id');
      }
}
