<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Model\DocumentList;
use DB;
use Auth;

class DocumentListController extends Controller
{
    public function index()
    {
   		$data['list'] = DocumentList::all();
        $data['page_name']="Document List";
        $data['page_title']="Revinr CRM || Document List";
        return view('admin.document_list.index')->with($data);
    }

    public function create()
    { 
        $data['page_name']="Document List Create";
        $data['page_title']="Revinr CRM || Document List Create";
        return view('admin.document_list.create')->with($data);
    }

    public function store(Request $request)
    {

  		$data = [
    		'name' 		=> $request->input('name'),
    		'details' 	=> $request->input('details')
    	];

    	$InsertData = DocumentList::insert($data);

    	if ( $InsertData ) {
    		return redirect('crm/documents_list')->with('FlsMsg','You have created successfully a document');
    	} else { 
    		return redirect('crm/documents_list')->with('FlsMsg','Please contact with your support team.');
    	}
    }

    public function edit($id=null)
    {  
    	$data['document'] = DocumentList::find($id);

        $data['page_name']="Document List Edit";
        $data['page_title']="Revinr CRM || Document List Edit";
        return view('admin.document_list.edit')->with($data);
    }

    public function update(Request $request,$id)
    {

        $doc = DocumentList::find($id);
        $doc->name = $request->name;
        $doc->details = $request->details;

        $update = $doc->update();

        if ($update) {
            return redirect('crm/documents_list')->with('FlsMsg','Successfully Updated.');
        } else { 
            return redirect('crm/documents_list')->with('FlsMsg','Please contact with your support team.');
        }
    }

    public function destroy($id)
    {

    	if ( !empty($id)) {
    		$deleteData = DocumentList::where('id',$id)->delete();

    		return redirect('crm/documents_list')->with('FlsMsg','You have deleted successfully a document');
    	} else {
    		return redirect('crm/documents_list')->with('FlsMsg','Please contact with your support team.');
    	}
    }
}
