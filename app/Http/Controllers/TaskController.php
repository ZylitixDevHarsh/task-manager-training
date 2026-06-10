<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;
use App\Http\Requests\PastManualEntryRequest;
use App\Task;
use App\TaskStatus;
use App\TimeEntries;
use App\TimeEntriesTransactions;
use Entrust;
use Validator;
use Carbon\Carbon;
use DB;

Class TaskController extends Controller{
    use BasicController;
	
	public function __construct() {
        ini_set('max_execution_time', 5000);
        set_time_limit(5000);
    }
    protected $form = 'task-form';

	public function index(){

		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		
		$getAccountAccessType=getAccountAccessType(\Auth::user()->id);

		if($getAccountAccessType==2)
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
			
		$data = array(
	        		trans('messages.option'),
					trans('messages.title'),
					trans('messages.client'),
					trans('messages.sub').' '.trans('messages.client'),
	        		trans('messages.status'),
	        		trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
	        	    'No. of transactions',
	        		trans('messages.priority'),
					trans('messages.period').' '.trans('messages.end').' '.trans('messages.date'),
					trans('messages.receive').' '.trans('messages.date'),
	        		trans('messages.due').' '.trans('messages.date'),
	        		trans('messages.complete').' '.trans('messages.date'),
					trans('messages.billed_status'),
					'Frequency',
	        		trans('messages.user'),
					'Spending Hrs.',
					'Actual Hrs'
        		);

		$data = putCustomHeads($this->form, $data);
		//array_push($data, 'Spending Hrs.');
		$table_data['task-table'] = array(
				'source' => 'task',
				'title' => 'Task List',
				'id' => 'task_table',
				'data' => $data,
				'form' => 'task-filter-form'
			);

		$task_categories = \App\TaskCategory::whereNotIn('id',[14])->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::pluck('name','id')->all();
		$task_statuses = \App\TaskStatus::pluck('name','id')->all();
		$task_frequency = \App\TaskFrequency::pluck('name','id')->all();
		
		$clients=getClient();
		$clients[9] = 'Unison Globus (Internal - Admin)';
		$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
		$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
		$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
		$users = \App\User::whereIn('id',$users)->where('status', 'active')->get()->pluck('full_name_with_designation','id')->all();
		
		//$review_user = \App\TeamUser::groupBy('team_leader_id')->pluck('team_leader_id')->toArray();
		$review_user = \App\User::where('status', 'active')
			->whereHas('profile', function ($q) {
				$q->where('designation_id', '!=', 1);
			})
			->get()
			->pluck('full_name_with_designation', 'id')
			->all();
       // $query = getAccessibleUser();
       // $users = $query->get()->pluck('full_name_with_designation','id')->all();
        $title=\App\TaskList::groupBy('name')->pluck('name','id')->all();
		/*if(count($users)<=0){
		    $users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;  
		}*/
		$selected_user = [];
		$users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'task';
		return view('task.index',compact('table_data','assets','menu','review_user','task_categories','task_priorities','users', 'selected_user', 'task_statuses',  'task_frequency', 'clients','title'));
	}
    
	public function autocomplete(Request $request)
    {
         $data = \App\TaskList::select("name as value", "id")
                    ->where('name', 'LIKE', '%'. $request->get('search'). '%')
                    ->get();
        return response()->json($data);
    }
	public function lists(Request $request){
			
		$columns = array( 
			0=>'vt.id',
			1=>'vt.title',
			2=>'vt.client_first_name',
			3=>'vt.subclient_name',
			4=>'vt.status_name',
			5=>'vt.category_name',
			6=>'vt.no_transaction',
			7=>'vt.priority_name',
			8=>'vt.period_end_date',
			9=>'vt.receive_date',
			10=>'vt.due_date',
			11=>'vt.complete_date',
			12=>'vt.billed',
			13=>'vt.user_id',
			14=>'vt.total_spent_hours',
			15=>'vt.actual_spent_hours',
		);
		$taskArray = [0,1,2,3,4,5,6,7,8,9,10,12,13,14,15];
		$taskArrayClient = [1,2];
		$orderColumns=$request->input('order.0.column');
		$orderDir=$request->input('order.0.dir');
		$searchValue=$request->input('search.value');
		$start=$request->input('start');
		$orderLength=$request->input('length');
		$orderDraw=$request->input('draw');
		$totalRecords =  0;
		$InputData = array();
		if($request->has('form')){
			$form = $request->input('form');
			foreach($form as $f){
				$name = $f['name'];
				if(strpos($name, '[]')){
					$name = str_replace("[]","",$name);
					$InputData[$name][] = $f['value'];
				}else{
					$InputData[$name] = $f['value'];
				}
			}
			//$result = array_column($form, 'value', 'name');
		}
	
		$query = DB::table('view_task as vt')
		->select('vt.id','vt.title','vt.client_first_name','vt.task_frequency','vt.user_id','vt.client_last_name','vt.client_company_name','vt.subclient_name','vt.status_color','vt.status_name','vt.category_name','vt.no_transaction','vt.period_end_date','vt.receive_date','vt.due_date','vt.complete_date','vt.priority_color','vt.priority_name','vt.billed','vt.assign_task_users','vt.assign_task_user_ids','vt.total_spent_hours','vt.actual_spent_hours')
		->whereNotNull('vt.id')
		->leftJoin('task_user as tu', 'vt.id', '=', 'tu.task_id');
		
			if (Entrust::can('manage-all-task')) {
				// No additional filters needed for "manage-all-task" permission
			} elseif (Entrust::can('manage-subordinate-task')) {
				$users = \App\TeamUser::where('team_leader_id', \Auth::user()->id)
					->groupBy('user_id')
					->pluck('user_id')
					->toArray();
				$users_2 = \App\TeamUser::whereIn('team_leader_id', $users)
					->groupBy('user_id')
					->pluck('user_id')
					->toArray();
			
				$subordinate_users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
				array_push($subordinate_users, \Auth::user()->id); // Add current user to the list
			
				$query->where(function ($q) use ($subordinate_users) {
					$q->whereIn('tu.user_id', $subordinate_users)
					->orWhere('vt.user_id', \Auth::user()->id)
					->orWhere('vt.manager_id', \Auth::user()->id);
				});
			} else {
				$query->where(function ($q) {
					$q->where('tu.user_id', \Auth::user()->id)
					->orWhere('vt.user_id', \Auth::user()->id)
					->orWhere('vt.manager_id', \Auth::user()->id);
				});
			}

			
			if($request->has('task_priority_id'))
				$query->whereIn('vt.task_priority_id',$request->input('task_priority_id'));
			if($request->has('user_id'))
			
					$query->whereIn('vt.user_id',$request->input('user_id'));

			if($request->has('type') && $request->input('type') == 'owned')
				$query->where('vt.user_id',\Auth::user()->id);
			elseif($request->has('type') && $request->input('type') == 'assigned')
				$query->whereIn('vt.assign_task_users',\Auth::user()->id);
				
		  if(array_key_exists("task_category_id",$InputData) && is_array($InputData['task_category_id']) && count($InputData['task_category_id']))
				$query->whereIn('vt.task_category_id',$InputData['task_category_id']);
			
			if(array_key_exists("user_id",$InputData) && is_array($InputData['user_id']) && count($InputData['user_id']) )
				$query->whereIn('vt.user_id',$InputData['user_id']);
			
			if(array_key_exists("task_priority_id",$InputData) && is_array($InputData['task_priority_id']) && count($InputData['task_priority_id']) )
				$query->whereIn('vt.task_priority_id',$InputData['task_priority_id']);
			
			if(array_key_exists("client_id",$InputData) && $InputData['client_id'])
				$query->where('vt.client_id',$InputData['client_id']);
					
			if(array_key_exists("task_status_id",$InputData) && is_array($InputData['task_status_id']) && count($InputData['task_status_id']))
				$query->whereIn('vt.task_status_id',$InputData['task_status_id']);	
			
			if(array_key_exists("receive_date_start",$InputData) && $InputData['receive_date_start'] && array_key_exists("receive_date_end",$InputData) && $InputData['receive_date_end'] )
				$query->whereBetween('vt.receive_date',[convertDate($InputData['receive_date_start']),convertDate($InputData['receive_date_end'])]);
			
			if(array_key_exists("start_date_start",$InputData) && $InputData['start_date_start'] && array_key_exists("start_date_end",$InputData) && $InputData['start_date_end'] )
				$query->whereBetween('vt.start_date',[convertDate($InputData['start_date_start']),convertDate($InputData['start_date_end'])]);
			
			if(array_key_exists("due_date_start",$InputData) && $InputData['due_date_start'] && array_key_exists("due_date_end",$InputData) && $InputData['due_date_end'] )
				$query->whereBetween('vt.due_date',[convertDate($InputData['due_date_start']),convertDate($InputData['due_date_end'])]);
			
			if(array_key_exists("complete_date_start",$InputData) && $InputData['complete_date_start'] && array_key_exists("complete_date_end",$InputData) && $InputData['complete_date_end'] )
				$query->whereBetween('vt.complete_date',[convertDate($InputData['complete_date_start']),convertDate($InputData['complete_date_end'])]);
				
			if(array_key_exists("billed_id",$InputData) && $InputData['billed_id'])
			{
				$query->where('vt.bill','=',$InputData['billed_id']);	
			}

			if($orderDir && $orderColumns && in_array($orderColumns, $taskArray)){
				$query->orderBy($columns[$orderColumns], $orderDir);
			}else{
				$query->orderBy('vt.period_end_date', 'asc');
			}

			if($searchValue){
				if ($searchValue == trim($searchValue) && str_contains($searchValue, ' ')) {
					$searchArray = explode(" ",$searchValue);
					foreach($searchArray as $search_key){
						$query->where(function($q) use($search_key){
							$q->where('vt.title', 'like', '%'.$search_key.'%');
							$q->orWhere('vt.task_user', 'like', '%'.$search_key.'%');
							$q->orWhere('vt.assign_task_users', 'like', '%'.$search_key.'%');
							$q->orWhere('vt.client_company_name', 'like', '%'.$search_key.'%');
							$q->orWhere('vt.client_first_name', 'like', '%'.$search_key.'%');
							$q->orWhere('vt.client_last_name', 'like', '%'.$search_key.'%');
							$q->orWhere('vt.subclient_name', 'like', '%'.$search_key.'%');
							$q->orWhere('vt.billed', 'like', $search_key);
							$q->orWhere('vt.task_frequency', 'like', $search_key);
							
						});
					}
				}else{	
					$query->where(function($q) use($searchValue){
						$q->where('vt.title', 'like', '%'.$searchValue.'%');
						$q->orWhere('vt.task_user', 'like', '%'.$searchValue.'%');
						$q->orWhere('vt.assign_task_users', 'like', '%'.$searchValue.'%');
						$q->orWhere('vt.client_company_name', 'like', '%'.$searchValue.'%');
						$q->orWhere('vt.client_first_name', 'like', '%'.$searchValue.'%');
						$q->orWhere('vt.client_last_name', 'like', '%'.$searchValue.'%');
						$q->orWhere('vt.subclient_name', 'like', '%'.$searchValue.'%');
						$q->orWhere('vt.billed', 'like', $searchValue);
						$q->orWhere('vt.task_frequency', 'like', $searchValue);
					});
				}
		    }
		$totalRecords = $query->count('vt.id');
		if($orderLength!= '-1'){
			
			$tasks = $query->offset($start)->limit($orderLength)->get();
		}else{
			$tasks = $query->get();
		}
		
		$rows = array();
		foreach($tasks as $task){
			
			$status = '<span class="label" style="background:'.$task->status_color.'">'.$task->status_name.'</span>';
			$user_list = '';
			$assign_task_users = explode(',', $task->assign_task_users);
		
			foreach ($assign_task_users as $index => $user) {
				$user = trim($user); 
				$no = $index + 1 ;
				$user_list .= $no.'. '. htmlspecialchars($user) . '<br>'; 
			}
				
			$row = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/task/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				(Entrust::can('edit-task') ? '<a href="#" data-href="/task/'.$task->id.'/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-task') ? delete_form(['task.destroy',$task->id]) : '').
				'</div>',
				$task->title,
				$task->client_first_name.' '.$task->client_last_name.' ('.$task->client_company_name.')',
				$task->subclient_name,
				$status,
				$task->category_name,
			    $task->no_transaction,
				'<span class="label" style="background:'.$task->priority_color.'">'.$task->priority_name.'</span>',
				showDate($task->period_end_date),
				showDate($task->receive_date),
				showDate($task->due_date),
				showDate($task->complete_date),
				$task->billed,
				$task->task_frequency,
				$user_list,
				round($task->total_spent_hours,2),
				
				round($task->actual_spent_hours,2),
				''
				);
			
			
			//array_push($row,isset($task->wrkhours) ? $task->wrkhours : '');

			$rows[] = $row;
        }
		$json_data = array(
			"draw"            => $request->input('draw'),
			"recordsTotal"    => intval($totalRecords),  
			"recordsFiltered" => intval($totalRecords),
			"data"            => $rows   // total data array
		);
        //$list['aaData'] = $rows;
        return json_encode($json_data);
	  

	}
	
    public function completed(){

		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));

		$data = array(
	        		trans('messages.option'),
					trans('messages.title'),
					trans('messages.client'),
					trans('messages.sub').' '.trans('messages.client'),
	        		trans('messages.status'),
	        		trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
	        	
	        		trans('messages.priority'),
					trans('messages.period').' '.trans('messages.end').' '.trans('messages.date'),
					trans('messages.receive').' '.trans('messages.date'),
	        		trans('messages.due').' '.trans('messages.date'),
	        		trans('messages.complete').' '.trans('messages.date'),
					trans('messages.billed_status'),
	        		trans('messages.user'),
					'Spending Hrs.'
        		);

		$data = putCustomHeads($this->form, $data);
		//array_push($data, 'Spending Hrs.');
		$table_data['task-completed-table'] = array(
				'source' => 'task/completed',
				'title' => 'Completed Task List',
				'id' => 'task_table',
				'data' => $data,
				'form' => 'task-filter-form'
			);

		$task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
		$task_statuses = \App\TaskStatus::all()->pluck('name','id')->all();
		$task_frequency = \App\TaskFrequency::all()->pluck('name','id')->all();
		$clients = \App\CustomClient::all()->pluck('full_name_with_company_manager','id')->all();
        $query = getAccessibleUser();
        $users = $query->get()->pluck('full_name_with_designation','id')->all();
		
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'task-completed';
		return view('task.completed',compact('table_data','assets','menu','task_categories','task_priorities','users', 'task_statuses', 'task_frequency', 'clients'));
	}

    public function completed_lists(Request $request){

		
			if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
			
			$columns = array( 
				0 =>'tasks.id', 
				1 => 'tasks.title',
				2=> 'client_profiles.first_name',
				3=>'client_subclients.name', 
				4 => 'task_status.name',
				5=> 'task_categories.name',
				6=>'task_priorities.name',
				7=>'tasks.period_end_date',
				8=>'tasks.receive_date',
				9=>'tasks.due_date',
				10=>'tasks.complete_date',
				11=>'tasks.billed',
				12=>'tasks.user_id',
				13=>'tasks.id'
			);	
			$start=$request->input('start');
			$orderLength=$request->input('length');
			
			$taskArray = [0,1,2,3,4,5,6,7,8,9,10,12,13];
			$taskArrayClient = [1,2];
			$orderColumns=$request->input('order.0.column');
			$orderDir=$request->input('order.0.dir');
			$searchValue=$request->input('search.value');
		
			$orderDraw=$request->input('draw');
			$totalRecords =  0;
			$InputData = array();
		
			if($request->has('form')){
				$form = $request->input('form');
				
				foreach($form as $f){
					$name = $f['name'];
					if(strpos($name, '[]')){
						$name = str_replace("[]","",$name);
						$InputData[$name][] = $f['value'];
					}else{
						$InputData[$name] = $f['value'];
					}
				}
			}	
        
        
        	
        
        	
        	$query =$this->fetchTask();
        	$totalRecords = count($query);
        	if(array_key_exists("user_id",$InputData) && $InputData['user_id'] && count($InputData['user_id'])){
        		$query = \App\Task::where(function($q) use($InputData){
        			$q->where(function($q1) use($InputData){
        				$q1->whereHas('user', function($q2) use($InputData){
        					$q2->whereIn('user_id',$InputData['user_id']);
        				});
        			});
        		});
        	}	
        
		$query->select('tasks.id','tasks.title','tasks.complete_date','tasks.due_date','tasks.receive_date','tasks.period_end_date','tasks.billed','client_profiles.first_name','client_profiles.last_name','client_profiles.title as client_company_name','client_subclients.name AS subclient_name','task_status.name as status_name','task_status.color as status_color','task_categories.name as category_name','task_priorities.name as priority_name');
		$query->leftJoin('client_profiles', 'tasks.client_id', '=', 'client_profiles.client_user_id');
		$query->leftJoin('client_subclients', 'tasks.subclient_id', '=', 'client_subclients.id');
		$query->leftJoin('task_status', 'tasks.task_status_id', '=', 'task_status.id');
		$query->leftJoin('task_categories', 'tasks.task_category_id', '=', 'task_categories.id');
		$query->leftJoin('task_priorities', 'tasks.task_priority_id', '=', 'task_priorities.id');
		$query->whereNotIn('tasks.client_id',config('config.unison_tax_practice_client_id'));
		$query->where('tasks.task_status_id',3);
        
        if(array_key_exists("task_category_id",$InputData) && is_array($InputData['task_category_id']) && count($InputData['task_category_id']))
        	$query->whereIn('tasks.task_category_id',$InputData['task_category_id']);
        
        if(array_key_exists("task_priority_id",$InputData) && is_array($InputData['task_priority_id']) && count($InputData['task_priority_id']) )
        	$query->whereIn('tasks.task_priority_id',$InputData['task_priority_id']);
        
        if(array_key_exists("client_id",$InputData) && $InputData['client_id'])
        	$query->where('tasks.client_id',$InputData['client_id']);
        		
        if(array_key_exists("task_status_id",$InputData) && is_array($InputData['task_status_id']) && count($InputData['task_status_id']))
        	$query->whereIn('tasks.task_status_id',$InputData['task_status_id']);	
        
        if(array_key_exists("receive_date_start",$InputData) && $InputData['receive_date_start'] && array_key_exists("receive_date_end",$InputData) && $InputData['receive_date_end'] )
        	$query->whereBetween('tasks.receive_date',[convertDate($InputData['receive_date_start']),convertDate($InputData['receive_date_end'])]);
        
        if(array_key_exists("start_date_start",$InputData) && $InputData['start_date_start'] && array_key_exists("start_date_end",$InputData) && $InputData['start_date_end'] )
        	$query->whereBetween('tasks.start_date',[convertDate($InputData['start_date_start']),convertDate($InputData['start_date_end'])]);
        
        if(array_key_exists("due_date_start",$InputData) && $InputData['due_date_start'] && array_key_exists("due_date_end",$InputData) && $InputData['due_date_end'] )
        	$query->whereBetween('tasks.due_date',[convertDate($InputData['due_date_start']),convertDate($InputData['due_date_end'])]);
        
        if(array_key_exists("complete_date_start",$InputData) && $InputData['complete_date_start'] && array_key_exists("complete_date_end",$InputData) && $InputData['complete_date_end'] )
        	$query->whereBetween('tasks.complete_date',[convertDate($InputData['complete_date_start']),convertDate($InputData['complete_date_end'])]);
        	
        if(array_key_exists("billed_id",$InputData) && $InputData['billed_id'])
        {
        	$query->where('tasks.billed','=',$InputData['billed_id']);	
        }

		if($orderDir && $orderColumns && in_array($orderColumns, $taskArray)){
        	$query->orderBy($columns[$orderColumns], $orderDir);
        }else{
        	$query->orderBy('due_date', 'asc');
        }

		if($searchValue){
			if ($searchValue == trim($searchValue) && str_contains($searchValue, ' ')) {
				$searchArray = explode(" ",$searchValue);

				$TaskId_Userwise = DB::table('task_user AS ttu')->select('ttu.task_id')
							->join('profiles as usrp', 'ttu.user_id', '=', 'usrp.user_id');
				
				foreach($searchArray as $search_key){
					$TaskId_Userwise->where(function($q1) use($search_key){
						$q1->where('usrp.first_name', 'like', '%'.$search_key.'%')
								->orWhere('usrp.last_name', 'like', '%'.$search_key.'%');
					});
				}	
				$TaskIds = $TaskId_Userwise->pluck('task_id')->toArray();
				
				foreach($searchArray as $search_key){
					$query->where(function($q) use($search_key,$TaskIds){
						$q->where('tasks.title', 'like', '%'.$search_key.'%');
						$q->orWhere('client_profiles.first_name', 'like', '%'.$search_key.'%');
						$q->orWhere('client_profiles.last_name', 'like', '%'.$search_key.'%');
						$q->orWhere('client_profiles.title', 'like', '%'.$search_key.'%');
						$q->orWhere('client_subclients.name', 'like', '%'.$search_key.'%');
						$q->orWhereIn('tasks.id', $TaskIds);
					});
				}
			
			}else{
				$TaskId_Userwise = DB::table('task_user AS ttu')->select(DB::raw('task_id'))
					->join('profiles as usrp', 'ttu.user_id', '=', 'usrp.user_id')
					->where('usrp.first_name', 'like', '%'.$searchValue.'%')
					->orWhere('usrp.last_name', 'like', '%'.$searchValue.'%')->get()->toArray();
			
				$TaskIds = array_column($TaskId_Userwise, 'task_id');
					
				$query->where(function($q) use($searchValue,$TaskIds){
					$q->where('tasks.title', 'like', '%'.$searchValue.'%');
					$q->orWhere('client_profiles.first_name', 'like', '%'.$searchValue.'%');
					$q->orWhere('client_profiles.last_name', 'like', '%'.$searchValue.'%');
					$q->orWhere('client_profiles.title', 'like', '%'.$searchValue.'%');
					$q->orWhere('client_subclients.name', 'like', '%'.$searchValue.'%');
					$q->orWhereIn('tasks.id', $TaskIds);
				});
			}
		}
        
        	$totalRecords = $query->count('tasks.id');
        	$tasks = $query->offset($start)->limit($orderLength)->get();
        	$col_ids = getCustomColId($this->form);
        	$values = fetchCustomValues($this->form);
        	$rows = array();
        
        	foreach($tasks as $task){
        		$spendarray = \DB::table("time_entries")
        				->select(\DB::raw("SUM(hour) as hours"))
        				->where('task_id', $task->id)
        				->groupBy(\DB::raw("task_id"))
        				->first();
        		$spendHrs = round(isset($spendarray->hours) ? $spendarray->hours : 0, 2);
        
        		$status = '<span class="label" style="background:'.$task->status_color.'">'.$task->status_name.'</span>';
        		$user_list_2 = '';
        		foreach($task->user as $user){
        			$user_list_2 .= '<li>'.$user->full_name.'</li> ';
        		}
        		$user_list = '<ol title="<ol>'.$user_list_2.'</ol>" data-toggle="tooltip" data-html="true" >';
        		$ij = 0;
        		foreach($task->user as $user)
        		{	
        			$user_list .= '<li>'.$user->full_name.'</li>';
        			$ij++;
        			if($ij==2) break;
        		}
        		$user_list .= '</ol>';
        
        		$billedstatus = '<a class="btn btn-xs btn-danger billedBtn" data-ajax="1" data-extra="&task_id='.$task->id.'" data-source="/task-billed"  > '.trans('messages.unbilled').'</a>';
        		if($task->billed==2) $billedstatus = '<a class="btn btn-xs btn-success billedBtn" data-ajax="1"  data-extra="&task_id='.$task->id.'" data-source="/task-billed" > '.trans('messages.billed').'</a>';

        		$row = array(
        			'<div class="btn-group btn-group-xs">'.
        			'<a href="/task/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
        			(($task->StarredTask->where('user_id',\Auth::user()->id)->count()) ? 
        				('<a href="#" data-ajax="1" data-extra="&task_id='.$task->id.'" data-source="/task-starred" class="btn btn-xs btn-default"> <i class="fa fa-star starred" data-toggle="tooltip" title="'.trans('messages.remove').' '.trans('messages.favourite').'"></i></a>') : ('<a href="#" data-ajax="1" data-extra="&task_id='.$task->id.'" data-source="/task-starred" class="btn btn-xs btn-default"> <i class="fa fa-star-o" data-toggle="tooltip" title="'.trans('messages.mark').' '.trans('messages.as').' '.trans('messages.favourite').'"></i></a>')).
        			(Entrust::can('edit-task') ? '<a href="#" data-href="/task/'.$task->id.'/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
        			(Entrust::can('delete-task') ? delete_form(['task.destroy',$task->id]) : '').
        			'</div>',
        			$task->title,
        			$task->first_name.' '.$task->last_name.' ('.$task->client_company_name.')',
        			$task->subclient_name,
        			$status,
        			$task->category_name,
        			$task->priority_name,
        			showDate($task->period_end_date),
        			showDate($task->receive_date),
        			showDate($task->due_date),
        			showDateTime($task->complete_date),
        			$billedstatus,
        			$user_list,
        			$spendHrs
        			);
        		
        		$id = $task->id;
        		foreach($col_ids as $col_id)
        			array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
        		$rows[] = $row;
        
        	}
           $json_data = array(
        		"draw"            => $request->input('draw'),
        		"recordsTotal"    => intval($totalRecords),  
        		"recordsFiltered" => intval($totalRecords),
        		"data"            => $rows   // total data array
        	);
        	//$list['aaData'] = $rows;
        	return json_encode($json_data);
        }


		public function fetch(Request $request){
			$query = DB::table('view_task as vt')
			->select('vt.*')
			->whereNotNull('vt.id')
			->leftJoin('task_user as tu', 'vt.id', '=', 'tu.task_id')
		    ->leftJoin('account_task_user_review as tur', 'vt.id', '=', 'tur.task_id');
				if (Entrust::can('manage-all-task')) {
					// No additional filters needed for "manage-all-task" permission
				} elseif (Entrust::can('manage-subordinate-task')) {
					$users = \App\TeamUser::where('team_leader_id', \Auth::user()->id)
						->groupBy('user_id')
						->pluck('user_id')
						->toArray();
				
					$users_2 = \App\TeamUser::whereIn('team_leader_id', $users)
						->groupBy('user_id')
						->pluck('user_id')
						->toArray();
				
					$subordinate_users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
					$subordinate_users[] = \Auth::user()->id; // Add current user to the list
				
					$query->where(function ($q) use ($subordinate_users) {
						$q->whereIn('tu.user_id', $subordinate_users)
						->orWhere('vt.user_id', \Auth::user()->id)
						->orWhere('tur.user_id', \Auth::user()->id);
					});
				} else {
					$query->where(function ($q) {
						$q->where('tu.user_id', \Auth::user()->id)
						->orWhere('vt.user_id', \Auth::user()->id)
						->orWhere('tur.user_id', \Auth::user()->id);
					});
				}
	
			$laststage = \DB::table("task_status")
						->select('id')
						->where('is_last', 1)
						->first();
						
			if($request->input('type') == 'starred')
			
				if(Entrust::can('manage-all-task')){
					$query->where('vt.task_status_id','!=',$laststage->id)->where('vt.due_date','=',date('Y-m-d'))->orderBy('vt.due_date','asc');
				}else{	
					$query->where('vt.task_status_id','!=',$laststage->id)->where('vt.user_id','=',\Auth::user()->id)->where('vt.due_date','=',date('Y-m-d'))->orderBy('vt.due_date','asc');
				}
				/*$query->whereHas('starredTask',function($q) use($request){
					$q->where('user_id','=',\Auth::user()->id);
				})->orderBy('start_date','desc');*/
			elseif($request->input('type') == 'owned')
				$query->where('vt.user_id','=',\Auth::user()->id)->orderBy('vt.start_date','desc')->take(50);
			elseif($request->input('type') == 'overdue')
					$query->where('vt.task_status_id','!=',$laststage->id)->where('vt.due_date','<',date('Y-m-d'))->orderBy('vt.due_date','asc')->take(50);
			elseif($request->input('type') == 'pending')
				$query->where('vt.task_status_id','!=',$laststage->id)->orderBy('vt.due_date','asc')->take(50);
			elseif($request->input('type') == 'unassigned')
				$query->doesntHave('user')->orderBy('vt.start_date','desc');
	        elseif($request->input('type') == 'reviewer')
				$query->where('vt.assign_task_user_reviewer_ids','=',\Auth::user()->id)->where('vt.task_status_id',2)->where('vt.review_require',1)->orderBy('vt.start_date','desc')->take(50);
			$col_ids = getCustomColId($this->form);
			   $query->distinct();
			$tasks = $query->get();
			$spendrecord = \DB::table("time_entries")
						->select(\DB::raw("SUM(hour) as hours, task_id"))
						->groupBy(\DB::raw("task_id"))
						->get();
			$runninghometask = $this->getRunningSecondbyUser();
			$type = $request->input('type');
			$values = fetchCustomValues($this->form);
			return view('task.fetch',compact('tasks','type', 'col_ids', 'values', 'spendrecord', 'runninghometask'))->render();
		}

	public function show(Task $task){
		//if(!$this->taskAccessible($task->id))
		//	return redirect('/task')->withErrors(trans('messages.permission_denied'));
		$task_statuses = \App\TaskStatus::all('name','id','color','is_last');	
		if(\Auth::user()->Profile->Designation->Department->id != 1 ){
			if($task->UserAdded->Profile->Designation->Department->id != \Auth::user()->Profile->Designation->Department->id){
				return redirect('/task')->withErrors(trans('messages.permission_denied'));
			}	
		}
		
		$runningseconds = $this->getRunningSecond($task->id);
		$runninghometask = $this->getRunningSecondbyUser();
			
		$users = \App\User::with('profile')->whereHas('profile',function($qry){
			$qry->whereNotIn('user_access_type',['4','5']);
		})->where('status', 'active')->get()->pluck('full_name_with_designation','id')->all();

		$teamLeaderId = DB::table('team_user')
						->where('user_id', $task->user_id)
						->pluck('team_leader_id')
						->toArray();
		$assets = ['summernote','tags','slider','timer'];
		return view('task.show',compact('task','assets','users', 'task_statuses', 'runningseconds','runninghometask','teamLeaderId'));
	}
    public function toggleReview(Request $request)
	{
		$review = \DB::table('account_task_user_review')
			->where('task_id', $request->id)
			->first();
		
		if (!$review) {
			return response()->json(['status' => 'error', 'message' => 'Review not found']);
		}
		if($request->review_require == 0)
		{
			\DB::table('account_task_user_review')
			->where('task_id', $request->id)
			->update(['review_require' => $request->review_require]);

			\DB::table('tasks')
			->where('id', $request->id)
			->update([
				'task_status_id' => 3,
				 'complete_date' => date('Y-m-d H:i:s'),
			]); // task status changed to 'In Completed'
			
			 return response()->json([
        		'status' => 'success',
        		'message' => $request->review_require ? 'Review enabled successfully' : 'Review disabled successfully'
    		]);

		}	
	}
	public function updateReviewBilled(Request $request)
	{
		$updated = \DB::table('account_task_user_review')
			->where('task_id', $request->id)
			->update(['billed' => $request->billed]);

		if ($updated) {
			//return response()->json(['status' => 'success']);
			 return response()->json([
				'status' => 'success',
				'message' => 'Billed Status Changed Successfully'
			]);
		}		
	}
	public function detail(Request $request){
        $taskid = $request->input('id'); 
		$task = Task::find($request->input('id'));
		$task_statuses = \App\TaskStatus::all('name','id','color','is_last');	
		return view('task.detail',compact('task', 'task_statuses'))->render();
	}

	public function starred(Request $request){
		if(!$this->taskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}

		$task = Task::find($request->input('task_id'));

		if($task->StarredTask->where('user_id',\Auth::user()->id)->count())
			\App\StarredTask::whereTaskId($task->id)->whereUserId(\Auth::user()->id)->delete();
		else
			\App\StarredTask::create(['task_id' => $task->id,'user_id' => \Auth::user()->id]);
			
		if($request->has('ajax_submit')){
            $response = ['status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task');
	}

    public function billed(Request $request){
		if(!$this->taskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}

		$task = Task::find($request->input('task_id'));
		$billed = $task->billed;
		
		if($task->billed == 1){
			$task->billed = 2;
			$billed = 2;
		}else{
			$task->billed = 1;
			$billed = 1;
		}	
		$task->save();	

		$this->logActivity(['module' => 'task', 'secondary_module'=>'billed_status', 'secondary_id'=> $billed, 'unique_id' => $task->id,'activity' => 'activity_billed_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' Billed '.trans('messages.status').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' Billed '.trans('messages.status').' '.trans('messages.updated'));
	}
	
	public function description(Request $request){
		$task = Task::find($request->input('id'));
		
		return view('task.description',compact('task'));
	}
	
	public function editdescription(Request $request){
        $task = Task::find($request->task_id);
		return view('task.edit_description',compact('task'));
	}

	public function updatedescription($task_id, Request $request){
        $task = Task::find($task_id);
         $editRights = 0; 
        foreach($task->user as $user)
         {
        	if($user->id==\Auth::user()->id )  
        	  {
        	    $editRights = 1; 
        	  }
         }
           
	     	 
		if(!Entrust::can('edit-global-task')){
			if(!Entrust::can('edit-task') || $task->user_id != \Auth::user()->id ){
				if($editRights == 0){
    				if($request->has('ajax_submit')){
    					$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    				}
    				return redirect('/home')->withErrors(trans('messages.permission_denied'));
			    }
			}
		}
		$task->description = $request->input('description');		
		$task->save();
		
		//$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_updated']);
		
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.description').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task/{$task->id}')->withSuccess(trans('messages.task').' '.trans('messages.description').' '.trans('messages.updated'));
	}
	

	public function activity(Request $request){
		$task = Task::find($request->input('id'));

		$activities = \App\Activity::whereModule('task')->whereUniqueId($task->id)->orderBy('created_at','desc')->get();

		return view('task.activity',compact('task','activities'))->render();
	}

	public function timeActivity(Request $request){
		$activities = \App\TimeEntries::where('task_id', $request->input('id'))->orderBy('updated_at','desc')->with(['userprofiledetail' => function ($query) {
			$query->select('user_id', 'first_name', 'last_name');
		}])->get();
		$task = Task::find($request->input('id'));
		$assign_users = array();
		foreach($task->user as $user){
    		$assign_users[] = $user->id;
		}
		$taskdetaill = $task;
		return view('task.time_activity',compact('activities','assign_users', 'taskdetaill'))->render();
	}

	public function timeActivityEdit($id){
		$timeEntries = \App\TimeEntries::where('id', $id)->orderBy('updated_at','desc')->with(['userprofiledetail' => function ($query) {
			$query->select('user_id', 'first_name', 'last_name');
		}])->first();
    	if(!Entrust::can('edit-time-entry'))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        return view('task.edit_time_entries',compact('timeEntries'));
	}
	public function timeActivityUpdate($id,Request $request){
		$timeEntries = TimeEntries::find($id);
		$timeEntries->hour = $request->input('hour');
		$timeEntries->reason = $request->input('reason');
		if($timeEntries->task_status == 'Manual'){
		    $hours = $request->input('hour');
            if (is_numeric($hours)) {$manualtime = $hours * 60;}else{$manualtime = 0;}
            $manualDate = $timeEntries->submit_date;
            $manualDateEnd = date('Y-m-d H:i:s',strtotime('+'.$manualtime.' minutes',strtotime($manualDate)));
            //$timeEntries->final_submit_date = $manualDateEnd;
		}    
            
        $timeEntries->save();
        
        

		$this->logActivity(['module' => 'task','secondary_module' => 'time-entry','unique_id' => $timeEntries->task_id,'secondary_id' => $timeEntries->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => 'Time Entry '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess('Time Entry '.trans('messages.updated'));
	}

	public function comment(Request $request){
		$task = Task::find($request->input('id'));
		return view('task.comment',compact('task'))->render();
	}

	public function progress($id, Request $request){
		if(!$this->taskAccessible($id)){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$task = Task::find($id);

		$task->progress = $request->input('progress');
		$task->wrkhours = $request->input('wrkhours');
		
		if($request->input('progress') == '100')
			$task->complete_date = new \DateTime;
		else
			$task->complete_date = null;
		$task->save();

		$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_progress_updated']);

        if($request->has('ajax_submit')){
            
            
            $response = ['message' => trans('messages.task').' '.trans('messages.progress').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.progress').' '.trans('messages.updated'));	
	}

	public function status_progress($id, Request $request){
    		if(!$this->taskAccessible($id)){
    			if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/home')->withErrors(trans('messages.permission_denied'));
    		}
    		
    		$time_entries_running = \App\TimeEntries::where([
    			['task_id',$id],
    			['is_submited',0],
    			['final_submit_date',null]
    			])->with('timeentriestransactions')->first();
    		
    		
    
    		if($time_entries_running && count($time_entries_running)){
    			$user = \App\User::find($time_entries_running->user_id);
    			$username = $user->full_name;
    			if($request->has('ajax_submit')){
    	            $response = ['message' => $username."'s Clock running for this task, Please stop it", 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/home')->withErrors($username."'s Clock running for this task, Please stop it");
    		}
    		
    		$task = Task::find($id);
    		$statusid = $request->input('taskstatus');
    		$task->task_status_id = $statusid;
    		
    		$status = TaskStatus::find($statusid);

	        if( $task->taskstatus->name != 'Under Process' && !in_array($statusid, config('config.acc_onhold_stage')) ){
				$checklist_ans = \DB::table('task_checklists_ans')->where('task_id',$id)->where('stagetype',1)->get();
				$checklist_ans_counts = $checklist_ans->count();
				$task_title = $task->title;
			    $task_lists = \App\TaskList::select('id')->where('name',$task_title)->first();
				$task_title_id = $task_lists->id;

				$checklists = \DB::table('task_checklists')->where('task_list_id',$task_title_id)->where('stage_type',1)->get();
				$checklist_counts = $checklists->count();
				if($checklist_ans_counts!=$checklist_counts){
					if($request->has('ajax_submit')){
						$response = ['message' => "Please Fillup Preparer's Checklist", 'status' => 'error'];
						return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
					}
					return redirect()->back()->withErrors("Please Fillup Preparer's Checklist");
				}
				
            }

			if( $task->taskstatus->name != 'Completed')
		    {
		        $update=\DB::table('account_task_user_review')
                ->where('task_id', $id)
                ->update(['review_require' => 1]);
		    }

			$review_user   = $task->user_review->first();
			$preparer_user = $task->user->first();
			
			if (
				$task->taskstatus->name === 'Completed' &&
				$task->user->contains(\Auth::id()) &&
				$review_user &&
				$preparer_user &&
				$review_user->id !== $preparer_user->id
			) {
				if ($request->has('ajax_submit')) {
					return response()->json([
						'message' => trans('messages.permission_denied'),
						'status'  => 'error'
					], 200, ['Access-Control-Allow-Origin' => '*']);
				}
			}
			/*if ($task->taskstatus->name == 'Completed' && $task->user->contains(\Auth::id()))
			{
					if($request->has('ajax_submit')){
						$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
						return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        		}
			}*/
			
			$userrating = $task->user()->where('task_id', $id)->first();
			
			
			
			if(getReviewerInTask($id))
			{
				if ($task->taskstatus->name == 'Completed' && is_null($userrating->pivot->rating))
					{
							if($request->has('ajax_submit')){
								$response = ['message' => 'Please Enter User Rating !!', 'status' => 'error']; 
								return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
							}
					}
				if( $task->taskstatus->name != 'Under Review'  && !in_array($statusid, config('config.acc_onhold_stage'))){
					$checklist_ans = \DB::table('task_checklists_ans')->where('task_id',$id)->where('stagetype',2)->get();
					$checklist_ans_counts = $checklist_ans->count();
					$task_title = $task->title;
					$task_lists = \App\TaskList::select('id')->where('name',$task_title)->first();
					$task_title_id = $task_lists->id;

					$checklists = \DB::table('task_checklists')->where('task_list_id',$task_title_id)->where('stage_type',2)->get();
					$checklist_counts = $checklists->count();
					if($checklist_ans_counts!=$checklist_counts){
						if($request->has('ajax_submit')){
							$response = ['message' => "Please Fillup Reviewer's Checklist", 'status' => 'error'];
							return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
						}
						return redirect()->back()->withErrors("Please Fillup Reviewer's Checklist");
					}
				}
			}
		if($status->is_last){
			$task->complete_date = new \DateTime; 	
			// $task->billed = 2;
		}else{
			$task->complete_date = null;
		}
		$task->save();	

		$this->logActivity(['module' => 'task', 'secondary_module'=>'status', 'secondary_id'=> $statusid, 'unique_id' => $task->id,'activity' => 'activity_status_updated']);

        if($request->has('ajax_submit')){
            
            $template = \App\Template::whereSlug('task-status-changed')->first();
			$body = ($template) ? $template->body : '';
			$subject = ($template) ? $template->subject : '';
            
            foreach($task->User as $user){
   
				$team_leaders=\App\TeamUser::where('user_id', $user->id)->get();
				$team_id =array();
				$second  = array();
				$row = array();
				foreach($team_leaders as $teamleader)
				{
						$team_leaders_name=\App\User::where('id',$teamleader->team_leader_id)->get();
						foreach ($team_leaders_name as $team_leader_name) {
						$team_id["address"]=$team_leader_name->email;
						$second['emailAddress']=$team_id;		
						array_push($row,$second);
						$rows = $row;
					} 
				}	

				$body = $this->emailTemplate($body,$task,$user);
				$Body_Message = [
									"message" => [
										"subject" => $subject,
										"body" => [
											"contentType" => "HTML",
											"content" => $body,
										],
										"toRecipients" => [
											["emailAddress" => ["address" => $user->email]],
										],
										"ccRecipients"=> $row
									],
									"saveToSentItems" => "true",
								];		
				$message=json_encode($Body_Message, true);  
				EmailController::send_email_graph($subject,$message,'status_change');
		       
		        $this->logEmail(array('to' => $user->email,'subject' => $subject,'body' => $body));
			}

            $response = ['message' => trans('messages.task').' '.trans('messages.status').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.status').' '.trans('messages.updated'));
	}

	public function billed_change($id, Request $request){
		if(!$this->taskAccessible($id)){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		$task = Task::find($id);
		$billed = $request->input('billed');
		$task->billed = $billed;
		
		$task->save();	

		$this->logActivity(['module' => 'task', 'secondary_module'=>'billed_status', 'secondary_id'=> $billed, 'unique_id' => $task->id,'activity' => 'activity_billed_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' Billed '.trans('messages.status').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' Billed '.trans('messages.status').' '.trans('messages.updated'));
	}	
	

	public function task_start(Request $request){
	    $tax_timer_active=\App\TimeEntries::where('user_id',\Auth::user()->id)->where('is_submited',0)->first();
		
		if(count($tax_timer_active)>0 )
		 {
			    $task_id = $request->input('task_id');
				if($request->has('ajax_submit')){
					$response = ['message' => "Tax Task task is running !!", 'status' => 'error','redirect'=>url('/task/'.$task_id)]; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
		 }
		 else
		 {
            		$timerRun = TimeEntries::where([
            			['user_id', '=', \Auth::user()->id],
            			['final_submit_date', '=', null],
            			['is_submited', '=', 0]
            			])->where(function ($qury) {
            				$qury->where('is_pause', '=', 0)
            					  ->orWhere('is_pause', '=', null);
            			})->orderBy('id', 'DESC')->first();
                  /*if(!$this->taskAccessible($request->input('task_id')) || count($timerRun)){
            			if($request->has('ajax_submit')){
            	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error', 'redirect'=>'/task/'.$timerRun->task_id.'']; 
            	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            	        }
            			return redirect('/task')->withErrors(trans('messages.permission_denied'));
            		}*/
            		
            		$task_id = $request->input('task_id');
            		$datetime = new \DateTime;
            		$timer = new TimeEntries;
            		$timer->task_id =  $task_id;
            		$timer->user_id =  \Auth::user()->id;
            		$timer->is_submited = 0;
            		$timer->hour = 0;
            		$timer->actual_hour = 0;
            		$timer->submit_date = $datetime;
            		$supporter_user = \App\AccSupporterTask::where('user_id',\Auth::user()->id)->where('task_id',$request->input('task_id'))->first();
					$task = Task::find($request->input('task_id'));	
					if(!empty($supporter_user->user_id) )
					{
						$timer->task_status = $task->taskstatus->name.' - Supporter';
					}
					else
					{
						$timer->task_status = $task->taskstatus->name;
					}
            	    $timer->save();
            
            		$subtimer = new TimeEntriesTransactions;
            		$subtimer->time_entries_id =  $timer->id;
            		$subtimer->hour = 0;
            		$subtimer->submit_date = $datetime;
            	    $subtimer->save();
            		$this->logActivity(['module' => 'task','secondary_module' => 'timer_start','unique_id' => $task_id,'secondary_id' => $timer->id, 'activity' => 'activity_saved']);
            	    
            		if($request->has('ajax_submit')){
                        $response = ['message'=>'Task Started!', 'status' => 'success' ,'redirect'=>url('/task/'.$task_id)]; 
                        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                    }
            		return redirect('/task');
		 }    		
            		
	}

	public function task_pause(Request $request){

		if(!$this->taskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}
		
		$finishTime = Carbon::now();
		$task_id = $request->input('task_id');
		$user_id =  \Auth::user()->id;
		$timer = TimeEntries::where([
					['task_id', '=', $task_id],
					['user_id', '=', $user_id],
					['final_submit_date', '=', null],
					['is_submited', '=', 0]
					])->first();
		$timer_id = $timer->id;
		$previosHour = $timer->hour;
		$subtimer = TimeEntriesTransactions::where([
			['time_entries_id', '=', $timer_id],
			['end_date', '=', null]
			])->first();
		$subtimer_id = $subtimer->id;
		$startTime = Carbon::parse($subtimer->submit_date);
		$totalDuration = $finishTime->diffInSeconds($startTime);
		$pausehour = $totalDuration / 3600;
		$pausehour = round($pausehour, 2);
		$subtimer->hour = $pausehour;
		$subtimer->end_date = $finishTime; 
		$subtimer->save();
		
		$timer->hour = $previosHour + $pausehour; 
		$timer->actual_hour = $previosHour + $pausehour;
		$timer->is_pause = 1;
		$timer->save();


		$this->logActivity(['module' => 'task','secondary_module' => 'timer_pause','unique_id' => $task_id,'secondary_id' => $timer_id,'activity' => 'activity_saved']);

        if($request->has('ajax_submit')){
            $response = ['message'=>'Task Paused!', 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/task')->withSuccess('Task Paused!');
	}
	
	public function task_resume(Request $request){
		$timerRun = TimeEntries::where([
			['user_id', '=', \Auth::user()->id],
			['final_submit_date', '=', null],
			['is_submited', '=', 0]
			])->where(function ($qury) {
				$qury->where('is_pause', '=', 0)
					  ->orWhere('is_pause', '=', null);
			})->orderBy('id', 'DESC')->first();
		if(!$this->taskAccessible($request->input('task_id')) || count($timerRun)){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error', 'redirect'=>'/task/'.$timerRun->task_id.'']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}
		$finishTime = Carbon::now();
		$task_id = $request->input('task_id');
		$user_id =  \Auth::user()->id;
		$timer = TimeEntries::where([
					['task_id', '=', $task_id],
					['user_id', '=', $user_id],
					['is_submited', '=', 0],
					['final_submit_date', '=', null],
					['is_pause', '=', 1]
					])->first();
		$timer_id = $timer->id;
		$previosHour = $timer->hour;
		$timer->is_pause = 0;
		$timer->save();

		$subtimer = new TimeEntriesTransactions;
		$subtimer->time_entries_id =  $timer_id;
		$subtimer->hour = 0;
		$subtimer->submit_date = $finishTime;
	    $subtimer->save();
		$this->logActivity(['module' => 'task','secondary_module' => 'timer_resumed','unique_id' => $task_id,'secondary_id' => $timer->id, 'activity' => 'activity_saved']);
	    
		if($request->has('ajax_submit')){
            $response = ['message'=>'Task Resumed!', 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task');

	}

	public function task_stop(Request $request){

	/*	if(!$this->taskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}*/
		
		$finishTime = Carbon::now();
		$task_id = $request->input('task_id');
		$user_id =  \Auth::user()->id;
		$timer = TimeEntries::where([
					['task_id', '=', $task_id],
					['user_id', '=', $user_id],
					['is_submited', '=', 0],
					['final_submit_date', '=', null]
					])->first();
		if($timer && count($timer)){			
    		$timer_id = $timer->id;
    		$previosHour = round($timer->hour, 2);
    		$pausehour = 0;
    		$subtimer = TimeEntriesTransactions::where([
    			['time_entries_id', '=', $timer_id],
    			['end_date', '=', null]
    			])->first();
    		if(count($subtimer)){	
    			$subtimer_id = $subtimer->id;
    			$startTime = Carbon::parse($subtimer->submit_date);
    			$totalDuration = $finishTime->diffInSeconds($startTime);
    			$pausehour = $totalDuration / 3600;
    			$pausehour = round($pausehour, 2);
    			$subtimer->hour = $pausehour;
    			$subtimer->end_date = $finishTime; 
    			$subtimer->save();
    		}
    		
    		$timer->hour = $previosHour + $pausehour;
    		$timer->actual_hour = $previosHour + $pausehour;
    		$timer->is_pause = null;
    		$timer->is_submited = 1;
    		$timer->final_submit_date = $finishTime;
    		$timer->save();
    		/* email send if working hours more then 80% of sla hours of client*/
            $this->accountTaskTimeEmail($task_id);
            /* end email */
    		$this->logActivity(['module' => 'task','secondary_module' => 'timer_stop','unique_id' => $task_id,'secondary_id' => $timer_id,'activity' => 'activity_saved']);
		}
        if($request->has('ajax_submit')){
             $response = ['message'=>'Task Stoped!', 'status' => 'success', 'redirect'=>url('/task/'.$task_id)]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/task')->withSuccess('Task Stoped!');
	}


	public function edit(Task $task){

			
			$selected_review_user = [];

			$reviewUser = $task->user_review->first();
			if ($reviewUser) {
				$selected_review_user[] = $reviewUser->id;
			}
			
			if (!Entrust::can('edit-task') ||(!in_array(\Auth::id(), $selected_review_user) && $task->user_id != \Auth::id())
			) {
				return view('global.error', [
					'message' => trans('messages.permission_denied')
				]);
			}	
        
		if(\Auth::user()->Profile->Designation->Department->id != 1 ){
		  
			if($task->UserAdded->Profile->Designation->Department->id != \Auth::user()->Profile->Designation->Department->id){
				return view('global.error',['message' => trans('messages.permission_denied')]);
			}	
		}

		$task_categories = \App\TaskCategory::whereNotIn('id',[14])->get()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
		$task_frequency = \App\TaskFrequency::all()->pluck('name','id')->all();
        //$query = getAccessibleUser();
      //  $users = $query->get()->pluck('full_name_with_designation','id')->all();

		$selected_user = array();
		$custom_field_values = getCustomFieldValues($this->form,$task->id);
		foreach($task->User as $user){ $selected_user[] = $user->id; }
		
        $review_user = \App\TeamUser::groupBy('team_leader_id')->pluck('team_leader_id')->toArray();
		$review_user = \App\User::where('status', 'active')
		->whereHas('profile', function ($q) {
			$q->where('designation_id', '!=', 1);
		})
		->get()
		->pluck('full_name_with_designation', 'id')
		->all();
	//	$clients = \App\CustomClient::get()->pluck('full_name_with_company_manager','id')->all();
			$selected_review_user = [];

			$reviewUser = $task->user_review->first();
			if (!is_null($reviewUser)) {
				$selected_review_user[] = $reviewUser->id;
			}
	
	//	$clients = \App\CustomClient::get()->pluck('full_name_with_company_manager','id')->all();
	
     	$clients = \App\CustomClient::whereHas('clientprofile',function($qry){
			$manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
			$manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
			$manager_ids_3 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids_2)->pluck('team_leader_id','id')->all();
			$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2, $manager_ids_3), SORT_REGULAR);
			$qry->whereIn('manager_id',$manager_ids);
		})->get()->pluck('full_name_with_company_manager','id')->all();
        $clients[9] = 'Unison Globus (Internal - Admin)';
        
		$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
		$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
		$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
		foreach($task->user as $user){
            array_push($users, $user->id);
        }
		$users = \App\User::whereIn('id',$users)->get()->pluck('full_name_with_designation','id')->all();
        $users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$subclients = \App\SubClient::where('client_id',$task->client_id)->get()->pluck('name', 'id')->all();
		 $title=\App\TaskList::all()->pluck('name','id')->all();
		 
	
        return view('task.edit',compact('task','task_categories','task_priorities','users','selected_user','review_user','selected_review_user', 'clients','subclients','task_frequency','custom_field_values','title'));
	}
   public function pastmanualentrystore(PastManualEntryRequest  $request,Task $task)
	{
		if(!checkManualAccessForAll()){	
			if(!Entrust::can('past-manual-entry-task')){
				if($request->has('ajax_submit')){
					$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
				return redirect('/home')->withErrors(trans('messages.permission_denied'));
			}
		}	
		
		if(in_array($request->input('client_id'), config('config.unison_client_id'))){
			if(!$request->has('manualtime')){
				if($request->has('ajax_submit')){
					$response = ['message' => '"Time in Minutes" field required!', 'status' => 'error']; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
			}
		}

		$validation = validateCustomField($this->form,$request);
        
        if($validation->fails()){
            if($request->has('ajax_submit')){
                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }

	
		$laststage = \DB::table("task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		$data = $request->all();

	   
		$data['period_start_date'] = convertDate($request->input('start_date'));
		$data['period_end_date'] = convertDate($request->input('start_date'));
		$data['receive_date'] = convertDate($request->input('start_date'));
		$data['due_date'] = convertDate($request->input('start_date'));
		$data['start_date'] = convertDate($request->input('start_date'));
		$data['task_priority_id'] = 5;
		$data['task_frequency_id'] = 1;
		// dd($data);
	    $task->fill($data);
		$task->task_status_id = 1;
	    $task->description = clean($request->input('description'));
	    $task->user_id = \Auth::user()->id;
	    $add_user_id = \Auth::user()->id;

		$user_id = $request->input('user_id');
	    $task->save();
		
		if(in_array($request->input('client_id'), config('config.unison_client_id'))){
			$task->task_status_id = $laststage->id;
		    $task->save();
		    
			$task->user()->sync([$user_id]);
            $manualDate =  convertDate($request->input('start_date')).' 15:00:00';
			$manualtime = $request->input('manualtime');
            if (is_numeric($manualtime)) {$manualHour = $manualtime / 60;}else{$manualHour = 0;}
			
            $manualDateEnd = date('Y-m-d H:i:s',strtotime('+'.$manualtime.' minutes',strtotime($manualDate)));
			
			if($manualtime == 480 )
			{
			    $manualHour=8;
			}
			if($manualHour!=0){
				$TimeEntries = \App\TimeEntries::create([
					'task_id' => $task->id,
					'user_id' => $user_id,
					'hour' => $manualHour,
					'actual_hour' => $manualHour,
					'task_status' =>'Manual',
					'submit_date' =>$manualDate,
					'final_submit_date' => $manualDateEnd,
					'is_submited' => '1'
				]);
				
				$TimeEntriesTrans = \App\TimeEntriesTransactions::create([
					'time_entries_id' => $TimeEntries->id,
					'hour' => $manualHour,
					'submit_date' => $manualDate,
					'end_date' =>$manualDateEnd
				]);
				
			}
		}
		$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_added']);
		if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.added'), 'status' => 'success', 'redirect'=> '/manualentries']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.added'));	
	}
	public function store(TaskRequest $request, Task $task){
		if(!Entrust::can('create-task')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		
		if(in_array($request->input('client_id'), config('config.unison_client_id'))){
			if(!$request->has('manualtime')){
				if($request->has('ajax_submit')){
					$response = ['message' => '"Time in Minutes" field required!', 'status' => 'error']; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
			}
		}

        
        $validation = validateCustomField($this->form,$request);
        
        if($validation->fails()){
            if($request->has('ajax_submit')){
                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }
		if(!$request->has('start_date')){
			$request->merge(['start_date' => NULL]);
		}
		if(!$request->has('task_frequency_id')){
			$request->merge(['task_frequency_id' => 1]);
		}
		
		$laststage = \DB::table("task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		$data = $request->all();
		$submit_data = $data;
		unset($data['frequency_end_date'],$data['frequency_start_date']);
		$data['period_start_date'] = convertDate($data['period_start_date']);
		$data['period_end_date'] = convertDate($data['period_end_date']);
		$data['receive_date'] = convertDate($data['receive_date']);
		$data['due_date'] = convertDate($data['due_date']);
		$data['start_date'] = convertDate($data['start_date']);
	    $task->fill($data);
		$task->task_status_id = 1;
	    $task->description = clean($request->input('description'));
        if($request->has('no_transaction'))
        {
            $task->no_transaction = $request->input('no_transaction');
        }
        else
        {
             $task->no_transaction = 0;
        }
	    $task->user_id = \Auth::user()->id;
	    $user_id = \Auth::user()->id;
		$task->save();
		 if($submit_data['task_frequency_id'] != 1){
			storeTaskRecurring($task->id, $submit_data);
		}
		if(in_array($request->input('client_id'), config('config.unison_client_id'))){
			$task->task_status_id = $laststage->id;
		    $task->save();
		    
			$task->user()->sync([$user_id]);
			$task->user_review()->sync(($request->input('review_user_id')) ? : []);
            $manualDate =  date('Y-m-d 15:00:00');
            $complete_date = Carbon::now()->format('Y-m-d');
            if(date('H:i:s') > '00:00:00' && date('H:i:s') < '04:59:59'){
		        $manualDate = Carbon::now()->subDays(1)->format('Y-m-d 15:00:00');
		        $complete_date = Carbon::now()->subDays(1)->format('Y-m-d');
		    }
		    
		    if(in_array($request->input('client_id'), config('config.unison_client_id'))){
				$task->task_status_id = 3;
				$task->complete_date=$complete_date;
				 $task->save();
				 $task->user()->sync(($request->input('user_id')) ? : []);
			}
		    
			$manualtime = $request->input('manualtime');
            if (is_numeric($manualtime)) {$manualHour = $manualtime / 60;}else{$manualHour = 0;}
            $manualDateEnd = date('Y-m-d H:i:s',strtotime('+'.$manualtime.' minutes',strtotime($manualDate)));
			
			if($manualHour!=0){
				$TimeEntries = \App\TimeEntries::create([
					'task_id' => $task->id,
					'user_id' => $user_id,
					'hour' => $manualHour,
					'actual_hour' => $manualHour,
					'task_status' =>'Manual',
					'submit_date' =>$manualDate,
					'final_submit_date' => $manualDateEnd,
					'is_submited' => '1'
				]);
				
				$TimeEntriesTrans = \App\TimeEntriesTransactions::create([
					'time_entries_id' => $TimeEntries->id,
					'hour' => $manualHour,
					'submit_date' => $manualDate,
					'end_date' =>$manualDateEnd
				]);
				
			}
		}else{
			$task->user()->sync(($request->input('user_id')) ? : []);
			$task->user_review()->sync(($request->input('review_user_id')) ? : []);
		}
		
	    
		$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_added']);

		/*if($request->input('task_assign_email') && $task->User->count() && !in_array($request->input('client_id'), config('config.unison_client_id'))){
			$template = \App\Template::whereSlug('task-assign-email')->first();
			$body = ($template) ? $template->body : '';
			$subject = ($template) ? $template->subject : '';
			foreach($task->User as $user){

		    $team_leaders=\App\TeamUser::where('user_id', $user->id)->get();
				$team_id =array();
				$second  = array();
				$row = array();
				foreach($team_leaders as $teamleader)
				{
						$team_leaders_name=\App\User::where('id',$teamleader->team_leader_id)->get();
						foreach ($team_leaders_name as $team_leader_name) {
						$team_id["address"]=$team_leader_name->email;
						$second['emailAddress']=$team_id;		
						array_push($row,$second);
						$rows = $row;
					} 
				}
						
		   		$body = $this->emailTemplate($body,$task,$user);
	          		$mail['subject'] = $subject;
	            		$mail['email'] = $user->email;
				$Body_Message = [
						  "message" => [
						     "subject" => $subject,
						     "body"    => [
								    "contentType" => "HTML",
							    	    "content" => $body,
							          ],
						 	 	  "toRecipients" => [
									["emailAddress" => ["address" => $user->email]],
								  ],
								  "ccRecipients"=> $row
							       ],
							        "saveToSentItems" => "true",
						];		
				$message=json_encode($Body_Message, true);  
				EmailController::send_email_graph($subject,$message);

		 
		        $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));
			}
		}  */
        $send_to_detail=$request->input('send_to_task_detail');
       	$redirect= 'task/'.$task->id;
        if($request->has('ajax_submit')){
			if($send_to_detail ==1)
			{
				$response = ['message' => trans('messages.task').' '.trans('messages.added'), 'status' => 'success', 'redirect'=>$redirect]; 
			}
			else
			{	
				$response = ['message' => trans('messages.task').' '.trans('messages.added'), 'status' => 'success', 'redirect'=>$redirect];  
			}
			return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.added'));	
	}

	public function emailTemplate($body,$task,$user,$e_rating='null',$e_comment='null'){
	    if($task->billed ==1)
		{
			$billed='Non-Billable';
		}
		else
		{
			$billed='Billable';
		}
		$timeentries = TimeEntries::where('task_id',$task->id)
						->sum('hour');
						
        $time=round($timeentries,2);
		
		$body = str_replace('[NO_OF_TRANSACTION]',$task->no_transaction,$body);
		$body = str_replace('[TASK_HOUR]',$time,$body);
	    $body = str_replace('[BY_USER_NAME]',\Auth::user()->full_name,$body);
		$body = str_replace('[NAME]',$user->full_name,$body);
		$body = str_replace('[USERNAME]',$user->username,$body);
		$body = str_replace('[EMAIL]',$user->email,$body);
		$body = str_replace('[DESIGNATION]',$user->Profile->Designation->name,$body);
		$body = str_replace('[DEPARTMENT]',$user->Profile->Designation->Department->name,$body);
		$body = str_replace('[TASK_TITLE]',$task->title,$body);
		$body = str_replace('[TASK_CATEGORY]',$task->TaskCategory->name,$body);
		$body = str_replace('[TASK_PRIORITY]',$task->TaskPriority->name,$body);
		$body = str_replace('[TASK_RECEIVE_DATE]',showDate($task->receive_date),$body);
		$body = str_replace('[TASK_START_DATE]',showDate($task->start_date),$body);
		$body = str_replace('[TASK_DUE_DATE]',showDate($task->due_date),$body);
		$body = str_replace('[CLIENT_NAME]',$task->TaskClient->full_name_with_company,$body);
		$body = str_replace('[SUB_CLIENT_NAME]',$task->TaskSubClient->name,$body);
		$body = str_replace('[TASK_OWNER_NAME]',$task->UserAdded->full_name,$body);
		$body = str_replace('[TASK_OWNER_EMAIL]',$task->UserAdded->email,$body);
		$body = str_replace('[TASK_OWNER_DESIGNATION]',$task->UserAdded->Profile->Designation->name,$body);
		$body = str_replace('[TASK_OWNER_DEPARTMENT]',$task->UserAdded->Profile->Designation->Department->name,$body);
        $body = str_replace('[CURRENT_DATE_TIME]',showDateTime(date('Y-m-d H:i:s')),$body);
        $body = str_replace('[CURRENT_DATE]',showDate(date('Y-m-d')),$body);
        $body = str_replace('[TASK_STATUS]',$task->taskStatus->name,$body);
        $body = str_replace('[TASK_BILLED]',$billed,$body);
        $body = str_replace('[TASK_DESC]',$task->description,$body);
        $body = str_replace('[RATING]',$e_rating,$body);
		$body = str_replace('[COMMENT]',$e_comment,$body);
        return $body;
	}

	public function emailContent(Request $request){
		$template = \App\Template::whereId($request->input('template_id'))->first();
		$body = ($template) ? $template->body : '';
		$subject = ($template) ? $template->subject : '';

		$task = Task::find($request->input('task_id'));
		$user = \App\User::find($request->input('user_id'));

		$body = $this->emailTemplate($body,$task,$user);

        $response = ['body' => $body, 'subject' => $subject,'status' => 'success']; 
        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	}

	public function userEmail($task_id,$user_id){
		$task = Task::find($task_id);

		if(!$task || $task->user_id != \Auth::user()->id)
            return view('global.error',['message' => trans('messages.permission_denied')]);

        $users = $task->User->pluck('id')->all();

        if(!in_array($user_id, $users))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        $templates = \App\Template::whereCategory('task')->pluck('name','id')->all();

        return view('task.email',compact('task','templates','user_id'));
	}

	public function postUserEmail(Request $request, $task_id,$user_id){
		$task = Task::find($task_id);

		if(!$task || $task->user_id != \Auth::user()->id)
            return view('global.error',['message' => trans('messages.permission_denied')]);

        $users = $task->User->pluck('id')->all();

        if(!in_array($user_id, $users))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        $user = \App\User::find($user_id);

    	$mail['email'] = $user->email;
        $mail['subject'] = $request->input('subject');
        $body = $request->input('body');

        \Mail::send('emails.email', compact('body'), function($message) use ($mail){
            $message->to($mail['email'])->subject($mail['subject']);
        });
        $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));

        $this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_mail_sent']);
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.mail').' '.trans('messages.sent'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess(trans('messages.mail').' '.trans('messages.sent'));
	}

	public function update(TaskRequest $request, Task $task){
	    $selected_review_user = [];

			$reviewUser = $task->user_review->first();
			if ($reviewUser) {
				$selected_review_user[] = $reviewUser->id;
			}

			if (!Entrust::can('edit-global-task')) {
				if (
					!Entrust::can('edit-task') ||
					(
						$task->user_id != \Auth::id() &&
						!in_array(\Auth::id(), $selected_review_user)
					)
				) {
					if ($request->has('ajax_submit')) {
						$response = [
							'message' => trans('messages.permission_denied'),
							'status'  => 'error'
						];
						return response()->json($response, 200, [
							'Access-Controll-Allow-Origin' => '*'
						]);
					}

					return redirect('/home')
						->withErrors(trans('messages.permission_denied'));
				}
			}
        $validation = validateCustomField($this->form,$request);
        
        if($validation->fails()){
            if($request->has('ajax_submit')){
                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }
        if(!$request->has('start_date')){
			$request->merge(['start_date' => NULL]);
		}
		if(!$request->has('task_frequency_id')){
			$request->merge(['task_frequency_id' => 1]);
		}
		$data = $request->all();
		$data['period_start_date'] = convertDate($data['period_start_date']);
		$data['period_end_date'] = convertDate($data['period_end_date']);
		$data['receive_date'] = convertDate($data['receive_date']);
		$data['due_date'] = convertDate($data['due_date']);
		$data['start_date'] = convertDate($data['start_date']);
		$task->fill($data);
	    $task->description = clean($request->input('description'));
	  
	    if($request->has('no_transaction'))
        {
            $task->no_transaction = $request->input('no_transaction');
        }
        else
        {
             $task->no_transaction = 0;
        }
		$task->save();
	    $task->user()->sync(($request->input('user_id')) ? : []);
	    $task->user_review()->sync(($request->input('review_user_id')) ? : []);
		$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_updated']);
		
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task')->withSuccess(trans('messages.task').' '.trans('messages.updated'));
	}

	public function destroy(Task $task, Request $request){
		if(!Entrust::can('delete-task') || \Auth::user()->id != 1){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_deleted']);
		deleteTimeEntriesField($task->id);
		$task->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/task')->withSuccess(trans('messages.task').' '.trans('messages.deleted'));
	}

	public function ratingType(Request $request){

		$task = Task::find($request->input('task_id'));

		if($task->user_id != \Auth::user()->id){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$sub_task_rating = $request->input('sub_task_rating');

		$task->sub_task_rating = $sub_task_rating;
		$task->save();
		$this->logActivity(['module' => 'task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_updated']);

		if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.configuration').' '.trans('messages.saved'),'status' => 'success','redirect' => '/task/'.$task->id]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back();
	}
	
	public function destroyUserwise($user_id){
		$tasks = Task::where('user_id',$user_id)->get();
		foreach($tasks as $task){
			deleteCustomField($this->form, $task->id);
			deleteTimeEntriesField($task->id);
			$task->delete();
		}
        return redirect('/task')->withSuccess('All '.trans('messages.task').'s '.trans('messages.deleted'));
	}

	public function rating($task_id,$user_id){
		$task = Task::find($task_id);
		
        $teamLeaderId = DB::table('team_user')
						->where('user_id', $task->user_id)
						->pluck('team_leader_id')
						->toArray();
				
        $review_user = $task->user_review->first();
	    
		if((isset($review_user->pivot->user_id) && $review_user->pivot->user_id != $review_user->id) )
		{
			return view('global.error',['message' => trans('messages.permission_denied')]);
		}
            

        $user_rating = '';
        $user_comment = '';
        foreach($task->user as $user){
        	if($user->id == $user_id){
        		$user_rating = $user->pivot->rating;
        		$user_comment = $user->pivot->comment;
        	}
        }

        $user = \App\User::find($user_id);
		return view('task.rating',compact('task','user','user_rating','user_comment'));
	}
 
    public function manualTimeEntries(){
		if(!checkManualAccessForAll()){
			if(!checkManualAccess()){
				return redirect('/home')->withErrors(trans('messages.permission_denied'));
			}	
		}
			

		$data = array(
					trans('messages.option'),
					trans('messages.task'),
					trans('messages.status'),
	        		trans('messages.date'),
	        		'Hrs',
        		);


		$table_data['manualentries-table'] = array(
			'source' => 'manualentries',
			'title' => 'Entries List',
			'id' => 'manualentries_table',
			'data' => $data,
			'form' => 'manualentries-filter-form'
		);
        
        $accessDateRange = array();
		$todayDate = date('Y-m-d H:i:s');
		if(checkManualAccessForAll()){
			$user_access = \App\TaskManualAccess::where('user_id','424')->where('added_by','1')->where('start_time','<=',$todayDate)->where('end_time','>=',$todayDate)->orderBy('id','desc')->first();
			$entries_start_date = Carbon::parse($user_access->entries_start_date);
			$entries_end_date = Carbon::parse($user_access->entries_end_date);
		}else{
			$user_access = \App\TaskManualAccess::where('user_id',\Auth::user()->id)->where('start_time','<=',$todayDate)->where('end_time','>=',$todayDate)->orderBy('id','desc')->first();
			$entries_start_date = Carbon::parse($user_access->entries_start_date);
			$entries_end_date = Carbon::parse($user_access->entries_end_date);
		}
    	
		while ($entries_start_date->lte(Carbon::parse($entries_end_date)))
		{
			$accessDateRange[] = $entries_start_date->format('m-d-Y');
			$entries_start_date->addDay();	
		}
		
		$laststage = \DB::table("task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		$query = $this->fetchTask();
		$query->whereNotIn('client_id',config('config.unison_client_id'));
		$query->where('task_status_id','!=',$laststage->id);
        $tasks = $query->get()->pluck('task_with_client_subclient','id')->all();
        $title=\App\TaskList::groupBy('name')->get()->pluck('name','id')->all();
        $task_categories = \App\TaskCategory::whereNotIn('id',[14])->get()->pluck('name','id')->all();
		$clients_unison = array('9'=>'Unison Globus (Internal - Admin)');
		
		$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
		$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
		$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
			$selected_user = [];
		$users = \App\User::whereIn('id',$users)->get()->pluck('full_name_with_designation','id')->all();
		$users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'manualentries';
		return view('manual_time_entries.index',compact('table_data','assets','menu','tasks', 'title', 'clients_unison', 'users', 'task_categories', 'selected_user', 'accessDateRange'));

	}	

	public function taskDiscription(Request $request){
	   
        	$tasks_discription = \DB::table("tasks")
					->select('description')
					->where('id', $request->task_id)->pluck('description','id')
					->first();
	

        return strip_tags($tasks_discription);
    }  
	public function manualTimeEntriesStore(Request $request){
		if(!checkManualAccessForAll()){
			if(!checkManualAccess()){
				if($request->has('ajax_submit')){
					$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
				return redirect('/home')->withErrors(trans('messages.permission_denied'));
			}
		}	
		
		/** Check enter date valid or not --- START CODE**/
		$accessDateRange = array();
		$todayDate = date('Y-m-d H:i:s');
		if(checkManualAccessForAll()){
			$user_access = \App\TaskManualAccess::where('user_id','424')->where('added_by','1')->where('start_time','<=',$todayDate)->where('end_time','>=',$todayDate)->orderBy('id','desc')->first();
			$entries_start_date = Carbon::parse($user_access->entries_start_date);
			$entries_end_date = Carbon::parse($user_access->entries_end_date);
		}else{
			$user_access = \App\TaskManualAccess::where('user_id',\Auth::user()->id)->where('start_time','<=',$todayDate)->where('end_time','>=',$todayDate)->orderBy('id','desc')->first();
			$entries_start_date = Carbon::parse($user_access->entries_start_date);
			$entries_end_date = Carbon::parse($user_access->entries_end_date);
		}
    	while($entries_start_date->lte(Carbon::parse($entries_end_date)))
		{
			$accessDateRange[] = $entries_start_date->format('m-d-Y');
			$entries_start_date->addDay();	
		}
		
		
		if($request->has('entry_date')){
		    if(!in_array($request->input('entry_date'), $accessDateRange)){
		        if($request->has('ajax_submit')){
                    $response = ['message'=>'Please Select valid date OR "Blank" date field for Today`s TimeEntry! ' , 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect()->back()->withErrors('Please Select Date');
		    }
		}
		
		/** Check enter date valid or not --- END CODE**/
		
		
		$task_id = $request->input('task_id');
		$task_status = $request->input('task_status');
		$description = $request->input('description');
		$entry_date = convertDate($request->input('entry_date'));
		
		if($request->has('entry_date')){
		    $startDateTime =  date('Y-m-d 15:00:00', strtotime($entry_date));
		}elseif(date('H:i:s') > '00:00:00' && date('H:i:s') < '04:59:59'){
	        $startDateTime = Carbon::now()->subDays(1)->format('Y-m-d 15:00:00');
	    }elseif(Entrust::can('today-time-entry'))
		{
			$startDateTime = date('Y-m-d').' 15:00:00';
		}else{
			if($request->has('ajax_submit')){
                $response = ['message'=>'Please Select Date' , 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withErrors('Please Select Date');
	        
	    }
		$timeMinutes = $request->input('timeMinutes');
		$timeMinutes = (is_numeric($timeMinutes)) ? $timeMinutes : 16;
		$endDateTime = date('Y-m-d H:i:s',strtotime('+'.$timeMinutes.' minutes',strtotime($startDateTime)));
		$timehour = $timeMinutes / 60;
		$TimeEntries = \App\TimeEntries::create([
			'task_id' => $task_id,
			'user_id' => \Auth::user()->id,
			'hour' => $timehour,
			'description'=>$description,
			'actual_hour' => $timehour,
			'task_status' =>'Manual',
			'submit_date' =>$startDateTime,
			'final_submit_date' => $endDateTime,
			'is_submited' => '1'
		]);
		$TimeEntriesTrans = \App\TimeEntriesTransactions::create([
			'time_entries_id' => $TimeEntries->id,
			'hour' => $timehour,
			'submit_date' => $startDateTime,
			'end_date' =>$endDateTime
		]);
		if($request->has('ajax_submit')){
            $response = ['message'=>'Manual Time Entries successfully '.trans('messages.added') , 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess('Manual Time Entries successfully '.trans('messages.added'));
		/*
		    if($request->has('ajax_submit')){
                $response = ['message'=>'Please Select Date' , 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withErrors('Please Select Date');
		*/
		
	}
    
     
	public function manualTimeEntriesList(){
		$manualEntries = \App\TimeEntries::where('user_id', \Auth::user()->id)->where('task_status','like', '%Manual%')->orderBy('updated_at','desc')->get();
		$rows = $list = array();
		foreach($manualEntries as $m){
			$status = $m->task_status;
			switch($m->task_status){
				case 'In preparation Manual':
					$status = 'In preparation';
				break;
				case 'In Review Manual':
					$status = 'In Review';
				break;
			}
			$row = array(
				'<div class="btn-group btn-group-xs">'.
				 (\Auth::user()->is_hidden ? delete_form(['manuallist.destroy',$m->id]) : '').
				'</div>',
				$m->Task->task_with_client_subclient,
				$status,
				showDate($m->submit_date),
				$m->actual_hour
				);
			$rows[] = $row;
        }
		
        $list['aaData'] = $rows;
        return json_encode($list);
	}

	public function manualTimeEntriesDestroy($id,Request $request){
		if(\Auth::user()->id != 1){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}
		
		\App\TimeEntriesTransactions::where('time_entries_id',$id)->delete();
		\App\TimeEntries::where('id',$id)->delete();

		if($request->has('ajax_submit')){
            $response = ['message' => 'Manual Time Entries '.trans('messages.deleted'), 'status' => 'success','refresh_content' => 'load-task-activity']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess('Manual Time Entries '.trans('messages.deleted'));
	}
	
	public function listRating(Request $request){
		$task = Task::find($request->input('task_id'));
		
        $teamLeaderId = DB::table('team_user')
						->where('user_id', $task->user_id)
						->pluck('team_leader_id')
						->toArray();
						
		if($task->sub_task_rating || !$task)
			return;

		return view('task.task_rating_list',compact('task','teamLeaderId'))->render();
	}

	public function storeRating(Request $request, $task_id,$user_id){
		$task = Task::find($task_id);
		$review_user = $task->user_review->first();
		$teamLeaderId = DB::table('team_user')
						->where('user_id', $task->user_id)
						->pluck('team_leader_id')
						->toArray();
						
		if((isset($review_user->pivot->user_id) && $review_user->pivot->user_id != $review_user->id) ){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}

		if(!$task->sub_task_rating) {
			$validation_rules['rating'] = 'required';

	        $validation = Validator::make($request->all(),$validation_rules);

	        if($validation->fails()){
	            if($request->has('ajax_submit')){
	                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
	                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	            }
	            return redirect()->back()->withErrors($validation->messages()->first());
	        }
		}
		
		    $template = \App\Template::whereSlug('task-rating')->first();
			$body = ($template) ? $template->body : '';
			$subject = ($template) ? $template->subject : '';
		//email rating
		foreach($task->User as $user){
			
			$team_leaders=\App\TeamUser::where('user_id', $user->id)->get();
				$team_id =array();
				$second  = array();
				$row = array();

				$task_owner=\App\User::where('id',$task->user_id)->first();	
				foreach($team_leaders as $teamleader)
				{
						$team_leaders_name=\App\User::where('id',$teamleader->team_leader_id)->get();
						foreach ($team_leaders_name as $team_leader_name) {
						$team_id["address"]=$team_leader_name->email;
						$second['emailAddress']=$team_id;		
						array_push($row,$second);
						$rows = $row;
					} 
				}	
			
		}		

		if(!$task->sub_task_rating){
	        $task->user()->sync([$user_id => [
					'rating' => $request->input('rating'),
					'comment' => ($request->has('comment')) ? $request->input('comment') : null
				]], false); 
				//task owner email	
					$task_ownert=array();
					$task_owner_email=array();
					
					$task_ownert["address"]=$task_owner->email;
					$task_owner_email['emailAddress']=$task_ownert;	
					array_push($row,$task_owner_email);
	
					//client manager email	
					$client=\App\CustomClient::where('id', $task->client_id)->first();
					$task_managerrt=array();
					$task_manager_email=array();
					
					$task_managerrt["address"]=$client->ClientProfile->Manager->email;
					$task_manager_email['emailAddress']=$task_managerrt;	
					array_push($row,$task_manager_email);
					$e_rating=$request->input('rating');
					$e_comment=$request->input('comment');
					$body = $this->emailTemplate($body,$task,$user,$e_rating,$e_comment);
					$Body_Message = [
										"message" => [
											"subject" => $subject,
											"body" => [
												"contentType" => "HTML",
												"content" => $body,
											],
											"toRecipients" => [
												["emailAddress" => ["address" => $user->email]],
											],
											"ccRecipients"=> $row
										],
										"saveToSentItems" => "true",
									];		
					$message=json_encode($Body_Message, true);  
	
					 //dd($message);
					EmailController::send_email_graph($subject,$message);
					$this->logEmail(array('to' => $user->email,'subject' => $subject,'body' => $body));
		} else {
			$rating = $request->input('rating');
			$comment = $request->input('comment');
			foreach($task->SubTask as $sub_task){
				$sub_task_rating = \App\SubTaskRating::firstOrNew(['sub_task_id' => $sub_task->id,'user_id' => $user_id]);
				$sub_task_rating->sub_task_id = $sub_task->id;
				$sub_task_rating->user_id = $user_id;
				$sub_task_rating->rating = $rating[$sub_task->id];
				$sub_task_rating->comment = $comment[$sub_task->id];
				$sub_task_rating->save();
				//task owner email	
					$task_ownert=array();
					$task_owner_email=array();
					
					$task_ownert["address"]=$task_owner->email;
					$task_owner_email['emailAddress']=$task_ownert;	
					array_push($row,$task_owner_email);
	
					//client manager email	
					$client=\App\CustomClient::where('id', $task->client_id)->first();
					$task_managerrt=array();
					$task_manager_email=array();
					
					$task_managerrt["address"]=$client->ClientProfile->Manager->email;
					$task_manager_email['emailAddress']=$task_managerrt;	
					array_push($row,$task_manager_email);
					$e_rating=$sub_task_rating->rating;
					$e_comment=$sub_task_rating->comment;
					$body = $this->emailTemplate($body,$task,$user,$e_rating,$e_comment);
					$Body_Message = [
										"message" => [
											"subject" => $subject,
											"body" => [
												"contentType" => "HTML",
												"content" => $body,
											],
											"toRecipients" => [
												["emailAddress" => ["address" => $user->email]],
											],
											"ccRecipients"=> $row
										],
										"saveToSentItems" => "true",
									];		
					$message=json_encode($Body_Message, true);  
	
					 //dd($message);
					EmailController::send_email_graph($subject,$message);
			}
		}

		$this->logActivity(['module' => 'task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.rating').' '.trans('messages.saved'), 'status' => 'success','refresh_table' => ($task->sub_task_rating ? 'sub-task-rating-table' : 'task-rating-table') ,'refresh_content' => 'load-task-activity']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task/'.$task->id)->withSuccess(trans('messages.rating').' '.trans('messages.saved'));
	}

	public function destroyTaskRating(Request $request){
		$task = Task::find($request->input('task_id'));
		$review_user = $task->user_review->first();
		$teamLeaderId = DB::table('team_user')
						->where('user_id', $task->user_id)
						->pluck('team_leader_id')
						->toArray();
		if($task->sub_task_rating || !$task || (isset($review_user->pivot->user_id) && $review_user->pivot->user_id == \Auth::user()->id) && in_array(\Auth::user()->id, $teamLeaderId)){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}

		$task->user()->sync([$request->input('user_id') => [
				'rating' => null,
				'comment' => null
			]], false); 
		
		$this->logActivity(['module' => 'task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_deleted']);
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.rating').' '.trans('messages.deleted'), 'status' => 'success','refresh_content' => 'load-task-activity']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task/'.$task->id)->withSuccess(trans('messages.rating').' '.trans('messages.deleted'));
	}

	public function subTaskRating($task_id,$user_id){
		$task = Task::find($task_id);
		$user = \App\User::find($user_id);

        $users = $task->user()->pluck('user_id')->all();

		if(!$task->sub_task_rating || !$task || !$user || $task->user_id != \Auth::user()->id || !in_array($user->id,$users))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        if(!$task->SubTask->count())
            return view('global.error',['message' => trans('messages.no_sub_task_found')]);

        return view('task.sub_task_rating',compact('task','user'));
	}

	public function listSubTaskRating(Request $request){
		$task = Task::find($request->input('task_id'));

		if(!$task->sub_task_rating || !$task)
			return;

		return view('task.sub_task_rating_list',compact('task'))->render();
	}

	public function showSubTaskRating($task_id,$user_id){
		$task = \App\Task::find($task_id);
        $user = \App\User::find($user_id);

        $users = $task->user()->pluck('user_id')->all();

		if(!$task->sub_task_rating || !$task || !$user || $task->user_id != \Auth::user()->id || !in_array($user->id,$users))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        return view('task.sub_task_rating_view',compact('task','user'));
	}

	public function destroySubTaskRating(Request $request){
		$task = Task::find($request->input('task_id'));

		if(!$task->sub_task_rating || !$task || $task->user_id != \Auth::user()->id){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		}

		$sub_tasks = $task->SubTask->pluck('id')->all();

		$sub_task_rating = \App\SubTaskRating::whereIn('sub_task_id',$sub_tasks)->whereUserId($request->input('user_id'))->get();

		if(!$sub_task_rating->count()){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.invalid_link'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task')->withErrors(trans('messages.invalid_link'));
		}

		\App\SubTaskRating::whereIn('sub_task_id',$sub_tasks)->whereUserId($request->input('user_id'))->delete();

		$this->logActivity(['module' => 'task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_deleted']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.rating').' '.trans('messages.deleted'), 'status' => 'success','refresh_content' => 'load-task-activity']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task/'.$task->id)->withSuccess(trans('messages.rating').' '.trans('messages.deleted'));
	}

	

	
	

	public function userTaskRatingDemo(){

        $data = array(
        		trans('messages.user'),
				'Territory',
        		'Employee Code',
        		trans('messages.total').' '.trans('messages.task'),
        		trans('messages.complete').' '.trans('messages.task'),
        		trans('messages.overdue').' '.trans('messages.task'),
        		trans('messages.rating')
        		);

        $menu = 'report,user_task_rating';
        $table_data['user-task-rating-table'] = array(
			'source' => 'user-task-rating-demo',
			'title' => 'User Task Rating',
			'id' => 'user-task-rating-table',
			'form' => 'user-task-rating-form',
			'data' => $data
		);

        $designations = \App\Designation::whereIn('id',getDesignation(\Auth::user()))->get()->pluck('full_designation','id')->all();
        $locations = \App\Location::all()->pluck('name','id')->all();
		$assets = ['datatable'];

		return view('task.user_task_rating',compact('table_data','menu','assets','designations','locations'));
	}

	
	public function userTaskRatingListsDemo(Request $request){
		$rows=array();

        $query = \DB::table("view_acc_user_task_ratings");

        if($request->has('designation_id'))
            $query->whereIn('designation_id',$request->input('designation_id'));
		if($request->has('location_id'))  
		    $query->whereIn('location_id',$request->input('location_id'));

        $users = $query->get();
	   
		foreach($users as $user){
			
    			$rows[] = array(
    				$user->user_full_name.' ('.$user->designation.')',
					$user->location_name,
    				$user->employee_code,
    				$user->total_tasks?$user->total_tasks:0,
    				$user->completed_task,
    				$user->overdue_task,
    				$user->average_rating?$user->average_rating:0
    			);
		}
        $list['aaData'] = $rows;
        return json_encode($list);
	}

	
	public function clientTaskSummary(){
        $data = array(
				trans('messages.option'),
        		trans('messages.task'),
				trans('messages.status'),
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
        		trans('messages.priority'),
        		trans('messages.sub').' '.trans('messages.client'),
        		trans('messages.complete').' '.trans('messages.date'),
        		'Allocated To',
        		'Userwise Hours',
				trans('messages.total').' '.trans('messages.hour'),
				'Estimated '.trans('messages.hour'),
        		);

        $menu = 'report,client_task_summary';
        $table_data['client-task-summary-table'] = array(
			'source' => 'client-task-summary',
			'title' => 'User Task Rating',
			'id' => 'client-task-summary-table',
			'form' => 'client-task-summary-form',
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

		$task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
        $assets = ['datatable'];

		return view('task.client_task_summary',compact('table_data','menu','assets','clients','task_categories','task_priorities'));
	}

	public function clientTaskSummaryLists(Request $request)
	{
		$rows=array();
		if($request->has('client_id')){

			$query = Task::whereIn('client_id', $request->input('client_id'));

			if($request->has('report_date_start') && $request->has('report_date_end')){
					$start = Carbon::createFromFormat('m-d-Y',  $request->input('report_date_start'))->format('Y-m-d').' 05:00:00'; 
					$end = Carbon::createFromFormat('m-d-Y',  $request->input('report_date_end'))->format('Y-m-d').' 04:59:59'; 
					$query->whereBetween('complete_date',[$start, $end]);
			}	
			else 
			{
				$start = Carbon::now()->startOfMonth()->format('Y-m-d') . ' 05:00:00';  // Start of current month at 05:00:00
				$end = Carbon::now()->format('Y-m-d') . ' ' . Carbon::now()->format('H:i:s'); // Current date and time	
				$query->whereBetween('complete_date', [$start, $end]);
			}	
			if($request->has('start_date_start') && $request->has('start_date_end')){
					$start = Carbon::createFromFormat('m-d-Y',  $request->input('start_date_start'))->format('Y-m-d').' 05:00:00'; 
					$end = Carbon::createFromFormat('m-d-Y',  $request->input('start_date_end'))->addDay()->format('Y-m-d').' 04:59:59'; 
				    $query->whereBetween('start_date',[$start, $end]);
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
				foreach($task->user as $user)
					$user_list .= '<li>'.$user->full_name.'</li>';
				$user_list .= '</ol>';
				$user_time_list = '<ol>';
				$TotalHours = 0;
				$timeentries = TimeEntries::groupBy('user_id')
						->where('task_id',$task->id)
						->selectRaw('sum(hour) as sum, user_id')
						->with('UserProfileDetail')->get();

				foreach($timeentries as $time){
					$user_time_list .= '<li>'.$time->userprofiledetail->first_name.' '.$time->userprofiledetail->last_name.': '.round($time->sum,2).'</li>';
					$TotalHours += $time->sum;
				}
				$status = '<span class="label" style="background:'.$task->TaskStatus->color.'">'.$task->TaskStatus->name.'</span>';
				$user_time_list .= '</ol>';
				
				$row = array(
					'<div class="btn-group btn-group-xs">'.
						'<a href="/task/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
					</div>',
					$task->title,
					$status,
					$task->TaskCategory->name,
        			$task->TaskPriority->name,
        			$task->TaskSubClient->name,
					date('m-d-Y', strtotime($task->complete_date)),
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

    

	
	
	public function employeeTaskSummary(){
        $data = array(
                'Option',
				trans('messages.title'),
        		trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client') ,
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
        		trans('messages.description'),
        		'Billed Status',
        		'No. Transaction',
				trans('messages.submit').' '.trans('messages.date'),
        		'Actual Hrs spent',
                'Effective Hrs',
        		);

        $menu = 'employee_task_summary';
        $table_data['employee-task-summary-table'] = array(
			'source' => 'employee-task-summary',
			'title' => 'employee task summary',
			'id' => 'employee-task-summary-table',
			'form' => 'employee-task-summary-form',
			'data' => $data
		);
        $assets = ['datatable'];
		return view('task.emptimehistory',compact('table_data','menu','assets'));
	}
	public function employeeTaskSummaryLists(Request $request)
	{
		$rows=array();
			$start_date_start=$request->input('start_date_start');
			$start_date_end=$request->input('start_date_end');
			
			$start = Carbon::now()->firstOfMonth();
            $end = Carbon::now()->endOfMonth();
            
		if($request->has('start_date_start') && $request->has('start_date_end')){
	        $start = convertDate($request->input('start_date_start')).' 00:00:00'; 
			$endDate = convertDate($request->input('start_date_end')).' 23:59:59';
			$end   = Carbon::parse($endDate);
		}

	
            $timeEntryDate = $request->input('timeEntryDate');
            $timeEntryDate = date('Y-m-d', strtotime($timeEntryDate));
            $user_id =  \Auth::user()->id;
            
            $query = \App\TimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date',[$start,$end]);
            $timeentries = $query->get();
			
			foreach($timeentries as $t)
			{
			    $option = '';
    			if(!in_array($t->task->client_id, config('config.unison_client_id'))){
    			    $option = '<div class="btn-group btn-group-xs"><a href="/task/'.$t->task_id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>';
    			}
    			$billedstatus = trans('messages.unbilled');
			    if($t->task->billed==2) $billedstatus = trans('messages.billed');
				$row = array(
				    $option,
					$t->task->title,
					$t->task->taskClient->full_name_with_company,
					$t->task->TaskSubClient->name,
					$t->task->TaskCategory->name,
        			$t->task->description,
        			$billedstatus,
        			$t->task->no_transaction,
					date('m-d-Y', strtotime($t->final_submit_date)),
					round($t->actual_hour,2),
					round($t->hour,2)			
				);
				$rows[] = $row;		
			}
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}
	public function monthlyTaskSummaryDemo(){
        $data = array(
				trans('messages.option'),
        		trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client'),
				trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
				trans('messages.task'),
				'Memo / Description',
        		trans('messages.period').' '.trans('messages.end').' '.trans('messages.date'),
        		trans('messages.complete').' '.trans('messages.date'),
        		trans('messages.submit').' '.trans('messages.date'),
        		'Final Submit '.trans('messages.date'),
        		trans('messages.task').' '.trans('messages.status'),
				trans('messages.billed_status'),
        		trans('messages.manager'),
				trans('messages.user'),
				'Employee Code',
				'User`s Hours',
        		);

        $menu = 'report,monthly_task_summary';
        $table_data['monthly-task-summary-table'] = array(
			'source' => 'task-summary-demo',
			'title' => 'Monthly Task Summary',
			'id' => 'monthly-task-summary-table',
			'form' => 'monthly-task-summary-demo-form',
			'data' => $data
		);
		/*
		$query = \App\User::with('profile')->whereHas('profile',function($qry){
            $qry->where('designation_id','3');
        });
        $managers = $query->get()->pluck('full_name_with_designation','id')->all();
		$query = getAccessibleUser();
        $users = $query->get()->pluck('full_name','id')->all();*/
		
		$task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
        $assets = ['datatable','daterangepicker'];

		return view('task.monthly_task_summary_demo',compact('table_data','menu','assets','task_categories'));
	}

	public function monthlyTaskSummaryListsDemo(Request $request)
	{
		
		$rows=array();
		$start = Carbon::now()->firstOfMonth();
        $end = Carbon::now()->endOfMonth();
      
		if($request->has('clock_daterange_start') && $request->has('clock_daterange_end')){
			$start = $request->input('clock_daterange_start');
			//$start = date('Y-m-d', strtotime($start));
			$start = Carbon::createFromFormat('m-d-Y', $start)->format('Y-m-d').' 05:00:00'; 
			$end = $request->input('clock_daterange_end');
			//$end = date('Y-m-d', strtotime($end));
			$end = Carbon::createFromFormat('m-d-Y', $end)->addDay()->format('Y-m-d').' 04:59:59'; 
		}
      
         
		$query = \DB::table('view_acc_monthly_task_summary')->whereBetween('final_submit_date',[$start,$end]);

		if($request->has('task_category_id')){
			$query->whereIn('task_category_id',$request->input('task_category_id'));
		}	
   
		$timeentries = $query->get();
		foreach($timeentries as $t){
			
			if($t->id){
				if($t->task_status_id){
					$status = '<span class="label" style="background:'.$t->status_color.'">'.$t->status_name.'</span>';
				}
				$btn = '<div class="btn-group btn-group-xs">'.
				'<a href="/task/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
			</div>';
			}
			
			$row = array(
				$btn,
				($t->id)?$t->client_full_name_with_company:'',
				($t->id)?$t->subclient_name:'',
				($t->id)?$t->task_category_name:'',
				($t->id)?$t->task_title:'',
				($t->id)?$t->task_description:'',
				($t->id)?showDate($t->period_end_date):'',
			    showDate($t->complete_date),
    			showDate($t->submit_date),
    			showDate($t->final_submit_date),
				$status,
				$t->billed_status,
				($t->id)?$t->manager_name:'',
				 $t->time_entry_user_name,
			     $t->employee_code,
				round($t->logged_hours,2)
			);
		
			$rows[] = $row;		
		}
		
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}
	

	


	public function emp_time_datewise_demo(Request $request)
		{
			$searchStartDate = $request->input('date_start');
			$searchEndDate = $request->input('date_end');
			$selectedUserIds = $request->input('user_id', []);
			$authUserId = \Auth::user()->id;
			
			// Fetch user designation
			$designationId = \App\Profile::where('user_id', $authUserId)->pluck('designation_id')->first();
			
			$designation_id=\App\Profile::where('user_id',\Auth::user()->id)->with('user')->pluck('designation_id','id')->first();
   	     
			if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
			{  
				
				 $users = \App\User::where('status', 'active')->whereNotIn('id', [1,134,229])->get()->pluck('full_name_with_designation','id')->all();
				
			}
			elseif(Entrust::can('manage-all-task')){
				
					$query = getAccessibleUser();
					$users = $query->with('profile')->whereHas('profile',function($qry){
							  // $qry->whereNotIn('user_access_type',['4','5']);
						   })->where('status', 'active')->whereNotIn('id', [1,134,229])->get()->pluck('full_name_with_designation','id')->all();
			}
			else
			{
				
				   $users_1=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
				   $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_1)->pluck('user_id','id')->all();
				   $users_3=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_2)->pluck('user_id','id')->all();
				   $users_4=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_3)->pluck('user_id','id')->all();
				   $users_5=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_4)->pluck('user_id','id')->all();
				   $users_1 = array_unique(array_merge($users_1, $users_2, $users_3, $users_4, $users_5), SORT_REGULAR);
				   array_push($users_1, \Auth::user()->id);
				   $users = \App\User::with('profile')->whereHas('profile',function($qry){
							  // $qry->whereNotIn('user_access_type',['4','5']);
						   })->whereIn('id',$users_1)->whereNotIn('id', [1,134,229])->where('status', 'active')->get()->pluck('full_name_with_designation','id')->all(); 
   
			}

			// Date range setup
			[$startDate, $endDate] = $this->getDateRange($searchStartDate, $searchEndDate);
			$all_dates = $this->generateDateRange($startDate, $endDate);
			$query = \DB::table('view_employee_daily_log')->where('status', 'active');
			
			if($request->has('user_id')){
				$userLists = \DB::table('view_employee_daily_log')->where('status', 'active')->whereIn('user_id',$selectedUserIds)->orderBy('first_name', 'asc')->get();		
			 }
			 else
			 {
				$users_1=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
				$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_1)->pluck('user_id','id')->all();
				$users_3=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_2)->pluck('user_id','id')->all();
				$users_4=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_3)->pluck('user_id','id')->all();
				$users_5=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_4)->pluck('user_id','id')->all();
				$users_1 = array_unique(array_merge($users_1, $users_2, $users_3, $users_4, $users_5), SORT_REGULAR);
				array_push($users_1, \Auth::user()->id);
				
				$userLists = \DB::table('view_employee_daily_log')->where('status', 'active')->whereIn('user_id',$users_1)->orderBy('first_name', 'asc')->get();							
			 }
			$taskTime = [];
			$userData = [];
			
			foreach ($userLists as $user) {
				if ($user->status == 'banned') {
					continue;
				}

				foreach ($all_dates as $date) {
					if (in_array($user->user_access_type, [1, 2, 4])) {
						$timeEntries = $this->getTimeEntries($user->user_id, $date, $user->user_access_type);
					}
					else
					{
						$timeEntries = $this->getTimeEntriesBoth($user->user_id, $date, $user->user_access_type);
					}
					
					if(round($timeEntries['total_hours'], 2) ==7.99 || round($timeEntries['total_hours'], 2)==7.98 )
					{
						$time_entries= 8;
					}
					else
					{
						$time_entries= $timeEntries['total_hours'];
					}
					$task_time[] = [
						'hours' => round($time_entries, 2),
						'submit_date' => $date,
						'week_day' => Carbon::parse($date)->format('l'),
						'task_status' => $timeEntries['task_status'],
						'leave_time_entries' => $timeEntries['leave_hours'],
						'user_id' => $user->user_id
					];
				}

				$user_datas[] = [
					'team_username' => $user->team_leader,
					'user_id' => $user->user_id,
					'department' => $user->department_name,
					'location' => $user->locations,
					'designation' => $user->designations,
					'emp_name' => "$user->first_name $user->last_name",
					'employee_code' => $user->employee_code,
					'join_date' => $user->join_date,
					'user_status' => $user->status
				];
			}
			
			return view('task.emp_time_datewise_demo', compact('all_dates', 'user_datas', 'task_time', 'users', 'searchStartDate', 'searchEndDate','selectedUserIds'))->render();
			
		}

		private function getTeamUsers($userId)
		{
			$teamUserIds = \App\TeamUser::where('team_leader_id', $userId)->pluck('user_id')->toArray();
		
			return \App\User::whereIn('id', $teamUserIds)->whereNotIn('id', [1, 134, 229])->where('status', 'active')->pluck('full_name_with_designation', 'id');
		}
		private function getDateRange($start, $end)
		{
			$startDate = $start ? Carbon::createFromFormat('m-d-Y', $start)->startOfDay() : Carbon::now()->startOfMonth();
			$endDate = $end ? Carbon::createFromFormat('m-d-Y', $end)->endOfDay() : Carbon::now();
			return [$startDate, $endDate];
		}

		private function generateDateRange($start, $end)
		{
			$dates = [];
			while ($start->lte($end)) {
				$dates[] = $start->toDateString();
				$start->addDay();
			}
			return $dates;
		}
		private function getTimeEntries($userId, $date, $accessType)
		{
			switch ($accessType) {
				case 2:
					$baseTable = 'tax_time_entries';
					break;
				case 4:
					$baseTable = 'support_time_entries';
					break;
				default:
					$baseTable = 'time_entries';
					break;
			}
			
			$query = \DB::table($baseTable)
				->where('user_id', $userId)
				->whereBetween('final_submit_date', [
					Carbon::parse($date)->startOfDay(),
					Carbon::parse($date)->endOfDay()
				]);

			return [
				'total_hours' => $query->sum('hour'),
				'leave_hours' => $query->where('task_status', 'Leave')->sum('hour'),
				'task_status' => $query->pluck('task_status')->first()
			];
		}

		private function getTimeEntriesBoth($userId, $date, $accessType)
		{
			// Query time_entries
			$query_account = \DB::table('time_entries')
				->where('user_id', $userId)
				->whereBetween('final_submit_date', [
					Carbon::parse($date)->startOfDay(),
					Carbon::parse($date)->endOfDay()
				]);

			$time_entries = $query_account->sum('hour');
			$leave_time_entries = $query_account->where('task_status', 'Leave')->sum('hour');
			$task_status_acc = $query_account->value('task_status'); // Use value() for single row fetch

			// Query tax_time_entries
			$query_tax = \DB::table('tax_time_entries')
				->where('user_id', $userId)
				->whereBetween('final_submit_date', [
					Carbon::parse($date)->startOfDay(),
					Carbon::parse($date)->endOfDay()
				]);

			$time_entriestax = $query_tax->sum('hour');
			$leave_time_entriestax = $query_tax->where('task_status', 'Leave')->sum('hour');
			$task_status_tax = $query_tax->value('task_status'); // Use value() for efficiency

			// Merge task status
			$task_status = $task_status_acc ?: $task_status_tax;

			return [
				'total_hours' => $time_entries + $time_entriestax,
				'leave_hours' => $leave_time_entries + $leave_time_entriestax,
				'task_status' => $task_status
			];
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
		
	
			// Set headers for CSV export
			header('Content-Type: text/csv; charset=UTF-8');
			header('Content-Disposition: attachment; filename="client_time_entries_data.csv"');
			header('Pragma: no-cache');
			header('Expires: 0');

			// Open output stream for writing
			$output = fopen('php://output', 'w');

			// Add UTF-8 BOM to fix character issues in Excel
			fwrite($output, "\xEF\xBB\xBF");


			fputcsv($output, ['Client Name', 'Employee Code', 'Employee Name', 'Sub Client Name','Project Name','Sub Project Name','No. Of Transactions', 'Submit Date', 'Task Status', 'Hour', 'Actual Hour','Billable/Nonbillable', 'Memo']);


			$task = \DB::table('view_acc_task_client_time_entries')
				->select([
					'id as task_id',
					'subclient_name as sub_client_name',
					'client_id',
					'title as task_title',
					'category_name as task_category',
					'description as memo',
					'user_id',
					'no_transaction',
					'task_user as employee_name',
					'employee_code',
					'name as task_status',
					DB::raw("CONCAT(CONCAT(client_first_name, ' ', client_last_name), ' (', client_company_name,')') AS client_full_name"),
					'hour',
					'actual_hour',
					'billed',
					DB::raw("IF(billed = 2, 'Billable', 'Non-Billable') AS billing_status"),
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
					trim(preg_replace('/\s+/', ' ', $t->sub_client_name)),
					trim(preg_replace('/\s+/', ' ', $t->task_title)),
					$t->task_category,
					$t->no_transaction,
					"\t" . date('m-d-Y', strtotime($t->final_submit_date)),
					$t->task_status,
					round($t->hour,2),
					round($t->actual_hour,2),
					$t->billing_status,
					strip_tags($t->memo)
				]);
			}	

			fclose($output);
			exit(); 
			// END CODE FOR CSV DOWNLOAD
		 }else{
			$task = \DB::table('view_acc_task_client_time_entries')
				->select([
					'id as task_id',
					'subclient_name as sub_client_name',
					'client_id',
					'title as task_title',
					'category_name as task_category',
					'description as memo',
					'user_id',
					'no_transaction',
					'task_user as employee_name',
					'employee_code',
					'name as task_status',
					DB::raw("CONCAT(CONCAT(client_first_name, ' ', client_last_name), ' (', client_company_name,')') AS client_full_name"),
					'hour',
					'actual_hour',
					'billed',
					DB::raw("IF(billed = 2, 'Billable', 'Non-Billable') AS billing_status"),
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
	
		return view('task.clientTimeEntryReportDemo',compact('rows','tasksa','clients','clients_select','startDate','endDate','client_id'))->render();			
	}
	
	/*** 
	 * DASHBOARD TASK COUNT METHOD
	 * Ajax Method
	 * ***/
	 
	public function timeEntryTotal($id, Request $request){
		if($request->has('todaydate')) $todaydate= $request->input('todaydate');
		$startdatetime = Carbon::now()->format('Y-m-d 05:00:00');
		$enddatetime = Carbon::now()->addDay()->format('Y-m-d 04:59:59');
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
		
        $response = ['todayhrs' => round($todayhrs,2), 'totalmin'=>$totalmin, 'status' => 'success']; 
        
		return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	} 
	public function TaskCount(Request $request){
		$rows=array();
		if($request->has('reportmonth')){
			$monthtype = 'start_date';
			if($request->has('monthtype')){$monthtype = $request->input('monthtype');}
			$reportmonth = $request->input('reportmonth');
			$rows = $this->TaskCountPerMonthCommon($reportmonth, $monthtype);
		}
		if($request->has('ajax_submit')){
            $response = ['data'=>$rows, 'message' => trans('messages.task').' Counts', 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
       // echo json_encode($rows);
		exit;
	}

	public function topChart(){

		$chart = array();
		
		if(\Auth::user()->Profile->Designation->Department->id != 1){
			$users = \App\User::whereHas('profile.designation',function($q){
				$q->where('department_id',\Auth::user()->Profile->Designation->Department->id);
			})->get();
		}else{
			$users = \App\User::all();
		}
		foreach($users as $user){
			$rating = 0;
			$total_task = $user->Task->count();
			foreach($user->Task as $task){
				if($task->sub_task_rating)
					$rating += getSubTaskRating($task->id,$user->id,1);
				else
					$rating += $task->pivot['rating'];
			}

			$average_rating = ($total_task) ? $rating/$total_task : 0;

			$chart[] = array('rating' => $average_rating,
								'id' => $user->id,
								'name' => $user->full_name_with_designation,
								'task' => $user->Task->count()
								);
		}

		usort($chart, function($a, $b) {
		    if($a['rating']==$b['rating']) return 0;
		    return $a['rating'] < $b['rating']?1:-1;
		});

		$i = 0;
		$j = 1;
		$top_chart = array();
		foreach($chart as $key => $value){
			$i++;
			if($i <= 5 && $value['rating']){
				$value['rank'] = $j;
				$top_chart[] = $value;
				$j++;
			}

		}

		return view('task.top_chart',compact('top_chart'));
	}
	
}
