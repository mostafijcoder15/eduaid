<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\LeadDocumentSetting;
use DB;
use Auth;

class LeaddocumentController extends Controller
{
    public function index()
    {
   		$data['service_list'] = DB::table('services')
   								->where('status',1)
   								->get();
        $data['page_name']="Lead Document";
        $data['page_title']="Revinr CRM || Lead Document";
        return view('admin.leaddocument.create')->with($data);
    }

    public function documentList()
    {
        $data['documentList'] = LeadDocumentSetting::with(['service'])->where('status',1)->get();
        $data['page_name']="Lead Document";
        $data['page_title']="Revinr CRM || Lead Document";
        return view('admin.leaddocument.list')->with($data);
    }

    public function create(Request $request)
    {
        $this->validate($request, 
            [
                'title' => 'required',
                'service_id' => 'required'
            ],[
                'title.required' => 'Title is Required !',
                'service_id.required' => 'Please select a service !'
            ]
        );

  		// Update Data
        if (!empty( $request->input('document_id') )) {

        	    $documentUpload = $request->file('document');

        	    if ( !empty( $documentUpload )) {
        	      	$documentname = $documentUpload->getClientOriginalName();
        	      	$path = 'public/lead_document_file/';
        	      	$documentUpload->move($path,$documentname);
        	      	$leadDocument = $documentname;

                    $data = [
                        'title'         => $request->input('title'),
                        'service_id'    => $request->input('service_id'),
                        'document'      => $leadDocument,
                        'created_by'    => Auth::id(),
                        'ip_address'    => $request->ip(),
                        'machine_name'  => php_uname('n')

                    ];
        	    } else {
        	      	$data = [
                        'title'         => $request->input('title'),
                        'service_id'    => $request->input('service_id'),
                        'created_by'    => Auth::id(),
                        'ip_address'    => $request->ip(),
                        'machine_name'  => php_uname('n')

                    ];
        	    }

        		$UpdateData = DB::table('lead_document_setting')
        						->where('id',$request->input('document_id'))
        						->update($data);

        		if ( $UpdateData ) {
        			return redirect('crm/leaddocument-update/'.$request->input('document_id'))->with('FlsMsg','You have updated successfully a document');
        		} else { 
        			return redirect('crm/leaddocument-update/'.$request->input('document_id'))->with('FlsMsg','Please contact with your support team');
        		}
        }else{
            $documentUpload = $request->file('document');

            $documentname = $documentUpload->getClientOriginalName();
            $path = 'public/lead_document_file/';
            $documentUpload->move($path,$documentname);
            $leadDocument = $documentname;


            $data = [
                'title'         => $request->input('title'),
                'service_id'    => $request->input('service_id'),
                'document'      => $leadDocument,
                'created_by'    => Auth::id(),
                'ip_address'    => $request->ip(),
                'machine_name'  => php_uname('n')

            ];

            $InsertData = DB::table('lead_document_setting')
                            ->insert($data);

            if ( $InsertData ) {
                return redirect('crm/lead-document')->with('FlsMsg','You have created successfully a document');
            } else { 
                return redirect('crm/lead-document')->with('FlsMsg','Please contact with your support team');
            }
        }
    }

    public function edit($id=null)
    {    
    // echo $id; exit;  
    	
    	$data['IndividualInfo'] = DB::table('lead_document_setting')
    							->where('id',$id)
    							->get();
    	if ( !empty( $data['IndividualInfo'] )) {
    		foreach ($data['IndividualInfo'] as $row) {
    			$data['id'] = $row->id;
    			$data['title'] = $row->title;
    			$data['service_id'] = $row->service_id;
    		}
    	}
    	
    	$data['service_list'] = DB::table('services')
    								->where('status',1)
    								->get();
        $data['page_name']="Lead Document";
        $data['page_title']="Revinr CRM || Lead Document";
        return view('admin.leaddocument.create')->with($data);
    }

    public function deleteData($id)
    {

    	if ( !empty($id)) {
    		$deleteData = DB::table('lead_document_setting')
    						->where('id',$id)
    						->delete();
    		return redirect('crm/document-list')->with('FlsMsg','You have deleted successfully a document');
    	} else {
    		return redirect('crm/document-list')->with('FlsMsg','Please try again');
    	}
    }
}
