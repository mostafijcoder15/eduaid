<?php

namespace App\Http\Controllers\Web;


use App\Model\StudentMessage;
use App\Model\WebStudentDocument;
use App\Webstudent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class StudentDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $page_name      =   "News";
        $page_title     =   "Revinr WEB || News";

        $webdocument = WebStudentDocument::orderBy('created_at', 'desc')->get();
        $customer = Webstudent::orderBy('id', 'desc')->get();

        return view('webstudent.home',compact('page_name','page_title' ,'webdocument' ,'customer'));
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
        $webdocument = WebStudentDocument::orderBy('created_at', 'desc')->where('web_customer_id');

        return view('webstudent.create',compact('page_name','page_title', 'webdocument'));
       
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $user = Auth::guard('webstudent')->user();
        if($request->hasfile('files'))
        {

            foreach($request->file('files') as $file)
            {
                $name=$file->getClientOriginalName();
                $hax= hexdec(uniqid()).'.'.$name;
                $file->move(public_path().'/site/documents', $hax);
                $data[] = $hax;

            }
        }

        $file= new WebStudentDocument;
        $file->files=json_encode($data);

        $file->web_student_id = $user->id;


        $file->save();




        return redirect()->back()->with('success', 'Successfully Added');



      //  return back()->with('success', 'Your files has been successfully added');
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

        $wedocument = WebStudentDocument::find($id);

    if ($user->id == $wedocument->web_customer_id){

        $page_name      =   "University Update";
        $page_title     =   "Revinr WEB || News Update";



        return view('webstudent.edit',compact('page_name','page_title', 'wedocument'));


    }else{

        return redirect()->back()->with('success', 'Sorry');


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

        $user = Auth::guard('webstudent')->user();

        $webdocument = WebStudentDocument::find($id);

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
        $webdocument = WebStudentDocument::find($id);
        $webdocument->delete();
        return redirect()->back()->with('success', 'Successfully Deleted');

    }


    public function price()
    {

        $page_name      =   "Create News";
        $page_title     =   "Revinr WEB || Create News";
        $webdocument = WebStudentDocument::orderBy('created_at', 'desc')->where('web_customer_id');

        return view('webstudent.price',compact('page_name','page_title', 'webdocument'));

    }



    public function pricestripe()
    {

        $page_name      =   "Create News";
        $page_title     =   "Revinr WEB || Create News";
        $webdocument = WebStudentDocument::orderBy('created_at', 'desc')->where('web_customer_id');

        return view('webstudent.stripe',compact('page_name','page_title', 'webdocument'));

    }


    public function message($id)
    {


        $page_name      =   "Create News";
        $page_title     =   "Revinr WEB || Create News";


        $id = DB::table('users')->where('id', $id)->first()->id;
        $message = StudentMessage::orderBy('id', 'asc')->get();



        return view('webstudent.message',compact('page_name','page_title', 'id' , 'message'));

    }


    public function messagestore()
    {

        $user = $_POST['id'];

        $customer = Auth::guard('webstudent')->user()->id;





        $a = DB::table('studentconversations')->insertGetId(['user_id' => $user, 'student_id' => $customer]);

        $b = DB::table('studentmessages')->insert(['message' => $_POST['message'], 'student_id' => $customer, 'user_id' => $user, 'conversation_id' => $a]);



        return redirect()->back()->with('success', 'Message Sent');




    }





    public function chat(){


        $customer = $_POST['id'];
        $user = Auth::user()->id;



        $a = DB::table('studentconversations')->insertGetId(['user_id' => $user, 'student_id' => $customer]);

        $b = DB::table('studentmessages')->insert(['message' => $_POST['message'], 'student_id' => $customer, 'user_id' => $user, 'conversation_id' => $a]);



        return redirect()->back()->with('success', 'Message Sent');



    }



    public function getchat($id)
    {


        $page_name      =   "Migration Chat";
        $page_title     =   "Revinr WEB || Migration Chat";

        $id = DB::table('webstudents')->where('id', $id)->first()->id;


        $message = StudentMessage::orderBy('id', 'asc')->get();



        return view('admin.studentchat',compact('page_name','page_title', 'id', 'message'));



    }

}
