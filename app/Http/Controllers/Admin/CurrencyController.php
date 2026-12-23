<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Country;
use App\Model\Currency;
use DB;
use Illuminate\Http\Request;


class CurrencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $currencies     =   Currency::with(['country'])->orderBy('id','DESC')->get();
        $page_name="Currencies";
        $page_title="Revinr CRM || Currencies";
        return view('admin.currency.index',compact('currencies','page_name','page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries      =   Country::where('service_country',1)->get();
        $page_name      =   "Currency Create";
        $page_title     =   "Revinr CRM || Currency Create";
        return view('admin.currency.create',compact('countries','page_name','page_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, 
            [
                'name' => 'required',
                'country_id' => 'required',
                'rate' => 'required|numeric',
                'short_code' => 'required',
            ],[
                'name.required' => 'Name is Required !',
                'country_id.required' => 'Country is Required !',
                'rate.required' => 'Rate is Required !',
                'rate.numeric' => 'Rate Invalid Formet !',
                'short_code.required' => 'Short Code is Required !',
            ]
        );
        $currency                           =   new Currency;
        $currency->name                     =   $request->name;
        $currency->country_id               =   $request->country_id;
        $currency->rate                     =   $request->rate;
        $currency->short_code               =   $request->short_code;
        $currency->status                   =   0;
        $currency->created_at               =   date('Y-m-d h:i:s',time());
        $currency->save();
        return redirect()->action('Admin\CurrencyController@index')->with('success','Currency Created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $currency       =   Currency::find($id);
        $countries      =   Country::where('service_country',1)->get();
        $page_name      =   "Currency Create";
        $page_title     =   "Revinr CRM || Currency Create";
        return view('admin.currency.edit',compact('countries','page_name','page_title','currency'));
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
        $this->validate($request, 
            [
                'name' => 'required',
                'country_id' => 'required',
                'rate' => 'required|numeric',
                'short_code' => 'required',
            ],[
                'name.required' => 'Name is Required !',
                'country_id.required' => 'Country is Required !',
                'rate.required' => 'Rate is Required !',
                'rate.numeric' => 'Rate Invalid Formet !',
                'short_code.required' => 'Short Code is Required !',
            ]
        );
        $currency                           =   Currency::find($id);
        $currency->name                     =   $request->name;
        $currency->country_id               =   $request->country_id;
        $currency->rate                     =   $request->rate;
        $currency->short_code               =   $request->short_code;
        $currency->updated_at               =   date('Y-m-d h:i:s',time());
        $currency->save();
        return redirect()->action('Admin\CurrencyController@index')->with('success','Currency Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $currency       =   Currency::find($id);
        $currency->delete();
        return redirect()->route('currency_list')->with('success','Currency Deleted successfully');
    }

    public function update_status($id,$value,$field_name){
        DB::table('currencies')->where('id',$id)->update(array($field_name=>$value));
    }

    public function get_conv_rate($currency_id){
        $currency       =   Currency::find($currency_id);
        return $currency->rate;
    }
}
