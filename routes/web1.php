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

Route::get('/', function () {
    return view('auth.login');
});
Route::group(['middleware' => ['cors']], function() {
	Route::get('/post_to_revinr/{name}/{email}/{mobile}/{country}/{date}/{occupation}/{prof_level}/{high_edu}', 'Admin\LeadController@api_lead');
});


Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::group(['prefix' => 'crm','middleware' => ['auth']], function() {
	/*
										Permission Related Routing
	*/
	Route::get('/permission',
        [
            'as'=>'permission_list',
            'uses'=>'Admin\PermissionController@index'
        ]
	);

	Route::get('/permission/create',
        [
            'as'=>'permission-create',
            'uses'=>'Admin\PermissionController@create'
        ]
	);

	Route::post('/permission/create',
        [
            'as'=>'permission-create',
            'uses'=>'Admin\PermissionController@store'
        ]
	);

	Route::get('/permission-edit/{id}',
        [
            'as'=>'permission-edit',
            'uses'=>'Admin\PermissionController@edit'
        ]
	)->where('id', '[0-9]+');

	Route::patch('/permission/update/{id}',
        [
            'as'=>'permission-update',
            'uses'=>'Admin\PermissionController@update'
        ]
	)->where('id', '[0-9]+');

	Route::delete('/permission-delete/{id}',
        [
            'as'=>'permission_delete',
            'uses'=>'Admin\PermissionController@destroy'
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
            'as'=>'role_list',
            'uses'=>'Admin\RoleController@index'
        ]
	);

	Route::get('/role/create',
        [
            'as'=>'role-create',
            'uses'=>'Admin\RoleController@create'
        ]
	);

	Route::post('/role/create',
        [
            'as'=>'role-create',
            'uses'=>'Admin\RoleController@store'
        ]
	);

	Route::get('/role-edit/{id}',
        [
            'as'=>'role-edit',
            'uses'=>'Admin\RoleController@edit'
        ]
	)->where('id', '[0-9]+');

	Route::patch('/role/update/{id}',
        [
            'as'=>'role-update',
            'uses'=>'Admin\RoleController@update'
        ]
	)->where('id', '[0-9]+');

	Route::delete('/role-delete/{id}',
        [
            'as'=>'role_delete',
            'uses'=>'Admin\RoleController@destroy'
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
            'as'=>'user_list',
            'uses'=>'Admin\UserController@index'
        ]
	);

	Route::get('/user/create',
        [
            'as'=>'user-create',
            'uses'=>'Admin\UserController@create'
        ]
	);

	Route::post('/user/create',
        [
            'as'=>'user-create',
            'uses'=>'Admin\UserController@store'
        ]
	);

	Route::get('/user-edit/{id}',
        [
            'as'=>'user-edit',
            'uses'=>'Admin\UserController@edit'
        ]
	)->where('id', '[0-9]+');

	Route::patch('/user/update/{id}',
        [
            'as'=>'user-update',
            'uses'=>'Admin\UserController@update'
        ]
	)->where('id', '[0-9]+');

	Route::delete('/user-delete/{id}',
        [
            'as'=>'user_delete',
            'uses'=>'Admin\UserController@destroy'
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
            'as'=>'service_list',
            'uses'=>'Admin\ServiceController@index'
        ]
    );

    Route::get('/service/create',
        [
            'as'=>'service-create',
            'uses'=>'Admin\ServiceController@create'
        ]
    );

    Route::post('/service/create',
        [
            'as'=>'service-create',
            'uses'=>'Admin\ServiceController@store'
        ]
    );

    Route::get('/service-edit/{id}',
        [
            'as'=>'service-edit',
            'uses'=>'Admin\ServiceController@edit'
        ]
    )->where('id', '[0-9]+');

    Route::patch('/service/update/{id}',
        [
            'as'=>'service-update',
            'uses'=>'Admin\ServiceController@update'
        ]
    )->where('id', '[0-9]+');

    Route::delete('/service-delete/{id}',
        [
            'as'=>'service_delete',
            'uses'=>'Admin\ServiceController@destroy'
        ]
    )->where('id', '[0-9]+');

    Route::get('/service/updateStatus/{id}/{value}/{field_name}', 
                    'Admin\ServiceController@update_status'
    )->where('id', '[0-9]+');
    /*
                                        Lead Status Related Routing
    */
    Route::get('/lead_status',
        [
            'as'=>'lead_status_list',
            'uses'=>'Admin\LeadStatusController@index'
        ]
    );

    Route::get('/lead_status/create',
        [
            'as'=>'lead_status-create',
            'uses'=>'Admin\LeadStatusController@create'
        ]
    );

    Route::post('/lead_status/create',
        [
            'as'=>'lead_status-create',
            'uses'=>'Admin\LeadStatusController@store'
        ]
    );

    Route::get('/lead_status-edit/{id}',
        [
            'as'=>'lead_status-edit',
            'uses'=>'Admin\LeadStatusController@edit'
        ]
    )->where('id', '[0-9]+');

    Route::patch('/lead_status/update/{id}',
        [
            'as'=>'lead_status-update',
            'uses'=>'Admin\LeadStatusController@update'
        ]
    )->where('id', '[0-9]+');

    Route::delete('/lead_status-delete/{id}',
        [
            'as'=>'lead_status_delete',
            'uses'=>'Admin\LeadStatusController@destroy'
        ]
    )->where('id', '[0-9]+');

    Route::get('/lead_status/updateStatus/{id}/{value}/{field_name}', 
                    'Admin\LeadStatusController@update_status'
    )->where('id', '[0-9]+');

    /*
                                        Document Related Routing
    */
    Route::get('/document',
        [
            'as'=>'document_list',
            'uses'=>'Admin\DocumentController@index'
        ]
    );

    Route::get('/document/create',
        [
            'as'=>'document-create',
            'uses'=>'Admin\DocumentController@create'
        ]
    );

    Route::post('/document/create',
        [
            'as'=>'document-create',
            'uses'=>'Admin\DocumentController@store'
        ]
    );

    Route::get('/document-edit/{id}',
        [
            'as'=>'document-edit',
            'uses'=>'Admin\DocumentController@edit'
        ]
    )->where('id', '[0-9]+');

    Route::patch('/document/update/{id}',
        [
            'as'=>'document-update',
            'uses'=>'Admin\DocumentController@update'
        ]
    )->where('id', '[0-9]+');

    Route::delete('/document-delete/{id}',
        [
            'as'=>'document_delete',
            'uses'=>'Admin\DocumentController@destroy'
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
            'as'=>'lead_source_list',
            'uses'=>'Admin\LeadSourceController@index'
        ]
    );

    Route::get('/lead_source/create',
        [
            'as'=>'lead_source-create',
            'uses'=>'Admin\LeadSourceController@create'
        ]
    );

    Route::post('/lead_source/create',
        [
            'as'=>'lead_source-create',
            'uses'=>'Admin\LeadSourceController@store'
        ]
    );

    Route::get('/lead_source-edit/{id}',
        [
            'as'=>'lead_source-edit',
            'uses'=>'Admin\LeadSourceController@edit'
        ]
    )->where('id', '[0-9]+');

    Route::patch('/lead_source/update/{id}',
        [
            'as'=>'lead_source-update',
            'uses'=>'Admin\LeadSourceController@update'
        ]
    )->where('id', '[0-9]+');

    Route::delete('/lead_source-delete/{id}',
        [
            'as'=>'lead_source_delete',
            'uses'=>'Admin\LeadSourceController@destroy'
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
            'as'=>'lead_list',
            'uses'=>'Admin\LeadController@index'
        ]
    );

    Route::get('/lead/create',
        [
            'as'=>'lead-create',
            'uses'=>'Admin\LeadController@create'
        ]
    );

    Route::post('/lead/create',
        [
            'as'=>'lead-create',
            'uses'=>'Admin\LeadController@store'
        ]
    );

    Route::get('/lead-edit/{id}',
        [
            'as'=>'lead-edit',
            'uses'=>'Admin\LeadController@edit'
        ]
    )->where('id', '[0-9]+');

    Route::patch('/lead/update/{id}',
        [
            'as'=>'lead-update',
            'uses'=>'Admin\LeadController@update'
        ]
    )->where('id', '[0-9]+');

    Route::delete('/lead-delete/{id}',
        [
            'as'=>'lead_delete',
            'uses'=>'Admin\LeadController@destroy'
        ]
    )->where('id', '[0-9]+');

    Route::get('/lead/updateStatus/{id}/{value}/{field_name}', 
                    'Admin\LeadController@update_status'
    )->where('id', '[0-9]+');

/*
                                            Lead Details Related Routing
*/
    Route::get('/lead-details/{slug}',
        [
            'as'=>'lead-details',
            'uses'=>'Admin\LeadDetailsController@index'
        ]
    );

    Route::get('/get_tasks/{id}',
        [
            'as'=>'get-tasks',
            'uses'=>'Admin\TaskController@get_tasks'
        ]
    );
    Route::get('/get_task_add_form/{lead_id}',
        [
            'as'=>'get_task_add_form',
            'uses'=>'Admin\TaskController@get_task_add_form'
        ]
    );
    Route::post('/file-upload/{lead_id}/{document_id}',
        [
            'as'=>'file-upload',
            'uses'=>'Admin\LeadDetailsController@file_upload'
        ]
    );

    Route::post('/task-add/{lead_id}',
        [
            'as'=>'task-add',
            'uses'=>'Admin\TaskController@task_add'
        ]
    );

    Route::post('/appointment-add/{lead_id}',
        [
            'as'=>'appointment-add',
            'uses'=>'Admin\TaskController@appointment_add'
        ]
    );
    Route::post('/call-add/{lead_id}',
        [
            'as'=>'call-add',
            'uses'=>'Admin\TaskController@call_add'
        ]
    );

    Route::get('/cahnge_priority/{task_id}/{value}/{lead_id}',
        [
            'as'=>'cahnge_priority',
            'uses'=>'Admin\TaskController@cahnge_priority'
        ]
    );
    Route::get('/change_status/{task_id}/{value}/{lead_id}',
        [
            'as'=>'change_status',
            'uses'=>'Admin\TaskController@change_status'
        ]
    );

    Route::post('/comment_add/{id}',
        [
            'as'=>'comment_add',
            'uses'=>'Admin\TaskController@comment_add'
        ]
    );

    Route::get('/get_activity/{id}',
        [
            'as'=>'get_activity',
            'uses'=>'Admin\TaskController@get_activity'
        ]
    );
    Route::get('/get_statuses/{lead_id}',
        [
            'as'=>'get_statuses',
            'uses'=>'Admin\TaskController@get_statuses'
        ]
    );

    Route::get('/change_lead_status/{lead_id}/{value}',
        [
            'as'=>'change_lead_status',
            'uses'=>'Admin\TaskController@change_lead_status'
        ]
    );

    Route::post('/note-add/{id}',
        [
            'as'=>'note-add',
            'uses'=>'Admin\TaskController@note_add'
        ]
    );
    Route::get('/get_notes/{id}',
        [
            'as'=>'get_notes',
            'uses'=>'Admin\TaskController@get_notes'
        ]
    );
});
