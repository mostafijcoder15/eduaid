<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\LocalUniversity;
use App\Model\Country;
use Auth;

class LocalUniversityController extends Controller
{
     
    public function index()
    {
        $localUniversityList =LocalUniversity::orderBy('id','DESC')->get();
        $page_name      =   "Local University";
        $page_title     =   "Revinr CRM || Courses";
        return view('admin.local_university.index',compact('localUniversityList','page_name','page_title'));
    }

   
    public function create()
    {
       $countries =Country::all();
       $page_name      =   "Local University Create";
       $page_title     =   "Revinr CRM || Local University Create"; 

       return view('admin.local_university.create',compact('countries','page_name','page_title')); 
    }

    
    public function store(Request $request)
    { 
        $this->validate($request, 
            [
                'name' => 'required', 
            ],[
                'name.required' => 'Name is Required !', 
            ]
        );

        $data = new LocalUniversity;
        $data->name       = $request->name;
        $data->country_id = $request->country_id;
        $data->type       =$request->type;
        $data->created_by =Auth::id();  

        try { 

            $data->save(); 

            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            $notification =[
                'message'=>'Local University Inserted Successfully',
                'alert-type'=>'success'
           ];
            return redirect('crm/local-university')->with($notification);
        }elseif ($bug == 1062) {
            $notification =[
                'message'=>'Local University is Found Duplicate',
                'alert-type'=>'error'
           ];
            return redirect('crm/local-university')->with($notification);
        }
        else {
             $notification =[
                'message'=>'Something Error Found !, Please try again.',
                'alert-type'=>'error'
           ];
            return redirect()->back()->with($notification);
        }

        
    }

    
    public function show($id)
    {
        //
    }

    
    public function edit($id)
    {
        $editLocalUniversity =LocalUniversity::find($id);
        $countries =Country::all(); 
        $page_name      =   "Local University Edit";
        $page_title     =   "Revinr CRM || Local University Edit"; 

        return view('admin.local_university.edit',compact('editLocalUniversity','countries','page_name','page_title'));
    }

   
    public function update(Request $request, $id)
    {
        $this->validate($request, 
            [
                'name' => 'required', 
            ],[
                'name.required' => 'Name is Required !', 
            ]
        );

        $dataUpdate =LocalUniversity::find($id);
        $dataUpdate->name = $request->name;
        $dataUpdate->country_id = $request->country_id;
        $dataUpdate->type = $request->type;
        $dataUpdate->updated_by = Auth::id();

        try { 

            $dataUpdate->update(); 

            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            $notification =[
                'message'=>'Local University Updated Successfully',
                'alert-type'=>'success'
           ];
            return redirect('crm/local-university')->with($notification);
        }elseif ($bug == 1062) {
            $notification =[
                'message'=>'Local University is Found Duplicate',
                'alert-type'=>'error'
           ];
            return redirect('crm/local-university')->with($notification);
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
         $deleteData = LocalUniversity::FindOrFail($id); 

        try{  
            $deleteData->delete(); 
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
}
