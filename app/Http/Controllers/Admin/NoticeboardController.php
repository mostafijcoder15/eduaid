<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Model\UserNotice;
use App\Model\UserNoticeRemark;
use App\Model\Admin\Noticeboard;
use DB;
use Auth;

class NoticeboardController extends Controller
{
    public function index()
    {
   
        $data['page_name']="Notice Board";
        $data['page_title']="Revinr CRM || Notice Board";
        $data['users']     =  User::all();
        $data['selected']  =  array();
        return view('admin.noticeboard.create')->with($data);
    }

    public function noticeList()
    {
    	if(Auth::user()->hasRole('Admin')){
    		 $data['notice'] = DB::table('noticeboard') 
                            ->get();
        }else{
        	$created_ids = DB::table('noticeboard')->where(
        		'created_by',Auth::user()->id
        	)->pluck('id')->toArray();

        	$assigned_ids =DB::table('user_notices')->where(
        		'user_id',Auth::user()->id
        	)->pluck('notice_id')->toArray();

        	$all_ids =array_merge($created_ids,$assigned_ids);

        	$data['notice'] = DB::table('noticeboard')
                            ->whereIn('id',$all_ids)
                            ->get();
        }
       
        $data['page_name']="Notice Board";
        $data['page_title']="eduaid CRM || Notice Board";
        return view('admin.noticeboard.list')->with($data);
    }

    public function create(Request $request)
    {
        $this->validate($request, 
            [
                'title' => 'required',
                'notice_date' => 'required',
                'description' => 'required'
            ],[
                'title.required' => 'Title is Required !',
                'notice_date.required' => 'Notice date is Required !',
                'description.required' => 'Notice details is Required !'
            ]
        );

        // Update Data
        if ( !empty( $request->input('notice_id') )) {

            $data = [
                'title'         => $request->input('title'),
                'notice_date'   => date( 'Y-m-d H:i:s',strtotime( $request->input('notice_date') )),
                'description'   => $request->input('description'),
                'deadline'      => date( 'Y-m-d H:i:s',strtotime( $request->input('deadline') )),
                'updated_by'    => Auth::id(),
                'ip_address'    => $request->ip(),
                'machine_name'  => php_uname('n')

            ];

            $UpdateData = DB::table('noticeboard')
                            ->where('id',$request->input('notice_id'))
                            ->update($data);
            $users = $request->input('users');
            if(!empty($users)){
                foreach ($users as $key => $value) {
                    $user_notice = new UserNotice;
                    $user_notice->notice_id = $request->input('notice_id');
                    $user_notice->user_id = $value;
                    $user_notice->save();
                }
            }

            if ( $UpdateData ) {
                return redirect('crm/noticeboard-update/'.$request->input('notice_id'))->with('FlsMsg','You have updated successfully a notice');
            } else { 
                return redirect('crm/noticeboard-update/'.$request->input('notice_id'))->with('FlsMsg','Please contact with your support team');
            }
        }
        // End of update data

        $data = [
            'title'         => $request->input('title'),
            'notice_date'   => date( 'Y-m-d H:i:s',strtotime( $request->input('notice_date') )),
            'description'   => $request->input('description'),
            'deadline'      => date( 'Y-m-d H:i:s',strtotime( $request->input('deadline') )),
            'created_by'    => Auth::id(),
            'ip_address'    => $request->ip(),
            'machine_name'  => php_uname('n')

        ];

        
        $InsertData = DB::table('noticeboard')
                        ->insertGetId($data);
        $users = $request->input('users');
        if(!empty($users)){
            foreach ($users as $key => $value) {
                $user_notice = new UserNotice;
                $user_notice->notice_id = $InsertData;
                $user_notice->user_id = $value;
                $user_notice->save();
            }
        }

        if ( $InsertData ) {
            return redirect('crm/notice-board')->with('FlsMsg','You have created successfully a notice');
        } else { 
            return redirect('crm/notice-board')->with('FlsMsg','Please contact with your support team');
        }
    }

    public function edit($id=null)
    {   $visibleto =   UserNotice::where('notice_id',$id)->pluck('user_id')->toArray();  
        $data['IndividualInfo'] = DB::table('noticeboard')
                                ->where('id',$id)
                                ->get();
        if ( !empty( $data['IndividualInfo'] )) {
            foreach ($data['IndividualInfo'] as $row) {
                $data['id']          = $row->id;
                $data['title']       = $row->title;
                $data['notice_date'] = date('Y-m-d',strtotime($row->notice_date));
                $data['deadline'] = date('Y-m-d',strtotime($row->deadline));
                $data['description'] = $row->description;
                $data['selected']   = $visibleto;
            }
        }
        $data['users']     =  User::all();
        $data['page_name']="Notice Board";
        $data['page_title']="Revinr CRM || Notice Board";
        return view('admin.noticeboard.create')->with($data);
    }

    public function deleteData($id)
    {

        if ( !empty($id)) {
            $deleteData = DB::table('noticeboard')
                            ->where('id',$id)
                            ->delete();
            return redirect('crm/notice-list')->with('FlsMsg','You have deleted successfully a notice');
        } else {
            return redirect('crm/notice-list')->with('FlsMsg','Please try again');
        }
    }


    public function update_status($id,$value,$field_name){
        \DB::table('noticeboard')->where('id',$id)->update(array($field_name=>$value));
        return redirect('crm/notice-list')->with('FlsMsg','You have updated status successfully');
    }


    public function noticeboard_details($id){

    	$data['page_name']="Notice Details";
        $data['page_title']="Revinr CRM || Notice Details";

        $data['notice']= DB::table('noticeboard')->where('id',$id)->first();
        
        $data['user_notice']=UserNotice::where('notice_id',$id)->get();
         
        
        return view('admin.noticeboard.details')->with($data);
    }



    public function user_remarks(Request $request,$user_notice_id){

    	 $data = new UserNoticeRemark;
    	 $data->user_notice_id = $user_notice_id;
    	 $data->notice_id = $request->notice_id;
    	 $data->remarks = $request->remarks;
    	 $data->user_id = $request->user_id;
    	 $data->added_by = Auth::id();
    	 $data->added_at =date('Y-m-d H:i:s',time());
    	 $data->save();

    	 return response()->json(['success'=>'Remarks Save Successfully !']);

    }


    public function change_status(Request $request,$id){

    	 $data = UserNotice::find($id); 
    	 $data->status = $request->sval;
    	  
    	 $data->update();

    	 return response()->json(['success'=>'Status Update Successfully !']);

    }

}
