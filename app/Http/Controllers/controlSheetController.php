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
use DB;


Class controlSheetController  extends Controller{
    use BasicController;

    protected $form = 'tax-task-form1';

	public function index(){
        $data = array(
	        'Task Id.',
			'Status',
			'Status Cycle',
			'Firm Name',
			'CPA Name',
			'Manager ',
			'Point of Contact ',
			'Sub Client Name',
			'Comments',
			'Return Type',
			'Tax Year',
			'Committed Returns',
			'Received Date',
			 'Due Date',
			//<!--<th>Revised Date</th>-->
			'Documenter ',
			'Documentation Date',
			'Documentation Time',
			'Preparer',
			'Preparation Date',
			'Preparation Time',
			'Reviewer',
			'Review Date',
			'Review Time',
			'Sent to client',
			'1st Update Received Date',
			'1st Update Preparation Date',
			'1st Update Preparation Time',
			'1st Update Review Date',
			'1st Update Review Time',
			'1st Update Sent to Client Date',
			'2nd Update Received Date',
			'2nd Update Preparation Date',
			'2nd Update Preparation Time',
			'2nd Update Review Date',
			'2nd Update Review Time',
			'2nd Update Sent to Client Date',
			'TAT',
			'TAT-1',
			'TAT-2',
			'Last follow up date for ON HOLD returns', 
		//	<!--<th>Preparation Time</th>
		//	'Review Time</th> -->
			'Total Time (W/O Supporter)',
			'Total Time (W/ Supporter)',
			'Charge',
			'Task Due Reason'
		);

		$data = putCustomHeads($this->form, $data);
		//array_push($data, 'Spending Hrs.');
		$table_data['tax-task-table'] = array(
				'source' => 'control-sheet/list',
				'title' => 'Tax Task List',
				'id' => 'tax-task-table',
				'data' => $data,
				'form' => 'task-filter-form',
			);
		$menu = 'control-sheet';	
		$assets = ['datatable'];
        
		$year =\App\ControlSheet::select(DB::raw('YEAR(receive_date) as year'))
   		 ->groupBy(DB::raw('YEAR(receive_date)'))
		 ->orderBy(DB::raw('YEAR(receive_date)'), 'desc')
    	 ->get()->pluck('year')->all();
		
		$task_statuses = \App\TaxTaskStatus::all()->pluck('name','id')->all();	

		$query = \App\User::with('profile')->whereHas('profile',function($qry){
            $qry->whereIn('designation_id',config('config.manager_designation_ids'));
            $qry->whereIn('user_access_type',['2','3']);
		
        });
   
        $managers = $query->get()->pluck('full_name_with_designation','id')->all();

		$users_query = \App\User::with('profile')->whereHas('profile',function($qry){
			$qry->where('designation_id','!=',1);
            $qry->whereIn('user_access_type',['2','3']);
		
        });  
        $poc = $users_query->get()->pluck('full_name_with_designation','id')->all();

	//	$tasks = \App\ControlSheet::get();
	    return view('taxreports.controlsheet',compact('table_data','menu','assets','year','task_statuses','managers','poc'))->render();	
	}

	public function lists(Request $request){
	
	
		$columns = array( 
			0 =>'task_id',
			1=>'task_status_name',
			2 =>'firm_name', 
			3=>'status_cycle',
			4 => 'client_first_name'.' '.'client_last_name',
			5=> 'manager',
			6=>'territory_head', 
			7=> 'sub_client_name',
			8=>'description',
			9=>'task_category_name',
			10=>'taskYear',
			11=>'committed_returns',
			12=>'receive_date',
			13=>'due_date',
			14=>'user_documenter',
			15=>'documenter_date',
			16=>'document_time',
			17=>'user_preparer',
			18=>'preparer_date',
			19=>'preparer_time',
			20=>'review_user',
			21=>'reviewer_date',
			22=>'reviewer_time',
			23=>'complete_date',
			24=>'update_received_date1',
			25=>'preparer_date1',
			26=>'preparer_time1',
			27=>'reviewer_date1',
			28=>'reviewer_time1',
			29=>'reviewer_date1',
			30=>'update_received_date2',
			31=>'update_received_date2',
			32=>'preparer_time2',
			33=>'reviewer_date2',
			34=>'reviewer_time2',
			35=>'preparer_date2',
			36=>'tat',
			37=>'tat1',
			38=>'tat2',
			39=>'total_time',
			40=>'supporter_total_time',
			41=>'chargeFilter',
			42=>'due_reason'

		);
		$taskArray = [0,1,2,3,4,5,6,7,8,9,10,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42];
		$taskArrayClient = [1,2];
		$orderColumns=$request->input('order.0.column');
		$orderDir=$request->input('order.0.dir');
		$searchValue=$request->input('search.value');
		$FirmNameFilter=$request->input('FirmNameFilter');
		$CPANameFilter=$request->input('CPANameFilter');
		$ManagerFilter=$request->input('ManagerFilter');
		$PointofContactFilter=$request->input('PointofContactFilter');
		$SRNoFilter=$request->input('SRNoFilter');
		$SubClientNameFilter=$request->input('SubClientNameFilter');
		$CommentsFilter=$request->input('CommentsFilter');
		$ReturnTypeFilter=$request->input('ReturnTypeFilter');
		$TaxYearFilter=$request->input('TaxYearFilter');
		$CommittedReturnsFilter=$request->input('CommittedReturnsFilter');
		$ReceivedDateFilter=$request->input('ReceivedDateFilter');
		$DueDateFilter=$request->input('DueDateFilter');
		$StatusFilter=$request->input('StatusFilter');
		$DocumenterFilter=$request->input('DocumenterFilter');

		$DocumentationDateFilter=$request->input('DocumentationDateFilter');
		$DocumentationTimeFilter=$request->input('DocumentationTimeFilter');
		$Preparer1Filter=$request->input('Preparer1Filter');
		$Preparer1DateFilter=$request->input('Preparer1DateFilter');
		$Preparer1TimeFilter=$request->input('Preparer1TimeFilter');
		
		$ReviewerFilter=$request->input('ReviewerFilter');
		$ReviewDateFilter=$request->input('ReviewDateFilter');
		$ReviewTimeFilter=$request->input('ReviewTimeFilter');

		$SenttoclientFilter=$request->input('SenttoclientFilter');
		$StatusCycleFilter=$request->input('StatusCycleFilter');
		$Sentto1stUpdateReceivedDateFilter=$request->input('Sentto1stUpdateReceivedDateFilter');
		$Sentto1stUpdatePreparationDateFilter=$request->input('Sentto1stUpdatePreparationDateFilter');
		$Sentto1stUpdatePreparationTimeFilter=$request->input('Sentto1stUpdatePreparationTimeFilter');
	
		$stUpdateReviewDateFilter1=$request->input('1stUpdateReviewDateFilter');
		$stUpdateReviewTimeFilter1=$request->input('1stUpdateReviewTimeFilter');

		$stUpdateSenttoClientDateFilter1=$request->input('1stUpdateSenttoClientDateFilter');
		$UpdateReceivedDateFilter2=$request->input('2ndUpdateReceivedDateFilter');
		$UpdatePreparationDateFilter2=$request->input('2ndUpdatePreparationDateFilter');
		$UpdatePreparationTimeFilter2=$request->input('2ndUpdatePreparationTimeFilter');

		$UpdateReviewDateFilter2=$request->input('2ndUpdateReviewDateFilter');
		$UpdateReviewTimeFilter2=$request->input('2ndUpdateReviewTimeFilter');
		$UpdateSenttoClientDateFilter2=$request->input('2ndUpdateSenttoClientDateFilter');

		$TATFilter=$request->input('TATFilter');
		$TAT1Filter=$request->input('TAT-1Filter');
		$TAT2Filter=$request->input('TAT-2Filter');

		$LastfollowupdateforONHOLDreturnsFilter=$request->input('LastfollowupdateforONHOLDreturnsFilter');
		$TotalTimeFilter=$request->input('TotalTimeFilter');
		$TotalSupporterTimeFilter=$request->input('TotalSupporterTimeFilter');
		$chargeFilter=$request->input('chargeFilter');
		$dueReasonFilter=$request->input('dueReasonFilter');
		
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
	// Fetching allowed tasks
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
		
	    $queryTask = \App\ControlSheet::whereNotNull('task_id')->where('service_type_id',4)
		                                ->whereBetween('receive_date',[$start_date,$end_date])
										->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))
										->whereNotIn('sub_client_name',config('config.unison_tax_practice_subclient_name'))
										->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'));
						
		if($request->input('task_status_id') !='')
		{
			$queryTask->whereIn('task_status_id',$request->input('task_status_id'));
		}
		if($request->input('manager_id') !='')
		{
			$queryTask->whereIn('territory_head_id',$request->input('manager_id'));
		}
		if($request->input('territory_head_id') !='')
		{
			$queryTask->whereIn('manager_id',$request->input('territory_head_id'));
		}
		if($searchValue != '')
		{
		    $queryTask =  $queryTask->Where('firm_name','like', '%'.$searchValue.'%');
		}
		if($FirmNameFilter != '')
		{
			$queryTask =  $queryTask->Where('firm_name','like', '%'.$FirmNameFilter.'%');		
		}
		if($CPANameFilter != '')
		{
			$queryTask =  $queryTask->Where('client_first_name','like', '%'.$CPANameFilter.'%');
		}
		if($PointofContactFilter != '')
		{
			$queryTask =  $queryTask->Where('manager','like', '%'.$PointofContactFilter.'%');
		}
		if($ManagerFilter != '')
		{
			$queryTask =  $queryTask->Where('territory_head','like', '%'.$ManagerFilter.'%');
		}
		if($SRNoFilter != '')
		{
			$queryTask =  $queryTask->Where('task_id','like', '%'.$SRNoFilter.'%');
		}
		if($SubClientNameFilter != '')
		{
			$queryTask =  $queryTask->Where('sub_client_name','like', '%'.$SubClientNameFilter.'%');
		}
		if($CommentsFilter != '')
		{
			$queryTask =  $queryTask->Where('description','like', '%'.$CommentsFilter.'%');
		}
		if($ReturnTypeFilter != '')
		{
			$queryTask =  $queryTask->Where('task_category_name','like', '%'.$ReturnTypeFilter.'%');
		}
		if($TaxYearFilter != '')
		{
			$queryTask =  $queryTask->Where('taskYear','like', '%'.$TaxYearFilter.'%');
		}
		if($CommittedReturnsFilter != '')
		{
			$queryTask =  $queryTask->Where('committed_returns','like', '%'.$CommittedReturnsFilter.'%');
		}
		if($ReceivedDateFilter != '')
		{
			$queryTask =  $queryTask->Where('receive_date','like', '%'.$ReceivedDateFilter.'%');
		}
		if($DueDateFilter != '')
		{
			$queryTask =  $queryTask->Where('due_date','like', '%'.$DueDateFilter.'%');		
		}
		if($StatusFilter != '')
		{
			$queryTask =  $queryTask->Where('task_status_name','like', '%'.$StatusFilter.'%');
		}
		if($DocumenterFilter != '')
		{
			$queryTask =  $queryTask->Where('user_documenter','like', '%'.$StatusFilter.'%');
		}
		if($DocumentationDateFilter != '')
		{
			$queryTask =  $queryTask->Where('documenter_date','like', '%'.$DocumentationDateFilter.'%');
		}
		if($DocumentationTimeFilter != '')
		{
			$queryTask =  $queryTask->Where('document_time','like', '%'.$DocumentationTimeFilter.'%');
		}
		if($Preparer1Filter != '')
		{
			$queryTask =  $queryTask->Where('preparer_time1','like', '%'.$Preparer1Filter.'%');
		}
		if($Preparer1DateFilter != '')
		{
			$queryTask =  $queryTask->Where('preparer_date1','like', '%'.$Preparer1DateFilter.'%');
		}
		if($Preparer1TimeFilter != '')
		{
			$queryTask =  $queryTask->Where('preparer_time1','like', '%'.$Preparer1TimeFilter.'%');
		}
		if($ReviewerFilter != '')
		{
			$queryTask =  $queryTask->Where('reviewer_time','like', '%'.$ReviewerFilter.'%');
		}
		if($ReviewDateFilter != '')
		{
			$queryTask =  $queryTask->Where('reviewer_date','like', '%'.$ReviewDateFilter.'%');
		}
		if($ReviewTimeFilter != '')
		{
			$queryTask =  $queryTask->Where('reviewer_time','like', '%'.$ReviewTimeFilter.'%');
		}
		if($SenttoclientFilter != '')
		{
			$queryTask =  $queryTask->Where('complete_date','like', '%'.$SenttoclientFilter.'%');
		}
		
		if($StatusCycleFilter =='Normal' && $StatusCycleFilter !='')
		{
			$StatusCycleFilter=0;
			
		}
		elseif($StatusCycleFilter =='Update1' && $StatusCycleFilter !='')
		{
			$StatusCycleFilter=1;
			
		}
		elseif($StatusCycleFilter =='Update2' && $StatusCycleFilter !='')
		{
			$StatusCycleFilter=2;
		
		}
		elseif($StatusCycleFilter =='normal' && $StatusCycleFilter !='')
		{
			$StatusCycleFilter=0;
		
		}
		elseif($StatusCycleFilter =='Update 1' && $StatusCycleFilter !='')
		{
			$StatusCycleFilter=1;
		
		}
		elseif($StatusCycleFilter =='Update 2' && $StatusCycleFilter !='')
		{
			$StatusCycleFilter=2;
		
		}
		
		if(!empty($StatusCycleFilter) && $StatusCycleFilter !="")
		{
			
			$queryTask =  $queryTask->Where('status_cycle','=', $StatusCycleFilter);
			
		}
		
		if($Sentto1stUpdateReceivedDateFilter != '')
		{
			$queryTask =  $queryTask->Where('update_received_date1','like', '%'.$Sentto1stUpdateReceivedDateFilter.'%');	
		}
		if($Sentto1stUpdatePreparationDateFilter != '')
		{
			$queryTask =  $queryTask->Where('preparer_date1','like', '%'.$Sentto1stUpdatePreparationDateFilter.'%');
		}
		if($Sentto1stUpdatePreparationTimeFilter != '')
		{
			$queryTask =  $queryTask->Where('preparer_time1','like', '%'.$Sentto1stUpdatePreparationTimeFilter.'%');
		}
		if($stUpdateReviewDateFilter1 != '')
		{
			$queryTask =  $queryTask->Where('reviewer_date1','like', '%'.$stUpdateReviewDateFilter1.'%');	
		}
		if($stUpdateReviewTimeFilter1 != '')
		{
			$queryTask =  $queryTask->Where('reviewer_time1','like', '%'.$stUpdateReviewTimeFilter1.'%');
		}
		if($stUpdateSenttoClientDateFilter1 != '')
		{
			$queryTask =  $queryTask->Where('reviewer_date1','like', '%'.$stUpdateSenttoClientDateFilter1.'%');
		}
		if($UpdateReceivedDateFilter2 != '')
		{
			$queryTask =  $queryTask->Where('update_received_date2','like', '%'.$UpdateReceivedDateFilter2.'%');
		}
		if($UpdatePreparationDateFilter2 != '')
		{
			$queryTask =  $queryTask->Where('preparer_date2','like', '%'.$UpdatePreparationDateFilter2.'%');
		}
		if($UpdatePreparationTimeFilter2 != '')
		{
			$queryTask =  $queryTask->Where('preparer_time2','like', '%'.$UpdatePreparationTimeFilter2.'%');
		}
		if($UpdateReviewDateFilter2 != '')
		{
			$queryTask =  $queryTask->Where('reviewer_date2','like', '%'.$UpdateReviewDateFilter2.'%');
		}
		if($UpdateReviewTimeFilter2 != '')
		{
			$queryTask =  $queryTask->Where('reviewer_time2','like', '%'.$UpdateReviewTimeFilter2.'%');
		}
		if($UpdateSenttoClientDateFilter2 != '')
		{
			$queryTask =  $queryTask->Where('preparer_date2','like', '%'.$UpdateSenttoClientDateFilter2.'%');
		}
		if($TATFilter != '')
		{
			$queryTask =  $queryTask->Where('tat','like', '%'.$TATFilter.'%');
		}
		if($TAT1Filter != '')
		{
			$queryTask =  $queryTask->Where('tat1','like', '%'.$TAT1Filter.'%');
		}
		if($TAT2Filter != '')
		{
			$queryTask =  $queryTask->Where('tat2','like', '%'.$TAT2Filter.'%');
		}
		if($LastfollowupdateforONHOLDreturnsFilter != '')
		{
			$queryTask =  $queryTask->Where('preparer_date2','like', '%'.$LastfollowupdateforONHOLDreturnsFilter.'%');
		}
		if($TotalTimeFilter != '')
		{
			$queryTask =  $queryTask->Where('total_time','like', '%'.$TotalTimeFilter.'%');
		}
		if($TotalSupporterTimeFilter != '')
		{
			$queryTask =  $queryTask->Where('supporter_total_time','like', '%'.$TotalSupporterTimeFilter.'%');
		}
		if($chargeFilter != '')
		{
			$queryTask =  $queryTask->Where('charge','like', '%'.$TotalTimeFilter.'%');
		}
		if($dueReasonFilter != '')
		{
			$queryTask =  $queryTask->Where('due_reason','like', '%'.$dueReasonFilter.'%');
		}
		
		
		
		$totalRecords=\App\ControlSheet::whereNotNull('task_id')->whereNotIn('client_id',config('config.unison_tax_practice_client_id'))->where('service_type_id',4)->whereNotIn('sub_client_name',config('config.unison_tax_practice_subclient_name'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->count();
		$totalRecords =$queryTask->count(); 

		// Apply sorting if needed
		if ($orderColumns !== null && $orderDir !== null) {
			$queryTask = $queryTask->orderBy($columns[$orderColumns], $orderDir);
		}

		if($orderLength!= '-1'){
			$tasks = $queryTask->offset($start)->limit($orderLength)->get();
		}else{
			$tasks = $queryTask->get();
		}
	
	
		$col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();
		foreach($tasks as $task){
			if($task->status_cycle ==0)
			{
				$status_cycle='Normal';
			}
			elseif($task->status_cycle ==1)
			{
				$status_cycle='Update 1';
			}
			elseif($task->status_cycle ==2)
			{
				$status_cycle='Update 2';
			}


		

			$maxDate = DB::table('tax_time_entries')
			->where('task_id', $task->task_id) // Assuming $taskId holds the task's ID
			->where('task_status', '!=', 'On Hold')
			->where('status_cycle', 0)
			->max('final_submit_date');
			$due_date=$task->due_date;

			$maxDate = Carbon::parse($maxDate);
			$due_date = Carbon::parse($due_date);
	  
			$tat_weekend_days = $maxDate->diffInDaysFiltered(function (Carbon $date){
				return !$date->isWeekday();
			}, $due_date);
		 
			
			if($task->completed_date=='')
			{
				$maxDate_tat1 =Carbon::today();
			}
			else
			{
				$maxDate_tat1 = DB::table('tax_time_entries')
				->where('task_id', $task->task_id) // Assuming $taskId holds the task's ID
				->where('task_status', '!=', 'On Hold')
				->where('status_cycle', 1)
				->max('final_submit_date');
			}

			
			

			$minDate_tat1 = DB::table('tax_time_entries')
				->where('task_id', $task->task_id) // Assuming $taskId holds the task's ID
				->where('task_status', '!=', 'On Hold')
				->where('status_cycle', 1)
				->min('final_submit_date');	

			$maxDate_tat1 = Carbon::parse($maxDate_tat1);
			$minDate_tat1 = Carbon::parse($minDate_tat1);
		  
			$tat1_weekend_days = $maxDate_tat1->diffInDaysFiltered(function (Carbon $date){
					return !$date->isWeekday();
				}, $minDate_tat1);

			
			if($task->completed_date=='')
			{
				$maxDate_tat2 =Carbon::today();
			}
			else
			{		
				$maxDate_tat2 = DB::table('tax_time_entries')
					->where('task_id', $task->task_id) // Assuming $taskId holds the task's ID
					->where('task_status', '!=', 'On Hold')
					->where('status_cycle', 2)
					->max('final_submit_date');
			}	
			$minDate_tat2 = DB::table('tax_time_entries')
				->where('task_id', $task->task_id) // Assuming $taskId holds the task's ID
				->where('task_status', '!=', 'On Hold')
				->where('status_cycle', 2)
				->min('final_submit_date');	

			$maxDate_tat2 = Carbon::parse($maxDate_tat2);
			$minDate_tat2 = Carbon::parse($minDate_tat2);
		  
			$tat2_weekend_days = $maxDate_tat2->diffInDaysFiltered(function (Carbon $date){
					return !$date->isWeekday();
				}, $minDate_tat2);	

			

			if(($task->tat)-$tat_weekend_days> 0)
			{
				$tat=($task->tat)-$tat_weekend_days;
			}else
			{
				$tat=0;
			}

			if(($task->tat1)-$tat1_weekend_days > 0)
			{
				$tat1=($task->tat1)-$tat1_weekend_days;
			}else
			{
				$tat1=0;
			}
			if(($task->tat2)-$tat2_weekend_days > 0)
			{
				$tat2=($task->tat2)-$tat2_weekend_days;
			}else
			{
				$tat2=0;
			}


			$task_charge = '';
			if ($task->charge >= 0 && $task->charge <= 100) {
				if($task->charge ==0)
				{
					$task_charge = 'Trial Job';
				}
				else
				{
					$task_charge = 'Charge '. $task->charge;
				}	
			} else {
				$task_charge = '';
			}

			$row = array(
				'<a href="/taxtask/'.$task->task_id.'" target="_blank">'.$task->task_id.' </a>',
				$task->task_status_name,
				$status_cycle,
                $task->firm_name,
                $task->client_first_name.' '.$task->client_last_name,
				$task->territory_head,
                $task->manager,
				$task->sub_client_name,
                strip_tags($task->description),
                $task->task_category_name,
                $task->taskYear,
				$task->committed_returns,
                showDate($task->receive_date),
                showDate($task->due_date),
                $task->user_documenter,
                showDate($task->documenter_date),
                round($task->document_time,2),
                $task->user_preparer,
                showDate($task->preparer_date),
                round($task->preparer_time,2),
                $task->review_user,
                showDate($task->reviewer_date),
                round($task->reviewer_time,2),
                showDate($task->complete_date),
				
                showDate($task->update_received_date1),
                showDate($task->preparer_date1),
                round($task->preparer_time1,2),
                showDate($task->reviewer_date1),
                round($task->reviewer_time1,2),
                showDate($task->reviewer_date1),
                showDate($task->update_received_date2),
                showDate($task->update_received_date2),
                round($task->preparer_time2,2),
                showDate($task->reviewer_date2),
                round($task->reviewer_time2,2),
                showDate($task->preparer_date2),
                $tat,
                $tat1,
                $tat2,
                '',
                round($task->total_time,2),
				round($task->supporter_total_time,2),
				$task_charge,
				$task->due_reason,
			);
			$id = $task->task_id;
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
    
}