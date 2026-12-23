<?php

namespace App\Http\Controllers\Site;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
/*use DB;*/
use Mail;
/*use App\Model\Lead;
use App\Model\Site_setting;*/
class WebMailController extends Controller
{

    public function contact_mail_send(Request $request)
    {
        $request->validate([
            'contact_country' => 'required',
            'contact_mobile_no' => 'required',
            'contact_name' => 'required',
            'contact_email' => 'required',
            'contact_maessage' => 'required',
        ]);
        //    create listing
        //  $country = new WebCountry;
        //$country->name = $request->input('name');
        /* $request->input('contact_country');
         $request->input('contact_mobile_no');
         $request->input('contact_name');
         $request->input('contact_email');
         $contact_maessage=$request->input('contact_maessage');

          $objDemo = new \stdClass();
          $objDemo->demo_one = 'Demo One Value';
          $objDemo->demo_two = 'Demo Two Value';
          $objDemo->sender = 'SenderUserName';
          $objDemo->receiver = 'ReceiverUserName';

          Mail::to("receiver@example.com")->send(new DemoEmail($request));*/

    }
}
