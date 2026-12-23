<?php

namespace App\Http\Controllers\Web;

use App\Model\WebOccupation;
use App\Model\WebState;
use App\Model\WebStateOccupation;
use App\Model\WebSpecialVisa;
use App\Model\WebStateVisa;
use App\Model\WebVisa_list;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class OccupationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $page_name      =   "Occupations";
        $page_title     =   "Revinr WEB || Occupations";

        //$webstate = WebState::orderBy('id', 'desc')->get();

        $weboccupation = WebOccupation::orderBy('id', 'desc')->get();

        return view('admin.web.occupation.index',compact('page_name','page_title', 'weboccupation', 'webstate'));
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $page_name      =   "Occupation Create";
        $page_title     =   "Revinr WEB || Occupation Create";

        $webstate = WebState::orderBy('id', 'desc')->get();
        $webspacialvisa = WebSpecialVisa::orderBy('name', 'asc')->get();

        return view('admin.web.occupation.create',compact('page_name','page_title', 'webstate','webspacialvisa'));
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
            'title' => 'required',
            'states_id' => 'required',
            'type' => 'required',

        ]);

        //    create listing


        //dd($request->all());

        $weboccupation = new WebOccupation;

        $weboccupation->title = $request->input('title');
        $weboccupation->status = 1;
        $weboccupation->anzseo = $request->input('anzseo');
        $weboccupation->shortcode = $request->input('shortcode');
        $weboccupation->details = $request->input('details');
        $weboccupation->notice = $request->input('notice');
        $weboccupation->type = $request->input('type');

        $weboccupation->slug = Str::slug($request->get('title'));

        $weboccupation->save();

        if (!empty($request->state_id)) {
            foreach ($request->state_id as $i => $value) {
                $variable = 'visatype_id_'.$i;
                foreach ($request->$variable as $row) {
                    $webstateoccupation = new WebStateOccupation;
                    $webstateoccupation->visatype_id = $row;
                    $webstateoccupation->occupations_id = $weboccupation->id;
                    $webstateoccupation->states_id = $value;
                    $webstateoccupation->save();
                }
            } 
        }
       

        return redirect()->action('Web\OccupationController@index')->with('success','Successfully Updated!');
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
        $page_name      =   "Occupation Edit";
        $page_title     =   "Revinr WEB || Occupation Edit";

        $webstates = WebState::orderBy('id', 'desc')->get();
        $webspacialvisa = WebSpecialVisa::orderBy('name', 'asc')->get();

        $weboccupation = WebOccupation::find($id);

        $web_states = WebStateOccupation::where('occupations_id', $weboccupation->id)->pluck('states_id')->toArray();

        $web_states = array_unique($web_states);

        $webstate = WebState::whereIn('id', $web_states)->orderBy('id', 'desc')->get();
        $webvisaparent = WebVisa_list::where('id', 1)->orderBy('name', 'asc')->get();

        $list = array();

        foreach ($webstate as $key => $value) {
            $webvisalist = array();
            foreach($webvisaparent as $row){
                $childs = WebVisa_list::where('parent_id', $row->id)->orderBy('name', 'asc')->get();

                if(count($childs) > 0){
                    $webvisalist[] = array(
                        'parent' => $row->name,
                        'parent_id' => $row->id,
                        'childs' => $childs
                    );
                }
            }
            $variable = str_replace(' ', '_', strtolower($value->name));
            $list[] = array(
                'state_id' => $value->id,
                'state'    => $value->name,
                'variable'    => $variable,
                'visa_list' => $webvisalist
            );
        }

        $model = new WebStateOccupation;

        return view('admin.web.occupation.edit',compact('page_name','page_title', 'webstates','web_states', 'weboccupation','webspacialvisa','list','model'));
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
        $weboccupation = WebOccupation::find($id);

        $weboccupation->title = $request->input('title');
        $weboccupation->anzseo = $request->input('anzseo');
        $weboccupation->shortcode = $request->input('shortcode');
        $weboccupation->details = $request->input('details');
        $weboccupation->notice = $request->input('notice');
        $weboccupation->type = $request->input('type');

        $weboccupation->slug = $request->input('slug');

        $weboccupation->update();

        WebStateOccupation::where('occupations_id', $weboccupation->id)->delete();

        if (!empty($request->state_id)) {
            foreach ($request->state_id as $i => $value) {
                $variable = 'visatype_id_'.$i;
                foreach ($request->$variable as $row) {
                    $webstateoccupation = new WebStateOccupation;
                    $webstateoccupation->visatype_id = $row;
                    $webstateoccupation->occupations_id = $weboccupation->id;
                    $webstateoccupation->states_id = $value;
                    $webstateoccupation->save();
                }
            }
        }    

        return redirect()->action('Web\OccupationController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $weboccupation = WebOccupation::find($id);

        $weboccupation->delete();

        return redirect()->action('Web\OccupationController@index')->with('success','Successfully Updated!');


    }

    public function get_visatypes($states)
    {
        $webstate = WebState::whereIn('id', json_decode($states))->orderBy('id', 'desc')->get();
        $webvisaparent = WebVisa_list::where('id', 1)->orderBy('name', 'asc')->get();

        $list = array();

        foreach ($webstate as $key => $value) {
            $webvisalist = array();
            foreach($webvisaparent as $row){
                $childs = WebVisa_list::where('parent_id', $row->id)->orderBy('name', 'asc')->get();

                if(count($childs) > 0){
                    $webvisalist[] = array(
                        'parent' => $row->name,
                        'parent_id' => $row->id,
                        'childs' => $childs
                    );
                }
            }
            $variable = str_replace(' ', '_', strtolower($value->name));
            $list[] = array(
                'state_id' => $value->id,
                'state'    => $value->name,
                'variable'    => $variable,
                'visa_list' => $webvisalist
            );
        }

        return view('admin.web.occupation.visa_list',compact('list'));
    }
}
