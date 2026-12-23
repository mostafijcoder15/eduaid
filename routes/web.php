<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', 'HomeController@index');
//chat/2

Route::get('/clc', function() {
	Artisan::call('cache:clear');
	Artisan::call('view:clear');
	Artisan::call('route:clear');
	Artisan::call('config:clear');
	return ('cache,view,route,config cleared');
	
	
	
});

Route::get('/public/{second?}/{third?}/{fourth?}', function(){
    $segments=request()->segments();
    
    $url='/';
    
    foreach($segments as $index=>$segment){
        if($index==0) continue;
        $url.=$segment.'/';
    }
    
    return redirect($url);
});


Route::post('/test', ['as' => 'web-chat-add', 'uses' => 'Web\DocumentController@chat']);


Route::post('/studenttest', ['as' => 'web-studentchat-add', 'uses' => 'Web\StudentDocumentController@chat']);



Route::group(['middleware' => ['cors']], function () {
	Route::get('/post_to_revinr/{name}/{email}/{date}/{country}/{mobile}/{occupation}/{prof_level}/{high_edu}/{age}/{skill}/{aus_aus_skill}/{aus_study}/{aus_area}/{aus_prof_year}/{aus_occupation}', 'Admin\LeadController@api_lead');
	Route::get('/post_to_revinr_with_score/{name}/{email}/{country}/{mobile}/{occupation}/{prof_level}/{high_edu}/{score}', 'Admin\LeadController@api_lead_with_score');
});
Route::get('/post_contact_to_revinr/{name}/{email}/{country}/{mobile}/{message}', 'Admin\LeadController@contact_lead');
Route::get('/post_business_to_revinr/{name}/{email}/{mobile}', 'Admin\LeadController@business_migration');
Route::get('/post_migration_to_revinr/{name}/{email}/{mobile}', 'Admin\LeadController@post_migration_to_revinr');
Auth::routes();
Route::get('/dashboard', 'HomeController@index')->name('dashboard');
Route::group(['prefix' => 'crm', 'middleware' => ['auth', 'activity_check']], function () {



	Route::get('/chat/{id}', ['as' => 'web-getdocument-message', 'uses' => 'Web\DocumentController@getchat']);


	Route::get('/studentchat/{id}', ['as' => 'web-getstudentdocument-message', 'uses' => 'Web\StudentDocumentController@getchat']);

	/*
										Permission Related Routing
	*/
	Route::get('/permission',
		[
			'as' => 'permission_list',
			'uses' => 'Admin\PermissionController@index',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/permission/create',
		[
			'as' => 'permission-create',
			'uses' => 'Admin\PermissionController@create',
			'middleware' => ['permission:All']
		]
	);

	Route::post('/permission/create',
		[
			'as' => 'permission-create',
			'uses' => 'Admin\PermissionController@store',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/permission-edit/{id}',
		[
			'as' => 'permission-edit',
			'uses' => 'Admin\PermissionController@edit',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::patch('/permission/update/{id}',
		[
			'as' => 'permission-update',
			'uses' => 'Admin\PermissionController@update',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::delete('/permission-delete/{id}',
		[
			'as' => 'permission_delete',
			'uses' => 'Admin\PermissionController@destroy',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::get('/permission/updateStatus/{id}/{value}/{field_name}',
		'Admin\PermissionController@update_status'
	)->where('id', '[0-9]+');


	/*
										Role Related Routing
	*/
	Route::get('/role',
		[
			'as' => 'role_list',
			'uses' => 'Admin\RoleController@index',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/role/create',
		[
			'as' => 'role-create',
			'uses' => 'Admin\RoleController@create',
			'middleware' => ['permission:All']
		]
	);

	Route::post('/role/create',
		[
			'as' => 'role-create',
			'uses' => 'Admin\RoleController@store',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/role-edit/{id}',
		[
			'as' => 'role-edit',
			'uses' => 'Admin\RoleController@edit',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::patch('/role/update/{id}',
		[
			'as' => 'role-update',
			'uses' => 'Admin\RoleController@update',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::delete('/role-delete/{id}',
		[
			'as' => 'role_delete',
			'uses' => 'Admin\RoleController@destroy',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::get('/role/updateStatus/{id}/{value}/{field_name}',
		'Admin\RoleController@update_status'
	)->where('id', '[0-9]+');

	/*
										Users Related Routing
	*/
	Route::get('/user',
		[
			'as' => 'user_list',
			'uses' => 'Admin\UserController@index',
			'middleware' => ['permission:All']
		]
	);

	Route::put(
		'user/service',
		'Admin\UserController@update_user_service'
	)->name('update_user_service');

	Route::get('/user/profile',
		[
			'as' => 'user_profile',
			'uses' => 'Admin\UserController@profile'
		]
	);
	Route::post('/user/profile/update',
		[
			'as' => 'user_profile_update',
			'uses' => 'Admin\UserController@profile_update'
		]
	);

	Route::get('/user/create',
		[
			'as' => 'user-create',
			'uses' => 'Admin\UserController@create',
			'middleware' => ['permission:All']
		]
	);

	Route::post('/user/create',
		[
			'as' => 'user-create',
			'uses' => 'Admin\UserController@store',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/user-edit/{id}',
		[
			'as' => 'user-edit',
			'uses' => 'Admin\UserController@edit',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::patch('/user/update/{id}',
		[
			'as' => 'user-update',
			'uses' => 'Admin\UserController@update',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::delete('/user-delete/{id}',
		[
			'as' => 'user_delete',
			'uses' => 'Admin\UserController@destroy',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::get('/user/updateStatus/{id}/{value}/{field_name}',
		'Admin\UserController@update_status'
	)->where('id', '[0-9]+');
	/*
										Service Related Routing
	*/
	Route::get('/service',
		[
			'as' => 'service_list',
			'uses' => 'Admin\ServiceController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/service/create',
		[
			'as' => 'service-create',
			'uses' => 'Admin\ServiceController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/service/create',
		[
			'as' => 'service-create',
			'uses' => 'Admin\ServiceController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/service-edit/{id}',
		[
			'as' => 'service-edit',
			'uses' => 'Admin\ServiceController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/service/update/{id}',
		[
			'as' => 'service-update',
			'uses' => 'Admin\ServiceController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/service-delete/{id}',
		[
			'as' => 'service_delete',
			'uses' => 'Admin\ServiceController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/service/updateStatus/{id}/{value}/{field_name}',
		'Admin\ServiceController@update_status'
	)->where('id', '[0-9]+');

	Route::get('/service_order/{id}',
		[
			'as' => 'service_order',
			'uses' => 'Admin\ServiceController@service_order',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::post('/order_update',
		[
			'as' => 'order_update',
			'uses' => 'Admin\ServiceController@order_update',
			'middleware' => ['permission:All|Configuration']
		]
	);
	/*
										Lead Status Related Routing
	*/
	Route::get('/lead_status',
		[
			'as' => 'lead_status_list',
			'uses' => 'Admin\LeadStatusController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);


	Route::get('/notice-board',
		[
			'as' => 'notice-board',
			'uses' => 'Admin\NoticeboardController@index'
		//	'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/notice-list',
		[
			'as' => 'notice-list',
			'uses' => 'Admin\NoticeboardController@noticeList'
		//	'middleware' => ['permission:All|Configuration']
		]
	);
	
	Route::get('/notice-list/updateStatus/{id}/{value}/{field_name}',
		'Admin\NoticeboardController@update_status'
	)->where('id', '[0-9]+');


	Route::get('/noticeboard-details/{id}',
		[
			'as' => 'noticeboard-details',
			'uses' => 'Admin\NoticeboardController@noticeboard_details'
		//	'middleware' => ['permission:All|Configuration']
		]
	);
	
	Route::post('/notification/mark-as-read',
	        'Admin\NotificationController@markAsRead'
	)->name('notification-mark-as-read');
	
	Route::get('notifications/mark-all-as-read', 
	    'Admin\NotificationController@markAllAsRead'
	)->name('notification-all-mark-as-read');

	Route::post('/user-remarks/{notice_id}',
		[
			'as' => 'user-remarks',
			'uses' => 'Admin\NoticeboardController@user_remarks'
		//	'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/noticeboard-details/change_status/{id}',
		[
			'as' => 'change_status',
			'uses' => 'Admin\NoticeboardController@change_status'
		//	'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/document-list',
		[
			'as' => 'document-list',
			'uses' => 'Admin\LeaddocumentController@documentList',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/lead-document',
		[
			'as' => 'lead-document',
			'uses' => 'Admin\LeaddocumentController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);



	Route::get('/documents_list',
		[
			'as' => 'documents_list',
			'uses' => 'Admin\DocumentListController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);


	Route::get('/documents_list/create',
		[
			'as' => 'documents_list-create',
			'uses' => 'Admin\DocumentListController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/documents_list/store',
		[
			'as' => 'documents_list-store',
			'uses' => 'Admin\DocumentListController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/documents_list/edit/{id}',
		[
			'as' => 'documents_list-edit',
			'uses' => 'Admin\DocumentListController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/documents_list/update/{id}',
		[
			'as' => 'documents_list-update',
			'uses' => 'Admin\DocumentListController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/documents_list-delete/{id}',
		[
			'as' => 'documents_list-delete',
			'uses' => 'Admin\DocumentListController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');




	Route::post('notice-create',
		[
			'as' => 'notice-create',
			'uses' => 'Admin\NoticeboardController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/noticeboard-update/{id}',
		[
			'as' => 'noticeboard-update',
			'uses' => 'Admin\NoticeboardController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/noticeboard-delete/{id}',
		[
			'as' => 'noticeboard-delete',
			'uses' => 'Admin\NoticeboardController@deleteData',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::post('leaddocument-create',
		[
			'as' => 'leaddocument-create',
			'uses' => 'Admin\LeaddocumentController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/leaddocument-update/{id}',
		[
			'as' => 'leaddocument-update',
			'uses' => 'Admin\LeaddocumentController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/leaddocument-delete/{id}',
		[
			'as' => 'leaddocument-delete',
			'uses' => 'Admin\LeaddocumentController@deleteData',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');


	Route::get('/lead_status/create',
		[
			'as' => 'lead_status-create',
			'uses' => 'Admin\LeadStatusController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/lead_status/create',
		[
			'as' => 'lead_status-create',
			'uses' => 'Admin\LeadStatusController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/lead_status-edit/{id}',
		[
			'as' => 'lead_status-edit',
			'uses' => 'Admin\LeadStatusController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');


	Route::patch('/lead_status/update/{id}',
		[
			'as' => 'lead_status-update',
			'uses' => 'Admin\LeadStatusController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/lead_status-delete/{id}',
		[
			'as' => 'lead_status_delete',
			'uses' => 'Admin\LeadStatusController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/get_service_by_country/{id}',
		'Admin\DocumentController@get_service_by_country'
	)->where('id', '[0-9]+');
	Route::get('/lead_status/updateStatus/{id}/{value}/{field_name}',
		'Admin\LeadStatusController@update_status'
	)->where('id', '[0-9]+');

	Route::get('/get_sub_group_by_service/{id}',
		'Admin\ServiceStatusController@get_sub_group_by_service'
	)->where('id', '[0-9]+');

	/*
										Document Related Routing
	*/
	Route::get('/document',
		[
			'as' => 'document_list',
			'uses' => 'Admin\DocumentController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/document_for_lead',
		[
			'as' => 'document_for_lead',
			'uses' => 'Admin\DocumentController@lead_docs',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/document_for_lead/change',
		[
			'as' => 'document_for_lead-change',
			'uses' => 'Admin\DocumentController@lead_docs_edit',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/document_for_lead/update',
		[
			'as' => 'document_for_lead-update',
			'uses' => 'Admin\DocumentController@lead_docs_update',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/document/create',
		[
			'as' => 'document-create',
			'uses' => 'Admin\DocumentController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/document/store',
		[
			'as' => 'document-store',
			'uses' => 'Admin\DocumentController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/document-edit/{id}',
		[
			'as' => 'document-edit',
			'uses' => 'Admin\DocumentController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/document/update/{id}',
		[
			'as' => 'document-update',
			'uses' => 'Admin\DocumentController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/document-delete/{id}',
		[
			'as' => 'document_delete',
			'uses' => 'Admin\DocumentController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/document/updateStatus/{id}/{value}/{field_name}',
		'Admin\DocumentController@update_status'
	)->where('id', '[0-9]+');

	/*
										Lead Source Related Routing
	*/
	Route::get('/lead_source',
		[
			'as' => 'lead_source_list',
			'uses' => 'Admin\LeadSourceController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/lead_source/create',
		[
			'as' => 'lead_source-create',
			'uses' => 'Admin\LeadSourceController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/lead_source/create',
		[
			'as' => 'lead_source-create',
			'uses' => 'Admin\LeadSourceController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/lead_source-edit/{id}',
		[
			'as' => 'lead_source-edit',
			'uses' => 'Admin\LeadSourceController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/lead_source/update/{id}',
		[
			'as' => 'lead_source-update',
			'uses' => 'Admin\LeadSourceController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/lead_source-delete/{id}',
		[
			'as' => 'lead_source_delete',
			'uses' => 'Admin\LeadSourceController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/lead_source/updateStatus/{id}/{value}/{field_name}',
		'Admin\LeadSourceController@update_status'
	)->where('id', '[0-9]+');

	/*
										Lead Related Routing
	*/
	Route::get('/lead',
		[
			'as' => 'lead_list',
			'uses' => 'Admin\LeadController@index',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/lead/create',
		[
			'as' => 'lead-create',
			'uses' => 'Admin\LeadController@create',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::post('/lead/create',
		[
			'as' => 'lead-create',
			'uses' => 'Admin\LeadController@store',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/lead-edit/{id}',
		[
			'as' => 'lead-edit',
			'uses' => 'Admin\LeadController@edit',
			'middleware' => ['permission:All|Leads']
		]
	)->where('id', '[0-9]+');

	Route::patch('/lead/update/{id}',
		[
			'as' => 'lead-update',
			'uses' => 'Admin\LeadController@update',
			'middleware' => ['permission:All|Leads']
		]
	)->where('id', '[0-9]+');

	Route::delete('/lead-delete/{id}',
		[
			'as' => 'lead_delete',
			'uses' => 'Admin\LeadController@destroy',
			'middleware' => ['permission:All|Leads']
		]
	)->where('id', '[0-9]+');

	Route::get('/lead/updateStatus/{id}/{value}/{field_name}',
		'Admin\LeadController@update_status'
	)->where('id', '[0-9]+');

	Route::post('/lead-service-add/{id}',
		[
			'as' => 'lead_service_add',
			'uses' => 'Admin\TaskController@lead_service_add',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/lead_unassigned',
		[
			'as' => 'lead_unassigned',
			'uses' => 'Admin\LeadController@lead_unassigned',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::get('/lead/lead-list-export','Admin\LeadController@lead_list_export')->name('lead-list-export');
	
	Route::get('/lead/lead-checked-list-delete','Admin\LeadController@lead_checked_list_delete')->name('lead-checked-list-delete');
	
	Route::get('/lead/lead-checked-list-user-update','Admin\LeadController@lead_checked_list_user_update')->name('lead-checked-list-user-update');

	Route::post('/assign_user',
		[
			'as' => 'assign_user',
			'uses' => 'Admin\LeadController@assign_user',
			'middleware' => ['permission:All|Leads']
		]
	);

	// for dashboard client list

	Route::get('/lead/client',
		[
			'as' => 'client_list',
			'uses' => 'Admin\LeadController@client_list',
			'middleware' => ['permission:All|Leads']
		]
	);

	/*
												Lead Details Related Routing
	*/
	Route::get('/lead-details/{slug}',
		[
			'as' => 'lead-details',
			'uses' => 'Admin\LeadDetailsController@index',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::post('/payment-note-add/{id}',
		[
			'as' => 'payment-note-add',
			'uses' => 'Admin\LeadDetailsController@payment_note_add' 
		]
	); 
	
	Route::post('/lead-payment-add/{id}',
		[
			'as' => 'lead-payment-add',
			'uses' => 'Admin\LeadDetailsController@lead_payment_add' 
		]
	);
	
	
	Route::post('/agrement-info-add/{id}',
		[
			'as' => 'agrement-info-add',
			'uses' => 'Admin\LeadDetailsController@agrement_info_add' 
		]
	);
	
	Route::post('/critical-info-add/{id}',
		[
			'as' => 'critical-info-add',
			'uses' => 'Admin\LeadDetailsController@critical_info_add' 
		]
	);
	
	Route::post('/surveyer-add/{id}',
		[
			'as' => 'surveyer-add',
			'uses' => 'Admin\LeadDetailsController@surveyer_add' 
		]
	);
	
	Route::post('/fca-add/{id}',
		[
			'as' => 'fca-add',
			'uses' => 'Admin\LeadDetailsController@fca_add' 
		]
	);

	Route::get('/get-payment-note/{id}',
		[
			'as' => 'get-payment-note',
			'uses' => 'Admin\LeadDetailsController@get_payment_note' 
		]
	);


	Route::get('/conversation/{id}', 
		[
			'as' => 'lead-conversation', 
			'uses' => 'Admin\LeadDetailsController@message'
		]
	);

	Route::post('/conversation/message/send', 
		[
			'as' => 'lead-conversation-store', 
			'uses' => 'Admin\LeadDetailsController@message_store'
		]
	);
	
	Route::post('/conversation/reply-message', 
		[
			'as' => 'lead-reply-message', 
			'uses' => 'Admin\LeadDetailsController@message_resend'
		]
	);

//business register
	Route::get('/lead-all/registered/{slug}',
		[
			'as' => 'lead-all',
			'uses' => 'HomeController@all',
			'middleware' => ['permission:All|Leads']
		]
	);

	//skill register
	Route::get('/lead-all/skill/{slug}',
		[
			'as' => 'lead-all',
			'uses' => 'HomeController@skill',
			'middleware' => ['permission:All|Leads']
		]
	);


	//student visa register
	Route::get('/lead-all/student/{slug}',
		[
			'as' => 'lead-all',
			'uses' => 'HomeController@student',
			'middleware' => ['permission:All|Leads']
		]
	);


	//lead log
	Route::get('/lead-all/leadlog',
		[
			'as' => 'lead-all',
			'uses' => 'HomeController@leadlog',
			'middleware' => ['permission:All|Leads']
		]
	);


	Route::get('/get_sevice_tasks/{lead_id}/{service_id}',
		[
			'as' => 'get_sevice_tasks',
			'uses' => 'Admin\TaskController@get_sevice_tasks',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_tasks/{id}',
		[
			'as' => 'get-tasks',
			'uses' => 'Admin\TaskController@get_tasks',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::get('/get_app_tasks/{id}',
		[
			'as' => 'get-app-tasks',
			'uses' => 'Admin\TaskController@get_app_tasks',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_phone_tasks/{id}',
		[
			'as' => 'get-app-tasks',
			'uses' => 'Admin\TaskController@get_phone_tasks',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::get('/get_task_add_form/{lead_id}',
		[
			'as' => 'get_task_add_form',
			'uses' => 'Admin\TaskController@get_task_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::post('/file-upload/{lead_id}/{document_id}',
		[
			'as' => 'file-upload',
			'uses' => 'Admin\LeadDetailsController@file_upload',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::post('/task-add/{lead_id}',
		[
			'as' => 'task-add',
			'uses' => 'Admin\TaskController@task_add'
		]
	);

	Route::post('/appointment-add/{lead_id}',
		[
			'as' => 'appointment-add',
			'uses' => 'Admin\TaskController@appointment_add'
		]
	);
	Route::post('/call-add/{lead_id}',
		[
			'as' => 'call-add',
			'uses' => 'Admin\TaskController@call_add',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/cahnge_priority/{task_id}/{value}/{lead_id}',
		[
			'as' => 'cahnge_priority',
			'uses' => 'Admin\TaskController@cahnge_priority',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/change_status/{task_id}/{value}/{lead_id}',
		[
			'as' => 'change_status',
			'uses' => 'Admin\TaskController@change_status',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::post('/comment_add/{id}',
		[
			'as' => 'comment_add',
			'uses' => 'Admin\TaskController@comment_add',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_activity/{id}',
		[
			'as' => 'get_activity',
			'uses' => 'Admin\TaskController@get_activity',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_service_activity/{lead_id}/{service_id}',
		[
			'as' => 'get_service_activity',
			'uses' => 'Admin\TaskController@get_service_activity',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_statuses/{lead_id}',
		[
			'as' => 'get_statuses',
			'uses' => 'Admin\TaskController@get_statuses',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/get_service_statuses/{lead_id}/{service_id}',
		[
			'as' => 'get_service_statuses',
			'uses' => 'Admin\TaskController@get_service_statuses',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::get('/lead_service_details/{lead_id}',
		[
			'as' => 'lead_service_details',
			'uses' => 'Admin\TaskController@lead_service_details',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/change_lead_status/{lead_id}/{value}',
		[
			'as' => 'change_lead_status',
			'uses' => 'Admin\TaskController@change_lead_status',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/service_status_change/{lead_id}/{service_id}/{value}',
		[
			'as' => 'service_status_change',
			'uses' => 'Admin\TaskController@service_status_change',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::post('/note-add/{id}',
		[
			'as' => 'note-add',
			'uses' => 'Admin\TaskController@note_add',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::post('/note-edit/{id}',
		[
			'as' => 'note-edit',
			'uses' => 'Admin\TaskController@note_edit' 
		]
	);

	Route::post('/remarks_add/{id}',
		[
			'as' => 'remark-add',
			'uses' => 'Admin\TaskController@remark_add',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::post('/remarks_edit/{id}',
		[
			'as' => 'remark_edit',
			'uses' => 'Admin\TaskController@remark_edit' 
		]
	);
	Route::get('/get_remarks/{id}',
		[
			'as' => 'get_remark',
			'uses' => 'Admin\TaskController@get_remark',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/load_info/{id}',
		[
			'as' => 'load_info',
			'uses' => 'Admin\TaskController@load_lead_info',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::post('/payment_status/{id}',
		[
			'as' => 'payment_status',
			'uses' => 'Admin\TaskController@payment_status',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::post('/pay_deadline_update/{id}',
		[
			'as' => 'pay_deadline_update',
			'uses' => 'Admin\TaskController@pay_deadline_update',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_notes/{id}',
		[
			'as' => 'get_notes',
			'uses' => 'Admin\TaskController@get_notes',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_enrolled_services/{id}',
		[
			'as' => 'get_enrolled_services',
			'uses' => 'Admin\TaskController@get_enrolled_services',
			'middleware' => ['permission:All|Leads']
		]
	);
	
	Route::get('/get_academic_info/{id}',
		[
			'as' => 'get_academic_info',
			'uses' => 'Admin\TaskController@get_academic_info',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_emplployment_info/{id}',
		[
			'as' => 'get_emplployment_info',
			'uses' => 'Admin\TaskController@get_emplployment_info',
			'middleware' => ['permission:All|Leads']
		]
	);


	Route::get('/get_service_notes/{lead_id}/{service_id}',
		[
			'as' => 'get_service_notes',
			'uses' => 'Admin\TaskController@get_service_notes',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/task_add_form',
		[
			'as' => 'task_add_form',
			'uses' => 'Admin\TaskController@get_task_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/task_add_form/{id}',
		[
			'as' => 'service_task_add_form',
			'uses' => 'Admin\TaskController@service_task_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/msg_add_form/{id}',
		[
			'as' => 'msg_add_form',
			'uses' => 'Admin\TaskController@msg_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/app_add_form',
		[
			'as' => 'app_add_form',
			'uses' => 'Admin\TaskController@get_app_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/app_add_form/{id}',
		[
			'as' => 'service_app_add_form',
			'uses' => 'Admin\TaskController@service_app_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/phone_add_form/{id}',
		[
			'as' => 'service_phone_add_form',
			'uses' => 'Admin\TaskController@service_phone_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/phone_add_form',
		[
			'as' => 'phone_add_form',
			'uses' => 'Admin\TaskController@get_phone_add_form',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/task_edit/{lead_id}/{task_id}',
		[
			'as' => 'task_edit_form',
			'uses' => 'Admin\TaskController@get_task_edit_form',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::post('/task-edit/{lead_id}/{task_id}',
		[
			'as' => 'task_edit',
			'uses' => 'Admin\TaskController@task_edit',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/lead_details_by_service/{slug}/{id}',
		[
			'as' => 'lead_details_by_service-details',
			'uses' => 'Admin\LeadDetailsController@lead_details_by_service',
			'middleware' => ['permission:All|Leads']
		]
	)->where('id', '[0-9]+');
	/*
										Tag Related Routing
	*/
	Route::get('/tag',
		[
			'as' => 'tag_list',
			'uses' => 'Admin\TagController@index'
		]
	);

	Route::get('/tag/create',
		[
			'as' => 'tag-create',
			'uses' => 'Admin\TagController@create'
		]
	);

	Route::post('/tag/create',
		[
			'as' => 'tag-create',
			'uses' => 'Admin\TagController@store'
		]
	);

	Route::get('/tag-edit/{id}',
		[
			'as' => 'tag-edit',
			'uses' => 'Admin\TagController@edit'
		]
	)->where('id', '[0-9]+');

	Route::patch('/tag/update/{id}',
		[
			'as' => 'tag-update',
			'uses' => 'Admin\TagController@update'
		]
	)->where('id', '[0-9]+');

	Route::delete('/tag-delete/{id}',
		[
			'as' => 'tag_delete',
			'uses' => 'Admin\TagController@destroy'
		]
	)->where('id', '[0-9]+');

	Route::get('/tag/updateStatus/{id}/{value}/{field_name}',
		'Admin\TagController@update_status'
	)->where('id', '[0-9]+');

	/*
										User Tasks Related Routing
	*/
	Route::get('/user_tasks',
		[
			'as' => 'user_tasks',
			'uses' => 'Admin\UserTaskController@index'
		]
	);

	Route::get('/user/task_add_form',
		[
			'as' => 'user_task_add_form',
			'uses' => 'Admin\UserTaskController@get_task_add_form'
		]
	);

	Route::get('/user/app_add_form',
		[
			'as' => 'user_app_add_form',
			'uses' => 'Admin\UserTaskController@get_app_add_form'
		]
	);
	Route::get('/user/phone_add_form',
		[
			'as' => 'user_phone_add_form',
			'uses' => 'Admin\UserTaskController@get_phone_add_form'
		]
	);

	Route::post('/user-task-add',
		[
			'as' => 'user-task-add',
			'uses' => 'Admin\UserTaskController@task_add'
		]
	);

	Route::post('/user/appointment-add',
		[
			'as' => 'user-appointment-add',
			'uses' => 'Admin\UserTaskController@appointment_add'
		]
	);
	Route::post('/user/call-add',
		[
			'as' => 'user-call-add',
			'uses' => 'Admin\UserTaskController@call_add'
		]
	);

	Route::get('/user/get_user_tasks',
		[
			'as' => 'get_user_tasks',
			'uses' => 'Admin\UserTaskController@get_tasks'
		]
	);
	
	Route::get('/user/get_user_tasks_app',
		[
			'as' => 'get_user_tasks_app',
			'uses' => 'Admin\UserTaskController@get_tasks_app'
		]
	);


	Route::get('/user/msg_add_form',
		[
			'as' => 'msg_add_form_form',
			'uses' => 'Admin\UserTaskController@msg_add_form'
		]
	);

	Route::get('/change_priority/{task_id}/{value}',
		[
			'as' => 'change_priority',
			'uses' => 'Admin\UserTaskController@change_priority'
		]
	);

	Route::get('/user_task_edit/{task_id}',
		[
			'as' => 'user_task_edit_form',
			'uses' => 'Admin\UserTaskController@get_task_edit_form'
		]
	);

	Route::post('/user-task-edit/{task_id}',
		[
			'as' => 'user-task-edit',
			'uses' => 'Admin\UserTaskController@task_edit'
		]
	);

	Route::get('/change_user_task_status/{task_id}/{value}',
		[
			'as' => 'change_user_task_status',
			'uses' => 'Admin\UserTaskController@change_status'
		]
	);


	/*
										User Tasks Related Routing
	*/
	Route::get('/country',
		[
			'as' => 'country',
			'uses' => 'Admin\CountryController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);
	Route::get('/country/updateStatus/{id}/{value}/{field_name}',
		'Admin\CountryController@update_status'
	)->where('id', '[0-9]+');
	/*
										Service Status Related Routing
	*/
	Route::get('/service_status',
		[
			'as' => 'service_status',
			'uses' => 'Admin\ServiceStatusController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/service_status/create',
		[
			'as' => 'service-status-create',
			'uses' => 'Admin\ServiceStatusController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/service_status/create',
		[
			'as' => 'service_status-create',
			'uses' => 'Admin\ServiceStatusController@store'
		]
	);

	Route::get('/service_status-edit/{id}',
		[
			'as' => 'service_status-edit',
			'uses' => 'Admin\ServiceStatusController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/service_status/update/{id}',
		[
			'as' => 'service_status-update',
			'uses' => 'Admin\ServiceStatusController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/service_status-delete/{id}',
		[
			'as' => 'service_status_delete',
			'uses' => 'Admin\ServiceStatusController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/service_status/updateStatus/{id}/{value}/{field_name}',
		'Admin\ServiceStatusController@update_status'
	)->where('id', '[0-9]+');


/*
		News Letter Related Routing
	*/
	Route::get('/newsletter',
		[
			'as' => 'news_letter_list',
			'uses' => 'Admin\NletterController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/newsletter/create',
		[
			'as' => 'news-letter-create',
			'uses' => 'Admin\NletterController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/news-letter/create',
		[
			'as' => 'news-letter-create',
			'uses' => 'Admin\NletterController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/newsletter-edit/{id}',
		[
			'as' => 'news-letter-edit',
			'uses' => 'Admin\NletterController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/news-letter/update/{id}',
		[
			'as' => 'news-letter-update',
			'uses' => 'Admin\NletterController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');


	Route::get('/newsletter-details-view/{id}',
		[
			'as' => 'newsletter-details-view',
			'uses' => 'Admin\NletterController@show',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::post('/news-letter-view-create/create',
		[
			'as' => 'news-letter-details-create',
			'uses' => 'Admin\NletterController@nLetterDetailsCreate',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/news-letter-view/update/{id}',
		[
			'as' => 'news-letter-view-update',
			'uses' => 'Admin\NletterController@nLetterDetailsUpdate',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::delete('/news-letter-delete/{id}',
		[
			'as' => 'news-letter-delete',
			'uses' => 'Admin\NletterController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/news-letter-details-delete/{id}',
		[
			'as' => 'news-letter-details-delete',
			'uses' => 'Admin\NletterController@deleteDetailsNewsLetter',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');



    /*
		 User Subscriber
	*/
	Route::get('/user-subscriber-list',
		[
			'as' => 'user-subscriber-list',
			'uses' => 'Admin\NletterController@userSubscribList',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/user-subscriber/search',
		[
			'as' => 'user-subscriber-search',
			'uses' => 'Admin\NletterController@userSubscribeSearch',
			'middleware' => ['permission:All|Configuration']
		]
	);






	/*
										Email Related Routing
	*/
	Route::get('/mail_template_view',
		[
			'as' => 'mail_template_view',
			'uses' => 'Admin\MailController@mail_template_view'
		]
	);

	Route::post('/mail_send/{id}',
		[
			'as' => 'mail_send',
			'uses' => 'Admin\MailController@task_mail_send'
		]
	);

	Route::post('/document_mail_send',
		[
			'as' => 'document_mail_send',
			'uses' => 'Admin\MailController@document_mail_send'
		]
	);

	Route::post('user/mail_send',
		[
			'as' => 'user_mail_send',
			'uses' => 'Admin\MailController@user_mail_send'
		]
	);

	Route::get('/company_setup',
		[
			'as' => 'company_setup',
			'uses' => 'Admin\SettingsController@company_setup'
		]
	);
	Route::post('/settings_update',
		[
			'as' => 'settings_edit',
			'uses' => 'Admin\SettingsController@update_settings'
		]
	);

	Route::get('/task_calendar',
		[
			'as' => 'test_calender',
			'uses' => 'Admin\CalenderController@view_calendar'
		]
	);

	Route::get('/task_details/{task_id}',
		[
			'as' => 'task_details',
			'uses' => 'Admin\TaskController@task_details'
		]
	);

	Route::get('/notification_seen',
		[
			'as' => 'notification_seen',
			'uses' => 'Admin\LeadController@notification_seen'
		]
	);

	Route::post('/assign_stage/{lead_id}',
		[
			'as' => 'assign_stage',
			'uses' => 'Admin\TaskController@assign_stage',
			'middleware' => ['permission:All|Leads']
		]
	);

	Route::get('/get_country_uni/{country_id}',
		[
			'as' => 'get_country_uni',
			'uses' => 'Admin\TaskController@get_country_uni'
		]
	);
	Route::get('/get_uni_course_group/{university_id}',
		[
			'as' => 'get_uni_course_group',
			'uses' => 'Admin\TaskController@get_uni_course_group'
		]
	);
	Route::get('/get_uni_courses/{university_id}/{course_group_id}',
		[
			'as' => 'get_uni_courses',
			'uses' => 'Admin\TaskController@get_uni_courses'
		]
	);


	Route::get('/get_state_by_country/{country_id}',
		[
			'as' => 'get_state_by_country',
			'uses' => 'Admin\TaskController@get_state_by_country'
		]
	);

	Route::post('/lead_special_service_add/{lead_id}',
		[
			'as' => 'lead_special_service_add',
			'uses' => 'Admin\TaskController@lead_special_service_add'
		]
	);

	Route::get('/lead_special_service_update/{std_id}/{uni_id}/{course_id}',
		[
			'as' => 'lead_special_service_update',
			'uses' => 'Admin\TaskController@lead_special_service_update',
			'middleware' => ['permission:All|Leads']
		]
	);
	/*
										State Related Routing
	*/
	Route::get('/state',
		[
			'as' => 'state_list',
			'uses' => 'Admin\StateController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/state/create',
		[
			'as' => 'state-create',
			'uses' => 'Admin\StateController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/state/create',
		[
			'as' => 'state-create',
			'uses' => 'Admin\StateController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/state-edit/{id}',
		[
			'as' => 'state-edit',
			'uses' => 'Admin\StateController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/state/update/{id}',
		[
			'as' => 'state-update',
			'uses' => 'Admin\StateController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/state-delete/{id}',
		[
			'as' => 'state_delete',
			'uses' => 'Admin\StateController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/state/updateStatus/{id}/{value}/{field_name}',
		'Admin\StateController@update_status'
	)->where('id', '[0-9]+');

	/*
										University Related Routing
	*/
	Route::get('/university',
		[
			'as' => 'university_list',
			'uses' => 'Admin\UniversityController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/university/create',
		[
			'as' => 'university-create',
			'uses' => 'Admin\UniversityController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/university/create',
		[
			'as' => 'university-create',
			'uses' => 'Admin\UniversityController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/university-edit/{id}',
		[
			'as' => 'university-edit',
			'uses' => 'Admin\UniversityController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/university/update/{id}',
		[
			'as' => 'university-update',
			'uses' => 'Admin\UniversityController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/university-delete/{id}',
		[
			'as' => 'university_delete',
			'uses' => 'Admin\UniversityController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/university/updateStatus/{id}/{value}/{field_name}',
		'Admin\UniversityController@update_status'
	)->where('id', '[0-9]+');

	/*
										Course Group Related Routing
	*/
	Route::get('/course_group',
		[
			'as' => 'course_group_list',
			'uses' => 'Admin\CourseGroupController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/course_group/create',
		[
			'as' => 'course_group-create',
			'uses' => 'Admin\CourseGroupController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/course_group/create',
		[
			'as' => 'course_group-create',
			'uses' => 'Admin\CourseGroupController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/course_group-edit/{id}',
		[
			'as' => 'course_group-edit',
			'uses' => 'Admin\CourseGroupController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/course_group/update/{id}',
		[
			'as' => 'course_group-update',
			'uses' => 'Admin\CourseGroupController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/course_group-delete/{id}',
		[
			'as' => 'course_group_delete',
			'uses' => 'Admin\CourseGroupController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/course_group/updateStatus/{id}/{value}/{field_name}',
		'Admin\CourseGroupController@update_status'
	)->where('id', '[0-9]+');

	/*
										Course Related Routing
	*/
	Route::get('/course',
		[
			'as' => 'course_list',
			'uses' => 'Admin\CourseController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/course/create',
		[
			'as' => 'course-create',
			'uses' => 'Admin\CourseController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/course/create',
		[
			'as' => 'course-create',
			'uses' => 'Admin\CourseController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/course-edit/{id}',
		[
			'as' => 'course-edit',
			'uses' => 'Admin\CourseController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/course/update/{id}',
		[
			'as' => 'course-update',
			'uses' => 'Admin\CourseController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/course-delete/{id}',
		[
			'as' => 'course_delete',
			'uses' => 'Admin\CourseController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/course/updateStatus/{id}/{value}/{field_name}',
		'Admin\CourseController@update_status'
	)->where('id', '[0-9]+');
	
	/*
										Local University Related Routing
	*/
	Route::get('/local-university',
		[
			'as' => 'local-university',
			'uses' => 'Admin\LocalUniversityController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/local-university/create',
		[
			'as' => 'local-university-create',
			'uses' => 'Admin\LocalUniversityController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/local-university/create',
		[
			'as' => 'local-university-store',
			'uses' => 'Admin\LocalUniversityController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/local-university-edit/{id}',
		[
			'as' => 'local-university-edit',
			'uses' => 'Admin\LocalUniversityController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/local-university/update/{id}',
		[
			'as' => 'local-university-update',
			'uses' => 'Admin\LocalUniversityController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/local-university-delete/{id}',
		[
			'as' => 'local-university-delete',
			'uses' => 'Admin\LocalUniversityController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');
	
	
	/*
										Servire List
	*/
	Route::get('/surveyer-list',
		[
			'as' => 'surveyer-list',
			'uses' => 'Admin\SurveyerController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/surveyer-list/create',
		[
			'as' => 'surveyer-list-create',
			'uses' => 'Admin\SurveyerController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/surveyer-list/create',
		[
			'as' => 'surveyer-list-store',
			'uses' => 'Admin\SurveyerController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/surveyer-list-edit/{id}',
		[
			'as' => 'surveyer-list-edit',
			'uses' => 'Admin\SurveyerController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/surveyer-list/update/{id}',
		[
			'as' => 'surveyer-list-update',
			'uses' => 'Admin\SurveyerController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/surveyer-list-delete/{id}',
		[
			'as' => 'surveyer-list-delete',
			'uses' => 'Admin\SurveyerController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/surveyer-list/updateStatus/{id}/{value}/{field_name}',
		'Admin\SurveyerController@update_status'
	)->where('id', '[0-9]+');
	
	
	/*
										FCA List
	*/
	Route::get('/fca-list',
		[
			'as' => 'fca-list',
			'uses' => 'Admin\FcaController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/fca-list/create',
		[
			'as' => 'fca-list-create',
			'uses' => 'Admin\FcaController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/fca-list/create',
		[
			'as' => 'fca-list-store',
			'uses' => 'Admin\FcaController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/fca-list-edit/{id}',
		[
			'as' => 'fca-list-edit',
			'uses' => 'Admin\FcaController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/fca-list/update/{id}',
		[
			'as' => 'fca-list-update',
			'uses' => 'Admin\FcaController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/fca-list-delete/{id}',
		[
			'as' => 'fca-list-delete',
			'uses' => 'Admin\FcaController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/fca-list/updateStatus/{id}/{value}/{field_name}',
		'Admin\FcaController@update_status'
	)->where('id', '[0-9]+');

	/////////////////////////////////

	Route::post('/upload_doc/{id}',
		[
			'as' => 'upload_doc',
			'uses' => 'Admin\TaskController@upload_doc'
		]
	)->where('id', '[0-9]+');


	Route::post('/upload_docleadfile/{id}/{serv_id}',
		[
			'as' => 'upload_docleadfile',
			'uses' => 'Admin\TaskController@upload_docleadfile'
		]
	)->where('id', '[0-9]+');


	Route::post('/addTask',
		[
			'as' => 'addTask',
			'uses' => 'Admin\CalenderController@addTask'
		]
	);


	Route::get('/other_docs/{id}',
		[
			'as' => 'other_docs',
			'uses' => 'Admin\TaskController@other_docs'
		]
	)->where('id', '[0-9]+');
	
	Route::post('/document-verified/{id}',
		[
			'as' => 'document-verified',
			'uses' => 'Admin\TaskController@document_verified' 
		]
	);
	
	Route::post('/documents_remarks_update/{id}',
		[
			'as' => 'documents_remarks_update',
			'uses' => 'Admin\TaskController@documents_remarks_update' 
		]
	);
	
	Route::post('/required-document-verified/{id}',
		[
			'as' => 'required-document-verified',
			'uses' => 'Admin\TaskController@required_document_verified' 
		]
	);


	Route::post('/req_documents_remarks_update/{id}',
		[
			'as' => 'req_documents_remarks_update',
			'uses' => 'Admin\TaskController@req_documents_remarks_update' 
		]
	);

	Route::get('/lead_docs/{id}/{serv_id}',
		[
			'as' => 'lead_docs',
			'uses' => 'Admin\TaskController@lead_docs'
		]
	)->where('id', '[0-9]+');

	Route::get('/activity',
		[
			'as' => 'activity',
			'uses' => 'Admin\ActivityController@index',
			'middleware' => ['permission:All']
		]
	);

	Route::post('/search_log',
		[
			'as' => 'search_log',
			'uses' => 'Admin\ActivityController@search_log',
			'middleware' => ['permission:All']
		]
	);
	Route::post('/search_lead',
		[
			'as' => 'search_lead',
			'uses' => 'Admin\LeadController@search_lead',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::post('/search_lead_advanced',
		[
			'as' => 'search_lead_advanced',
			'uses' => 'Admin\LeadController@search_lead_advanced',
			'middleware' => ['permission:All|Leads']
		]
	);
	Route::get('/report/business',
		[
			'as' => 'business_report',
			'uses' => 'Admin\ServiceReportController@business_migration_report',
			'middleware' => ['permission:All|Service Report']
		]
	);
	Route::post('/report/business_migration_search',
		[
			'as' => 'business_migration_search',
			'uses' => 'Admin\ServiceReportController@business_migration_search',
			'middleware' => ['permission:All|Service Report']
		]
	);
	Route::get('/report/skilled_migration',
		[
			'as' => 'skilled_migration',
			'uses' => 'Admin\ServiceReportController@skilled_migration_report',
			'middleware' => ['permission:All|Service Report']
		]
	);
	Route::post('/report/skilled_migration_search',
		[
			'as' => 'skilled_migration_search',
			'uses' => 'Admin\ServiceReportController@skilled_migration_search',
			'middleware' => ['permission:All|Service Report']
		]
	);
	Route::get('/report/student_visa',
		[
			'as' => 'student_visa',
			'uses' => 'Admin\ServiceReportController@student_visa_report',
			'middleware' => ['permission:All|Service Report']
		]
	);
	Route::post('/report/student_visa_search',
		[
			'as' => 'student_visa_search',
			'uses' => 'Admin\ServiceReportController@student_visa_search',
			'middleware' => ['permission:All|Service Report']
		]
	);
	/*
										Finance Sections
	*/
	Route::get('/revenue/create',
		[
			'as' => 'revenue_create_form',
			'uses' => 'Admin\RevenueController@create_form',
			'middleware' => ['permission:All|Finance']
		]
	);
	Route::post('/revenue/create',
		[
			'as' => 'revenue-create',
			'uses' => 'Admin\RevenueController@create',
			'middleware' => ['permission:All|Finance']
		]
	);

	Route::get('/expanse/create',
		[
			'as' => 'expanse_create_form',
			'uses' => 'Admin\ExpanseController@create_form',
			'middleware' => ['permission:All|Finance']
		]
	);
	Route::post('/expanse/create',
		[
			'as' => 'expanse-create',
			'uses' => 'Admin\ExpanseController@create',
			'middleware' => ['permission:All|Finance']
		]
	);


	Route::get('/transaction/create',
		[
			'as' => 'transaction_create_form',
			'uses' => 'Admin\TransactionController@create_form',
			'middleware' => ['permission:All|Finance']
		]
	);
	Route::post('/transaction/create',
		[
			'as' => 'transaction-create',
			'uses' => 'Admin\TransactionController@create',
			'middleware' => ['permission:All|Finance']
		]
	);
	Route::get('/get_debit_head/{type_id}',
		[
			'as' => 'get_debit_head',
			'uses' => 'Admin\TransactionController@get_debit_head',
			'middleware' => ['permission:All|Finance']
		]
	);
	/*
										Account Head Related Routing
	*/
	Route::get('/account_head',
		[
			'as' => 'account_head_list',
			'uses' => 'Admin\AccountHeadController@index',
			'middleware' => ['permission:All|Finance']
		]
	);

	Route::get('/account_head/create',
		[
			'as' => 'account_head-create',
			'uses' => 'Admin\AccountHeadController@create',
			'middleware' => ['permission:All|Finance']
		]
	);

	Route::post('/account_head/create',
		[
			'as' => 'account_head-create',
			'uses' => 'Admin\AccountHeadController@store',
			'middleware' => ['permission:All|Finance']
		]
	);

	Route::get('/account_head-edit/{id}',
		[
			'as' => 'account_head-edit',
			'uses' => 'Admin\AccountHeadController@edit',
			'middleware' => ['permission:All|Finance']
		]
	)->where('id', '[0-9]+');

	Route::patch('/account_head/update/{id}',
		[
			'as' => 'account_head-update',
			'uses' => 'Admin\AccountHeadController@update',
			'middleware' => ['permission:All|Finance']
		]
	)->where('id', '[0-9]+');

	Route::delete('/account_head-delete/{id}',
		[
			'as' => 'account_head_delete',
			'uses' => 'Admin\AccountHeadController@destroy',
			'middleware' => ['permission:All|Finance']
		]
	)->where('id', '[0-9]+');

	Route::get('/account_head/updateStatus/{id}/{value}/{field_name}',
		'Admin\AccountHeadController@update_status'
	)->where('id', '[0-9]+');

	/*
										Currency Related Routing
	*/
	Route::get('/currency',
		[
			'as' => 'currency_list',
			'uses' => 'Admin\CurrencyController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/currency/create',
		[
			'as' => 'currency-create',
			'uses' => 'Admin\CurrencyController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::post('/currency/create',
		[
			'as' => 'currency-create',
			'uses' => 'Admin\CurrencyController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);

	Route::get('/currency-edit/{id}',
		[
			'as' => 'currency-edit',
			'uses' => 'Admin\CurrencyController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::patch('/currency/update/{id}',
		[
			'as' => 'currency-update',
			'uses' => 'Admin\CurrencyController@update',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::delete('/currency-delete/{id}',
		[
			'as' => 'currency_delete',
			'uses' => 'Admin\CurrencyController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');

	Route::get('/currency/updateStatus/{id}/{value}/{field_name}',
		'Admin\CurrencyController@update_status'
	)->where('id', '[0-9]+');

	/*
										Client Related Routing
	*/
	Route::get('/client',
		[
			'as' => 'client_list',
			'uses' => 'Admin\ClientController@index'
		]
	);

	Route::get('/client/create',
		[
			'as' => 'client-create',
			'uses' => 'Admin\ClientController@create'
		]
	);

	Route::post('/client/create',
		[
			'as' => 'client-create',
			'uses' => 'Admin\ClientController@store'
		]
	);

	Route::get('/client-edit/{id}',
		[
			'as' => 'client-edit',
			'uses' => 'Admin\ClientController@edit'
		]
	)->where('id', '[0-9]+');

	Route::patch('/client/update/{id}',
		[
			'as' => 'client-update',
			'uses' => 'Admin\ClientController@update'
		]
	)->where('id', '[0-9]+');

	Route::delete('/client-delete/{id}',
		[
			'as' => 'client_delete',
			'uses' => 'Admin\ClientController@destroy'
		]
	)->where('id', '[0-9]+');

	Route::get('/client/updateStatus/{id}/{value}/{field_name}',
		'Admin\ClientController@update_status'
	)->where('id', '[0-9]+');

	Route::get('/journal',
		[
			'as' => 'journal_report',
			'uses' => 'Admin\JournalController@index',
			'middleware' => ['permission:All|Account Reports']
		]
	);
	Route::post('/journal/search',
		[
			'as' => 'journal_search',
			'uses' => 'Admin\JournalController@journal_search',
			'middleware' => ['permission:All|Account Reports']
		]
	);

	Route::get('/journal/updateStatus/{id}/{value}/{field_name}',
		'Admin\JournalController@update_status'
	)->where('id', '[0-9]+');

	Route::get('/expanse/report',
		[
			'as' => 'expanse_report',
			'uses' => 'Admin\ExpanseController@expanse_report',
			'middleware' => ['permission:All|Account Reports']
		]
	);
	Route::post('/expanse/search',
		[
			'as' => 'expanse_search',
			'uses' => 'Admin\ExpanseController@expanse_search',
			'middleware' => ['permission:All|Account Reports']
		]
	);

	Route::get('/revenue/report',
		[
			'as' => 'revenue_report',
			'uses' => 'Admin\RevenueController@revenue_report',
			'middleware' => ['permission:All|Account Reports']
		]
	);
	Route::post('/revenue/search',
		[
			'as' => 'revenue_search',
			'uses' => 'Admin\RevenueController@revenue_search',
			'middleware' => ['permission:All|Account Reports']
		]
	);

	/*
										Invoice Related Routing
	*/
	Route::get('/invoice',
		[
			'as' => 'invoice_list',
			'uses' => 'Admin\InvoiceController@index',
			'middleware' => ['permission:All|Invoice']
		]
	);

	Route::get('/invoice/create',
		[
			'as' => 'invoice_create',
			'uses' => 'Admin\InvoiceController@create',
			'middleware' => ['permission:All|Invoice']
		]
	);

	Route::post('/create/invoice',
		[
			'as' => 'create_invoice',
			'uses' => 'Admin\InvoiceController@store',
			'middleware' => ['permission:All|Invoice']
		]
	);

	Route::get('/get_conv_rate/{id}',
		[
			'as' => 'get_conv_rate',
			'uses' => 'Admin\CurrencyController@get_conv_rate'
		]
	);

	Route::get('/invoice-edit/{id}',
		[
			'as' => 'invoice-edit',
			'uses' => 'Admin\InvoiceController@edit',
			'middleware' => ['permission:All|Invoice']
		]
	)->where('id', '[0-9]+');

	Route::patch('/invoice/update/{id}',
		[
			'as' => 'invoice-update',
			'uses' => 'Admin\InvoiceController@update',
			'middleware' => ['permission:All|Invoice']
		]
	)->where('id', '[0-9]+');

	Route::get('/delete_item/{id}',
		[
			'as' => 'delete_item',
			'uses' => 'Admin\InvoiceController@delete_item',
			'middleware' => ['permission:All|Invoice']
		]
	)->where('id', '[0-9]+');

	Route::get('/invoice/preview/{id}',
		[
			'as' => 'invoice-preview',
			'uses' => 'Admin\InvoiceController@show',
			'middleware' => ['permission:All|Invoice']
		]
	)->where('id', '[0-9]+');

	Route::get('/invoice-download/{id}',
		[
			'as' => 'invoice-download',
			'uses' => 'Admin\InvoiceController@download',
			'middleware' => ['permission:All|Invoice']
		]
	)->where('id', '[0-9]+');

	Route::post('/invoice/pay',
		[
			'as' => 'pay_invoice',
			'uses' => 'Admin\InvoiceController@make_payment',
			'middleware' => ['permission:All|Invoice']
		]
	);

	Route::post('/journal/reverse',
		[
			'as' => 'reverse_copy',
			'uses' => 'Admin\JournalController@reverse_copy',
			'middleware' => ['permission:All|Account Reports']
		]
	);

	Route::get('/deadline_missed_admin',
		[
			'as' => 'deadline_missed_admin',
			'uses' => 'Admin\TaskController@deadline_missed_admin',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/all_tasks',
		[
			'as' => 'all_tasks',
			'uses' => 'Admin\TaskController@all_tasks'
		]
	);

	Route::post('/task_search',
		[
			'as' => 'task_search',
			'uses' => 'Admin\TaskController@task_search'
		]
	);

//Office
	Route::get('/offices', ['as' => 'office-list', 'uses' => 'Admin\OfficeController@index']);
	Route::post('/office/status/{id}', ['as' => 'office-status', 'uses' => 'Admin\OfficeController@status']);
	Route::get('/office/create', ['as' => 'office-create', 'uses' => 'Admin\OfficeController@create']);
	Route::post('/office/store', ['as' => 'office-store', 'uses' => 'Admin\OfficeController@store']);
	Route::get('/office/edit/{id}', ['as' => 'office-edit', 'uses' => 'Admin\OfficeController@edit']);
	Route::post('/office/update/{id}', ['as' => 'office-update', 'uses' => 'Admin\OfficeController@update']);
	Route::delete('/office/delete/{id}', ['as' => 'office-delete', 'uses' => 'Admin\OfficeController@destroy']);


});

// for web route start

Route::group(['prefix' => 'web', 'middleware' => ['auth', 'activity_check']], function () {

	// test purpose
	// University List
	/* Route::get('/university',
		   [
			   'as' => 'web-university-list',
			   'uses' => 'Web\UniversityController@index',
			   'middleware' => ['permission:All|Configuration']
		   ]
	   );
	   // create university
	   Route::get('/university/add',
		   [
			   'as' => 'web-university-create',
			   'uses' => 'Web\UniversityController@create',
			   'middleware' => ['permission:All|Configuration']
		   ]
	   );
	   // edit university
	   Route::get('/university/update',
		   [
			   'as' => 'web-university-edit',
			   'uses' => 'Web\UniversityController@update',
			   'middleware' => ['permission:All|Configuration']
		   ]
	   );*/
	Route::get('/universitylist', ['as' => 'web-university-lists', 'uses' => 'Web\UniversityController@index']);
	Route::get('/university/create', 'Web\UniversityController@create');

	Route::post('/university/store', ['as' => 'web-university-add', 'uses' => 'Web\UniversityController@store']);

	Route::get('/university/edit/{id}', 'Web\UniversityController@edit');

	Route::post('/university/update/{id}', ['as' => 'web-university-update', 'uses' => 'Web\UniversityController@update']);

	Route::delete('/university/delete/{id}', ['as' => 'web-university-delete', 'uses' => 'Web\UniversityController@destroy']);







	Route::get('/clientlist', ['as' => 'web-client-lists', 'uses' => 'Web\CustomerController@index']);
	Route::get('/client/create', 'Web\CustomerController@create');

	Route::post('/client/store', ['as' => 'web-client-add', 'uses' => 'Web\CustomerController@store']);

	Route::get('/client/edit/{id}', 'Web\CustomerController@edit');

	Route::post('/client/update/{id}', ['as' => 'web-client-update', 'uses' => 'Web\CustomerController@update']);

	Route::delete('/client/delete/{id}', ['as' => 'web-client-delete', 'uses' => 'Web\CustomerController@destroy']);





	Route::get('/documentlist', ['as' => 'web-document-lists', 'uses' => 'Web\ClientDocumentController@index']);
	Route::get('/document/create', 'Web\ClientDocumentController@create');

	Route::post('/document/store', ['as' => 'web-document-add', 'uses' => 'Web\ClientDocumentController@store']);

	Route::get('/document/edit/{id}', 'Web\ClientDocumentController@edit');

	Route::post('/document/update/{id}', ['as' => 'web-document-update', 'uses' => 'Web\ClientDocumentController@update']);

	Route::delete('/document/delete/{id}', ['as' => 'web-document-delete', 'uses' => 'Web\ClientDocumentController@destroy']);




//___________________________________Semister_____________________________________________
	// Semister list
	Route::get('university/semister',
		[
			'as' => 'web-university-semister',
			'uses' => 'Web\SemisterController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// Semister create
	Route::get('university/semister/create',
		[
			'as' => 'web-university-semister-create',
			'uses' => 'Web\SemisterController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// Semister store
	Route::post('university/semister/store',
		[
			'as' => 'web-university-semister-store',
			'uses' => 'Web\SemisterController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// Semister edit
	Route::get('university/semister/edit/{id}',
		[
			'as' => 'web-university-semister-edit',
			'uses' => 'Web\SemisterController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// Semister update
	Route::post('university/semister/update/',
		[
			'as' => 'web-university-semister-update',
			'uses' => 'Web\SemisterController@update',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// Semister Delete
	Route::post('/university/semister/delete/{id}', ['as' => 'web-university-semister-delete', 'uses' => 'Web\SemisterController@destroy']);
//________________________________________PROGRAM TYPES___________________________
	// program-types //
	Route::get('university/program-type',
		[
			'as' => 'web-university-program-type',
			'uses' => 'Web\Program_typeController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// program types create
	Route::get('university/program-type/create',
		[
			'as' => 'web-university-program-type-create',
			'uses' => 'Web\Program_typeController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// program type store
	Route::post('university/program-type/store',
		[
			'as' => 'web-university-program-type-store',
			'uses' => 'Web\Program_typeController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// program types update
	/* Route::get('university/program-type/edit/{id}',
	   [
		   'as' => 'web-university-program-types-edit',
		   'uses' => 'Web\Program_typeController@edit',
		   'middleware' => ['permission:All|Configuration']
	   ]
   ); */
	Route::get('university/program-type/edit/{id}', 'Web\Program_typeController@edit');
	// program types update
	Route::post('university/program-type/update/{id}',
		[
			'as' => 'web-university-program-type-update',
			'uses' => 'Web\Program_typeController@update',

		]
	);


	Route::post('/university/program-type/delete/{id}', ['as' => 'web-university-program-types-delete', 'uses' => 'Web\Program_typeController@destroy']);
//___________________________________ COURSE GROUPS_________________________________

	// course-groups index
	Route::get('university/course-groups',
		[
			'as' => 'web-university-course_groups',
			'uses' => 'Web\Course_groupController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// course-groups create
	Route::get('university/course-group/create',
		[
			'as' => 'web-university-course_group-create',
			'uses' => 'Web\Course_groupController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// course-groups store
	Route::post('university/course-group/store',
		[
			'as' => 'web-university-course_group-store',
			'uses' => 'Web\Course_groupController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// course-groups update
	Route::get('university/course-group/edit/{id}',
		[
			'as' => 'web-university-course_group-edit',
			'uses' => 'Web\Course_groupController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	);
	Route::post('university/course-group/update/{id}',
		[
			'as' => 'web-university-course_group-update',
			'uses' => 'Web\Course_groupController@update',
			'middleware' => ['permission:All|Configuration']
		]
	);
	Route::post('university/course-group/delete/{id}',
		[
			'as' => 'web-university-course_group-delete',
			'uses' => 'Web\Course_groupController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	);
//________________________________ TESTIMONAIL_________________________
	// Testimonail index
	Route::get('/testimonial',
		[
			'as' => 'web-testimonial',
			'uses' => 'Web\TestimonialController@index',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// testimonial create
	Route::get('testimonial/create',
		[
			'as' => 'web-testimonial-create',
			'uses' => 'Web\TestimonialController@create',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// testimonial create
	Route::post('testimonial/store',
		[
			'as' => 'web-testimonial-store',
			'uses' => 'Web\TestimonialController@store',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// testimonial edit
	Route::get('testimonial/edit/{id}',
		[
			'as' => 'web-testimonial-edit',
			'uses' => 'Web\TestimonialController@edit',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// testimonial update
	Route::post('testimonial/update/{id}',
		[
			'as' => 'web-testimonial-update',
			'uses' => 'Web\TestimonialController@update',
			'middleware' => ['permission:All|Configuration']
		]
	);
	// testimonial delete
	Route::post('testimonial/delete/{id}',
		[
			'as' => 'web-testimonial-delete',
			'uses' => 'Web\TestimonialController@destroy',
			'middleware' => ['permission:All|Configuration']
		]
	);



	// for country



	Route::get('/country', ['as' => 'web-country-index', 'uses' => 'Web\CountryController@index']);
	Route::get('/country/create', ['as' => 'web-country-create', 'uses' => 'Web\CountryController@create']);
	Route::post('/country/store', ['as' => 'web-country-store', 'uses' => 'Web\CountryController@store']);
	Route::get('/country/edit/{id}', 'Web\CountryController@edit');
	Route::post('/country/update/{id}', ['as' => 'web-country-update', 'uses' => 'Web\CountryController@update']);
	Route::delete('/country/delete/{id}', ['as' => 'web-country-delete', 'uses' => 'Web\CountryController@destroy']);





	// for faq



	Route::get('/faq', ['as' => 'web-faq-lists', 'uses' => 'Web\FaqController@index']);
	Route::get('/faq/create', 'Web\FaqController@create');

	Route::post('/faq/store', ['as' => 'web-faq-add', 'uses' => 'Web\FaqController@store']);

	Route::get('/faq/edit/{id}', 'Web\FaqController@edit');

	Route::post('/faq/update/{id}', ['as' => 'web-faq-update', 'uses' => 'Web\FaqController@update']);

	Route::delete('/faq/delete/{id}', ['as' => 'web-faq-delete', 'uses' => 'Web\FaqController@destroy']);


	// for news



	Route::get('/news', ['as' => 'web-news-lists', 'uses' => 'Web\NewsController@index']);


	Route::get('/news/create', ['as' => 'web-news-create', 'uses' => 'Web\NewsController@create']);

	Route::post('/news/store', ['as' => 'web-news-add', 'uses' => 'Web\NewsController@store']);

	Route::get('/news/edit/{id}', 'Web\NewsController@edit');

	Route::post('/news/update/{id}', ['as' => 'web-news-update', 'uses' => 'Web\NewsController@update']);

	Route::delete('/news/delete/{id}', ['as' => 'web-news-delete', 'uses' => 'Web\NewsController@destroy']);


	Route::get('/blogs', ['as' => 'web-blogs-lists', 'uses' => 'Web\BlogController@index']);
	Route::get('/blogs/create', ['as' => 'web-blogs-create', 'uses' => 'Web\BlogController@create']);
	Route::post('/blogs/store', ['as' => 'web-blogs-add', 'uses' => 'Web\BlogController@store']);
	Route::get('/blogs/edit/{id}', 'Web\BlogController@edit');
	Route::post('/blogs/update/{id}', ['as' => 'web-blogs-update', 'uses' => 'Web\BlogController@update']);
	Route::delete('/blogs/delete/{id}', ['as' => 'web-blogs-delete', 'uses' => 'Web\BlogController@destroy']);

	Route::get('/states', ['as' => 'web-states-index', 'uses' => 'Web\StatesController@index']);
	Route::get('/states/create', ['as' => 'web-states-create', 'uses' => 'Web\StatesController@create']);
	Route::post('/states/store', ['as' => 'web-states-store', 'uses' => 'Web\StatesController@store']);
	Route::get('/states/edit/{id}', 'Web\StatesController@edit');
	Route::post('/states/update/{id}', ['as' => 'web-states-update', 'uses' => 'Web\StatesController@update']);
	Route::delete('/states/delete/{id}', ['as' => 'web-states-delete', 'uses' => 'Web\StatesController@destroy']);



	Route::get('/migration-summaries', ['as' => 'migration-summaries-index', 'uses' => 'Web\Migration_summariesController@index']);
	Route::get('/migration-summaries/create', ['as' => 'migration-summaries-create', 'uses' => 'Web\Migration_summariesController@create']);
	Route::post('/migration-summaries/store', ['as' => 'migration-summaries-store', 'uses' => 'Web\Migration_summariesController@store']);
	Route::get('/migration-summaries/edit/{id}', 'Web\Migration_summariesController@edit' , ['as' => 'migration-summaries-edit', 'uses' => 'Web\Migration_summariesController@edit']);
	Route::post('/migration-summaries/update/{id}', ['as' => 'migration-summaries-updates', 'uses' => 'Web\Migration_summariesController@update']);
	Route::delete('/migration-summaries/delete/{id}', ['as' => 'migration-summaries-delete', 'uses' => 'Web\Migration_summariesController@destroy']);




//_____________________ for visa type


	Route::get('/visa-type-list', ['as' => 'visa-Type-list', 'uses' => 'Web\Visa_types_listController@index']);
	Route::get('/visa-type-list/create', ['as' => 'visa-type-list-create', 'uses' => 'Web\Visa_types_listController@create']);

	Route::post('/visa-type-list/store', ['as' => 'visa-type-list-store', 'uses' => 'Web\Visa_types_listController@store']);

	Route::get('/visa-type-list/edit/{id}', 'Web\Visa_types_listController@edit');



	Route::post('/visa-type-list/update/{id}', ['as' => 'visa-type-list-update', 'uses' => 'Web\Visa_types_listController@update']);

	Route::delete('/visa-type-list/delete/{id}', ['as' => 'visa-type-list-delete', 'uses' => 'Web\Visa_types_listController@destroy']);


// for special visa

	Route::get('/speciallist', ['as' => 'webspeciallist', 'uses' => 'Web\SpecialVisaController@index']);
	Route::get('/speciallist/create', ['as' => 'webspeciallist-create', 'uses' => 'Web\SpecialVisaController@create']);

	Route::post('/speciallist/store', ['as' => 'webspeciallist-store', 'uses' => 'Web\SpecialVisaController@store']);

	Route::get('/speciallist/edit/{id}', 'Web\SpecialVisaController@edit');

	Route::post('/speciallist/update/{id}', ['as' => 'webspeciallist-update', 'uses' => 'Web\SpecialVisaController@update']);

	Route::delete('/speciallist/delete/{id}', ['as' => 'webspeciallist-delete', 'uses' => 'Web\SpecialVisaController@destroy']);

// for occupations

	Route::get('/occupations-list', ['as' => 'web-occupations-list', 'uses' => 'Web\OccupationController@index']);
	Route::get('/occupation/create', ['as' => 'web-occupations-create', 'uses' => 'Web\OccupationController@create']);

	Route::post('/occupation/store', ['as' => 'web-occupations-store', 'uses' => 'Web\OccupationController@store']);

	Route::get('/occupation/edit/{id}', ['as' => 'web-occupations-edit', 'uses' => 'Web\OccupationController@edit']);

	Route::post('/occupation/update/{id}', ['as' => 'web-occupations-update', 'uses' => 'Web\OccupationController@update']);

	Route::delete('/occupation/delete/{id}', ['as' => 'web-occupations-delete', 'uses' => 'Web\OccupationController@destroy']);


	Route::get('/occupation/get_visatypes/{array}', ['as' => 'web-get-visatypes', 'uses' => 'Web\OccupationController@get_visatypes']);
	Route::get('/occupation/edit/get_visatypes/{array}', ['as' => 'web-get-visatypes', 'uses' => 'Web\OccupationController@get_visatypes']);
	// for header slider

	Route::get('/sliders', ['as' => 'web-slider-list', 'uses' => 'Web\SliderController@index']);
	Route::get('/slider/create', ['as' => 'web-slider-create', 'uses' => 'Web\SliderController@create']);
	Route::post('/slider/store', ['as' => 'web-slider-store', 'uses' => 'Web\SliderController@store']);
	Route::post('/slider/status/{id}', ['as' => 'web-slider-status', 'uses' => 'Web\SliderController@status']);
	Route::get('/slider/edit/{id}', ['as' => 'web-slider-edit', 'uses' => 'Web\SliderController@edit']);
	Route::post('/slider/update/{id}', ['as' => 'web-slider-update', 'uses' => 'Web\SliderController@update']);
	Route::post('/slider/delete/{id}', ['as' => 'web-slider-delete', 'uses' => 'Web\SliderController@destroy']);

	//Appointment
	Route::get(
		'appointments',
		'Web\AppointmentController@index'
	)->name('web-appointment-list');

	Route::get(
		'appointment/take-the-lead/{id}',
		'Web\AppointmentController@take_the_lead'
	)->name('take-the-lead');

	Route::post('/appointment/status/{id}', ['as' => 'web-appointment-status', 'uses' => 'Web\AppointmentController@status']);
	Route::post('/appointment/delete/{id}', ['as' => 'web-appointment-delete', 'uses' => 'Web\AppointmentController@destroy']);
	Route::get('/appointment/view/{id}', ['as' => 'web-appointment-view', 'uses' => 'Web\AppointmentController@show']);
	Route::post('/appointment_note/store/{id}', ['as' => 'web-appointment_note-store', 'uses' => 'Web\AppointmentController@appointment_note']);

	//Become a partner
	Route::get('/partners', ['as' => 'web-partner-list', 'uses' => 'Web\WebPartnerController@index']);
	Route::delete('/partner/delete/{id}', ['as' => 'web-partner-delete', 'uses' => 'Web\WebPartnerController@destroy']);
	Route::post('/partner/status/{id}', ['as' => 'web-partner-status', 'uses' => 'Web\WebPartnerController@status']);
	Route::get('/partner/view/{id}', ['as' => 'web-partner-view', 'uses' => 'Web\WebPartnerController@show']);


	// for course

	Route::get('/course-list', ['as' => 'web-course-list', 'uses' => 'Web\CourseController@index']);
	Route::get('/course/create', ['as' => 'web-course-create', 'uses' => 'Web\CourseController@create']);

	Route::post('/course/store', ['as' => 'web-course-store', 'uses' => 'Web\CourseController@store']);

	Route::get('/course/edit/{id}', ['as' => 'web-course-edit', 'uses' => 'Web\CourseController@edit']);

	Route::post('/course/update/{id}', ['as' => 'web-course-update', 'uses' => 'Web\CourseController@update']);

	Route::delete('/course/delete/{id}', ['as' => 'web-course-delete', 'uses' => 'Web\CourseController@destroy']);

//_________________________________________for Case Study

	Route::get('/case-study-list', ['as' => 'web-case-study-list', 'uses' => 'Web\Case_studyController@index']);
	Route::get('/case-study/create', ['as' => 'web-case-study-create', 'uses' => 'Web\Case_studyController@create']);

	Route::post('/case-study/store', ['as' => 'web-case-study-store', 'uses' => 'Web\Case_studyController@store']);

	Route::get('/case-study/edit/{id}', ['as' => 'web-case-study-edit', 'uses' => 'Web\Case_studyController@edit']);

	Route::post('/case-study/update/{id}', ['as' => 'web-case-study-update', 'uses' => 'Web\Case_studyController@update']);

	Route::delete('/case-study/delete/{id}', ['as' => 'web-case-study-delete', 'uses' => 'Web\Case_studyController@destroy']);
	//_________________________________________ knowledge

	Route::get('/knowledge-list', ['as' => 'web-knowledge-list', 'uses' => 'Web\KnowledgeController@index']);
	Route::get('/knowledge/create', ['as' => 'web-knowledge-create', 'uses' => 'Web\KnowledgeController@create']);

	Route::post('/knowledge/store', ['as' => 'web-knowledge-store', 'uses' => 'Web\KnowledgeController@store']);

	Route::get('/knowledge/edit/{id}', ['as' => 'web-knowledge-edit', 'uses' => 'Web\KnowledgeController@edit']);




	Route::post('/knowledge/update/{id}', ['as' => 'web-knowledge-update', 'uses' => 'Web\KnowledgeController@update']);

	Route::delete('/knowledge/delete/{id}', ['as' => 'web-knowledge-delete', 'uses' => 'Web\KnowledgeController@destroy']);

	//_________________________________________ team

	Route::get('/team-list', ['as' => 'web-team-list', 'uses' => 'Web\TeamController@index']);
	Route::get('/team/create', ['as' => 'web-team-create', 'uses' => 'Web\TeamController@create']);

	Route::post('/team/store', ['as' => 'web-team-store', 'uses' => 'Web\TeamController@store']);

	Route::get('/team/edit/{id}', ['as' => 'web-team-edit', 'uses' => 'Web\TeamController@edit']);

	Route::post('/team/update/{id}', ['as' => 'web-team-update', 'uses' => 'Web\TeamController@update']);

	//Route::delete('/team/delete/{id}', ['as' => 'web-team-delete', 'uses' => 'Web\TeamController@destroy']);
	// testimonial delete
	Route::post('team/delete/{id}',['as' => 'web-team-delete','uses' => 'Web\TeamController@destroy']);
	//_________________________________________ about us

	Route::get('/about', ['as' => 'web-about-list', 'uses' => 'Web\AboutController@index']);

	Route::get('/about/edit/{id}', ['as' => 'web-about-edit', 'uses' => 'Web\AboutController@edit']);

	Route::post('/about/update/{id}', ['as' => 'web-about-update', 'uses' => 'Web\AboutController@update']);

	//_________________________________________ General Settings

	Route::get('/general-settings', ['as' => 'web-general-settings-list', 'uses' => 'Web\GeneralController@index']);

	Route::get('/general-settings/edit/{id}', ['as' => 'web-general-settings-edit', 'uses' => 'Web\GeneralController@edit']);

	Route::post('/general-settings/update/{id}', ['as' => 'web-general-settings-update', 'uses' => 'Web\GeneralController@update']);

	//________________________________________ Galleries
	Route::get('/galleries', ['as' => 'web-galleries', 'uses' => 'Web\GalleryController@index']);
	Route::get('/galleries/create', ['as' => 'web-galleries-create', 'uses' => 'Web\GalleryController@create']);
	Route::get('/galleries/edit/{id}', ['as' => 'web-galleries-edit', 'uses' => 'Web\GalleryController@edit']);
	Route::post('/galleries/store', ['as' => 'web-galleries-store', 'uses' => 'Web\GalleryController@store']);
	Route::post('/galleries/update/{id}', ['as' => 'web-galleries-update', 'uses' => 'Web\GalleryController@update']);
	Route::post('/galleries/serial', ['as' => 'web-galleries-serial', 'uses' => 'Web\GalleryController@serial']);
	Route::get('/galleries/status/{id}', ['as' => 'web-galleries-status', 'uses' => 'Web\GalleryController@status']);
   //____________________________________________Contact message 

	Route::get('/contact-messages', ['as' => 'web-contact-message', 'uses' => 'Web\ContactMessageController@index']);
	Route::get('/contact-messages/edit/{id}', ['as' => 'web-contact-message-edit', 'uses' => 'Web\ContactMessageController@edit']);
	Route::delete('/contact-messages/delete/{id}', ['as' => 'web-contact-message-delete', 'uses' => 'Web\ContactMessageController@destroy']);
	Route::get(
		'contact-messages/status-done/{id}',
		'Web\ContactMessageController@status_done'
	)->name('status-done');
	Route::get(
		'contact-messages/status-pending/{id}',
		'Web\ContactMessageController@status_pending'
	)->name('status-pending');

	// pre registation
	Route::resource('/pre-registration', 'Web\PreRegistration')->names([
		'create' => 'registration.create',
		'edit' => 'registration.edit',
	]);
Route::delete('/pre-registration/delete/{id}',
		[
			'as' => 'pre_registration_delete',
			'uses' => 'Web\PreRegistration@delete',
			'middleware' => ['permission:All|Configuration']
		]
	)->where('id', '[0-9]+');
//_________________________________________ seo Keyword

	Route::get('/page-seo-list', ['as' => 'web-page-seo-list', 'uses' => 'Web\PageSeoController@index']);

	Route::get('/page-seo/edit/{id}', ['as' => 'web-page-seo-edit', 'uses' => 'Web\PageSeoController@edit']);

	Route::post('/page-seo/update/{id}', ['as' => 'web-page-seo-update', 'uses' => 'Web\PageSeoController@update']);


	Route::get('/experts',
		[
			'as' => 'expert_list',
			'uses' => 'Web\ExpertController@index',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/experts/create',
		[
			'as' => 'expert-create',
			'uses' => 'Web\ExpertController@create',
			'middleware' => ['permission:All']
		]
	);

	Route::post('/experts/create',
		[
			'as' => 'expert-store',
			'uses' => 'Web\ExpertController@store',
			'middleware' => ['permission:All']
		]
	);

	Route::get('/experts-edit/{id}',
		[
			'as' => 'expert-edit',
			'uses' => 'Web\ExpertController@edit',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::patch('/experts/update/{id}',
		[
			'as' => 'expert-update',
			'uses' => 'Web\ExpertController@update',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::delete('/experts-delete/{id}',
		[
			'as' => 'expert_delete',
			'uses' => 'Web\ExpertController@destroy',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

	Route::get('/experts/updateStatus/{id}/{value}/{field_name}',
		'Web\ExpertController@update_status'
	)->where('id', '[0-9]+');

	Route::get('/expert-questions',
		[
			'as' => 'expert-questions',
			'uses' => 'Web\AgentQuestionController@index',
			'middleware' => ['permission:All']
		]
	);

	Route::post('/assign_expert',
		[
			'as' => 'assign_expert',
			'uses' => 'Web\AgentQuestionController@assign_expert',
			'middleware' => ['permission:All']
		]
	);

	Route::delete('/experts-questions-delete/{id}',
		[
			'as' => 'experts-questions-delete',
			'uses' => 'Web\AgentQuestionController@destroy',
			'middleware' => ['permission:All']
		]
	)->where('id', '[0-9]+');

});




// for online assesment


Route::get('/assesment','AssesmentController@index');
Route::get('visa_detail/{id}/{id2}','AssesmentController@visa_detail');
Route::get('testimonial/{id}','AssesmentController@testimonial');
Route::get('news','AssesmentController@news');
Route::get('news_details/{id}','AssesmentController@news_details');

Route::get('admin_home', function () {
	return view('admin.admin_home');
});




// for register page control

Route::get('/register', function () {

	return redirect('/login');

});


Route::get('/crm', function () {

	return redirect('/login');

});



//Clear Cache facade value:
Route::get('/clear-cache', function() {
	$exitCode = Artisan::call('cache:clear');
	return '<h1>Cache facade value cleared</h1>';
});

//Reoptimized class loader:
Route::get('/optimize', function() {
	$exitCode = Artisan::call('optimize');
	return '<h1>Reoptimized class loader</h1>';
});

//Route cache:
Route::get('/route-cache', function() {
	$exitCode = Artisan::call('route:cache');
	return '<h1>Routes cached</h1>';
});

//Clear Route cache:
Route::get('/route-clear', function() {
	$exitCode = Artisan::call('route:clear');
	return '<h1>Route cache cleared</h1>';
});

//Clear View cache:
Route::get('/view-clear', function() {
	$exitCode = Artisan::call('view:clear');
	return '<h1>View cache cleared</h1>';
});

//Clear Config cache:
Route::get('/config-cache', function() {
	$exitCode = Artisan::call('config:cache');
	return '<h1>Clear Config cleared</h1>';
});


// front site

Route::get('/',['as'=>'site-home','uses'=>'Site\SiteController@index']);
Route::get('/desktop-view',['as'=>'site-desktop-view','uses'=>'Site\SiteController@index']);

//Mobile version
//Route::get('/mobile',['as'=>'site-mobile-home','uses'=>'Site\SiteController@mobile_index']);
//about
Route::get('/about',['as'=>'site-about','uses'=>'Site\SiteController@about']);
Route::get('/privacy-policy',['as'=>'privacy-policy','uses'=>'Site\SiteController@privacy_policy']);

//agent list
Route::get('/agent-list', ['as' => 'web-agent-list', 'uses' => 'Site\SiteController@agentlist']);
Route::get('/agent-list/form', ['as' => 'web-agent-list-form', 'uses' => 'Site\SiteController@agent_form']);

//news
Route::get('/news',['as'=>'site-news','uses'=>'Site\SiteController@news']);
//news details
Route::get('/news/details/{slug}',['as'=>'site-news-details','uses'=>'Site\SiteController@news_details']);

//web news letter
Route::get('/newsletter',['as'=>'newsletter','uses'=>'Site\SiteController@newsLetter']);
//web news letter details
Route::get('/newsletter/details/{slug}',['as'=>'newsletter-details','uses'=>'Site\SiteController@newsLetterDetails']);

Route::get('/newsletter-subscribe',['as'=>'newsletter-subscribe','uses'=>'Site\SiteController@newsLetterSubscribe']);

Route::post('/web-subscribes',['as'=>'web-subscribes','uses'=>'Site\SiteController@webSubscribe']);

// Route::get('/news-letter/details/{slug}/{serial}',['as'=>'news-letter-details-tag','uses'=>'Site\SiteController@newsLetterDetailsTag']);

Route::get('/blogs',['as'=>'site-blogs','uses'=>'Site\SiteController@blogs']);
Route::get('/blog/details/{slug}',['as'=>'site-blog-details','uses'=>'Site\SiteController@blog_details']);

Route::get('/contacts',['as'=>'site-contacts','uses'=>'Site\SiteController@contacts']);
Route::post('/find-university',['as'=>'site-find-university','uses'=>'Site\SiteController@find_university']);
Route::get('/university/details/{slug}',['as'=>'site-uni-details','uses'=>'Site\SiteController@uni_details']);
Route::get('online-assesment',['as'=>'site-online-assesment','uses'=>'Site\SiteController@online_assesment']);
// services
//Route::get('/contact',['as'=>'site-contact','uses'=>'Site\SiteController@contact']);
Route::redirect('/contact', '/', 301)->name('site-contact');
Route::redirect('/news.html', '/', 301);

Route::redirect('/blog-date-201110.html', '/', 301);
Route::redirect('/blog-date-201502.html', '/', 301);
Route::redirect('/service', '/', 301);
Route::redirect('/migrations', '/', 301);
Route::redirect('/new/v6/migrations', '/', 301);
Route::redirect('/new/v6/{slug?}', '/', 301)->where('slug', '(.*)');
Route::redirect('pages/{slug?}', '/', 301)->where('slug', '(.*)');

Route::redirect(
    '/service/details/business-migration-australia',
    '/business-migration-to-australia',
    301
);

Route::redirect(
    '/service/details/business-migration-canada',
    '/business-migration-to-canada',
    301
);

Route::redirect(
    '/service/details/business-migration-to-canada',
    '/business-migration-to-canada',
    301
);


Route::get('/services',['as'=>'site-services','uses'=>'Site\SiteController@services']);


Route::get('/service/details/{slug}', ['as' => 'site-service-details', 'uses' => 'Site\SiteController@service_details']);

Route::get('/specialvisa',['as'=>'site-specialvisa','uses'=>'Site\SiteController@specialvisa']);


Route::get('/specialvisa/details/{slug}/{string?}', ['as' => 'site-specialvisa-details', 'uses' => 'Site\SiteController@specialvisa_details']);

Route::get('/service/details/{slug}/{string?}', ['as' => 'site-service-none-details', 'uses' => 'Site\SiteController@service_details_none']);
Route::get('/news/details/{slug}/{string?}', ['as' => 'site-news-none-details', 'uses' => 'Site\SiteController@news_details_none']);



Route::get('/find_occupation/{item}', ['as' => 'site-specialvisa-find-occupation', 'uses' => 'Site\SiteController@find_occupation']);

Route::get('/occupation/details/{slug}', ['as' => 'web-occupation-view', 'uses' => 'Site\SiteController@occupation_details']);

Route::get('/occupation/details/search/{item}', ['as' => 'web-occupation-search', 'uses' => 'Site\SiteController@occupation_search']);

Route::post('/occupation/need-to-know',['as'=>'occupation-more-details','uses'=>'Site\SiteController@occupation_learn_more']);

Route::redirect('/knowledge/details', '/', 301);
Route::get('/knowledge/details/{slug}', ['as' => 'web-knowledge-view', 'uses' => 'Site\SiteController@knowledge_details']);


Route::get('/case-study/details/{slug}', ['as' => 'web-case-view', 'uses' => 'Site\SiteController@case_details']);

//testimonials
Route::get('/testimonials',['as'=>'site-testimonials','uses'=>'Site\SiteController@testimonials']);

//faq
Route::get('/faq',['as'=>'site-faq','uses'=>'Site\SiteController@faq']);
Route::get('/forum',['as'=>'site-forum','uses'=>'Site\SiteController@forum']);

Route::get('/footer_widget',['as'=>'site-footer','uses'=>'Site\SiteController@footer_widget']);

//Route::get('/update-sitemap',['as'=>'update-sitemap','uses'=>'Site\SiteController@sitemap']);
// video gallery
Route::get('/video-gallery',['as'=>'site-video-gallery','uses'=>'Site\SiteController@video_gallery']);
// registration
Route::get('/registration',['as'=>'site-registration','uses'=>'Site\SiteController@registration']);
Route::post('/registration-store',['as'=>'site-registration-store','uses'=>'Site\SiteController@registration_store']);

// New Registration
Route::get('global-business-migration',['as'=>'site-business-migration-registration','uses'=>'Site\SiteController@businessMigrationRegistration']);
Route::get('webinar-registration',['as'=>'site-webinar-registration','uses'=>'Site\SiteController@webinrRegistration']);
Route::get('meet-immigration-consultant',['as'=>'meet-immigration-consultant','uses'=>'Site\SiteController@immigration_event']);
Route::post('/business-registration-store',['as'=>'site-business-registration-store','uses'=>'Site\SiteController@businessMigrationRegistrationStore']);

Route::get('skilled-migration',['as'=>'site-skill-migration-registration','uses'=>'Site\SiteController@skillMigrationRegistration']);
Route::post('/skill-registration-store',['as'=>'site-skill-registration-store','uses'=>'Site\SiteController@skillMigrationRegistrationStore']);

//become affiliate
Route::get('/become-a-partner',['as'=>'site-became-a-partner','uses'=>'Site\SiteController@became_a_partner']);
Route::post('/became-a-partne-store',['as'=>'became-a-partner-store','uses'=>'Site\SiteController@became_a_partner_store']);
// route for assessment

Route::post('/aus_online_assessment','AssesmentController@aus_online_assessment');
Route::post('/online_visa','AssesmentController@online_visa');
Route::post('/canada_online_assessment','AssesmentController@canada_online_assessment');
Route::get('/versity_list','AssesmentController@versity_list');
Route::post('skill_posted','AssesmentController@skill_posted');
Route::get('/skill-visa-details-general','HomeController@skill_visa_details_general');
Route::get('/skill-visa-details-it','AssesmentController@skill_visa_details_it');
Route::get('/skill-visa-details-engineer','AssesmentController@skill_visa_details_engineer');
Route::get('/versity_details/{id}','AssesmentController@versity_details');

Route::get('/migration','AssesmentController@migration');
Route::post('/migration','AssesmentController@migration_email');
Route::get('/business','AssesmentController@business');
Route::post('/business','AssesmentController@business_email');

Route::get('/test1','AssesmentController@test1');

Route::post('/post_to_revinr','AssesmentController@post_to_revinr');
Route::get('/business-migration', ['as' => 'business-migration', 'uses' => 'Site\SiteController@business_migration']);
Route::get('/business-migration-to-canada', ['as' => 'business-migration-to-canada', 'uses' => 'Site\SiteController@business_migration_to_canada']);
Route::get('/business-migration-to-australia', ['as' => 'business-migration-to-australia', 'uses' => 'Site\SiteController@business_migration_to_australia']);



// site route end

Route::post('/free-consultation',['as'=>'free-consultation','uses'=>'Site\SiteController@free_consultation']);

Route::post('/send-contact-message',['as'=>'contact-msg','uses'=>'Site\SiteController@contact_msg']);

Route::post('/send-contact-message-home',['as'=>'home-contact','uses'=>'Site\SiteController@home_contact']);

Route::get('/web-search','SearchController@search');

Route::get('/web-package/{id}','Site\SiteController@package');
Route::get('/web-payment-proceed/{id}','Site\SiteController@package_payment');

Route::get('/ask-an-agent',['as'=>'ask-an-agent','uses'=>'Site\SiteController@ask_agent']);
Route::post('/ask-an-agent-proceed',['as'=>'ask-an-agent-procced','uses'=>'Site\SiteController@ask_agent_question']);
Route::get('/ask-an-agent-proceed-to-pay/{id}',['as'=>'ask-an-agent-procced-to-pay','uses'=>'Site\SiteController@ask_agent_question_to_pay']);

Route::get('/expert-details/{id}',['as'=>'expert-details','uses'=>'Site\SiteController@expert_details']);


Route::group(['prefix' => 'web-profile'], function () {
	Route::get('/login', 'WebstudentAuth\LoginController@showLoginForm')->name('studentlogin');
	Route::post('/login', 'WebstudentAuth\LoginController@login');
	Route::post('/logout', 'WebstudentAuth\LoginController@logout')->name('studentlogout');

	//Route::get('/register', 'WebstudentAuth\RegisterController@showRegistrationForm')->name('studentregister');
	Route::post('/register', 'WebstudentAuth\RegisterController@register');
	

	Route::post('/password/email', 'WebstudentAuth\ForgotPasswordController@sendResetLinkEmail')->name('studentpassword.request');
	Route::post('/password/reset', 'WebstudentAuth\ResetPasswordController@reset')->name('studentpassword.email');
	Route::get('/password/reset', 'WebstudentAuth\ForgotPasswordController@showLinkRequestForm')->name('studentpassword.reset');
	Route::get('/password/reset/{token}', 'WebstudentAuth\ResetPasswordController@showResetForm');

	Route::get('/home', ['as' => 'web-student-profile', 'uses' => 'Web\WebStudentController@index']);

	Route::get('/profile', ['as' => 'web-student-profile-edit', 'uses' => 'Web\WebStudentController@profile']);

	Route::post('/profile/update', ['as' => 'web-student-profile-update', 'uses' => 'Web\WebStudentController@profile_update']);

	Route::get('/documents', ['as' => 'web-student-documents', 'uses' => 'Web\WebStudentController@documents']);

	Route::get('/package', ['as' => 'web-student-package', 'uses' => 'Web\WebStudentController@package']);

	Route::post('/file-upload/{lead}/{doc}', ['as' => 'web-student-doc-upload', 'uses' => 'Web\WebStudentController@doc_upload']);


	Route::get('/inbox', ['as' => 'web-student-inbox', 'uses' => 'Web\WebStudentController@inbox']);
	Route::get('/inbox/conversation/{id}', ['as' => 'web-student-conversation', 'uses' => 'Web\WebStudentController@message']);
	Route::post('/inbox/message/send', ['as' => 'web-student-conversation-store', 'uses' => 'Web\WebStudentController@message_store']);
	Route::post('/inbox/reply-message', ['as' => 'web-student-reply-message', 'uses' => 'Web\WebStudentController@message_resend']);


	Route::get('paywithpaypal', array('as' => 'addmoney.paywithpaypal','uses' => 'AddMoneyController@payWithPaypal',));
	Route::get('addmoneypaypal', array('as' => 'addmoney.paypal','uses' => 'AddMoneyController@postPaymentWithpaypal',));
	Route::get('paypal', array('as' => 'payment.status','uses' => 'AddMoneyController@getPaymentStatus',));

	Route::get('/invoice-preview','Web\WebStudentController@invoice');
	Route::get('/answers','Web\WebStudentController@answer');
	Route::get('/askagent','Web\WebStudentController@askagent');
	Route::post('/askagent-proceed',['as'=>'askagent-procced','uses'=>'Web\WebStudentController@askagent_question']);

	Route::get('/profile-user', ['as' => 'web-user-profile-edit', 'uses' => 'Web\WebStudentController@profile_user']);Route::post('/profile-user/update', ['as' => 'web-user-profile-update', 'uses' => 'Web\WebStudentController@profile_user_update']);


	/*Route::get('addmoney/stripe', array('as' => 'addmoney.paywithstripe','uses' => 'AddMoneyController@payWithStripe'));
	Route::post('addmoney/stripe', array('as' => 'addmoney.stripe','uses' => 'AddMoneyController@postPaymentWithStripe'));*/

});

Route::group(['prefix' => 'expert'], function () {
  Route::get('/', 'ExpertAuth\LoginController@showLoginForm')->name('expert-login');
  Route::post('/login', 'ExpertAuth\LoginController@login')->name('expert-login-check');
  Route::post('/logout', 'ExpertAuth\LoginController@logout')->name('expert-logout');

  Route::post('/password/email', 'ExpertAuth\ForgotPasswordController@sendResetLinkEmail')->name('expert.password.request');
  Route::post('/password/reset', 'ExpertAuth\ResetPasswordController@reset')->name('expert.password.email');
  Route::get('/password/reset', 'ExpertAuth\ForgotPasswordController@showLinkRequestForm')->name('expert.password.reset');
  Route::get('/password/reset/{token}', 'ExpertAuth\ResetPasswordController@showResetForm');

  Route::get('/home', ['as' => 'expert-home', 'uses' => 'Expert\DashboardController@index']);
  Route::get('/question-edit/{id}', ['as' => 'question-edit', 'uses' => 'Expert\DashboardController@edit']);
  Route::post('/question-answer/{id}', ['as' => 'question-update', 'uses' => 'Expert\DashboardController@update']);
  Route::get('/profile', ['as' => 'expert-profile', 'uses' => 'Expert\DashboardController@profile']);
  Route::post('/profile-update', ['as' => 'expert-profile-update', 'uses' => 'Expert\DashboardController@profile_update']);
});

Route::get('send-sms/{numbers?}/{text?}', 'HomeController@send_sms');
