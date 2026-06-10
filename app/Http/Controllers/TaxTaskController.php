<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaxTaskRequest;
use App\Http\Requests\TaxPastManualEntryRequest;
use App\TaxTask;
use App\TaxTaskStatus;
use App\TaxTimeEntries;
use App\TaxTaskComment;
use App\TaxTimeEntriesTransactions;
use Entrust;
use Validator;
use Carbon\Carbon;
use Purifier;
use DB;


Class TaxTaskController extends Controller{
    use BasicController;

    protected $form = 'tax-task-form';

	public function index(){
		$getAccountAccessType=getAccountAccessType(\Auth::user()->id);
		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		if($getAccountAccessType==1)
		    return redirect('/home')->withErrors(trans('messages.permission_denied'));
		$data = array(
	        		trans('messages.option'),
					trans('messages.client'),
					trans('messages.sub').' '.trans('messages.client'),
					'Charge',
	        		trans('messages.status'),
					trans('messages.status_cycle'),
					trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
	        		trans('messages.priority'),
					trans('messages.receive').' '.trans('messages.date'),
	        		trans('messages.due').' '.trans('messages.date'),
	        		trans('messages.complete').' '.trans('messages.date'),
	        		'Documenter '.trans('messages.user'),
	        		trans('messages.preparer').' '.trans('messages.user'),
					trans('messages.reviewer').' '.trans('messages.user'),
					'Second '.trans('messages.reviewer').' '.trans('messages.user'),
					trans('messages.year'),
					
					'Spending Hrs. (W/ Supporter)',
					'Spending Hrs. (W/O Supporter)',
					'Description /Memo.',
        		);
		$data = putCustomHeads($this->form, $data);
		//array_push($data, 'Spending Hrs.');
		$table_data['tax-task-table'] = array(
				'source' => 'taxtask',
				'title' => 'Tax Task List',
				'id' => 'tax_task_table',
				'data' => $data,
				'form' => 'tax-task-filter-form'
			);
		
		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
		$task_statuses = \App\TaxTaskStatus::all()->pluck('name','id')->all();
		$task_frequency = \App\TaskFrequency::all()->pluck('name','id')->all();
		
		$clients = array();
		//$clients = \App\CustomClient::all()->pluck('full_name_with_company_manager','id')->all();
	    /*$config_unison_client = config('config.unison_client_id');
		foreach($config_unison_client as $uc){
			$clients[$uc] = 'Unison Globus (Unison Globus internal)';
		}*/
		if(!Entrust::can('create-task')){
			$config_unison_client = config('config.unison_tax_client_id');
				foreach($config_unison_client as $uc){
					$clients[$uc] = 'Unison Globus (Unison Globus internal)';
				}	
		}
		else
		{	
		    /***
		    *  Tax & both users which assign as manager in clients
		    *  that clients fetch here
		    **/
		        //$clients =getTaxClient();
				$clients=array();
				$clients1 = \App\CustomClient::whereHas('clientprofile',function($qry){
						$manager_ids = \DB::table('client_user')->where('user_id',\Auth::user()->id)->pluck('client_id')->all();
						$qry->whereIn('client_user_id',$manager_ids);
					
					})->where('status','active')->get()->pluck('full_name_with_company_manager','id')->all();
			
				$clients = \App\CustomClient::whereHas('clientprofile',function($qry){
						$qry->whereHas('manager',function($qry2){
							$qry2->whereHas('profile',function($qry3){
							
								$qry3->whereIn('user_access_type',[2,3]); /***here 2-Tax, 3-Account,tax(both) **/
							});
						});
					})->where('status','active')->get()->pluck('full_name_with_company_manager','id')->all();
			
				if( !empty($clients1))
				{
					foreach($clients1 as $k => $v){
						$clients[$k] = $v;
					}
				}
	
		}	
		
        $query = getAccessibleTaxUser();
        $users = $query->get()->pluck('full_name_with_designation','id')->all();
		$document_user = $query->get()
		->pluck('full_name', 'full_name')  // key = value = name
		->toArray();
		$users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'taxtask';

        $territoryHeadIds = getTerritoryHeadUserIds();
		$query = \App\User::whereHas('profile',function($qry){$qry->whereIn('user_access_type',[2,3]); });
		$query->whereIn('id',$territoryHeadIds);
		$territoryHeadUsers = $query->get()->pluck('full_name_with_designation','id')->all();
		
	
		$locations = \App\Location::all()->pluck('name','id')->all();

		$year =\App\TaxTask::select(DB::raw('YEAR(receive_date) as year'))
		->groupBy(DB::raw('YEAR(receive_date)'))
		->orderBy(DB::raw('YEAR(receive_date)'), 'desc')
		->get()->pluck('year')->all();

		return view('taxtask.index',compact('table_data','locations','document_user','territoryHeadUsers','assets','menu','task_categories','task_priorities','users', 'task_statuses', 'task_frequency', 'clients','year'));
	}

	public function lists(Request $request){
		$getAccountAccessType=getAccountAccessType(\Auth::user()->id);

		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		if($getAccountAccessType==1)
		    return redirect('/home')->withErrors(trans('messages.permission_denied'));	

		$columns = array( 
			0 =>'t.id', 
			1 => 't.client_full_name',
			2=> 't.subclient_name',
			3=>'t.charge', 
			4 => 't.status_name',
			4 => 't.status_cycle',
			5=> 't.category_name',
			6=>'t.priority_name',
			7=>'t.receive_date',
			8=>'t.due_date',
			9=>'t.complete_date',
			10=>'t.documenter_user_name',
			11=>'t.preparer_user_name',
			12=>'t.reviewer_user_name',
			13=>'t.sec_reviewer_user_name',
			14=>'t.taskYear',
			
			15=>'t.id',
			16=>'t.id',
			17=>'t.description'
		);
		$taskArray = [0,1,2,3,4,5,6,7,8,9,10,12,13,14,15,16,17];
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
		} 

		if(array_key_exists("year",$InputData) && $InputData['year'])
		{
			// Get the current year
			$currentYear = $InputData['year'];
			
			// First date of the year
			$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();

			// Last date of the year
			$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();

			$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
			$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31
		}
		else
		{
			// Get the current year
			$currentYear = Carbon::now()->year;

			// First date of the year
			$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();

			// Last date of the year
			$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();

			$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
			$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31
		}

		$allowTasks = array();
		DB::enableQueryLog();
		$queryTask = DB::table('view_taxtasks AS t')->select(
			't.id',
			't.client_full_name',
			't.client_company_name', 
			't.subclient_name', 
			't.status_cycle',
			't.charge',
			't.status_name',
			't.status_color',
			't.priority_name',
			't.priority_color',
			't.category_name',
			't.description',
			't.start_date',
			't.receive_date',
			't.due_date',
			't.complete_date',
			't.taskYear',
			
			't.billed',
			't.documenter_user_name',
			't.preparer_user_name',
			't.reviewer_user_name',
			't.sec_reviewer_user_name',
			't.starred_userids'
		);

		if(!Entrust::can('manage-all-task')){
			if(Entrust::can('manage-subordinate-task')){
				$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
				$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
				$subordinate_users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
				array_push($subordinate_users, \Auth::user()->id);

				$queryTask->where(function($q) use($subordinate_users){
					$q->whereIn('t.documenter_id',$subordinate_users)
						->orWhereIn('t.preparer_id',$subordinate_users)
						->orWhere(function($q1) use($subordinate_users){
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->whereIn('t.reviewer_id',$subordinate_users);
						})
						->orWhere(function($q1) use($subordinate_users){
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->whereIn('t.sec_reviewer_id',$subordinate_users);
						})
						->orWhere('t.user_id','=',\Auth::user()->id)
						->orWhere('t.client_manager_id',\Auth::user()->id)
						->orWhere('t.manager_id','=',\Auth::user()->id)
						->orWhere('t.territory_head_id','=',\Auth::user()->id);
				});
			} else {
				$queryTask->where(function($q) {
					$q->where('t.documenter_id',\Auth::user()->id)
						->orWhere('t.preparer_id',\Auth::user()->id)
						->orWhere(function($q1) {
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->where('t.reviewer_id',\Auth::user()->id);
						})
						->orWhere(function($q1){
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->where('t.sec_reviewer_id',\Auth::user()->id);
						})
						->orWhere('t.preparer_id','=',\Auth::user()->id)
						->orWhere('t.user_id','=',\Auth::user()->id)
						->orWhere('t.client_manager_id',\Auth::user()->id)
						->orWhere('t.manager_id','=',\Auth::user()->id)
						->orWhere('t.territory_head_id','=',\Auth::user()->id);
				});
			}
		}else if(array_key_exists("type",$InputData) && $InputData['type'] == 'assigned'){
			$queryTask->where(function($q) {
				$q->where('t.documenter_id',\Auth::user()->id)
					->orWhere('t.preparer_id',\Auth::user()->id)
					->orWhere(function($q1) {
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->where('t.reviewer_id',\Auth::user()->id);
					})
					->orWhere(function($q1){
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->where('t.sec_reviewer_id',\Auth::user()->id);
					});
			});
			
		}else if(array_key_exists("user_id",$InputData) && $InputData['user_id'] && count($InputData['user_id'])){
			$queryTask->where(function($q) use($InputData){
				$q->whereIn('t.documenter_id',$InputData['user_id'])
					->orWhereIn('t.preparer_id',$InputData['user_id'])
					->orWhere(function($q1) use($InputData){
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->whereIn('t.reviewer_id',$InputData['user_id']);
					})
					->orWhere(function($q1) use($InputData){
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->whereIn('t.sec_reviewer_id',$InputData['user_id']);
					});
			});
		}
		
		$queryTask->whereNotIn('t.client_id',config('config.unison_tax_practice_client_id'));
		$queryTask->whereBetween('t.receive_date',[$start_date,$end_date]);

		if(array_key_exists("task_category_id",$InputData) && is_array($InputData['task_category_id']) && count($InputData['task_category_id']))
			$queryTask->whereIn('t.task_category_id',$InputData['task_category_id']);

		if(array_key_exists("task_priority_id",$InputData) && is_array($InputData['task_priority_id']) && count($InputData['task_priority_id']) )
			$queryTask->whereIn('t.task_priority_id',$InputData['task_priority_id']);

		if(array_key_exists("client_id",$InputData) && $InputData['client_id'])
			$queryTask->where('t.client_id',$InputData['client_id']);
				
		if(array_key_exists("task_status_id",$InputData) && is_array($InputData['task_status_id']) && count($InputData['task_status_id']))
			$queryTask->whereIn('t.task_status_id',$InputData['task_status_id']);	

		if(array_key_exists("receive_date_start",$InputData) && $InputData['receive_date_start'] && array_key_exists("receive_date_end",$InputData) && $InputData['receive_date_end'] )
			$queryTask->whereBetween('t.receive_date',[convertDate($InputData['receive_date_start']),convertDate($InputData['receive_date_end'])]);
		
		if(array_key_exists("start_date_start",$InputData) && $InputData['start_date_start'] && array_key_exists("start_date_end",$InputData) && $InputData['start_date_end'] )
			$queryTask->whereBetween('t.start_date',[convertDate($InputData['start_date_start']),convertDate($InputData['start_date_end'])]);

		if(array_key_exists("due_date_start",$InputData) && $InputData['due_date_start'] && array_key_exists("due_date_end",$InputData) && $InputData['due_date_end'] )
			$queryTask->whereBetween('t.due_date',[convertDate($InputData['due_date_start']),convertDate($InputData['due_date_end'])]);

		if(array_key_exists("complete_date_start",$InputData) && $InputData['complete_date_start'] && array_key_exists("complete_date_end",$InputData) && $InputData['complete_date_end'] )
			$queryTask->whereBetween('t.complete_date',[convertDate($InputData['complete_date_start']),convertDate($InputData['complete_date_end'])]);
		
		if(array_key_exists("territory_head",$InputData) && $InputData['territory_head'])
			$queryTask->whereIn('t.territory_head_id',$InputData['territory_head']);
			
		if(array_key_exists("location_id",$InputData) && $InputData['location_id'])
			$queryTask->whereIn('t.location_id',$InputData['location_id']);

		if(array_key_exists("documenter_user",$InputData) && $InputData['documenter_user'])
			$queryTask->whereIn('t.documenter_user_name',$InputData['documenter_user']);	

		if(array_key_exists("preparer_user",$InputData) && $InputData['preparer_user'])
			$queryTask->whereIn('t.preparer_user_name',$InputData['preparer_user']);
		
		if(array_key_exists("reviewer_user",$InputData) && $InputData['reviewer_user'])
			$queryTask->whereIn('t.reviewer_user_name',$InputData['reviewer_user']);	
		
		if(array_key_exists("type",$InputData) && $InputData['type'] == 'owned')
		$queryTask->where('t.user_id',\Auth::user()->id);
		
		if($orderDir && $orderColumns && in_array($orderColumns, $taskArray)){
			$queryTask->orderBy($columns[$orderColumns], $orderDir);
		}else{
			$queryTask->orderBy('t.due_date', 'asc');
		}
		
		if($searchValue){
			$searchValue == trim($searchValue);
			$queryTask->where(function($q) use($searchValue){
				$q->where('t.client_full_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.client_company_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.subclient_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.status_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.priority_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.category_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.description', 'like', '%'.$searchValue.'%');	
				$q->orWhere('t.documenter_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.preparer_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.reviewer_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.sec_reviewer_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.taskYear', 'like', '%'.$searchValue.'%');
									
			});
		}
		
		$totalRecords = $queryTask->count('t.id');
		if($orderLength!= '-1'){
			$tasks = $queryTask->limit($orderLength)->offset($start)->get();
		}else{
			$tasks = $queryTask->get();
		}
		//dd(DB::getQueryLog($tasks));
		$rows = array();
		
		foreach($tasks as $t){
			
			$status_wisespend_array = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"),"task_status")
					->where('task_id',$t->id)
					->groupBy("task_id")
					->groupBy("task_status")
					->get();
			$spendHrs = 0;	
			$spend_wo_supporter = 0;	
			$status_wisespend = '<ol style=padding-left:10px; class=text-left>';
			foreach($status_wisespend_array as $swa){
				if($swa->task_status && $swa->task_status != ''){
					$spendHrs = $swa->hours + $spendHrs;
					if(!str_contains($swa->task_status, 'Supporter')) { 
						$spend_wo_supporter = $swa->hours + $spend_wo_supporter;
					}
					$swaH = round(isset($swa->hours) ? $swa->hours : 0, 2);
					$status_wisespend .= '<li>'.$swa->task_status.':- '.decimal_to_time($swaH).' Hrs.</li>';
				}
			}		
			$status_wisespend .= '</ol>';
			$spendHrs = round($spendHrs, 2);
			$spend_wo_supporter_time = round($spend_wo_supporter, 2);
			$spendHrs = '<span data-toggle="tooltip" data-html="true" title="'.$status_wisespend.'">'.$spendHrs.'</span>';

			$status = '<span class="label" style="background:'.$t->status_color.'">'.$t->status_name.'</span>';
			$status_cycle = '';
			switch($t->status_cycle){
				case '0':
					$status_cycle = '<span class="label" style="background:#ddd" >Normal</span>';
				break;
				case '1':
					$status_cycle = '<span class="label" style="background:#8a8a8a" >Update 1</span>';
				break;
				case '2':
					$status_cycle = '<span class="label" style="background:#383838" >Update 2</span>';
				break;
			}
			
			$task_charge = '';
			if ($t->charge >= 0 && $t->charge <= 100) {
				if($t->charge ==0)
				{
					$task_charge = '<span class="label" style="background:#8a8a8a">Trial Job</span>';
				}
				else
				{
					$task_charge = '<span class="label" style="background:#8a8a8a">Charge ' . $t->charge . '</span>';
				}	
			} else {
				$task_charge = '<span class="label" style="background:#8a8a8a"> </span>';
			}

			$row = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				((\App\StarredTask::where('user_id',\Auth::user()->id)->where('task_id',$t->id)->count()) ? 
					('<a href="#" data-ajax="1" data-extra="&task_id='.$t->id.'" data-source="/tax-task-starred" class="btn btn-xs btn-default"> <i class="fa fa-star starred" data-toggle="tooltip" title="'.trans('messages.remove').' '.trans('messages.favourite').'"></i></a>') : ('<a href="#" data-ajax="1" data-extra="&task_id='.$t->id.'" data-source="/tax-task-starred" class="btn btn-xs btn-default"> <i class="fa fa-star-o" data-toggle="tooltip" title="'.trans('messages.mark').' '.trans('messages.as').' '.trans('messages.favourite').'"></i></a>')).
				(Entrust::can('edit-task') ? '<a href="#" data-href="/taxtask/'.$t->id.'/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-task') ? delete_form(['taxtask.destroy',$t->id]) : '').
				'</div>',
				$t->client_full_name.' ('.$t->client_company_name.')',
				$t->subclient_name,
				$task_charge,
				$status,
				$status_cycle,
				$t->category_name,
				$t->priority_name,
				showDate($t->receive_date),
				showDate($t->due_date),
				showDate($t->complete_date),
				$t->documenter_user_name,
				$t->preparer_user_name,
				$t->reviewer_user_name,
				$t->sec_reviewer_user_name,
				$t->taskYear,
				
				$spendHrs,
				$spend_wo_supporter_time,
				$t->description
				);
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
	 
	public function training(){
		
		$getAccountAccessType=getAccountAccessType(\Auth::user()->id);
		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		if($getAccountAccessType==1)
		    return redirect('/home')->withErrors(trans('messages.permission_denied'));
		$data = array(
	        		trans('messages.option'),
					trans('messages.client'),
					trans('messages.sub').' '.trans('messages.client'),
					'Charge',
	        		trans('messages.status'),
					trans('messages.status_cycle'),
					trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
	        		trans('messages.priority'),
					trans('messages.receive').' '.trans('messages.date'),
	        		trans('messages.due').' '.trans('messages.date'),
	        		trans('messages.complete').' '.trans('messages.date'),
	        		'Documenter '.trans('messages.user'),
	        		trans('messages.preparer').' '.trans('messages.user'),
					trans('messages.reviewer').' '.trans('messages.user'),
					'Second '.trans('messages.reviewer').' '.trans('messages.user'),
					trans('messages.year'),
					'Spending Hrs.',
					'Description /Memo.',
        		);

		$data = putCustomHeads($this->form, $data);
		//array_push($data, 'Spending Hrs.');
		$table_data['tax-task-table'] = array(
				'source' => 'taxtask/training',
				'title' => 'Tax Task List',
				'id' => 'tax_task_table',
				'data' => $data,
				'form' => 'training-tax-task-filter-form'
			);
		
		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
		$task_statuses = \App\TaxTaskStatus::all()->pluck('name','id')->all();
		$task_frequency = \App\TaskFrequency::all()->pluck('name','id')->all();
		
		$clients = array();
		//$clients = \App\CustomClient::all()->pluck('full_name_with_company_manager','id')->all();
	    /*$config_unison_client = config('config.unison_client_id');
		foreach($config_unison_client as $uc){
			$clients[$uc] = 'Unison Globus (Unison Globus internal)';
		}*/
		if(!Entrust::can('create-task')){
			$config_unison_client = config('config.unison_tax_client_id');
				foreach($config_unison_client as $uc){
					$clients[$uc] = 'Unison Globus (Unison Globus internal)';
				}	
		}
		else
		{	
		    /***
		    *  Tax & both users which assign as manager in clients
		    *  that clients fetch here
		    **/
		        $clients =getTaxClient();
    		
		 	    $config_unison_client = config('config.unison_tax_client_id');
				foreach($config_unison_client as $uc){
					$clients[$uc] = 'Unison Globus (Unison Globus internal)';
				}		
		}	
		
        $query = getAccessibleTaxUser();
        $users = $query->get()->pluck('full_name_with_designation','id')->all();
		$users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'taxtask';

        $territoryHeadIds = getTerritoryHeadUserIds();
		$query = \App\User::whereHas('profile',function($qry){$qry->whereIn('user_access_type',[2,3]); });
		$query->whereIn('id',$territoryHeadIds);
		$territoryHeadUsers = $query->get()->pluck('full_name_with_designation','id')->all();
		
		return view('taxtask.training_task',compact('table_data','territoryHeadUsers','assets','menu','task_categories','task_priorities','users', 'task_statuses', 'task_frequency', 'clients'));
	}

	public function training_lists(Request $request){
		
		$getAccountAccessType=getAccountAccessType(\Auth::user()->id);

		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		if($getAccountAccessType==1)
		    return redirect('/home')->withErrors(trans('messages.permission_denied'));	

		$columns = array( 
			0 =>'t.id', 
			1 => 't.client_full_name',
			2=> 't.subclient_name',
			3=>'t.charge', 
			4 => 't.status_name',
			4 => 't.status_cycle',
			5=> 't.category_name',
			6=>'t.priority_name',
			7=>'t.receive_date',
			8=>'t.due_date',
			9=>'t.complete_date',
			10=>'t.documenter_user_name',
			11=>'t.preparer_user_name',
			12=>'t.reviewer_user_name',
			13=>'t.sec_reviewer_user_name',
			14=>'t.taskYear',
			15=>'t.id',
			16=>'t.id',
			17=>'t.description'
		);
		$taskArray = [0,1,2,3,4,5,6,7,8,9,10,12,13,14,15,16,17];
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


		$queryTask = DB::table('view_taxtasks_unison AS t')->select(
			't.id',
			't.client_full_name',
			't.client_company_name', 
			't.subclient_name', 
			't.status_cycle',
			't.charge',
			't.status_name',
			't.status_color',
			't.priority_name',
			't.priority_color',
			't.category_name',
			't.description',
			't.start_date',
			't.receive_date',
			't.due_date',
			't.complete_date',
			't.taskYear',
			't.billed',
			't.documenter_user_name',
			't.preparer_user_name',
			't.reviewer_user_name',
			't.sec_reviewer_user_name',
			't.starred_userids'
		);

		if(!Entrust::can('manage-all-task')){
			if(Entrust::can('manage-subordinate-task')){
				$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
				$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
				$subordinate_users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
				array_push($subordinate_users, \Auth::user()->id);

				$queryTask->where(function($q) use($subordinate_users){
					$q->whereIn('t.documenter_id',$subordinate_users)
						->orWhereIn('t.preparer_id',$subordinate_users)
						->orWhere(function($q1) use($subordinate_users){
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->whereIn('t.reviewer_id',$subordinate_users);
						})
						->orWhere(function($q1) use($subordinate_users){
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->whereIn('t.sec_reviewer_id',$subordinate_users);
						})
						->orWhere('t.user_id','=',\Auth::user()->id)
						->orWhere('t.client_manager_id',\Auth::user()->id)
						->orWhere('t.manager_id','=',\Auth::user()->id)
						->orWhere('t.territory_head_id','=',\Auth::user()->id);
				});
			} else {
				$queryTask->where(function($q) {
					$q->where('t.documenter_id',\Auth::user()->id)
						->orWhere('t.preparer_id',\Auth::user()->id)
						->orWhere(function($q1) {
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->where('t.reviewer_id',\Auth::user()->id);
						})
						->orWhere(function($q1){
						$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
							->where('t.sec_reviewer_id',\Auth::user()->id);
						})
						->orWhere('t.user_id','=',\Auth::user()->id)
						->orWhere('t.client_manager_id',\Auth::user()->id)
						->orWhere('t.manager_id','=',\Auth::user()->id)
						->orWhere('t.territory_head_id','=',\Auth::user()->id);
				});
			}
		}else if(array_key_exists("type",$InputData) && $InputData['type'] == 'assigned'){
			$queryTask->where(function($q) {
				$q->where('t.documenter_id',\Auth::user()->id)
					->orWhere('t.preparer_id',\Auth::user()->id)
					->orWhere(function($q1) {
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->where('t.reviewer_id',\Auth::user()->id);
					})
					->orWhere(function($q1){
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->where('t.sec_reviewer_id',\Auth::user()->id);
					});
			});
			
		}else if(array_key_exists("user_id",$InputData) && $InputData['user_id'] && count($InputData['user_id'])){
			$queryTask->where(function($q) use($InputData){
				$q->whereIn('t.documenter_id',$InputData['user_id'])
					->orWhereIn('t.preparer_id',$InputData['user_id'])
					->orWhere(function($q1) use($InputData){
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->whereIn('t.reviewer_id',$InputData['user_id']);
					})
					->orWhere(function($q1) use($InputData){
					$q1->whereIn('t.task_status_id',config('config.ready_for_review_id_for_reviwer'))
						->whereIn('t.sec_reviewer_id',$InputData['user_id']);
					});
			});
		}
		$unison_tax_practice_client_id = config('config.unison_tax_practice_client_id');
		
		/**** Remove Unison Client id  from listing */
		if (($key = array_search(9, $unison_tax_practice_client_id)) !== false) {
			unset($unison_tax_practice_client_id[$key]);
		}
		$queryTask->whereIn('t.client_id',$unison_tax_practice_client_id);

		if(array_key_exists("task_category_id",$InputData) && is_array($InputData['task_category_id']) && count($InputData['task_category_id']))
			$queryTask->whereIn('t.task_category_id',$InputData['task_category_id']);

		if(array_key_exists("task_priority_id",$InputData) && is_array($InputData['task_priority_id']) && count($InputData['task_priority_id']) )
			$queryTask->whereIn('t.task_priority_id',$InputData['task_priority_id']);

		if(array_key_exists("client_id",$InputData) && $InputData['client_id'])
			$queryTask->where('t.client_id',$InputData['client_id']);
				
		if(array_key_exists("task_status_id",$InputData) && is_array($InputData['task_status_id']) && count($InputData['task_status_id']))
			$queryTask->whereIn('t.task_status_id',$InputData['task_status_id']);	

		if(array_key_exists("receive_date_start",$InputData) && $InputData['receive_date_start'] && array_key_exists("receive_date_end",$InputData) && $InputData['receive_date_end'] )
			$queryTask->whereBetween('t.receive_date',[convertDate($InputData['receive_date_start']),convertDate($InputData['receive_date_end'])]);
		
		if(array_key_exists("start_date_start",$InputData) && $InputData['start_date_start'] && array_key_exists("start_date_end",$InputData) && $InputData['start_date_end'] )
			$queryTask->whereBetween('t.start_date',[convertDate($InputData['start_date_start']),convertDate($InputData['start_date_end'])]);

		if(array_key_exists("due_date_start",$InputData) && $InputData['due_date_start'] && array_key_exists("due_date_end",$InputData) && $InputData['due_date_end'] )
			$queryTask->whereBetween('t.due_date',[convertDate($InputData['due_date_start']),convertDate($InputData['due_date_end'])]);

		if(array_key_exists("complete_date_start",$InputData) && $InputData['complete_date_start'] && array_key_exists("complete_date_end",$InputData) && $InputData['complete_date_end'] )
			$queryTask->whereBetween('t.complete_date',[convertDate($InputData['complete_date_start']),convertDate($InputData['complete_date_end'])]);
		
		if(array_key_exists("territory_head",$InputData) && $InputData['territory_head'])
			$queryTask->whereIn('cp.territory_head_id',$InputData['territory_head']);
			
		if(array_key_exists("location_id",$InputData) && $InputData['location_id'])
			$queryTask->whereIn('p.location_id',$InputData['location_id']);
		
		if(array_key_exists("type",$InputData) && $InputData['type'] == 'owned')
		$queryTask->where('t.user_id',\Auth::user()->id);
		
		if($orderDir && $orderColumns && in_array($orderColumns, $taskArray)){
			$queryTask->orderBy($columns[$orderColumns], $orderDir);
		}else{
			$queryTask->orderBy('t.due_date', 'asc');
		}
		
		if($searchValue){
			$searchValue == trim($searchValue);
			$queryTask->where(function($q) use($searchValue){
				$q->where('t.client_full_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.client_company_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.subclient_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.status_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.priority_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.category_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.description', 'like', '%'.$searchValue.'%');	
				$q->orWhere('t.documenter_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.preparer_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.reviewer_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.sec_reviewer_user_name', 'like', '%'.$searchValue.'%');
				$q->orWhere('t.taskYear', 'like', '%'.$searchValue.'%');				
			});
		}
		
		$totalRecords = $queryTask->count('t.id');
		if($orderLength!= '-1'){
			$tasks = $queryTask->offset($start)->limit($orderLength)->get();
		}else{
			$tasks = $queryTask->get();
		}
		
		$rows = array();
    	
        foreach($tasks as $t){
			
			$status_wisespend_array = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"),"task_status")
					->where('task_id',$t->id)
					->groupBy("task_id")
					->groupBy("task_status")
					->get();
			$spendHrs = 0;	
			$spend_wo_supporter = 0;	
			$status_wisespend = '<ol style=padding-left:10px; class=text-left>';
			foreach($status_wisespend_array as $swa){
				if($swa->task_status && $swa->task_status != ''){
					$spendHrs = $swa->hours + $spendHrs;
					if(!str_contains($swa->task_status, 'Supporter')) { 
						$spend_wo_supporter = $swa->hours + $spend_wo_supporter;
					}
					$swaH = round(isset($swa->hours) ? $swa->hours : 0, 2);
					$status_wisespend .= '<li>'.$swa->task_status.':- '.decimal_to_time($swaH).' Hrs.</li>';
				}
			}		
			$status_wisespend .= '</ol>';
			$spendHrs = round($spendHrs, 2);
			$spend_wo_supporter_time = round($spend_wo_supporter, 2);
			$spendHrs = '<span data-toggle="tooltip" data-html="true" title="'.$status_wisespend.'">'.$spendHrs.'</span>';

			$status = '<span class="label" style="background:'.$t->status_color.'">'.$t->status_name.'</span>';
			$status_cycle = '';
			switch($t->status_cycle){
				case '0':
					$status_cycle = '<span class="label" style="background:#ddd" >Normal</span>';
				break;
				case '1':
					$status_cycle = '<span class="label" style="background:#8a8a8a" >Update 1</span>';
				break;
				case '2':
					$status_cycle = '<span class="label" style="background:#383838" >Update 2</span>';
				break;
			}
			
			$task_charge = '';
			if ($t->charge >= 0 && $t->charge <= 100) {
				if($t->charge ==0)
				{
					$task_charge = '<span class="label" style="background:#8a8a8a">Trial Job</span>';
				}
				else
				{
					$task_charge = '<span class="label" style="background:#8a8a8a">Charge ' . $t->charge . '</span>';
				}	
			} else {
				$task_charge = '<span class="label" style="background:#8a8a8a"> </span>';
			}

			$row = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				(Entrust::can('edit-task') ? '<a href="#" data-href="/taxtask/'.$t->id.'/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-task') ? delete_form(['taxtask.destroy',$t->id]) : '').
				'</div>',
				$t->client_full_name.' ('.$t->client_company_name.')',
				$t->subclient_name,
				$task_charge,
				$status,
				$status_cycle,
				$t->category_name,
				$t->priority_name,
				showDate($t->receive_date),
				showDate($t->due_date),
				showDate($t->complete_date),
				$t->documenter_user_name,
				$t->preparer_user_name,
				$t->reviewer_user_name,
				$t->sec_reviewer_user_name,
				$t->taskYear,
				$spendHrs,
				$spend_wo_supporter_time,
				$t->description
				);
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
	public function TrainingEdit(TaxTask $task,$id){
		$task = TaxTask::find($id);
	    if(\Auth::user()->Profile->Designation->Department->id != 1 ){
		    if(!Entrust::can('edit-task')){
		        if($task->user_id != \Auth::user()->id)
		        {
                    return view('global.error',['message' => trans('messages.permission_denied')]);
		        }    
		    }    
	    }
		if(\Auth::user()->Profile->Designation->Department->id != 1 ){
			if($task->UserAdded->Profile->Designation->Department->id != \Auth::user()->Profile->Designation->Department->id){
			    if($request->has('ajax_submit')){
    			     return view('global.error',['message' => trans('messages.permission_denied')]);
			    }
				//return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
			}	
		}
        $territoryHeadIds = getTerritoryHeadUserIds();
		$query = \App\User::whereHas('profile',function($qry){$qry->whereIn('user_access_type',[2,3]); });
		$query->whereIn('id',$territoryHeadIds);
		$territoryHeadUsers = $query->get()->pluck('full_name_with_designation','id')->all();
		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
		$task_frequency = \App\TaskFrequency::all()->pluck('name','id')->all();
        $query = getAccessibleTaxUser();
        $users = $query->get()->pluck('full_name_with_designation','id')->all();
        $users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$preparer_user = '';
		$reviewer_user = '';
		$documenter_user='';
		$custom_field_values = getCustomFieldValues($this->form,$task->id);
		foreach($task->TaxUser as $user){ 
			$preparer_user = $user->id;
		}
		foreach($task->user_review as $user){ 
			$reviewer_user = $user->id;
		}

        foreach($task->user_documenter as $user){ 
			$documenter_user = $user->id;
		}
		$clients = \App\CustomClient::where('id',$task->client_id)->get()->pluck('full_name_with_company_manager','id')->all();
		$config_unison_client = config('config.unison_tax_client_id');
		foreach($config_unison_client as $uc){
			$clients[$uc] = 'Unison Globus (Unison Globus internal)';
		}
		$subclients = \App\SubClient::where('client_id',$task->client_id)->get()->pluck('name', 'id')->all();
        return view('taxtask.training_edit',compact('task','task_categories','task_priorities','users','documenter_user','preparer_user', 'reviewer_user', 'clients','subclients','task_frequency','territoryHeadUsers','custom_field_values'));
	}
	public function training_update(TaxTaskRequest $request, $id){
		$task = TaxTask::find($id);
		if(!Entrust::can('edit-task')){
		    if($task->user_id != \Auth::user()->id){
    	        if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/home')->withErrors(trans('messages.permission_denied'));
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
		if(!$request->has('territory_head_id')){
			$request->merge(['territory_head_id' => NULL]);
		}
		if(!$request->has('task_frequency_id')){
			$request->merge(['task_frequency_id' => 1]);
		}
		$data = $request->all();
		
		$data['start_date'] = ($data['start_date'] == '') ? NULL: convertDate($data['start_date']);
		
		$data['receive_date'] = ($data['receive_date'] == '') ? date('Y-m-d'): convertDate($data['receive_date']);
		$data['due_date'] = ($data['due_date'] == '') ? date('Y-m-d') : convertDate($data['due_date']);
        
        $user_review = $taxuser = 0;
        foreach($task->taxuser as $user){
    		$taxuser =  $user->id;
		}	
	    foreach($task->user_review as $user){
			if($user->pivot->type ==0)
			{
				$user_review = $user->id;
			}
		}
        
        $user_changed = 0;
        if($taxuser != $request->input('user_id') || $user_review != $request->input('review_user_id')){
            $user_changed = 1;
        }  
        
        $task->fill($data);
	    $task->description = clean($request->input('description'));
		$task->save();
		$task->user_review()->sync(($request->input('review_user_id')) ? [$request->input('review_user_id')] : []);
	    $task->taxuser()->sync(($request->input('user_id')) ? [$request->input('user_id')] : []);
	    $task->user_documenter()->sync(($request->input('documenter_user_id')) ? [$request->input('documenter_user_id')] : []);

		$task->documenter_id = ($request->input('documenter_user_id')) ? $request->input('documenter_user_id') : NULL;
		$task->preparer_id = ($request->input('user_id')) ? $request->input('user_id') : NULL;
		$task->reviewer_id = ($request->input('review_user_id')) ? $request->input('review_user_id') : NULL;

		$task->save();

	    //Email Start
        if($user_changed == 1){
    		if(!in_array($request->input('client_id'), config('config.unison_client_id'))){
    		    $template = \App\Template::whereSlug('task-assign-email')->first();
    			$body = ($template) ? $template->body : '';
    			$subject = ($template) ? $template->subject : '';
                $user_id = \Auth::user()->id;
    			$review_user=\App\User::where('id',$request->input('review_user_id'))->first();
    			$manager_id=\App\User::where('id',$task->TaskClient->ClientProfile->manager_id)->first();
    			$created_by_email=\App\User::where('id',$user_id)->first();
    			
    			if(	isset($review_user))
    			{
    			    $review_user_email=$review_user['email'];
    			}
    			else
    			{
    			    $review_user_email='noreply@unisonglobus.com'; 
    			}
    			if(	isset($manager_id))
    			{
    			    $manager_id_email=$manager_id['email'];
    			}
    			else
    			{
    			    $manager_id_email='noreply@unisonglobus.com'; 
    			}
    		
    			foreach($task->TaxUser as $user){	
    					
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
    								  "ccRecipients"=> [
    									["emailAddress" => ["address" =>$review_user_email]],
    									["emailAddress" => ["address" =>$manager_id_email]],
    									["emailAddress" => ["address" =>$created_by_email['email']]],
    								   ],
    							       ],
    							        "saveToSentItems" => "true",
    						];		
    				$message=json_encode($Body_Message, true);  
    				$response_email = EmailController::send_email_graph($subject,$message);
    				if (is_array($response_email) ||  $response_email['status'] == 'error'){
    				    if($request->has('ajax_submit')){
                            $response = ['message' => $response_email['message'], 'status' => 'success', 'redirect'=>'/taxtask']; 
                            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                        }
                		return redirect()->back()->withSuccess($response_email['message']);
    				}
    		        $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));
    			}
    		}
        }
        
        
		$this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_updated']);
		
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.taxtask').' '.trans('messages.updated'), 'status' => 'success','redirect'=>'/tax-task/training']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/taxtask')->withSuccess(trans('messages.taxtask').' '.trans('messages.updated'));
	}
    public function taxPastManualEntryStore(TaxPastManualEntryRequest $request ,TaxTask $task){
			 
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

		if(!$request->has('task_frequency_id')){
			$request->merge(['task_frequency_id' => 1]);
		}
		
		$laststage = \DB::table("tax_task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		$data = $request->all();
	    $data['start_date'] = convertDate($request->input('start_date'));
		$data['receive_date'] =convertDate($request->input('start_date'));
		$data['due_date'] = convertDate($request->input('start_date'));
		$data['complete_date'] = convertDate($request->input('start_date'));
		$data['task_priority_id'] = 5;
		
		
		
		/*$data['start_date'] = convertDate($data['start_date']);
		$data['receive_date'] = convertDate($data['receive_date']);
		$data['due_date'] = convertDate($data['due_date']);*/
	   
		$task->fill($data);
        
		$task->title =showDateTime(date('Y-m-d H:i:s'));
		
	    $task->description = clean($request->input('description'));
	    $task->user_id = $request->input('user_id');
	    $user_id = $request->input('user_id');
		$task->task_status_id = 1;
		if(in_array($request->input('client_id'), config('config.unison_tax_client_id'))){
			$task->task_status_id = $laststage->id;
			$task->complete_date=convertDate($request->input('start_date'));
			$task->billed = 1;
		    $task->save();
			$task->taxuser()->sync([$user_id]);
			$syncData = [];

			$reviewUser = $user_id;
			$secondReviewUser = $user_id;

			if ($reviewUser) {
				$syncData[$reviewUser] = ['type' => 0];
			}

			if ($secondReviewUser) {
				$syncData[$secondReviewUser] = ['type' => 1];
			}

			$task->user_review()->sync($syncData);
			$task->user_documenter()->sync([$user_id]);

			$task->documenter_id = $user_id;
			$task->preparer_id = $user_id;
			$task->reviewer_id = $user_id;
			$task->sec_reviewer_id = $user_id;
          
			$manualDate = convertDate($request->input('start_date')).' 15:00:00';
			$manualtime = $request->input('manualtime');
            if (is_numeric($manualtime)) {$manualHour = $manualtime / 60;}else{$manualHour = 0;}
            $manualDateEnd = date('Y-m-d H:i:s',strtotime('+'.$manualtime.' minutes',strtotime($manualDate)));
		
			if($manualHour!=0){
				$TimeEntries = \App\TaxTimeEntries::create([
					'task_id' => $task->id,
					'user_id' => $user_id,
					'hour' => $manualHour,
					'actual_hour' => $manualHour,
					'task_status' =>'Manual',
					'submit_date' =>$manualDate,
					'final_submit_date' => $manualDateEnd,
					'is_submited' => '1'
				]);
				
				$TimeEntriesTrans = \App\TaxTimeEntriesTransactions::create([
					'time_entries_id' => $TimeEntries->id,
					'hour' => $manualHour,
					'submit_date' => $manualDate,
					'end_date' =>$manualDateEnd
				]);
				
			}
		}
		
		$task->manager_id = $task->TaskClient->ClientProfile->manager_id;
		$task->territory_head_id = $task->TaskClient->ClientProfile->territory_head_id;

		$task->save();
		
		$this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_added']);
		if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.added'), 'status' => 'success', 'redirect'=>'/taxmanualentries']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.taxtask').' '.trans('messages.added'));	
	}
	public function store(TaxTaskRequest $request, TaxTask $task){
			 
		if(!Entrust::can('create-task') && !in_array($request->input('client_id'), config('config.unison_client_id'))){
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
		    
		  /*  if(!$request->has('billed')){
				if($request->has('ajax_submit')){
					$response = ['message' => 'Select Bill Type!', 'status' => 'error']; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
			}*/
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
		
		$laststage = \DB::table("tax_task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		$data = $request->all();
	    $data['start_date'] = ($data['start_date'] == '') ? NULL: convertDate($data['start_date']);
		$data['receive_date'] = ($data['receive_date'] == '') ? date('Y-m-d'): convertDate($data['receive_date']);
		$data['due_date'] = ($data['due_date'] == '') ? date('Y-m-d'): convertDate($data['due_date'])	;
		
		/*$data['start_date'] = convertDate($data['start_date']);
		$data['receive_date'] = convertDate($data['receive_date']);
		$data['due_date'] = convertDate($data['due_date']);*/
	    $task->fill($data);
        
		$task->title =showDateTime(date('Y-m-d H:i:s'));
		if($request->input('client_id')==9)
		{
			$task->task_status_id = 8;
		}else
		{
			$task->task_status_id = 1;
		}
	  
	    $task->description = $request->input('description');
	    $task->user_id = \Auth::user()->id;
	    $user_id = \Auth::user()->id;
		
		
		$task->save();
		
		if(in_array($request->input('client_id'), config('config.unison_client_id'))){
		    
		        $manualDate =  date('Y-m-d 15:00:00');
		        $complete_date = date('Y-m-d');
		    if(date('H:i:s') > '00:00:00' && date('H:i:s') < '04:59:59'){
		        $manualDate = Carbon::now()->subDays(1)->format('Y-m-d 15:00:00');
		        $complete_date = Carbon::now()->subDays(1)->format('Y-m-d');
		    }
		   if($request->input('client_id')==9)
			{
				$task->task_status_id = 8;
				$task->complete_date=$complete_date;
			}else
			{
				$task->task_status_id = 1;
			}
			$task->documenter_id = $user_id;
			$task->preparer_id = $user_id;
			$task->reviewer_id = $user_id;
			$task->sec_reviewer_id = $user_id;
		    $task->save();
			$task->taxuser()->sync([$user_id]);
			
			$syncData = [];

				$reviewUser = $user_id;
				$secondReviewUser = $user_id;

				if ($reviewUser) {
					$syncData[$reviewUser] = ['type' => 0];
				}

				if ($secondReviewUser) {
					$syncData[$secondReviewUser] = ['type' => 1];
				}

			$task->user_review()->sync($syncData);
			
            $task->user_documenter()->sync([$user_id]);
			
			$manualtime = $request->input('manualtime');
            if (is_numeric($manualtime)) {$manualHour = $manualtime / 60;}else{$manualHour = 0;}
            $manualDateEnd = date('Y-m-d H:i:s',strtotime('+'.$manualtime.' minutes',strtotime($manualDate)));
			
			if($manualHour!=0){
				$TimeEntries = \App\TaxTimeEntries::create([
					'task_id' => $task->id,
					'user_id' => $user_id,
					'hour' => $manualHour,
					'actual_hour' => $manualHour,
					'task_status' => 'Manual',
					'submit_date' =>$manualDate,
					'final_submit_date' => $manualDateEnd,
					'is_submited' => '1'
				]);
				
				$TimeEntriesTrans = \App\TaxTimeEntriesTransactions::create([
					'time_entries_id' => $TimeEntries->id,
					'hour' => $manualHour,
					'submit_date' => $manualDate,
					'end_date' =>$manualDateEnd
				]);
				$TimeEntries->task_status = 'Manual';
				$TimeEntries->save();
				
			}
		}else{
			$task->taxuser()->sync(($request->input('user_id')) ? [$request->input('user_id')] : []);
			
			$syncData = [];

				$reviewUser = $request->input('review_user_id');
				$secondReviewUser = $request->input('second_review_user_id');

				if ($reviewUser) {
					$syncData[$reviewUser] = ['type' => 0];
				}

				if ($secondReviewUser) {
					$syncData[$secondReviewUser] = ['type' => 1];
				}

			$task->user_review()->sync($syncData);

			$task->user_documenter()->sync(($request->input('documenter_user_id')) ? [$request->input('documenter_user_id')] : []);

			/*** Store Documenter, Preparer, Reviewer ids in tax_task table */
			$task->documenter_id = ($request->input('documenter_user_id')) ? $request->input('documenter_user_id') : NULL;
			$task->preparer_id = ($request->input('user_id')) ? $request->input('user_id') : NULL;
			$task->reviewer_id = ($request->input('review_user_id')) ? $request->input('review_user_id') : NULL;
			$task->sec_reviewer_id = ($request->input('second_review_user_id')) ? $request->input('second_review_user_id') : NULL;
		}
		
		if($request->has('billed'))
		{
			$task->billed=$request->input('billed');
		}
		else
		{
			$task->billed=2;
		}
		
		$task->manager_id = $task->TaskClient->ClientProfile->manager_id;
		$task->territory_head_id = $task->TaskClient->ClientProfile->territory_head_id;
		$task->save();
		$this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_added']);

		//Email Start
		/*if(!in_array($request->input('client_id'), config('config.unison_client_id'))){
		    $template = \App\Template::whereSlug('task-assign-email')->first();
			$body = ($template) ? $template->body : '';
			$subject = ($template) ? $template->subject : '';

			$review_user=\App\User::where('id',$request->input('review_user_id'))->first();
			$manager_id=\App\User::where('id',$task->TaskClient->ClientProfile->manager_id)->first();
			$created_by_email=\App\User::where('id',$user_id)->first();
			$documenter_user=\App\User::where('id',$request->input('documenter_user_id'))->first();
			if(	isset($documenter_user))
			{
			    $documenter_user_email=$documenter_user['email'];
			}
			else
			{
			    $documenter_user_email='noreply@unisonglobus.com'; 
			}
			if(	isset($review_user))
			{
			    $review_user_email=$review_user['email'];
			}
			else
			{
			    $review_user_email='noreply@unisonglobus.com'; 
			}
			if(	isset($manager_id))
			{
			    $manager_id_email=$manager_id['email'];
			}
			else
			{
			    $manager_id_email='noreply@unisonglobus.com'; 
			}
		
			foreach($task->TaxUser as $user){	
					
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
								  "ccRecipients"=> [
								    ["emailAddress" => ["address" =>$documenter_user_email]],
									["emailAddress" => ["address" =>$review_user_email]],
									["emailAddress" => ["address" =>$manager_id_email]],
									["emailAddress" => ["address" =>$created_by_email['email']]],
								   ],
							       ],
							        "saveToSentItems" => "true",
						];		
				$message=json_encode($Body_Message, true);  
				$response_email = EmailController::send_email_graph($subject,$message);
				if (is_array($response_email) ||  $response_email['status'] == 'error'){
				    if($request->has('ajax_submit')){
                        $response = ['message' => $response_email['message'], 'status' => 'success', 'redirect'=>'/taxtask']; 
                        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                    }
            		return redirect()->back()->withSuccess($response_email['message']);
				}
		        $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));
			}
		}*/
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.added'), 'status' => 'success', 'redirect'=>'/taxtask']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.taxtask').' '.trans('messages.added'));	
	}


	public function training_store(TaxTaskRequest $request, TaxTask $task){
			 
	
		if(!Entrust::can('create-task') && !in_array($request->input('client_id'), config('config.unison_client_id'))){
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
		    
		  /*  if(!$request->has('billed')){
				if($request->has('ajax_submit')){
					$response = ['message' => 'Select Bill Type!', 'status' => 'error']; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
			}*/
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
		
		$laststage = \DB::table("tax_task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		$data = $request->all();
	    $data['start_date'] = ($data['start_date'] == '') ? NULL: convertDate($data['start_date']);
		$data['receive_date'] = ($data['receive_date'] == '') ? date('Y-m-d'): convertDate($data['receive_date']);
		$data['due_date'] = ($data['due_date'] == '') ? date('Y-m-d'): convertDate($data['due_date'])	;
		
		/*$data['start_date'] = convertDate($data['start_date']);
		$data['receive_date'] = convertDate($data['receive_date']);
		$data['due_date'] = convertDate($data['due_date']);*/
	    $task->fill($data);
        
		$task->title =showDateTime(date('Y-m-d H:i:s'));
		if($request->input('client_id')==9)
		{
			$task->task_status_id = 8;
		}else
		{
			$task->task_status_id = 1;
		}
	  
	    $task->description = clean($request->input('description'));
	    $task->user_id = \Auth::user()->id;
	    $user_id = \Auth::user()->id;
	  
		$task->save();
		
		if(in_array($request->input('client_id'), config('config.unison_client_id'))){
		    
		        $manualDate =  date('Y-m-d 15:00:00');
		        $complete_date = date('Y-m-d');
		    if(date('H:i:s') > '00:00:00' && date('H:i:s') < '04:59:59'){
		        $manualDate = Carbon::now()->subDays(1)->format('Y-m-d 15:00:00');
		        $complete_date = Carbon::now()->subDays(1)->format('Y-m-d');
		    }
		   if($request->input('client_id')==9)
			{
				$task->task_status_id = 8;
				$task->complete_date=$complete_date;
			}else
			{
				$task->task_status_id = 1;
			}
			$task->documenter_id = $user_id;
			$task->preparer_id = $user_id;
			$task->reviewer_id = $user_id;
		    $task->save();
			$task->taxuser()->sync([$user_id]);
			$task->user_review()->sync([$user_id]);
            $task->user_documenter()->sync([$user_id]);
			
			$manualtime = $request->input('manualtime');
            if (is_numeric($manualtime)) {$manualHour = $manualtime / 60;}else{$manualHour = 0;}
            $manualDateEnd = date('Y-m-d H:i:s',strtotime('+'.$manualtime.' minutes',strtotime($manualDate)));
			
			if($manualHour!=0){
				$TimeEntries = \App\TaxTimeEntries::create([
					'task_id' => $task->id,
					'user_id' => $user_id,
					'hour' => $manualHour,
					'actual_hour' => $manualHour,
					'task_status' => 'Manual',
					'submit_date' =>$manualDate,
					'final_submit_date' => $manualDateEnd,
					'is_submited' => '1'
				]);
				
				$TimeEntriesTrans = \App\TaxTimeEntriesTransactions::create([
					'time_entries_id' => $TimeEntries->id,
					'hour' => $manualHour,
					'submit_date' => $manualDate,
					'end_date' =>$manualDateEnd
				]);
				$TimeEntries->task_status = 'Manual';
				$TimeEntries->save();
				
			}
		}else{
			$task->taxuser()->sync(($request->input('user_id')) ? [$request->input('user_id')] : []);
			$task->user_review()->sync(($request->input('review_user_id')) ? [$request->input('review_user_id')] : []);
			$task->user_documenter()->sync(($request->input('documenter_user_id')) ? [$request->input('documenter_user_id')] : []);

			$task->documenter_id = ($request->input('documenter_user_id')) ? $request->input('documenter_user_id') : NULL;
			$task->preparer_id = ($request->input('user_id')) ? $request->input('user_id') : NULL;
			$task->reviewer_id = ($request->input('review_user_id')) ? $request->input('review_user_id') : NULL;
		}
		
		if($request->has('billed'))
		{
			$task->billed=$request->input('billed');
		}
		else
		{
			$task->billed=2;
		}
		
		$task->manager_id = $task->TaskClient->ClientProfile->manager_id;
		$task->territory_head_id = $task->TaskClient->ClientProfile->territory_head_id;
		$task->save();
		$this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_added']);

		//Email Start
		if(!in_array($request->input('client_id'), config('config.unison_client_id'))){
		    $template = \App\Template::whereSlug('task-assign-email')->first();
			$body = ($template) ? $template->body : '';
			$subject = ($template) ? $template->subject : '';

			$review_user=\App\User::where('id',$request->input('review_user_id'))->first();
			$manager_id=\App\User::where('id',$task->TaskClient->ClientProfile->manager_id)->first();
			$created_by_email=\App\User::where('id',$user_id)->first();
			$documenter_user=\App\User::where('id',$request->input('documenter_user_id'))->first();
			if(	isset($documenter_user))
			{
			    $documenter_user_email=$documenter_user['email'];
			}
			else
			{
			    $documenter_user_email='noreply@unisonglobus.com'; 
			}
			if(	isset($review_user))
			{
			    $review_user_email=$review_user['email'];
			}
			else
			{
			    $review_user_email='noreply@unisonglobus.com'; 
			}
			if(	isset($manager_id))
			{
			    $manager_id_email=$manager_id['email'];
			}
			else
			{
			    $manager_id_email='noreply@unisonglobus.com'; 
			}
		
			foreach($task->TaxUser as $user){	
					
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
								  "ccRecipients"=> [
								    ["emailAddress" => ["address" =>$documenter_user_email]],
									["emailAddress" => ["address" =>$review_user_email]],
									["emailAddress" => ["address" =>$manager_id_email]],
									["emailAddress" => ["address" =>$created_by_email['email']]],
								   ],
							       ],
							        "saveToSentItems" => "true",
						];		
				$message=json_encode($Body_Message, true);  
				$response_email = EmailController::send_email_graph($subject,$message);
				if (is_array($response_email) ||  $response_email['status'] == 'error'){
				    if($request->has('ajax_submit')){
                        $response = ['message' => $response_email['message'], 'status' => 'success', 'redirect'=>'/taxtask']; 
                        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                    }
            		return redirect()->back()->withSuccess($response_email['message']);
				}
		        $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));
			}
		}
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.added'), 'status' => 'success', 'redirect'=>'/tax-task/training']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.taxtask').' '.trans('messages.added'));	
	}
	
	
