<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Journal;
use App\Model\Lead;
use Auth;
use App\User;
use App\Model\Account_head;

class ExpanseController extends Controller
{
    public function create_form(){
    	
		$debit_heads=Account_head::where('type_id',2)->get();

		$credit_heads=Account_head::where('type_id',1)->get();
		$page_name="Expanse Add";
        $page_title="Revinr CRM || Expanse Add";
        return view('admin.expanse.create',compact('page_name','page_title','debit_heads','credit_heads'));
    }

    public function create(Request $request){
    	$this->validate($request, 
            [
                'debit_head' => 'required',
                'credit_head' => 'required',
                'amount' => 'required|numeric',
                'date' => 'required',
            ],[
                'debit_head.required' => 'Debit Head is not Selected !',
                'credit_head.required' => 'Credit Head is not Selected !',
                'amount.numeric' => 'Amount Must Be Numeric !',
                'amount.required' => 'Amount is Required !',
                'date.required' => 'Date is Required !',
            ]
        );
        $journal                 	=   new Journal;
        $journal->ref_id            =	$request->debit_head;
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
        return redirect()->action('Admin\ExpanseController@create_form')->with('success','Expanse Added Successfully');
    }

    public function expanse_report(){
        $credit_heads=Account_head::where('type_id',2)->get();
        $msg='';
        $expanse_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',2);
            })->orderBy('id','DESC')
            ->get();
        $page_name="Expanse Report";
        $page_title="Revinr CRM || Expanse Report";
        return view('admin.expanse.index',compact('page_name','page_title','credit_heads','expanse_data','msg'));
    }

    public function expanse_search(Request $request){
        $from   = date('Y-m-d',strtotime($request->from));
        $to     = date('Y-m-d',strtotime($request->to));
        $msg='';
        $credit_heads=Account_head::where('type_id',2)->get();
        if($request->credit_head != 0){
            $expanse_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',2);
            })
            ->whereBetween('created_at',array($from,$to))
            ->orWhere('ref_id',$request->credit_head)
            ->orWhere('debit_account',$request->credit_head)
            ->orWhere('credit_account',$request->credit_head)
            ->orderBy('id','DESC')
            ->get();

        } else {
            $expanse_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',2);
            })->whereBetween('created_at',array($from,$to))->orderBy('id','DESC')
            ->get();
        }
        $msg='Expanse Report From '.date('F j,Y',strtotime($request->from)).' To '.date('F j,Y',strtotime($request->to));
        if($request->credit_head != 0){
            $acc_head = Account_head::find($request->credit_head);
            $msg .=' For '.$acc_head->name;
        }
        $page_name="Expanse Report";
        $page_title="Revinr CRM || Expanse Report";
        return view('admin.expanse.index',compact('page_name','page_title','credit_heads','expanse_data','msg'));
    }
}
