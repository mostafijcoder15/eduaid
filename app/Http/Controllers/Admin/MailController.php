<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use Mail;
use App\Model\Lead;
use App\Model\Site_setting;
class MailController extends Controller
{

    public function document_mail_send(Request $req){
      

        $settings   =   Site_setting::all();
        
        foreach ($settings as $setting) {
            if($setting->id == 1){
                $system_name        =   $setting->value;
            } else if ($setting->id == 4) {
                $system_email       =   $setting->value;
            } else if ($setting->id == 5) {
                $twitter            =   $setting->value;
            } else if ($setting->id == 6) {
                $facebook           =   $setting->value;
            } else if ($setting->id == 7) {
                $g_plus             =   $setting->value;
            } else if ($setting->id == 8) {
                $linkedin           =   $setting->value;
            } else if ($setting->id == 2) {
                $system_address     =   $setting->value;
            } else if ($setting->id == 3) {
                $system_logo        =   $setting->value;
            }  else if ($setting->id == 9) {
                $system_phone       =   $setting->value;
            } 
        }
        $subject                    =   'Document File';
        $to                         =   $req->email;
        $documentName               =   $req->document_file;
        $from                       =   Auth::user()->email;
        $msg                        =   $req->message;
        $from_title                 =   Auth::user()->name;
        $pathToFile                 =   public_path('/documentsLead').'/'.$req->document_file;
        // $DocumentPath               =   public_path('/documentsLead').'/'.$req->document_file;
        $data                       =   array(
                                            'system_name'=>$system_name,
                                            'system_email'=>$system_email,
                                            'twitter'=>$twitter,
                                            'system_name'=>$system_name,
                                            'facebook'=>$facebook,
                                            'g_plus'=>$g_plus,
                                            'linkedin'=>$linkedin,
                                            'system_address'=>$system_address,
                                            'system_logo'=>$system_logo,
                                            'system_phone'=>$system_phone,
                                            'msg'=>$msg,
                                            'logo_path'=>$pathToFile,
                                            'documentName'=>$documentName
                                            // 'DocumentPath'=>$DocumentPath,
                                        );
        Mail::send('email.document_email', $data, function($message) use($to,$from,$subject,$from_title,$pathToFile) {
            $message->to($to, $to)->subject
            ($subject);
            $message->from($from,$from_title);
            $message->attach($pathToFile);
        });
        $data = [
            'status'=>3
        ];

        $updateData = DB::table('lead_documents_relation')
                        ->where('lead_id',$req->lead_id)
                        ->where('service_id',$req->service_id)
                        ->where('file_id',$req->file_id)
                        ->update($data);
        return redirect('/crm/lead_details_by_service/'.$req->name_slug.'/'.$req->service_id)->with('success', 'Successfully Mail Sent');
        // return response()->json(['success' => 'Successfully Mail Sent !']);

     }

    public function mail_template_view(){
    	return view('email.email_test');
    }

    public function task_mail_send(Request $request,$lead_id){
        $settings   =   Site_setting::all();
        
        foreach ($settings as $setting) {
            if($setting->id == 1){
                $system_name        =   $setting->value;
            } else if ($setting->id == 4) {
                $system_email       =   $setting->value;
            } else if ($setting->id == 5) {
                $twitter            =   $setting->value;
            } else if ($setting->id == 6) {
                $facebook           =   $setting->value;
            } else if ($setting->id == 7) {
                $g_plus             =   $setting->value;
            } else if ($setting->id == 8) {
                $linkedin           =   $setting->value;
            } else if ($setting->id == 2) {
                $system_address     =   $setting->value;
            } else if ($setting->id == 3) {
                $system_logo        =   $setting->value;
            }  else if ($setting->id == 9) {
                $system_phone       =   $setting->value;
            } 
        }
        $lead                       =   Lead::find($lead_id);
        $subject                    =   $request->subject;
    	$to 	                    =	$request->email;
    	$from 	                    =	Auth::user()->email;
    	$msg 	                    =	$request->msg;
        $from_title                 =   Auth::user()->name;
        $pathToFile                 =   public_path('/others').'/'.$system_logo;
    	$data                       =   array(
                                            'system_name'=>$system_name,
                                            'lead'=>$lead,
                                            'system_email'=>$system_email,
                                            'twitter'=>$twitter,
                                            'system_name'=>$system_name,
                                            'facebook'=>$facebook,
                                            'g_plus'=>$g_plus,
                                            'linkedin'=>$linkedin,
                                            'system_address'=>$system_address,
                                            'system_logo'=>$system_logo,
                                            'system_phone'=>$system_phone,
                                            'msg'=>$msg,
                                            'logo_path'=>$pathToFile
                                        );
    	Mail::send('email.email_test', $data, function($message) use($to,$from,$subject,$lead,$from_title,$pathToFile) {
			$message->to($to, $lead->name)->subject
			($subject);
			$message->from($from,$from_title);
            $message->attach($pathToFile);
      	});
      	return response()->json(['success' => 'Successfully Mail Sent !']);
    }


    public function user_mail_send(Request $request){
        $settings   =   Site_setting::all();
        
        foreach ($settings as $setting) {
            if($setting->id == 1){
                $system_name        =   $setting->value;
            } else if ($setting->id == 4) {
                $system_email       =   $setting->value;
            } else if ($setting->id == 5) {
                $twitter            =   $setting->value;
            } else if ($setting->id == 6) {
                $facebook           =   $setting->value;
            } else if ($setting->id == 7) {
                $g_plus             =   $setting->value;
            } else if ($setting->id == 8) {
                $linkedin           =   $setting->value;
            } else if ($setting->id == 2) {
                $system_address     =   $setting->value;
            } else if ($setting->id == 3) {
                $system_logo        =   $setting->value;
            }  else if ($setting->id == 9) {
                $system_phone       =   $setting->value;
            } 
        }
        $subject                    =   $request->subject;
        $to                         =   $request->email;
        $from                       =   Auth::user()->email;
        $msg                        =   $request->msg;
        $from_title                 =   Auth::user()->name;
        $pathToFile                 =   public_path('/others').'/'.$system_logo;
        $data                       =   array(
                                            'system_name'=>$system_name,
                                            'system_email'=>$system_email,
                                            'twitter'=>$twitter,
                                            'system_name'=>$system_name,
                                            'facebook'=>$facebook,
                                            'g_plus'=>$g_plus,
                                            'linkedin'=>$linkedin,
                                            'system_address'=>$system_address,
                                            'system_logo'=>$system_logo,
                                            'system_phone'=>$system_phone,
                                            'msg'=>$msg,
                                            'logo_path'=>$pathToFile
                                        );
        Mail::send('email.email_test', $data, function($message) use($to,$from,$subject,$from_title,$pathToFile) {
            $message->to($to, $to)->subject
            ($subject);
            $message->from($from,$from_title);
            $message->attach($pathToFile);
        });
        return response()->json(['success' => 'Successfully Mail Sent !']);
    }


 
}
