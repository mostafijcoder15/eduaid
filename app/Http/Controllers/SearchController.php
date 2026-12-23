<?php

namespace App\Http\Controllers;

use App\Model\WebKnowledge;
use App\Model\WebCase_study;
use App\Model\WebNews;
use App\Model\WebBlog;
use App\Model\WebOccupation;
use App\Model\WebSpecialVisa;
use App\Model\WebFaq;
use App\Model\WebUniversity;
use App\Model\WebVisa_list;

use DB;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SearchController extends Controller
{
    public function search(Request $request)
    {
 		$search_category = array(
 			[
	 			'subject' => 'Blog',
	 			'table' => 'web_blogs',
	 			'title_row' => 'title',
	 			'details_row' => 'details',
	 			'link' => 'blog'
	 		],
	 		[
	 			'subject' => 'Case',
	 			'table' => 'web_case_study',
	 			'title_row' => 'title',
	 			'details_row' => 'description',
	 			'link' => 'case-study'
	 		],
	 		[
	 			'subject' => 'FAQ',
	 			'table' => 'web_faqs',
	 			'title_row' => 'title',
	 			'details_row' => 'details',
	 			'link' => 'faq'
	 		],
	 		[
	 			'subject' => 'Knowledge',
	 			'table' => 'web_knowledges',
	 			'title_row' => 'title',
	 			'details_row' => 'description',
	 			'link' => 'knowledge'
	 		],
	 		[
	 			'subject' => 'News',
	 			'table' => 'web_news',
	 			'title_row' => 'title',
	 			'details_row' => 'news',
	 			'link' => 'news'
	 		],
	 		[
	 			'subject' => 'Occupation',
	 			'table' => 'web_occupations',
	 			'title_row' => 'title',
	 			'details_row' => 'details',
	 			'link' => 'occupation'
	 		],
	 		[
	 			'subject' => 'Special Visa',
	 			'table' => 'web_special_visas',
	 			'title_row' => 'name',
	 			'details_row' => 'details',
	 			'link' => 'specialvisa'
	 		],
	 		[
	 			'subject' => 'University',
	 			'table' => 'web_universities',
	 			'title_row' => 'name',
	 			'details_row' => 'details',
	 			'link' => 'university'
	 		],
	 		[
	 			'subject' => 'Service',
	 			'table' => 'web_visa_types',
	 			'title_row' => 'name',
	 			'details_row' => 'details',
	 			'link' => 'service'
	 		]
 		);

  		$result = array();

  		if($request->has('search') && $request->search != null){
  			$search = $request->search;
	  		foreach ($search_category as $value) {
	  			$data = DB::table($value['table'])->where($value['title_row'],'like','%'.$search.'%')->orWhere($value['details_row'],'like','%'.$search.'%')->get();
	  			if(count($data) > 0){
	  				foreach ($data as $key => $row) {
	  					$title = $value['title_row'];
	  					$details = $value['details_row'];
	  					if($value['subject'] != 'FAQ' ){
		  					$result_row = array(
		  						'id' => $row->id,
		  						'slug' => $row->slug,
		  						'title' => $row->$title,
		  						'details' => $row->$details,
		  						'link' => $value['link'],
		  						'subject' => $value['subject'],
		  					);
		  				}else{
		  					$result_row = array(
		  						'id' => $row->id,
		  						'title' => $row->$title,
		  						'details' => $row->$details,
		  						'link' => $value['link'],
		  						'subject' => $value['subject'],
		  					);
		  				}
	  					array_push($result, $result_row);
	  				}
	  			}
	  		}
	  	}

        return view('site.search', compact('result'));
    }
}
