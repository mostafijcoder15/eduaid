<?php

namespace App\Http\ViewComposers;
use Auth;
use DB;
use App\Model\WebVisa_list;
use Illuminate\Contracts\View\View;

class SiteComposer {

    public function compose(View $view){
        $webvisaparent = WebVisa_list::where('country_id', 16)->where('parent_id', 0)->where('menushow', 1)->orderBy('id', 'asc')->get();

        $webvisalist = array();

        foreach($webvisaparent as $row){
            $childs = WebVisa_list::where('parent_id', $row->id)->where('menushow', 1)->orderBy('name', 'asc')->get();

            if(count($childs) > 0){
                $webvisalist[] = array(
                    'parent_id' => $row->id,
                    'parent' => $row->name,
                    'parent_slug' => $row->slug,
                    'childs' => $childs
                );
            }
        }
        // for canada
            $web_c_visaparent = WebVisa_list::where('country_id', 2)->where('parent_id', 0)->where('menushow', 1)->orderBy('id', 'asc')->get();
            
            $web_c_visalist = array();

            foreach($web_c_visaparent as $c_row){
 
 
             $childs = WebVisa_list::where('parent_id', $c_row->id)->where('menushow', 1)->orderBy('name', 'asc')->get();

                if(count($childs) > 0){
                    $web_c_visalist[] = array(
                        'parent_id' => $c_row->id,
                        'parent' => $c_row->name,
                        'parent_slug' => $c_row->slug,
                        'childs' => $childs
                    );
                }

                
            }

        $view->with('c_visa_list',$web_c_visalist)->with('visa_list',$webvisalist);
    }
}

?>