<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Entrust;
use Carbon\Carbon;
use App\TimeEntries;
use DB;



Class AccountReportController extends Controller{
    use BasicController;


	public function __construct() {
        ini_set('max_execution_time', 5000);
        set_time_limit(5000);
    }
    protected $form = 'task-form';


	public function userTaskDelaySummary(){

        $data = array(
                trans('messages.option'),
                trans('messages.client'),
                
                trans('messages.sub').' '.trans('messages.client'),
                trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
                trans('messages.status'),
                trans('messages.receive').' '.trans('messages.date'),
                trans('messages.due').' '.trans('messages.date'),
                trans('messages.complete').' '.trans('messages.date'),
                'Delay Days',
                trans('messages.user')
                );

        $menu = 'taxreport,task_delay_summary';
        $table_data['task-delay-summary-table'] = array(
            'source' => 'user-task-delay-summary',
            'title' => 'Task Delay Summary',
            'id' => 'task-delay-summary-table',
            'form' => 'task-delay-summary-form',
            'data' => $data
        );
        

		$designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first();
		if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
		{
			$managers = \App\User::whereNotIn('id',[1,7,134])->where('status','active')->get()->pluck('full_name_with_designation','id')->all();
			
		}else
		{
			$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
			$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
			$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
			$managers = \App\User::whereIn('id',$users)->get()->pluck('full_name_with_designation','id')->all();
		}

		
   
   
        $task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
        $assets = ['datatable','daterangepicker'];

        return view('accountreports.user_task_delay_summary',compact('table_data','menu','assets', 'managers', 'task_categories'));
		
	}



	public function userTaskDelaySummaryLists(Request $request){

		
		$start = Carbon::now()->firstOfMonth();
        $end = Carbon::now()->endOfMonth();
		if($request->has('reportmonth')){
			$reportmonth = $request->input('reportmonth');
			$start = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        	$end = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
		}
		
     
		$datetoday = \Carbon\Carbon::now()->format('Y-m-d');

		$query = DB::table('view_all_acc_task_summary');
		
		$query->where(function($q) use ($datetoday) {
			$q->whereRaw('due_date < complete_date')
			  ->where('due_date', '<', $datetoday)
			  ->orWhereNull('complete_date'); // Use orWhereNull instead of `orWhere('complete_date', NULL)`
		});
		
		if ($request->has('manager_id')) {
			$query->whereIn('user_id', $request->input('manager_id'));
		}

    $tasks = $query->get();
		$rows=array();
		$row=array();
		foreach($tasks as $t){
			$TotalHours = 0;
			$status = '';
			$btn = $t->id;
			if($t){
				if($t->status_name){
					$status = '<span class="label" style="background:'.$t->status_color.'">'.$t->status_name.'</span>';
				}
				$btn = '<div class="btn-group btn-group-xs">'.
				'<a href="/task/'.$t->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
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
		
		    if($dayCount >0)
		    {
    			$row = array(
    				$btn,
    				$t->client_first_name.' '.$t->client_first_name.' ('.$t->client_company_name.')',
    				$t->subclient_name,
    				$t->category_name,
    				$status,
    				showDate($t->receive_date),
    				showDate($t->due_date),
    				($t->complete_date) ? showDate($t->complete_date) : '',
                    $dayCount,
    				$t->task_owner_name,
    			);
				$rows[] = $row;		
		    }
			
		}
		
        $list['aaData'] = $rows;
	  
        return json_encode($list);

	}



	public function monthlyTaskSummary(){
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
				'Estimated '.trans('messages.hour'),
        		);

        $menu = 'report,monthly_task_summary';
        $table_data['monthly-task-summary-table'] = array(
			'source' => 'task-summary',
			'title' => 'Monthly Task Summary',
			'id' => 'monthly-task-summary-table',
			'form' => 'monthly-task-summary-form',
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

		return view('accountreports.monthly_task_summary',compact('table_data','menu','assets','task_categories'));
	}


	public function monthlyTaskSummaryLists(Request $request)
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
      
         
		$query = TimeEntries::with('task')->whereBetween('final_submit_date',[$start,$end]);
	
		/*$query->whereHas('task',function($q) use($start,$end){
			$q->whereBetween('complete_date',[$start,$end]);
		});*/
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
			if($t->task){
				if($t->task->task_status_id){
					$status = '<span class="label" style="background:'.$t->task->TaskStatus->color.'">'.$t->task->TaskStatus->name.'</span>';
				}
				$btn = '<div class="btn-group btn-group-xs">'.
				'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
			</div>';
			}
				// Step 1: Check account_task_user_review
			$review = \DB::table('account_task_user_review')
				->where('task_id', $t->task->id)
				->where('user_id', $t->userprofiledetail->user_id)
				->value('billed');

			// Step 2: If null, check acc_supporter
			if (is_null($review)) {
				$review = \DB::table('acc_supporter')
					->where('task_id', $t->task->id)
					->where('user_id', $t->userprofiledetail->user_id)
					->value('billed');
			}
 			
			// Step 3: If still null, use task billed
			$billedstatus = $review ?? $t->task->billed;
			
			
		$billedstatus = ($billedstatus == 2)? trans('messages.billed'): trans('messages.unbilled');
			
			$row = array(
				$btn,
				($t->task)?$t->task->taskClient->full_name_with_company:'',
				($t->task)?$t->task->taskSubClient->name:'',
				($t->task)?$t->task->TaskCategory->name:'',
				($t->task)?$t->task->title:'',
				($t->task)?$t->task->description:'',
				($t->task)?showDate($t->task->period_end_date):'',
			    showDate($t->task->complete_date),
    			showDate($t->submit_date),
    			showDate($t->final_submit_date),
				$status,
				$billedstatus,
				($t->task)?$t->task->TaskClient->ClientProfile->Manager->full_name:'',
				 $userprofiledetail->first_name.' '.$userprofiledetail->last_name,
			     $userprofiledetail->employee_code,
				round($t->hour,2)
			);
			if($t->task){
				$id = $t->task->id;
				foreach($col_ids as $col_id)
					array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
			}
			$rows[] = $row;		
		}
		
        $list['aaData'] = $rows;
		
        return json_encode($list);
	}



    public function clientSummary(){
        
		$menu = 'report,client_summary';
        
		$query = getAccessibleClient();
		$clients = $query->get()->pluck('full_name_with_company','id')->all();

		$assets = ['datatable'];

		return view('accountreports.client_summary',compact('menu','assets','clients'));
	}


	public function clientSummaryLists(Request $request)
	{
		$rows=array();
		$columns = array();
		$datas = array();
		$tfoot_table = '';
		if($request->input('client_id')=='')
		{
		    $cilent="9";
		}else
		{
		     $cilent=$request->input('client_id');
		}
		$search_start_date = $request->input('report_date_start');
	    $search_date_end = $request->input('report_date_end');
	    
	    
		   if(isset($search_start_date)&& $search_start_date!=''&& isset($search_date_end)&& $search_date_end!='')
		    {	
				//$start = date('Y-m-d', strtotime($search_start_date)).' 00:00:00'; 
				$start = Carbon::createFromFormat('m-d-Y', $search_start_date)->format('Y-m-d').' 05:00:00'; 
			    //$endDate=date('Y-m-d', strtotime($search_date_end)).' 23:59:59';
				$endDate = Carbon::createFromFormat('m-d-Y', $search_date_end)->addDay()->format('Y-m-d').' 04:59:59'; 
				$end   = Carbon::parse($endDate);
				
			}
			else
			{
				$today = Carbon::now();
				
				$start=$today->firstOfMonth();; 
				$mytime = Carbon::now();
				$end= $mytime->toDateTimeString();				
			}
		if($cilent && $start && $end){

			$user_list = \App\User::get()->pluck('full_name','id')->all();
			$task_lists = \App\TimeEntries::selectRaw('
										time_entries.user_id,
										time_entries.submit_date,
										time_entries.final_submit_date,
										time_entries.task_id,
										SUM(time_entries.hour) as hours
									')
									->join('tasks as t', 't.id', '=', 'time_entries.task_id')

									// reviewer (role-based join)
									->leftJoin('account_task_user_review as r', function ($join) {
										$join->on('r.task_id', '=', 't.id')
										->on('r.user_id', '=', 'time_entries.user_id');
									})

									// supporter (role-based join)
									->leftJoin('acc_supporter as s', function ($join) {
										
										$join->on('s.task_id', '=', 't.id')
											 ->on('s.user_id', '=', 'time_entries.user_id');
									})

									->whereIn('t.client_id', $cilent)
									->whereBetween('time_entries.final_submit_date', [$start, $end])

									->where(function ($q) use ($request) {

										if (!$request->has('task_status')) {
											return;
										}

										$status = $request->task_status;

										// 🟢 OWNER
										$q->where(function ($x) use ($status) {
											$x->whereColumn('time_entries.user_id', 't.user_id')
											->where('t.billed', $status);
										})

										// 🟡 REVIEWER
										->orWhere(function ($x) use ($status) {
											$x->whereColumn('time_entries.user_id', 'r.user_id')
											->where('r.billed', $status);
										})

										// 🔵 SUPPORTER
										->orWhere(function ($x) use ($status) {
											$x->whereColumn('time_entries.user_id', 's.user_id')
											->where('s.billed', $status);
										})

										// ⚪ FALLBACK
										->orWhere(function ($x) use ($status) {
											$x->whereNotIn('time_entries.user_id', function ($sub) {
												$sub->select('user_id')->from('account_task_user_review');
											})
											->whereNotIn('time_entries.user_id', function ($sub) {
												$sub->select('user_id')->from('acc_supporter');
											})
											->where('t.billed', $status);
										});
									})

									->groupBy('time_entries.task_id')
									->groupBy('time_entries.user_id')
									->get()
									->toArray();


			$tfoot_table = '<tfoot><tr> <th></th> <th></th> <th></th> <th> </th> <th>Totals</th> ';
			$user_list_ids = array_count_values(array_column($task_lists, 'user_id')); 
			$columns[] = array("title"=>"#", "data" =>"id");
			$columns[] = array("title"=>"Client", "data" =>"client_name");
	    	$columns[] = array("title"=>"Sub Client", "data" =>"sub_client_name");
			$columns[] = array("title"=>"Task", "data" =>"task_title");
			$columns[] = array("title"=>"Submit Date", "data" =>"submit_date");
			$columns[] = array("title"=>"Description/Memo", "data" =>"memo");
			$columns[] = array("title"=>"Client Hour", "data" =>"hour");
			foreach($user_list_ids as $user_id=>$count){
				$columns[] = array("title"=>$user_list[$user_id], "data" =>$user_id);
				$tfoot_table .= '<th>0</th>';
			}
			$columns[] = array("title"=>"Total", "data" =>"hour_total");
			$tfoot_table .= '<th>0</th> </tr></tfoot>';
			$i=0;
			$already_task_ids = array();
			
			$values = fetchCustomValues($this->form);

			foreach($task_lists as $t){
				$task_id = $t['task_id'];
				if(array_search($task_id, $already_task_ids) != ''){
					$s = array_search($task_id, $already_task_ids);
					$s = $s-2;
					$hours = round($t['hours'],2);
					$user_id = $t['user_id'];
					$datas[$s]['submit_date'] = date('m-d-Y', strtotime($t['final_submit_date']));
					$datas[$s][$user_id] = $hours;
					if (array_key_exists("hour_total",$datas[$s])){
						$hour_toal = $datas[$s]['hour_total'] + $hours;
						$datas[$s]['hour_total'] = round($hour_toal,2);
					}else{ $datas[$s]['hour_total'] = $hours;}
					
				}else{
					$already_task_ids[$i+2] = $task_id;
					$task = Task::find($task_id);
					$datas[$i]['id'] = $i+1;
					$datas[$i]['client_name'] = $task->TaskClient->full_name_with_company;
					$datas[$i]['sub_client_name'] = $task->TaskSubClient->name;
					$datas[$i]['task_title'] = '<a href="/task/'.$task->id.'" target="_blank">'.$task->title.'</a>';
					$datas[$i]['submit_date'] = date('m-d-Y', strtotime($t['final_submit_date']));
					$datas[$i]['memo'] = $task->description;

					if(isset($values[$task_id][1]) && $values[$task_id][1] != '') {
						$datas[$i]['hour'] = $values[$task_id][1];
					}else{
						$datas[$i]['hour'] = 0;
					}

					$hours = round($t['hours'],2);
					foreach($user_list_ids as $user_id=>$count){
						$datas[$i][$user_id] = ($t['user_id']==$user_id) ? $hours : '';
					}
					if (array_key_exists("hour_total",$datas[$i])){
						$hour_toal = $datas[$i]['hour_total'] + $hours;
						$datas[$i]['hour_total'] = round($hour_toal,2);
					}else{ $datas[$i]['hour_total'] = $hours;}

					$datas[$i]['tid'] = $task->id;
					$i++;
				}
					
			}
			
			//$rows[] = $tasks;
			//$rows[] = $task_lists;
			$rows['columns'] = $columns;
			$rows['data'] = $datas;
			$rows['tfoot'] = $tfoot_table;
			//$rows['user_count'] = count($user_list_ids);
			//$rows[] = $already_task_ids;
		}
		return json_encode($rows);
	}


	public function userTaskSummary(){
 
       // $query = getAccessibleUser();

       // $users = $query->get()->pluck('full_name_with_designation','id')->all();
          $designation_id=\App\Profile::where('user_id',\Auth::user()->id)->with('users')->pluck('designation_id','id')->first();
		   
		     if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
		     {
		      
		       	  $users = \App\User::with('profile')->whereHas('profile',function($qry){
                            $qry->whereNotIn('user_access_type',['4','5']);
                        })->get()->pluck('full_name_with_designation','id');
		     }elseif(Entrust::can('manage-all-task')){
		         $query = getAccessibleUser();
                 $users = $query->with('profile')->whereHas('profile',function($qry){
                            $qry->whereNotIn('user_access_type',['4','5']);
                        })->where('status', 'active')->get()->pluck('full_name_with_designation','id')->all();
		     }
		     else
		     {
		            $users_1=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
            		$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_1)->pluck('user_id','id')->all();
            		$users_3=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_2)->pluck('user_id','id')->all();
    				$users_4=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_3)->pluck('user_id','id')->all();
    				$users_5=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_4)->pluck('user_id','id')->all();
    				$users = array_unique(array_merge($users_1, $users_2, $users_3, $users_4, $users_5), SORT_REGULAR);
            		array_push($users, \Auth::user()->id);
            		$users = \App\User::with('profile')->whereHas('profile',function($qry){
                            $qry->whereNotIn('user_access_type',['4','5']);
                        })->whereIn('id',$users)->where('status', 'active')->get()->pluck('full_name_with_designation','id')->all();
		     }

        $data = array(
        		trans('messages.option'),
        		trans('messages.user'),
        		'Employee Code',
				trans('messages.client'),
				trans('messages.sub').' '.trans('messages.client'),
        		trans('messages.title'),
				trans('messages.period').' '.trans('messages.end').' '.trans('messages.date'),
				trans('messages.status'),
        		trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
                trans('messages.description').' / Memo', 
                'Billable / Non-Billable',
                'No Transaction',
				trans('messages.start').' '.trans('messages.date'),
				trans('messages.submit').' '.trans('messages.date'),
        		trans('messages.total').' '.trans('messages.hour'),
				'Estimated '.trans('messages.hour'),
        		);

        $menu = 'report,user_task_summary';
        $table_data['user-task-summary-table'] = array(
			'source' => 'user-task-summary',
			'title' => 'User Task Summary',
			'id' => 'user-task-summary-table',
			'form' => 'user-task-summary-form',
			'data' => $data
		);

		$task_categories = \App\TaskCategory::all()->pluck('name','id')->all();
		$task_priorities = \App\TaskPriority::all()->pluck('name','id')->all();

		$assets = ['datatable','slider'];

		return view('accountreports.user_task_summary',compact('table_data','menu','assets','users','task_categories','task_priorities'));
	}


	public function userTaskSummaryLists(Request $request){
	  
		$query = TimeEntries::with('task');
        
        if($request->has('user_id')){
            $query->whereIn('user_id',$request->input('user_id')); 
        }else{
            $query->whereIn('user_id',[\Auth::user()->id]); 
        }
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
        
            	$query->whereBetween('final_submit_date',[Carbon::createFromFormat('m-d-Y', $request->input('start_date_start'))->format('Y-m-d').' 05:00:00',Carbon::createFromFormat('m-d-Y', $request->input('start_date_end'))->addDay()->format('Y-m-d').' 04:59:59']);
        /*if($request->has('due_date_start') && $request->has('due_date_end'))
        	$query->whereBetween('due_date',[$request->input('due_date_start'),$request->input('due_date_end')]); */

		if($request->has('complete_date_start') && $request->has('complete_date_end')){
			$query->whereHas('task',function($q) use($request){
			   
				$q->whereBetween('final_submit_date',[Carbon::createFromFormat('m-d-Y', $request->input('complete_date_start'))->format('Y-m-d').' 05:00:00',Carbon::createFromFormat('m-d-Y', $request->input('complete_date_end'))->addDay()->format('Y-m-d').' 04:59:59']);
			});
		
		}
          
	
        $tasks = $query->get();

        $rows= array();
        $col_ids = getCustomColId($this->form);
		$values = fetchCustomValues($this->form);
     
            foreach($tasks as $t){
              
            	$progress = '';
                
    			/*if($task->sub_task_rating)
    				$rating = getSubTaskRating($task->id,$request->input('user_id'),1);
    			else
    				$rating = $task->pivot['rating'];*/
    		
    			$employee = \App\Profile::where('user_id',$t->user_id)->pluck('employee_code')->all();
    			$TotalHours = 0;
				
				        $reviewUserIds = \DB::table('account_task_user_review')
													->where('task_id', $t->task->id)
													->first();
																	
								if($reviewUserIds)
								{
									$reviewUserIds = $reviewUserIds->user_id;
								}
								else
								{
									$reviewUserIds =0;
								}
									
							   if($reviewUserIds== $t->task->user_id)
								{
									$billedstatus = $t->task->billed;
									
								}
								else
								{
									// Step 1: Check account_task_user_review
										$review = \DB::table('account_task_user_review')
											->where('task_id', $t->task->id)
											->where('user_id', $t->userprofiledetail->user_id)
											->value('billed');

										// Step 2: If null, check acc_supporter
										if (is_null($review)) {
											$review = \DB::table('acc_supporter')
												->where('task_id', $t->task->id)
												->where('user_id', $t->userprofiledetail->user_id)
												->value('billed');
										}
										
										// Step 3: If still null, use task billed
										$billedstatus = $review ?? $t->task->billed;
								}	
					
				$billed = ($billedstatus == 2)? trans('messages.billed'): trans('messages.unbilled');
				
    			$status = '<span class="label" style="background:'.$t->task->TaskStatus->color.'">'.$t->task->TaskStatus->name.'</span>';
                $row = array(
            		'<div class="btn-group btn-group-xs">'.
    					'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>
    				</div>',
    				$t->UserAdded->full_name,
    				$employee,
    				$t->task->taskclient->fullname_with_company,
    				($t->task)?$t->task->taskSubClient->name:'',
            		$t->task->title,
    				($t->task)?date('m-d-Y', strtotime($t->task->period_end_date)):'',
    				$status,
            		$t->task->TaskCategory->name,
            	    $t->task->description,
            	    $billed,
            	    $t->task->no_transaction,
            		showDateTime($t->submit_date),
            		showDateTime($t->final_submit_date),
            		round($t->hour,2)
            		);
    				
    			$id = $t->task->id;
    			foreach($col_ids as $col_id)
    				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');	
            	$rows[] = $row;	
            }
	        
        $list['aaData'] = $rows;
        return json_encode($list);
	}


	public function userTaskRating(){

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
			'source' => 'user-task-rating',
			'title' => 'User Task Rating',
			'id' => 'user-task-rating-table',
			'form' => 'user-task-rating-form',
			'data' => $data
		);

        $designations = \App\Designation::whereIn('id',getDesignation(\Auth::user()))->get()->pluck('full_designation','id')->all();
        $locations = \App\Location::all()->pluck('name','id')->all();
		$assets = ['datatable'];

		return view('accountreports.user_task_rating',compact('table_data','menu','assets','designations','locations'));
	}


	public function userTaskRatingLists(Request $request){
		
        $rows=array();

        $query = getAccessibleUser();

        if($request->has('designation_id'))
            $query->whereHas('profile',function($q) use ($request){
                $q->whereIn('designation_id',$request->input('designation_id'));
            });

        $location = ($request->has('location_id')) ? \App\Location::whereIn('id',$request->input('location_id'))->get()->pluck('id')->all() : null;

        $users = $query->get();
		$rating = 0;
		foreach($users as $user){
			$user_location = \App\Location::where('id',$user->Profile->location_id)->first();
           // $user_location = getLocation($user->id);

			
			$completed_task = $user->Task->where('progress','100')->count();
			$overdue_task = $user->Task->filter(function($item){
					return (data_get($item, 'progress') < '100');
				})->filter(function($item) {
					return (data_get($item, 'due_date') < date('Y-m-d'));
				})->count();
			$total_task = $user->Task->count();
			foreach($user->Task as $task){
				if($task->sub_task_rating)
					$rating += getSubTaskRating($task->id,$user->id,1);
				else
					$rating += $task->pivot['rating'];
			}

			$average_rating = ($total_task) ? $rating/$total_task : 0;

			if(!$location || ($user_location && in_array($user_location->location_id, $location)))
			$rows[] = array(
				$user->full_name_with_designation,
				$user_location['name'],
				$user->Profile->employee_code,
				$total_task,
				$completed_task,
				$overdue_task,
				round($average_rating,2)
			);
		}
        $list['aaData'] = $rows;
        return json_encode($list);
	}


