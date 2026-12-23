<?php

namespace App\Http\Controllers;

use App\Model\Account_head;
use App\Model\Activity_log;
use App\Model\Currency;
use App\Model\Invoice;
use App\Model\Invoice_item;
use App\Model\Journal;
use App\Model\Lead;
use App\Model\Task;
use App\Model\AgentQuestion;
use App\Expert;
use App\Webstudent;
use App\User;
use Auth;
use App\Model\Service;
use App\Model\UserNotice;
use App\Model\Service_status;
use App\Model\Lead_service;
use Illuminate\Http\Request;
use Session;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth', ['except'=>'send_sms']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $user = Auth::user();
        $user_role_ids = Auth::user()->roles->pluck('id');

        // $questions = AgentQuestion::with(['category_data','assigned','user'])->where('assigned_expert', null)->where('paid', 1)->orderBy('id','DESC')->get();
        // $experts= Expert::with(['categories'])->where('status',1)->orderBy('name','ASC')->get();

        $questions=[];
        $experts=[];

        date_default_timezone_set("Asia/Dhaka");
        $page_title = "Welcome Revinr CRM";
        $page_name = "dashboard";
        $users      =  User::all();
        $today      = date('Y-m-d H:i:s',time());
        $yesterday  = date('Y-m-d H:i:s',strtotime("yesterday"));
        if(Auth::id() == 1){
            $yesterday_total_task = Task::whereDate('created_at','=',$yesterday)->count();

            $yesterday_total_done = Task::whereDate('created_at','=',$yesterday)->where('status',1)->count();

            $yesterday_total_appointment = Task::whereDate('created_at','=',$yesterday)->where('type',1)->where('status',0)->count();

            $yesterday_total_phone = Task::whereDate('created_at','=',$yesterday)->where('type',2)->where('status',0)->count();

            $yesterday_total_email = Task::whereDate('created_at','=',$yesterday)->where('type',3)->where('status',0)->count();
            //array($from, $to)
            $week  = date('Y-m-d H:i:s',strtotime("-7days"));

            $week_total_task = Task::whereBetween('created_at',array($week, $today))->count();

            $week_total_done = Task::whereBetween('created_at',array($week, $today))->where('status',1)->count();

            $week_total_appointment = Task::whereBetween('created_at',array($week, $today))->where('type',1)->count();

            $week_total_phone = Task::whereBetween('created_at',array($week, $today))->where('type',2)->count();

            $week_total_email = Task::whereBetween('created_at',array($week, $today))->where('type',3)->count();
        } else {
            $yesterday_total_task = Task::where('created_by',Auth::id())->whereDate('created_at','=',$yesterday)->count();

            $yesterday_total_done = Task::where('created_by',Auth::id())->whereDate('created_at','=',$yesterday)->where('status',1)->count();

            $yesterday_total_appointment = Task::where('created_by',Auth::id())->whereDate('created_at','=',$yesterday)->where('type',1)->where('status',0)->count();

            $yesterday_total_phone = Task::where('created_by',Auth::id())->whereDate('created_at','=',$yesterday)->where('type',2)->where('status',0)->count();

            $yesterday_total_email = Task::where('created_by',Auth::id())->whereDate('created_at','=',$yesterday)->where('type',3)->where('status',0)->count();
            //array($from, $to)
            $week  = date('Y-m-d H:i:s',strtotime("-7days"));

            $week_total_task = Task::where('created_by',Auth::id())->whereBetween('created_at',array($week, $today))->count();

            $week_total_done = Task::where('created_by',Auth::id())->whereBetween('created_at',array($week, $today))->where('status',1)->count();

            $week_total_appointment = Task::where('created_by',Auth::id())->whereBetween('created_at',array($week, $today))->where('type',1)->count();

            $week_total_phone = Task::where('created_by',Auth::id())->whereBetween('created_at',array($week, $today))->where('type',2)->count();

            $week_total_email = Task::where('created_by',Auth::id())->whereBetween('created_at',array($week, $today))->where('type',3)->count();
        }

        if(Auth::id() == 1) {
            $sql_lead="SELECT MONTH(created_at) as month_name,COUNT(id) as total_count FROM leads GROUP BY YEAR(created_at),MONTH(created_at)";
        } else {
            $uid = Auth::id();
            $sql_lead="SELECT MONTH(created_at) as month_name,COUNT(id) as total_count FROM leads WHERE created_by=".$uid." OR assigned_to=".$uid." GROUP BY YEAR(created_at),MONTH(created_at)";
        }



        $lead_report_data=\DB::select($sql_lead);
        $rep_month=[];
        $months = array(1,2,3,4,5,6,7,8,9,10,11,12);
        $report = array(0,0,0,0,0,0,0,0,0,0,0,0);
        if($lead_report_data)
        {
            foreach($lead_report_data as $row)
            {
                $pos = array_search($row->month_name, $months);
                if ($pos !== FALSE)
                {
                    $report[$pos] = $row->total_count;
                }
            }
        }
        foreach ($months as $month) {
            array_push($rep_month,$this->get_month_name($month));
        }
        $lead_count='['.implode(',',$report).']';

        $leads      =   Lead::all();
        $one_week   =   date('Y-m-d H:i:s',strtotime("-7 days"));
        $two_week   =   date('Y-m-d H:i:s',strtotime("-14 days"));
        $three_week =   date('Y-m-d H:i:s',strtotime("-21 days"));
        $one_month  =   date('Y-m-d H:i:s',strtotime("-30 days"));
        $one_week_count=0;
        $one_week_lead=array();
        $two_week_count=0;
        $two_week_lead=array();
        $three_week_count=0;
        $three_week_lead=array();
        $one_month_count=0;
        $one_month_lead=array();
        $one_month_greater_count=0;
        $one_month_greater_lead=array();

        if(Auth::id() ==1){
            $lead_data="SELECT t1.`lead_id`,t1.`created_at` FROM `tasks` t1 WHERE t1.id= (SELECT t2.id from `tasks` t2 WHERE t2.lead_id=t1.lead_id AND t2.lead_id >0 ORDER BY t2.id DESC LIMIT 1)";
        } else {
            $lead_data="SELECT t1.`lead_id`,t1.`created_at` FROM `tasks` t1 WHERE t1.id= (SELECT t2.id from `tasks` t2 WHERE t2.lead_id=t1.lead_id AND t2.lead_id >0 AND t2.created_by NOT IN ( 1 ) ORDER BY t2.id DESC LIMIT 1)";
        }


        $report_data_lead=\DB::select($lead_data);
        foreach($report_data_lead as $rdl){
            if(date('Y-m-d H:i:s', strtotime($rdl->created_at)) > $one_week ){
                $one_week_count++;
                array_push($one_week_lead, $rdl->lead_id);
            } else if(date('Y-m-d H:i:s', strtotime($rdl->created_at)) > $two_week && date('Y-m-d H:i:s', strtotime($rdl->created_at)) < $one_week ){
                $two_week_count++;
                array_push($two_week_lead, $rdl->lead_id);
            }  else if(date('Y-m-d H:i:s', strtotime($rdl->created_at)) > $three_week && date('Y-m-d H:i:s', strtotime($rdl->created_at)) < $two_week ){
                $three_week_count++;
                array_push($three_week_lead, $rdl->lead_id);
            }   else if(date('Y-m-d H:i:s', strtotime($rdl->created_at)) > $one_month && date('Y-m-d H:i:s', strtotime($rdl->created_at)) < $three_week ){
                $one_month_count++;
                array_push($one_month_lead, $rdl->lead_id);
            } else {
                $one_month_greater_count++;
                array_push($one_month_greater_lead, $rdl->lead_id);
            }
        }
        $client_no=Lead::where('is_client',1)->count();
        if(Auth::id() ==1) {
            $ttl_invoice=Invoice::where(\DB::raw("MONTH(invoice_date)"),'=',\DB::raw('MONTH(NOW())'))->count();
            $ttl_due_invoice=Invoice::where(\DB::raw("MONTH(due_date)"),'<=',\DB::raw('MONTH(NOW())'))
                ->where('due_date','<',\DB::raw('NOW()'))
                ->where('status',0)->count();
        } else {

            $ttl_invoice=Invoice::where('created_by',Auth::id())->where(\DB::raw("MONTH(invoice_date)"),'=',\DB::raw('MONTH(NOW())'))->count();
            $ttl_due_invoice=Invoice::where('created_by',Auth::id())->where(\DB::raw("MONTH(due_date)"),'<=',\DB::raw('MONTH(NOW())'))
                ->where('due_date','<',\DB::raw('NOW()'))
                ->where('status',0)->count();
        }
        $all_due=Invoice::where('status','=',0)->get();
        $due=0;
        if(count($all_due)>0)
        {
            foreach($all_due as $dues){

                $temp_amount=$dues->total_amount;
                $curr = Currency::find($dues->currency);
                $amount = $curr->rate*$temp_amount;
                $due+=$amount;
            }
        }
        $all_month_due=Invoice::whereMonth('due_date','=',date('m'))->where('status','=',0)->get();

        $monthly_due=0;
        if(count($all_month_due)>0)
        {
            foreach($all_month_due as $due_id){
                $temp__month_amount=$due_id->total_amount;
                $curr1 = Currency::find($due_id->currency);
                $amount1 = $curr1->rate*$temp__month_amount;
                $monthly_due+=$amount1;
            }
        }
        //dd($monthly_due);
        $all_month_collected=Invoice::whereMonth('due_date','=',date('m'))->where('status','=',1)->get();
        $monthly_collected=0;
        if(count($all_month_collected)>0)
        {
            foreach($all_month_collected as $due_id){
                $temp__month_amount=$due_id->total_amount;
                $curr1 = Currency::find($due_id->currency);
                $amount1 = $curr1->rate*$temp__month_amount;
                $monthly_collected+=$amount1;
            }
        }
        $banks=Account_head::where('parent_head','=',4)->orWhere('id',50)->get();
        if(count($banks)>0)
        {
            foreach($banks as $bank)
            {
                $bank_name      =   $bank->name;
                $debit_accounts     =   Journal::where('debit_account','=',$bank->id)->get();
                $credit_accounts    =   Journal::where('credit_account','=',$bank->id)->get();
                $balance        =   (float)$bank->opening_balance;
                foreach($debit_accounts as $debit)
                {
                    $balance    +=  $debit->amount;


                }

                foreach($credit_accounts as $credit)
                {
                    $balance    -=   $credit->amount;
                }
                $total_balances[]   =   array('bank_name'=>$bank_name,'balance'=>$balance);
            }
            $banks          =   $total_balances;
        }
        else
        {
            $banks          =   '';
        }
        $sql_exp="SELECT MONTH(j.created_at) as month_name,SUM(j.amount) as total_amount FROM journals j  JOIN account_heads ahd  ON j.ref_id = ahd.id WHERE ahd.type_id = 2 GROUP BY YEAR(j.created_at),MONTH(j.created_at)";

        $expense_report_data=\DB::select($sql_exp);
        $sql_revenue="SELECT MONTH(j.created_at) as month_name,SUM(j.amount) as total_amount FROM journals j  JOIN account_heads ahd  ON j.ref_id = ahd.id WHERE ahd.type_id = 4 GROUP BY YEAR(j.created_at),MONTH(j.created_at)";

        $revenue_report_data=\DB::select($sql_revenue);
        $exp_report = array(0,0,0,0,0,0,0,0,0,0,0,0);
        $rev_report = array(0,0,0,0,0,0,0,0,0,0,0,0);
        if($expense_report_data)
        {
            foreach($expense_report_data as $row)
            {
                $pos = array_search($row->month_name, $months);
                if ($pos !== FALSE)
                {
                    $exp_report[$pos] = $row->total_amount;
                }
            }
        }
        if($revenue_report_data)
        {
            foreach($revenue_report_data as $row)
            {
                $pos = array_search($row->month_name, $months);
                if ($pos !== FALSE)
                {
                    $rev_report[$pos] = $row->total_amount;
                }
            }
        }
        $rev_amount='['.implode(',',$rev_report).']';
        $exp_amount='['.implode(',',$exp_report).']';
        $all_counselors  =   Invoice::with(['user'])->get();
        $userss=array();
        $user_info_array=array();
        foreach($all_counselors as $u){
            

            if(!in_array($u->created_by, $userss))
            {
                if($u->user){
                
                    array_push($userss,$u->created_by);
                    $new_info=array('user_name'=>$u->user->name,'user_id'=>$u->created_by);
                    array_push($user_info_array, $new_info);
                }
               
            }
        }
        //dd($user_info_array);


        $counselor_wise_report = array();

        foreach($user_info_array as $counselor)
        {
            $total_amount=0;
            $collected_amount=0;
            $due_amount=0;
            $counselor_name                     =   $counselor['user_name'];

            $counselor_invoice_ids              =   Invoice::whereMonth('created_at','=',date('m'))->where('created_by','=',$counselor['user_id'])->pluck('id');

            $counselor_collected_invoice_ids    =   Invoice::whereMonth('created_at','=',date('m'))->where('created_by','=',$counselor['user_id'])->where('status','=',1)->pluck('id');

            $counselor_due_invoice_ids          =   Invoice::whereMonth('created_at','=',date('m'))->where('created_by','=',$counselor['user_id'])->where('status','=',0)->pluck('id');
            $total_count=0;
            foreach($counselor_invoice_ids as $row)
            {

                $all_billings=Invoice_item::where('invoice_id','=',$row)->pluck('payable_amount');
                foreach ($all_billings as  $value) {
                    $total_amount  +=$value;
                }
                $total_count++;
            }
            $collected_count=0;
            foreach($counselor_collected_invoice_ids as $row1)
            {

                $collected_billings=Invoice_item::where('invoice_id','=',$row1)->pluck('payable_amount');
                foreach ($collected_billings as  $value1) {
                    $collected_amount  +=$value1;
                }
                $collected_count++;
            }
            $due_count=0;
            foreach($counselor_due_invoice_ids as $row2)
            {
                $due_billings=Invoice_item::where('invoice_id','=',$row2)->pluck('payable_amount');
                foreach ($due_billings as  $value2) {
                    $due_amount  +=$value2;
                }
                $due_count++;
            }


            $counselor_wise_report[]=array(
                'name'=>$counselor_name,
                'total'=>$total_amount,
                'collected'=>$collected_amount,
                'due'=>$due_amount,
                'total_count'=>$total_count,
                'collected_count'=>$collected_count,
                'due_count'=>$due_count
            );

        }
        if(Auth::id()==1){
            $deadline_missed = Task::with(['user'])->where('type','<',4)->where('status',0)->where('due_date','<',$today)->orWhere('call_date','<',$today)->orderBy('id','DESC')->orderBy('priority_level','DESC')->limit(5)->get();
        } else {
            $deadline_missed = Task::with(['user'])->where('created_by',Auth::id())->where('status',0)->where('due_date','<',$today)->orderBy('id','DESC')->orderBy('priority_level','DESC')->limit(5)->get();
        }



        // if($user->hasRole('Admin')){
        //     $birthdaylist = DB::table('leads')->where('dob','=',date('Y-m-d 12:00:00',time()))->orderBy('id','desc')->get();

        // //$birthdaylist = Leads::whereRaw('DAYOFYEAR(curdate()) = DAYOFYEAR(dob)’)->get();
        // } else {
        //     $logged_user = Auth::id();
        //     $birthdaylist = DB::table('leads')->where('assigned_to',$logged_user)->where('dob','=',date('Y-m-d 12:00:00',time()))->orderBy('id','desc')->get();
        // }

        if  ($user->hasRole('Admin')){
            $birthdaylist = DB::table('leads')
                ->where(DB::raw("MONTH(dob)"), '=', date('m'))
                ->where(DB::raw("DAY(dob)"), '=', date('d'))
                ->orderBy('id','desc')
                ->get();
        }   else {
            $logged_user = Auth::id();
            $birthdaylist = DB::table('leads')->where('assigned_to',$logged_user)
                ->where(DB::raw("MONTH(dob)"), '=', date('m'))
                ->where(DB::raw("DAY(dob)"), '=', date('d'))
                ->orderBy('id','desc')->get();

        }
        // Total Amount of Client
        if ( $user->hasRole('Admin')) {
            $data['totalClient']    = DB::table('leads')
                ->count();
        }   else {
            $logged_user = Auth::id();
              $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids); 
            
            
            $data['totalClient']    = DB::table('leads')
                ->whereIn('id',$all_lead_ids)
                ->count();
        }

        // Total Amount of Client With Status 4
        if ( $user->hasRole('Admin')) {
            $data['clientLead']    = DB::table('leads')
                ->where('status_id','>',1)  
                ->count();
        }   else {
            
            $logged_user = Auth::id();
              $assigned_lead_ids =Lead::where('assigned_to',$user->id)->pluck('id')->toArray();
            $created_lead_ids  =Lead::Where('created_by',$user->id)->pluck('id')->toArray();
            $relation_lead_ids =DB::table('relation_officers')->where('user_id', $user->id)->pluck('lead_id')->toArray();
            
            $all_lead_ids =array_merge($assigned_lead_ids,$created_lead_ids,$relation_lead_ids); 
            

            $data['clientLead']    = DB::table('leads')
            ->whereIn('id',$all_lead_ids)
                ->where('status_id','>',1) 
                ->count();
        }


        // Notice board Result
        if($user->hasRole('Admin')){
            $notceboard = DB::table('noticeboard')->where('deadline','>=',date('Y-m-d h:i:s',time()-(24*60*60)))
                ->where('status',1)->orderBy('id','desc')
                ->get();
        } else {
            $logged_user = Auth::id();
            $visibleto =  UserNotice::where('user_id',$logged_user)->pluck('notice_id')->toArray();
            $notceboard = DB::table('noticeboard')->whereIn('id',$visibleto)
                ->where('deadline','>=',date('Y-m-d h:i:s',time()-(24*60*60)))
                ->where('status',1)->orderBy('id','desc')
                ->get();
        }


        // Service Report
        $ReportSq = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=4 
                    AND A.status=1 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 1 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");

        $userArray = [];
        $dataArray = [];
        foreach ($ReportSq as $val) {
            $userArray[$val->user_name] = $val->user_name;
            $dataArray[$val->serviceName][$val->user_name] = $val->countId;
        }


        // Last 3 Month
        // Service Report
        $ReportSq3 = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=4 
                    AND A.status=1 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 3 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");

        $userArray3 = [];
        $dataArray3 = [];
        foreach ($ReportSq3 as $val) {
            $userArray3[$val->user_name] = $val->user_name;
            $dataArray3[$val->serviceName][$val->user_name] = $val->countId;
        }


        // Last 6 Month
        // Service Report
        $ReportSq6 = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=4 
                    AND A.status=1 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 6 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");

        $userArray6 = [];
        $dataArray6 = [];
        foreach ($ReportSq6 as $val) {
            $userArray6[$val->user_name] = $val->user_name;
            $dataArray6[$val->serviceName][$val->user_name] = $val->countId;
        }

        // Last 12 Month
        // Service Report
        $ReportSq12 = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=4 
                    AND A.status=1 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 12 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");
        
       // dd($ReportSq12);

        $userArray12 = [];
        $dataArray12 = [];
        foreach ($ReportSq12 as $val) {
            $userArray12[$val->user_name] = $val->user_name;
            $dataArray12[$val->serviceName][$val->user_name] = $val->countId;
        }

