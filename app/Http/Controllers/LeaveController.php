<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\LeaveRequest;
use App\Task;
use App\TaxTask;
use App\SupportTask;
use App\TaskStatus;
use App\TimeEntries;
use App\TimeEntriesTransactions;
use App\TaxTimeEntries;
use App\TaxTimeEntriesTransactions;
use App\SupportTimeEntries;
use App\SupportTimeEntriesTransactions;
use Entrust;
use Validator;
use Carbon\Carbon;
use DOMDoument;

class LeaveController extends Controller
{
    use BasicController;
    protected $form = 'leave-form';

    
    public function index(){
        
        $user_access_type = \App\Profile::where('user_id',\Auth::user()->id)->get()->pluck('user_access_type','id')->first();
        
        if($user_access_type==1 || $user_access_type==3 || $user_access_type==4 || $user_access_type==5)
        { 
            $data = array(
                trans('messages.option'),
                trans('messages.user'),
                trans('messages.title'),
                trans('messages.leave').' '.trans('messages.date'),
                trans('messages.leave').' Type',
                trans('messages.description'),
                trans('messages.billed_status'),
            );
        }   
        elseif($user_access_type==2)
        {
            $data = array(
                trans('messages.option'),
                trans('messages.user'),
                trans('messages.leave').' '.trans('messages.date'),
                trans('messages.leave').' Type',
                trans('messages.description'),
                trans('messages.billed_status'),
            );
        }
       $title=\App\TaskList::whereIn('name', ['Holiday','Leave'])->get()->pluck('name')->all();
	   
	   $users_ids=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id')->all();
       $users_ids_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_ids)->pluck('user_id')->all();
       $users_ids_3=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_ids_2)->pluck('user_id')->all();
       $users_ids = array_unique(array_merge($users_ids, $users_ids_2,$users_ids_3), SORT_REGULAR);
       array_push($users_ids, \Auth::user()->id); 
       $users = \App\User::whereIn('id',$users_ids)->where('status','active')->get()->pluck('full_name_with_designation','id')->all();

        $table_data['leave-table'] = array(
            'source' => 'leave',
            'title' => 'Leave List',
            'id' => 'leave_table',
            'data' => $data,
            'form' => 'leave-filter-form'
        );
        $assets = ['datatable','summernote','tags','slider'];
        
		$menu = 'leave';
        return view('leave.index',compact('table_data','assets','menu','title','users','user_access_type'));
    }
    public function lists(Request $request){
        
       $users_ids=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id')->all();
       $users_ids_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_ids)->pluck('user_id')->all();
       $users_ids_3=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users_ids_2)->pluck('user_id')->all();
       $users_ids = array_unique(array_merge($users_ids, $users_ids_2,$users_ids_3), SORT_REGULAR);
       array_push($users_ids, \Auth::user()->id);
	
	    if(\Auth::user()->id == 1){ 
	        $user_department = \App\Profile::where('user_id',\Auth::user()->id)->get()->pluck('user_access_type','id')->first(); 

	        $tasks = \App\Task::where('task_category_id',14)->where('task_status_id',3)->where(function ($query) {
                            $query->where('title','Leave')->orWhere('title', 'Holiday'); })->get();
                            
            $taxtasks = \App\TaxTask::whereIn('title', ['Holiday','Leave'])->where('task_category_id',28)->where('task_status_id',8)->where(function ($query) {
                     })->get();
	    }else{
    	    $user_department = \App\Profile::where('user_id',\Auth::user()->id)->get()->pluck('user_access_type','id')->first(); 
            if($user_department==1 || $user_department==3 )
            {
        		$tasks = \App\Task::whereIn('user_id',$users_ids)->where('task_category_id',14)->where('task_status_id',3)->where(function ($query) {
                            $query->where('title','Leave')->orWhere('title', 'Holiday'); })->get();
            }
            elseif($user_department==2)
            {
                $tasks = \App\TaxTask::whereIn('title', ['Holiday','Leave'])->whereIn('user_id',$users_ids)->where('task_category_id',28)->where('task_status_id',8)->where(function ($query) {
                     })->get();
            }  
            elseif($user_department==4 || $user_department==5)
            {

                $tasks = \App\SupportTask::whereIn('title', ['Holiday','Leave'])->whereIn('user_id',$users_ids)->where(function ($query) {

                     })->get();

            }  
	    }
        $col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();
        foreach($tasks as $task){
			
            $username = \DB::table("profiles")
					->select('first_name','last_name','user_id','user_access_type')
					->where('user_id', $task->user_id)
					->first();
           
            $user_list= $username->first_name.' '.$username->last_name;
            $leave_type= '';
            $billedstatus = trans('messages.unbilled'); 
            if($task->billed==2) $billedstatus = trans('messages.billed');
           
            if($username->user_access_type==1 || $username->user_access_type==3 )
            {
            
              
                $spendarray = \DB::table("time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_id', $task->id)
					->groupBy(\DB::raw("task_id"))
					->first();
            
    			$spendHrs = round(isset($spendarray->hours) ? $spendarray->hours : 0, 2);
                if($spendHrs==8 || $spendHrs==8.00){ $leave_type='Full-Day';}else{$leave_type='Half-Day';}
               
                $row = array(
                    '<div class="btn-group btn-group-xs">'.delete_form(['leave.destroy',$task->id]) .'</div>',
                    $user_list,
                    $task->title,
                    showDate($task->period_end_date),
                    $leave_type,
                    $task->description,
                    $billedstatus,
                    );
            }
            elseif($username->user_access_type==4 || $username->user_access_type==5)
            {

                $spendarray = \DB::table("support_time_entries")
                              ->select(\DB::raw("SUM(hour) as hours"))
                              ->where('task_id', $task->id)
                              ->groupBy(\DB::raw("task_id"))
					          ->first();

    			$spendHrs = round(isset($spendarray->hours) ? $spendarray->hours : 0, 2);

                if($spendHrs==8 || $spendHrs==8.00){ $leave_type='Full-Day';}else{$leave_type='Half-Day';}
                $row = array(
                             '<a class="btn-group btn-group-xs" href="leave/support/' . $task->id . '"><i class="fa fa-trash-o" style="font-size:20px;color:red"></i></a>',
                             $user_list,
                             $task->title,
                             showDate($task->start_date),
                             $leave_type,
                             $task->description,
                             $billedstatus,
                            );
            }
            elseif($username->user_access_type==2)
            {
                $spendarray = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_id', $task->id)
					->groupBy(\DB::raw("task_id"))
					->first();
            
    			$spendHrs = round(isset($spendarray->hours) ? $spendarray->hours : 0, 2);
                if($spendHrs==8 || $spendHrs==8.00){ $leave_type='Full-Day';}else{$leave_type='Half-Day';}
                
                $row = array(
                    '<div class="btn-group btn-group-xs">'.delete_form(['taxleave.destroy',$task->id]) .'</div>',
                    $user_list,
                    $task->title,
                    showDate($task->complete_date),
                    $leave_type,
                    $task->description,
                    $billedstatus,
                    );
            }    
			$id = $task->id;
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
			$rows[] = $row;
        }
        //// FOR SUPERADMIN, ADD TaxTable Record . Code START
        if(\Auth::user()->id == 1){ 
            foreach($taxtasks as $task){
                $username = \DB::table("profiles")
					->select('first_name','last_name')
					->where('user_id', $task->user_id)
					->first();

                $user_list= $username->first_name.' '.$username->last_name;
                $leave_type= '';
                $billedstatus = trans('messages.unbilled'); 
                if($task->billed==2) $billedstatus = trans('messages.billed');
                
                $spendarray = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_id', $task->id)
					->groupBy(\DB::raw("task_id"))
					->first();
            
    			$spendHrs = round(isset($spendarray->hours) ? $spendarray->hours : 0, 2);
                if($spendHrs==8 || $spendHrs==8.00){ $leave_type='Full-Day';}else{$leave_type='Half-Day';}
                
                $row = array(
                    '<div class="btn-group btn-group-xs">'.delete_form(['taxleave.destroy',$task->id]) .'</div>',
                    $user_list,
                    $task->title,
                    showDate($task->complete_date),
                    $leave_type,
                    $task->description,
                    $billedstatus,
                    );
                    
                $id = $task->id;
    			foreach($col_ids as $col_id)
    				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
    
    			$rows[] = $row;    
            }
        }
        //// CODE END
        
        $list['aaData'] = $rows;
        return json_encode($list);
	}

    public function store(LeaveRequest $request, Task $task, TaxTask $taxtask, SupportTask $supporttask){
        $validation = validateCustomField($this->form,$request);
        
        if($validation->fails()){
            if($request->has('ajax_submit')){
                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }
        // task data save 
        $data = $request->all();
        
        $user_departments=\App\Profile::where('user_id',$request->input('user_id'))->first();
        
        $user_department=$user_departments->user_access_type; 
        
        if($user_department==3 || $user_department==1)
        {
                $leaveStart = Carbon::parse(convertDate($request->input('start_leave_date')));
                $leaveEnd = Carbon::parse(convertDate($request->input('end_leave_date')));
                $userId = $request->input('user_id');
                $hours = $request->input('leave_type'); // full-day or half-day
                $title = isset($data['title']) ? $data['title'] : '';
                $description = isset($data['description']) ? $data['description'] : '';

                for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
                    if ($date->isWeekend()) {
                        // Skip Saturday (6) and Sunday (7)
                        continue;
                    }
                
                    $formattedDate = $date->format('Y-m-d');
                 
                    // Skip if leave already exists for this user on this date
                   
                
                    $task = new Task();
                    $task->fill($data);
                    $task->task_category_id = 14;
                    $task->task_priority_id = 1;
                    $task->task_status_id = 3;
                    $task->task_frequency_id = 1;
                    $task->client_id = 9;
                    $task->subclient_id = 24;

                    $task->period_start_date = $formattedDate;
                    $task->period_end_date = $formattedDate;
                    $task->start_date = $formattedDate;
                    $task->receive_date = $formattedDate;
                    $task->due_date = $formattedDate;
                    $task->complete_date = $formattedDate;
                    $task->billed = 1;
                    $task->user_id = $userId;
                    $task->save();

                    $task_assign = [$userId];
                    $task->user()->sync($task_assign);

                    storeCustomField($this->form, $task->id, $data);

                    // Time Entry
                    $timeEntry = new TimeEntries();
                    $timeEntry->task_id = $task->id;
                    $timeEntry->user_id = $userId;

                    if ($hours == 'full-day') {
                        $timeEntry->hour = 8;
                        $timeEntry->actual_hour = 8;
                    } elseif ($hours == 'half-day') {
                        $timeEntry->hour = 4;
                        $timeEntry->actual_hour = 4;
                    }

                    $timeEntry->reason = $description;
                    $timeEntry->task_status = ($title == 'Holiday') ? 'Holiday' : 'Leave';
                    $timeEntry->submit_date = $formattedDate . ' 12:00:01';
                    $timeEntry->final_submit_date = Carbon::parse($timeEntry->submit_date)->addHours($timeEntry->hour);
                    $timeEntry->is_submited = 1;
                    $timeEntry->save();

                    // Time Entry Transaction
                    $transaction = new TimeEntriesTransactions();
                    $transaction->time_entries_id = $timeEntry->id;
                    $transaction->hour = $timeEntry->hour;
                    $transaction->submit_date = $timeEntry->submit_date;
                    $transaction->end_date = $timeEntry->final_submit_date;
                    $transaction->save();
                }
        }
        elseif($user_department==2)
        {
                $leaveStart = Carbon::parse(convertDate($request->input('start_leave_date')));
                $leaveEnd = Carbon::parse(convertDate($request->input('end_leave_date')));
                $userId = $request->input('user_id');
                $hours = $request->input('leave_type'); // 'full-day' or 'half-day'
                $title = isset($data['title']) ? $data['title'] : '';
                $description = isset($data['description']) ? $data['description'] : '';

                for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {
                    // Skip weekends
                     if ($date->isWeekend()) {
                        // Skip Saturday (6) and Sunday (7)
                        continue;
                    }
                    $formattedDate = $date->format('Y-m-d');

                  

                    // Save Task
                    $taxtask = new TaxTask();
                    $taxtask->fill($data);
                    $taxtask->task_priority_id = 5;
                    $taxtask->task_status_id = 8;
                    $taxtask->task_frequency_id = 1;
                    $taxtask->client_id = 9;
                    $taxtask->subclient_id = 24;
                    $taxtask->task_category_id = 28;
                    $taxtask->status_cycle = 0;
                    $taxtask->start_date = $formattedDate;
                    $taxtask->receive_date = $formattedDate;
                    $taxtask->due_date = $formattedDate;
                    $taxtask->complete_date = $formattedDate;
                    $taxtask->taskYear = date("Y");
                    $taxtask->user_id = $userId;
                    $taxtask->manager_id = $taxtask->TaskClient->ClientProfile->manager_id;
                    $taxtask->billed = 1;
                    $taxtask->save();

                    $task_assign = [$userId];
                    $taxtask->taxuser()->sync($task_assign);
                    $taxtask->user_review()->sync($task_assign);
                    storeCustomField($this->form, $taxtask->id, $data);

                    // Time Entry
                    $timeEntry = new TaxTimeEntries();
                    $timeEntry->task_id = $taxtask->id;
                    $timeEntry->user_id = $userId;
                    $timeEntry->hour = ($hours == 'full-day') ? 8 : 4;
                    $timeEntry->actual_hour = $timeEntry->hour;
                    $timeEntry->reason = $description;
                    $timeEntry->task_status = ($title == 'Holiday') ? 'Holiday' : 'Leave';
                    $timeEntry->submit_date = $formattedDate . ' 12:00:01';
                    $timeEntry->final_submit_date = Carbon::parse($timeEntry->submit_date)->addHours($timeEntry->hour);
                    $timeEntry->is_submited = 1;
                    $timeEntry->save();

                    // Time Entry Transaction
                    $transaction = new TaxTimeEntriesTransactions();
                    $transaction->time_entries_id = $timeEntry->id;
                    $transaction->hour = $timeEntry->hour;
                    $transaction->submit_date = $timeEntry->submit_date;
                    $transaction->end_date = $timeEntry->final_submit_date;
                    $transaction->save();
                }
        }
        elseif($user_department==4 || $user_department==5 )
        {
                $user_id = \Auth::user()->id;
                $data = $request->all();
                $data['title'] = $request->input('title');
                $data['user_id'] = $user_id;
                $data['client_id'] = 9;

                $leaveStart = Carbon::parse(convertDate($request->input('start_leave_date')));
                $leaveEnd = Carbon::parse(convertDate($request->input('end_leave_date')));
                $hours = $request->input('leave_type');
                $title = $request->input('title');
                $description = clean($request->input('description'));
               
                for ($date = $leaveStart->copy(); $date->lte($leaveEnd); $date->addDay()) {

                    // Skip weekends
                    if (in_array($date->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY])) {
                        continue;
                    }

                    $formattedDate = $date->format('Y-m-d');

                  

                    // Create support task
                    $supporttask = new SupportTask();
                    $data['start_date'] = $formattedDate;
                    $supporttask->description = $description;
                    $supporttask->fill($data);
                    $supporttask->save();

                    // Time Entry
                    $timeentries = new SupportTimeEntries();
                    $timeentries->task_id = $supporttask->id;
                    $timeentries->user_id = $user_id;

                    if ($hours == 'full-day') {
                        $timeentries->hour = 8;
                        $timeentries->actual_hour = 8;
                    } elseif ($hours == 'half-day') {
                        $timeentries->hour = 4;
                        $timeentries->actual_hour = 4;
                    }

                    $timeentries->reason = $description;
                    $timeentries->task_status = ($title == 'Holiday') ? 'Holiday' : 'Leave';
                    $timeentries->submit_date = $formattedDate . ' 12:00:01';
                    $timeentries->final_submit_date = Carbon::parse($timeentries->submit_date)->addHours($timeentries->hour);
                    $timeentries->is_submited = 1;
                    $timeentries->save();

                    // Time Entry Transaction
                    $transaction = new SupportTimeEntriesTransactions();
                    $transaction->time_entries_id = $timeentries->id;
                    $transaction->hour = $timeentries->hour;
                    $transaction->submit_date = $timeentries->submit_date;
                    $transaction->end_date = $timeentries->final_submit_date;
                    $transaction->save();
                }

        }
        
        if($request->has('ajax_submit')){
				
				$response = ['message' => trans('messages.leave').' '.trans('messages.added'), 'status' => 'success'];  
			    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
	
			return redirect()->back()->withSuccess(trans('messages.leave').' '.trans('messages.added'));	
    }


    public function destroy(Task $task, Request $request){
        if(\Auth::user()->id != 1){
            if(!Entrust::can('delete-leave') || $task->user_id != \Auth::user()->id){
    	        if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/home')->withErrors(trans('messages.permission_denied'));
    		}
        }
		$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'leave_activity_deleted']);
		deleteCustomField($this->form, $task->id);
		deleteTimeEntriesField($task->id);
   
		$task->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.leave').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/leave')->withSuccess(trans('messages.leave').' '.trans('messages.deleted'));
	}
	 public function deleteSupportLeave($id, Request $request)
    {
         $task = \App\SupportTask::find($id);
         if(\Auth::user()->id != 1){
            if(!Entrust::can('delete-leave') || $task->user_id != \Auth::user()->id){
    	        if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/home')->withErrors(trans('messages.permission_denied'));
    		}
        }
        deleteSupportTimeEntriesField($id);
        $data = \DB::table('support_task')->where('id','=',$id)->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.leave').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/leave')->withSuccess(trans('messages.leave').' '.trans('messages.deleted'));
    }
    
    public function deleteTaxLeave(TaxTask $task, Request $request)
    {
        // $task = \App\TaxTask::find($id);
        $id = $request->id;
        if(\Auth::user()->id != 1){
            if(!Entrust::can('delete-leave') || $task->user_id != \Auth::user()->id){
    	        if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/home')->withErrors(trans('messages.permission_denied'));
    		}
        }
        //dd($request->id);
        deleteTaxTimeEntriesField($id);
        $data = \DB::table('tax_tasks')->where('id','=',$id)->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.leave').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/leave')->withSuccess(trans('messages.leave').' '.trans('messages.deleted'));
    }
}
