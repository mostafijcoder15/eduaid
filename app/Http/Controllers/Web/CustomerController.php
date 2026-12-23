<?php
namespace App\Http\Controllers\web;
use App\Model\WebCountry;
use App\Model\WebState;
use App\Model\WebUniversity;
use App\Webcustomer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $page_name      =   "Clients";
        $page_title     =   "Revinr WEB || Clients";



        $customers = Webcustomer::orderBy('created_at', 'desc')->get();
        return view('admin.web.customer.index',compact('page_name','page_title', 'customers', 'webcountry', 'webstate'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "University Create";
        $page_title     =   "Revinr WEB || University Create";

        $webcountry = WebCountry::orderBy('id', 'desc')->get();

        $webstate = WebState::orderBy('id', 'desc')->get();

        return view('admin.web.customer.create',compact('states','page_name','page_title', 'webcountry', 'webstate'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required',
            'country_id' => 'required',
            'states_id' => 'required',
            'address' => 'required',
            'details' => 'required'
        ]);

        //    create listing


        $university = new Webcustomer;

        $university->name = $request->input('name');
        $university->country_id = $request->input('country_id');
        $university->states_id = $request->input('states_id');
        $university->address = $request->input('address');
        $university->details = $request->input('details');
        $university->alt_tag = $request->input('name');
        $university->banner = $request->input('banner');
        $university->ielts = $request->input('ielts');
        $university->tofel = $request->input('tofel');
        $university->sat = $request->input('sat');
        $university->gmat = $request->input('gmat');
        $university->gre = $request->input('gre');

        $university->save();


        if($request->logo !=''){
            $destinationPath =   public_path('/web/university/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->logo = $fileName;
            $university->update();

        }



        if($request->banner !=''){
            $destinationPath =   public_path('/web/university/banner');
            $file = $request->banner;
            $ext = $request->banner->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->banner = $fileName;
            $university->update();

        }


        return redirect()->action('Web\UniversityController@index')->with('success','Successfully Updated!');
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

        $webcountry = WebCountry::orderBy('id', 'desc')->get();

        $webstate = WebState::orderBy('id', 'desc')->get();

        $university = WebUniversity::find($id);
        return view('admin.web.university.edit',compact('page_name','page_title', 'university', 'webcountry', 'webstate'));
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

        $university = WebUniversity::find($id);

        $university->name = $request->input('name');
        $university->country_id = $request->input('country_id');
        $university->states_id = $request->input('states_id');
        $university->address = $request->input('address');
        $university->details = $request->input('details');
        $university->logo = $request->input('logo');
        $university->alt_tag = $request->input('name');
        $university->banner = $request->input('banner');
        $university->ielts = $request->input('ielts');
        $university->tofel = $request->input('tofel');
        $university->sat = $request->input('sat');
        $university->gmat = $request->input('gmat');
        $university->gre = $request->input('gre');

        if($request->logo !=''){
            $destinationPath =   public_path('/web/university/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->logo = $fileName;


        }



        if($request->banner !=''){
            $destinationPath =   public_path('/web/university/banner');
            $file = $request->banner;
            $ext = $request->banner->getClientOriginalExtension();
            $fileName = hexdec(uniqid()).'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->banner = $fileName;


        }


        $university->update();





        return redirect()->action('Web\UniversityController@index')->with('success','Successfully Updated!');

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
        $customers= Webcustomer::find($id);
        $customers->delete();
        return redirect()->action('Web\CustomerController@index')->with('success','Successfully Deleted!');

    }
}
