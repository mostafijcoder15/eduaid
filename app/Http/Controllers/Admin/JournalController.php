<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Journal;
use App\Model\Lead;
use Auth;
use App\User;
use App\Model\Account_head;
use DB;

class JournalController extends Controller
{
    public function index(){

    	$journals = Journal::with(['debit','credit','purpose','client','user'])->orderBy('id','DESC')->get();
    	$msg='';
    	$account_heads=Account_head::all();
		$page_name="Journal";
        $page_title="Revinr CRM || Journal";
        return view('admin.journal.index',compact('page_name','page_title','journals','account_heads','msg'));
    }

    public function journal_search(Request $request){
    	$from 	= date('Y-m-d',strtotime($request->from));
    	$to 	= date('Y-m-d',strtotime($request->to));
    	if($request->account_head == 0){
    		$journals = Journal::with(['debit','credit','purpose','client','user'])->whereBetween('created_at',array($from,$to))->orderBy('id','DESC')->get();
    	} else {
    		$acc_id = $request->account_head;
    		$journals = Journal::with(['debit','credit','purpose','client','user'])->whereBetween('created_at',array($from,$to))->where('ref_id',$acc_id)->orWhere('debit_account',$acc_id)->orWhere('credit_account',$acc_id)->orderBy('id','DESC')->get();
    	}
    	$account_heads=Account_head::all();
    	$msg='Journal Report From'.date('F j,Y',strtotime($request->from)).' To '.date('F j,Y',strtotime($request->to));
    	if($request->account_head != 0){
    		$acc_head = Account_head::find($request->account_head);
    		$msg .=' For '.$acc_head->name;
    	}
		$page_name="Journal";
        $page_title="Revinr CRM || Journal";
        return view('admin.journal.index',compact('page_name','page_title','journals','account_heads','msg'));
    }

    public function reverse_copy(Request $req){
        $id=$req->id;
        $journal= Journal::find($id);
        $journal_new=new Journal();
        $journal_new->ref_id=$journal->ref_id;
        $journal_new->debit_account=$journal->credit_account;
        $journal_new->credit_account=$journal->debit_account;
        $journal_new->description=$req->description;
        $journal_new->amount=$journal->amount;
        $journal_new->is_approaved=0;
        $journal_new->created_by=Auth::id();
        $journal_new->client_id=$journal->client_id;
        $journal_new->created_at=date('Y-m-d H:i:s',time());
        $journal_new->save();
        return redirect()->action('Admin\JournalController@index')->with('success','Journal Reversed successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('journals')->where('id',$id)->update(array($field_name=>$value));
    }
}
