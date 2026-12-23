<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Site_setting;
use Auth;
use DB;
class SettingsController extends Controller
{
    public function company_setup(){
    	$settings 	=	Site_setting::all();
    	$name 		=	'';
    	$ofc_hr 	=	'';
    	foreach ($settings as $setting) {
    		
    		if($setting->id == 1){
    			$name 		=	$setting->value;
    		} else if ($setting->id == 10) {
    			$ofc_hr 	= explode('-', $setting->value);
    		} else if ($setting->id == 4) {
    			$email 		=	$setting->value;
    		} else if ($setting->id == 5) {
    			$twitter 	=	$setting->value;
    		} else if ($setting->id == 6) {
    			$facebook 	=	$setting->value;
    		} else if ($setting->id == 7) {
    			$g_plus 	=	$setting->value;
    		} else if ($setting->id == 8) {
    			$linkedin 	=	$setting->value;
    		} else if ($setting->id == 2) {
    			$address 	=	$setting->value;
    		} else if ($setting->id == 3) {
    			$logo 		=	$setting->value;
    		}  else if ($setting->id == 9) {
    			$phone 		=	$setting->value;
    		} 
    	}
    	$from 		=	$ofc_hr[0];
    	$to 		=	$ofc_hr[1];
    	$page_name	=	"Company Setup";
        $page_title	="Revinr CRM || Company Setup";
    	return view('admin.setting.edit',compact(
    			'name',
    			'email',
    			'phone',
    			'from',
    			'to',
    			'logo',
    			'facebook',
    			'g_plus',
    			'linkedin',
    			'address',
    			'twitter',
    			'page_name',
    			'page_title'
    		));
    }


    public function update_settings(Request $request){
    	$this->validate($request, 
            [
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'address' => 'required',
            ],[
                'name.required' => 'Name is Required !',
                'email.required' => 'Must Provide Valid Email',
                'phone.required' => 'Contact Number is Required',
                'address.required' => 'Address is Required',
            ]
        );
        $name_obj  				=	Site_setting::find(1);
        $name_obj->value 		=	$request->name;
        $name_obj->save();

        $email_obj  			=	Site_setting::find(4);
        $email_obj->value 		=	$request->email;
        $email_obj->save();

        $phone_obj  			=	Site_setting::find(9);
        $phone_obj->value 		=	$request->phone;
        $phone_obj->save();

        $address_obj  			=	Site_setting::find(2);
        $address_obj->value 	=	$request->address;
        $address_obj->save();

        if($request->from !='' && $request->to !=''){
        	$hr_obj  			=	Site_setting::find(10);
	        $hr_obj->value 		=	$request->from.'-'.$request->to;
	        $hr_obj->save();
        }

        if($request->twt){
        	$twt_obj  			=	Site_setting::find(5);
        	$twt_obj->value 	=	$request->twt;
	        $twt_obj->save();
        }

        if($request->fb){
        	$fb_obj  			=	Site_setting::find(6);
        	$fb_obj->value 		=	$request->fb;
	        $fb_obj->save();
        }

        if($request->g_plus){
        	$g_plus_obj  		=	Site_setting::find(7);
        	$g_plus_obj->value 	=	$request->g_plus;
	        $g_plus_obj->save();
        }

        if($request->linkedin){
        	$link_obj  			=	Site_setting::find(8);
        	$link_obj->value 	=	$request->linkedin;
	        $link_obj->save();
        }
        if($request->file('logo') !=''){
	        $destinationPath            =   public_path('/others');
	        $id 						=	3;
	        $logo 						=	Site_setting::find(3);
	        //$older_logo= DB::table('site_settings')->select('value')->where('id', '=', $id)->first();
            if($logo->value !=''){
                @unlink($destinationPath.'/'.$logo->value);
            }
            if($request->file('logo') !=''){
	            $file=$request->file('logo');
	            $originalName =$file->getClientOriginalName();
	            $extension = $file->getClientOriginalExtension();
	            $fileName='logo.'.$extension;
	            $file->move($destinationPath, $fileName);
	            $value=$fileName;
	            DB::table('site_settings')->where('id','=',3)->update(array('value'=>$value));
	        }
        }
        return redirect()->action('Admin\SettingsController@company_setup')->with('success','Company Info Updated successfully'); 
        
    }
}
