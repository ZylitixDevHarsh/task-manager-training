<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\ControlSheet;

class ControlSheetController extends Controller
{
    public function export()
    {
		$currentYear = Carbon::now()->year;

		// First date of the year
		$firstDateOfYear = Carbon::create($currentYear, 1, 1)->startOfYear();

		// Last date of the year
		$lastDateOfYear = Carbon::create($currentYear, 12, 31)->endOfYear();

		$start_date= $firstDateOfYear->toDateString(); // e.g., 2025-01-01
		$end_date= $lastDateOfYear->toDateString();   // e.g., 2025-12-31


        $tasks = \App\ControlSheet::whereNotNull('task_id')
            ->where('service_type_id', 4)
            ->whereNotIn('client_id', config('config.unison_tax_practice_client_id'))
            ->whereNotIn('sub_client_name', config('config.unison_tax_practice_subclient_name'))
            ->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
            ->orderBy('task_id', 'desc')
			->whereBetween('receive_date',[$start_date,$end_date])
            ->get();   
        
        $data = [];

        foreach ($tasks as $task) {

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


		

			$maxDate = \DB::table('tax_time_entries')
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
				$maxDate_tat1 = \DB::table('tax_time_entries')
				->where('task_id', $task->task_id) // Assuming $taskId holds the task's ID
				->where('task_status', '!=', 'On Hold')
				->where('status_cycle', 1)
				->max('final_submit_date');
			}

			
			

			$minDate_tat1 = \DB::table('tax_time_entries')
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
				$maxDate_tat2 = \DB::table('tax_time_entries')
					->where('task_id', $task->task_id) // Assuming $taskId holds the task's ID
					->where('task_status', '!=', 'On Hold')
					->where('status_cycle', 2)
					->max('final_submit_date');
			}	
			$minDate_tat2 = \DB::table('tax_time_entries')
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

            $data[] = [
                'task_id'               => $task->task_id,
                'task_status_name'      => $task->task_status_name,
                'status_cycle'        => $status_cycle,
                'firm_name'            => $task->firm_name,
                'client_name'          => $task->client_first_name.' '.$task->client_last_name,
                'territory_head'=>$task->territory_head,
                'manager'=>$task->manager,
				'sub_client_name'=>$task->sub_client_name,
                'description'=>strip_tags($task->description),
                'task_category_name'=>$task->task_category_name,
                'taskYear'=>$task->taskYear,
				'committed_returns'=>$task->committed_returns,
                'receive_date'=>showDate($task->receive_date),
                'due_date'=>showDate($task->due_date),
                'user_documenter'=>$task->user_documenter,
                'documenter_date'=>showDate($task->documenter_date),
                'document_time'=>round($task->document_time,2),
                'user_preparer'=>$task->user_preparer,
                'preparer_date'=>  showDate($task->preparer_date),
                'preparer_time'=>round($task->preparer_time,2),
                'review_user'=>$task->review_user,
                'reviewer_date'=>showDate($task->reviewer_date),
                'reviewer_time'=>round($task->reviewer_time,2),
                'complete_date'=>showDate($task->complete_date),
                'update_received_date1'=>showDate($task->update_received_date1),
                'preparer_date1'=>showDate($task->preparer_date1),
                'preparer_time1'=>round($task->preparer_time1,2),
                'reviewer_date1'=>showDate($task->reviewer_date1),
                'reviewer_time1'=>round($task->reviewer_time1,2),
                'reviewer_date1'=>showDate($task->reviewer_date1),
                'update_received_date2'=>showDate($task->update_received_date2),
                'update_received_date2'=>showDate($task->update_received_date2),
                'preparer_time2'=>round($task->preparer_time2,2),
                'reviewer_date2'=>showDate($task->reviewer_date2),
                'reviewer_time2'=>round($task->reviewer_time2,2),
                'preparer_date2'=>showDate($task->preparer_date2),
                'tat'=>$tat,
                'tat1'=>$tat1,
                'tat2'=>$tat2,
                 '',
                'total_time'=>round($task->total_time,2),
				'supporter_total_time'=>round($task->supporter_total_time,2),
				'task_charge'=>$task_charge,
				'task_due_date_reason'=>$task->due_reason
            ];
        }

        return response()->json([
            'success' => true,
            'count'   => count($data),
            'data'    => $data
        ]);
    }
}
?>