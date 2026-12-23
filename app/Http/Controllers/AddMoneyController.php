<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use App\Model\WebPackage;
use App\Model\Lead;
use App\Model\Lead_service;
use App\Webstudent;
use App\Model\AgentQuestion;
use App\Model\Invoice;
use App\Model\Invoice_item;
use App\Model\Currency;
use PayPal\Rest\ApiContext;
use Illuminate\Support\Str;
use Auth;
use Validator;
use URL;
use Mail;
use Session;
use Redirect;

/** All Paypal Details class **/

use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Amount;
use PayPal\Api\Details;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\ExecutePayment;
use PayPal\Api\PaymentExecution;
use PayPal\Api\Transaction;
use Stripe\Error\Card;
use Cartalyst\Stripe\Stripe;


class AddMoneyController extends Controller
{
    private $_api_context;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        /** setup PayPal api context **/
        $paypal_conf = \Config::get('paypal');
        $this->_api_context = new ApiContext(new OAuthTokenCredential($paypal_conf['client_id'], $paypal_conf['secret']));
        $this->_api_context->setConfig($paypal_conf['settings']);
    }

    /**
     * Show the application paywith paypalpage.
     *
     * @return \Illuminate\Http\Response
     */
    public function payWithPaypal()
    {
        $student = Auth::guard('webstudent')->user();

        if(Session::get('payStatus') == 'cancel'){
            Auth::guard('webstudent')->logout();
            Session::forget('payStatus');
            /*Session::forget('to_buy');
            Session::forget('question');*/
            return redirect()->action('Site\SiteController@index');
        }else{
            $package_id = Session::get('to_buy');

            if($package_id != 'answer'){
                $webstudent = Webstudent::find($student->id);
                $webstudent->current_plan = $package_id;
                $webstudent->status = 1;
                $webstudent->update();

                $lead = Lead::find($webstudent->lead_id);
                $lead->payment_status = 2;
                $lead->update();

                Session::forget('to_buy');

                $package = WebPackage::find($package_id);

                if($package->package_for == 'Skilled-Migration'){
                    $service = 3;
                }else{
                    $service = 9;
                }
                $price = (int)$package->price;

                $inv = Invoice::orderBy('invoice_code','desc')->first();
                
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

                $invoice = new Invoice;
                $invoice->invoice_code=$code;
                $invoice->client_id=$webstudent->lead_id;
                $invoice->invoice_date=date('Y-m-d H:i:s',time());
                $invoice->due_date=date('Y-m-d H:i:s',time());
                $invoice->notes='Website Payment';
                $invoice->po_no='';
                $invoice->currency=2;
                $coversion = Currency::find(2);
                $invoice->total_amount=$price;
                $invoice->total_paid=$price;
                $invoice->created_by=1;
                $invoice->status=1;
                $saved=$invoice->save();


                if($saved)
                {
                    $items=new Invoice_item;
                    $items->invoice_id=$invoice->id;
                    $items->particular='';
                    $items->service_id=$service;
                    $items->payable_amount=$price;
                    $items->paid_amount=$price;
                    $items->currency=2;
                    $items->save();

                    $inv = Invoice::with(['items','items.service','client','user','conv_rate'])->orderBy('id','desc')->find($invoice->id);

                    $client_email=$inv->client?$inv->client->email:'';

                    $pdf_file_name=$inv->invoice_code.'.pdf';
                    $data['pdf_file_name']=$pdf_file_name;
                    $invoice_creator_email='haque.reazul@eduaid.net';
                    $invoice_creator_name='eduaid.net';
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

                        $message->subject('An invoice has been generated from eduaid accounts');

                    });
                }

                return redirect()->action('Web\WebStudentController@package');
            }else{

                $question_id = Session::get('question');

                $webstudent = Webstudent::find($student->id);
                $webstudent->ask_agent = 1;
                $webstudent->status = 1;
                $webstudent->update();

                $question = AgentQuestion::with(['category_data'])->find($question_id);
                $question->paid = 1;
                $question->user_id = $webstudent->id;
                $question->update();

                $subject = 'New Question (Ask an Agent)';
                $from = 'immigration@eduaid.net';
                $to = 'info@eduaid.net';

                $value['question'] = $question->question;
                $value['category'] = $question->category_data->name;


                Mail::send('site.email_template.new_question', $value, function ($message) use ($subject, $to, $from) {
                    $message->from($from);
                    $message->to($to)->subject($subject);
                });

                Session::forget('to_buy');
                Session::forget('question');
                return redirect()->action('Web\WebStudentController@answer');
            } 
        }

        
    }

    /**
     * Store a details of payment with paypal.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function postPaymentWithpaypal()
    {
        $package_id = Session::get('to_buy');

        if($package_id != 'answer'){
            $package = WebPackage::find($package_id);
                $price = $package->price;
        }else{
            $price = 19;
        }

        $payer = new Payer();
        $payer->setPaymentMethod('paypal');
        $item_1 = new Item();
        $item_1->setName('Item 1')/** item name **/
        ->setCurrency('AUD')
            ->setQuantity(1)
            ->setPrice($price);

        /** unit price **/
        $item_list = new ItemList();
        $item_list->setItems(array($item_1));
        $amount = new Amount();
        $amount->setCurrency('AUD')
            ->setTotal($price);
        $transaction = new Transaction();
        $transaction->setAmount($amount)
            ->setItemList($item_list)
            ->setDescription('Your transaction description');
        $redirect_urls = new RedirectUrls();
        $redirect_urls->setReturnUrl(URL::route('payment.status'))/** Specify return URL **/
        ->setCancelUrl(URL::route('payment.status'));
        $payment = new Payment();
        $payment->setIntent('Sale')
            ->setPayer($payer)
            ->setRedirectUrls($redirect_urls)
            ->setTransactions(array($transaction));
        /** dd($payment->create($this->_api_context));exit; **/
        try {
            $payment->create($this->_api_context);
        } catch (\PayPal\Exception\PPConnectionException $ex) {
            if (\Config::get('app.debug')) {
                \Session::put('error', 'Connection timeout');
                return Redirect::route('addmoney.paywithpaypal');
                /** echo "Exception: " . $ex->getMessage() . PHP_EOL; **/
                /** $err_data = json_decode($ex->getData(), true); **/
                /** exit; **/
            } else {
                \Session::put('error', 'Some error occur, sorry for inconvenient');
                return Redirect::route('addmoney.paywithpaypal');
                /** die('Some error occur, sorry for inconvenient'); **/
            }
        }
        foreach ($payment->getLinks() as $link) {
            if ($link->getRel() == 'approval_url') {
                $redirect_url = $link->getHref();
                break;
            }
        }
        /** add payment ID to session **/
        Session::put('paypal_payment_id', $payment->getId());
        if (isset($redirect_url)) {
            /** redirect to paypal **/
            return Redirect::away($redirect_url);
        }
        \Session::put('error', 'Unknown error occurred');
        return Redirect::route('addmoney.paywithpaypal');
    }

    public function getPaymentStatus()
    {
        /** Get the payment ID before session clear **/
        $payment_id = Session::get('paypal_payment_id');
        /** clear the session payment ID **/
        Session::forget('paypal_payment_id');
        if (empty(Input::get('PayerID')) || empty(Input::get('token'))) {
            \Session::put('error', 'Payment failed');
            \Session::put('payStatus', 'cancel');
            return Redirect::route('addmoney.paywithpaypal');
        }
        $payment = Payment::get($payment_id, $this->_api_context);
        /** PaymentExecution object includes information necessary **/
        /** to execute a PayPal account payment. **/
        /** The payer_id is added to the request query parameters **/
        /** when the user is redirected from paypal back to your site **/
        $execution = new PaymentExecution();
        $execution->setPayerId(Input::get('PayerID'));
        /**Execute the payment **/
        $result = $payment->execute($execution, $this->_api_context);
        /** dd($result);exit; /** DEBUG RESULT, remove it later **/
        if ($result->getState() == 'approved') {

            /** it's all right **/
            /** Here Write your database logic like that insert record or value in database if you want **/
            \Session::put('successPayment', 'Payment successfull!');
            return Redirect::route('addmoney.paywithpaypal');
        }
        \Session::put('error', 'Payment failed');
        \Session::put('payStatus', 'cancel');
        return Redirect::route('addmoney.paywithpaypal');
    }


    // for stripe

    public function payWithStripe()
    {
        return view('paywithstripe');
    }


    public function postPaymentWithStripe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'card_no' => 'required',
            'ccExpiryMonth' => 'required',
            'ccExpiryYear' => 'required',
            'cvvNumber' => 'required',
            //'amount' => 'required',
        ]);
        $input = $request->all();
        if ($validator->passes()) {
            $input = array_except($input, array('_token'));
            
            try {
                $token = $stripe->tokens()->create([
                    'card' => [
                        'number' => $request->get('card_no'),
                        'exp_month' => $request->get('ccExpiryMonth'),
                        'exp_year' => $request->get('ccExpiryYear'),
                        'cvc' => $request->get('cvvNumber'),
                    ],
                ]);
                // $token = $stripe->tokens()->create([
                // 'card' => [
                // 'number' => '4242424242424242',
                // 'exp_month' => 10,
                // 'cvc' => 314,
                // 'exp_year' => 2020,
                // ],
                // ]);
                if (!isset($token['id'])) {
                    return redirect()->route('addmoney.paywithstripe');
                }
                $charge = $stripe->charges()->create([
                    'card' => $token['id'],
                    'currency' => 'USD',
                    'amount' => 10.49,
                    'description' => 'Add in wallet',
                ]);

                if ($charge['status'] == 'succeeded') {
                    /**
                     * Write Here Your Database insert logic.
                     */
                    echo '<pre>';
                    print_r($charge);
                    exit();
                    return redirect()->route('addmoney.paywithstripe');
                } else {
                    \Session::put('error', 'Money not add in wallet!!');
                    return redirect()->route('addmoney.paywithstripe');
                }
            } catch (Exception $e) {
                \Session::put('error', $e->getMessage());
                return redirect()->route('addmoney.paywithstripe');
            } catch (\Cartalyst\Stripe\Exception\CardErrorException $e) {
                \Session::put('error', $e->getMessage());
                return redirect()->route('addmoney.paywithstripe');
            } catch (\Cartalyst\Stripe\Exception\MissingParameterException $e) {
                \Session::put('error', $e->getMessage());
                return redirect()->route('addmoney.paywithstripe');
            }
        }
    }


}
