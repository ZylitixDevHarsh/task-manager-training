<?php
use Illuminate\Support\Facades\Route;
use Prometheus\CollectorRegistry;
use Prometheus\RenderTextFormat;
use Prometheus\Storage\Redis;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the routes that are handled
| by your application. Just tell Laravel the URIs it should respond
| to using a Closure or controller method. Build something great!
|
*/
	header('Access-Control-Allow-Origin:  *');
	header('Access-Control-Allow-Methods:  POST, GET, OPTIONS, PUT, DELETE');
	header('Access-Control-Allow-Headers:  Content-Type, X-Auth-Token, Origin, Authorization');
	Route::get('/metrics', function () {

    // ✅ Redis Adapter (FIXED PORT ISSUE)
    $adapter = new Redis([
        'host' => env('REDIS_HOST', '192.168.5.4'),
        'port' => (int) env('REDIS_PORT', 6379), // ✅ IMPORTANT FIX
        'timeout' => 0.1,
        'read_timeout' => 10,
        'persistent_connections' => false,
        'prefix' => 'task_manager_'
    ]);

    $registry = new CollectorRegistry($adapter);

    // ✅ Counter: total requests
    $counter = $registry->getOrRegisterCounter(
        'app',
        'http_requests_total',
        'Total HTTP Requests',
        ['method', 'endpoint']
    );

    $counter->inc([
        request()->method(),
        request()->path()
    ]);

    // ✅ Gauge: memory usage
    $memory = $registry->getOrRegisterGauge(
        'app',
        'memory_usage_bytes',
        'Memory Usage'
    );

    $memory->set(memory_get_usage(true));

    // ✅ Histogram: response time 
    $histogram = $registry->getOrRegisterHistogram(
        'app',
        'response_time_seconds',
        'Response time',
        ['endpoint'],
        [0.1, 0.5, 1, 2, 5]
    );

    $start = defined('LARAVEL_START') ? LARAVEL_START : microtime(true);
    $duration = microtime(true) - $start;

    $histogram->observe($duration, [request()->path()]);

    // ✅ Render metrics
    $renderer = new RenderTextFormat();
    $result = $renderer->render($registry->getMetricFamilySamples());

    return response($result, 200)
        ->header('Content-Type', RenderTextFormat::MIME_TYPE);
});

	Route::get('/clear-cache', function() {
		$exitCode = Artisan::call('cache:clear');
		// return what you want
	});
	/*Route::get('/queue-listen', function() {
		$exitCode = Artisan::call('queue:listen');
	});*/

	Route::get('/phpinfo', function () {
		phpinfo();
	});

	Route::get('/','Auth\LoginController@showLoginForm');
	Route::get('/under-maintenance','MiscController@maintenance');
	Route::get('/cron-auto733','CronjobController@index');
	Route::get('/cron-auto733-test','CronjobController@testing');
	Route::get('/terms-and-conditions','MiscController@tnc');
	Auth::routes();

	Route::get('graph', 'MailController@sendEmail');

	/*** TEMPARORY CLIENT Register GATE ***/
	Route::get('register-c', 'Client\RegisterController@showRegistrationForm')->name('register-c');
	Route::post('register-c', 'Client\RegisterController@register');
	/*** GaTE END **/

	Route::group(['middleware' => ['guest']], function () {
	Route::get('/resend-activation','Auth\ActivateController@resendActivation');
	Route::post('/resend-activation',array('as' => 'user.resend-activation','uses' => 'Auth\ActivateController@postResendActivation'));
	Route::get('/activate-account/{token}','Auth\ActivateController@activateAccount');

	Route::get('/auth/{provider}', 'SocialLoginController@providerRedirect');
    Route::get('/auth/{provider}/callback', 'SocialLoginController@providerRedirectCallback');

	Route::get('/verify-purchase', 'AccountController@verifyPurchase');
	Route::post('/verify-purchase', 'AccountController@postVerifyPurchase');
//	Route::resource('/install', 'AccountController',['only' => ['index', 'store']]);
//	Route::get('/update','AccountController@updateApp');
	Route::post('/update',array('as' => 'update-app','uses' => 'AccountController@postUpdateApp'));
});

Route::group(['middleware' => ['auth','web','account']],function(){
	Route::get('/verify-security','Auth\TwoFactorController@verifySecurity');
	Route::post('/verify-security',array('as' => 'verify-security','uses' => 'Auth\TwoFactorController@postVerifySecurity'));
});

