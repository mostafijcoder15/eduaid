<?php

namespace App\Http\Controllers\Web;

use App\Model\Message;
use App\Model\WebDocument;
use App\Model\Conversation;
use App\Webcustomer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "News";
        $page_title     =   "Revinr WEB || News";

        $webdocument = WebDocument::orderBy('created_at', 'desc')->get();
        $customer = Webcustomer::orderBy('id', 'desc')->get();

        return view('webcustomer.home',compact('page_name','page_title' , 'webdocument' , 'customer'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_name      =   "Create News";
        $page_title     =   "Revinr WEB || Create News";
        $webdocument = WebDocument::orderBy('created_at', 'desc')->where('web_customer_id');

        return view('webcustomer.create',compact('page_name','page_title', 'webdocument'));
       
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




        if($request->hasfile('files'))
        {

            foreach($request->file('files') as $file)
            {
                $name=$file->getClientOriginalName();
                $hax= hexdec(uniqid()).'.'.$name;
                $file->move(public_path().'/site/documents/migration', $hax);
                $data[] = $hax;

            }
        }

        $file= new WebDocument;
        $file->files=json_encode($data);

        $file->web_customer_id = $user->id;


        $file->save();




        return redirect()->back()->with('success', 'Successfully Added');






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
        $user = Auth::guard('webcustomer')->user();

        $wedocument = WebDocument::find($id);

    if ($user->id == $wedocument->web_customer_id){

        $page_name      =   "University Update";
        $page_title     =   "Revinr WEB || News Update";



        return view('webcustomer.edit',compact('page_name','page_title', 'wedocument'));


    }else{




    }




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

        $user = Auth::guard('webcustomer')->user();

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

        return redirect()->back()->with('success', 'Successfully Updated');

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
        $webdocument = WebDocument::find($id);
        $webdocument->delete();
        return redirect()->back()->with('success', 'Successfully Deleted');

    }


    public function price()
    {

        $page_name      =   "Create News";
        $page_title     =   "Revinr WEB || Create News";
        $webdocument = WebDocument::orderBy('created_at', 'desc')->where('web_customer_id');

        return view('webcustomer.price',compact('page_name','page_title', 'webdocument'));

    }


    public function message($id)
    {


        $page_name      =   "Create News";
        $page_title     =   "Revinr WEB || Create News";

        $customer = Auth::guard('webcustomer')->user()->id;

        $id = DB::table('users')->where('id', $id)->first()->id;

        $conversation = Conversation::find($id);

        $message = Message::where('conversation_id',$id)->orderBy('id', 'asc')->get();

        return view('webcustomer.message',compact('page_name','page_title', 'id', 'message','conversation'));

    }


    public function messagestore()
    {

        $user = $_POST['id'];

        $customer = Auth::guard('webcustomer')->user()->id;





        $a = DB::table('conversations')->insertGetId(['user_id' => $user, 'customer_id' => $customer]);

        $b = DB::table('messages')->insert(['message' => $_POST['message'], 'sent_from' => $customer, 'sent_to' => $user, 'conversation_id' => $a]);





        return redirect()->back()->with('success', 'Message Sent');




    }





    public function chat(){


        $customer = $_POST['id'];
        $user = Auth::user()->id;



        $a = DB::table('conversations')->insertGetId(['user_id' => $user, 'customer_id' => $customer]);

        $b = DB::table('messages')->insert(['message' => $_POST['message'], 'customer_id' => $customer, 'user_id' => $user, 'conversation_id' => $a]);



        return redirect()->back()->with('success', 'Message Sent');



    }


    public function getchat($id)
    {


        $page_name      =   "Migration Chat";
        $page_title     =   "Revinr WEB || Migration Chat";

        $id = DB::table('webcustomers')->where('id', $id)->first()->id;


        $message = Message::orderBy('id', 'asc')->get();



        return view('admin.chat',compact('page_name','page_title', 'id', 'message'));



    }

}
