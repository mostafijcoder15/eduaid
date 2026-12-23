<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Journal;
use App\Model\Lead;
use Auth;
use App\User;
use App\Model\Account_head;

class TransactionController extends Controller
{
    public function create_form(){
		$credit_heads=Account_head::where('type_id',1)->get();
		$transaction_types = Account_head::where('type_id',6)->get();
		$page_name="Transaction Add";
        $page_title="Revinr CRM || Transaction Add";
        return view('admin.transaction.create',compact('page_name','page_title','debit_heads','credit_heads','transaction_types'));
    }

    public function create(Request $request){
    	$this->validate($request, 
            [
                'debit_head' => 'required',
                'credit_head' => 'required',
                'amount' => 'required|numeric',
                'date' => 'required',
                'type_id' => 'required',
            ],[
                'debit_head.required' => 'Debit Head is not Selected !',
                'credit_head.required' => 'Credit Head is not Selected !',
                'amount.numeric' => 'Amount Must Be Numeric !',
                'amount.required' => 'Amount is Required !',
                'date.required' => 'Date is Required !',
                'type_id.required' => 'Transaction Type is Required !',
            ]
        );
        $journal                 	=   new Journal;
        if($request->type_id == 39){
        	$journal->ref_id       	=	39;
        } else {
        	$journal->ref_id       	=	$request->type_id ;
        }
        $journal->debit_account     =   $request->debit_head;
        $journal->credit_account    =   $request->credit_head;
        $journal->vouchar_code      =   $request->vouchar_code;
        $journal->created_at        =   date('Y-m-d H:i:s',strtotime($request->date));
        $journal->amount            =   $request->amount;
        $journal->client_id         =   0;
        $journal->description       =   $request->description;
        $journal->created_by        =   Auth::id();
        $journal->is_approaved      =   0;
        $journal->save();
        return redirect()->action('Admin\TransactionController@create_form')->with('success','Transaction Added Successfully');
    }



    public function get_debit_head($type_id){
    	$val =0;
    	$str ='';
    	if($type_id == 39){
    		$val =50;
    		$str ="<option value=".$val.">Cash In Hand</option>";
    	} else {
    		$debit_heads=Account_head::where('type_id',1)->where('id','!=',50)->get();
	        foreach($debit_heads as $debit_head){
	            $str .="<option value=". $debit_head->id.">".$debit_head->name."</option>";
	        }
    	}
        echo $str;
    }
}