// End of Business Migration Report




        $visaReportSq = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=9 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 1 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");

        $userArrayVisa = [];
        $dataArrayVisa = [];
        foreach ($visaReportSq as $val) {
            $userArrayVisa[$val->user_name] = $val->user_name;
            $dataArrayVisa[$val->serviceName][$val->user_name] = $val->countId;
        }

        // 3 Month Report
        $visaReportSq3 = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=9 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 3 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");

        $userArrayVisa3 = [];
        $dataArrayVisa3 = [];
        foreach ($visaReportSq3 as $val) {
            $userArrayVisa3[$val->user_name] = $val->user_name;
            $dataArrayVisa3[$val->serviceName][$val->user_name] = $val->countId;
        }

        // 6 Month Report
        // 3 Month Report
        $visaReportSq6 = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=9 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 6 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");

        $userArrayVisa6 = [];
        $dataArrayVisa6 = [];
        foreach ($visaReportSq6 as $val) {
            $userArrayVisa6[$val->user_name] = $val->user_name;
            $dataArrayVisa6[$val->serviceName][$val->user_name] = $val->countId;
        }

        // 12 Month Report
        $visaReportSq12 = DB::select("
            SELECT COUNT(B.id) AS countId, 
                    A.name AS serviceName, 
                    D.name AS user_name 
                FROM service_statuses AS A 
                LEFT JOIN lead_services AS B ON A.id=B.service_status_id 
                LEFT JOIN leads AS C ON B.lead_id=C.id 
                LEFT JOIN users AS D ON C.assigned_to=D.id 
                    WHERE A.service_id=9 AND DATE(A.created_at) >= DATE(NOW() - INTERVAL 6 MONTH)
                    GROUP BY A.id, C.assigned_to

        ");

        $userArrayVisa12 = [];
        $dataArrayVisa12 = [];
        foreach ($visaReportSq12 as $val) {
            $userArrayVisa12[$val->user_name] = $val->user_name;
            $dataArrayVisa12[$val->serviceName][$val->user_name] = $val->countId;
        }


        // Skilled Migration Report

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
                            ORDER BY 1) AND  DATE(A.created_at) >= DATE(NOW() - INTERVAL 1 MONTH) 
                    GROUP BY A.id , C.assigned_to");

        $userArraySkilled = [];
        $dataArraySkilled = [];
        foreach ($SkiledReportSq as $val) {
            // echo "<pre>";
            // print_r ($val);
            // echo "</pre>";
            $userArraySkilled[$val->user_name] = $val->user_name;
            $dataArraySkilled[$val->serviceName][$val->user_name] = $val->countId;
        }


        // Last 3 Month
        $SkiledReportSq3 = DB::select("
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
                                    ORDER BY 1) AND  DATE(A.created_at) >= DATE(NOW() - INTERVAL 3 MONTH) 
                            GROUP BY A.id , C.assigned_to");

        $userArraySkilled3 = [];
        $dataArraySkilled3 = [];
        foreach ($SkiledReportSq3 as $val) {
            // echo "<pre>";
            // print_r ($val);
            // echo "</pre>";
            $userArraySkilled3[$val->user_name] = $val->user_name;
            $dataArraySkilled3[$val->serviceName][$val->user_name] = $val->countId;
        }
        // Last 6 Month
        $SkiledReportSq6 = DB::select("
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
                                    ORDER BY 1) AND  DATE(A.created_at) >= DATE(NOW() - INTERVAL 6 MONTH) 
                            GROUP BY A.id , C.assigned_to");

        $userArraySkilled6 = [];
        $dataArraySkilled6 = [];
        foreach ($SkiledReportSq6 as $val) {
            // echo "<pre>";
            // print_r ($val);
            // echo "</pre>";
            $userArraySkilled6[$val->user_name] = $val->user_name;
            $dataArraySkilled6[$val->serviceName][$val->user_name] = $val->countId;
        }
        // Last 6 Month
        $SkiledReportSq12 = DB::select("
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
                                ORDER BY 1) AND  DATE(A.created_at) >= DATE(NOW() - INTERVAL 12 MONTH) 
                        GROUP BY A.id , C.assigned_to");

        $userArraySkilled12 = [];
        $dataArraySkilled12 = [];
        foreach ($SkiledReportSq12 as $val) {
            // echo "<pre>";
            // print_r ($val);
            // echo "</pre>";
            $userArraySkilled12[$val->user_name] = $val->user_name;
            $dataArraySkilled12[$val->serviceName][$val->user_name] = $val->countId;
        }

        // End of Service Report
        return view('admin.dashboard',compact(
            'page_title',
            'page_name',
            'users',
            'questions',
            'experts',
            'yesterday_total_task',
            'yesterday_total_done',
            'yesterday_total_appointment',
            'yesterday_total_phone',
            'yesterday_total_email',
            'week_total_task',
            'week_total_done',
            'week_total_appointment',
            'week_total_phone',
            'week_total_email',
            'lead_count',
            'rep_month',
            'one_week_count',
            'two_week_count',
            'three_week_count',
            'one_month_count',
            'one_month_greater_count',
            'client_no',
            //'totalClient',
            'ttl_invoice',
            'ttl_due_invoice',
            'due',
            'monthly_due',
            'monthly_collected',
            'banks',
            'rev_amount',
            'exp_amount',
            'counselor_wise_report',
            'deadline_missed',
            'notceboard',
            'birthdaylist',
            'userArray',
            'dataArray',
            'userArray3',
            'dataArray3',
            'userArray6',
            'dataArray6',
            'userArray12',
            'dataArray12',
            'userArrayVisa',
            'dataArrayVisa',
            'userArrayVisa3',
            'dataArrayVisa3',
            'userArrayVisa6',
            'dataArrayVisa6',
            'userArrayVisa12',
            'dataArrayVisa12',
            'userArraySkilled',
            'dataArraySkilled',
            'userArraySkilled3',
            'dataArraySkilled3',
            'userArraySkilled6',
            'dataArraySkilled6',
            'userArraySkilled12',
            'dataArraySkilled12'
        ))->with($data);
    }

    function get_month_name($month_number)
    {
        $month_name='';
        switch ($month_number) {
            case '1':
                $month_name='January';
                break;

            case '2':
                $month_name='February';
                break;


            case '3':
                $month_name='March';
                break;

            case '4':
                $month_name='April';
                break;

            case '5':
                $month_name='May';
                break;

            case '6':
                $month_name='June';
                break;

            case '7':
                $month_name='July';
                break;

            case '8':
                $month_name='August';
                break;

            case '9':
                $month_name='September';
                break;

            case '10':
                $month_name='October';
                break;

            case '11':
                $month_name='November';
                break;
            case '12':
                $month_name='December';
                break;

            default:
                # code...
                break;
        }

        return $month_name;
    }

    public function all($username)
    {
        $username = User::where('name', $username)->first();
        
        $leads = DB::table('leads')->where('assigned_to', $username->id)->get(); 

        return view('admin.lead.reg_lead')->with(['leads' => $leads, 'page_title' => 'Reg Lead', 'page_name'=>'Reg Lead']);

    }


    public function skill($username)
    {
        $username = User::where('name', $username)->first();
        $skills = DB::table('leads')->where('assigned_to', $username->id)->get();

        return view('admin.lead.skill_lead')->with(['skills' => $skills, 'page_title' => 'Skill Lead', 'page_name'=>'Reg Lead']);

    }


    public function student($username)
    {
        $username = User::where('name', $username)->first();
        $students = DB::table('leads')->where('assigned_to', $username->id)->get();

        return view('admin.lead.student')->with(['students' => $students, 'page_title' => 'Student Lead', 'page_name'=>'Reg Lead']);

    }


    public function leadlog(){
        $leadlog = DB::select('select * from leads_logs');

        return view('admin.lead.leadlog')->with(['leadlog' => $leadlog, 'page_title' => 'Lead Log', 'page_name'=>'Lead Log']);
    }


    public function send_sms($numbers='01715864162', $text='Testing SMS from Eduaid...'){

        $client=new \GuzzleHttp\Client;

        $response=$client->request('GET', 'http://bdhorizon.com/httpapi/sendsms',[
            'query'=>[
                'userId'=>config('sms.user_id'),
                'password'=>config('sms.password'),
                'smsText'=>$text,
                'commaSeperatedReceiverNumbers'=>$numbers
            ]
        ]);

        echo "Testing SMS from Eduaid Sended To 01715864162";

    } 

}