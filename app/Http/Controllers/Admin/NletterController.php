<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Nletter;
use App\Model\NletterDetail;
use App\Model\Subscribe;
use Illuminate\Support\Str;
use Image;
class NletterController extends Controller
{
     
    public function index()
    {
         $nletters =Nletter::where('status',1)->orderBy('id','DESC')->get();
         $page_name  =   "Newsletter";
         $page_title =   "Revinr CRM || Newsletter";

         return view('admin.nletter.index',compact('nletters','page_name','page_title'));
    }

   
    public function create()
    {
         $page_name   =   "Newsletter Create";
         $page_title  =   "Revinr CRM || Newsletter Create";

         return view('admin.nletter.create',compact('page_name','page_title'));
    }

    
    public function store(Request $request)
    {

        $this->validate($request, 
            [
                'title' => 'required', 
            ],[
                'title.required' => 'Title is Required !', 
            ]
        );

        $input = $request->all(); 
        $input['slug'] = Str::slug($request->get('title')); 

        try {
             //cover Image
          $image = $request->file('image');  
            if($image){
            $imgName=md5(str_random(30).time().'_'.$request->file('image')).'.'.$request->file('image')->getClientOriginalExtension();
            Image::make($request->file('image'))->resize(600, 600)->save(public_path('uploads/') . $imgName);
            $input['image']=$imgName;
        }
            Nletter::create($input); 
            
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            $notification =[
                'message'=>'Newsletter Inserted Successfully',
                'alert-type'=>'success'
           ];
            return redirect('crm/newsletter')->with($notification);
        }elseif ($bug == 1062) {
            $notification =[
                'message'=>'Newsletter is Found Duplicate',
                'alert-type'=>'error'
           ];
            return redirect('crm/newsletter')->with($notification);
        }
        else {
             $notification =[
                'message'=>'Something Error Found !, Please try again.',
                'alert-type'=>'error'
           ];
            return redirect()->back()->with($notification);
        }
    }

    
    public function show(Request $request, $id)
    {

         $nletters = Nletter::FindOrFail($id);
         $nletterDetails = NletterDetail::where('nletter_id',$id)->orderBy('id','DESC')->get();

         $page_name      =   "Newsletter Details";
         $page_title     =   "Revinr CRM || Newsletter Details";

         return view('admin.nletter.view',compact('nletterDetails','nletters','page_name','page_title'));
        
    }
 

    
    public function edit($id)
    {
        $editNletters = Nletter::FindOrFail($id); 
        $page_name    =   "Newsletter Edit";
        $page_title   =   "Revinr CRM || Newsletter Edit";

         return view('admin.nletter.edit',compact('editNletters','page_name','page_title'));
    }

   
    public function update(Request $request, $id)
    {
        $this->validate($request, 
            [
                'title' => 'required', 
            ],[
                'title.required' => 'Title is Required !', 
            ]
        );

        $dataUpdate = Nletter::FindOrFail($id);
        $dataUpdate->title = $request->title;
        $dataUpdate->slug = Str::slug($request->get('title'));

        try {
            //Cover Image
       
        $image = $request->file('image');

        if($image){
            $imgName='cover_'.uniqid().'.'.$request->file('image')->getClientOriginalExtension();
            Image::make($request->file('image'))->resize(560, 200)->save(public_path('/uploads/') . $imgName);

            if(file_exists('/uploads/'.$dataUpdate->image) AND !empty($dataUpdate->image)){
                @unlink('/uploads/'.$dataUpdate->image);
            }
            $dataUpdate->image = $imgName;
        }

            $dataUpdate->update();
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
             $notification =[
                'message'=>'Newsletter Update Successfully',
                'alert-type'=>'success'
           ];
            return redirect('crm/newsletter')->with($notification);
        }elseif ($bug == 1062) {
            $notification =[
                'message'=>'Newsletter is Found Duplicate',
                'alert-type'=>'error'
           ];
            return redirect('crm/newsletter')->with($notification);
        }
        else {
            $notification =[
                'message'=>'Something Error Found !, Please try again.',
                'alert-type'=>'error'
           ];
            return redirect()->back()->with($notification);
        }
    }

   
    public function destroy($id)
    {
        $deleteData = Nletter::FindOrFail($id); 

        try{

            $deleteData->delete();

            NletterDetail::where('nletter_id',$id)->delete();

            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            echo "success";
              
        }else{
            echo 'error';
        } 
         
    }


    public function nLetterDetailsCreate(Request $request){

        $this->validate($request, 
            [
                'details' => 'required', 
                'serial' => 'required', 
            ],[
                'details.required' => 'Details is Required !', 
                'serial.required'  => 'Serial is Required !', 
            ]
        );

        $input = $request->all();   

        try {
            NletterDetail::create($input);
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            $notification =[
                'message'=>'Newsletter Details Inserted Successfully.',
                'alert-type'=>'success'
           ];
            return redirect('crm/newsletter-details-view/'.$request->nletter_id)->with($notification);
        }elseif ($bug == 1062) {
            $notification =[
                'message'=>'Newsletter Details is Found Duplicate',
                'alert-type'=>'error'
           ];
            return redirect('crm/newsletter-details-view/'.$request->nletter_id)->with($notification);
        }
        else {
            $notification =[
                'message'=>'Something Error Found !, Please try again.',
                'alert-type'=>'error'
           ];
            return redirect()->back()->with($notification);
        }
    }

    public function nLetterDetailsUpdate(Request $request, $id){

         $response = NletterDetail::FindOrFail($id);

         $input = $request->all();   

      try { 

          $response->update($input);

            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            $notification =[
                'message'=>'Newsletter Details Update Successfully.',
                'alert-type'=>'success'
           ];
          return redirect()->back()->with($notification);
        }elseif ($bug == 1062) {
            $notification =[
                'message'=>'Newsletter Details is Found Duplicate.',
                'alert-type'=>'error'
           ];
            return redirect()->back()->with($notification);
        }
        else {
            $notification =[
                'message'=>'Something Error Found !, Please try again.',
                'alert-type'=>'error'
           ];
            return redirect()->back()->with($notification);
        }

    }

    public function deleteDetailsNewsLetter($id){

        $data = NletterDetail::FindOrFail($id);
        try{

            $data->delete();
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            echo "success";
             
        }else{
            echo 'error';
        }
        
    }


    public function userSubscribList(){

        $page_name="User Subcribe List";
        $page_title="Revinr CRM || Subcribe List";
         $msg='';

        $subscribeData = Subscribe::orderBy('created_at','DESC')->get();

        return view('admin.usersubscribe.report',compact('page_name','page_title','subscribeData','msg'));
    }

    public function userSubscribeSearch(Request $request) {

        $from   = date('Y-m-d',strtotime($request->from));
        $to     = date('Y-m-d',strtotime($request->to));

        $subscribeData = Subscribe::whereDate('created_at','>=',$from)->whereDate('created_at','<=',$to)->get();

        $msg='Subscribe From '.date('F j,Y',strtotime($request->from)).' To '.date('F j,Y',strtotime($request->to));

        $page_name="User Subcribe List";
        $page_title="Revinr CRM || Subcribe List";

        return view('admin.usersubscribe.report',compact('page_name','page_title','subscribeData','msg'));
    }


}
