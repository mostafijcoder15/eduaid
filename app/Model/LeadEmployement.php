<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LeadEmployement extends Model
{
    protected $fillable= ['lead_id','is_spouse','designation','job_category_department','duration','company','company_address'];
}