public function emailTemplate($body,$task,$user){

		$preparer_name='';
		$reviewer_name='';
		
		foreach($task->taxuser as $user){
			$preparer_name .= $user->full_name;
			 
		}	
		foreach($task->user_review as $user){
			if($user->pivot->type ==0)
			{
				$reviewer_name .= $user->full_name;
				
			}
		}
		$timeentries_count = TaxTimeEntries::where('task_id',$task->id)->where('task_status','!=','In Review - Supporter')->where('task_status','!=','In preparation - Supporter')
		->selectRaw('sum(hour) as sum')
		->first();
		$task_time=round($timeentries_count->sum);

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
		$body = str_replace('[TASK_STATUS]',$task->taskStatus->name,$body);
        $body = str_replace('[CURRENT_DATE_TIME]',showDateTime(date('Y-m-d H:i:s')),$body);
		$body = str_replace('[TASK_STATUS]',$task->taskStatus->name,$body);
		$body = str_replace('[TASK_TIME]',$task_time,$body);
        $body = str_replace('[TASK_PREPARER]',$preparer_name,$body);
        $body = str_replace('[TASK_REVIEWER]',$reviewer_name,$body);
        return $body;
	}
	
	public function emailTemplateSecondReviewer($body,$task,$user_list_second_name){
		$body = str_replace('[SECOND_REVIEWER]',$user_list_second_name,$body);
	    $body = str_replace('[BY_USER_NAME]',\Auth::user()->full_name,$body);
		$body = str_replace('[TASK_YEAR]',$task->taskYear,$body);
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
		$body = str_replace('[TASK_STATUS]',$task->taskStatus->name,$body);
        $body = str_replace('[CURRENT_DATE_TIME]',showDateTime(date('Y-m-d H:i:s')),$body);
		$body = str_replace('[TASK_STATUS]',$task->taskStatus->name,$body);
        return $body;
	}
	public function show(TaxTask $task){
		if(!$this->taxtaskAccessible($task->id))
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		$task_statuses = \App\TaxTaskStatus::all('name','id','color');
		if(\Auth::user()->Profile->Designation->Department->id != 1 ){
			/*if($task->UserAdded->Profile->Designation->Department->id != \Auth::user()->Profile->Designation->Department->id){
				return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
			}	*/
		}
		$userWiseTaskStatus = getUserRoleInTask($task);

		$runningseconds = $this->getTaxRunningSecond($task->id);
	
		$runninghometask = $this->getRunningSecondbyUser();
       
		$reviewer_user='';
		$reviewer_user_name='';
		$second_reviewer_user='';
		foreach($task->user_review as $user){ 
			if($user->pivot->type ==0){
				$reviewer_user = $user->id;
				$reviewer_user_name = $user->full_name;
			}else if($user->pivot->type ==1)
			{
				$second_reviewer_user = $user->id;
			}
		}
		
		  $user_list = '';
			
        	foreach($task->taxuser as $user){
        		$user_list = $user->id;
        		//$user_list_re .= $user->full_name;
			}
			
		  $user_documenter = '';
		
        foreach($task->user_documenter as $user){
        	$user_documenter = $user->full_name;
		}		
		//	$suppouser=array($user_list,$reviewer_user,$second_reviewer_user);		
        $query = getAccessibleTaxUser();
	  	// 	$query->whereNotIn('id',$suppouser);
           $users = $query->whereHas('profile',function($q){
            $q->where('designation_id','!=',1);
        })->get()->pluck('full_name_with_designation','id')->all();
        
		$users[\Auth::user()->id]  = \Auth::user()->full_name;
		
		$assets = ['summernote','tags','slider','timer'];
		return view('taxtask.show',compact('task','user_documenter', 'userWiseTaskStatus', 'assets', 'task_statuses', 'runningseconds','users','reviewer_user','reviewer_user_name','second_reviewer_user','runninghometask'));
	}
	public function edit(TaxTask $task){
	    if(\Auth::user()->Profile->Designation->Department->id != 1 ){
		    if(!Entrust::can('edit-task')){
		        if($task->user_id != \Auth::user()->id)
		        {
                    return view('global.error',['message' => trans('messages.permission_denied')]);
		        }    
		    }    
	    }
		if(\Auth::user()->Profile->Designation->Department->id != 1 ){
			if($task->UserAdded->Profile->Designation->Department->id != \Auth::user()->Profile->Designation->Department->id){
			    if($request->has('ajax_submit')){
    			     return view('global.error',['message' => trans('messages.permission_denied')]);
			    }
				//return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
			}	
		}
        $territoryHeadIds = getTerritoryHeadUserIds();
		$query = \App\User::whereHas('profile',function($qry){$qry->whereIn('user_access_type',[2,3]); });
		$query->whereIn('id',$territoryHeadIds);
		$territoryHeadUsers = $query->get()->pluck('full_name_with_designation','id')->all();
		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();
		$task_frequency = \App\TaskFrequency::all()->pluck('name','id')->all();
        $query = getAccessibleTaxUser();
        $users = $query->get()->pluck('full_name_with_designation','id')->all();
        $users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$preparer_user = '';
		$reviewer_user = '';
		$second_reviewer_user ='';
		$documenter_user='';
		$custom_field_values = getCustomFieldValues($this->form,$task->id);
		foreach($task->TaxUser as $user){ 
			$preparer_user = $user->id;
		}

		foreach($task->user_review as $user){ 
			if($user->pivot->type ==0){
				$reviewer_user = $user->id;
			}
		}
		foreach($task->user_review as $user){ 
			if($user->pivot->type ==1){
				$second_reviewer_user = $user->id;
			}
		}

        foreach($task->user_documenter as $user){ 
			$documenter_user = $user->id;
		}
		$clients = \App\CustomClient::where('id',$task->client_id)->get()->pluck('full_name_with_company_manager','id')->all();
		$config_unison_client = config('config.unison_tax_client_id');
		foreach($config_unison_client as $uc){
			$clients[$uc] = 'Unison Globus (Unison Globus internal)';
		}
		$subclients = \App\SubClient::where('client_id',$task->client_id)->get()->pluck('name', 'id')->all();
        return view('taxtask.edit',compact('task','task_categories','task_priorities','users','documenter_user','preparer_user', 'reviewer_user','second_reviewer_user', 'clients','subclients','task_frequency','territoryHeadUsers','custom_field_values'));
	}
	public function update(TaxTaskRequest $request, TaxTask $task){
		if(!Entrust::can('edit-task')){
		    if($task->user_id != \Auth::user()->id){
    	        if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/home')->withErrors(trans('messages.permission_denied'));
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
		if(!$request->has('territory_head_id')){
			$request->merge(['territory_head_id' => NULL]);
		}
		if(!$request->has('task_frequency_id')){
			$request->merge(['task_frequency_id' => 1]);
		}
		$data = $request->all();
		
		$data['start_date'] = ($data['start_date'] == '') ? NULL: convertDate($data['start_date']);
		
		$data['receive_date'] = ($data['receive_date'] == '') ? date('Y-m-d'): convertDate($data['receive_date']);
		$data['due_date'] = ($data['due_date'] == '') ? date('Y-m-d') : convertDate($data['due_date']);
        
		$user_review_array = array();
        $user_review = $taxuser = 0;
        foreach($task->taxuser as $user){
    		$taxuser =  $user->id;
		}	
		        
        
        $user_changed = 0;
        if($taxuser != $request->input('user_id') || $user_review != $request->input('review_user_id')){
            $user_changed = 1;
        }  
        
        $task->fill($data);
	    $task->description =Purifier::clean($request->input('description')); // Will strip styles by default
		
		$task->save();
		//$task->user_review()->sync(($request->input('review_user_id')) ? $user_review_array : []);
	    $syncData = [];
				// First Reviewer (type = 0)
				$reviewUser = $request->input('review_user_id');
				if (!empty($reviewUser)) {
					$syncData[$reviewUser] = ['type' => 0];
				}
	
				// Second Reviewer (type = 1)
				$secondReviewUser = $request->input('second_review_user_id');
				if (!empty($secondReviewUser)) {
					$syncData[$secondReviewUser] = ['type' => 1];
				}
	
				// Sync both at once (this updates properly)
				$task->user_review()->sync($syncData);
		$task->taxuser()->sync(($request->input('user_id')) ? [$request->input('user_id')] : []);
	    $task->user_documenter()->sync(($request->input('documenter_user_id')) ? [$request->input('documenter_user_id')] : []);

		$task->documenter_id = ($request->input('documenter_user_id')) ? $request->input('documenter_user_id') : NULL;
		$task->preparer_id = ($request->input('user_id')) ? $request->input('user_id') : NULL;
		$task->reviewer_id = ($request->input('review_user_id')) ? $request->input('review_user_id') : NULL;
		$task->sec_reviewer_id = ($request->input('second_review_user_id')) ? $request->input('second_review_user_id') : NULL;

		$task->save();
	    //Email Start
        if($user_changed == 1){
    		if(!in_array($request->input('client_id'), config('config.unison_client_id'))){
    		    $template = \App\Template::whereSlug('task-assign-email')->first();
    			$body = ($template) ? $template->body : '';
    			$subject = ($template) ? $template->subject : '';
                $user_id = \Auth::user()->id;
    			$review_user=\App\User::where('id',$request->input('review_user_id'))->first();
    			$manager_id=\App\User::where('id',$task->TaskClient->ClientProfile->manager_id)->first();
    			$created_by_email=\App\User::where('id',$user_id)->first();
    			
    			if(	isset($review_user))
    			{
    			    $review_user_email=$review_user['email'];
    			}
    			else
    			{
    			    $review_user_email='noreply@unisonglobus.com'; 
    			}
    			if(	isset($manager_id))
    			{
    			    $manager_id_email=$manager_id['email'];
    			}
    			else
    			{
    			    $manager_id_email='noreply@unisonglobus.com'; 
    			}
    		
    			foreach($task->TaxUser as $user){	
    					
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
    								  "ccRecipients"=> [
    									["emailAddress" => ["address" =>$review_user_email]],
    									["emailAddress" => ["address" =>$manager_id_email]],
    									["emailAddress" => ["address" =>$created_by_email['email']]],
    								   ],
    							       ],
    							        "saveToSentItems" => "true",
    						];		
    				$message=json_encode($Body_Message, true);  
    				$response_email = EmailController::send_email_graph($subject,$message);
    				if (is_array($response_email) ||  $response_email['status'] == 'error'){
    				    if($request->has('ajax_submit')){
                            $response = ['message' => $response_email['message'], 'status' => 'success', 'redirect'=>'/taxtask']; 
                            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                        }
                		return redirect()->back()->withSuccess($response_email['message']);
    				}
    		        $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));
    			}
    		}
        }
        
        
        
		
		$this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_updated']);
		
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.taxtask').' '.trans('messages.updated'), 'status' => 'success','redirect'=>'/taxtask']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/taxtask')->withSuccess(trans('messages.taxtask').' '.trans('messages.updated'));
	}
	public function destroy(TaxTask $task, Request $request){
		if(!Entrust::can('delete-task')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_deleted']);
		deleteTaxTimeEntriesField($task->id);
		$delete_doc_task=\DB::table('tax_task_documenter')->where('task_id', $task->id)->delete();
		$delete_checklist_ans=\DB::table('tax_task_checklists_ans')->where('task_id', $task->id)->delete();
		$delete_tax_task_comment_ans=\DB::table('tax_task_comments')->where('tax_task_id', $task->id)->delete();
		$delete_tax_task_documenter=\DB::table('tax_task_documenter')->where('task_id', $task->id)->delete();
		$delete_tax_task_notes=\DB::table('tax_task_notes')->where('tax_task_id', $task->id)->delete();
		$delete_tax_task_support=\DB::table('tax_task_support')->where('task_id', $task->id)->delete();
		$delete_tax_task_support=\DB::table('tax_task_user')->where('task_id', $task->id)->delete();
		$delete_tax_task_user_review=\DB::table('tax_task_user_review')->where('task_id', $task->id)->delete();
		$delete_tax_time_entries=\DB::table('tax_time_entries')->where('task_id', $task->id)->delete();
		$delete_doc_task=\DB::table('tax_task_documenter')->where('task_id', $task->id)->delete();
		$task->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.taxtask').' '.trans('messages.deleted'), 'status' => 'success','redirect'=>'/taxtask']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/taxtask')->withSuccess(trans('messages.taxtask').' '.trans('messages.deleted'));
	}

	public function starred(Request $request){
		if(!$this->taxtaskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		}

		$task = TaxTask::find($request->input('task_id'));

		if($task->StarredTask->where('user_id',\Auth::user()->id)->count())
			\App\TaxStarredTask::whereTaskId($task->id)->whereUserId(\Auth::user()->id)->delete();
		else
			\App\TaxStarredTask::create(['task_id' => $task->id,'user_id' => \Auth::user()->id]);
			
		if($request->has('ajax_submit')){
            $response = ['status' => 'success','redirect'=>'/taxtask']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/taxtask');
	}
	
	public function charged(Request $request){
		if(!$this->taxtaskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		}
		$task = TaxTask::find($request->input('task_id'));
		$task->charge = $request->input('charge');
		
		$task->save();
		
		//return response()->json(['message' =>'Task Charges Change Successfully!','success' => true]);

		if($request->has('ajax_submit')){
            $response = ['message' =>'Task Charges Change Successfully!', 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		//return redirect('/taxtask');
	}
	
	public function description(Request $request){
		$task = TaxTask::find($request->input('id'));
		
		return view('taxtask.description',compact('task'));
		//return $task->description;
	}
    
    public function editdescription(Request $request){
        $task = TaxTask::find($request->task_id);
        return view('taxtask.edit_description',compact('task'));
    }
    public function updatedescription($task_id, Request $request){
        $task = TaxTask::find($task_id);
        
          $editRights = 0; 
        foreach($task->taxuser as $user)
         {
        	if($user->id==\Auth::user()->id )  
        	  {
        	    $editRights = 1; 
        	  }
         }
         
        $editRights1 = 0; 
        foreach($task->user_review as $user)
         {
        	if($user->id==\Auth::user()->id )  
        	  {
        	   
        	    $editRights1 = 1; 
        	  }
         }

        if(!Entrust::can('edit-global-task')){
            if(!Entrust::can('edit-task') || $task->user_id != \Auth::user()->id){
                if( $editRights1==0 && $editRights == 0 ){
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
       
        $this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_updated']);
       
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.description').' '.trans('messages.updated'), 'status' => 'success'];
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/taxtask/{$task->id}')->withSuccess(trans('messages.taxtask').' '.trans('messages.description').' '.trans('messages.updated'));
    }
    public function deleteSecondReviewer($task_id,$user_id){

		\DB::table('tax_task_user_review')->where('task_id', $task_id)->where('user_id', $user_id)->where('type', 1)->delete();

		$this->logActivity(['module' => 'tax-task','secondary_module' => 'second reviewer', 'unique_id' => $task_id,'activity' => 'activity_deleted']);

		
		return redirect('/taxtask/'.$task_id)->withSuccess('second reviewer'.' '.trans('messages.deleted'));
    }
	public function timeActivity(Request $request){
		$activities = \App\TaxTimeEntries::where('task_id', $request->input('id'))->orderBy('updated_at','desc')->with(['userprofiledetail' => function ($query) {
			$query->select('user_id', 'first_name', 'last_name');
		}])->get();
		$taskdetaill = TaxTask::find($request->input('id'));
		$assign_users = array();
		foreach($taskdetaill->taxuser as $user){
    		$assign_users[] = $user->id;
		}
		foreach($taskdetaill->user_review as $user){
    		$assign_users[] = $user->id;
		}
		
		return view('taxtask.time_activity',compact('activities', 'assign_users', 'taskdetaill'))->render();
	}
	public function timeActivityEdit($id){
		$timeEntries = \App\TaxTimeEntries::where('id', $id)->orderBy('updated_at','desc')->with(['userprofiledetail' => function ($query) {
			$query->select('user_id', 'first_name', 'last_name');
		}])->first();
    	if(!Entrust::can('edit-time-entry'))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        return view('taxtask.edit_time_entries',compact('timeEntries'));
	}

	public function timeActivityUpdate($id,Request $request){
	       if(!Entrust::can('edit-time-entry')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect()->back()->withErrors(trans('messages.permission_denied'));
		}
		$timeEntries = TaxTimeEntries::find($id);
		$timeEntries->hour = $request->input('hour');
		$timeEntries->reason = $request->input('reason');
		//$timeEntries->task_status = $request->input('reason');
        $timeEntries->save();

		$this->logActivity(['module' => 'tax-task','secondary_module' => 'tax-time-entry','unique_id' => $timeEntries->task_id,'secondary_id' => $timeEntries->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => 'Tax Task Time Entry '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess('Tax Task Time Entry '.trans('messages.updated'));
	}
	public function comment(Request $request){
		$task = TaxTask::find($request->input('id'));
		return view('taxtask.comment',compact('task'))->render();
	}
	public function activity(Request $request){
		$task = TaxTask::find($request->input('id'));

		$activities = \App\Activity::whereModule('tax-task')->whereUniqueId($task->id)->orderBy('created_at','desc')->get();
		return view('taxtask.activity',compact('task','activities'))->render();
	}

	public function rating($task_id,$user_id,$type){
		$task = TaxTask::find($task_id);
		
        $valid_user = TaxTask::whereId($task_id)->whereHas('taxuser',function($q) use($user_id){
        	$q->where('user_id',$user_id);
        })->count();

		if($type=='reviewer'){
			$valid_user = TaxTask::whereId($task_id)->whereHas('user_review',function($q) use($user_id){
				$q->where('user_id',$user_id);
			})->count();
		}
		if($type=='documenter'){
			$valid_user = TaxTask::whereId($task_id)->whereHas('user_documenter',function($q) use($user_id){
				$q->where('user_id',$user_id);
			})->count();
		}
		$review_users= array();
		foreach($task->user_review as $user){
			$review_users[]= $user->id;
		}
		
		$documenter_users= array();
		foreach($task->user_documenter as $user){
			$documenter_users[]= $user->id;
		}
		
		if(\Auth::user()->Profile->Designation->Department->id != 1){
		    if($type=='reviewer'){
    		    if(!in_array(\Auth::user()->id, $review_users)){
        			if($task->sub_task_rating || $task->user_id != \Auth::user()->id || !$valid_user  ){
        				return view('global.error',['message' => trans('messages.permission_denied')]);
        			}	
    		    }
		    }
		    if($type=='documenter'){
				if(in_array(\Auth::user()->id, $documenter_users)){
					if($task->sub_task_rating || $task->user_id != \Auth::user()->id || !$valid_user  ){
						return view('global.error',['message' => trans('messages.permission_denied')]);
					}	
				}
	    	} 
		}
        $user_rating = '';
        $user_comment = '';
		if($type=='preparer'){
			foreach($task->taxuser as $user){
				if($user->id == $user_id){
					$user_rating = $user->pivot->rating;
					$user_comment = $user->pivot->comment;
				}
			}
		}
		if($type=='reviewer'){
			foreach($task->user_review as $user){
				if($user->id == $user_id){
					$user_rating = $user->pivot->rating;
					$user_comment = $user->pivot->comment;
				}
			}
		}
        if($type=='documenter'){
				foreach($task->user_documenter as $user){
					if($user->id == $user_id){
							$user_rating = $user->pivot->rating;
				        	$user_comment = $user->pivot->comment;
					}
				}
			}
        $user = \App\User::find($user_id);
		return view('taxtask.rating',compact('task','user','user_rating','user_comment','type'));
	}
	public function listRating(Request $request){
		$task = TaxTask::find($request->input('task_id'));
        
        $review_users= array();
		foreach($task->user_review as $user){
			$review_users[]= $user->id;
		}
		$prepare_users= array();
		foreach($task->TaxUser as $user){
			$prepare_users[]= $user->id;
		}
	
		if($task->sub_task_rating || !$task)
			return;

		return view('taxtask.task_rating_list',compact('task', 'review_users', 'prepare_users'))->render();
	}
	public function storeRating(Request $request, $task_id,$user_id,$type){
		$task = TaxTask::find($task_id);
		$review_users= array();
		foreach($task->user_review as $user){
		    $review_email=$user->email;
			$review_users[]= $user->id;
		}
		$second_reviewer_user = 0;
		foreach($task->user_review as $users){ 
		   if($users->pivot->type ==1)
			{
			    $second_review_email=$users->email;
			    if($second_review_email =='')
			    {
			       $second_review_email='noreply@unisonglobus.com'; 
			    }
				$second_reviewer_user = $users->id;
			}
		}
		foreach($task->taxuser as $user){
			$prepare_email=$user->email;
		}
		
		$user_documenter= array();
		foreach($task->user_documenter as $user){
		//	$review_email=$user->email;
			$user_documenter[]= $user->id;
		}

		//rating email start
			$template = \App\Template::whereSlug('task-rating')->first();
		$body = ($template) ? $template->body : '';
		$subject = ($template) ? $template->subject : '';
		
		$manager_id=\App\User::where('id',$task->TaskClient->ClientProfile->manager_id)->first();

		$body = $this->ratingemailTemplate($body,$task,$user,$request->input('rating'),$request->input('comment'));
		$Body_Message = [
							"message" => [
								"subject" => $subject,
								"body" => [
									"contentType" => "HTML",
									"content" => $body,
								],
								"toRecipients" => [
									["emailAddress" => ["address" => $prepare_email ]],
								],
								"ccRecipients"=> [
												
												["emailAddress" => ["address" =>$review_email]],
												["emailAddress" => ["address" =>$manager_id['email']]],
											],
							],
							"saveToSentItems" => "true",
						];		
		$message=json_encode($Body_Message, true);  

		// dd($message);
	    	EmailController::send_email_graph($subject,$message);
		$this->logEmail(array('to' => $user->email,'subject' => $subject,'body' => $body));
        	// End rating email start
		if(!$task || \Auth::user()->Profile->Designation->Department->id != 1 ){
		    if($type=='reviewer'){
    		    if(!in_array(\Auth::user()->id, $review_users)){
        			if( !$task || $task->user_id != \Auth::user()->id){
        				if($request->has('ajax_submit')){
        					$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
        					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        				}
        				return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
        			}
    		    }
		    }
		    if($type=='documenter'){
				if(in_array(\Auth::user()->id, $user_documenter)){
					if( !$task || $task->user_id != \Auth::user()->id){
						if($request->has('ajax_submit')){
							$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
							return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
						}
						return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
					}
				}
			}	
		}

		if(!$task->sub_task_rating) {
			$validation_rules['rating'] = 'required';
            $validation_rules['comment'] = 'required';
	        $validation = Validator::make($request->all(),$validation_rules);

	        if($validation->fails()){
	            if($request->has('ajax_submit')){
	                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
	                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	            }
	            return redirect()->back()->withErrors($validation->messages()->first());
	        }
		}

		if(!$task->sub_task_rating){
			if($type=='preparer'){
				foreach($task->taxuser as $user){
					if($user->id == $user_id){
						$task->taxuser()->sync([$user_id => [
							'rating' => $request->input('rating'),
							'comment' => ($request->has('comment')) ? $request->input('comment') : null
						]], false); 
					}
				}
			}
			if($type=='reviewer'){
			    if($second_reviewer_user != \Auth::user()->id){
    				if($request->has('ajax_submit')){
    					$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    				}
    				return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
    			}
				
				foreach($task->user_review as $user){
					if($user->id == $user_id){
						$task->user_review()->sync([$user_id => [
							'rating' => $request->input('rating'),
							'comment' => ($request->has('comment')) ? $request->input('comment') : null
						]], false); 
					}
				}
			}
	       if($type=='documenter'){
				foreach($task->user_documenter as $user){
					if($user->id == $user_id){
						$task->user_documenter()->sync([$user_id => [
							'rating' => $request->input('rating'),
							'comment' => ($request->has('comment')) ? $request->input('comment') : null
						]], false); 
					}
				}
			}
		} else {
			$rating = $request->input('rating');
			$comment = $request->input('comment');
			
			$validation_rules['rating'] = 'required';
            $validation_rules['comment'] = 'required';
	        $validation = Validator::make($request->all(),$validation_rules);

	        if($validation->fails()){
	            if($request->has('ajax_submit')){
	                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
	                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	            }
	            return redirect()->back()->withErrors($validation->messages()->first());
	        }
			
			foreach($task->SubTask as $sub_task){
				$sub_task_rating = \App\TaxSubTaskRating::firstOrNew(['tax_sub_task_id' => $sub_task->id,'user_id' => $user_id]);
				$sub_task_rating->tax_sub_task_id = $sub_task->id;
				$sub_task_rating->user_id = $user_id;
				$sub_task_rating->rating = $rating[$sub_task->id];
				$sub_task_rating->comment = $comment[$sub_task->id];
				$sub_task_rating->save();
			}
		}

		$this->logActivity(['module' => 'tax-task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_updated']);
        
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.rating').' '.trans('messages.saved'), 'status' => 'success','refresh_table' => ($task->sub_task_rating ? 'tax-sub-task-rating-table' : 'tax-task-rating-table') ,'refresh_content' => 'load-task-activity']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/taxtask/'.$task->id)->withSuccess(trans('messages.rating').' '.trans('messages.saved'));
	}
	public function ratingemailTemplate($body,$task,$user,$e_rating='null',$e_comment='null'){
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
		$body = str_replace('[RATING]',$e_rating,$body);
		$body = str_replace('[COMMENT]',$e_comment,$body);
        return $body;
	}
	public function destroyTaskRating(Request $request){
		$type = $request->input('type');
		$task = TaxTask::find($request->input('task_id'));
		
		$review_users= array();
		foreach($task->user_review as $user){
			$review_users[]= $user->id;
		}
		foreach($task->user_review as $users){ 
			if($users->pivot->type ==1)
			 {
				 $second_reviewer_user = $users->id;
			 }
		 }
		 
		 $user_documenter= array();
			foreach($task->user_documenter as $user){
			//	$review_email=$user->email;
				$user_documenter[]= $user->id;
			}
		 
		if(!$task || \Auth::user()->Profile->Designation->Department->id != 1){
		    if($type=='reviewer'){
    		    if(!in_array(\Auth::user()->id, $review_users)){
        			if($task->sub_task_rating || !$task || $task->user_id != \Auth::user()->id){
        				if($request->has('ajax_submit')){
        					$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
        					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        				}
        				return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
        			}
    		    }
		    }
		    if($type=='documenter'){
				if(in_array(\Auth::user()->id, $user_documenter)){
					if( !$task || $task->user_id != \Auth::user()->id){
						if($request->has('ajax_submit')){
							$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
							return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
						}
						return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
					}
				}
			}	
		}
		if($type=='preparer'){
			$task->taxuser()->sync([$request->input('user_id') => [
					'rating' => null,
					'comment' => null
				]], false); 
		}
		if($type=='documenter'){
			$task->user_documenter()->sync([$request->input('user_id') => [
					'rating' => null,
					'comment' => null
				]], false); 
		}
		if($type=='reviewer'){
		   if($second_reviewer_user != \Auth::user()->id){
				if($request->has('ajax_submit')){
					$response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
				return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
			}
			
			$task->user_review()->sync([$request->input('user_id') => [
				'rating' => null,
					'comment' => null
				]], false); 
		}
		$this->logActivity(['module' => 'tax-task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_deleted']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.rating').' '.trans('messages.deleted'), 'status' => 'success','redirect'=>url('taxtask/'.$task->id)]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/tax-task-rating/{task_id}/{user_id}/'.$type)->withSuccess(trans('messages.rating').' '.trans('messages.deleted'));
	}
	public function ratingType(Request $request){

		$task = TaxTask::find($request->input('task_id'));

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
		$this->logActivity(['module' => 'tax-task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_updated']);

		if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.configuration').' '.trans('messages.saved'),'status' => 'success','redirect' => '/taxtask/'.$task->id]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back();
	}
	public function listSubTaskRating(Request $request){
		$task = TaxTask::find($request->input('task_id'));

		if(!$task->sub_task_rating || !$task)
			return;

		return view('taxtask.sub_task_rating_list',compact('task'))->render();
	}
	
	public function showSubTaskRating($task_id,$user_id){
		$task = \App\TaxTask::find($task_id);
        $user = \App\User::find($user_id);

        $users = $task->taxuser()->pluck('user_id')->all();

		if(!$task->sub_task_rating || !$task || !$user || $task->user_id != \Auth::user()->id || !in_array($user->id,$users))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        return view('taxtask.sub_task_rating_view',compact('task','user'));
	}
	public function subTaskRating($task_id,$user_id){
		$task = TaxTask::find($task_id);
		$user = \App\User::find($user_id);

        $users = $task->taxuser()->pluck('user_id')->all();

		if(!$task->sub_task_rating || !$task || !$user || $task->user_id != \Auth::user()->id || !in_array($user->id,$users))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        if(!$task->SubTask->count())
            return view('global.error',['message' => trans('messages.no_sub_task_found')]);

        return view('taxtask.sub_task_rating',compact('task','user'));
	}
	public function destroySubTaskRating(Request $request){
		$task = TaxTask::find($request->input('task_id'));

		if(!$task->sub_task_rating || !$task || $task->user_id != \Auth::user()->id){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		}

		$sub_tasks = $task->SubTask->pluck('id')->all();

		$sub_task_rating = \App\TaxSubTaskRating::whereIn('sub_task_id',$sub_tasks)->whereUserId($request->input('user_id'))->get();

		if(!$sub_task_rating->count()){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.invalid_link'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/taxtask')->withErrors(trans('messages.invalid_link'));
		}

		\App\TaxSubTaskRating::whereIn('sub_task_id',$sub_tasks)->whereUserId($request->input('user_id'))->delete();

		$this->logActivity(['module' => 'tax-task','secondary_module' => 'rating', 'unique_id' => $task->id,'activity' => 'activity_deleted']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.rating').' '.trans('messages.deleted'), 'status' => 'success','refresh_content' => 'load-task-activity']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/taxtask/'.$task->id)->withSuccess(trans('messages.rating').' '.trans('messages.deleted'));
	}
	public function progress($id, Request $request){
		if(!$this->taxtaskAccessible($id)){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$task = TaxTask::find($id);

		$task->progress = $request->input('progress');
		$task->wrkhours = $request->input('wrkhours');
		
		if($request->input('progress') == '100')
			$task->complete_date = new \DateTime;
		else
			$task->complete_date = null;
		$task->save();

		$this->logActivity(['module' => 'tax-task','unique_id' => $task->id,'activity' => 'activity_progress_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.taxtask').' '.trans('messages.progress').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.taxtask').' '.trans('messages.progress').' '.trans('messages.updated'));	
	}

	public function status_progress($id, Request $request){

		if(!$this->taxtaskAccessible($id)){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		$statusid = $request->input('taskstatus');
		$status = TaxTaskStatus::find($statusid);
		/************** Check anyone running clock on task or not *********/
        $time_entries_running = \App\TaxTimeEntries::where([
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
		$task = TaxTask::find($id);

		/************** Check Checklist fillup or not *********/
        if($task->taskstatus->name == 'In preparation' && $status->name !=  $task->taskstatus->name && !in_array($statusid, config('config.onhold_stage'))){
            $checklist_ans = \DB::table('tax_task_checklists_ans')->where('task_id',$id)->where('stagetype',1)->get();
            $checklist_ans_counts = $checklist_ans->count();
 
            $task_type = $task->TaskCategory->type;
            $checklists = \DB::table('tax_task_checklists')->where('tax_type',$task_type)->where('stage_type',1)->get();
            $checklist_counts = $checklists->count();
            if($checklist_ans_counts!=$checklist_counts){
                if($request->has('ajax_submit')){
                    $response = ['message' => "Please Fillup Preparer's Checklist", 'status' => 'error'];
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect()->back()->withErrors("Please Fillup Preparer's Checklist");
            }
        }
       /* if(count($task->user_documenter)>0 )
        {
            if($task->taskstatus->name == 'In preparation' && $status->name !=  $task->taskstatus->name && !in_array($statusid, config('config.onhold_stage'))){
    			$documenter_rating = '';
    			foreach($task->user_documenter as $user){
    				$documenter_rating = $user->pivot->rating;
    			}
    			if($documenter_rating=='' || $documenter_rating==null){
    				if($request->has('ajax_submit')){
                        $response = ['message' => "Please Fillup Documenter's Rating", 'status' => 'error'];
                        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                    }
                    return redirect()->back()->withErrors("Please Fillup Documenter's Rating");
    			}	
    		}
        }*/
        if($task->taskstatus->name == 'In Review' && $status->name !=  $task->taskstatus->name && !in_array($statusid, config('config.onhold_stage'))){
            $checklist_ans = \DB::table('tax_task_checklists_ans')->where('task_id',$id)->where('stagetype',2)->get();
            $checklist_ans_counts = $checklist_ans->count();
           
            $task_type = $task->TaskCategory->type;
            $checklists = \DB::table('tax_task_checklists')->where('tax_type',$task_type)->where('stage_type',2)->get();
            $checklist_counts = $checklists->count();
            
            if(getSecondReviewerInTask($id)){
				$checklist_ans_3 = \DB::table('tax_task_checklists_ans')->where('task_id',$id)->where('stagetype',3)->get();
				$checklist_ans_counts_3 = $checklist_ans_3->count();
			
				$checklists_3 = \DB::table('tax_task_checklists')->where('tax_type',$task_type)->where('stage_type',3)->get();
				$checklist_counts_3 = $checklists_3->count();
				$checklist_counts = $checklist_counts + $checklist_counts_3;
				$checklist_ans_counts = $checklist_ans_counts + $checklist_ans_counts_3;
			}
			
            if($checklist_ans_counts!=$checklist_counts){
                if($request->has('ajax_submit')){
                    $response = ['message' => "Please Fillup Review's Checklist", 'status' => 'error'];
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect()->back()->withErrors("Please Fillup Review's Checklist");
            }
            
            $user_rating = '';
			foreach($task->taxuser as $user){
				$user_rating = $user->pivot->rating;
			}
			if($user_rating=='' || $user_rating==null){
				if($request->has('ajax_submit')){
                    $response = ['message' => "Please Fillup Preparer's Rating", 'status' => 'error'];
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect()->back()->withErrors("Please Fillup Preparer's Rating");
			}
			$review_user_rating = '';
			$second_review_user_exists = 0;
			foreach($task->user_review as $user){
			    if($user->pivot->type ==1)
				{
				    $second_review_user_exists = 1;
				}
				if($user->pivot->type ==0)
				{
					$review_user_rating = $user->pivot->rating;
					
				}
			}
		
		    if($second_review_user_exists == 1){
    			if($review_user_rating=='' || $review_user_rating==null){
    				if($request->has('ajax_submit')){
                        $response = ['message' => "Please Fillup Reviewer's Rating", 'status' => 'error'];
                        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                    }
                    return redirect()->back()->withErrors("Please Fillup Reviewer's Rating");
    			}
		    }
        }
 
		if($task->taskstatus->is_last){
			if($task->status_cycle!=2){
				$task->status_cycle = $task->status_cycle + 1;
			}
		}
		//return 'Mess:'.$request->has('second_review_user_id');
	    // add secnd reviewer
		
		
		if($request->has('second_review_user_id') && $request->input('first_reviewer_user_id') != $request->input('second_review_user_id'))
		{
			
			$task->user_review()->sync([$request->input('first_reviewer_user_id') => [
				'type' => 0
			],$request->input('second_review_user_id') => [
				'type' => 1
			]], true); 

			$task->sec_reviewer_id = ($request->input('second_review_user_id')) ? $request->input('second_review_user_id') : NULL;

			//create second reviewer email send
				$user_list_re='';
				$user_list_second_re='';
				$user_list_second_name='';
				foreach($task->user_review as $user){
					if($user->pivot->type ==0)
					{
						$user_list_re .= $user->email;
					}	
					
				}
				foreach($task->user_review as $user){
					if($user->pivot->type ==1)
					{
						$user_list_second_re = $user->email;
						$user_list_second_name = $user->full_name;
					}
				}
				
				$manager_id=\App\User::where('id',$task->TaskClient->ClientProfile->manager_id)->first();
				
				$created_by_email=\App\User::where('id',$task->user_id)->first();
				
				
				$template = \App\Template::whereSlug('second-reviewer-add')->first();
				$body = ($template) ? $template->body : '';
				$subject = ($template) ? $template->subject : '';
				
				$body = $this->emailTemplateSecondReviewer($body,$task,$user_list_second_name);
					$Body_Message = [
										"message" => [
											"subject" => $subject,
											"body" => [
												"contentType" => "HTML",
												"content" => $body,
											],
											"toRecipients" => [
												["emailAddress" => ["address" => $user_list_second_re]],
											],
											"ccRecipients"=> [
												
												["emailAddress" => ["address" =>$manager_id['email']]],
												["emailAddress" => ["address" =>$created_by_email['email']]],
											],
										],
										"saveToSentItems" => "true",
									];	
										
					$message=json_encode($Body_Message, true);  
					$response =EmailController::send_email_graph($subject,$message);				
		}

		if(in_array($task->task_status_id, config('config.onhold_stage')) && $request->input('due_date') != $task->due_date ){
			$this->logActivity(['module' => 'task', 'secondary_module'=>$task->due_date.' to '.$request->input('due_date'), 'secondary_id'=> $statusid, 'unique_id' => $task->id,'activity' => 'activity_duedate_updated']);
			$task->due_date = convertDate($request->input('due_date'));
		}

		
		$task->task_status_id = $statusid;
		
		if(in_array($statusid, config('config.onhold_stage'))){
			$task_comment = new TaxTaskComment;
			$task_comment->comment = clean($request->input('status_reason'));
			$task_comment->tax_task_id = $id;
			$task_comment->task_status = $statusid;
			$task_comment->user_id = \Auth::user()->id;
			$task_comment->save();
		}

		// Save late completion reason
		if($request->due_reason){
			$task->due_reason = $request->input('due_reason') ?? '';
		}
		
		$status = TaxTaskStatus::find($statusid);
	
		if($status->is_last)
			$task->complete_date = date('Y-m-d');
		else
			$task->complete_date = null;
		
		$task->save();	
    
        //status change email send
        $template = \App\Template::whereSlug('tax-task-status-changed')->first();
		$body = ($template) ? $template->body : '';
		$subject = ($template) ? $template->subject : '';
		
		foreach($task->TaxUser as $user){

			$reviewer_user_id = \DB::table("tax_task_user_review")
			->select('user_id')
			->where('task_id', $id)
			->first();
			
			$review_user=\App\User::where('id',$reviewer_user_id->user_id)->first();
			
			$manager_id=\App\User::where('id',$task->TaskClient->ClientProfile->manager_id)->first();
			
			$created_by_email=\App\User::where('id',$task->user_id)->first();
		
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
									"ccRecipients"=> [
										["emailAddress" => ["address" =>$review_user['email']]],
										["emailAddress" => ["address" =>$manager_id['email']]],
										["emailAddress" => ["address" =>$created_by_email['email']]],
									   ],
								],
								"saveToSentItems" => "true",
							];	
								
			$message=json_encode($Body_Message, true);  
			EmailController::send_email_graph($subject,$message,'status_change');
		   
			$this->logEmail(array('to' => $user->email,'subject' => $subject,'body' => $body));
		}
		$this->logActivity(['module' => 'tax-task', 'secondary_module'=>'status', 'secondary_id'=> $statusid, 'unique_id' => $task->id,'activity' => 'activity_status_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.updated'));
	}	
	public function detail(Request $request){
		$columhead = putCustomHeads($this->form, array());
		$col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $taskid = $request->input('id'); 

        $customcols = array();
        $i = 0;
        foreach($col_ids as $col_id){
        	$customcols[$i] = array();
        	array_push($customcols[$i], $columhead[$i]);
			array_push($customcols[$i],isset($values[$taskid][$col_id]) ? $values[$taskid][$col_id] : '');
			$i++;
		}		
		$task = TaxTask::find($request->input('id'));

		$status = getTaskStatus($task,'lb-md');
		$task_statuses = \App\TaxTaskStatus::all('name','id','color');	
		return view('taxtask.detail',compact('task','status', 'customcols', 'task_statuses'))->render();
	}

	public function task_start(Request $request){
	    $acc_timer_active=\App\TaxTimeEntries::where('user_id',\Auth::user()->id)->where('is_submited',0)->first();
		if(count($acc_timer_active)>0 )
		 {
			    $task_id = $request->input('task_id');
				if($request->has('ajax_submit')){
					$response = ['message' => "Tax task is running !!", 'status' => 'error','redirect'=>url('/taxtask/'.$task_id)]; 
					return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
				}
		 }
		 else
		 {
        		$timerRun = TaxTimeEntries::where([
        			['user_id', '=', \Auth::user()->id],
        			['final_submit_date', '=', null],
        			['is_submited', '=', 0]
        			])->where(function ($qury) {
        				$qury->where('is_pause', '=', 0)
        					  ->orWhere('is_pause', '=', null);
        			})->orderBy('id', 'DESC')->first();
        		if(!$this->taxtaskAccessible($request->input('task_id')) || count($timerRun)){
        			if($request->has('ajax_submit')){
        	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error', 'redirect'=>'/taxtask/'.$timerRun->task_id.'']; 
        	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        	        }
        			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
        		}
        		
        		$task_id = $request->input('task_id');
        		$task = TaxTask::find($request->input('task_id'));		 
        		$datetime = new \DateTime;
        		$timer = new TaxTimeEntries;
        		$timer->task_id =  $task_id;
        		$timer->user_id =  \Auth::user()->id;
        		$timer->is_submited = 0;
        		$timer->hour = 0;
        		
        		$supporter_user = \App\SupporterTask::where('user_id',\Auth::user()->id)->where('task_id',$request->input('task_id'))->first();	
        		
                foreach($task->user_review as $user)
				{
					if($user->pivot->type ==0)
					{
					  $review_user = $user->id;
					
					}
					else
					{
					   $review_user = $user->id;
					   $reviewer='Second';
					}
				}
				
				$document_user='';
				foreach($task->user_documenter as $user)
				{
					$document_user = $user->id;
				}

				if(!empty($supporter_user->user_id) && $task->task_status_id ==config('config.in_review_stage_id') && $supporter_user->user_id != $review_user )
        		{
        			$timer->task_status = $task->taskstatus->name.' - Supporter';
        		}
        		else if(!empty($supporter_user->user_id) && $task->task_status_id ==config('config.in_document_stage_id') && $supporter_user->user_id != $document_user)
				{
					$timer->task_status = $task->taskstatus->name.' - Supporter';
				}
				else if(!empty($supporter_user->user_id) && $task->task_status_id ==config('config.in_prepareation_stage_id') && $supporter_user->user_id != $document_user)
				{
					$timer->task_status = $task->taskstatus->name.' - Supporter';
				}
				
				else if(!empty($reviewer) && $reviewer=='Second')
				{
					$timer->task_status = $task->taskstatus->name.' - Second';
				}
				else
        		{
        			$timer->task_status = $task->taskstatus->name;
        		}
        		
        		$timer->actual_hour = 0;
        		$timer->submit_date = $datetime;
        	    $timer->save();
        
        		$subtimer = new TaxTimeEntriesTransactions;
        		$subtimer->time_entries_id =  $timer->id;
        		$subtimer->hour = 0;
        		$subtimer->submit_date = $datetime;
        	    $subtimer->save();
        		$this->logActivity(['module' => 'tax-task','secondary_module' => 'timer_start','unique_id' => $task_id,'secondary_id' => $timer->id, 'activity' => 'activity_saved']);
        	    
        		if($request->has('ajax_submit')){
                    $response = ['message'=>'Task Started!', 'status' => 'success', 'redirect'=>url('/taxtask/'.$task_id)]; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
        		return redirect('/taxtask');
		 }		
	}

	public function task_resume(Request $request){
		$timerRun = TaxTimeEntries::where([
			['user_id', '=', \Auth::user()->id],
			['final_submit_date', '=', null],
			['is_submited', '=', 0]
			])->where(function ($qury) {
				$qury->where('is_pause', '=', 0)
					  ->orWhere('is_pause', '=', null);
			})->orderBy('id', 'DESC')->first();
		if(!$this->taxtaskAccessible($request->input('task_id')) || count($timerRun)){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error', 'redirect'=>'/taxtask/'.$timerRun->task_id.'']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		}
		$finishTime = Carbon::now();
		$task_id = $request->input('task_id');
		$user_id =  \Auth::user()->id;
		$timer = TaxTimeEntries::where([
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

		$subtimer = new TaxTimeEntriesTransactions;
		$subtimer->time_entries_id =  $timer_id;
		$subtimer->hour = 0;
		$subtimer->submit_date = $finishTime;
	    $subtimer->save();
		$this->logActivity(['module' => 'tax-task','secondary_module' => 'timer_resumed','unique_id' => $task_id,'secondary_id' => $timer->id, 'activity' => 'activity_saved']);
	    
		if($request->has('ajax_submit')){
            $response = ['message'=>'Task Resumed!', 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/taxtask');

	}

	public function task_pause(Request $request){

		if(!$this->taxtaskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		}
		
		$finishTime = Carbon::now();
		$task_id = $request->input('task_id');
		$worknote = $request->input('worknote');
		$user_id =  \Auth::user()->id;
		$timer = TaxTimeEntries::where([
					['task_id', '=', $task_id],
					['user_id', '=', $user_id],
					['final_submit_date', '=', null],
					['is_submited', '=', 0]
					])->first();
		$timer_id = $timer->id;
		$previosHour = $timer->hour;
		$subtimer = TaxTimeEntriesTransactions::where([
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
		$timer->worknote =$worknote;
		$timer->save();


		$this->logActivity(['module' => 'tax-task','secondary_module' => 'timer_pause','unique_id' => $task_id,'secondary_id' => $timer_id,'activity' => 'activity_saved']);

        if($request->has('ajax_submit')){
            $response = ['message'=>'Task Paused!', 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/taxtask')->withSuccess('Tax Task Paused!');
	}
	public function task_note($id){
	
		return view('taxtask.worknote',compact('id'));
	}
	public function task_stop(Request $request){

		if(!$this->taxtaskAccessible($request->input('task_id'))){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		}
		
		$finishTime = Carbon::now();
		$task_id = $request->input('task_id');
		$worknote = $request->input('worknote');
		$task_id_status = \App\TaxTask::find($task_id);
		$user_id =  \Auth::user()->id;
		$timer = TaxTimeEntries::where([
					['task_id', '=', $task_id],
					['user_id', '=', $user_id],
					['is_submited', '=', 0],
					['final_submit_date', '=', null]
					])->first();
		if($timer && count($timer)){
    		$timer_id = $timer->id;
    		$previosHour = round($timer->hour, 2);
    		$pausehour = 0;
    		$subtimer = TaxTimeEntriesTransactions::where([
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
			$timer->worknote =$worknote;
    		$timer->final_submit_date = $finishTime;
			$timer->status_cycle = $task_id_status->status_cycle;
    		$timer->save();
            
            /* email */
			$this->taxTaskTimeEmail($task_id);
			/* end email */

    		$this->logActivity(['module' => 'tax-task','secondary_module' => 'timer_stop','unique_id' => $task_id,'secondary_id' => $timer_id,'activity' => 'activity_saved']);
		}
        if($request->has('ajax_submit')){
            $response = ['message'=>'Task Stoped!', 'status' => 'success', 'redirect'=>url('/taxtask/'.$task_id)]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/taxtask')->withSuccess('Tax Task Stoped!');
	}

	/***
	 * Manual Time entries code START
	 */
	public function manualTimeEntries(){
		if(!checkManualAccessForAll()){
			if(!checkManualAccess()){
				return redirect('/home')->withErrors(trans('messages.permission_denied'));
			}	
		}
		$data = array(
					trans('messages.option'),
					trans('messages.task'),
					trans('messages.task'). ' ' .trans('messages.status'),
	        		trans('messages.date'),
	        		'Hrs',
        		);
		$data = putCustomHeads($this->form, $data);
		
		$table_data['taxmanualentries-table'] = array(
			'source' => 'taxmanualentries',
			'title' => 'Entries List',
			'id' => 'taxmanualentries_table',
			'data' => $data,
			'form' => 'taxmanualentries-filter-form'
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

		$laststage = \DB::table("tax_task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		$query = $this->fetchTaskTax();
		$query->whereNotIn('client_id',config('config.unison_tax_client_id'));
		$query->where('task_status_id','!=',$laststage->id);
        $tasks = $query->get()->pluck('task_with_client_subclient','id')->all();
		$query = getAccessibleTaxUser();
        $users = $query->get()->pluck('full_name_with_designation','id')->all();
		$users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();

		
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'taxmanualentries';
		return view('tax_manual_time_entries.index',compact('table_data','assets','menu','tasks', 'users', 'task_categories', 'accessDateRange'));

	}

	public function taskDescription(Request $request){
			$tasks_discription = \DB::table("tax_tasks")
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

		
		$task_id = $request->input('task_id');
		$task_status = $request->input('task_status');
		$entry_date = convertDate($request->input('entry_date'));
		if(Entrust::can('today-time-entry'))
		{
			$startDateTime = ($entry_date) ? date('Y-m-d 15:00:00', strtotime($entry_date)) : date('Y-m-d 15:00:00');
		}
		elseif(!$request->has('entry_date') && $request->input('entry_date')==''){
			if($request->has('ajax_submit')){
                $response = ['message'=>'Please Select Date' , 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withErrors('Please Select Date');
		}
		else{
			$startDateTime = ($entry_date) ? date('Y-m-d 15:00:00', strtotime($entry_date)) : date('Y-m-d 15:00:00');
		}
		
		$timeMinutes = $request->input('timeMinutes');
		$timeMinutes = (is_numeric($timeMinutes)) ? $timeMinutes : 16;
		$endDateTime = date('Y-m-d H:i:s',strtotime('+'.$timeMinutes.' minutes',strtotime($startDateTime)));
		$timehour = $timeMinutes / 60;
		$TimeEntries = \App\TaxTimeEntries::create([
			'task_id' => $task_id,
			'user_id' => \Auth::user()->id,
			'hour' => $timehour,
			'actual_hour' => $timehour,
			'task_status' =>$task_status,
			'submit_date' =>$startDateTime,
			'final_submit_date' => $endDateTime,
			'is_submited' => '1'
		]);
		$TimeEntriesTrans = \App\TaxTimeEntriesTransactions::create([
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
	}

	public function manualTimeEntriesList(){
		$manualEntries = \App\TaxTimeEntries::where('user_id', \Auth::user()->id)->where('task_status','like', '%Manual%')->orderBy('updated_at','desc')->get();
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
			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
		}
		
		\App\TaxTimeEntriesTransactions::where('time_entries_id',$id)->delete();
		\App\TaxTimeEntries::where('id',$id)->delete();

		if($request->has('ajax_submit')){
            $response = ['message' => 'Manual Time Entries '.trans('messages.deleted'), 'status' => 'success','refresh_content' => 'load-task-activity']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess('Manual Time Entries '.trans('messages.deleted'));
	}
	
	public function TaskCount(Request $request){
		$rows=array();
		if($request->has('reportmonth')){
			$monthtype = 'start_date';
			if($request->has('monthtype')){$monthtype = $request->input('monthtype');}
			$reportmonth = $request->input('reportmonth');
			$rows = $this->TaxTaskCountPerMonthCommon($reportmonth, $monthtype);
		}
		if($request->has('ajax_submit')){
            $response = ['data'=>$rows, 'message' => trans('messages.task').' Counts', 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
       // echo json_encode($rows);
		exit;
	}
	public function fetch(Request $request){
		$query = $this->fetchTaskTax();
		$laststage = \DB::table("tax_task_status")
					->select('id')
					->where('is_last', 1)
					->first();
		
		
		if($request->input('type') == 'starred')
			if(Entrust::can('manage-all-task')){
				$query->where('task_status_id','!=',$laststage->id)->where('due_date','=',date('Y-m-d'))->orderBy('due_date','asc');
			}else{
				$query->where('task_status_id','!=',$laststage->id)->where('user_id','=',\Auth::user()->id)->where('due_date','=',date('Y-m-d'))->orderBy('due_date','asc');
			}
			/*$query->whereHas('starredTask',function($q) use($request){
				$q->where('user_id','=',\Auth::user()->id);
			})->orderBy('start_date','desc');*/
		elseif($request->input('type') == 'owned')
			$query->where('user_id','=',\Auth::user()->id)->orderBy('start_date','desc')->take(10);
		elseif($request->input('type') == 'overdue')
				$query->where('task_status_id','!=',$laststage->id)->where('due_date','<',date('Y-m-d'))->orderBy('due_date','asc')->take(10);
		elseif($request->input('type') == 'pending')
			$query->where('task_status_id','!=',$laststage->id)->orderBy('due_date','asc')->take(10);
		elseif($request->input('type') == 'unassigned')
			$query->doesntHave('taxuser')->orderBy('start_date','desc');

		$col_ids = getCustomColId($this->form);
		
		$tasks = $query->get();
		$spendrecord = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours, task_id"))
					->groupBy(\DB::raw("task_id"))
					->pluck('hours','task_id')
					->all();
	
		$type = $request->input('type');
		$values = fetchCustomValues($this->form);
		return view('taxtask.fetch',compact('tasks','type', 'col_ids', 'values', 'spendrecord'))->render();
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
			$total_task = $user->TaxTask->count();
			foreach($user->TaxTask as $task){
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

		return view('taxtask.top_chart',compact('top_chart'));
	}
	
	public function taxCurrentRunningTask(){
		//	if(!Entrust::can('list-current-running-task'))
			//return redirect('/home')->withErrors(trans('messages.permission_denied'));
			$data = array(
					trans('messages.option'),
					trans('messages.user'),
					trans('messages.title'),
					trans('messages.client'),
					trans('messages.sub').' '.trans('messages.client'),
					'Task Start From',
					'Hours',
					'Clock Status'
					);	
			$menu = 'report,tax-current_running_task';
			$table_data['tax-current-running-task-table'] = array(
				'source' => 'tax-current-running-task',
				'title' => 'Current Running Task',
				'id' => 'tax-current-running-task-table',
				'form' => 'tax-current-running-task-form',
				'data' => $data
			);
			$assets = ['datatable'];
			return view('taxtask.current_running_task',compact('table_data','menu','assets'));
		}
	
	public function taxCurrentRunningTaskLists(Request $request){

		$designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first();
		if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
		{
		    $query = getAccessibleUser();
			$query =\App\User::with('profile')->whereHas('profile',function($qry) use($request){
				$qry->whereIn('user_access_type',[2,3]);
			});
			
			$users = $query->get();
		}
		else
		{
			$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
			$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
			$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
			
			$users = \App\User::whereIn('id',$users)->where('status', 'active')->get();
			
		}
		$rows=array();
		
		$currentTime = Carbon::now();
		$currentTime=Carbon::parse($currentTime);
        $rows=array();
	
		foreach($users as $user)
		{
			
			$tasks= TaxTimeEntries::with('task')->where('is_submited',0)->where('user_id',$user->id)->first();
			
			$profile=\App\Profile::where('user_id',$user->id)->first();
			
			if(count($tasks))
			{
				$submit_date = Carbon::parse($tasks->submit_date);
    			$totalDuration = $currentTime->diffInSeconds($submit_date);
				$hour = $totalDuration / 3600;

				$rows[] = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/taxtask/'.$tasks->task_id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				'</div>',
				$profile->first_name.' '.$profile->last_name,
				$tasks->Task->title,
				$tasks->Task->taskclient->fullname_with_company,
				$tasks->Task->taskSubClient->name,
				showDateTime($tasks->submit_date),
				'<a href="#"  class="btn btn-success btn-sm timerbtn">'.round($hour,2).'</a>',
				'Running'
				);
			}
			else
			{    
				$rows[] = array(
					'-',
					$profile['first_name'].' '.$profile['last_name'],
					'-',
					'-',
					'-',
					'-',
					'<a href="#"  class="btn btn-success btn-sm timerbtn">0</a>',
					'Not started Yet'
					);
			}
		}	
        $list['aaData'] = $rows;
        return json_encode($list);
	}
}