public function emp_time_datewise(Request $request)
	{
	   ini_set('memory_limit', '2048M');

	   $search_start_date = $request->input('date_start');
	   $search_date_end = $request->input('date_end');
	   
	   
	    $selected_userids = $request->input('user_id');
   	     $designation_id=\App\Profile::where('user_id',\Auth::user()->id)->with('user')->pluck('designation_id','id')->first();
   	     if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
         {
          
          	$users = \App\User::where('status', 'active')->whereNotIn('id', [1,134,229])->get()->pluck('full_name_with_designation','id');
           	/*  $users = \App\User::with('profile')->whereHas('profile',function($qry){
                            $qry->whereNotIn('user_access_type',['4','5']);
                        })->where('status', 'active')->whereNotIn('id', [1,134,229])->get()->pluck('full_name_with_designation','id');*/
         }elseif(Entrust::can('manage-all-task')){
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

		   if(isset($search_start_date)&& $search_start_date!=''&& isset($search_date_end)&& $search_date_end!='')
		    {
				
		
				$startDate = Carbon::createFromFormat('m-d-Y', $search_start_date)->format('Y-m-d').' 05:00:00'; 
		        $startDate   = Carbon::parse($startDate);
		        
				$endDate = Carbon::createFromFormat('m-d-Y', $search_date_end)->addDay()->format('Y-m-d').' 04:59:59';
				//$endDate   = Carbon::parse($endDate);
				 
			
			}
			else
			{
				$today = Carbon::now();
				$startDate = $today->firstOfMonth();  		
				$mytime = Carbon::now();
				$endDate= $mytime->toDateTimeString();				
			}
	
	      
			$all_dates = array();
			$user_datas=$user_lists =array();
			$task_time=array();

		     $designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first();
		   
		     if($request->has('user_id')){
		               /* $user_lists = \App\User::whereIn('id',$request->input('user_id'))->where('status', 'active')->with('profile')->whereHas('profile',function($qry){
                                    $qry->orderBy('first_name', 'asc');
                                })->get(); */
		                
                		$user_lists = \App\Profile::with('user')->whereHas('user',function($qry){
                                            $qry->where('status', 'active');
                                        })->whereIn('user_id',$request->input('user_id'))->orderBy('first_name', 'asc')->get();
             }
             /*
             elseif($designation_id ==1)
		     {
		        $user_lists = \App\Profile::with('user')->whereHas('user',function($qry){
                                            $qry->where('status', 'active');
                                        })->where('designation_id','!=',1)->orderBy('first_name', 'asc')->get();
		     }elseif(Entrust::can('manage-all-task')){
		         $query = getAccessibleUser();
                 $users_4 = $query->get()->pluck('id')->all();
                 $user_lists = \App\Profile::with('user')->whereHas('user',function($qry){
                                            $qry->where('status', 'active');
                                        })->whereIn('user_id',$users_4)->orderBy('first_name', 'asc')->get();
		     }*/
		     else
		     {
		            $users_1=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
        			$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_1)->pluck('user_id','id')->all();
        			$users_3=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_2)->pluck('user_id','id')->all();
    				$users_4=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_3)->pluck('user_id','id')->all();
    				$users_5=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_4)->pluck('user_id','id')->all();
    				$users_1 = array_unique(array_merge($users_1, $users_2, $users_3, $users_4, $users_5), SORT_REGULAR);
        			array_push($users_1, \Auth::user()->id);
        			$user_lists = \App\Profile::with('user')->whereHas('user',function($qry){
                                            $qry->where('status', 'active');
                                        })->whereIn('user_id',$users_1)->orderBy('first_name', 'asc')->get();
		     }
         		
					while ($startDate->lte(Carbon::parse($endDate)))
					{
						$all_dates[] = $startDate->toDateString();
						$startDate->addDay();	
					}
	
					if($search_start_date =='')
					{
						$today = Carbon::now();
						$startss=$today->firstOfMonth(); 
					}	
					else
					{
						$startss=Carbon::createFromFormat('m-d-Y', $search_start_date)->format('Y-m-d').' 05:00:00'; 
					}
					
						$bolckuser=array();
						$task_status='';
						foreach($user_lists as $user_list)
							{
							    $user_status=$user_list->user->status;
								if($user_status=='banned')
								 {
									array_push($bolckuser,$user_list->user->id);
								 }
								 $blockuser_time_entries=\DB::table('time_entries')
								 ->whereIn('time_entries.user_id',$bolckuser)
								 ->whereBetween('time_entries.final_submit_date', [ $startss, $endDate])	
								 ->sum('hour');	
								 
								foreach($all_dates as $all_date)
								{
								     
								if($user_list->user_access_type ==1)
									{
										$leave_time_entries=\DB::table('time_entries')
													->where('time_entries.user_id', '=',$user_list->user_id)
													->where('time_entries.task_status', '=','Leave')
													->where('time_entries.hour', '=',4)
													->whereBetween('time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');			 
										$day = Carbon::createFromFormat('Y-m-d', $all_date)->format('l');
										
										$time_entries=\DB::table('time_entries')
													->where('time_entries.user_id', '=',$user_list->user_id)
													->whereBetween('time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');
										$task_status=\DB::table('time_entries')
												->where('time_entries.user_id', '=',$user_list->user_id)
												->whereBetween('time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])
												->pluck('task_status','id')	
												->first();
									}
									elseif($user_list->user_access_type ==2)	
									{
										$leave_time_entries=\DB::table('tax_time_entries')
													->where('tax_time_entries.user_id', '=',$user_list->user_id)
													->where('tax_time_entries.task_status', '=','Leave')
													->where('tax_time_entries.hour', '=',4)
													->whereBetween('tax_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');			 
										$day = Carbon::createFromFormat('Y-m-d', $all_date)->format('l');
										
										$time_entries=\DB::table('tax_time_entries')
													->where('tax_time_entries.user_id', '=',$user_list->user_id)
													->whereBetween('tax_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');
													
										$task_status=\DB::table('tax_time_entries')
												->where('tax_time_entries.user_id', '=',$user_list->user_id)
												->whereBetween('tax_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])
												->pluck('task_status','id')	
												->first();
									 }
									 elseif($user_list->user_access_type ==3 )	
									 {
										//account time entry
										$leave_time_entries=\DB::table('time_entries')
													->where('time_entries.user_id', '=',$user_list->user_id)
													->where('time_entries.task_status', '=','Leave')
													->where('time_entries.hour', '=',4)
													->whereBetween('time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');			 
										$day = Carbon::createFromFormat('Y-m-d', $all_date)->format('l');
										
										$time_entries=\DB::table('time_entries')
													->where('time_entries.user_id', '=',$user_list->user_id)
													->whereBetween('time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');
										$task_status_acc=\DB::table('time_entries')
												->where('time_entries.user_id', '=',$user_list->user_id)
												->whereBetween('time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])
												->pluck('task_status','id')	
												->first();

									   //tax time entry
									   
									   $leave_time_entriestax=\DB::table('tax_time_entries')
													->where('tax_time_entries.user_id', '=',$user_list->user_id)
													->where('tax_time_entries.task_status', '=','Leave')
													->where('tax_time_entries.hour', '=',4)
													->whereBetween('tax_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');			 
										$day = Carbon::createFromFormat('Y-m-d', $all_date)->format('l');
										
										$time_entriestax=\DB::table('tax_time_entries')
													->where('tax_time_entries.user_id', '=',$user_list->user_id)
													->whereBetween('tax_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');
										$task_status_tax=\DB::table('tax_time_entries')
												->where('tax_time_entries.user_id', '=',$user_list->user_id)
												->whereBetween('tax_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])
												->pluck('task_status','id')	
												->first();

										if($task_status_acc =='')
										{
											$task_status=$task_status_tax;
										}
										else if($task_status_tax =='')
										{
											$task_status=$task_status_acc;
										}		
										$leave_time_entries=$leave_time_entries+$leave_time_entriestax;
										$time_entries=$time_entries+$time_entriestax;
										
									 }	
									 elseif($user_list->user_access_type ==4 ||$user_list->user_access_type ==5)	
									 {
										 $leave_time_entries=\DB::table('support_time_entries')
													 ->where('support_time_entries.user_id', '=',$user_list->user_id)
													 ->where('support_time_entries.task_status', '=','Leave')
													 ->where('support_time_entries.hour', '=',4)
													 ->whereBetween('support_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													 ->sum('hour');			 
										 $day = Carbon::createFromFormat('Y-m-d', $all_date)->format('l');
										 
										 $time_entries=\DB::table('support_time_entries')
													 ->where('support_time_entries.user_id', '=',$user_list->user_id)
													 ->whereBetween('support_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													 ->sum('hour');
										if($time_entries<=0)
										{
											$time_entries=\DB::table('time_entries')
													->where('time_entries.user_id', '=',$user_list->user_id)
													->whereBetween('time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])	
													->sum('hour');
										}			 
										 $task_status=\DB::table('support_time_entries')
												 ->where('support_time_entries.user_id', '=',$user_list->user_id)
												 ->whereBetween('support_time_entries.final_submit_date', [Carbon::createFromFormat('Y-m-d', $all_date)->format('Y-m-d 05:00:00'),Carbon::createFromFormat('Y-m-d', $all_date)->addDay()->format('Y-m-d 04:59:59')])
												 ->pluck('task_status','id')	
												 ->first();
									  }	
                                    $time_entries=round($time_entries, 2);
                                    if($time_entries ==7.99 || $time_entries==7.98 )
                                    {
                                        $time_entries=8;
                                    }
									$task_time[] = array(
													'hours'=>round($time_entries, 2),
													'submit_date'=>$all_date,
													'week_day'=>$day,
													'task_status'=>$task_status,
													'leave_time_entries'=>$leave_time_entries,
													'user_id'=>$user_list->user_id
													);			 
								}
								$department_title = '';
							
								$designation = \App\Designation::find($user_list->designation_id);
								$designation_title = $designation->name;
								$userDetail = \App\User::find($user_list->user_id);
								$location_title = '';
								if($user_list->location_id){
    								$location = \App\Location::find($user_list->location_id);
    								$location_title = $location->name;
								}
								if($user_list->join_date !='0000-00-00')
								{
								    $join_date=showDate($user_list->join_date);
								}
								else
								{
								    $join_date='-';
								}
								
								$team_username_list = '';
								if($userDetail){
								    $team_username_list = '<ol style=padding-left:5px;>';
								    foreach($userDetail->team_user as $user)
                                	{	
                        				$team_username_list .= '<li>'.$user->full_name.' . '.'</li>';
                        			}
                        			$team_username_list .= '</ol>';
								}
								$user_datas[] = array(
								    'team_username'=>$team_username_list,
									'user_id'=>$user_list->user_id,
									'department'=> $user_list->department_name,
									'location' =>$location_title,
									'designation'=> $designation_title,
									'emp_name' => $user_list->first_name." ".$user_list->last_name,
									'employee_code'=>$user_list->employee_code,
									'join_date'=>$join_date,
									 'user_status'=>$user_status,
									'blockuser_time_entries'=>$blockuser_time_entries
									);	
							}	
							
			$assets = ['datatable','slider'];
			$startss=date('m-d-Y', strtotime($startss));
			$endDate=$search_date_end;
			return view('accountreports.emp_time_datewise',compact('all_dates','user_datas','task_time','startss','users', 'endDate','assets', 'selected_userids'))->render();			

	}


	public function billUnbillReport(Request $request)
	{  	

		      $designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first();
		      
				if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
				{//\DB::enableQueryLog(); // Start logging queries
					$query = \App\Profile::where('designation_id','!=',1)->whereNotIn('user_access_type',['4','5']);
					if($request->has('location_id') &&$request->input('location_id') !='')
					{
						$query->whereIn('location_id',$request->input('location_id'));
					}
					if($request->has('departments'))
					{
						$query->whereIn('department_name',$request->input('departments'));	
					}
					$user_lists=$query->orderBy('first_name', 'asc')->get();
				
				}elseif(Entrust::can('manage-all-designation') && Entrust::can('manage-all-task')){
					
					$query = \App\Profile::where('designation_id','!=',1)->whereNotIn('user_access_type',['4','5']);
					if($request->has('location_id'))
					{
						$query->whereIn('location_id',$request->input('location_id'));
					}
					if($request->has('departments'))
					{
						$query->whereIn('department_name',$request->input('departments'));	
					}
					$user_lists=$query->orderBy('first_name', 'asc')->get();
				}else
				{
						$users_1=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
						$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_1)->pluck('user_id','id')->all();
						$users_3=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_2)->pluck('user_id','id')->all();
						$users_4=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_3)->pluck('user_id','id')->all();
						$users_5=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_4)->pluck('user_id','id')->all();
						$users_1 = array_unique(array_merge($users_1, $users_2, $users_3, $users_4, $users_5), SORT_REGULAR);
						array_push($users_1, \Auth::user()->id);
						//$user_lists = \App\Profile::whereIn('user_id',$users_1)->whereNotIn('user_access_type',['4','5'])->orderBy('first_name', 'asc')->get();
						$query = \App\Profile::whereIn('user_id',$users_1)->whereNotIn('user_access_type',['4','5']);
						if($request->has('location_id'))
						{
							$query->whereIn('location_id',$request->input('location_id'));
						}
						if($request->has('departments'))
						{
							$query->whereIn('department_name',$request->input('departments'));	
						}
						$user_lists=$query->orderBy('first_name', 'asc')->get();
				}
			  
				
				if($request->has('date_start') && $request->has('date_end'))
				{
					$tab='datewise';
					$date_start=$request->input('date_start');
					$date_end=$request->input('date_end');
				}
				else
				{
					$tab='monthwise';
					$date_start='';
					$date_end='';
				}	

				$locations_select = \App\Location::all()->pluck('name','id')->all();
		  	    $selected_location = $request->input('location_id');
				
				$departments = \App\Profile::select('department_name')
				->groupBy('department_name')
				->pluck('department_name','department_name')
				->all();
				$selected_departments = $request->input('departments');

		        $all_dates=array();
				$user_ids_date = array();
				$bolckuser_date= array();
				//date wise report
				if($request->has('date_start') && $request->has('date_end')  && count($user_lists)>0)
				{
					
					$startDate = Carbon::createFromFormat('m-d-Y', $date_start)->format('Y-m-d').' 05:00:00'; 
					$startDate   = Carbon::parse($startDate);

					
					$endDate = Carbon::createFromFormat('m-d-Y', $date_end)->addDay()->format('Y-m-d').' 04:59:59';

					while ($startDate->lte(Carbon::parse($endDate)))
						{
							$all_dates[] = $startDate->toDateString();
							$startDate->addDay();	
							
						}
					foreach( $user_lists as $user_list)
					{
					            $user_location = getLocation($user_list->id);
                                $locations =  \App\Location::where('id',  $user_list->location_id)->first();
                       
						       $user_status=$user_list->user->status;
										if($user_status=='banned')
										{
											array_push($bolckuser_date,$user_list->user_id);
										}
										
										$block_user_unbilled_date = \DB::table('time_entries as te')
										->join('tasks as t', 't.id', '=', 'te.task_id')

										->leftJoin('account_task_user_review as r', function ($join) {
											$join->on('r.task_id', '=', 't.id')
												->on('r.user_id', '=', 'te.user_id');
										})

										->leftJoin('acc_supporter as s', function ($join) {
											$join->on('s.task_id', '=', 't.id')
												->on('s.user_id', '=', 'te.user_id');
										})

										->where('te.user_id', $user_list->user_id)
										->whereBetween('te.final_submit_date', [
											$startDate, $endDate
										])

										->where(function ($q) {
											$q
											// CASE 1: reviewer == task owner → use tasks.billed
											->where(function ($q1) {
												$q1->whereColumn('t.user_id', 'te.user_id')
												->where('t.billed', 1);
											})

											// CASE 2: reviewer != task owner
											->orWhere(function ($q2) {
												$q2
												// 2a: review table billed exists
												->where(function ($x) {
													$x->whereNotNull('r.billed')
													->where('r.billed', 1);
												})
												// 2b: review null → supporter billed
												->orWhere(function ($x) {
													$x->whereNull('r.billed')
													->whereNotNull('s.billed')
													->where('s.billed', 1);
												})
												// 2c: both null → fallback to task billed
												->orWhere(function ($x) {
													$x->whereNull('r.billed')
													->whereNull('s.billed')
													->where('t.billed', 1);
												});
											});
										})

										->sum('te.hour');	
										
											$block_user_billed_date = \DB::table('time_entries as te')
										->join('tasks as t', 't.id', '=', 'te.task_id')

										->leftJoin('account_task_user_review as r', function ($join) {
											$join->on('r.task_id', '=', 't.id')
												->on('r.user_id', '=', 'te.user_id');
										})

										->leftJoin('acc_supporter as s', function ($join) {
											$join->on('s.task_id', '=', 't.id')
												->on('s.user_id', '=', 'te.user_id');
										})

										->where('te.user_id', $user_list->user_id)
										->whereBetween('te.final_submit_date', [
											$startDate, $endDate
										])

										->where(function ($q) {
											$q
											// CASE 1: reviewer == task owner → use tasks.billed
											->where(function ($q1) {
												$q1->whereColumn('t.user_id', 'te.user_id')
												->where('t.billed', 2);
											})

											// CASE 2: reviewer != task owner
											->orWhere(function ($q2) {
												$q2
												// 2a: review table billed exists
												->where(function ($x) {
													$x->whereNotNull('r.billed')
													->where('r.billed', 2);
												})
												// 2b: review null → supporter billed
												->orWhere(function ($x) {
													$x->whereNull('r.billed')
													->whereNotNull('s.billed')
													->where('s.billed', 2);
												})
												// 2c: both null → fallback to task billed
												->orWhere(function ($x) {
													$x->whereNull('r.billed')
													->whereNull('s.billed')
													->where('t.billed', 2);
												});
											});
										})

										->sum('te.hour');	
										
										
										array_push($user_ids_date, $user_list->user_id);
									
						foreach ($all_dates as $all_date)
						{
							
							$firstdate = Carbon::createFromFormat('Y-m-d',$all_date)->format('Y-m-d').' 05:00:00';
							$seconddate= Carbon::createFromFormat('Y-m-d',$all_date)->addDay()->format('Y-m-d').' 04:59:59';
							
									$unbilled_date = \DB::table('time_entries as te')
														->join('tasks as t', 't.id', '=', 'te.task_id')

														->leftJoin('account_task_user_review as r', function ($join) {
															$join->on('r.task_id', '=', 't.id')
																->on('r.user_id', '=', 'te.user_id');
														})

														->leftJoin('acc_supporter as s', function ($join) {
															$join->on('s.task_id', '=', 't.id')
																->on('s.user_id', '=', 'te.user_id');
														})

														->where('te.user_id', $user_list->user_id)
														->whereBetween('te.final_submit_date', [
															$firstdate, $seconddate
														])

														->where(function ($q) {
															$q
															// CASE 1: reviewer == task owner → use tasks.billed
															->where(function ($q1) {
																$q1->whereColumn('t.user_id', 'te.user_id')
																->where('t.billed', 1);
															})

															// CASE 2: reviewer != task owner
															->orWhere(function ($q2) {
																$q2
																// 2a: review table billed exists
																->where(function ($x) {
																	$x->whereNotNull('r.billed')
																	->where('r.billed', 1);
																})
																// 2b: review null → supporter billed
																->orWhere(function ($x) {
																	$x->whereNull('r.billed')
																	->whereNotNull('s.billed')
																	->where('s.billed', 1);
																})
																// 2c: both null → fallback to task billed
																->orWhere(function ($x) {
																	$x->whereNull('r.billed')
																	->whereNull('s.billed')
																	->where('t.billed', 1);
																});
															});
														})

														->sum('te.hour');				
																			
															
												
												$tax_unbilled_date = \DB::table('tax_time_entries')
																->select('tax_time_entries.*')
																->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
																->where('tax_time_entries.user_id', '=',$user_list->user_id)
																->where('tax_tasks.billed',1)
																->whereBetween('tax_time_entries.final_submit_date',[$firstdate,$seconddate])
																->sum('hour');
															
												$unbilled_date=$unbilled_date+$tax_unbilled_date;

												$billed_date= \DB::table('time_entries as te')
															->join('tasks as t', 't.id', '=', 'te.task_id')

															->leftJoin('account_task_user_review as r', function ($join) {
																$join->on('r.task_id', '=', 't.id')
																	->on('r.user_id', '=', 'te.user_id');
															})

															->leftJoin('acc_supporter as s', function ($join) {
																$join->on('s.task_id', '=', 't.id')
																	->on('s.user_id', '=', 'te.user_id');
															})

															->where('te.user_id', $user_list->user_id)
															->whereBetween('te.final_submit_date', [
																$firstdate, $seconddate
															])

															->where(function ($q) {
																$q
																// CASE 1: reviewer == task owner → use tasks.billed
																->where(function ($q1) {
																	$q1->whereColumn('t.user_id', 'te.user_id')
																	->where('t.billed', 2);
																})

																// CASE 2: reviewer != task owner
																->orWhere(function ($q2) {
																	$q2
																	// 2a: review table billed exists
																	->where(function ($x) {
																		$x->whereNotNull('r.billed')
																		->where('r.billed', 2);
																	})
																	// 2b: review null → supporter billed
																	->orWhere(function ($x) {
																		$x->whereNull('r.billed')
																		->whereNotNull('s.billed')
																		->where('s.billed', 2);
																	})
																	// 2c: both null → fallback to task billed
																	->orWhere(function ($x) {
																		$x->whereNull('r.billed')
																		->whereNull('s.billed')
																		->where('t.billed', 2);
																	});
																});
															})

															->sum('te.hour');		
																	
												$tax_billed_date= \DB::table('tax_time_entries')
																->select('tax_time_entries.*')
																->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
																->where('tax_time_entries.user_id', '=',$user_list->user_id)
																->where('tax_tasks.billed',2)
																->whereBetween('tax_time_entries.final_submit_date',[$firstdate,$seconddate])
																->sum('hour'); 
												$billed_date	=$billed_date + $tax_billed_date;

											$task_time_date[] = array(
												'unbilled'=>round($unbilled_date, 2),
												'billed'=>round($billed_date, 2),
												'user_id'=>$user_list->user_id,
												'submit_date'=>$firstdate,
												);			

							
						}
							if($user_list->join_date !='0000-00-00')
								{
								    $join_date=showDate($user_list->join_date);
								}
								else
								{
								    $join_date='-';
								}
						 $user_datas_date[] = array(
							'user_id'=>$user_list->user_id,
							'emp_name' => $user_list->first_name." ".$user_list->last_name,
							'employee_code'=>$user_list->employee_code,
							'user_status'=>$user_status,
							'block_user_unbilled'=>$block_user_unbilled_date,
							'join_date'=>$join_date,
							'location'=>$locations['name'],
						    'department'=>$user_list->department_name,
							'block_user_billed'=>$block_user_billed_date
							);	
					}
					     
				
				
				}
				else
				{
				     $user_datas_date[] =null;
				}

		       // month wise report
				$all_Months =array();
			    $month_start = $request->input('month_start');
				$month_end = $request->input('month_end');
				if(isset($month_start)&& $month_start!=''&& isset($month_end)&& $month_end!=''  && count($user_lists)>0)
				{
					$start_search_month = Carbon::parse(date('Y-m-d'.' 05:00:00', strtotime($month_start))); 
					
					$start_search_month = $start_search_month->startOfMonth(); 
					$start_Date_month2 = Carbon::parse($start_search_month);
					$start_Date_month   = Carbon::parse($start_search_month);

					$end_search_month = Carbon::parse(date('Y-m-d', strtotime($month_end))); 
					
					$end_search_month = $end_search_month->endOfMonth();  
					$end_Date_month   = Carbon::parse($end_search_month);
					
					while ($start_Date_month->lte(Carbon::parse($end_Date_month)))
					{
						$all_Months[] = date('M Y',strtotime($start_Date_month->toDateString()));
						$start_Date_month->addMonth();	
					}
					$end_Date_month = Carbon::createFromFormat('Y-m-d H:i:s',$end_Date_month)->addDay()->format('Y-m-d').' 04:59:59'; 
					

						$user_ids = array();
						$bolckuser= array();
						// for total of employee monthwise					
						foreach($user_lists as $user_list)
								{
										$user_status=$user_list->user->status;
										
										 $user_location = getLocation($user_list->id);
                                         $locations =  \App\Location::where('id',  $user_list->location_id)->first();

										if($user_status=='banned')
										{
											array_push($bolckuser,$user_list->user->id);
										}
										
										
										$block_user_unbilled = \DB::table('time_entries as te')
										->join('tasks as t', 't.id', '=', 'te.task_id')

										->leftJoin('account_task_user_review as r', function ($join) {
											$join->on('r.task_id', '=', 't.id')
												->on('r.user_id', '=', 'te.user_id');
										})

										->leftJoin('acc_supporter as s', function ($join) {
											$join->on('s.task_id', '=', 't.id')
												->on('s.user_id', '=', 'te.user_id');
										})

										->where('te.user_id', $user_list->user_id)
										->whereBetween('te.final_submit_date', [
											$start_search_month,
											$end_search_month
										])

										->where(function ($q) {
											$q
											// CASE 1: reviewer == task owner → use tasks.billed
											->where(function ($q1) {
												$q1->whereColumn('t.user_id', 'te.user_id')
												->where('t.billed', 1);
											})

											// CASE 2: reviewer != task owner
											->orWhere(function ($q2) {
												$q2
												// 2a: review table billed exists
												->where(function ($x) {
													$x->whereNotNull('r.billed')
													->where('r.billed', 1);
												})
												// 2b: review null → supporter billed
												->orWhere(function ($x) {
													$x->whereNull('r.billed')
													->whereNotNull('s.billed')
													->where('s.billed', 1);
												})
												// 2c: both null → fallback to task billed
												->orWhere(function ($x) {
													$x->whereNull('r.billed')
													->whereNull('s.billed')
													->where('t.billed', 1);
												});
											});
										})

										->sum('te.hour');

										
										$block_user_billed = \DB::table('time_entries as te')
															->join('tasks as t', 't.id', '=', 'te.task_id')

															->leftJoin('account_task_user_review as r', function ($join) {
																$join->on('r.task_id', '=', 't.id')
																	->on('r.user_id', '=', 'te.user_id');
															})

															->leftJoin('acc_supporter as s', function ($join) {
																$join->on('s.task_id', '=', 't.id')
																	->on('s.user_id', '=', 'te.user_id');
															})

															->where('te.user_id', $user_list->user_id)
															->whereBetween('te.final_submit_date', [
																$start_search_month,
																$end_search_month
															])

															->where(function ($q) {

																// ✅ CASE 1: reviewer == task owner → ONLY task.billed
																$q->where(function ($q1) {
																	$q1->whereColumn('t.user_id', 'te.user_id')
																	->where('t.billed', 2);   // change to 1 for billable
																})

																// ✅ CASE 2: reviewer != task owner
																->orWhere(function ($q2) {
																	$q2->whereColumn('t.user_id', '!=', 'te.user_id')
																	->where(function ($x) {

																			// review billed
																			$x->where(function ($y) {
																				$y->whereNotNull('r.billed')
																				->where('r.billed', 2);
																			})

																			// supporter billed
																			->orWhere(function ($y) {
																				$y->whereNull('r.billed')
																				->whereNotNull('s.billed')
																				->where('s.billed', 2);
																			})

																			// fallback task billed
																			->orWhere(function ($y) {
																				$y->whereNull('r.billed')
																				->whereNull('s.billed')
																				->where('t.billed', 2);
																			});
																	});
																});
															})

															->sum('te.hour');

										
										
										array_push($user_ids, $user_list->user_id);
										foreach($all_Months as $all_Month)
										{		 
										
											$start_count_month1 =  Carbon::parse(date('Y-m-d',strtotime($all_Month)));
											$start_count_month1 = $start_count_month1->startOfMonth();  
											$start_Date_month_search  = Carbon::parse($start_count_month1);
											
											$end_count_month1 =  Carbon::parse(date('Y-m-d',strtotime($all_Month)));
											$end_count_month1 = $end_count_month1->endOfMonth();  
											$end_Date_month_search  = Carbon::parse($end_count_month1);
											

											$unbilled = \DB::table('time_entries as te')
												->join('tasks as t', 't.id', '=', 'te.task_id')
												->leftJoin('account_task_user_review as r', function ($join) {
													$join->on('r.task_id', '=', 't.id')
														->on('r.user_id', '=', 'te.user_id');
												})
												->leftJoin('acc_supporter as s', function ($join) {
													$join->on('s.task_id', '=', 't.id')
														->on('s.user_id', '=', 'te.user_id');
												})
												->where('te.user_id', $user_list->user_id)
												->whereBetween('te.final_submit_date', [
													$start_Date_month_search,
													$end_Date_month_search
												])
												->where(function ($q) {
													$q->where(function ($q1) {
														$q1->whereColumn('t.user_id', 'te.user_id')
														->where('t.billed', 1);
													})
													->orWhere(function ($q2) {
														$q2->whereColumn('t.user_id', '!=', 'te.user_id')
														->where(function ($x) {
																$x->where(function ($y) {
																	$y->whereNotNull('r.billed')
																	->where('r.billed', 1);
																})
																->orWhere(function ($y) {
																	$y->whereNull('r.billed')
																	->whereNotNull('s.billed')
																	->where('s.billed', 1);
																})
																->orWhere(function ($y) {
																	$y->whereNull('r.billed')
																	->whereNull('s.billed')
																	->where('t.billed', 1);
																});
														});
													});
												})
												->sum('te.hour');
												
												
												$tax_unbilled = \DB::table('tax_time_entries')
																->select('tax_time_entries.*')
																->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
																->where('tax_time_entries.user_id', '=',$user_list->user_id)
																->where('tax_tasks.billed',1)
																->whereBetween('tax_time_entries.final_submit_date',[$start_Date_month_search,$end_Date_month_search])
																->sum('hour');

												$unbilled=$unbilled+$tax_unbilled;
											
												$billed= \DB::table('time_entries as te')
															->join('tasks as t', 't.id', '=', 'te.task_id')

															->leftJoin('account_task_user_review as r', function ($join) {
																$join->on('r.task_id', '=', 't.id')
																	->on('r.user_id', '=', 'te.user_id');
															})

															->leftJoin('acc_supporter as s', function ($join) {
																$join->on('s.task_id', '=', 't.id')
																	->on('s.user_id', '=', 'te.user_id');
															})

															->where('te.user_id', $user_list->user_id)
															->whereBetween('te.final_submit_date', [
																$start_search_month,
																$end_search_month
															])

															->where(function ($q) {

																// ✅ CASE 1: reviewer == task owner → ONLY task.billed
																$q->where(function ($q1) {
																	$q1->whereColumn('t.user_id', 'te.user_id')
																	->where('t.billed', 2);   // change to 1 for billable
																})

																// ✅ CASE 2: reviewer != task owner
																->orWhere(function ($q2) {
																	$q2->whereColumn('t.user_id', '!=', 'te.user_id')
																	->where(function ($x) {

																			// review billed
																			$x->where(function ($y) {
																				$y->whereNotNull('r.billed')
																				->where('r.billed', 2);
																			})

																			// supporter billed
																			->orWhere(function ($y) {
																				$y->whereNull('r.billed')
																				->whereNotNull('s.billed')
																				->where('s.billed', 2);
																			})

																			// fallback task billed
																			->orWhere(function ($y) {
																				$y->whereNull('r.billed')
																				->whereNull('s.billed')
																				->where('t.billed', 2);
																			});
																	});
																});
															})

															->sum('te.hour');
															//dd(\DB::getQueryLog($billed));

												$tax_billed= \DB::table('tax_time_entries')
																->select('tax_time_entries.*')
																->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
																->where('tax_time_entries.user_id', '=',$user_list->user_id)
																->where('tax_tasks.billed',2)
																->whereBetween('tax_time_entries.final_submit_date',[$start_Date_month_search,$end_Date_month_search])
																->sum('hour'); 
												$billed	=$billed + $tax_billed;

											$task_time[] = array(
												'unbilled'=>round($unbilled, 2),
												'billed'=>round($billed, 2),
												'user_id'=>$user_list->user_id,
												'all_Month'=>$all_Month, 
												);			
												
										}	
										if($user_list->join_date !='0000-00-00')
        								{
        								    $join_date=showDate($user_list->join_date);
        								}
        								else
        								{
        								    $join_date='-';
        								}
									$user_datas[] = array(
											'user_id'=>$user_list->user_id,
											'emp_name' => $user_list->first_name." ".$user_list->last_name,
											'employee_code'=>$user_list->employee_code,
											'join_date'=>$join_date,
											'user_status'=>$user_status,
											'location'=>$locations['name'],
						                 	'department'=>$user_list->department_name,
											'block_user_unbilled'=>$block_user_unbilled,
											'block_user_billed'=>$block_user_billed
											);	
								}

								if($month_start=='' && $month_end=='')
								{
									$month_start = date("Y-m", strtotime(Carbon::now())); 
									$month_end = date("Y-m", strtotime(Carbon::now()));        	
								} 
								else
								{
									$month_start = date('Y-m', strtotime($month_start)); // Format: YYYY-MM
									$month_end = date('Y-m', strtotime($month_end));     // Format: YYYY-MM
								}
				}
				else
				{
				     $user_datas[] =null;
				}

					
		return view('accountreports.billUnbillReport',compact('locations_select','selected_location','departments','selected_departments','month_start','month_end','all_Months','user_datas','task_time','all_dates','user_datas_date','task_time_date','tab','date_start','date_end'
		))->render();			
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
					// $endDate=  date('Y-m-d', strtotime($search_date_end)).' 23:59:59';
					 //$endDate   = Carbon::parse($endDate);
					 $endDate= Carbon::createFromFormat('m-d-Y',$search_date_end)->addDay()->format('Y-m-d').' 04:59:59';
				 }
				
			  $designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first(); 
	
				 //search client
				 if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
				 {
					 $clients_select = \App\CustomClient::groupBy('username')->get()->pluck('full_name_with_company','id')->all();
				 }
				 else
				 { 
					 $clients_select = \App\CustomClient::whereHas('clientprofile',function($qry){
						$manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
						$manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
						$manager_ids_3 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids_2)->pluck('team_leader_id','id')->all();
						$manager_ids_4 = \App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
						$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2, $manager_ids_3,$manager_ids_4), SORT_REGULAR);
						array_push($manager_ids, \Auth::user()->id);
						$qry->whereIn('manager_id',$manager_ids);
					})->get()->pluck('full_name_with_company','id')->all();
					
				
				 }	
	
			$clients=array();	
			if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
			 {
				if($client_id)
				{
				 $clients = \App\CustomClient::groupBy('username')->whereIn('id',$client_id)->get();
				}
					
			 }
			 else
			 {
				if($client_id)
				{
				
				     $clients = \App\CustomClient::groupBy('username')->whereHas('clientprofile',function($qry){
					/*$manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
					$manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
					$manager_ids_3 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids_2)->pluck('team_leader_id','id')->all();
					$manager_ids_4 = \App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
					$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2, $manager_ids_3,$manager_ids_4), SORT_REGULAR);
						$qry->whereIn('manager_id',$manager_ids);*/
						
						})->whereIn('id',$client_id)->get();   
				}		
			 }		
		$row=array();

		if (count($clients))
		  {
			foreach($clients as $client_task)
			{
				$task = \DB::select('call GetTaskWithTimeEntry('.$client_task->id.',"'.$startDate.'","'.$endDate.'")');
				if(count($task)>0)
		  		 {
						foreach($task as $key => $t)
						{	
								
							$subclient=$t->subclient_id;
							$task_category_id=$t->task_category_id;
							$no_transaction=$t->no_transaction;
						
							$userProfile = \App\Profile::where('user_id',$t->te_user_id)->first();
							$taskcategory = \App\TaskCategory::where('id',$task_category_id)->first();
							
							$subclient=\App\SubClient::where('id',$subclient)->pluck('name')->first();
							$task_status = \App\Task::find($t->id);
							$submit_time = date('H:i:s', strtotime($t->final_submit_date));

							$finalSubmit = Carbon::parse($t->final_submit_date);

							if ($finalSubmit->format('H:i:s') >= "00:00:00" && $finalSubmit->format('H:i:s') <= "04:59:59") {
								$displayDate = $finalSubmit->subDay();
							} else {
								$displayDate = $finalSubmit;
							}
							
							$perform_date =  showDate($displayDate);
							$hour=$t->hour;
							$actual_hour=$t->actual_hour;
							
							$reviewUserIds = \DB::table('account_task_user_review')
							->where('task_id', $t->id)
							->where('user_id', $userProfile->user_id)
							->first();
									if($reviewUserIds)
									{
										$reviewUserIds = $reviewUserIds->user_id;
									}
									else
									{
										$reviewUserIds =0;
									}
												
								if($reviewUserIds== $t->user_id)
									{
										$billed = $t->billed;
									}
									else
									{
										// Step 1: Check account_task_user_review
											$review = \DB::table('account_task_user_review')
											->where('task_id', $t->id)
											->where('user_id', $userProfile->user_id)
											->value('billed');
											
											// Step 2: If null, check acc_supporter
											if (is_null($review)) {
												$review = \DB::table('acc_supporter')
													->where('task_id', $t->id)
													->where('user_id', $userProfile->user_id)
													->value('billed');
											}
										
											// Step 3: If still null, use task billed
											$billed = $review ?? $t->billed;
									}
								

								if($billed ==1)
								{
									$billed='Non-Billable';
								}else{
									$billed='Billable';
								}
							$tasksa[] = array(
												'task_id'=>$t->id,	
												'sub_client_name'=>$subclient,
												'client_id'=>$t->client_id,
												'client'=>$t->client_id,
												'task_title'=>$t->title,
												'task_category'=> $taskcategory->name,
												'memo'=>strip_tags($t->description),
												'billed'=>$billed,
												'user_id'=>$t->user_id,
												'employee_name'=>$userProfile->first_name.' '.$userProfile->last_name,
												'employee_code'=>$userProfile->employee_code,
												'final_submit_date'=>$perform_date,
												'task_status'=>$task_status->TaskStatus->name,
												'no_transaction'=>$no_transaction,
											    //'nextrow'=>$nextRow->final_submit_date,
												'hour'=> round($hour, 2),
												'actual_hour'=> round($actual_hour, 2)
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
			$tasksa[]= null;
		 }	
		  $startDate =$search_start_date;   
		  $endDate= $search_date_end;
		  
	
		return view('accountreports.clientTimeEntryReport',compact('rows','tasksa','clients','clients_select','startDate','endDate','client_id'))->render();			
	}


	public function userTrainingTaskSummary(){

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
	        		trans('messages.user'),
					'Spending Hrs.'
        		);

		$data = putCustomHeads($this->form, $data);
		//array_push($data, 'Spending Hrs.');
		$table_data['task-table'] = array(
				'source' => 'user-training-task-summary',
				'title' => 'Task List',
				'id' => 'task_table',
				'data' => $data,
				'form' => 'task-filter-form'
			);


		$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
		$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
		$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
		$users = \App\User::whereIn('id',$users)->get()->pluck('full_name_with_designation','id')->all();
		
   
        $title=\App\TaskList::groupBy('name')->get()->pluck('name','id')->all();

		$selected_user = [];
		$users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'task';
		return view('accountreports.userTrainingTask',compact('table_data','assets','menu','users', 'selected_user','title'));
	}

public function userTrainingTaskSummarylists(Request $request){
			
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
	
		$query = DB::table('view_acc_user_training_task_summary as vt')
		->select('vt.id','vt.title','vt.client_first_name','vt.user_id','vt.client_last_name','vt.client_company_name','vt.subclient_name','vt.status_color','vt.status_name','vt.category_name','vt.no_transaction','vt.period_end_date','vt.receive_date','vt.due_date','vt.complete_date','vt.priority_color','vt.priority_name','vt.billed','vt.assign_task_users','vt.assign_task_user_ids','vt.total_spent_hours','vt.actual_spent_hours')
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

			
			if($request->has('user_id'))
				$query->whereIn('vt.user_id',$request->input('user_id'));
			if($request->has('complete_date_start'))
				$query->whereIn('vt.complete_date',$request->input('complete_date_start'));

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


	public function accCurrentRunningTask(){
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
        $menu = 'report,acc-current_running_task';
        $table_data['acc-current-running-task-table'] = array(
			'source' => 'acc-current-running-task',
			'title' => 'Current Running Task',
			'id' => 'acc-current-running-task-table',
			'form' => 'acc-current-running-task-form',
			'data' => $data
		);
		$assets = ['datatable'];
		return view('accountreports.current_running_task',compact('table_data','menu','assets'));
	}


	public function accCurrentRunningTaskLists(Request $request){

		$designation_id=\App\Profile::where('user_id',\Auth::user()->id)->pluck('designation_id','id')->first();
		if($designation_id ==1 || in_array(\Auth::user()->id, config('config.client_support_user')))
		{
		    $query = getAccessibleUser();
			$query =\App\User::with('profile')->whereHas('profile',function($qry) use($request){
				$qry->whereIn('user_access_type',[1,3]);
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
			
			$tasks= TimeEntries::with('task')->where('is_submited',0)->where('user_id',$user->id)->first();
			
			$profile=\App\Profile::where('user_id',$user->id)->first();
			
			if(count($tasks))
			{
				$submit_date = Carbon::parse($tasks->submit_date);
    			$totalDuration = $currentTime->diffInSeconds($submit_date);
				$hour = $totalDuration / 3600;

				$rows[] = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/task/'.$tasks->task_id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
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

public function accReviewerStatusTask(){
        $data = array(
				   trans('messages.option'),
				   'Task Id',
				   trans('messages.title'),
				   trans('messages.client'),
        		   trans('messages.sub').' '.trans('messages.client'),
				   trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
				   trans('messages.status'),
				   'Department',
				   trans('messages.complete').' '.trans('messages.date'),
				   trans('messages.preparer').' '.trans('messages.user'),
				   'Preparer Time',
				   'Preparer Billable Status',
				   trans('messages.reviewer').' '.trans('messages.user'),
				   'Reviewer Time',
				   'Reviewer Billable Status',
				   'Denied Review / Accepted Review',
        		);	
        $menu = 'report,acc-reviewer-status-task';
        $table_data['acc-reviewer-status-task-table'] = array(
			'source' => 'acc-reviewer-status-task',
			'title' => 'Reviewer Task',
			'id' => 'acc-reviewer-status-task-table',
			'form' => 'acc-reviewer-status-task-task-form',
			'data' => $data
		);
		$assets = ['datatable'];
		return view('accountreports.reviewer_preparer_task',compact('table_data','menu','assets'));
	}


	public function accReviewerStatusTaskLists(Request $request)
		{
			
			$query = DB::table('view_task_review_prepare_time')
				->select('*');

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
						$q->whereIn('preparer_user_id', $subordinate_users)
						  ->orWhereIn('reviewer_user_id', $subordinate_users);
						 
					});
				} else {
					$query->where(function ($q) {
						$q->where('preparer_user_id', \Auth::user()->id)
						  ->orWhere('reviewer_user_id', \Auth::user()->id);
						 
					});
				}	
				$tasks = $query->get();
			$rows = [];

			foreach ($tasks as $task) {
				$rows[] = [
					'<div class="btn-group btn-group-xs">
						<a href="/task/'.$task->task_id.'" class="btn btn-xs btn-default">
							<i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i>
						</a>
					</div>',
					$task->task_id,
					$task->title,
					$task->client_company_name,
					$task->subclient_name,
					$task->category_name,
					$task->status_name,
					$task->preparer_department_name,
					showDate($task->complete_date),
					// Preparer
					$task->preparer_name,
					round($task->preparer_time,2),
					$task->preparer_billable_status,
					// Reviewer
					$task->reviewer_name,
					round($task->reviewer_time,2),
					$task->reviewer_billable_status,
					// Reviewer status
					$task->reviewer_requirement_text
				];
			}

			return response()->json([
				'aaData' => $rows
			]);
		}


public function compareBillUnbillReport(Request $request)
	{
		// team leader dropdown
		$teamleader=\App\TeamUser::groupBy('team_leader_id')->pluck('team_leader_id','id')->all();
	
		$query =\App\User::where('status','active')->with('profile')->whereHas('profile',function($qry) use($teamleader){
			$qry->whereIn('user_id',$teamleader)->whereNotIn('designation_id',[1,37]);
		});
		$teamleaders = $query->get()->pluck('full_name_with_designation','id')->all();
		

		// current week/month/year data
			$users_1=\App\TeamUser::where('team_leader_id',$request->input('team_leader'))->pluck('user_id','id')->all();
			array_push($users_1, $request->input('team_leader'));
		
                $user_lists =\App\User::where('status','active')->with('profile')->whereHas('profile',function($qry) use($users_1){
		                	$qry->whereIn('user_id',$users_1);
		            })->get();
		            
		         
				//current date
			    if($request->has('current_start') && $request->has('current_end'))
				{
					$current_start=$request->input('current_start');
					$current_end=$request->input('current_end');
				}

				if($request->has('current_start') && $request->has('current_end'))
				{
					$current_start = Carbon::createFromFormat('m-d-Y', $current_start)->format('Y-m-d').' 05:00:00'; 	
					$current_end = Carbon::createFromFormat('m-d-Y', $current_end)->addDay()->format('Y-m-d').' 04:59:59';
				}	
				//current end

				//previous date
				if($request->has('previous_start') && $request->has('previous_end'))
				{
					$previous_start=$request->input('previous_start');
					$previous_end=$request->input('previous_end');
				}
	
				if($request->has('previous_start') && $request->has('previous_end'))
				{
					$previous_start = Carbon::createFromFormat('m-d-Y', $previous_start)->format('Y-m-d').' 05:00:00'; 	
					$previous_end = Carbon::createFromFormat('m-d-Y', $previous_end)->addDay()->format('Y-m-d').' 04:59:59';
				}	
				//previous end date

				$current_user_datas=array();
				foreach( $user_lists as $user_list)
				{		
				
					$locations =  \App\Location::where('id',  $user_list->profile->location_id)->first();

				$unbilled = \DB::table('time_entries as te')
								->join('tasks as t', 't.id', '=', 'te.task_id')
								->leftJoin('acc_supporter as s', function ($join) {
									$join->on('s.task_id', '=', 't.id')
										->on('s.user_id', '=', 'te.user_id');
								})
								->leftJoin('account_task_user_review as r', function ($join) {
									$join->on('r.task_id', '=', 't.id')
										->on('r.user_id', '=', 'te.user_id');
								})
								->where('te.user_id', '=', $user_list->profile->user_id)
								->whereBetween('te.final_submit_date', [$current_start, $current_end])
								->where(function ($query) {
									// Priority: Reviewer > Supporter > Task
									$query->whereRaw("
										COALESCE(t.billed,s.billed,r.billed)  = 1
									");
								})
								->sum('te.hour');

	
					$tax_unbilled = \DB::table('tax_time_entries')
									->select('tax_time_entries.*')
									->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
									->where('tax_time_entries.user_id', '=',$user_list->profile->user_id)
									->where('tax_tasks.billed',1)
									->whereBetween('tax_time_entries.final_submit_date',[$current_start,$current_end])
									->sum('hour');

					$unbilled=$unbilled+$tax_unbilled;

					$billed= \DB::table('time_entries as te')
								->join('tasks as t', 't.id', '=', 'te.task_id')
								->leftJoin('acc_supporter as s', function ($join) {
									$join->on('s.task_id', '=', 't.id')
										->on('s.user_id', '=', 'te.user_id');
								})
								->leftJoin('account_task_user_review as r', function ($join) {
									$join->on('r.task_id', '=', 't.id')
										->on('r.user_id', '=', 'te.user_id');
								})
								->where('te.user_id', '=', $user_list->profile->user_id)
								->whereBetween('te.final_submit_date', [$current_start, $current_end])
								->where(function ($query) {
									// Priority: Reviewer > Supporter > Task
									$query->whereRaw("
										COALESCE(t.billed,s.billed,r.billed)  = 2
									");
								})
								->sum('te.hour');

					$tax_billed= \DB::table('tax_time_entries')
									->select('tax_time_entries.*')
									->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
									->where('tax_time_entries.user_id', '=',$user_list->profile->user_id)
									->where('tax_tasks.billed',2)
									->whereBetween('tax_time_entries.final_submit_date',[$current_start,$current_end])
									->sum('hour'); 
					$billed	=$billed + $tax_billed;


			$previous_unbilled = \DB::table('time_entries as te')
						->join('tasks as t', 't.id', '=', 'te.task_id')
						->leftJoin('acc_supporter as s', function ($join) {
							$join->on('s.task_id', '=', 't.id')
								->on('s.user_id', '=', 'te.user_id');
						})
						->leftJoin('account_task_user_review as r', function ($join) {
							$join->on('r.task_id', '=', 't.id')
								->on('r.user_id', '=', 'te.user_id');
						})
						->where('te.user_id', '=', $user_list->profile->user_id)
						->whereBetween('te.final_submit_date', [$previous_start, $previous_end])
						->whereRaw('COALESCE(t.billed,s.billed,r.billed)  = 1')  // 1 = unbilled
						->sum('te.hour');



				$previous_tax_unbilled = \DB::table('tax_time_entries')
								->select('tax_time_entries.*')
								->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
								->where('tax_time_entries.user_id', '=',$user_list->profile->user_id)
								->where('tax_tasks.billed',1)
								->whereBetween('tax_time_entries.final_submit_date',[$previous_start,$previous_end])
								->sum('hour');

				$previous_unbilled=$previous_unbilled+$previous_tax_unbilled;

				$previous_billed= \DB::table('time_entries as te')
								->join('tasks as t', 't.id', '=', 'te.task_id')
								->leftJoin('acc_supporter as s', function ($join) {
									$join->on('s.task_id', '=', 't.id')
										->on('s.user_id', '=', 'te.user_id');
								})
								->leftJoin('account_task_user_review as r', function ($join) {
									$join->on('r.task_id', '=', 't.id')
										->on('r.user_id', '=', 'te.user_id');
								})
								->where('te.user_id', '=', $user_list->profile->user_id)
								->whereBetween('te.final_submit_date', [$previous_start, $previous_end])
								->whereRaw('COALESCE(t.billed,s.billed,r.billed)  = 2')  // 2 = billed
								->sum('te.hour');  	


				$previous_tax_billed= \DB::table('tax_time_entries')
								->select('tax_time_entries.*')
								->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
								->where('tax_time_entries.user_id', '=',$user_list->profile->user_id)
								->where('tax_tasks.billed',2)
								->whereBetween('tax_time_entries.final_submit_date',[$previous_start,$previous_end])
								->sum('hour'); 
				$previous_billed	=$previous_billed + $previous_tax_billed;
					
				
					$current_user_datas[] = array(
						'user_id'=>$user_list->id,
						'emp_name' => $user_list->profile->first_name." ".$user_list->profile->last_name,
						'employee_code'=>$user_list->profile->employee_code,
						'user_status'=> $user_list->status,
						'join_date'=> $user_list->profile->join_date,
						'department'=>$user_list->profile->department_name,
						'locations'=>$locations['name'],
						'unbilled'=>round($unbilled, 2),
						'billed'=>round($billed, 2),
						'prevoius_billed'=>round($previous_billed, 2),
						'prevoius_unbilled'=>round($previous_unbilled, 2),
						);	

				}
					 
			
			
		// end current week/month/year data


		// previous week/month/year data
		

			/*if($request->has('previous_start') && $request->has('previous_end'))
			{
				$previous_start=$request->input('previous_start');
				$previous_end=$request->input('previous_end');
			}

			if($request->has('previous_start') && $request->has('previous_end'))
			{
				$previous_start = Carbon::createFromFormat('m/d/Y', $previous_start)->format('Y-m-d').' 05:00:00'; 	
				$previous_end = Carbon::createFromFormat('m/d/Y', $previous_end)->addDay()->format('Y-m-d').' 04:59:59';
			}	
			$previous_user_datas=array();
			foreach( $user_lists as $user_list)
			{		
			
				$locations =  \App\Location::where('id',  $user_list->location_id)->first();

				$unbilled = \DB::table('time_entries')
								->select('time_entries.*')
								->join('tasks','tasks.id', '=', 'time_entries.task_id' )
								->where('time_entries.user_id', '=',$user_list->user_id)
								->where('tasks.billed',1)
								->whereBetween('time_entries.final_submit_date',[$previous_start,$previous_end])
								->sum('hour');


				$tax_unbilled = \DB::table('tax_time_entries')
								->select('tax_time_entries.*')
								->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
								->where('tax_time_entries.user_id', '=',$user_list->user_id)
								->where('tax_tasks.billed',1)
								->whereBetween('tax_time_entries.final_submit_date',[$previous_start,$previous_end])
								->sum('hour');

				$unbilled=$unbilled+$tax_unbilled;

				$billed= \DB::table('time_entries')
								->select('time_entries.*')
								->join('tasks','tasks.id', '=', 'time_entries.task_id' )
								->where('time_entries.user_id', '=',$user_list->user_id)
								->where('tasks.billed',2)
								->whereBetween('time_entries.final_submit_date',[$previous_start,$previous_end])
								->sum('hour');   	

				$tax_billed= \DB::table('tax_time_entries')
								->select('tax_time_entries.*')
								->join('tax_tasks','tax_tasks.id', '=', 'tax_time_entries.task_id' )
								->where('tax_time_entries.user_id', '=',$user_list->user_id)
								->where('tax_tasks.billed',2)
								->whereBetween('tax_time_entries.final_submit_date',[$previous_start,$previous_end])
								->sum('hour'); 
				$billed	=$billed + $tax_billed;
				
				$previous_user_datas[] = array(
					'user_id'=>$user_list->user_id,
					'emp_name' => $user_list->first_name." ".$user_list->last_name,
					'employee_code'=>$user_list->employee_code,
					'user_status'=> $user_list->user->status,
					'join_date'=> $user_list->join_date,
					'department'=>$user_list->department_name,
					'locations'=>$locations['name'],
					'unbilled'=>round($unbilled, 2),
					'billed'=>round($billed, 2),
					);	
			}
				 
		*/
			
				$select_start_date=$request->input('current_start');
				$select_end_date=$request->input('current_end');
				$previous_start_date=$request->input('previous_start');
				$previous_end_date=$request->input('previous_end');
				$team_leader=$request->input('team_leader'); 
			
	// end current week/month/year data
		return view('accountreports.compareBillUnbillReport',compact('teamleaders','current_user_datas','select_start_date','select_end_date','team_leader','previous_start_date','previous_end_date'))->render();		
	}


	public function clientTimeEntryReportByTask(Request $request)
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
				$query = getAccessibleClient();
	         	$clients_select = $query->get()->pluck('full_name_with_company','id')->all();
		          
				    //$clients_select = \App\CustomClient::whereHas('clientprofile',function($qry){
					//$manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
					//$manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
					//$manager_ids_3 = \App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
					//$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
					//$manager_ids = array_unique(array_merge($manager_ids, $manager_ids_3), SORT_REGULAR);
					//array_push($manager_ids, \Auth::user()->id);
					//$qry->whereIn('manager_id',$manager_ids);
				//})->get()->pluck('full_name_with_company','id')->all();
			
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
	
				fputcsv($output, ['Client Name', 'Employee Code', 'Employee Name', 'Sub Client Name','Project Name','Sub Project Name','No. Of Transactions', 'Submit Date', 'Task Status', 'Hour', 'Actual Hour','Billable/Nonbillable', 'Memo']);
	
	
				$task = \DB::table('view_acc_task_client_time_entries_by_task')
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
						'task_status_name as task_status',
						DB::raw("CONCAT(CONCAT(client_first_name, ' ', client_last_name), ' (', client_company_name,')') AS client_full_name"),
						'total_hour',
						'total_actual_hour',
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
						$t->sub_client_name,
						$t->task_title,
						$t->task_category,
						$t->no_transaction,
						"\t" . date('m-d-Y', strtotime($t->final_submit_date)),
						$t->task_status,
						round($t->total_hour,2),
						round($t->total_actual_hour,2),
						$t->billing_status,
						strip_tags($t->memo)
					]);
				}	
	
				fclose($output);
				exit(); 
				// END CODE FOR CSV DOWNLOAD
			 }else{
				$task = \DB::table('view_acc_task_client_time_entries_by_task')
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
						'task_status_name as task_status',
						DB::raw("CONCAT(CONCAT(client_first_name, ' ', client_last_name), ' (', client_company_name,')') AS client_full_name"),
						'total_hour',
						'total_actual_hour',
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
	
		return view('accountreports.clientTimeEntryReportByTask',compact('rows','tasksa','clients','clients_select','startDate','endDate','client_id'))->render();			
	}
}


