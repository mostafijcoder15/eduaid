<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Journal;
use App\Model\Lead;
use Auth;
use App\User;
use App\Model\Account_head;

class RevenueController extends Controller
{
    public function create_form(){
    	if(Auth::id()==1)
		{
			$clients = Lead::where('is_client',1)->orderBy('id','DESC')->get(['id','first_name','last_name']);
		}
		else
		{
			$clients = Lead::where('is_client',1)->where('created_by',Auth::id())->orderBy('id','DESC')->get(['id','first_name','last_name']);
		}
		$debit_heads=Account_head::where('type_id',1)->get();

		$credit_heads=Account_head::where('type_id',4)->get();
		$page_name="Revenue Add";
        $page_title="Revinr CRM || Revenue Add";
        return view('admin.revenue.create',compact('clients','page_name','page_title','debit_heads','credit_heads'));
		
    }

    public function create(Request $request){
    	$this->validate($request, 
            [
                'debit_head' => 'required',
                'credit_head' => 'required',
                'date' => 'required',
                'amount' => 'required|numeric',
                'client_id' => 'required',
            ],[
                'debit_head.required' => 'Debit Head is not Selected !',
                'credit_head.required' => 'Credit Head is not Selected !',
                'date.required' => 'Date is Required !',
                'amount.numeric' => 'Amount Must Be Numeric !',
                'amount.required' => 'Amount is Required !',
                'client_id.required' => 'No Client Selected !',
            ]
        );
        $journal                 	=   new Journal;
        $journal->ref_id            =	$request->credit_head;
        $journal->debit_account     =   $request->debit_head;
        $journal->credit_account    =   $request->credit_head;
        $journal->vouchar_code      =   $request->vouchar_code;
        $journal->created_at        =   date('Y-m-d H:i:s',strtotime($request->date));
        $journal->amount            =   $request->amount;
        $journal->client_id         =   $request->client_id;
        $journal->description       =   $request->description;
        $journal->created_by        =   Auth::id();
        $journal->is_approaved      =   0;
        $journal->save();
        return redirect()->action('Admin\RevenueController@create_form')->with('success','Revenue Added Successfully');
    }

    public function revenue_report(){
        $credit_heads=Account_head::where('type_id',4)->get();
        $msg='';
        if(Auth::id()==1)
        {
            $clients = Lead::where('is_client',1)->orderBy('id','DESC')->get(['id','first_name','last_name']);
        }
        else
        {
            $clients = Lead::where('is_client',1)->where('created_by',Auth::id())->orWhere('assigned_to',Auth::id())->orderBy('id','DESC')->get(['id','first_name','last_name']);
        }
        $revenue_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',4);
            })->orderBy('id','DESC')
            ->get();
        $page_name="Revenue Report";
        $page_title="Revinr CRM || Revenue Report";
        return view('admin.revenue.index',compact('page_name','page_title','credit_heads','revenue_data','msg','clients'));
    }

    public function revenue_search(Request $request){
        $from   = date('Y-m-d',strtotime($request->from));
        $to     = date('Y-m-d',strtotime($request->to));
        $msg='';
        if(Auth::id()==1)
        {
            $clients = Lead::where('is_client',1)->orderBy('id','DESC')->get(['id','first_name','last_name']);
        }
        else
        {
            $clients = Lead::where('is_client',1)->where('created_by',Auth::id())->orWhere('assigned_to',Auth::id())->orderBy('id','DESC')->get(['id','first_name','last_name']);
        }
        $credit_heads=Account_head::where('type_id',2)->get();
        if($request->credit_head != 0 && $request->client_id ==0){
            $revenue_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',4);
            })
            ->whereBetween('created_at',array($from,$to))
            ->orWhere('ref_id',$request->credit_head)
            ->orWhere('debit_account',$request->credit_head)
            ->orWhere('credit_account',$request->credit_head)
            ->orderBy('id','DESC')
            ->get();

        } else if($request->credit_head == 0 && $request->client_id !=0){
            $revenue_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',4);
            })
            ->whereBetween('created_at',array($from,$to))
            ->where('client_id',$request->client_id)
            ->orderBy('id','DESC')
            ->get();
        } else if($request->credit_head != 0 && $request->client_id !=0) {
            $revenue_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',4);
            })
            ->whereBetween('created_at',array($from,$to))
            ->orWhere('ref_id',$request->credit_head)
            ->orWhere('debit_account',$request->credit_head)
            ->orWhere('credit_account',$request->credit_head)
            ->where('client_id',$request->client_id)
            ->orderBy('id','DESC')
            ->get();
        } else{
            $revenue_data=Journal::with(['purpose','credit'])
            ->where('is_approaved',1)
            ->whereHas('purpose', function($q){
                $q->where('type_id', '=',4);
            })
            ->whereBetween('created_at',array($from,$to))
            ->orderBy('id','DESC')
            ->get();
        }
        $msg='Revenue Report From '.date('F j,Y',strtotime($request->from)).' To '.date('F j,Y',strtotime($request->to));
        if($request->credit_head != 0){
            $acc_head = Account_head::find($request->credit_head);
            $msg .=' For '.$acc_head->name;
        }
        $page_name="Revenue Report";
        $page_title="Revinr CRM || Revenue Report";
        return view('admin.revenue.index',compact('page_name','page_title','credit_heads','revenue_data','msg','clients'));
    }
}
