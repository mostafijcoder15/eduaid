<?php

namespace App\Http\Controllers;

use App\Model\Account_head;
use App\Model\Activity_log;
use App\Model\Currency;
use App\Model\Invoice;
use App\Model\Invoice_item;
use App\Model\Journal;
use App\Model\Lead;
use App\Model\Task;
use App\User;
use Auth;
use App\Model\Service;
use App\Model\UserNotice;
use App\Model\Service_status;
use App\Model\Lead_service;
use Illuminate\Http\Request;
use Session;
use DB;

class TestApiHitController extends Controller
{
    public function getLeadCreate(Request $request)
    {
        $file = $request->file('aus_file');

        if($file){
	        $destinationPath = 'uploads';
	        $file->move($destinationPath,$file->getClientOriginalName());
	    }
    }

}
