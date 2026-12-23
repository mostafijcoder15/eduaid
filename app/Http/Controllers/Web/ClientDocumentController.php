<?php
namespace App\Http\Controllers\web;
use App\Model\WebCountry;
use App\Model\WebDocument;
use App\Model\WebState;
use App\Model\WebUniversity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClientDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $page_name      =   "Documents";
        $page_title     =   "Revinr WEB || Documents";


        $document = WebDocument::orderBy('created_at', 'desc')->get();
        return view('admin.web.document.index',compact('page_name','page_title', 'document', 'webcountry', 'webstate'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "Documents Create";
        $page_title     =   "Revinr WEB || Documents Create";



        return view('admin.web.document.create',compact('states','page_name','page_title', 'webcountry', 'webstate'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $user = Auth::guard('webcustomer')->user();



        //
        $request->validate([
            'academic_document' => 'required',

        ]);




        $webdocument = new WebDocument;



        $webdocument->web_customer_id = $user->id;




        $webdocument->save();



        if($request->academic_document !=''){
            $destinationPath =   public_path('/site/documents/academic');
            $file = $request->academic_document;
            $ext = $request->academic_document->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webdocument->academic_document = $fileName;
            $webdocument->update();

        }


        if($request->bank_statement !=''){
            $destinationPath =   public_path('/site/documents/bank');
            $file = $request->bank_statement;
            $ext = $request->bank_statement->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webdocument->bank_statement = $fileName;
            $webdocument->update();

        }


        if($request->birth_certificate !=''){
            $destinationPath =   public_path('/site/documents/birth');
            $file = $request->birth_certificate;
            $ext = $request->birth_certificate->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webdocument->birth_certificate = $fileName;
            $webdocument->update();

        }



        return redirect()->action('Web\ClientDocumentController@index')->with('success','Successfully Added!');



    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function edit($id)
    {
        //
        $page_name      =   "University Update";
        $page_title     =   "Revinr WEB || University Update";


        $document = WebDocument::find($id);

        return view('admin.web.university.edit',compact('page_name','page_title', 'document', 'webcountry', 'webstate'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {



        $webdocument = WebDocument::find($id);

        if($request->academic_document !=''){
            $destinationPath =   public_path('/site/documents/academic');
            $file = $request->academic_document;
            $ext = $request->academic_document->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webdocument->academic_document = $fileName;


        }


        if($request->bank_statement !=''){
            $destinationPath =   public_path('/site/documents/bank');
            $file = $request->bank_statement;
            $ext = $request->bank_statement->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webdocument->bank_statement = $fileName;


        }


        if($request->birth_certificate !=''){
            $destinationPath =   public_path('/site/documents/birth');
            $file = $request->birth_certificate;
            $ext = $request->birth_certificate->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $webdocument->birth_certificate = $fileName;


        }

        $webdocument->update();

        return redirect()->action('Web\ClientDocumentController@index')->with('success','Successfully Updated!');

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
        $document= WebDocument::find($id);
        $document->delete();
        return redirect()->action('Web\ClientDocumentController@index')->with('success','Successfully Deleted!');

    }
}
