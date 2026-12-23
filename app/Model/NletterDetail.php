<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class NletterDetail extends Model
{
	public $timestamps = false;
    protected $fillable =['nletter_id','serial','details','image'];
}
