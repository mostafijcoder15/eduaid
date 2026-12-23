<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\Model\Service;
use App\Model\Country;
use App\Model\Service_status;
use App\Model\Lead_service;

class ServiceReportController extends Controller
{
	public function business_migration_report(){

			$ReportSq = DB::select("
				SELECT COUNT(B.id) AS countId, 
						A.name AS serviceName, 
						D.name AS user_name 
					FROM service_statuses AS A 
					LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
					LEFT JOIN leads AS C ON B.lead_id=C.id 
					LEFT JOIN users AS D ON C.assigned_to=D.id 
						where A.service_id=4
						GROUP BY A.id, C.assigned_to

			");


			// echo "<pre>";
			// print_r ($ReportSq);
			// echo "</pre>";
			// exit;

		$userArray = [];
		$dataArray = [];
		foreach ($ReportSq as $val) {
			$userArray[$val->user_name] = $val->user_name;
			$dataArray[$val->serviceName][$val->user_name] = $val->countId;
		}



		$service_statuses = Service_status::where('status',1)->where('service_id',4)->get();
		foreach($service_statuses as $service_status){
			$lead_service_count = Lead_service::where('service_id',4)->where('service_status_id',$service_status->id)->count();
			$final_array[] 	= 	array(
									'id'=>$service_status->id,
									'name'=>$service_status->name,
									'count'=>$lead_service_count
								);
		}
		$msg = '';
		$page_name="Business Migration Report";
        $page_title="Revinr CRM || Services";
        return view('admin.report.business',compact('final_array','page_name','page_title','msg','userArray','dataArray'));
	}

	public function business_migration_search(Request $request){
		$from 	= date('Y-m-d',strtotime($request->from));
		$to 	= date('Y-m-d',strtotime($request->to));
		$service_statuses = Service_status::where('status',1)->where('service_id',4)->get();
		foreach($service_statuses as $service_status){
			$lead_service_count = Lead_service::where('service_id',4)->where('service_status_id',$service_status->id)->whereBetween('created_at',array($from,$to))->count();
			$final_array[] 	= 	array(
									'id'=>$service_status->id,
									'name'=>$service_status->name,
									'count'=>$lead_service_count
								);
		}
		if($request->to){
			$msg = 'Report From '.date('F j,Y',strtotime($request->from)).' To '.date('F j,Y',strtotime($request->to)) ;
		} else {
			$msg = 'Report From '.date('F j,Y',strtotime($request->from));
		}


			$ReportSq = DB::select("
				SELECT COUNT(B.id) AS countId, 
						A.name AS serviceName, 
						D.name AS user_name 
					FROM service_statuses AS A 
					LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
					LEFT JOIN leads AS C ON B.lead_id=C.id 
					LEFT JOIN users AS D ON C.assigned_to=D.id 
						where A.service_id=4 AND B.created_at BETWEEN {$from} AND {$to}
						GROUP BY A.id, C.assigned_to

			");


			// echo "<pre>";
			// print_r ($ReportSq);
			// echo "</pre>";
			// exit;

		$userArray = [];
		$dataArray = [];
		foreach ($ReportSq as $val) {
			$userArray[$val->user_name] = $val->user_name;
			$dataArray[$val->serviceName][$val->user_name] = $val->countId;
		}

		
		$page_name="Business Migration Report";
	    $page_title="Revinr CRM || Services";
	    return view('admin.report.business',compact('final_array','page_name','page_title','msg','userArray','dataArray'));
	}

	public function skilled_migration_report(){

		$services_id =	Service::where('status',1)->where('id',3)->orWhere('parent_id',3)->pluck('id');

		// echo "<pre>";
		// print_r ($services_id);
		// echo "</pre>";
		// exit;
		$service_statuses = Service_status::with(['service'])->where('status',1)->whereIn('service_id',$services_id)->get();



		$sub_group_id = Service::where('parent_id',3)->where('status',1)->pluck('id')->toArray();
		$parent ='N/A';
		foreach($service_statuses as $service_status){
			if(in_array($service_status->service_id, $sub_group_id)){
				$parent =$service_status->service->name;
			}
			$lead_service_count = Lead_service::whereIn('service_id',$services_id)->where('service_status_id',$service_status->id)->count();
			$final_array[] 	= 	array(
									'id'=>$service_status->id,
									'name'=>$service_status->name,
									'parent'=>$parent,
									'count'=>$lead_service_count
								);
		}





		$SkiledReportSq = DB::select("
						SELECT 
						    COUNT(B.id) AS countId,
						    A.name AS serviceName,
						    D.name AS user_name
						FROM
						    service_statuses AS A
						        LEFT JOIN
						    lead_services AS B ON A.id = B.service_status_id
						        LEFT JOIN
						    leads AS C ON B.lead_id = C.id
						        LEFT JOIN
						    users AS D ON C.assigned_to = D.id
						WHERE
						    A.service_id IN (SELECT 
						            S.id
						        FROM
						            services AS S
						        WHERE
						            S.parent_id = 3 UNION SELECT 
						            SM.fam_id
						        FROM
						            status_maps AS SM
						        WHERE
						            SM.state_id IN (SELECT 
						                    S.id
						                FROM
						                    services AS S
						                WHERE
						                    S.parent_id = 3) UNION SELECT 
						            SM.inv_id
						        FROM
						            status_maps AS SM
						        WHERE
						            SM.state_id IN (SELECT 
						                    S.id
						                FROM
						                    services AS S
						                WHERE
						                    S.parent_id = 3)
						        ORDER BY 1)
						GROUP BY A.id , C.assigned_to");
		
		$userArraySkilled = [];
		$dataArraySkilled = [];
		foreach ($SkiledReportSq as $val) {
			$userArraySkilled[$val->user_name] = $val->user_name;
			$dataArraySkilled[$val->serviceName][$val->user_name] = $val->countId;
		}
		
		
		$sub_groups = Service::where('parent_id',3)->where('status',1)->get();
		$msg = '';
		$page_name="Skilled Migration Report";
        $page_title="Revinr CRM || Services";
        return view('admin.report.skilled',compact('final_array','page_name','page_title','msg','sub_groups','userArraySkilled','dataArraySkilled'));
	}

	public function skilled_migration_search(Request $request){
		$from 	= date('Y-m-d',strtotime($request->from));
		$to 	= date('Y-m-d',strtotime($request->to));
		$parent ='N/A';

		if($request->sub_group_id == 0){
			$services_id =	Service::where('status',1)->where('id',3)->orWhere('parent_id',3)->pluck('id');
			$service_statuses = Service_status::with(['service'])->where('status',1)->whereIn('service_id',$services_id)->get();
			$sub_group_id = Service::where('parent_id',3)->where('status',1)->pluck('id')->toArray();
			foreach($service_statuses as $service_status){
				if(in_array($service_status->service_id, $sub_group_id)){
					$parent =$service_status->service->name;
				}
				$lead_service_count = Lead_service::where('service_status_id',$service_status->id)->whereBetween('created_at',array($from,$to))->count();
				$final_array[] 	= 	array(
										'id'=>$service_status->id,
										'name'=>$service_status->name,
										'parent'=>$parent,
										'count'=>$lead_service_count
									);
			}
		} else {
			$service_statuses = Service_status::with(['service'])->where('status',1)->where('service_id',$request->sub_group_id)->get();
			$sub_group_id = Service::where('id',$request->sub_group_id)->where('status',1)->pluck('id')->toArray();
			foreach($service_statuses as $service_status){
				if(in_array($service_status->service_id, $sub_group_id)){
					$parent =$service_status->service->name;
				}
				$lead_service_count = Lead_service::where('service_id',$request->sub_group_id)->where('service_status_id',$service_status->id)->whereBetween('created_at',array($from,$to))->count();
				$final_array[] 	= 	array(
										'id'=>$service_status->id,
										'name'=>$service_status->name,
										'parent'=>$parent,
										'count'=>$lead_service_count
									);
			}
		}
		
		if($request->to){
			$msg = 'Report From '.date('F j,Y',strtotime($request->from)).' To '.date('F j,Y',strtotime($request->to)) ;
		} else {
			$msg = 'Report From '.date('F j,Y',strtotime($request->from));
		}
		if($request->sub_group_id != 0){
			$sub_group_details = Service::find($request->sub_group_id);
			$msg .=" For ".$sub_group_details->name;
		}
		$sub_groups = Service::where('parent_id',3)->where('status',1)->get();




		$SkiledReportSq = DB::select("
						SELECT 
						    COUNT(B.id) AS countId,
						    A.name AS serviceName,
						    D.name AS user_name
						FROM
						    service_statuses AS A
						        LEFT JOIN
						    lead_services AS B ON A.id = B.service_status_id
						        LEFT JOIN
						    leads AS C ON B.lead_id = C.id
						        LEFT JOIN
						    users AS D ON C.assigned_to = D.id
						WHERE
						    A.service_id IN (SELECT 
						            S.id
						        FROM
						            services AS S
						        WHERE
						            S.parent_id = 3 UNION SELECT 
						            SM.fam_id
						        FROM
						            status_maps AS SM
						        WHERE
						            SM.state_id IN (SELECT 
						                    S.id
						                FROM
						                    services AS S
						                WHERE
						                    S.parent_id = 3) UNION SELECT 
						            SM.inv_id
						        FROM
						            status_maps AS SM
						        WHERE
						            SM.state_id IN (SELECT 
						                    S.id
						                FROM
						                    services AS S
						                WHERE
						                    S.parent_id = 3)
						        ORDER BY 1)
						GROUP BY A.id , C.assigned_to");
		
		$userArraySkilled = [];
		$dataArraySkilled = [];
		foreach ($SkiledReportSq as $val) {
			$userArraySkilled[$val->user_name] = $val->user_name;
			$dataArraySkilled[$val->serviceName][$val->user_name] = $val->countId;
		}

		$page_name="Skilled Migration Report";
        $page_title="Revinr CRM || Services";
        return view('admin.report.skilled',compact('final_array','page_name','page_title','msg','sub_groups','userArraySkilled','dataArraySkilled'));
	}

	public function student_visa_report(){

		$visaReportSq = DB::select("
			SELECT COUNT(B.id) AS countId, 
					A.name AS serviceName, 
					D.name AS user_name 
				FROM service_statuses AS A 
				LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
				LEFT JOIN leads AS C ON B.lead_id=C.id 
				LEFT JOIN users AS D ON C.assigned_to=D.id 
					where A.service_id=9
					GROUP BY A.id, C.assigned_to

		");

		$userArrayVisa = [];
		$dataArrayVisa = [];
		foreach ($visaReportSq as $val) {
			$userArrayVisa[$val->user_name] = $val->user_name;
			$dataArrayVisa[$val->serviceName][$val->user_name] = $val->countId;
		}




		$service_statuses = Service_status::where('status',1)->where('service_id',9)->get();
		foreach($service_statuses as $service_status){
			$lead_service_count = Lead_service::where('service_id',9)->where('service_status_id',$service_status->id)->count();
			$final_array[] 	= 	array(
									'id'=>$service_status->id,
									'name'=>$service_status->name,
									'count'=>$lead_service_count
								);
		}
		$msg = '';
		$page_name="Student Visa Report";
        $page_title="Revinr CRM || Services";
        return view('admin.report.student',compact('final_array','page_name','page_title','msg','dataArrayVisa','userArrayVisa'));
	}

	public function student_visa_search(Request $request){
		$from 	= date('Y-m-d',strtotime($request->from));
		$to 	= date('Y-m-d',strtotime($request->to));
		$service_statuses = Service_status::where('status',1)->where('service_id',9)->get();
		foreach($service_statuses as $service_status){
			$lead_service_count = Lead_service::where('service_id',9)->where('service_status_id',$service_status->id)->whereBetween('created_at',array($from,$to))->count();
			$final_array[] 	= 	array(
									'id'=>$service_status->id,
									'name'=>$service_status->name,
									'count'=>$lead_service_count
								);
		}
		if($request->to){
			$msg = 'Report From '.date('F j,Y',strtotime($request->from)).' To '.date('F j,Y',strtotime($request->to)) ;
		} else {
			$msg = 'Report From '.date('F j,Y',strtotime($request->from));
		}
		
		$page_name="Student Visa Report";
        $page_title="Revinr CRM || Services";
        return view('admin.report.student',compact('final_array','page_name','page_title','msg'));
	}
}