Route::group(['middleware' => ['auth','web','account','lock_screen']], function () {
	
	Route::get('/home', 'HomeController@index');
	//Route::get('/timer', 'TimerController@index');
	//Route::post('/start', array('as' => 'home.start','uses' => 'TimerController@task_start'));
	//Route::post('/stop', array('as' => 'home.stop','uses' => 'TimerController@task_stop'));
	Route::post('/dailytimeentries',array('as' => 'task.dailytime','uses' => 'HomeController@activityTimeEntries'));

	
	Route::get('/timer-start', 'HomeController@starttimer');
	Route::post('/start', array('as' => 'home.start','uses' => 'HomeController@task_start'));
	Route::post('/stop', array('as' => 'home.stop','uses' => 'HomeController@task_stop'));
	
	Route::post('/sidebar', 'HomeController@sidebar');
	Route::post('/setup-guide',array('as' => 'setup-guide','uses' => 'ConfigurationController@setupGuide'));

	Route::get('/release-license','AccountController@releaseLicense');
	Route::get('/check-update','AccountController@checkUpdate');
	Route::post('/filter','HomeController@filter');
	Route::get('/loaddata/{manager_name}/{status_name}/{months_start}/{months_end}','HomeController@loadDataFromGraph');
    Route::get('/clients/{id}','HomeController@loadTaskFromClient');
    Route::get('/userdatafetch/{id}/{date}','HomeController@loadUserTimeEntry');
    Route::get('/userdatafetchtotal/{id}/{startdate}/{enddate}','HomeController@loadUserFullTimeEntry');
    Route::get('/userbilleddatafetch/{id}/{date}','HomeController@loadUserBilledTimeEntry');
	Route::get('/userUnbilleddatafetch/{id}/{date}','HomeController@loadUserUnbilledTimeEntry');
	Route::get('/user-month-billed-data-fetch/{type}/{id}/{month}','HomeController@loadUserMonthBilledTimeEntry');
	Route::get('/total-month-billed-data-fetch/{type}/{id}/{month_start}/{month_end}','HomeController@loadTotalMonthsTimeEntry');
	Route::get('/total-date-billed-data-fetch/{type}/{id}/{date_start}/{date_end}','HomeController@loadTotalDateTimeEntry');

	Route::group(['middleware' => ['permission:manage-configuration']], function() {
		Route::get('/configuration', 'ConfigurationController@index');
		Route::post('/configuration',array('as' => 'configuration.store','uses' => 'ConfigurationController@store'));
		Route::post('/configuration-logo',array('as' => 'configuration.logo','uses' => 'ConfigurationController@logo'));
		Route::post('/configuration-mail',array('as' => 'configuration.mail','uses' => 'ConfigurationController@mail'));
		Route::post('/configuration-sms',array('as' => 'configuration.sms','uses' => 'ConfigurationController@sms'));
		Route::post('/configuration-menu', array('as' => 'configuration.menu','uses' => 'ConfigurationController@menu')); 

		Route::model('task_category','\App\TaskCategory');
		Route::post('/task-category/lists','TaskCategoryController@lists');
		Route::resource('/task-category', 'TaskCategoryController'); 
   
        //tax task category
		Route::model('tax-task_category','\App\TaxTaskCategory');
		Route::post('/tax-task-category/lists','TaxTaskCategoryController@lists');
		Route::resource('/tax-task-category', 'TaxTaskCategoryController'); 
   	    //tax task status
		Route::model('tax-task_status','\App\TaxTaskStatus');
		Route::post('/tax-task-status/lists','TaxTaskStatusController@lists');
		Route::resource('/tax-task-status', 'TaxTaskStatusController');
		
		Route::model('task_list','\App\TaskList'); 
		Route::post('/task-list/lists','TaskListController@lists');
		Route::resource('/task-list', 'TaskListController'); 

		Route::model('task_priority','\App\TaskPriority');
		Route::post('/task-priority/lists','TaskPriorityController@lists');
		Route::resource('/task-priority', 'TaskPriorityController');
		
		Route::model('task_status','\App\TaskStatus');
		Route::post('/task-status/lists','TaskStatusController@lists');
		Route::resource('/task-status', 'TaskStatusController');
		
		Route::model('task_frequency','\App\TaskFrequency');
		Route::post('/task-frequency/lists','TaskFrequencyController@lists');
		Route::resource('/task-frequency', 'TaskFrequencyController');
	});
	
	Route::group(['middleware' => ['permission:manage-localization']], function () {
		Route::post('/localization/lists','LocalizationController@lists');
		Route::resource('/localization', 'LocalizationController'); 
		Route::post('/localization/addWords',array('as'=>'localization.add-words','uses'=>'LocalizationController@addWords'));
		Route::patch('/localization/plugin/{locale}',array('as'=>'localization.plugin','uses'=>'LocalizationController@plugin'));
		Route::patch('/localization/updateTranslation/{id}', ['as' => 'localization.update-translation','uses' => 'LocalizationController@updateTranslation']);
	});

	Route::group(['middleware' => ['permission:manage-backup']], function() {
		Route::model('backup','\App\Backup');
		Route::post('/backup/lists','BackupController@lists');
		Route::resource('/backup', 'BackupController',['only' => ['index','show','store','destroy']]); 
	});

	Route::group(['middleware' => ['permission:manage-ip-filter']], function() {
		Route::model('ip_filter','\App\IpFilter');
		Route::post('/ip-filter/lists','IpFilterController@lists');
		Route::resource('/ip-filter', 'IpFilterController'); 
	});

	Route::group(['middleware' => ['permission:manage-todo']], function() {
		Route::model('todo','\App\Todo');
		Route::resource('/todo', 'TodoController'); 
	});

	Route::group(['middleware' => ['permission:manage-template']], function() {
		Route::model('template','\App\Template');
		Route::post('/template/lists','TemplateController@lists');
		Route::resource('/template', 'TemplateController'); 
	});
	Route::post('/template/content','TemplateController@content',['middleware' => ['permission:enable_email_template']]);
	
	Route::group(['middleware' => ['permission:manage-email-log']], function () {
		Route::model('email','\App\Email');
		Route::post('/email/lists','EmailController@lists');
		Route::resource('/email', 'EmailController',['only' => ['index','show']]); 
	});
	
	Route::group(['middleware' => ['permission:manage-custom-field']], function() {
		Route::model('custom_field','\App\CustomField');
		Route::post('/custom-field/lists','CustomFieldController@lists');
		Route::resource('/custom-field', 'CustomFieldController'); 
	});
	
	Route::group(['middleware' => ['permission:manage-message']], function() {
		Route::get('/message', 'MessageController@index'); 
		Route::post('/load-message','MessageController@load');
		Route::post('/message/{type}/lists','MessageController@lists');
		Route::get('/message/forward/{token}','MessageController@forward');
		Route::post('/message', ['as' => 'message.store', 'uses' => 'MessageController@store']);
		Route::post('/message-reply/{id}', ['as' => 'message.reply', 'uses' => 'MessageController@reply']);
		Route::post('/message-forward/{token}', ['as' => 'message.post-forward', 'uses' => 'MessageController@postForward']);
		Route::get('/message/{token}/download','MessageController@download');
		Route::post('/message/starred','MessageController@starred');
		Route::get('/message/{token}', array('as' => 'message.view', 'uses' => 'MessageController@view'));
		Route::delete('/message/{id}/trash', array('as' => 'message.trash', 'uses' => 'MessageController@trash'));
		Route::post('/message/restore', array('as' => 'message.restore', 'uses' => 'MessageController@restore'));
		Route::delete('/message/{id}/delete', array('as' => 'message.destroy', 'uses' => 'MessageController@destroy'));
	});

	Route::group(['middleware' => ['permission:manage-role']], function() {
		Route::model('role','\App\Role');
		Route::post('/role/lists','RoleController@lists');
		Route::resource('/role', 'RoleController'); 
	});
		
	Route::group(['middleware' => ['permission:manage-permission']], function() {
		Route::model('permission','\App\Permission');
		Route::post('permission/lists','PermissionController@lists');
		Route::resource('/permission', 'PermissionController'); 
		Route::get('/save-permission','PermissionController@permission');
		Route::post('/save-permission',array('as' => 'permission.save-permission','uses' => 'PermissionController@savePermission'));
	});
	
	Route::model('chat','\App\Chat');
	Route::resource('/chat', 'ChatController',['only' => 'store']); 
	Route::post('/fetch-chat','ChatController@index');

	Route::get('/lock','HomeController@lock');
	Route::post('/lock',array('as' => 'unlock','uses' => 'HomeController@unlock'));

	Route::get('/change-localization/{locale}','LocalizationController@changeLocalization',['middleware' => ['permission:change-localization']]);

	Route::model('user','\App\User');
	Route::post('/user/lists','UserController@lists');
	Route::resource('/user', 'UserController',['except' => ['store','edit']]); 
	Route::post('/user/profile-update/{id}',array('as' => 'user.profile-update','uses' => 'UserController@profileUpdate'));
	Route::post('/user/social-update/{id}',array('as' => 'user.social-update','uses' => 'UserController@socialUpdate'));
	Route::post('/user/custom-field-update/{id}',array('as' => 'user.custom-field-update','uses' => 'UserController@customFieldUpdate'));
	Route::post('/user/avatar/{id}',array('as' => 'user.avatar','uses' => 'UserController@avatar'));
	Route::get('/change-user-status/{userid}','UserController@changeStatusConfirm');
	Route::post('/change-user-status','UserController@changeStatus');
	Route::post('/force-change-user-password/{user_id}',array('as' => 'user.force-change-password','uses' => 'UserController@forceChangePassword'));
	Route::get('/change-password', 'UserController@changePassword');
	Route::post('/change-password',array('as'=>'change-password','uses' =>'UserController@doChangePassword'));
	Route::post('/user/basic-profile-update/{id}',array('as' => 'user.basic-profile-update','uses' => 'UserController@BasicprofileUpdate'));
	Route::get('/profile-change', 'UserController@changeProfile');
	Route::post('/user/email/{id}',array('as' => 'user.email', 'uses' => 'UserController@email'));
	Route::get('/user/assign-client/{id}','UserController@assignClient');
	Route::post('/user/assign-client-update',array('as' => 'user.assign-client-update','uses' => 'UserController@assignClientUpdate'));
	
	Route::post('/manualtask/store',array('as' => 'user.manualaccessstore', 'uses' => 'UserController@manualaccessstore'));
	Route::post('/manualtask/lists',array('as' => 'user.manualtask', 'uses' => 'UserController@manualaccesslists'));
	
	Route::model('client','\App\CustomClient');
	Route::post('/client/lists','ClientController@lists');
	Route::resource('/client', 'ClientController',['except' => ['store','edit']]); 
	Route::post('/client/profile-update/{id}',array('as' => 'client.profile-update','uses' => 'ClientController@profileUpdate'));
	Route::post('/client/social-update/{id}',array('as' => 'client.social-update','uses' => 'ClientController@socialUpdate'));
	Route::post('/client/custom-field-update/{id}',array('as' => 'client.custom-field-update','uses' => 'ClientController@customFieldUpdate'));
	Route::post('/client/avatar/{id}',array('as' => 'client.avatar','uses' => 'ClientController@avatar'));
	Route::post('/change-client-status','ClientController@changeStatus');
	Route::post('/force-change-client-password/{client_id}',array('as' => 'client.force-change-password','uses' => 'ClientController@forceChangePassword'));
	Route::get('/client-change-password', 'ClientController@changePassword');
	Route::post('/client-change-password',array('as'=>'client-change-password','uses' =>'ClientController@doChangePassword'));
	Route::post('/client/email/{id}',array('as' => 'client.email', 'uses' => 'ClientController@email'));
	Route::post('/client/imports',array('as' => 'client.imports','uses' => 'ImportExcelController@client'));
	Route::get('/client/deletealldata',array('as' => 'client.deletealldata','uses' => 'ImportExcelController@deletealldata_client'));
	Route::get('/client/assign-user/{id}','ClientController@assignUser');
	Route::post('/client/assign-user-update',array('as' => 'client.assign-user-update','uses' => 'ClientController@assignUserUpdate'));
	
	
	Route::model('subclient','\App\SubClient');
	Route::post('/subclient/store',array('as' => 'subclient.store', 'uses' => 'SubClientController@store'));
	Route::post('/subclient/lists','SubClientController@lists');
	Route::post('/subclient/fetch/{id}','SubClientController@fetch');
	Route::delete('/subclient/{id}',array('as' => 'subclient.destroy', 'uses' => 'SubClientController@destroy'));
	Route::patch('/subclient/{id}',array('as' => 'subclient.update', 'uses' => 'SubClientController@update'));
	Route::get('/subclient/{id}/edit','SubClientController@edit');
	Route::get('/subclient/add','SubClientController@add_subclient');
	Route::get('/subclient/acc_add','SubClientController@acc_add_subclient');
	
	Route::model('commitment','\App\ClientCommitment');
	Route::post('/commitment/store',array('as' => 'commitment.store', 'uses' => 'CommitmentController@store'));
	Route::post('/commitment/lists','CommitmentController@lists');
	Route::post('/commitment/fetch/{id}','CommitmentController@fetch');
	Route::delete('/commitment/{id}',array('as' => 'commitment.destroy', 'uses' => 'CommitmentController@destroy'));
	Route::patch('/commitment/{id}',array('as' => 'commitment.update', 'uses' => 'CommitmentController@update'));
	Route::get('/commitment/{id}/edit','CommitmentController@edit');
	Route::get('/commitment/add','CommitmentController@add_commitment');
	
	Route::post('/user-location/lists','UserLocationController@lists');
	Route::model('user_location','\App\UserLocation');
	Route::post('/user-location/{id}',array('uses' => 'UserLocationController@store','as' => 'user-location.store'));
	Route::resource('/user-location', 'UserLocationController',['except' => ['store']]); 

	Route::model('department','\App\Department');
	Route::post('/department/lists','DepartmentController@lists');
	Route::resource('/department', 'DepartmentController'); 
	
	Route::model('designation','\App\Designation');
	Route::post('/designation/lists','DesignationController@lists');
	Route::resource('/designation', 'DesignationController'); 
	Route::post('/designation/hierarchy','DesignationController@hierarchy');
	
	Route::model('location','\App\Location');
	Route::post('/location/lists','LocationController@lists');
	Route::resource('/location', 'LocationController'); 
	Route::post('/location/hierarchy','LocationController@hierarchy');

	Route::model('datatable','\App\TaskList');
	Route::post('/datatable/lists','DatatableController@lists');
	Route::resource('/datatable', 'DatatableController'); 
	
	Route::model('announcement','\App\Announcement');
	Route::post('/announcement/lists','AnnouncementController@lists');
	Route::resource('/announcement', 'AnnouncementController'); 

	Route::model('task','\App\Task');
	Route::get('/task/autocomplete', 'TaskController@autocomplete');
	Route::post('/task/lists','TaskController@lists');
	Route::get('/task/completed','TaskController@completed');
	Route::post('/task/completed/lists','TaskController@completed_lists');
    Route::post('/task/fetch','TaskController@fetch');
	Route::post('/task/top-chart','TaskController@topChart');
	Route::post('/task/counts',array('as' => 'task.counts','uses' => 'TaskController@taskcount'));
	Route::resource('/task', 'TaskController'); 
	Route::post('/task-detail','TaskController@detail');
	Route::post('/task-description','TaskController@description');
	Route::get('/task-edit-description/{task_id}','TaskController@editdescription');
	Route::patch('/task-update-description/{task_id}',array('as' => 'task.updatedescription','uses' => 'TaskController@updatedescription'));
	Route::post('/task-starred','TaskController@starred');
	Route::post('/task-activity','TaskController@activity');
	Route::post('/task-time-activity','TaskController@timeActivity');
	Route::get('/task/timeedit/{id}',array('as' => 'task.timestore','uses' => 'TaskController@timeActivityEdit'));
	Route::patch('/task/timeupdate/{id}',array('as' => 'task.timeupdate','uses' => 'TaskController@timeActivityUpdate'));
	Route::post('/task-email-content','TaskController@emailContent');
	Route::get('/task-user-email/{task_id}/{user_id}','TaskController@userEmail');
	Route::post('/task-user-email/{task_id}/{user_id}',array('as' => 'task.user-email','uses' => 'TaskController@postUserEmail'));
	Route::post('/task-comment','TaskController@comment');
	Route::post('/task/{id}/progress',array('as' => 'task.progress','uses' => 'TaskController@progress'));
	Route::post('/task/{id}/status',array('as' => 'task.status','uses' => 'TaskController@status_progress'));
	Route::post('/task/{id}/billed',array('as' => 'task.billed','uses' => 'TaskController@billed_change'));
	Route::post('/task-billed','TaskController@billed');
	//Route::get('/task406/{user_id}','TaskController@destroyUserwise');
	
	Route::post('account-task-review/toggle-review', 'TaskController@toggleReview');
	Route::post('account-task-review/update-billed', 'TaskController@updateReviewBilled');
	
	Route::get('/manualentries',array('as' => 'task.manualentries','uses' => 'TaskController@manualTimeEntries'));
	Route::get('/manualentries/gettaskdiscription',array('as' => 'task.gettaskdiscription','uses' => 'TaskController@taskDiscription'));
	Route::post('/manualentries/store',array('as' => 'task.manualstore','uses' => 'TaskController@manualTimeEntriesStore'));
	Route::post('/manualentries/lists',array('as' => 'task.manuallist','uses' => 'TaskController@manualTimeEntriesList'));
	Route::delete('/manualentries/{id}',array('as' => 'manuallist.destroy', 'uses' => 'TaskController@manualTimeEntriesDestroy'));
	//Route::get('/pastmanualentry','TaskController@pastmanualentry');
	Route::post('/pastmanualentrystore',array('as' => 'task.pastmanualentrystore','uses' => 'TaskController@pastmanualentrystore'));
	//Route::get('/taxpastmanualentry','TaxTaskController@taxPastManualEntry');
	Route::get('/taxmanualentries',array('as' => 'task.taxmanualentries','uses' => 'TaxTaskController@manualTimeEntries'));
	Route::get('/taxmanualentries/gettaskdescription',array('as' => 'task.taxgettaskdescription','uses' => 'TaxTaskController@taskDescription'));
	Route::post('/taxmanualentries/store',array('as' => 'task.taxmanualstore','uses' => 'TaxTaskController@manualTimeEntriesStore'));
	Route::post('/taxmanualentries/lists',array('as' => 'task.taxmanuallist','uses' => 'TaxTaskController@manualTimeEntriesList'));
	Route::delete('/taxmanualentries/{id}',array('as' => 'manuallist.taxdestroy', 'uses' => 'TaxTaskController@manualTimeEntriesDestroy'));
	Route::post('/taxpastmanualentrystore',array('as' => 'taxtask.taxpastmanualentrystore','uses' => 'TaxTaskController@taxPastManualEntryStore'));

	Route::post('/task-start','TaskController@task_start');
	Route::post('/task-resume','TaskController@task_resume');
	Route::post('/task-pause','TaskController@task_pause');
	Route::post('/task-stop','TaskController@task_stop');
	Route::get('/taxtask-note/{id}','TaxTaskController@task_note');
	Route::get('/taxtask-note-home/{id}/{dept}', 'HomeController@task_note_home');
	Route::post('/task-rating-type','TaskController@ratingType');

	Route::post('/task/{id}/sub-task',array('as' => 'task.add-sub-task','uses' => 'SubTaskController@store'));
	Route::post('/sub-task/lists','SubTaskController@lists');
	Route::get('/sub-task/{id}/edit','SubTaskController@edit');
	Route::patch('/sub-task/{id}',array('as' => 'sub-task.update','uses' => 'SubTaskController@update'));
	Route::delete('/sub-task/{id}',array('as' => 'sub-task.destroy','uses' => 'SubTaskController@destroy'));

	Route::get('/task-rating/{task_id}/{user_id}','TaskController@rating');
	Route::post('/task-rating/lists','TaskController@listRating');
	Route::post('/task-rating/{task_id}/{user_id}',['as' => 'task.store-rating', 'uses' => 'TaskController@storeRating']);
	Route::post('/task-rating-destroy','TaskController@destroyTaskRating');

	Route::post('/sub-task-rating/lists','TaskController@listSubTaskRating');
	Route::get('/sub-task-rating/{task_id}/{user_id}/show','TaskController@showSubTaskRating');
	Route::get('/sub-task-rating/{task_id}/{user_id}','TaskController@subTaskRating');
	Route::post('/sub-task-rating-destroy','TaskController@destroySubTaskRating');

	Route::get('/user-task-rating','TaskController@userTaskRating');
	Route::post('/user-task-rating/lists','TaskController@userTaskRatingLists');

 //TODO:commnet 
	// Route::get('/user-task-rating-demo','TaskController@userTaskRatingDemo');     //demo
	// Route::post('/user-task-rating-demo/lists','TaskController@userTaskRatingListsDemo');   //demo

	// Route::get('/user-task-summary','TaskController@userTaskSummary');
	// Route::post('/user-task-summary/lists','TaskController@userTaskSummaryLists');
	
	// Route::get('/user-task-delay-summary','TaskController@userTaskDelaySummary');
	// Route::post('/user-task-delay-summary/lists','TaskController@userTaskDelaySummaryLists');
 //TODO:commnet 

  //NOTE: refactored
	Route::get('/user-task-delay-summary','AccountReportController@userTaskDelaySummary');
	Route::post('/user-task-delay-summary/lists','AccountReportController@userTaskDelaySummaryLists');

  Route::get('/task-summary','AccountReportController@monthlyTaskSummary');
	Route::post('/task-summary/lists','AccountReportController@monthlyTaskSummaryLists');


  Route::get('/client-summary','AccountReportController@clientSummary');
	Route::post('/client-summary/lists','AccountReportController@clientSummaryLists');


	Route::get('/user-task-summary','AccountReportController@userTaskSummary');
	Route::post('/user-task-summary/lists','AccountReportController@userTaskSummaryLists');


	Route::get('/user-task-rating','AccountReportController@userTaskRating');
	Route::post('/user-task-rating/lists','AccountReportController@userTaskRatingLists');


	Route::get('/emp-time-datewise','AccountReportController@emp_time_datewise');


	Route::get('/bill-unbill-report','AccountReportController@billUnbillReport');


	Route::get('/client-time-entry-report','AccountReportController@clientTimeEntryReport');


	Route::get('/user-training-task-summary','AccountReportController@userTrainingTaskSummary');
	Route::post('/user-training-task-summary/lists','AccountReportController@userTrainingTaskSummaryLists');


	Route::get('/acc-current-running-task','AccountReportController@accCurrentRunningTask');
	Route::post('/acc-current-running-task/lists','AccountReportController@accCurrentRunningTaskLists');


	Route::get('/acc-reviewer-status-task','AccountReportController@accReviewerStatusTask');
	Route::post('/acc-reviewer-status-task/lists','AccountReportController@accReviewerStatusTaskLists');

	Route::get('/compare-bill-unbill-report','AccountReportController@compareBillUnbillReport');


	Route::get('/client-time-entry-report-by-task','AccountReportController@clientTimeEntryReportByTask');  
  //NOTE: refactored-end
	
	Route::get('/client-task-summary','TaskController@clientTaskSummary');
	Route::post('/client-task-summary/lists','TaskController@clientTaskSummaryLists');
	
 //TODO:commnet 
	//    Route::get('/client-summary','TaskController@clientSummary');
	// Route::post('/client-summary/lists','TaskController@clientSummaryLists');
  
	//    Route::get('/task-summary','TaskController@monthlyTaskSummary');
	// Route::post('/task-summary/lists','TaskController@monthlyTaskSummaryLists');
 //TODO:commnet 

	Route::get('/task-summary-demo','TaskController@monthlyTaskSummaryDemo');       //demo
	Route::post('/task-summary-demo/lists','TaskController@monthlyTaskSummaryListsDemo'); //demo
//	Route::match(array('GET','POST'),'emp-time-datewise', 'TaskController@emp_time_datewise');

	// Route::get('/emp-time-datewise','TaskController@emp_time_datewise');
	Route::get('/emp-time-datewise-demo','TaskController@emp_time_datewise_demo');
//	Route::post('/emp-time-datewise/lists','TaskController@emp_time_datewiseLists');

	// Route::get('/bill-unbill-report','TaskController@billUnbillReport');

	// Route::get('/client-time-entry-report','TaskController@clientTimeEntryReport');
	Route::get('/client-time-entry-report-demo','TaskController@clientTimeEntryReportDemo');   // demo
	// Route::get('/client-time-entry-report-by-task','TaskController@clientTimeEntryReportByTask');  
	
	// Route::get('/compare-bill-unbill-report','TaskController@compareBillUnbillReport');
	Route::post('/task-note/{id}',array('uses' => 'TaskNoteController@store','as' => 'task-note.store'));

	Route::post('/task-comment/{id}',array('uses' => 'TaskCommentController@store','as' => 'task-comment.store'));
	Route::delete('/task-comment/{id}',array('uses' => 'TaskCommentController@destroy','as' => 'task-comment.destroy'));

	Route::post('/task-attachment/lists','TaskAttachmentController@lists');
	Route::post('/task-attachment/{id}',array('uses' => 'TaskAttachmentController@store','as' => 'task-attachment.store'));
	Route::delete('/task-attachment/{id}',array('uses' => 'TaskAttachmentController@destroy','as' => 'task-attachment.destroy'));
	Route::get('/task-attachment/download/{id}','TaskAttachmentController@download');
	
	Route::get('/employee-task-summary','TaskController@employeeTaskSummary');
	Route::post('/employee-task-summary/lists','TaskController@employeeTaskSummaryLists');
	
	// Route::get('/user-training-task-summary','TaskController@userTrainingTaskSummary');
	// Route::post('/user-training-task-summary/lists','TaskController@userTrainingTaskSummaryLists');
	
	//Route::get('/user-training-task-summary-demo','TaskController@userTrainingTaskSummaryDemo');
	//Route::post('/user-training-task-summary-demo/lists','TaskController@userTrainingTaskSummaryListsDemo');

	Route::post('/today-timeentry-total/{id}','TaskController@timeEntryTotal');
	

	// Client Feed-Back
	Route::model('client-feedback','\App\ClientFeedBack');
	Route::resource('/client-feedback', 'ClientFeedBackController'); 
	Route::post('/client-feedback/lists','ClientFeedBackController@lists');	
	
	// Client escalations
	Route::model('client-escalations','\App\ClientEscalations');
	Route::resource('/client-escalations', 'ClientEscalationsController'); 
	Route::post('/client-escalations/lists','ClientEscalationsController@lists');

	 //leave 
	Route::model('leave','\App\Task');
	Route::resource('/leave', 'LeaveController'); 
	Route::post('/leave/lists','LeaveController@lists');
	Route::get('/leave/support/{id}','LeaveController@deleteSupportLeave');
	Route::delete('/leave/tax/{id}',array('uses' => 'LeaveController@deleteTaxLeave','as' => 'taxleave.destroy'));
	//Route::get('/leave/tax/{id}','LeaveController@deleteTaxLeave');
	// skill category
	Route::post('/fetch-skill_designation','SkillCategoryController@fetchSkillDesignation');
	Route::post('/fetch-skill','SkillCategoryController@fetchSkill');
	Route::post('/fetch-employee-skill','SkillCategoryController@fetchEmployeeSkill');
	
	Route::model('skill-category','\App\SkillCategory');
	Route::resource('/skill-category', 'SkillCategoryController'); 
	Route::post('/skill-category/lists','SkillCategoryController@lists');	
	// skill 
	Route::model('skill','\App\Skill');
	Route::resource('/skill', 'SkillController'); 
	Route::post('/skill/lists','SkillController@lists');
	// skill matrix dashboard
	Route::model('skill-matrix-dashboard','\App\SkillMatrix');
	Route::resource('/skill-matrix-dashboard', 'SkillMatrixController'); 
	Route::post('/skill-matrix-dashboard/lists','SkillMatrixController@lists');	
	Route::post('/skill-matrix-dashboard/create','SkillMatrixController@create');
	Route::post('/skill-matrix-dashboard/deleteEmployeeSkill','SkillMatrixController@deleteEmployeeSkill');
	// skill employee
	Route::model('skill-employee','\App\SkillEmployee');
	Route::resource('/skill-employee', 'SkillEmployeeController'); 
	Route::post('/skill-employee/store','SkillController@store');
	//employee skill approve 
	Route::model('skill-approve','\App\SkillEmployee');
	Route::resource('/skill-approve', 'SkillApproveController'); 
	Route::post('/skill-approve/lists','SkillApproveController@lists');
	Route::post('/skill-approve/ApproveAll', 'SkillApproveController@ApproveAll');
	Route::post('/skill-approve/rejectAll', 'SkillApproveController@rejectAllSkill');
	
	//tax route
	Route::group(['middleware' => ['permission:dashboard']], function () {
		Route::get('/superdashboard', 'HomeController@dashboard');
		Route::post('/dashboard/fetch/{months_start}/{months_end}','HomeController@fetch');
		Route::post('/dashboard/clientfetch/{months_start}/{months_end}','HomeController@clientfetch');
		Route::post('/dashboard/taskfetch/{months_start}/{months_end}','HomeController@taskfetch');
		Route::post('/dashboard/tatfetch/{months_start}/{months_end}','HomeController@tatfetch');
		Route::post('/dashboard/onholdfetch/{months_start}/{months_end}','HomeController@onholdfetch');
		
	});
	Route::model('taxtask','\App\TaxTask');
	Route::post('/taxtask/lists','TaxTaskController@lists');
	Route::resource('/taxtask', 'TaxTaskController');

	Route::get('/tax-task/training','TaxTaskController@training');
	Route::post('/tax-task/training/lists','TaxTaskController@training_lists');
	Route::post('/tax-task/training', 'TaxTaskController@training_store')->name('taxtask.training.store');
	Route::PATCH('/tax-task/training/update/{id}', 'TaxTaskController@training_update')->name('taxtask.training.update');
	Route::get('/tax-task/training/{id}/training-edit', 'TaxTaskController@TrainingEdit');

	Route::post('/tax-task-starred','TaxTaskController@starred');
	Route::post('/tax-task-charged','TaxTaskController@charged');
	Route::post('/tax-task/fetch','TaxTaskController@fetch');
	Route::post('/tax-task/top-chart','TaxTaskController@topChart');
	Route::post('/tax-task-description','TaxTaskController@description');
	Route::post('/tax-task/{id}/progress',array('as' => 'taxtask.progress','uses' => 'TaxTaskController@progress'));
	Route::post('/tax-task-time-activity','TaxTaskController@timeActivity'); 
	Route::get('/tax-task/timeedit/{id}',array('as' => 'task.timestore','uses' => 'TaxTaskController@timeActivityEdit'));
	Route::patch('/tax-task/timeupdate/{id}',array('as' => 'tax-task.timeupdate','uses' => 'TaxTaskController@timeActivityUpdate'));
	Route::post('/tax-task/counts',array('as' => 'tax-task.counts','uses' => 'TaxTaskController@taskcount'));
	Route::post('/tax-task/{id}/status',array('as' => 'tax-task.status','uses' => 'TaxTaskController@status_progress'));
	Route::post('/tax-task-detail','TaxTaskController@detail');
	Route::get('/tax-task/alldelete',array('as' => 'tax-task.alldelete','uses' => 'ImportExcelController@deletealldata'));
	//support task
	Route::model('support-task','\App\SupportTask');
	Route::post('/support-task/lists','SupportTaxTaskController@lists');
	Route::resource('/support-task', 'SupportTaxTaskController'); 
	Route::post('/support-task-description','SupportTaxTaskController@description');
	Route::post('/support-task-time-activity','SupportTaxTaskController@timeActivity'); 
	Route::get('/support-task/timeedit/{id}',array('as' => 'task.timestore','uses' => 'SupportTaxTaskController@timeActivityEdit'));
	Route::patch('/support-task/timeupdate/{id}',array('as' => 'support-task.timeupdate','uses' => 'SupportTaxTaskController@timeActivityUpdate'));

	Route::model('support_task_list','\App\SupportTaskList'); 
	Route::post('/support-task-list/lists','SupportTaskListController@lists');
	Route::resource('/support-task-list', 'SupportTaskListController'); 
	
	// tax supporter
	Route::get('/employee-support-task-list','TaxSupporterTaskController@EmpoyeeSupportTasklists');
	Route::post('/tax-task/{id}/supporter-task',array('as' => 'tax-task.add-supporter-task','uses' => 'TaxSupporterTaskController@store'));
	Route::post('/tax-supporter-task/lists','TaxSupporterTaskController@lists');
	Route::delete('/tax-supporter-task/{id}',array('as' => 'tax-supporter-task.destroy','uses' => 'TaxSupporterTaskController@destroy'));
	
	// acc supporter

	Route::get('/acc-employee-support-task-list','SupporterTaskController@EmpoyeeSupportTasklists');
	Route::post('/task/{id}/supporter-task',array('as' => 'task.add-supporter-task','uses' => 'SupporterTaskController@store'));
	Route::post('/supporter-task/lists','SupporterTaskController@lists');
	Route::delete('/supporter-task/{id}',array('as' => 'supporter-task.destroy','uses' => 'SupporterTaskController@destroy'));
	
	//tax subtask
	Route::post('/tax-task/{id}/sub-task',array('as' => 'tax-task.add-sub-task','uses' => 'TaxSubTaskController@store'));
	Route::post('/tax-sub-task/lists','TaxSubTaskController@lists');
	Route::get('/tax-sub-task/{id}/edit','TaxSubTaskController@edit');
	Route::patch('/tax-sub-task/{id}',array('as' => 'tax-sub-task.update','uses' => 'TaxSubTaskController@update'));
	Route::delete('/tax-sub-task/{id}',array('as' => 'tax-sub-task.destroy','uses' => 'TaxSubTaskController@destroy'));

    Route::post('/taxtask-start','TaxTaskController@task_start');
	Route::post('/taxtask-resume','TaxTaskController@task_resume');
	Route::post('/taxtask-pause','TaxTaskController@task_pause');
	Route::post('/taxtask-stop','TaxTaskController@task_stop');
	
	//tax task comment
	Route::post('/tax-task-comment','TaxTaskController@comment');
	Route::post('/tax-task-comment/{id}',array('uses' => 'TaxTaskCommentController@store','as' => 'tax-task-comment.store'));
	Route::delete('/tax-task-comment/{id}',array('uses' => 'TaxTaskCommentController@destroy','as' => 'tax-task-comment.destroy'));

	//tax task note
	Route::post('/tax-task-note/{id}',array('uses' => 'TaxTaskNoteController@store','as' => 'tax-task-note.store'));

	//tax task attachment
	Route::post('/tax-task-attachment/lists','TaxTaskAttachmentController@lists');
	Route::post('/tax-task-attachment/{id}',array('uses' => 'TaxTaskAttachmentController@store','as' => 'tax-task-attachment.store'));
	Route::delete('/tax-task-attachment/{id}',array('uses' => 'TaxTaskAttachmentController@destroy','as' => 'tax-task-attachment.destroy'));
	Route::get('/tax-task-attachment/download/{id}','TaxTaskAttachmentController@download');
	
	//tax task activity
	Route::post('/tax-task-activity','TaxTaskController@activity');

	//tax task rating
	Route::get('/tax-task-rating/{task_id}/{user_id}/{type}','TaxTaskController@rating');
	Route::post('/tax-task-rating/lists','TaxTaskController@listRating');
	Route::post('/tax-task-rating/{task_id}/{user_id}/{type}',['as' => 'tax-task.store-rating', 'uses' => 'TaxTaskController@storeRating']);
	Route::post('/tax-task-rating-destroy','TaxTaskController@destroyTaskRating');
	Route::post('/tax-task-rating-type','TaxTaskController@ratingType');

	//tax subtask rating
	Route::post('/tax-sub-task-rating/lists','TaxTaskController@listSubTaskRating');
	Route::get('/tax-sub-task-rating/{task_id}/{user_id}/show','TaxTaskController@showSubTaskRating');
	Route::get('/tax-sub-task-rating/{task_id}/{user_id}','TaxTaskController@subTaskRating');
	Route::post('/tax-sub-task-rating-destroy','TaxTaskController@destroySubTaskRating');

	//tax task reports
	Route::get('/workflow','ReportController@workFlow');
	//Route::get('/workflow-demo','ReportController@workFlowDemo');  //demo

	Route::post('/workflow/lists','ReportController@workFlowLists');
	Route::get('//userTaskFetch/{status}/{user_id}','ReportController@userTaskFetch');
	
	Route::get('/tax-user-task-rating','ReportController@userTaskRating');
	Route::post('/tax-user-task-rating/lists','ReportController@userTaskRatingLists');
	
	Route::get('/tax-task-rating-report','ReportController@TaskRating');
	Route::post('/tax-task-rating-report/lists','ReportController@TaskRatingLists');
	
	//Route::get('/tax-task-rating-report-demo','ReportController@TaskRatingDemo');                //demo
	//Route::post('/tax-task-rating-report-demo/lists','ReportController@TaskRatingListsDemo');

	Route::get('/tax-user-task-summary','ReportController@userTaskSummary');
	Route::post('/tax-user-task-summary/lists','ReportController@userTaskSummaryLists');
	Route::get('/tax-user-task-delay-summary','ReportController@userTaskDelaySummary');
	Route::post('/tax-user-task-delay-summary/lists','ReportController@userTaskDelaySummaryLists');
	Route::get('/tax-client-task-summary','ReportController@clientTaskSummary');
	Route::post('/tax-client-task-summary/lists','ReportController@clientTaskSummaryLists');
    Route::get('/tax-task-summary','ReportController@monthlyTaskSummary');
	Route::post('/tax-task-summary/lists','ReportController@monthlyTaskSummaryLists');

	//Route::get('/tax-task-summary-demo','ReportController@monthlyTaskSummaryDemo');
	//Route::post('/tax-task-summary-demo/lists','ReportController@monthlyTaskSummaryListsDemo');
	
	Route::get('/tax-task-territory-head-summary','ReportController@territoryHeadTaskSummary');
	Route::post('/tax-task-territory-head-summary/lists','ReportController@territoryHeadTaskSummaryLists');

	//Route::get('/tax-task-territory-head-summary-demo','ReportController@territoryHeadTaskSummaryDemo');    //demo
	//Route::post('/tax-task-territory-head-summary-demo/lists','ReportController@territoryHeadTaskSummaryListsDemo'); //demo

	Route::post('/manager/fetch/{id}','ReportController@fetchManager');
	Route::get('/tax-client-time-entry-report','ReportController@clientTimeEntryReport');
	Route::get('/tax-client-time-entry-report-demo','ReportController@clientTimeEntryReportDemo');  //demo
	Route::get('/tax-employee-task-summary','ReportController@employeeTaskSummary');
	Route::post('/tax-employee-task-summary/lists','ReportController@employeeTaskSummaryLists');
	Route::get('/all-taxtask-summary','ReportController@allTaxtaskSummary');
	Route::post('/all-taxtask-summary/lists','ReportController@allTaxtaskSummaryLists');

	//Route::get('/all-taxtask-summary-demo','ReportController@allTaxtaskSummaryDemo');
	//Route::post('/all-taxtask-summary-demo/lists','ReportController@allTaxtaskSummaryListsDemo');
	//Route::get('/control-sheet','ReportController@controlSheet');
	
	
	Route::model('control-sheet','\App\ControlSheet');
	Route::post('/control-sheet/lists','controlSheetController@lists');
	Route::resource('/control-sheet', 'controlSheetController');

	Route::post('/tax-today-timeentry-total/{id}','ReportController@timeEntryTotal');
	Route::get('/users/{id}','ReportController@loadTaskFromUserRating');
    // today time entry both tax-account
	Route::get('/employee-today-time-entry','ReportController@employeeTodayTimeEntry');
    
    // account task check list
	Route::model('acc_task_checklist','\App\TaskChecklist');
    Route::post('/acc-task-checklist/lists','TaskChecklistController@lists');
    Route::resource('/acc-task-checklist', 'TaskChecklistController');
 
    Route::post('/acc-task-checklists','TaskChecklistController@taskchecklists');
    Route::patch('/acc-task-edit-checklists/{task_id}',array('as' => 'acc-task.editchecklists','uses' => 'TaskChecklistController@editchecklists'));
    
	//tax task check list
	Route::model('task_checklist','\App\TaxTaskChecklist');
    Route::post('/task-checklist/lists','TaxTaskChecklistController@lists');
    Route::resource('/task-checklist', 'TaxTaskChecklistController');
 
    Route::post('/task-checklists','TaxTaskChecklistController@taskchecklists');
    Route::patch('/task-edit-checklists/{task_id}',array('as' => 'task.editchecklists','uses' => 'TaxTaskChecklistController@editchecklists'));
    
    //tax-task-edit-description

	Route::get('/tax-task-edit-description/{task_id}','TaxTaskController@editdescription');
    Route::patch('/tax-task-update-description/{task_id}',array('as' => 'tax-task.updatedescription','uses' => 'TaxTaskController@updatedescription'));
    
    //tax second reviewer delete
	Route::get('/tax-task-delete-second-reviewer/{task_id}/{user_id}','TaxTaskController@deleteSecondReviewer');
	
	//current running task
	// Route::get('/acc-current-running-task','TaskController@accCurrentRunningTask');
	// Route::post('/acc-current-running-task/lists','TaskController@accCurrentRunningTaskLists');
	Route::get('/tax-current-running-task','TaxTaskController@taxCurrentRunningTask');
	Route::post('/tax-current-running-task/lists','TaxTaskController@taxCurrentRunningTaskLists');

	//task reviewe report

	// Route::get('/acc-reviewer-status-task','TaskController@accReviewerStatusTask');
	// Route::post('/acc-reviewer-status-task/lists','TaskController@accReviewerStatusTaskLists');
	
	Route::post('/task-recurring/lists','TaskRecurringController@lists');
	Route::get('/task-recurring','TaskRecurringController@index');
	Route::post('/task-recurring/active','TaskRecurringController@active');
});
