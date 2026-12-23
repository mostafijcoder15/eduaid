<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Account_head;
use App\Model\Currency;
use App\Model\Invoice;
use App\Model\Invoice_item;
use App\Model\Journal;
use App\Model\Lead;
use App\Model\Service;
use App\User;
use Auth;
use Illuminate\Http\Request;

use Mail;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $req)
    {
        $query=(new Invoice)->newQuery();

        $query->with(['items','items.service','client','user','conv_rate']);

        $data['code']='';
        $data['status']='';
        $data['sel_client']='';
        $data['sel_counsellor']='';
        $user=Auth::user();
        if($user->hasRole('Counselor'))
        {
            $uid=\Auth::user()->id;
            $query->where('created_by',$uid);
        }
        //dd($query);
        if($req->has('code'))
        {
            $data['code']=$req->has('code');
            if(!empty($req->code))
            {
                $query->where('invoice_code',$req->code);
            }
        }

        if($req->has('status'))
        {
            $data['status']=$req->status;

            if($req->status=='0' || $req->status=='1')
            {
                $query->where('status',$req->status);


            }
        }

        if($req->has('overdue'))
        {
            $query->where(\DB::raw("MONTH(due_date)"),'<=',\DB::raw('MONTH(NOW())'));
            $query->where('due_date','<',\DB::raw('NOW()'));
        }

        if($req->has('client'))
        {
            $data['sel_client']=$req->client;
            if(!empty($req->client))
            {
                $query->where('client_id',$req->client);
            }
        }

        if($req->has('counsellor'))
        {
            $data['sel_counsellor']=$req->counsellor;
            if(!empty($req->counsellor))
            {
                $query->where('created_by',$req->counsellor);
            }
        }

        //dd($req->all());
        $data['invoices']=$query->orderBy('id','desc')->get();

        $data['account_types']=Account_head::where('type_id',1)->get();
        if(\Auth::id() !=1)
        {
            $uid=\Auth::user()->id;
            $data['clients']=Lead::where('is_client',1)->where('created_by','=',$uid)->where('assigned_to','=',$uid)->orderBy('first_name','asc')->get(['id','first_name']);
            $data['counsellors']=User::where('id',$uid)->orderBy('name','asc')->get();
        }
        else
        {
            $data['counsellors']=User::orderBy('name','asc')->get();
            $data['clients']=Lead::where('is_client',1)->orderBy('first_name','asc')->get(['id','first_name']);
        }
        $data['account_heads']=Account_head::where('type_id',1)->orWhere('id',50)->orderBy('name','asc')->get();
        $data['page_name']="Invoices";
        $data['page_title']="Revinr CRM || Invoices";

        //dd($data['invoices']);
        return view('admin.invoice.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['code']=$this->generate_inv_id();
        if(!\Auth::user()->can('All'))
        {
            $uid=Auth::user()->id;
            $data['clients']=Lead::where('assigned_to',$uid)->orderBy('first_name','asc')->get(['id','first_name']);
        }
        else
        {
            $data['clients']=Lead::where('is_client',1)->orderBy('first_name','asc')->get(['id','first_name']);
        }
        //$data['companies']=CompanyModel::where('display',1)->orderBy('name','asc')->get(['id','name']);
        $data['services']=Service::orderBy('name','asc')->get(['id','name']);
        $data['currencies']=Currency::orderBy('id','asc')->get(['id','short_code']);
        $data['page_name']="Invoice Create";
        $data['page_title']="Revinr CRM || Invoice Create";
        return view('admin.invoice.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $req)
    {
        $this->validate($req,[
            'invoice_code'=>'required|unique:invoices'
        ]);

        $tax=0;
        $code=$req->get('invoice_code');
        $invoice=new Invoice;
        if($req->has('has_tax'))
        {
            $tax=$req->get('has_tax');
        }
        $invoice->invoice_code=$code;
        $invoice->client_id=$req->get('client');
        $invoice->invoice_date=date('Y-m-d H:i:s',strtotime($req->get('invoice_date')));
        $invoice->due_date=date('Y-m-d H:i:s',strtotime($req->get('due_date')));
        $invoice->notes=$req->get('note');
        $invoice->po_no='';
        $invoice->currency=$req->get('ddl_ttl_currency');
        $coversion = Currency::find($req->get('ddl_ttl_currency'));
        $invoice->total_amount=$req->get('total_amount')/$coversion->rate;
        $invoice->total_paid=$req->get('total_pay')/$coversion->rate;
        $invoice->tax=$req->get('tax');
        $invoice->vat=$req->get('vat');
        $invoice->created_by=\Auth::user()->id;
        $invoice->status=0;
        $invoice->has_tax=$tax;

        $saved=$invoice->save();


        if($saved)
        {
            $service=$req->get('service');
            $payable=$req->get('payable_amount');
            $paid=$req->get('paid_amount');
            $particular=$req->get('particular');
            $ddl_currency=$req->get('ddl_currency');
            $payable_amount=$req->get('payable_amount');
            if(count($payable)>0)
            {
                $indx=0;
                foreach($payable as $row){
                    $items=new Invoice_item;
                    $items->invoice_id=$invoice->id;
                    $items->particular=$particular[$indx];
                    $items->service_id=$service[$indx];
                    $items->payable_amount=$payable[$indx];
                    $items->paid_amount=$paid[$indx];
                    $items->currency=$ddl_currency[$indx];
                    $items->save();
                    $indx++;
                }
            }
            $this->invoice_created_email($invoice->id);

        }
        return redirect()->back()->with('success','Invoice Created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $inv=Invoice::with(['items','items.service','items.currency','client','user','conv_rate'])->orderBy('id','desc')->find($id);

        $data['invoice']=$inv;
        $data['layout']='70%';
        //dd($inv);
        return view('admin.invoice.preview',$data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $invoice = Invoice::with(['items','items.service','client','user','conv_rate'])->where('id',$id)->first();
        if(\Auth::id() !=1)
        {
            $uid=\Auth::user()->id;
            $clients=Lead::where('created_by','=',$uid)->where('is_client',1)->where('assigned_to','=',$uid)->orderBy('first_name','asc')->get(['id','first_name']);
        }
        else
        {
            $clients=Lead::where('is_client',1)->orderBy('first_name','asc')->get(['id','first_name']);
        }

        //$data['companies']=CompanyModel::where('display',1)->orderBy('name','asc')->get(['id','name']);
        $services=Service::orderBy('name','asc')->get(['id','name']);
        $currencies=Currency::orderBy('id','asc')->get(['id','short_code']);
        $page_name="Invoice Edit";
        $page_title="Revinr CRM || Invoice Edit";
        //dd($invoice);
        return view('admin.invoice.edit',compact('invoice','clients','services','currencies','page_name','page_title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $req, $id)
    {
        $this->validate($req,[
            'invoice_code'=>'required'
        ]);

        $code=$req->get('invoice_code');
        $invoice=Invoice::find($id);
        $tax=0;
        if($req->has('has_tax'))
        {
            $tax=$req->get('has_tax');
        }
        $invoice->invoice_code=$code;
        $invoice->client_id=$req->get('client');
        $invoice->invoice_date=date('Y-m-d H:i:s',strtotime($req->get('invoice_date')));
        $invoice->due_date=date('Y-m-d H:i:s',strtotime($req->get('due_date')));
        $invoice->notes=$req->get('note');
        $invoice->po_no='';
        $invoice->currency=$req->get('ddl_ttl_currency');
        $coversion = Currency::find($req->get('ddl_ttl_currency'));
        $invoice->total_amount=$req->get('total_amount')/$coversion->rate;
        $invoice->total_paid=$req->get('total_pay')/$coversion->rate;
        $invoice->tax=$req->get('tax');
        $invoice->vat=$req->get('vat');
        $invoice->created_by=\Auth::user()->id;
        $invoice->status=0;
        $invoice->has_tax=$tax;

        $saved=$invoice->save();


        if($saved)
        {
            $service=$req->get('service');
            $payable=$req->get('payable_amount');
            $paid=$req->get('paid_amount');
            $particular=$req->get('particular');
            $ddl_currency=$req->get('ddl_currency');
            $payable_amount=$req->get('payable_amount');
            if(count($payable)>0)
            {
                $indx=0;
                foreach($payable as $row){
                    $item_check = Invoice_item::where('invoice_id',$invoice->id)->where('service_id',$service[$indx])->count();
                    if($item_check > 0){
                        $items=Invoice_item::where('invoice_id',$invoice->id)->where('service_id',$service[$indx])->first();
                        $items->invoice_id=$invoice->id;
                        $items->particular=$particular[$indx];
                        $items->service_id=$service[$indx];
                        $items->payable_amount=$payable[$indx];
                        $items->paid_amount=$paid[$indx];
                        $items->currency=$ddl_currency[$indx];
                        $items->save();
                    } else {
                        $items=new Invoice_item;
                        $items->invoice_id=$invoice->id;
                        $items->particular=$particular[$indx];
                        $items->service_id=$service[$indx];
                        $items->payable_amount=$payable[$indx];
                        $items->paid_amount=$paid[$indx];
                        $items->currency=$ddl_currency[$indx];
                        $items->save();
                    }
                    $indx++;
                }
            }
            $this->invoice_created_email($invoice->id);
        }

        return redirect()->action('Admin\InvoiceController@index')->with('success','Invoice Created successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    function generate_inv_id()
    {
        $inv=Invoice::orderBy('id','desc')->first();

        $code="0000001";

        if($inv)
        {
            if(!empty($inv->invoice_code))
            {
                $inv_code=(int)$inv->invoice_code;
                $inv_code=$inv_code+1;

                if($inv_code<10){
                    $code="000000".$inv_code;
                }
                elseif($inv_code<100){
                    $code="00000".$inv_code;
                }
                elseif($inv_code<1000){
                    $code="0000".$inv_code;
                }
                elseif($inv_code<10000){
                    $code="000".$inv_code;
                }
                elseif($inv_code<100000){
                    $code="00".$inv_code;
                }
                elseif($inv_code<1000000){
                    $code="0".$inv_code;
                }
                elseif($inv_code<10000000){
                    $code=$inv_code;
                }
            }
        }

        return $code;
    }

    public function delete_item($item_id){
        $item = Invoice_item::find($item_id);
        $item->delete();
    }

    function invoice_created_email($id)
    {
        $inv=Invoice::with(['items','items.service','client','user','conv_rate'])->orderBy('id','desc')->find($id);

        $data['invoice']=$inv;

        $client_email=$inv->client?$inv->client->email:'';

        $pdf_file_name=$inv->invoice_code.'.pdf';
        $data['pdf_file_name']=$pdf_file_name;
        $invoice_creator_email=Auth::user()->email;
        $invoice_creator_name=Auth::user()->name;
        $data['invoice']=$inv;
        $data['layout']='100%';
        $pdf=\PDF::loadView('admin.invoice.preview',$data);
        $pdf->save($pdf_file_name);

        \Mail::send('email.invoice_created', $data, function ($message) use($client_email,$invoice_creator_email,$invoice_creator_name) {

            $message->from('immigration@eduaid.net', 'Eduaid Accounts');
            $message->sender($invoice_creator_email, $invoice_creator_name);

            $message->to($client_email);
            $message->cc('haque.reazul@eduaid.net', 'Eduaid');
            $message->cc('director@eduaid.net', 'Eduaid Admin');
            $message->cc('moniruzzaman.sazal@eduaid.net', 'Eduaid Accounts');

            // $message->bcc('helaldu@gmail.com', 'Eduaid Accounts');



            $message->subject('An invoice has been generated from eduaid accounts');

        });

        return 'ok';
    }

    public function download($invoice_code){
        $inv=Invoice::with(['items','items.service','client','user','conv_rate'])->orderBy('id','desc')->where('invoice_code',$invoice_code)->first();

        $data['invoice']=$inv;
        $data['layout']='100%';
        $pdf_file_name=asset('').'/'.$inv->invoice_code.'.pdf';
        $pdf = \PDF::loadView('admin.invoice.preview', $data);
        return $pdf->download($pdf_file_name);
    }

    public function make_payment(Request $req){

        $id=$req->get('id');
        $amount=$req->get('amount');

        $invoice=Invoice::find($id);
        $invoice->status=1;
        $invoice->save();

        /*$total_amount=$invoice->total_amount;
        $curr = $invoice->currency;
        $curr_details = Currency::where('id',$curr)->first();
        $rate = $curr_details->rate;
        $total = $total_amount*$rate;*/

        $items = Invoice_item::with(['service'])->where('invoice_id',$id)->get();


        foreach($items as $item){
            $journal = new Journal;
            $service_details         =  Service::find($item->service_id);
            $ref_id                  =  @$service_details->account_id;
            $journal->ref_id         =  $ref_id;
            $journal->debit_account  =  $req->get('mode_of_payment');
            $journal->credit_account =  $ref_id;
            $journal->description    =  $req->get('description');

            $curr_details            =  Currency::where('id',$item->currency)->first();
            $rate                    =  $curr_details->rate;
            $total                   =  $item->payable_amount*$rate;

            $journal->amount         =  $total;
            $journal->is_approaved   =  0;
            $journal->created_by     =  \Auth::user()->id;
            $journal->created_at     =  date('Y-m-d H:i:s',time());
            $journal->client_id      =  $req->get('client');
            $journal->save();
        }

        $inv=Invoice::with(['items','items.service','client','user','conv_rate'])->orderBy('id','desc')->find($id);

        $data['invoice']=$inv;

        $client_email=$inv->client?$inv->client->email:'';
        // $client_email='tarikul@revinr.com';


        // $data['service_name']= $item->service->name;

        $ServiceName = '';
        foreach ( $items as $key => $serviceName ) {
            $ServiceName .= $serviceName['service']['name'].",";
        }

        $data['service_name']= rtrim($ServiceName,',');

        $pdf_file_name=$inv->invoice_code.'.pdf';
        $data['pdf_file_name']=$pdf_file_name;
        $invoice_creator_email=Auth::user()->email;
        $invoice_creator_name=Auth::user()->name;
        $data['invoice']=$inv;
        $data['layout']='100%';


        \Mail::send('email.payment_receipt', $data, function ($message) use($client_email,$invoice_creator_email,$invoice_creator_name) {

            $message->from('ashik.revinr@gmail.com', 'Eduaid Accounts');
            $message->sender($invoice_creator_email, $invoice_creator_name);

            // $message->to($client_email, 'Eduaid Accounts');
            $message->to('sojib.revinr@gmail.com', 'Eduaid Accounts');
            $message->cc('haque.reazul@eduaid.net', 'Eduaid');
            $message->cc('director@eduaid.net', 'Eduaid Admin');
            // $message->cc('kazi.ahsan@eduaid.net', 'Eduaid Admin');
            $message->cc('moniruzzaman.sazal@eduaid.net', 'Eduaid Accounts');

            // // $message->bcc('helaldu@gmail.com', 'Eduaid Accounts');
            $message->subject('Payment receipt from eduaid');

        });


        return redirect()->action('Admin\InvoiceController@index')->with('success','Invoice Payment Successful !');
    }
}
