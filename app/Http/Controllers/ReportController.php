<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaxTaskRequest;
use App\TaxTask;
use App\TaxTaskStatus;
use App\TaxTimeEntries;
use App\TaxTimeEntriesTransactions;
use App\Task;
use App\TaskStatus;
use App\TimeEntries;
use App\ClientProfile;
use Entrust;
use Validator;
use Carbon\Carbon;
use DB;

Class ReportController extends Controller{
    use BasicController;

    protected $form = 'task-form';

    public function userTaskRating(){

        $data = array(
        		trans('messages.user'),
        		'Employee Code',
        		trans('messages.total').' '.trans('messages.task'),
        		trans('messages.complete').' '.trans('messages.task'),
        		trans('messages.overdue').' '.trans('messages.task'),
        		'Rated '.trans('messages.task').' as a Documenter',
				trans('messages.rating'),
        		'Rated '.trans('messages.task').' as a Preparer',
        		trans('messages.rating'),
        		'Rated '.trans('messages.task').' as a Reviewer',
        		trans('messages.rating')
        		);

        $menu = 'taxreport,user_tax_task_rating';
        $table_data['tax-user-task-rating-table'] = array(
			'source' => 'tax-user-task-rating',
			'title' => 'User Task Rating',
			'id' => 'tax-user-task-rating-table',
			'form' => 'tax-user-task-rating-form',
			'data' => $data
		);

        $designations = \App\Designation::whereIn('id',getDesignation(\Auth::user()))->get()->pluck('full_designation','id')->all();
        $locations = \App\Location::all()->pluck('name','id')->all();
		$assets = ['datatable'];

		return view('taxreports.user_task_rating',compact('table_data','menu','assets','designations','locations'));
	}

	
		
	public function userTaskRatingLists(Request $request){

        $rows=array();

        $query = \DB::table("view_user_task_ratings");

        if($request->has('designation_id'))
            $query->whereIn('designation_id',$request->input('designation_id'));
		if($request->has('location_id'))  
		    $query->whereIn('location_id',$request->input('location_id'));

        $users = $query->get();

		foreach($users as $user){
    			$rows[] = array(
    				$user->user_full_name.' ('.$user->designation.')',
    				$user->employee_code,
    				$user->total_tasks?$user->total_tasks:0,
    				$user->completed_task,
    				$user->overdue_task,
    				$user->documenter_task_count?$user->documenter_task_count:0,
					$user->average_documenter_rating?$user->average_documenter_rating:0,
					$user->preparer_task_count?$user->preparer_task_count:0,
    				$user->average_preparer_rating?$user->average_preparer_rating:0,
    				$user->reviewer_task_count?$user->reviewer_task_count:0,
    				$user->average_reviewer_rating?$user->average_reviewer_rating:0
    			);
		}
        $list['aaData'] = $rows;
        return json_encode($list);
	}
	
	
	public function TaskRating_old(){

        $data = array(
					trans('messages.option'),
					trans('messages.client'),
					trans('messages.sub').' '.trans('messages.client'),
					trans('messages.status'),
					trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
					trans('messages.complete').' '.trans('messages.date'),
					'Documenter '.trans('messages.user'),
					'Documenter Rating',
					'Documenter Rating Comment',
	        		trans('messages.preparer').' '.trans('messages.user'),
					trans('messages.preparer').' Rating',
					trans('messages.preparer').' Rating Comment',
					trans('messages.reviewer').' '.trans('messages.user'),
					trans('messages.reviewer').' Rating',
					trans('messages.reviewer').' Rating Comment',
					'Second '.trans('messages.reviewer').' '.trans('messages.user'),
					'Description /Memo.',
        		);

        $menu = 'taxreport,task_rating';
        $table_data['tax-task-rating-table'] = array(
			'source' => 'tax-task-rating-report',
			'title' => 'Task Rating',
			'id' => 'tax-task-rating-table',
			'form' => 'tax-task-rating-form',
			'data' => $data
		);

        $designations = \App\Designation::whereIn('id',getDesignation(\Auth::user()))->get()->pluck('full_designation','id')->all();
        $locations = \App\Location::all()->pluck('name','id')->all();
		$assets = ['datatable'];

		$managers = \App\Profile::all()->pluck('full_name', 'id')->whereIn('designation_id', [1])->all(); 

		$territoryheadIds=getTerritoryHeadUserIds();
		$query_territory_head = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[2,3]); });
		$query_territory_head->whereIn('id',$territoryheadIds);
		$territory_head= $query_territory_head->get()->pluck('FullName','id')->all();
		
		$clients =getTaxClient();
	
		return view('taxreports.task_rating',compact('table_data','menu','assets','designations','locations','managers','territory_head','clients'));
	}

	public function TaskRatingLists_old(Request $request){
		$rows=array();
		//$allowTasks = $this->fetchTaskTax();
		$queryTask = DB::table('view_tax_task_rating');

		if($request->has('complete_date_start') && $request->has('complete_date_end'))
		$queryTask->whereBetween('complete_date',[convertDate($request->input('complete_date_start')),convertDate($request->input('complete_date_end'))]);
	
		if($request->has('territory_head') && $request->has('manager'))
		{
			$queryTask->where('territory_head_id',$request->input('territory_head') );
		    $queryTask->whereIn('manager_id',$request->input('manager') );
		}
		

		if($request->has('territory_head'))
		{
			$queryTask->where('territory_head_id',$request->input('territory_head') );
		}
		

		if($request->has('client_id'))
		{
			$queryTask->whereIn('client_id',$request->input('client_id') );
		}
		

		$tasks = $queryTask->get();
		
		
		foreach($tasks as $task){
		
			$status = '<span class="label" style="background:'.$task->status_color.'">'.$task->status_name.'</span>';
			
			$row = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				'</div>',
				$task->client_full_name.' ('.$task->client_company_name.')',
				($task->subclient_name)?$task->subclient_name:'',
				$status,
				$task->category_name,
				showDate($task->complete_date),
				$task->documenter_user_name,
				round($task->document_rating,2),
				$task->document_comment,
				$task->preparer_user_name,
				round($task->preparer_rating,2),
				$task->preparer_comment,
				$task->reviewer_user_name	,
				round($task->reviewer_rating,2),
				$task->reviewer_comment,
				$task->sec_reviewer_user_name	,
				$task->description
				);
				$rows[] = $row;
		}
		$list['aaData'] = $rows;
        return json_encode($list);
	}
	public function TaskRating(){

        $data = array(
					trans('messages.option'),
					trans('messages.client'),
					trans('messages.sub').' '.trans('messages.client'),
					trans('messages.status'),
					trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
					trans('messages.complete').' '.trans('messages.date'),
					'Documenter '.trans('messages.user'),
					'Documenter Rating',
					'Documenter Rating Comment',
	        		trans('messages.preparer').' '.trans('messages.user'),
					trans('messages.preparer').' Rating',
					trans('messages.preparer').' Rating Comment',
					trans('messages.reviewer').' '.trans('messages.user'),
					trans('messages.reviewer').' Rating',
					trans('messages.reviewer').' Rating Comment',
					'Second '.trans('messages.reviewer').' '.trans('messages.user'),
					'Description /Memo.',
        		);

        $menu = 'taxreport,task_rating';
        $table_data['tax-task-rating-table'] = array(
			'source' => 'tax-task-rating-report',
			'title' => 'Task Rating',
			'id' => 'tax-task-rating-table',
			'form' => 'tax-task-rating-form',
			'data' => $data
		);

        $designations = \App\Designation::whereIn('id',getDesignation(\Auth::user()))->get()->pluck('full_designation','id')->all();
        $locations = \App\Location::all()->pluck('name','id')->all();
		$assets = ['datatable'];

		$managers = \App\Profile::all()->pluck('full_name', 'id')->whereIn('designation_id', [1])->all(); 

		$territoryheadIds=getTerritoryHeadUserIds();
		$query_territory_head = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[2,3]); });
		$query_territory_head->whereIn('id',$territoryheadIds);
		$territory_head= $query_territory_head->get()->pluck('FullName','id')->all();
		
		$clients =getTaxClient();
	
		return view('taxreports.task_rating',compact('table_data','menu','assets','designations','locations','managers','territory_head','clients'));
	}

	public function TaskRatingLists(Request $request){

        $rows=array();
		//$allowTasks = $this->fetchTaskTax();
		$queryTask = DB::table('view_tax_task_rating');

		if($request->has('complete_date_start') && $request->has('complete_date_end'))
		$queryTask->whereBetween('complete_date',[convertDate($request->input('complete_date_start')),convertDate($request->input('complete_date_end'))]);
	
		if($request->has('territory_head') && $request->has('manager'))
		{
			$queryTask->where('territory_head_id',$request->input('territory_head') );
		    $queryTask->whereIn('manager_id',$request->input('manager') );
		}
		

		if($request->has('territory_head'))
		{
			$queryTask->where('territory_head_id',$request->input('territory_head') );
		}
		

		if($request->has('client_id'))
		{
			$queryTask->whereIn('client_id',$request->input('client_id') );
		}
		

		$tasks = $queryTask->get();
		
		
		foreach($tasks as $task){
		
			$status = '<span class="label" style="background:'.$task->status_color.'">'.$task->status_name.'</span>';
			
			$row = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				'</div>',
				$task->client_full_name.' ('.$task->client_company_name.')',
				($task->subclient_name)?$task->subclient_name:'',
				$status,
				$task->category_name,
				showDate($task->complete_date),
				$task->documenter_user_name,
				round($task->document_rating,2),
				$task->document_comment,
				$task->preparer_user_name,
				round($task->preparer_rating,2),
				$task->preparer_comment,
				$task->reviewer_user_name	,
				round($task->reviewer_rating,2),
				$task->reviewer_comment,
				$task->sec_reviewer_user_name	,
				$task->description
				);
				$rows[] = $row;
		}
		$list['aaData'] = $rows;
        return json_encode($list);
	}
	public function workFlow_demo(Request $request){
					
		$year =\App\TaxTask::select(DB::raw('YEAR(receive_date) as year'))
		->groupBy(DB::raw('YEAR(receive_date)'))
		->orderBy(DB::raw('YEAR(receive_date)'), 'desc')
		->get()->pluck('year')->all();

		$manager_ids = \App\ClientProfile::groupBy('manager_id')->get()->pluck('manager_id')->all();

		$managers = \App\User::with('profile')->whereHas('profile',function($qry)use($manager_ids){
            $qry->whereIn('user_id',$manager_ids);
			$qry->whereIn('user_access_type',[2,3]);
        })->get()->pluck('full_name','id')->all();

		$locations = \App\Location::all()->pluck('name','id')->all();
		
		if($request->has('active'))
		{
			$active=$request->input('active');
		}
		else
		{
			$active='preparer_active';
		}

		$prepare_manager=$request->input('prepare_manager');
		$prepare_year=$request->input('year');
		$location_id=$request->input('location_id');
		$status=$request->input('status');
	//	$query = DB::table('tax_task_user')->select('user_id', 'task_id');

			 $query = DB::table('view_preparer_workflow'); 
			if($request->has('prepare_manager') && $request->input('prepare_manager') !='')
			{
				    
					$users_1=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$request->input('prepare_manager'))->pluck('user_id','id')->all();
					
					$user_lists = \App\Profile::whereIn('user_id',$users_1)->whereNotIn('user_access_type',['4','5'])->pluck('user_id')->all();
					
					$query->whereIn('user_id', $user_lists);
			}
			if($request->has('location_id') && $request->input('location_id') >0)
			{
				 
				$query->whereIn('location_id',$request->input('location_id'));
			}	
			if($request->has('status') && $request->input('status') !='')
			{
				 
				$query->whereIn('status',$request->input('status'));
			}
			if($request->has('year') && $request->input('year') !='')
			{	
					// Get the current year
					$currentYear = $request->input('reviewer_year');
					// First date of the year
					$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();
					// Last date of the year
					$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();
		
					$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
					$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31
			    $query->whereBetween('receive_date', [$start_date, $end_date]);
			}

			$preparerUsers = $query->get()->toArray();

			$preparerss=array();
			foreach ($preparerUsers as $user) {
		
				$preparers =array(
					   'user_id'=>$user->user_id,
					   'name'=> $user->name,  
					   'not_started'=>$user->not_started, 
					   'ready_to_be_prepared'=>$user->ready_to_be_prepared,
					   'in_preparation'=>$user->in_preparation,
					   'on_hold'=>$user->on_hold,	
					   'total'=>$user->total
				);
				$preparerss[] = $preparers;									
			}
		
			// preparer user count end

			// Fetch Reviewer user IDs with their task IDs
		
			$reviewer_manager=$request->input('reviewer_manager');
			$reviewer_year=$request->input('reviewer_year');
			$location_id_review=$request->input('location_id_review');
			$status_review=$request->input('status_review');
			
			$query = DB::table('view_reviewer_workflow'); 

				if($request->has('reviewer_manager') && $request->input('reviewer_manager') !='')
				{
					$users_1=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$request->input('reviewer_manager'))->pluck('user_id','id')->all();
					$user_lists = \App\Profile::whereIn('user_id',$users_1)->whereNotIn('user_access_type',['4','5'])->pluck('user_id')->all();		
					$query->whereIn('user_id', $user_lists);	
				}
				if($request->has('location_id_review') && $request->input('location_id_review') >0)
				{
					$query->whereIn('location_id',$request->input('location_id_review'));
				}	
				if($request->has('status_review') && $request->input('status_review') !='')
				{
					$query->whereIn('status',$request->input('status_review'));
				}	
				if($request->has('reviewer_year') && $request->input('reviewer_year') !='')
				{
						// Get the current year
					$currentYear = $request->input('reviewer_year');
					// First date of the year
					$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();
					// Last date of the year
					$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();
		
					$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
					$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31

					$query->whereBetween('receive_date',[$start_date,$end_date]);
				}
				$reviewerUsers = $query->get()->toArray();

		
		$reviewers=array();
		foreach ($reviewerUsers as $user) {
			
			
			$reviewerss =array(
				   'user_id'=>$user->user_id,
				   'name'=> $user->name, 
				   'review_comment' => $user->review_comment,
				   'ready_for_review'=>$user->ready_for_review, 
				   'in_review'=>$user->in_review,
				   'total'=>$user->total,
			);
			$reviewers[] = $reviewerss;									
		}
		return view('taxreports.workflow',compact('preparerss','reviewers','territory_head','managers','year','prepare_manager','prepare_year','reviewer_manager','reviewer_year','active','locations','location_id_review','status_review','location_id','status'));
	}
	public function workFlow(Request $request){
					
		$year =\App\TaxTask::select(DB::raw('YEAR(receive_date) as year'))
		->groupBy(DB::raw('YEAR(receive_date)'))
		->orderBy(DB::raw('YEAR(receive_date)'), 'desc')
		->get()->pluck('year')->all();

		$manager_ids = \App\ClientProfile::groupBy('manager_id')->get()->pluck('manager_id')->all();

		$managers = \App\User::with('profile')->whereHas('profile',function($qry)use($manager_ids){
            $qry->whereIn('user_id',$manager_ids);
			$qry->whereIn('user_access_type',[2,3]);
        })->get()->pluck('full_name','id')->all();

		$locations = \App\Location::all()->pluck('name','id')->all();
		
		if($request->has('active'))
		{
			$active=$request->input('active');
		}
		else
		{
			$active='preparer_active';
		}

		$prepare_manager=$request->input('prepare_manager');
		$prepare_year=$request->input('year');
		$location_id=$request->input('location_id');
		$status=$request->input('status');
	//	$query = DB::table('tax_task_user')->select('user_id', 'task_id');

		

			 $query = DB::table('tax_task_user')
			->join('users', 'tax_task_user.user_id', '=', 'users.id')
			->join('profiles', 'users.id', '=', 'profiles.user_id')
			->select('tax_task_user.user_id', 'tax_task_user.task_id'); 
			if($request->has('prepare_manager') && $request->input('prepare_manager') !='')
			{
				    
				$users_1=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$request->input('prepare_manager'))->pluck('user_id','id')->all();
					
				$user_lists = \App\Profile::whereIn('user_id',$users_1)->whereNotIn('user_access_type',['4','5'])->pluck('user_id')->all();
					
				$query->whereIn('tax_task_user.user_id', $user_lists);
			}
			if($request->has('location_id') && $request->input('location_id') >0)
			{
				 
				$query->whereIn('profiles.location_id',$request->input('location_id'));
			}	
			if($request->has('status') && $request->input('status') !='')
			{
				 
				$query->whereIn('users.status',$request->input('status'));
			}	
			
			$preparerUsers = $query->get()
			->groupBy('user_id')
			->map(function ($tasks) {
				return $tasks->pluck('task_id')->toArray();
			})
			->toArray();
			


			// Fetch preparer user IDs with their task IDs
			
			
			// Get unique user IDs from both preparer and reviewer lists
			$allUserIds = array_keys($preparerUsers);
			$rows = [];
			$preparerss=array();
			foreach ($allUserIds as $userId) {
				$roles = [];
				$taskIds = [];
				// Check if user exists in preparer list
				if (isset($preparerUsers[$userId])) {
					$roles[] = 'Preparer';
					$taskIds = array_merge($taskIds, $preparerUsers[$userId]);
				}			
				// Remove duplicate task IDs
				$taskIds = array_unique($taskIds);
				
				$username = \App\Profile::where('user_id',$userId)->first();

				if($request->has('year') && $request->input('year') !='')
				{
					// Get the current year
					$currentYear = $request->input('year');
					// First date of the year
					$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();
					// Last date of the year
					$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();
		
					$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
					$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31
		
					//$not_started =  \App\TaxTask::where('task_status_id',1)->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->whereBetween('receive_date',[$start_date,$end_date])->whereIn('id',$taskIds)->get()->count();
					//$ready_to_be_prepared = \App\TaxTask::where('task_status_id',2)->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->whereBetween('receive_date',[$start_date,$end_date])->whereIn('id',$taskIds)->get()->count();
					//$in_preparation =  \App\TaxTask::where('task_status_id',3)->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->whereBetween('receive_date',[$start_date,$end_date])->whereIn('id',$taskIds)->get()->count();
					//$on_hold =  \App\TaxTask::where('task_status_id',4)->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->whereBetween('receive_date',[$start_date,$end_date])->whereIn('id',$taskIds)->get()->count();
					$not_started = \App\TaxTask::where('task_status_id', 1)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$ready_to_be_prepared = \App\TaxTask::where('task_status_id', 2)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$in_preparation = \App\TaxTask::where('task_status_id', 3)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$on_hold = \App\TaxTask::where('task_status_id', 4)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
					
				}
				else
				{
					$not_started = \App\TaxTask::where('task_status_id', 1)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$ready_to_be_prepared = \App\TaxTask::where('task_status_id', 2)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$in_preparation = \App\TaxTask::where('task_status_id', 3)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$on_hold = \App\TaxTask::where('task_status_id', 4)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
				}
				
				$preparers =array(
					   'user_id'=>$userId,
					   'name'=> $username->first_name.' '.$username->last_name,  
					   'not_started'=>$not_started, 
					   'ready_to_be_prepared'=>$ready_to_be_prepared,
					   'in_preparation'=>$in_preparation,
					   'on_hold'=>$on_hold,	
					   'total'=>$not_started + $ready_to_be_prepared + $in_preparation + $on_hold,
				);
				$preparerss[] = $preparers;									
			}
			
			// preparer user count end

			// Fetch Reviewer user IDs with their task IDs
		
			    $reviewer_manager=$request->input('reviewer_manager');
				$reviewer_year=$request->input('reviewer_year');
				$location_id_review=$request->input('location_id_review');
				$status_review=$request->input('status_review');
				$query = DB::table('tax_task_user_review')->select('user_id', 'task_id')
				->join('users', 'tax_task_user_review.user_id', '=', 'users.id')
				->join('profiles', 'users.id', '=', 'profiles.user_id')
				->select('tax_task_user_review.user_id', 'tax_task_user_review.task_id'); 

					if($request->has('reviewer_manager') && $request->input('reviewer_manager') !='')
					{
						$users_1=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$request->input('reviewer_manager'))->pluck('user_id','id')->all();
						$user_lists = \App\Profile::whereIn('user_id',$users_1)->whereNotIn('user_access_type',['4','5'])->pluck('user_id')->all();		
						$query->whereIn('tax_task_user_review.user_id', $user_lists);	
					}
					if($request->has('location_id_review') && $request->input('location_id_review') >0)
					{
						$query->whereIn('profiles.location_id',$request->input('location_id_review'));
					}	
					if($request->has('status_review') && $request->input('status_review') !='')
					{
						$query->whereIn('users.status',$request->input('status_review'));
					}	
					$reviewerUsers = $query->get()
					->groupBy('user_id')
					->map(function ($tasks) {
						return $tasks->pluck('task_id')->toArray();
					})
					->toArray();

			// Get unique user IDs from both preparer and reviewer lists
			$allUserIds = array_keys($reviewerUsers);
			$rows = [];
			$reviewers=array();
			foreach ($allUserIds as $userId) {
				$roles = [];
				$taskIds = [];
				// Check if user exists in reviewer list
				if (isset($reviewerUsers[$userId])) {
					$roles[] = 'Reviewer';
					$taskIds = array_merge($taskIds, $reviewerUsers[$userId]);
					
					$commentCounts = DB::table('tax_task_user_review')
					->where('comment','!=','')
					->where('user_id', $userId)
					->get()->count();
				}	
				// Remove duplicate task IDs
				$taskIds = array_unique($taskIds);
				
				$username = \App\Profile::where('user_id',$userId)->first();

				if($request->has('reviewer_year') && $request->input('reviewer_year') !='')
				{
					// Get the current year
					$currentYear = $request->input('reviewer_year');
					// First date of the year
					$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();
					// Last date of the year
					$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();
		
					$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
					$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31
					
					//$ready_for_review =  \App\TaxTask::where('task_status_id',5)->whereIn('id',$taskIds)->whereBetween('receive_date',[$start_date,$end_date])->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->get()->count();
				    //$in_review =  \App\TaxTask::where('task_status_id',6)->whereIn('id',$taskIds)->whereBetween('receive_date',[$start_date,$end_date])->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->get()->count();
					//$commentCounts =  \App\TaxTask::where('task_status_id',9)->whereIn('id',$taskIds)->whereBetween('receive_date',[$start_date,$end_date])->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->get()->count();	
					$not_started = \App\TaxTask::where('task_status_id', 1)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
					
					$ready_to_be_prepared = \App\TaxTask::where('task_status_id', 2)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$in_preparation = \App\TaxTask::where('task_status_id', 3)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$on_hold = \App\TaxTask::where('task_status_id', 4)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$ready_for_review = \App\TaxTask::where('task_status_id', 5)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
					$in_review = \App\TaxTask::where('task_status_id', 6)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
					$commentCounts = \App\TaxTask::where('task_status_id', 9)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereBetween('receive_date', [$start_date, $end_date])
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
				}
				else
				{
					//$ready_for_review =  \App\TaxTask::where('task_status_id',5)->whereIn('id',$taskIds)->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->get()->count();
					//$in_review =  \App\TaxTask::where('task_status_id',6)->whereIn('id',$taskIds)->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->get()->count();	
					//$commentCounts =  \App\TaxTask::where('task_status_id',9)->whereIn('id',$taskIds)->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->get()->count();	
					$not_started = \App\TaxTask::where('task_status_id', 1)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$ready_to_be_prepared = \App\TaxTask::where('task_status_id', 2)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$in_preparation = \App\TaxTask::where('task_status_id', 3)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$on_hold = \App\TaxTask::where('task_status_id', 4)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();

					$ready_for_review = \App\TaxTask::where('task_status_id', 5)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
					$in_review = \App\TaxTask::where('task_status_id', 6)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
					$commentCounts = \App\TaxTask::where('task_status_id', 9)
					->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
					->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
					->whereIn('id', $taskIds)
					->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
						
					})
					->count();
				}
				
				$total =  $not_started+$ready_to_be_prepared+$in_preparation+$on_hold+$ready_for_review + $in_review;
				$reviewerss =array(
					   'user_id'=>$userId,
					   'name'=> $username->first_name.' '.$username->last_name, 
					   'not_started'=>$not_started, 
					   'ready_to_be_prepared'=>$ready_to_be_prepared,
					   'in_preparation'=>$in_preparation,
					   'on_hold'=>$on_hold,	
					   'review_comment' => $commentCounts,
					   'ready_for_review'=>$ready_for_review, 
					   'in_review'=>$in_review,
					   'total'=>$total,
				);
				$reviewers[] = $reviewerss;									
			}
		return view('taxreports.workflow',compact('preparerss','reviewers','territory_head','managers','year','prepare_manager','prepare_year','reviewer_manager','reviewer_year','active','locations','location_id_review','status_review','location_id','status'));
	}
	function userTaskFetch($status,$user_id){
		/*if($status==1 || $status==2 || $status==3 ||$status==4)
		{
			$task_id = DB::table('tax_task_user')->where('user_id', $user_id)->pluck('task_id')->all();
		}
		elseif($status==5 ||$status==6|| $status==9)
		{
			
			$task_id = DB::table('tax_task_user_review')->where('user_id', $user_id)->pluck('task_id')->all();
			
		}*/
		$task_id = DB::table('view_taxtasks')->where('preparer_id', $user_id)->Orwhere('reviewer_id', $user_id)->pluck('id')->all();
		
		$queryTask = DB::table('tax_tasks AS t')->select(DB::raw('t.*, ts.color, ts.name as statusname, tp.name as priorityname, tp.name as priorityname, tc.name as categoryname, cp.first_name as personfname, cp.last_name as personlname, cp.title as companyname, sc.name as subclient'));
		$queryTask->join('tax_task_status as ts', 't.task_status_id', '=', 'ts.id');
		$queryTask->join('task_priorities as tp', 't.task_priority_id', '=', 'tp.id');
		$queryTask->join('tax_task_categories as tc', 't.task_category_id', '=', 'tc.id');
		$queryTask->join('client_users as cu', 't.client_id', '=', 'cu.id');
		$queryTask->join('client_subclients as sc', 't.subclient_id', '=', 'sc.id');
		$queryTask->join('client_profiles as cp', 'cu.id', '=', 'cp.client_user_id');
		$queryTask->whereNotIn('t.client_id',config('config.unison_tax_practice_client_id'));
		$queryTask->whereNotIn('t.subclient_id',config('config.unison_tax_practice_sub_client_id'));
		$queryTask->whereNotIn('sc.name',config('config.unison_tax_practice_subclient_name'));
		$queryTask->whereIn('t.id',$task_id);
		$queryTask->where('t.task_status_id',$status);
		$tasks = $queryTask->get();
		$rows=array();
		foreach($tasks as $t){
           
            $task = \App\TaxTask::find($t->id);
            
			$spendarray = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_id',$task->id)
					->groupBy(\DB::raw("task_id"))
					->first();
			$spendHrs = round(isset($spendarray->hours) ? $spendarray->hours : 0, 2);
			$status_wisespend_array = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"),"task_status")
					->where('task_id',$task->id)
					->groupBy("task_id")
					->groupBy("task_status")
					->get();
			$status_wisespend = '<ol style=padding-left:10px; class=text-left>';
			foreach($status_wisespend_array as $swa){
				if($swa->task_status && $swa->task_status != ''){
					$swaH = round(isset($swa->hours) ? $swa->hours : 0, 2);
					$status_wisespend .= '<li>'.$swa->task_status.':- '.decimal_to_time($swaH).' Hrs.</li>';
				}
			}		
			$status_wisespend .= '</ol>';
			$spendHrs = '<span data-toggle="tooltip" data-html="true" title="'.$status_wisespend.'">'.$spendHrs.'</span>';
			$status =$task->TaskStatus->name;
			$status_cycle = '';
	        switch($task->status_cycle){
				case '0':
					$status_cycle = 'Normal';
				break;
				case '1':
					$status_cycle = 'Update 1';
				break;
				case '2':
					$status_cycle = 'Update 2';
				break;
			}
			
			$task_charge ='Charge '.$task->charge;
	        

			$user_list_re = '';
        	$user_list = '';
			$user_list_second_re='';
			$user_documenter = '';
        	foreach($task->taxuser as $user){
        		$user_list .= $user->full_name;
        		//$user_list_re .= $user->full_name;
			}	
		    foreach($task->user_review as $user){
				if($user->pivot->type ==0)
				{
					$user_list_re .= $user->full_name;
				}
			}
			foreach($task->user_review as $user){
				if($user->pivot->type ==1)
				{
					$user_list_second_re .= $user->full_name;
				}
			}
			
			foreach($task->user_documenter as $user){
				
					$user_documenter .= $user->full_name;
				
			}
	
			$row = array(
				'id'=>$task->id,
				'client'=>$task->TaskClient->full_name_with_company,
				'sub_client'=>($task->TaskSubClient)?$task->TaskSubClient->name:'',
				'task_charge'=>$task_charge,
				'status'=>$status,
				'status_cycle'=>$status_cycle,
				'TaskCategory'=>$task->TaskCategory->name,
				'TaskPriority'=>$task->TaskPriority->name,
				'receive_date'=>showDate($task->receive_date),
				'due_date'=>showDate($task->due_date),
				'complete_date'=>showDate($task->complete_date),
				'user_documenter'=>$user_documenter,
				'user_list'=>$user_list,
				'user_list_re'=>$user_list_re,
				'user_list_second_re'=>$user_list_second_re,
				'taskYear'=>$task->taskYear,
				'spendHrs'=>$spendHrs,
				'description'=>$task->description,
				'TaskStatuscolor'=>$task->TaskStatus->color,
				);
			$rows[] = $row;
        }
	
        return view('taxreports.loadUserTaskTable', compact('rows'));
    }
	function loadTaskFromUserRating($user_id){
  
        $datatable_heads = array(
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            'Charge',   
			trans('messages.status'),
			trans('messages.status_cycle'),
			trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
	        trans('messages.priority'),  
			trans('messages.rating'),   
			trans('messages.comment'),  
        );
		$user = \App\User::find($user_id);
		$laststage = \DB::table("tax_task_status")->select('id')->where('is_last', 1)->first();
        if(count($laststage)){ $laststageid = $laststage->id; }else{ $laststageid = 8; }
	
		foreach($user->TaxTask as $task){
			
			if($task->pivot['rating'] && $task->client_id != 9 && $task->task_status_id == $laststageid){
				$rows[] = array(
				'client'=>	$task->TaskClient->full_name_with_company,
				'sub_client'=>($task->TaskSubClient)?$task->TaskSubClient->name:'',
				'task_charge'=>$task->charge,
				'status_colour'=>$task->TaskStatus->color,
				'status'=>$task->TaskStatus->name,
				'status_cycle'=>$task->status_cycle,
				'task_category'=>$task->TaskCategory->name,
				'priority'=>$task->TaskPriority->name,
				'rating'=>$task->pivot['rating'],
				'comment'=>$task->pivot['comment']
    			);				
			}	
		}
        return view('taxreports.load_user_rating_task_table', compact('datatable_heads','user_id','rows'));
    }
   /* public function userTaskSummary(){

           $user_id = null;
    		$self = 0;
            //$query = getAccessibleUser();
    		if(!$user_id)
            $user_id = \Auth::user()->id;
    
        $user = \App\User::find($user_id);
    
        $query = \App\User::with('profile')->whereHas('profile',function($qry) use($user,$self){
            $qry->whereIn('designation_id',getDesignation($user,$self));
    		$qry->whereIn('user_access_type',['2','3']);
        });
    
        $location_users = array();
        if(!config('config.location_level')){
            $location_users = \App\User::with('profile')->whereHas('profile',function($qry) use($user){
                $qry->whereLocationId($user->Profile->location_id);
            })->get()->pluck('id')->all();
            $query->whereIn('id',$location_users);
        }
        
        if(\Auth::user()->Profile->Designation->Department->id != 1){
            $query->whereHas('profile.designation',function($q){
                $q->where('department_id',\Auth::user()->Profile->Designation->Department->id);
            });
        }
    	
        $query->where('status', 'active');

        $users = $query->get()->pluck('full_name_with_designation','id')->all();

        $data = array(
        		trans('messages.option'),
				trans('messages.client'),
				trans('messages.status'),
        		trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
        		trans('messages.priority'),
				trans('messages.receive').' '.trans('messages.date'),
        		trans('messages.start').' '.trans('messages.date'),
        		trans('messages.due').' '.trans('messages.date'),
        		trans('messages.complete').' '.trans('messages.date'),
        		trans('messages.total').' '.trans('messages.hour'),
        		trans('messages.description').'/ Memo',
				//'Estimated '.trans('messages.hour'),
        		);
        $menu = 'taxreport,user_task_summary';
        $table_data['tax-user-task-summary-table'] = array(
			'source' => 'tax-user-task-summary',
			'title' => 'tax-User Task Summary',
			'id' => 'tax-user-task-summary-table',
			'form' => 'tax-user-task-summary-form',
			'data' => $data
		);

		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();

		$assets = ['datatable','slider'];

		return view('taxreports.user_task_summary',compact('table_data','menu','assets','users','task_categories','task_priorities'));
	}*/
	
	 public function userTaskSummary(Request $request){
		
			$user_id = null;
			$self = 0;
			//$query = getAccessibleUser();
		if(!$user_id)
			$user_id = \Auth::user()->id;
			$user = \App\User::find($user_id);
			$query = \App\User::with('profile')->whereHas('profile',function($qry) use($user,$self){
				$qry->whereIn('designation_id',getDesignation($user,$self));
				$qry->whereIn('user_access_type',['2','3']);
			});

		//$query->where('status', 'active');
        $users = $query->get()->pluck('full_name_with_designation','id')->all();
        $users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;

		$task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
		
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();

		//time entry data
		    $accountsummary=null;
			$taxsummary=null;
		if(!$request->has('user_id')){
			$accountsummary=null;
			$taxsummary=null;
		}
		else
		{
		    $query = TaxTimeEntries::with('task')->where('user_id',$request->input('user_id'));

			if($request->has('task_category_id')){
    			$query->whereHas('task',function($q) use($request){
    				$q->whereIn('task_category_id',$request->input('task_category_id'));
    			});
    		}	
		
	        if($request->has('task_priority_id')){
    			$query->whereHas('task',function($q) use($request){
    				$q->whereIn('task_priority_id',$request->input('task_priority_id'));
    			});
    		}	
    		
			if($request->has('start_date_start') && $request->has('start_date_end'))
			{
    			$startDate = Carbon::createFromFormat('m-d-Y',$request->input('start_date_start'))->format('Y-m-d').' 05:00:00'; 
    	    	$endDate = Carbon::createFromFormat('m-d-Y',$request->input('start_date_end'))->addDay()->format('Y-m-d').' 04:59:59'; 

				$query->whereBetween('final_submit_date',[$startDate,$endDate]);
			}
			else
			{
				
				$start = Carbon::now()->startOfMonth()->format('Y-m-d') . ' 05:00:00';  // Start of current month at 05:00:00
				$end = Carbon::now()->format('Y-m-d') . ' ' . Carbon::now()->format('H:i:s'); // Current date and time
				
				$query->whereBetween('final_submit_date', [$start, $end]);
			}
			$timeentries = $query->get();
			$rows= array();
           
			foreach($timeentries as $t){
				$progress = '';
				//$user_id = 0;
				$task = $t->task;
				foreach($task->taxuser as $user){
					$user_id =  $user->full_name;
				//	 dd($user->id);
				}	
				foreach($task->user_review as $user){
					$user_id_reivew =  $user->full_name;
				}
				$user_documenter ='';
	           	foreach($task->user_documenter as $user){
				
					$user_documenter .= $user->full_name;
				
			    }
				$TotalHours = round($t->hour,2);
				/*$timeentries = TaxTimeEntries::groupBy('user_id')
					->where('task_id',$task->id)->where('user_id',$user->id)
					->selectRaw('sum(hour) as sum, user_id')
					->get();
               
				foreach($timeentries as $time){
					$TotalHours += round($time->sum,2);
				}	*/
				$status = '<span class="label" style="background:'.$task->TaskStatus->color.'">'.$task->TaskStatus->name.'</span>';
				if(isset($task->TaskCategory->name))
				{
				    $category=$task->TaskCategory->name;
				}
				else
				{
				     $category='';
				}
				if(isset($task->TaskSubClient->name))
				{
				    $sub_client=$task->TaskSubClient->name;
				}
				else
				{
				     $sub_client='';
				}
				$billed='';
				if($t->task->billed ==1)
				{
					$billed='Non-Billable';
				}
				else
				{
					$billed='Billable';
				}
				$row = array(
				    'client_id'=>$task->client_id,
					'client'=>$task->taskclient->fullname_with_company,
					'sub_client'=>$sub_client,
					'status_color'=>$task->TaskStatus->color,
					'status_name'=>$task->TaskStatus->name,
					'task_type'=>$category,
					'priority'=>$task->TaskPriority->name,
					'submit_date'=>showDate($t->final_submit_date),
					'receive_date'=>showDate($task->receive_date),
					'start_date'=>showDate($task->start_date),
					'due_date'=>showDate($task->due_date),
					'complete_date'=>showDate($task->complete_date),
					'TotalHours'=>$TotalHours,
					'task_id'=>$task->id,
					'task_status'=>$t->task_status,
					'description'=>strip_tags($task->description),
					'user_id'=>$user_id,
					'user_review'=>$user_id_reivew,
					'user_documenter'=>$user_documenter,
					'billed'=>$billed
					);
				$taxsummary[] = $row;	
				
				
			}

			//acount time entry
			$query_acc = TimeEntries::with('task');
        
			if($request->has('user_id')){
				$query_acc->where('user_id',$request->input('user_id')); 
			}
			if($request->has('task_category_id')){
				$query_acc->whereHas('task',function($q) use($request){
					$q->whereIn('task_category_id',$request->input('task_category_id'));
				});
			}
	
			if($request->has('task_priority_id')){
				$query_acc->whereHas('task',function($q) use($request){
					$q->whereIn('task_priority_id',$request->input('task_priority_id'));
				});
			}
			
			if($request->has('start_date_start') && $request->has('start_date_end'))
			{
			    $startDate = Carbon::createFromFormat('m-d-Y',$request->input('start_date_start'))->format('Y-m-d').' 05:00:00'; 
    	    	$endDate = Carbon::createFromFormat('m-d-Y',$request->input('start_date_end'))->addDay()->format('Y-m-d').' 04:59:59'; 
					$query_acc->whereBetween('final_submit_date',[$startDate,$endDate]);
			}
			if($request->has('complete_date_start') && $request->has('complete_date_end')){
				$query_acc->whereHas('task',function($q) use($request){
				    $complete_date_start = Carbon::createFromFormat('m-d-Y',$request->input('complete_date_start'))->format('Y-m-d').' 05:00:00'; 
	         	    $complete_date_end = Carbon::createFromFormat('m-d-Y',$request->input('complete_date_end'))->addDay()->format('Y-m-d').' 04:59:59'; 
					$q->whereBetween('complete_date',[$complete_date_start,$complete_date_end]);
				});
			
			}

			
			$tasks_account = $query_acc->get();
			$rows_acc= array();
			$col_ids = getCustomColId($this->form);
			$values = fetchCustomValues($this->form);
			$billed='';
			
			foreach($tasks_account as $t){
				if($t->task->billed ==1)
				{
					$billed='Non-Billable';
				}
				else
				{
					$billed='Billable';
				}
				$progress = '';
				$TotalHours = 0;
				
				$rows_acc =array(
					'client'=>$t->task->taskclient->fullname_with_company,
					'sub_client'=>	$t->task->TaskSubClient->name,
					'status_color'=>$t->task->TaskStatus->color,
					'status_name'=>$t->task->TaskStatus->name,
					'task_type'=>$t->task->TaskCategory->name,
					'priority'=>$t->task->TaskPriority->name,
					'submit_date'=>showDate($t->final_submit_date),
					'receive_date'=>showDate($t->task->receive_date),
					'start_date'=>showDate($t->task->start_date),
					'due_date'=>showDate($t->task->due_date),
					'complete_date'=>showDate($t->task->complete_date),
					'TotalHours'=>round($t->hour,2),
					'task_id'=>$t->task->id,
					'description'=>strip_tags($t->task->description),
					'user_id'=>$t->UserAdded->full_name,
					'billed'=>$billed
					);
					
				$id = $t->task->id;
				
				$accountsummary[] = $rows_acc;	
				
			}	
			
		}
		$selected_users=$request->input('user_id');
		$selected_cat=$request->input('task_category_id');
		$selected_priority=$request->input('task_priority_id');
	
		$startDate = $request->input('start_date_start'); 
	    $endDate = $request->input('start_date_end'); 
	    $completeDatestart = $request->input('complete_date_start'); 
	    $completeDateEnd = $request->input('complete_date_end'); 
		//end time entry data
		return view('taxreports.user_task_summary',compact('menu','assets','users','task_categories','task_priorities','taxsummary','accountsummary','selected_users','selected_cat','selected_priority','startDate','endDate','completeDatestart','completeDateEnd'));
	}

	/*public function userTaskSummaryLists(Request $request){
	    if(!$request->has('user_id')){
			$list['aaData'] = array();
        	return json_encode($list);
		}
	  
	    $query = TaxTask::where(function($q) use($request){
			$q->whereHas('taxuser',function($q1) use($request){
				$q1->whereIn('user_id',$request->input('user_id'));
			})->orwhereHas('user_review', function($q1) use($request){
				$q1->whereIn('user_id',$request->input('user_id'));
			});
		});
    
        if($request->has('task_category_id'))
            $query->whereIn('task_category_id',$request->input('task_category_id'));

        if($request->has('task_priority_id'))
            $query->whereIn('task_priority_id',$request->input('task_priority_id'));

        if($request->has('start_date_start') && $request->has('start_date_end'))
        	$query->whereBetween('start_date',[$request->input('start_date_start'),$request->input('start_date_end')]);

      
        if($request->has('complete_date_start') && $request->has('complete_date_end'))
        	$query->whereBetween('complete_date',[$request->input('complete_date_start'),$request->input('complete_date_end')]);

        $tasks = $query->get();
    
        $rows= array();
        $col_ids = getCustomColId($this->form);
		$values = fetchCustomValues($this->form);

        foreach($tasks as $task){

        	$progress = '';
            
			
			$user_id = 0;
			foreach($task->taxuser as $user){
        		$user_id = $user->id;
        		//$user_list_re .= $user->full_name;
			}	
			foreach($task->user_review as $user){
				$user_id = $user->id;
			}

			$TotalHours = 0;
			$timeentries = TaxTimeEntries::groupBy('user_id')
				->where('task_id',$task->id)->where('user_id',$user_id)
				->selectRaw('sum(hour) as sum, user_id')
				->get();
			$billed='';
			if($task->billed ==1)
			{
				$billed='Non-Billable';
			}
			else
			{
				$billed='Billable';
			}
			
			foreach($timeentries as $time){
				$TotalHours += round($time->sum,2);
			}	
			$status = '<span class="label" style="background:'.$task->TaskStatus->color.'">'.$task->TaskStatus->name.'</span>';
            $row = array(
        		'<div class="btn-group btn-group-xs">'.
					'<a href="/taxtask/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
				</div>',
				$task->taskclient->fullname_with_company,
				$status,
                $task->TaskCategory->name,
                $task->TaskPriority->name,
				showDate($task->receive_date),
        		showDate($task->start_date),
        		showDate($task->due_date),
        		showDateTime($task->complete_date),
        		$TotalHours,
        		$task->description,
				$billed
        		);
			$id = $task->id;
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');	
        	$rows[] = $row;	
        }
            
        $list['aaData'] = $rows;
        return json_encode($list);
	}*/

    
	public function userTaskDelaySummary(){

        $data = array(
                trans('messages.option'),
                trans('messages.client'),
                
                trans('messages.sub').' '.trans('messages.client'),
                trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
                trans('messages.status'),
                'Year',
                trans('messages.receive').' '.trans('messages.date'),
                trans('messages.due').' '.trans('messages.date'),
                trans('messages.complete').' '.trans('messages.date'),
                'Delay Days',
                trans('messages.manager')
                );

        $menu = 'taxreport,task_delay_summary';
        $table_data['tax-task-delay-summary-table'] = array(
            'source' => 'tax-user-task-delay-summary',
            'title' => 'Monthly Task Summary',
            'id' => 'tax-task-delay-summary-table',
            'form' => 'tax-task-delay-summary-form',
            'data' => $data
        );
        
        $query = \App\User::with('profile')->whereHas('profile',function($qry){
            $qry->whereIn('designation_id',config('config.manager_designation_ids'));
            $qry->whereIn('user_access_type',['2','3']);
		
        });
   
        $managers = $query->get()->pluck('full_name_with_designation','id')->all();
   
        $task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
        $assets = ['datatable','daterangepicker'];

        return view('taxreports.user_task_delay_summary',compact('table_data','menu','assets', 'managers', 'task_categories'));
		//return view('task.user_task_delay_summary',compact('table_data','menu','assets','users','task_categories','task_priorities'));
	}

	public function userTaskDelaySummaryLists(Request $request){

		$rows=array();
		$start = Carbon::now()->firstOfMonth();
        $end = Carbon::now()->endOfMonth();
		if($request->has('reportmonth')){
			$reportmonth = $request->input('reportmonth');
			$start = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        	$end = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
		}
   
   
		//$query = TimeEntries::with('task')->whereBetween('final_submit_date', [$start,$end]);
		$datetoday = \Carbon\Carbon::now()->format('Y-m-d');

		$query = DB::table('view_all_tax_task_summary');
		
		$query->where(function($q) use ($datetoday) {
			$q->whereRaw('due_date < complete_date')
			  ->where('due_date', '<', $datetoday)
			  ->orWhereNull('complete_date'); // Use orWhereNull instead of `orWhere('complete_date', NULL)`
		});
		
		if ($request->has('manager_id')) {
			$query->whereIn('manager_id', $request->input('manager_id'));
		}
		
		$tasks = $query->get();
		
      	// dd($request->input('manager_id'));
        //return json_encode($tasks);
		$col_ids = getCustomColId($this->form);
		$values = fetchCustomValues($this->form);
		foreach($tasks as $t){
			$TotalHours = 0;
			$status = '';
			$btn = $t->id;
			if($t){
				if($t->task_status_id){
					$status = '<span class="label" style="background:'.$t->status_color.'">'.$t->status_name.'</span>';
				}
				$btn = '<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
			</div>';
			}
            $dayCount = '';
            if($t->complete_date && $t->complete_date == NULL){
                $datetime1 = \Carbon\Carbon::parse($t->due_date);
                $datetime2 = \Carbon\Carbon::now();
                $dayCount = $datetime2->diffInDays($datetime1);

            }else{
                $datetime1 = \Carbon\Carbon::parse($t->due_date);
                $datetime2 = \Carbon\Carbon::parse($t->complete_date);
                $dayCount = $datetime1->diffInDays($datetime2);
            }
			
			$row = array(
				$btn,
				$t->client_full_name.' ('.$t->client_company_name.')',
				$t->subclient_name,
				$t->category_name,
				$status,
				$t->year,
				showDate($t->receive_date),
				showDate($t->due_date),
				($t->complete_date) ? showDate($t->complete_date) : '',
                $dayCount,
				$t->manager
			);
			
			$rows[] = $row;		
		}
		
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}
	
	
	public function allTaxtaskSummary_old(){

        $data = array(
                trans('messages.option'),
                'Firm Name',
                'CPA Name',
                'Manager Name',
                trans('messages.sub').' '.trans('messages.client'),
                trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
                trans('messages.status'),
                trans('messages.status'). ' Cycle',
                'Year',
                trans('messages.receive').' '.trans('messages.date'),
                trans('messages.due').' '.trans('messages.date'),
                trans('messages.complete').' '.trans('messages.date'),
                'Documenter User',
				'Documenter Time',
                'Preparer User',
                'Prepare Time',
                'Reviewer User',
                'Reviewer Time'
                );

        $menu = 'all_taxtask_summary';
        $table_data['all-taxtask-summary-table'] = array(
            'source' => 'all-taxtask-summary',
            'title' => 'All Tax Task Summary',
            'id' => 'all-taxtask-summary-table',
            'form' => 'all-taxtask-summary-form',
            'data' => $data
        );
        
        $assets = ['datatable','daterangepicker'];
        return view('taxreports.all_taxtask_summary',compact('table_data','menu','assets'));
		//return view('task.user_task_delay_summary',compact('table_data','menu','assets','users','task_categories','task_priorities'));
	}

	public function allTaxtaskSummaryLists_old(Request $request){

		$rows=array();
		$start = Carbon::now()->firstOfMonth();
        $end = Carbon::now()->endOfMonth();
		if($request->has('reportmonth')){
			$reportmonth = $request->input('reportmonth');
			$start = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        	$end = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
		}
  
         $tasks = TaxTask::whereNotIn('client_id', config('config.unison_tax_client_id'))->get();

		$col_ids = getCustomColId($this->form);
		$values = fetchCustomValues($this->form);
		foreach($tasks as $t){
			$TotalHours = 0;
			$status = '';
			$statusCycle = '';
			$btn = $t->id;
			if($t){
				if($t->task_status_id){
					$status = '<span class="label" style="background:'.$t->TaskStatus->color.'">'.$t->TaskStatus->name.'</span>';
				}
				$btn = '<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
			</div>';
			}
            switch($t->status_cycle){
				case '0':
					$statusCycle = '<span class="label" style="background:#ddd" >Normal</span>';
				break;
				case '1':
					$statusCycle = '<span class="label" style="background:#8a8a8a" >Update 1</span>';
				break;
				case '2':
					$statusCycle = '<span class="label" style="background:#383838" >Update 2</span>';
				break;
			}
			
			$user_list_re = '';
        	$user_list = '';
        	$doc_list = '';
			foreach($t->user_documenter as $user){
        		$doc_list .= $user->full_name;
			}
			
			foreach($t->taxuser as $user){
        		$user_list .= $user->full_name;
			}	
		    foreach($t->user_review as $user){
				if($user->pivot->type ==0)
				{
					$user_list_re .= $user->full_name;
				}
			}
			$prepareTime = 0;
			$reviewerTime = 0;
			
			$documenterTime = 0;

			$spendforDocumenter = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_status','like', '%Documentation%' )
					->where('task_id',$t->id )
					->groupBy(\DB::raw("task_id"))
					->first();
			$documenterTime = round(isset($spendforDocumenter->hours) ? $spendforDocumenter->hours : 0, 2);
			
			$spendforPreparer = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_status','like', '%In preparation%' )
					->where('task_id',$t->id )
					->groupBy(\DB::raw("task_id"))
					->first();
			$prepareTime = round(isset($spendforPreparer->hours) ? $spendforPreparer->hours : 0, 2);
			
			$spendforReviwer = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_status','like', '%In Review%' )
					->where('task_id',$t->id )
					->groupBy(\DB::raw("task_id"))
					->first();
			$reviewerTime = round(isset($spendforReviwer->hours) ? $spendforReviwer->hours : 0, 2);
			
			$row = array(
				$btn,
				$t->taskClient->full_name,
				$t->taskClient->ClientProfile->title,
				$t->taskClient->ClientProfile->Manager->full_name,
				$t->taskSubClient->name,
				$t->TaskCategory->name,
				$status,
				$statusCycle,
				$t->taskYear,
				showDate($t->receive_date),
				showDate($t->due_date),
				($t->complete_date) ? showDate($t->complete_date) : '',
				$doc_list,
				$documenterTime,
				$user_list,
				$prepareTime,
				$user_list_re,
                $reviewerTime
			);
			
			$rows[] = $row;		
		}
		
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}

	public function allTaxtaskSummary(){

        $data = array(
                trans('messages.option'),
                'Firm Name',
                'CPA Name',
                'Manager Name',
                trans('messages.sub').' '.trans('messages.client'),
                trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
                trans('messages.status'),
                trans('messages.status'). ' Cycle',
                'Year',
                trans('messages.receive').' '.trans('messages.date'),
                trans('messages.due').' '.trans('messages.date'),
                trans('messages.complete').' '.trans('messages.date'),
                'Documenter User',
				'Documenter Time',
                'Preparer User',
                'Prepare Time',
                'Reviewer User',
                'Reviewer Time',
				'Sec.Reviewer User',
                'Sec.Reviewer Time'
                );

        $menu = 'all_taxtask_summary';
        $table_data['all-taxtask-summary-table'] = array(
            'source' => 'all-taxtask-summary',
            'title' => 'All Tax Task Summary',
            'id' => 'all-taxtask-summary-table',
            'form' => 'all-taxtask-summary-form',
            'data' => $data
        );
        
        $assets = ['datatable','daterangepicker'];
        return view('taxreports.all_taxtask_summary',compact('table_data','menu','assets'));
		//return view('task.user_task_delay_summary',compact('table_data','menu','assets','users','task_categories','task_priorities'));
	}

	public function allTaxtaskSummaryLists(Request $request){

		$rows=array();
		$start = Carbon::now()->firstOfMonth();
        $end = Carbon::now()->endOfMonth();
		if($request->has('reportmonth')){
			$reportmonth = $request->input('reportmonth');
			$start = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        	$end = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
		}

        // $tasks = TaxTask::whereNotIn('client_id', config('config.unison_tax_client_id'))->get();
		 $tasks =\DB::table('view_all_tax_task_summary')->get();
      	// dd($request->input('manager_id'));
        //return json_encode($tasks);
	//	$col_ids = getCustomColId($this->form);
	//	$values = fetchCustomValues($this->form);
		foreach($tasks as $t){
			$TotalHours = 0;
			
			if($t){
				if($t->task_status_id){
					$status = '<span class="label" style="background:'.$t->status_color.'">'.$t->status_name.'</span>';
				}
				$btn = '<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
			</div>';
			}
            switch($t->status_cycle){
				case 'Normal':
					$statusCycle = '<span class="label" style="background:#ddd" >Normal</span>';
				break;
				case 'Update 1':
					$statusCycle = '<span class="label" style="background:#8a8a8a" >Update 1</span>';
				break;
				case 'Update 2':
					$statusCycle = '<span class="label" style="background:#383838" >Update 2</span>';
				break;
			}
			
			$user_list_re = '';
        
			$row = array(
				$btn,
				$t->client_full_name,
				$t->client_company_name,
				$t->manager,
				$t->subclient_name,
				$t->category_name,
				$status,
				$statusCycle,
				$t->year,
				showDate($t->receive_date),
				showDate($t->due_date),
				($t->complete_date) ? showDate($t->complete_date) : '',
				$t->documenter_user_name,
				$t->document_time,
				$t->preparer_user_name,
				$t->preparer_time,
				$t->reviewer_user_name,
                $t->reviewer_time,
				$t->sec_reviewer_user_name,
                $t->sec_reviewer_time
			);
			
			$rows[] = $row;		
		}
		
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}

	public function clientTaskSummary(){
        $data = array(
				trans('messages.option'),
				trans('messages.status'),
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
        		trans('messages.priority'),
        		trans('messages.sub').' '.trans('messages.client'),
        		trans('messages.complete').' '.trans('messages.date'),
        		'Allocated To',
        		'Userwise Hours',
				trans('messages.total').' '.trans('messages.hour'),
				//'Estimated '.trans('messages.hour'),
        		);

        $menu = 'taxreport,client_task_summary';
        $table_data['tax-client-task-summary-table'] = array(
			'source' => 'tax-client-task-summary',
			'title' => 'Tax User Task Rating',
			'id' => 'tax-client-task-summary-table',
			'form' => 'tax-client-task-summary-form',
			'data' => $data
		);
		/*
		$query = \App\User::with('profile')->whereHas('profile',function($qry){
            $qry->where('designation_id','3');
        });
        $managers = $query->get()->pluck('full_name_with_designation','id')->all();
		$query = getAccessibleUser();
        $users = $query->get()->pluck('full_name','id')->all();*/
		
		$query = getAccessibleClient();
		$clients = $query->get()->pluck('full_name_with_company','id')->all();

		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
        $assets = ['datatable'];

		return view('taxreports.client_task_summary',compact('table_data','menu','assets','clients','task_categories','task_priorities'));
	}

	public function clientTaskSummaryLists(Request $request)
	{
	   
		$rows=array();
		
		if(!$request->has('client_id')){
			$list['aaData'] = array();
        	return json_encode($list);
		}
		
		if($request->has('client_id')){

			$query = TaxTask::whereIn('client_id', $request->input('client_id'));

			if($request->has('report_date_start') && $request->has('report_date_end')){
					
				$start = Carbon::createFromFormat('m-d-Y',  $request->input('report_date_start'))->format('Y-m-d').' 05:00:00'; 
				$end = Carbon::createFromFormat('m-d-Y',  $request->input('report_date_end'))->addDay()->format('Y-m-d').' 04:59:59'; 
				$query->whereBetween('complete_date',[$start, $end]);
			}
			else 
			{
				$start = Carbon::now()->startOfMonth()->format('Y-m-d') . ' 05:00:00';  // Start of current month at 05:00:00
				$end = Carbon::now()->format('Y-m-d') . ' ' . Carbon::now()->format('H:i:s'); // Current date and time	
				$query->whereBetween('complete_date', [$start, $end]);
			}	
		
			if($request->has('task_category_id'))
				$query->whereIn('task_category_id',$request->input('task_category_id'));

			if($request->has('task_priority_id'))
				$query->whereIn('task_priority_id',$request->input('task_priority_id'));
			

			$tasks = $query->get();
			
			$col_ids = getCustomColId($this->form);
			$values = fetchCustomValues($this->form);
			
			foreach($tasks as $task){
				
				$user_list = '<ol>';
				foreach($task->taxuser as $user)
					$user_list .= '<li>'.$user->full_name.'</li>';
				$user_list .= '</ol>';
				$user_time_list = '<ol>';
				
				
				$TotalHours = 0;
				$timeentries = TaxTimeEntries::groupBy('user_id')
						->where('task_id',$task->id)
						->selectRaw('sum(hour) as sum, user_id')
						->with('UserProfileDetail')->get();

				foreach($timeentries as $time){
					$user_time_list .= '<li>'.$time->userprofiledetail->first_name.' '.$time->userprofiledetail->last_name.': '.round($time->sum,2);
					
			
					 if($timeentries->last() == $time)
					 {
					    $user_time_list .='</li>'; 
					 }
					 else
					 {
					    $user_time_list .=' / '.'</li>'; 
					 }
					
					$TotalHours += $time->sum;
				}
				$status = '<span class="label" style="background:'.$task->TaskStatus->color.'">'.$task->TaskStatus->name.'</span>';
				$user_time_list .= '</ol>';
				if(isset($task->TaskCategory->name))
				{
				    $category=$task->TaskCategory->name;
				}
				else
				{
				    $category='';
				}
				if(isset($task->TaskPriority->name))
				{
				    $TaskPriority=$task->TaskPriority->name;
				}
				else
				{
				    $TaskPriority='';
				}
				if(isset($task->TaskSubClient->name))
				{
				    $TaskSubClient=$task->TaskSubClient->name;
				}
				else
				{
				    $TaskSubClient='';
				}
				$row = array(
					'<div class="btn-group btn-group-xs">'.
						'<a href="/taxtask/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
					</div>',
					$status,
				    $category,
        			$TaskPriority,
        		    $TaskSubClient,
					showDate($task->complete_date),
					$user_list,
					$user_time_list,
					round($TotalHours,2)					
				);
				$id = $task->id;
				foreach($col_ids as $col_id)
					array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');

				$rows[] = $row;		
			}
		}
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}
    public function territoryHeadTaskSummary_old(){
        $data = array(
				trans('messages.option'),
        		trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client'),
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
				trans('messages.status'),
				'Year',
				trans('messages.receive').' '.trans('messages.date'),
        		trans('messages.submit').' '.trans('messages.date'),
        		trans('messages.manager'),
        		'Territory Head',
				trans('messages.preparer').' '.trans('messages.user'),
				trans('messages.reviewer').' '.trans('messages.user'),
				trans('messages.preparer').' '.'User`s Hours',
				trans('messages.reviewer').' '.'User`s Hours',
				'Total Hours'
        		);

        $menu = 'taxreport,territory_head_task_summary';
        $table_data['tax-territory-head-task-summary-table'] = array(
			'source' => 'tax-task-territory-head-summary',
			'title' => 'Territory Head Task Summary',
			'id' => 'tax-territory-head-task-summary-table',
			'form' => 'tax-territory-head-task-summary-form',
			'data' => $data
		);
		$assets = ['datatable','daterangepicker'];
		$territoryheadIds=getTerritoryHeadUserIds();
		$query_territory_head = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[2,3]); });
						$query_territory_head->whereIn('id',$territoryheadIds);
						$territory_head= $query_territory_head->get()->pluck('FullName','id')->all();

		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();

		$year =\App\TaxTask::select(DB::raw('YEAR(receive_date) as year'))
		->groupBy(DB::raw('YEAR(receive_date)'))
		->orderBy(DB::raw('YEAR(receive_date)'), 'desc')
		->get()->pluck('year')->all();

		$managers = \App\Profile::all()->pluck('full_name', 'id')->whereIn('designation_id', [1])->all(); 
		
		$clients =getTaxAdhocClient();
		$task_statuses = \App\TaxTaskStatus::all()->pluck('name','id')->all();
		return view('taxreports.territory_head_task_summary',compact('table_data','menu','assets','managers','task_categories','territory_head','clients','task_statuses','year'));
	}

	public function territoryHeadTaskSummaryLists_old(Request $request)
	{	   
		$rows=array();
		$is_admin = \App\Profile::where('user_id',\Auth::user()->id)->first();
	

		// Your Eloquent query executed by using get()
		
		
		if($request->has('territory_head') && $request->has('manager'))
		{
			
			$clients = ClientProfile::where('territory_head_id',$request->input('territory_head'))->whereIn('manager_id',$request->input('manager'))->get()->pluck('client_user_id')->all();
		}
		elseif($request->has('territory_head')){
		
			$clients = ClientProfile::where('territory_head_id',$request->input('territory_head'))->get()->pluck('client_user_id')->all();
		}
		elseif($is_admin->designation_id ==1)
		{
			$territoryheadIds=getTerritoryHeadUserIds();
			$clients = ClientProfile::where('territory_head_id',$territoryheadIds)->get()->pluck('client_user_id')->all();
		}
		else
		{	
			$clients = ClientProfile::where('territory_head_id',\Auth::user()->id)->get()->pluck('client_user_id')->all();
		}
	
		//	\DB::enableQueryLog(); // Enable query log
		$query = \App\TaxTask::query();
		
		if($request->has('client_id')) {
			$query->whereIn('client_id', $request->input('client_id'));
		} else {
			$query->whereIn('client_id', $clients);
		}

        if($request->has('task_status_id'))
		{
			$query->whereIn('task_status_id', $request->input('task_status_id'));
		}
		if($request->has('year'))
		{
			// Get the current year
			$currentYear = $request->input('year');
			// First date of the year
			$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();
			// Last date of the year
			$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();

			$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
			$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31

			$query->whereBetween('receive_date',[$start_date,$end_date]);
		}
		$query->whereNotIn('client_id',[226,513,514,9]);
		$query->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'));
		$query->whereHas('taskSubClient', function ($q) {
			$q->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
			
		});
		$tasks = $query->get();
		//dd($tasks);
		//dd(\DB::getQueryLog($tasks));
		foreach($tasks as $taxt)
					{
						$user_list_re = '';
						$user_list = '';
						$status = '<span class="label" style="background:'.$taxt->TaskStatus->color.'">'.$taxt->TaskStatus->name.'</span>';
						
						
							
							$client_manager = \App\ClientProfile::where('client_user_id', $taxt->client_id)->first();
							$query_manager = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[2,3]); });
							$query_manager->where('id',$client_manager->manager_id);
							$manager= $query_manager->get()->pluck('full_name_with_designation')->all();

						
							$client_territory=\App\ClientProfile::where('client_user_id',$taxt->client_id)->first();
						
							$query_territory_head = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[2,3]); });
							$query_territory_head->where('id',$client_territory->territory_head_id);
							$territory_head= $query_territory_head->get()->pluck('full_name_with_designation')->all();
						
						foreach($taxt->taxuser as $user){
							$user_list .= $user->full_name;
							$prepare_id=$user->id;
						}	
						foreach($taxt->user_review as $user){
							$user_list_re .= $user->full_name;
							$review_id=$user->id;
						}

						$preparetime=\DB::table('tax_time_entries')
						->where('task_id', '=',$taxt->id)
						->where('user_id', '=',$prepare_id)
						->sum('hour');

						$reviewtime=\DB::table('tax_time_entries')
						->where('task_id', '=',$taxt->id)
						->where('user_id', '=',$review_id)
						->sum('hour');
				
			         	$totaltime=$preparetime+$reviewtime;

						$row = array(
							'<div class="btn-group btn-group-xs">'.
							'<a href="/taxtask/'.$taxt->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
							'</div>',
							$taxt->TaskClient->full_name_with_company,
							($taxt->TaskSubClient)?$taxt->TaskSubClient->name:'',
							$taxt->TaskCategory->name,
							$status,
							$taxt->taskYear,
							showDate($taxt->receive_date),
							showDate($taxt->due_date),
							$manager,
							$territory_head,
							$user_list,
							$user_list_re,
							round($preparetime,2),
							round($reviewtime,2),
							round($totaltime,2)
						);
						
						$rows[] = $row;		
					}
			
		
			$list['aaData'] = $rows;
			return json_encode($list);
		
	}  

	public function territoryHeadTaskSummary(){
        $data = array(
				trans('messages.option'),
        		trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client'),
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
				trans('messages.status'),
				'Year',
				'Charge',
				trans('messages.receive').' '.trans('messages.date'),
        		trans('messages.submit').' '.trans('messages.date'),
        		trans('messages.manager'),
        		'Territory Head',
				'Documenter '.trans('messages.user'),
				trans('messages.preparer').' '.trans('messages.user'),
				trans('messages.reviewer').' '.trans('messages.user'),
				'Second '.trans('messages.reviewer').' '.trans('messages.user'),
				'Documenter User`s Hours',
				trans('messages.preparer').' '.'User`s Hours',
				trans('messages.reviewer').' '.'User`s Hours',
				'Second User`s Hours',
				'Total Hours'
        		);

        $menu = 'taxreport,territory_head_task_summary';
        $table_data['tax-territory-head-task-summary-table'] = array(
			'source' => 'tax-task-territory-head-summary',
			'title' => 'Territory Head Task Summary',
			'id' => 'tax-territory-head-task-summary-table',
			'form' => 'tax-territory-head-task-summary-form',
			'data' => $data
		);
		$assets = ['datatable','daterangepicker'];
		$territoryheadIds=getTerritoryHeadUserIds();
		$query_territory_head = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[2,3]); });
						$query_territory_head->whereIn('id',$territoryheadIds);
						$territory_head= $query_territory_head->get()->pluck('FullName','id')->all();

		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();

		$year =\App\TaxTask::select(DB::raw('YEAR(receive_date) as year'))
		->groupBy(DB::raw('YEAR(receive_date)'))
		->orderBy(DB::raw('YEAR(receive_date)'), 'desc')
		->get()->pluck('year')->all();

		$managers = \App\Profile::all()->pluck('full_name', 'id')->whereIn('designation_id', [1])->all(); 
		
		$clients =getTaxAdhocClient();
		$task_statuses = \App\TaxTaskStatus::all()->pluck('name','id')->all();
		return view('taxreports.territory_head_task_summary',compact('table_data','menu','assets','managers','task_categories','territory_head','clients','task_statuses','year'));
	}

	public function territoryHeadTaskSummaryLists(Request $request)
	{	   
		$rows=array();
		$is_admin = \App\Profile::where('user_id',\Auth::user()->id)->first();
	
	
		// Your Eloquent query executed by using get()
		
		
		if($request->has('territory_head') && $request->has('manager'))
		{
			
			$clients = ClientProfile::where('territory_head_id',$request->input('territory_head'))->whereIn('manager_id',$request->input('manager'))->get()->pluck('client_user_id')->all();
		}
		elseif($request->has('territory_head')){
		
			$clients = ClientProfile::where('territory_head_id',$request->input('territory_head'))->get()->pluck('client_user_id')->all();
			
		}
		elseif($is_admin->designation_id ==1)
		{
			$territoryheadIds=getTerritoryHeadUserIds();
			$clients = ClientProfile::where('territory_head_id',$territoryheadIds)->get()->pluck('client_user_id')->all();
		}
		else
		{	
			$clients = ClientProfile::where('territory_head_id',\Auth::user()->id)->get()->pluck('client_user_id')->all();
		}
	
		//	\DB::enableQueryLog(); // Enable query log
		$query = \DB::table('view_territory_head_summary');
	
		if($request->has('client_id')) {
			$query->whereIn('client_id', $request->input('client_id'));
		} else {
			$query->whereIn('client_id', $clients);
		}

        if($request->has('task_status_id'))
		{
			$query->whereIn('task_status_id', $request->input('task_status_id'));
		}
		if($request->has('year'))
		{
			// Get the current year
			$currentYear = $request->input('year');
			// First date of the year
			$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();
			// Last date of the year
			$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();

			$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
			$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31

			$query->whereBetween('receive_date',[$start_date,$end_date]);
		}
		$query->whereNotIn('client_id',[226,513,514,9]);
		$query->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'));
		/*$query->whereHas('taskSubClient', function ($q) {
			$q->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
			
		});*/
		$tasks = $query->get();
		
	
		//dd(\DB::getQueryLog($tasks));
		foreach($tasks as $taxt)
					{
						
						$status = '<span class="label" style="background:'.$taxt->status_color.'">'.$taxt->status_name.'</span>';

						$documentrttime=\DB::table('tax_time_entries')
						->where('task_id', '=',$taxt->id)
						->where('user_id', '=',$taxt->documenter_user_id)
						->sum('hour');

						$preparetime=\DB::table('tax_time_entries')
						->where('task_id', '=',$taxt->id)
						->where('user_id', '=',$taxt->preparer_user_id)
						->sum('hour');

						$reviewtime=\DB::table('tax_time_entries')
						->where('task_id', '=',$taxt->id)
						->where('user_id', '=',$taxt->reviewer_user_id)
						->sum('hour');

						$secreviewtime=\DB::table('tax_time_entries')
						->where('task_id', '=',$taxt->id)
						->where('user_id', '=',$taxt->sec_reviewer_user_id)
						->sum('hour');
				
			         	$totaltime=$documentrttime+$preparetime+$reviewtime+$secreviewtime;

						 $task_charge = '';
						 if ($taxt->charge >= 0 && $taxt->charge <= 100) {
							 if($taxt->charge ==0)
							 {
								 $task_charge = '<span class="label" style="background:#8a8a8a">Trial Job</span>';
							 }
							 else
							 {
								 $task_charge = '<span class="label" style="background:#8a8a8a">Charge ' . $taxt->charge . '</span>';
							 }	
						 } else {
							 $task_charge = '<span class="label" style="background:#8a8a8a"> </span>';
						 }
			 
						$row = array(
							'<div class="btn-group btn-group-xs">'.
							'<a href="/taxtask/'.$taxt->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
							'</div>',
							$taxt->client_full_name.' ('.$taxt->client_company_name.')',
							($taxt->subclient_name)?$taxt->subclient_name:'',
							$taxt->category_name,
							$status,
							$taxt->year,
							$task_charge,
							showDate($taxt->receive_date),
							showDate($taxt->due_date),
							$taxt->manager,
							$taxt->territory_head,
							$taxt->	documenter_user_name,
							$taxt->preparer_user_name,
							$taxt->reviewer_user_name,
							$taxt->sec_reviewer_user_name,
							round($documentrttime,2),
							round($preparetime,2),
							round($reviewtime,2),
							round($secreviewtime,2),
							round($totaltime,2)
						);
						
						$rows[] = $row;		
					}
			
		
			$list['aaData'] = $rows;
			return json_encode($list);
		
	}  
	public function fetchManager($id, Request $request)
	{
		$manager_ids = \App\ClientProfile::where('territory_head_id', $id)->groupBy('manager_id')->get()->pluck('manager_id')->all();

		$manager = \App\User::with('profile')->whereHas('profile',function($qry)use($manager_ids){
            $qry->whereIn('user_id',$manager_ids);
        })->get()->pluck('full_name','id')->all();
		
		$response = [
			'message' => $manager,
			'status' => 'success'
		]; 
		return response()->json($response, 200, ['Access-Control-Allow-Origin' => '*']);
	}
	//demo

	public function monthlyTaskSummary(){
        $data = array(
				trans('messages.option'),
        		trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client'),
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
			
				trans('messages.receive').' '.trans('messages.date'),
				trans('messages.start').' '.trans('messages.date'),
        		trans('messages.submit').' '.trans('messages.date'),
				trans('messages.clock').' '.trans('messages.status'),
        		trans('messages.manager'),
				trans('messages.user'),
				'Employee Code',
				'User`s Hours'
        		);

        $menu = 'taxreport,monthly_task_summary';
        $table_data['tax-monthly-task-summary-table'] = array(
			'source' => 'tax-task-summary',
			'title' => 'Monthly Task Summary',
			'id' => 'tax-monthly-task-summary-table',
			'form' => 'tax-monthly-task-summary-form',
			'data' => $data
		);
		/*
		$query = \App\User::with('profile')->whereHas('profile',function($qry){
            $qry->where('designation_id','3');
        });
        $managers = $query->get()->pluck('full_name_with_designation','id')->all();
		$query = getAccessibleUser();
        $users = $query->get()->pluck('full_name','id')->all();*/
		
		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
        $assets = ['datatable','daterangepicker'];

		return view('taxreports.monthly_task_summary',compact('table_data','menu','assets','task_categories'));
	}

	public function monthlyTaskSummaryLists(Request $request)
	{
	  
		$rows=array();
		
		if(!$request->has('reportmonth')){
			$list['aaData'] = array();
        	return json_encode($list);
		}
		
		$start = Carbon::now()->firstOfMonth();
        $end = Carbon::now()->endOfMonth();
        
		if($request->has('reportmonth')){
			$reportmonth = $request->input('reportmonth');
			$start = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        	$end = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
		}

		
		$timeentries = \DB::table('view_tax_task_client_time_entries')
		->select('id','client_first_name','client_last_name','client_company_name','subclient_name','category_name','receive_date','submit_date','final_submit_date','name','manager','task_user','employee_code','hour')
		->whereIn('task_category_id',$request->input('task_category_id'))
		->whereBetween('final_submit_date', [$start,$end])
		->get();
		
		$col_ids = getCustomColId($this->form);
		$values = fetchCustomValues($this->form);

		foreach($timeentries as $t){
		    
    			
    		  if(isset($t->client_first_name))
    		  {
    			if($t->id){
    			
    				$btn = '<div class="btn-group btn-group-xs">'.
    				'<a href="/taxtask/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
    			</div>';
    			}
    
    			$row = array(
    				$btn,
    				($t->id)?$t->client_first_name.' '.$t->client_last_name.' ('.$t->client_company_name.')':'',
    				($t->id)?$t->subclient_name:'',
    				($t->id)?$t->category_name:'',
    				
    				($t->id)?showDate($t->receive_date):'',
    				showDate($t->submit_date),
    				showDate($t->final_submit_date),
    			   	$t->name,
    				($t->id)?$t->manager:'',
    				($t->id)?$t->task_user:'',
    				($t->id)?$t->employee_code:'',
    				round($t->hour,2)
    			);
    			/*if($t->task){
    				$id = $t->task->id;
    				foreach($col_ids as $col_id)
    					array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
    			}*/
    			$rows[] = $row;
    		  }
		   
		}
	
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}
	//demo end
	public function monthlyTaskSummary_old(){
        $data = array(
				trans('messages.option'),
        		trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client'),
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
			
				trans('messages.receive').' '.trans('messages.date'),
				trans('messages.start').' '.trans('messages.date'),
        		trans('messages.submit').' '.trans('messages.date'),
				trans('messages.clock').' '.trans('messages.status'),
        		trans('messages.manager'),
				trans('messages.user'),
				'Employee Code',
				'User`s Hours'
        		);

        $menu = 'taxreport,monthly_task_summary';
        $table_data['tax-monthly-task-summary-table'] = array(
			'source' => 'tax-task-summary',
			'title' => 'Monthly Task Summary',
			'id' => 'tax-monthly-task-summary-table',
			'form' => 'tax-monthly-task-summary-form',
			'data' => $data
		);
		/*
		$query = \App\User::with('profile')->whereHas('profile',function($qry){
            $qry->where('designation_id','3');
        });
        $managers = $query->get()->pluck('full_name_with_designation','id')->all();
		$query = getAccessibleUser();
        $users = $query->get()->pluck('full_name','id')->all();*/
		
		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
        $assets = ['datatable','daterangepicker'];

		return view('taxreports.monthly_task_summary',compact('table_data','menu','assets','task_categories'));
	}

	public function monthlyTaskSummaryLists_old(Request $request)
	{
	   
		$rows=array();
		
		if(!$request->has('reportmonth')){
			$list['aaData'] = array();
        	return json_encode($list);
		}
		
		$start = Carbon::now()->firstOfMonth();
        $end = Carbon::now()->endOfMonth();
        
		if($request->has('reportmonth')){
			$reportmonth = $request->input('reportmonth');
			$start = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        	$end = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
		}
 
		$query = TaxTimeEntries::with('task')->whereBetween('final_submit_date', [$start,$end]);
	
		if($request->has('task_category_id')){
			$query->whereHas('task',function($q) use($request){
				$q->whereIn('task_category_id',$request->input('task_category_id'));
			});
		}	

		$timeentries = $query->get();
		
		$col_ids = getCustomColId($this->form);
		$values = fetchCustomValues($this->form);

		foreach($timeentries as $t){
		    
    			$userprofiledetail = $t->userprofiledetail;
    			$TotalHours = 0;
    			$status = '';
    			$btn = $t->id;
    			
    		  if(isset($t->task->TaskClient['full_name_with_company']))
    		  {
    			if($t->task){
    				if($t->task->task_status_id){
    					$status = '<span class="label" style="background:'.$t->task->TaskStatus->color.'">'.$t->task->TaskStatus->name.'</span>';
    				}
    				$btn = '<div class="btn-group btn-group-xs">'.
    				'<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
    			</div>';
    			}
    
    			$row = array(
    				$btn,
    				($t->task)?$t->task->TaskClient['full_name_with_company']:'',
    				($t->task)?$t->task->TaskSubClient['name']:'',
    				($t->task)?$t->task->TaskCategory['name']:'',
    				
    				($t->task)?showDate($t->task->receive_date):'',
    				showDate($t->submit_date),
    				showDate($t->final_submit_date),
    			   	$t->task_status,
    				($t->task)?$t->task->TaskClient->ClientProfile->Manager->full_name:'',
    				$userprofiledetail->first_name.' '.$userprofiledetail->last_name,
    				$userprofiledetail->employee_code,
    				round($t->hour,2)
    			);
    			/*if($t->task){
    				$id = $t->task->id;
    				foreach($col_ids as $col_id)
    					array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
    			}*/
    			$rows[] = $row;
    		  }
		   
		}
	
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}
	public function clientTimeEntryReportDemo(Request $request)
	{		
	    
		//search date
		$search_start_date = $request->input('date_start');
		$search_date_end = $request->input('date_end');
		$client_id=$request->input('client_id');
		//date convert
			if(isset($search_start_date)&& $search_start_date!=''&& isset($search_date_end)&& $search_date_end!='')
			 {	
				 $startDate = Carbon::createFromFormat('m-d-Y',$search_start_date)->format('Y-m-d').' 05:00:00';
				 $endDate= Carbon::createFromFormat('m-d-Y',$search_date_end)->addDay()->format('Y-m-d').' 04:59:59';
			 }
			 else
			 {
				 $today = Carbon::now();
				 $startDate = $today->firstOfMonth();  		
				 $start=$today->firstOfMonth();; 
				 $mytime = Carbon::now();
				 $endDate= $mytime->toDateTimeString();				
			 }
		  $designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first(); 

			 //search client
			 if($designation_id ==1  || in_array(\Auth::user()->id, config('config.client_support_user')))
			 {
				 $clients_select = \App\CustomClient::groupBy('username')->get()->pluck('full_name_with_company','id')->all();
			 }
			 else
			 { 
				$clients_select = \App\CustomClient::whereHas('clientprofile',function($qry){
					$manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
					$manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
					//$manager_ids_3 = \App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
					$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
					//$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_3), SORT_REGULAR);
					array_push($manager_ids, \Auth::user()->id);
					$qry->whereIn('manager_id',$manager_ids);
				})->get()->pluck('full_name_with_company','id')->all();
			 }	
			
			 
	    if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
         {
			if($client_id)
			{
                $clients = \App\CustomClient::groupBy('username')->whereIn('id',$client_id)->get();
			}
			else
			{
				$clients = \App\CustomClient::groupBy('username')->get();	
			}	
         }
         else
         {
			if($client_id)
			{
			
				$clients = \App\CustomClient::groupBy('username')->whereIn('id',$client_id)->get();   
			}
			else
			{
				
				$clients = \App\CustomClient::groupBy('username')->whereHas('clientprofile',function($qry){
					$manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
					$manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
					$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
					array_push($manager_ids, \Auth::user()->id);
					$qry->whereIn('manager_id',$manager_ids);
					})->get(); 
			}
				
         }
		
		$row=array();

		
		if (count($clients))
		  {
			foreach($clients as $client_task)
			{
				//task detail
				$task = \DB::table('tax_tasks')
				->select('tax_tasks.*','tax_time_entries.final_submit_date','tax_time_entries.user_id as te_user_id','tax_time_entries.hour','tax_time_entries.actual_hour')
				->join('tax_time_entries', 'tax_time_entries.task_id', '=', 'tax_tasks.id')
				->where('tax_tasks.client_id',$client_task->id)
				->whereBetween('tax_time_entries.final_submit_date',[$startDate, $endDate])
				->get();
				//$task = \App\Task::where('client_id',$client_task->id)->get();
				$timeentrycount=$task->count();
				
				
				if(count($task))
		  		 {
						foreach($task as $key => $t)
						{	
							$userProfile = \App\Profile::where('user_id',$t->te_user_id)->first();
							$taskcategory = \App\TaxTaskCategory::where('id',$t->task_category_id)->first();
						    $task_status = \App\TaxTask::find($t->id);
							$subclient=\App\SubClient::where('id',$t->subclient_id)->pluck('name')->first();
							$submit_time = date('H:i:s', strtotime($t->final_submit_date));
            				$perform_date =  showDate($t->final_submit_date);
            				if($submit_time > '00:00:00' && $submit_time < '04:59:59') {
            					$perform_date = date('Y-m-d', strtotime('-1 day', strtotime($t->final_submit_date)));
            					$perform_date =  showDate($perform_date);
            				}
            				if($t->billed ==2)
							{
								$billed="Billable";
							}
							else
							{
								$billed="Non-Billable";
							}
							$tasksa[] = array(
													'task_id'=>$t->id,	
													'sub_client_name'=>$subclient,
													'client_id'=>$t->client_id,
													'client'=>$t->client_id,
													'task_title'=>$t->title,
													'task_category'=> $taskcategory['name'],
													'memo'=>strip_tags($t->description),
													'user_id'=>$t->user_id,
													'employee_name'=>$userProfile->first_name.' '.$userProfile->last_name,
													'employee_code'=>$userProfile->employee_code,
													'final_submit_date'=>$perform_date,
													'billed'=>$billed,
													//'nextrow'=>$nextRow->final_submit_date,
													'task_status'=>$task_status->TaskStatus->name,
													'hour'=> round($t->hour, 2),
													'actual_hour'=> round($t->actual_hour, 2)
													//'count'=>$timeentrycount
												);		
						}
				 }
				 else
				 {
					$tasksa[]= null;
				 }		
				$subclient=\App\SubClient::where('id',$client_task['id'])->pluck('name')->first();
	
				$rows[] = array(
					'client_id'=>$client_task['id'],
					'client'=>$client_task->full_name_with_company,
					'sub_clinet'=>$subclient,
				);
				
			}
		 }
		 else
		 {
			$rows[]=null;
		 }	
		 	  $startDate =$search_start_date;   
		  $endDate= $search_date_end;
		return view('taxreports.tax_client_time_entry_report_demo',compact('rows','tasksa','clients','clients_select','startDate','endDate','client_id'))->render();			
	}


	public function clientTimeEntryReport(Request $request)
	{		
	    
		//search date
		$search_start_date = $request->input('date_start');
	
		$search_date_end = $request->input('date_end');
		
		$client_id=$request->input('client_id');
		//date convert
			if(isset($search_start_date)&& $search_start_date!=''&& isset($search_date_end)&& $search_date_end!='')
			 {	
				 $startDate = Carbon::createFromFormat('m-d-Y',$search_start_date)->format('Y-m-d').' 05:00:00';
				 $endDate= Carbon::createFromFormat('m-d-Y',$search_date_end)->addDay()->format('Y-m-d').' 04:59:59';
			 }
			 else
			 {
				 $today = Carbon::now();
				 $startDate = $today->firstOfMonth();  		
				 $start=$today->firstOfMonth();; 
				 $mytime = Carbon::now();
				 $endDate= $mytime->toDateTimeString();				
			 }
			 $startDate1 = Carbon::parse($startDate);
			 $datesDiff = $startDate1->diffInDays(Carbon::parse($endDate));

		  	 $designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first(); 
			 //search client
			 if($designation_id ==1  || in_array(\Auth::user()->id, config('config.client_support_user')))
			 {
				 $clients_select = \App\CustomClient::groupBy('username')->get()->pluck('full_name_with_company','id')->all(); 
			 }
			 else
			 { 
				    $clients_select = \App\CustomClient::whereHas('clientprofile',function($qry){
					$manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
					$manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
					//$manager_ids_3 = \App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
					$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
					//$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_3), SORT_REGULAR);
					array_push($manager_ids, \Auth::user()->id);
					$qry->whereIn('manager_id',$manager_ids);
				})->get()->pluck('full_name_with_company','id')->all();
			
			 }	
			
	    if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
         {
			if($client_id)
			{
				$clients_id = \App\CustomClient::groupBy('username')
				->whereIn('id', $client_id)
				->pluck('id','id')
				->toArray();
			}
			else
			{
				$clients = [];
				$clients_id = [];
			}	
         }
         else
         {
			if($client_id)
			{
				$clients_id = \App\CustomClient::groupBy('username')
				->whereIn('id', $client_id)
				->pluck('id','id')
				->toArray();
			}
			else
			{
					$clients = [];
					$clients_id = [];
			}
				
         }		
		 $tasksa = [];  // Initialize at the start
		 $rows = [];
		 if($datesDiff > 30){
			// IF selected dates have more than 31 days different, Download CSV of that data
			// START CODE FOR CSV DOWNLOAD
			header('Content-Type: text/csv; charset=UTF-8');
			header('Content-Disposition', 'attachment; filename=client_time_entries_data.csv');

			
			// Open output stream for writing
			$output = fopen('php://output', 'w');

			fputcsv($output, ['Client Name', 'Employee Code', 'Employee Name', 'Sub Client Name', 'Sub Project Name', 'Submit Date', 'Task Status', 'Billable', 'Hour', 'Actual Hour', 'Memo']);


			$task = \DB::table('view_tax_task_client_time_entries')
				->select([
					'id as task_id',
					'subclient_name as sub_client_name',
					'client_id',
					'title as task_title',
					'category_name as task_category',
					'description as memo',
					'user_id',
					'task_user as employee_name',
					'employee_code',
					'name as task_status',
					DB::raw("CONCAT(CONCAT(client_first_name, ' ', client_last_name), ' (', client_company_name,')') AS client_full_name"),
					'hour',
					'actual_hour',
					DB::raw("CASE 
					WHEN billed = 2 THEN 'Billable'
					ELSE 'Non-Billable'
					END AS billed"),
						DB::raw('CASE 
						WHEN TIME(STR_TO_DATE(final_submit_date, "%Y-%m-%d %H:%i:%s")) BETWEEN "00:00:00" AND "04:59:59" 
						THEN DATE_SUB(DATE(STR_TO_DATE(final_submit_date, "%Y-%m-%d %H:%i:%s")), INTERVAL 1 DAY)
						ELSE DATE(STR_TO_DATE(final_submit_date, "%Y-%m-%d %H:%i:%s"))
					END AS final_submit_date')
					])	
				->whereIn('client_id',$clients_id)
				->whereBetween('final_submit_date', [$startDate, $endDate])
				->orderBy('client_first_name', 'asc')
				->get();

			foreach ($task as $t) {
				fputcsv($output, [
					$t->client_full_name,
					$t->employee_code,
					$t->employee_name,
					$t->sub_client_name,
					$t->task_category,
					"\t" . date('m-d-Y', strtotime($t->final_submit_date)),
					$t->task_status,
					$t->billed,
					round($t->hour,2),
					round($t->actual_hour,2),
					strip_tags($t->memo)
				]);
			}	

			fclose($output);
			exit(); 
			// END CODE FOR CSV DOWNLOAD
		 }else{
			$task = \DB::table('view_tax_task_client_time_entries')
				->select([
					'id as task_id',
					'subclient_name as sub_client_name',
					'client_id',
					'title as task_title',
					'category_name as task_category',
					'description as memo',
					'user_id',
					'task_user as employee_name',
					'employee_code',
					'name as task_status',
					DB::raw("CONCAT(CONCAT(client_first_name, ' ', client_last_name), ' (', client_company_name,')') AS client_full_name"),
					'hour',
					'actual_hour',
					DB::raw("CASE 
					WHEN billed = 2 THEN 'Billable'
					ELSE 'Non-Billable'
					END AS billed"),
						DB::raw('CASE 
						WHEN TIME(STR_TO_DATE(final_submit_date, "%Y-%m-%d %H:%i:%s")) BETWEEN "00:00:00" AND "04:59:59" 
						THEN DATE_SUB(DATE(STR_TO_DATE(final_submit_date, "%Y-%m-%d %H:%i:%s")), INTERVAL 1 DAY)
						ELSE DATE(STR_TO_DATE(final_submit_date, "%Y-%m-%d %H:%i:%s"))
					END AS final_submit_date')
					])	
				->whereIn('client_id',$clients_id)
				->whereBetween('final_submit_date', [$startDate, $endDate])
				->orderBy('client_first_name', 'asc')
				->get()->toArray();
				$tasksa = $task;
     	}		 	
		$startDate =$search_start_date;   
		$endDate= $search_date_end;
		return view('taxreports.tax_client_time_entry_report',compact('rows','tasksa','clients','clients_select','startDate','endDate','client_id'))->render();			
	}
	public function employeeTaskSummary(){
        $data = array(
                'Option',
                'Year',
                trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
        		trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client') ,
        		trans('messages.description'),
				trans('messages.submit').' '.trans('messages.date'),
        		'Actual Hrs spent',
                'Effective Hrs',
        		);

        $menu = 'tax_employee_task_summary';
        $table_data['tax-employee-task-summary-table'] = array(
			'source' => 'tax-employee-task-summary',
			'title' => 'tax-employee task summary',
			'id' => 'tax-employee-task-summary-table',
			'form' => 'tax-employee-task-summary-form',
			'data' => $data
		);
        $assets = ['datatable'];
		return view('taxreports.emp_time_history',compact('table_data','menu','assets'));
	}
	public function employeeTaskSummaryLists(Request $request)
	{
		$rows=array();
		
		    $start_date_start=$request->input('start_date_start');
			$start_date_end=$request->input('start_date_end');
			
			$start = Carbon::now()->firstOfMonth();
            $end = Carbon::now()->endOfMonth();

		if($request->has('start_date_start') && $request->has('start_date_end')){
			
		    $start = convertDate($request->input('start_date_start')).' 05:00:00'; 
			$endDate = convertDate($request->input('start_date_end')).' 04:59:59';
			$end   = Carbon::parse($endDate)->addDay();
			
		
		}

            $timeEntryDate = $request->input('timeEntryDate');
            $timeEntryDate = date('Y-m-d', strtotime($timeEntryDate));
            $user_id =  \Auth::user()->id;
            $query = \App\TaxTimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date',[$start,$end])->orderBy('final_submit_date', 'desc');
            $timeentries = $query->get();
            
			
               
			foreach($timeentries as $t)
			{
			    $option =  $title= $taskClient=$TaskSubClient=$description='';
                if(!in_array($t->task->client_id, config('config.unison_tax_client_id'))){
                    $option = '<div class="btn-group btn-group-xs"><a href="/taxtask/'.$t->task_id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>';
                } 
                if(isset($t->task->title)){$title=$t->task->title; }
    			if(isset($t->task->taskClient->full_name_with_company)){$taskClient=$t->task->taskClient->full_name_with_company;}
    			if(isset($t->task->TaskSubClient->name)){$TaskSubClient=$t->task->TaskSubClient->name;}
    			if(isset($t->task->description)){$description=$t->task->description;}
    			
				$row = array(
				    $option,
				    $t->task->taskYear,
				    $t->task->TaskCategory->name,
					$taskClient,
					$TaskSubClient,
        			$description,
					date('m-d-Y', strtotime($t->final_submit_date)),
					round($t->actual_hour,2),
					round($t->hour,2)			
				);
				$rows[] = $row;		
			}
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}
	public function employeeTodayTimeEntry(){
		$menu = 'employee-today-time-entry';
		return view('taxreports.emp_today_time_entry',compact( 'menu'));
	}
	/*** 
	 * 
	 * Ajax Method
	 * ***/
	public function timeEntryTotal($id, Request $request){
		if($request->has('todaydate')) $todaydate= $request->input('todaydate');
		$startdatetime = Carbon::now()->format('Y-m-d 05:00:00');
		$enddatetime = Carbon::now()->addDays(1)->format('Y-m-d 04:59:59');
		if(date('H:i:s') > '00:00:00' && date('H:i:s') < '04:59:59') {
			$startdatetime = Carbon::now()->subDays(1)->format('Y-m-d 05:00:00');
			$enddatetime = Carbon::now()->addDay()->format('Y-m-d 04:59:59');
		}

		$todayTimeEntries = \App\TimeEntries::selectRaw('sum(hour) as todayhrs')->where('user_id',$id)
						->whereBetween('final_submit_date',[$startdatetime,$enddatetime])
						->groupBy('user_id')
						->first();
		$todayhrs = $totalmin = 0;
		if($todayTimeEntries){
			$todayhrs = $todayTimeEntries->todayhrs;
			$hours = floor($todayhrs);
			$mins = round(($todayhrs - $hours) * 60);
			$hoursmin = $hours * 60;
			$totalmin = $hoursmin + $mins;
		}
		$TaxtodayTimeEntries = \App\TaxTimeEntries::selectRaw('sum(hour) as todayhrs')->where('user_id',$id)
						->whereBetween('final_submit_date',[$startdatetime,$enddatetime])
						->groupBy('user_id')
						->first();
		$todayhrsT =  $totalminT = 0;				
		if($TaxtodayTimeEntries){
			$todayhrsT = $TaxtodayTimeEntries->todayhrs;
			$hoursT = floor($todayhrsT);
			$minsT = round(($todayhrsT - $hoursT) * 60);
			$hoursminT = $hoursT * 60;
			$totalminT = $hoursminT + $minsT;
		}
		$todayhrs = $todayhrs + $todayhrsT;
		$totalmin = $totalmin + $totalminT;
        
        $response = ['todayhrs' => round($todayhrs,2),  'totalmin'=>$totalmin, 'status' => 'success'];
        
		return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	}

	public function controlSheet(){


		$queryTask = DB::table('tax_tasks AS t')
		->select('t.*', 'cp.first_name as personfname', 'cp.manager_id as manager_id','cp.territory_head_id as territory_head_id')
		// Join to get client user's profile data
		->join('client_users as cu', 't.client_id', '=', 'cu.id')
		// Join to get subclient data
		->join('client_subclients as sc', 't.subclient_id', '=', 'sc.id')
		// Join to get client's profile details like first_name, last_name, and title
		->join('client_profiles as cp', 'cu.id', '=', 'cp.client_user_id')
		// Exclude specific clients based on the configuration
		->whereNotIn('t.client_id', config('config.unison_tax_practice_client_id'))
		
		->orderBy('t.id', 'DESC');
		//->where('t.id','=','3127');
		//->limit(500);
		
	    $allowTasks = $queryTask->get();
		$total_preparation_time=0;
		foreach($allowTasks as $tasks)
		{
			$task = \App\TaxTask::find($tasks->id);

			$manager = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[1,2,3,4,5]); });
			$manager->where('id',$tasks->manager_id);
		    $manager= $manager->get()->pluck('full_name_with_designation')->all();

			$territoryHeadUsers = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[1,2,3,4,5]); });
			$territoryHeadUsers->where('id',$tasks->territory_head_id);
		   	$territoryHeadUsers= $territoryHeadUsers->get()->pluck('full_name_with_designation')->all();
			
			if(!empty($territoryHeadUsers))
			{
				$territoryHeadUsers=$territoryHeadUsers[0];
			}
			else
			{
				$territoryHeadUsers='';
			}

			// Documenter

			$user_documenter = '';
			$documenter_user_id='';

			foreach($task->user_documenter as $user){
				$user_documenter .= $user->full_name;
				$documenter_user_id = $user->id;
			}
			// Documenter End

			// Preparer
			$user_preparer = '';
			$preparer_user_id='';
			foreach($task->taxuser as $user){
				$user_preparer .= $user->full_name;
				$preparer_user_id = $user->id;
			}
			
			// Preparer End
			// Reviewer
			$user_list_re = '';
			$user_list_second_re='';
			$review_1_user_id=0;
			$review_2_user_id=0;
			foreach($task->user_review as $user){
				if($user->pivot->type ==0)
				{
					$user_list_re = $user->full_name;
					$review_1_user_id = $user->id;
				}
				if($user->pivot->type ==1)
				{
					$user_list_second_re = $user->full_name;
					$review_2_user_id = $user->id;
				}
			}

			if($user_list_second_re !='')
			{
				$review_user= '1. '.$user_list_re.' 2. '.$user_list_second_re;
			}
			else
			{
				$review_user= $user_list_re;
			}

				// Reviewer end

			$results = DB::table('tax_time_entries')
				->select('user_id', 'status_cycle', 'task_status','final_submit_date','submit_date', DB::raw('SUM(hour) as total_hours'))
				->where('task_id', $task->id)
				->groupBy('user_id', 'task_status', 'status_cycle')
				->get();

				$document_time=0;
				$documenter_date='';

				$preparer_time=0;
				$preparer_date='';

				$reviewer_time=0;
				$reviewer_date='';

				$document_time1=0;
				$documenter_date1='';

				$preparer_time1=0;
				$preparer_date1='';
				$update_received_date1='';
				
				$reviewer_time1=0;
				$reviewer_date1='';
				$update_received_date2='';

				$document_time2=0;
				$documenter_date2='';

				$preparer_time2=0;
				$preparer_date2='';

				$reviewer_time2=0;
				$reviewer_date2='';

				foreach($results as $result)
				{
					//documenter 
					//normal return
					if($result->task_status=='Documentation' && $result->status_cycle==0)
					{
						$document_time = $result->total_hours;
						$documenter_date=$result->final_submit_date;
					}
					//update1 return
					if($result->task_status=='Documentation' && $result->status_cycle==1)
					{
						$document_time1 = $result->total_hours;
						$documenter_date1=$result->final_submit_date;
						
					}
					//update2 return
					if($result->task_status=='Documentation' && $result->status_cycle==2)
					{
						$document_time2 = $result->total_hours;
						$documenter_date2=$result->final_submit_date;
					}

					//preparer
					//normal return
					if($result->task_status=='In preparation' && $result->status_cycle==0)
					{
						$preparer_time = $result->total_hours;
						$preparer_date=$result->final_submit_date;
					}
					//update1 return
					if($result->task_status=='In preparation' && $result->status_cycle==1)
					{
						$preparer_time1 = $result->total_hours;
						$preparer_date1=$result->final_submit_date;
						$update_received_date1=$result->submit_date;
					}
					//update2 return
					if($result->task_status=='In preparation' && $result->status_cycle==2)
					{
						$preparer_time2 = $result->total_hours;
						$preparer_date2=$result->final_submit_date;
						$update_received_date2=$result->submit_date;
					}

					//reviewer
					//normal return
					if($result->task_status=='In Review' && $result->status_cycle==0)
					{
						$reviewer_time = $result->total_hours;
						$reviewer_date=$result->final_submit_date;
					}
					//update1 return
					if($result->task_status=='In Review' && $result->status_cycle==1)
					{
						$reviewer_time1 = $result->total_hours;
						$reviewer_date1=$result->final_submit_date;
					}
					//update2 return
					if($result->task_status=='In Review' && $result->status_cycle==2)
					{
						$reviewer_time2 = $result->total_hours;
						$reviewer_date2=$result->final_submit_date;
					}

				}

			$tat=$document_time + $preparer_time + $reviewer_time;
			$tat1=$document_time1 + $preparer_time1 + $reviewer_time1;
			$tat2=$document_time2 + $preparer_time2 + $reviewer_time2;

			$total_time = $tat + $tat1 + $tat2;
			$rows[] = array(
				'task_id'=>$task->id,
				'firm_name'=>$task->TaskClient->full_name_with_company,
				'cpa_name'=>$task->TaskClient->full_name,
				'manager'=>$manager[0],
				'territoryHead'=>$territoryHeadUsers,
				'sub_client'=>$task->TaskSubClient->name,
				'comment'=>$task->description,
				'return_type'=>$task->TaskCategory->name,
				'tax_year'=>$task->taskYear,
				'receive_date'=>showDate($task->receive_date),
				'due_date'=>showDate($task->due_date),
				'status'=>$task->TaskStatus->name,
				'user_documenter'=>$user_documenter,
				'document_time'=>round($document_time,2),
				'documenter_date'=>showDate($documenter_date),
				'user_preparer'=>$user_preparer,
				'preparer_time'=>round($preparer_time,2),
				'preparer_date'=>showDate($preparer_date),
				'review_user'=>$review_user,
				'reviewer_time'=>round($reviewer_time,2),
				'reviewer_date'=>showDate($reviewer_date),
				'sent_to_client'=>showDate($task->complete_date),
				'1st_update_received_date'=>showDate($update_received_date1),
				'1st_update_preparation_date'=>showDate($preparer_date1),
				'1st_update_preparation_time'=>round($preparer_time1,2),
				'1st_update_review_date'=>showDate($reviewer_date1),
				'1st_update_review_time'=>round($reviewer_time1,2),
				'1st_updatesent_to_client_date'=>showDate($preparer_date1),
				
				'2st_update_received_date'=>showDate($update_received_date2),
				'2st_update_preparation_date'=>showDate($update_received_date2),
				'2st_update_preparation_time'=>round($preparer_time2,2),
				'2st_update_review_date'=>showDate($reviewer_date2),
				'2st_update_review_time'=>round($reviewer_time2,2),
				'2st_updatesent_to_client_date'=>showDate($preparer_date2),
				'tat'=>round($tat,2),
				'tat1'=>round($tat1,2),
				'tat2'=>round($tat2,2),
				'total_time'=>round($total_time,2),
			);
		}

		
	    return view('taxreports.controlsheet',compact('rows'))->render();		
	}
}

?>