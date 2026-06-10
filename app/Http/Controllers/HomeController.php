<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\TimeEntries;
use App\TimeEntriesTransactions;
use Entrust;
use Validator;
use Carbon\Carbon;

class HomeController extends Controller
{
    use BasicController;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application home.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $announcements = \App\Announcement::with('designation')
                ->where('from_date','<=',date('Y-m-d'))
                ->where('to_date','>=',date('Y-m-d'))
                ->where(function($q){
                    $q->whereHas('designation',function($query) {
                        $query->where('designation_id','=',\Auth::user()->designation_id);
                    })->orWhere(function ($query) { 
                        $query->doesntHave('designation'); 
                    })->orWhere('user_id','=',\Auth::user()->id);
                })->get();

      

        $celebrations = array();
       
       
        $todos = \App\Todo::where('user_id','=',\Auth::user()->id)
            ->orWhere(function ($query)  {
                $query->where('user_id','!=',\Auth::user()->id)
                    ->where('visibility','=','public');
            })->get();

        $events = array();
       
        foreach($todos as $todo){
            $start = $todo->date;
            $title = trans('messages.to_do').' : '.$todo->title.' '.$todo->description;
            $color = '#ff0000';
            $url = '/todo/'.$todo->id.'/edit';
            $events[] = array('title' => $title, 'start' => $start, 'color' => $color, 'url' => $url);
        }
        $laststageid = 3; 


        
        $child_designation = array();
        //$child_designation = childDesignation(\Auth::user()->Profile->designation_id,1);
        $child_staff_count = \App\User::with('profile')->whereHas('profile',function($query) use($child_designation){
            $query->whereIn('designation_id',$child_designation);
        })->count();

        $tree = array();
        $designations = \App\Designation::all();
        foreach ($designations as $designation){
            $tree[$designation->id] = array(
                'parent_id' => $designation->top_designation_id,
                'name' => $designation->full_designation
            );
        }
        
        $query = $this->fetchTask();
        $tasks = $query->get();

        $runningHomeTask = $this->getRunningSecondbyUser();
        $getAccountAccessType=getAccountAccessType(\Auth::user()->id);
        
        $taskcounts = $taxtaskcounts = array();
        
        if($getAccountAccessType==1 || $getAccountAccessType==3){
            $taskcounts = $this->TaskCountPerMonthCommon(date('F Y'));
        }
        
        if($getAccountAccessType==2 || $getAccountAccessType==3){
            $taxtaskcounts = $this->TaxTaskCountPerMonthCommon(date('F Y'));     
        }
        
        //dd($runningHomeTask);
        $assets = ['calendar','daterangepicker','timer'];
        $menu = 'home';
        return view('home',compact('assets','events','birthdays','celebrations','menu','announcements','child_staff_count','tree','tasks', 'laststageid','taskcounts', 'runningHomeTask','taxtaskcounts','getAccountAccessType'));
    }

     public function starttimer(Request $request){
        
        $task_id = '';
        
        if($request->input('task_id')) $task_id = $request->input('task_id');
       
        $laststage = \DB::table("task_status")
					->select('id')
					->where('is_last', 1)
					->first();
					
					
         $query =  \App\Task::where(function($q) {
            $q->whereHas('user', function($q1) {
                $q1->where('user_id',\Auth::user()->id);
            })->orwhereHas('user_review', function($q2){
                $q2->where('user_id',\Auth::user()->id);   
            });

        });
        $query->where('task_status_id','!=',$laststage->id);
        $tasks = $query->get()->pluck('task_with_client_subclient','id')->all();

        $taxlaststage = \DB::table("tax_task_status")->select('id')->where('is_last', 1)->first();
        $taxquery = \App\TaxTask::where(function($q) {
            $q->whereHas('taxuser', function($q1) {
                $q1->where('task_status_id',3);  /**** 3 For In Preparation  */
                $q1->where('user_id',\Auth::user()->id);
            })->orwhereHas('user_review', function($q2){
                $q2->where('task_status_id',6);  /**** 6 For In review  */
                $q2->where('user_id',\Auth::user()->id);
            })->orwhereHas('user_support', function($q3){
                $q3->whereIn('task_status_id',config('config.active_clock_status_id')); 
                $q3->where('user_id',\Auth::user()->id);
            });
        });    
        $taxquery->where('task_status_id','!=',$taxlaststage->id);   
       
        $taxtasks = $taxquery->get()->pluck('task_with_client_subclient','id')->all(); 

        $getAccountAccessType=getAccountAccessType(\Auth::user()->id);
        
        return view('home.starttimer',compact('tasks', 'task_id','taxtasks','getAccountAccessType'));
    }
    
    public function task_start(Request $request){
        $task_id = '';
        if(!empty($request->input('task_id')) && $request->input('task_id') !=='')
        {
            $timerRun = TimeEntries::where([
                ['user_id', '=', \Auth::user()->id],
                ['final_submit_date', '=', null],
                ['is_submited', '=', 0]
                ])->where(function ($qury) {
                    $qury->where('is_pause', '=', 0)
                          ->orWhere('is_pause', '=', null);
                })->orderBy('id', 'DESC')->first();
            if(count($timerRun)){
    			if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error', 'redirect'=>'/task/'.$timerRun->task_id.'']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/task')->withErrors(trans('messages.permission_denied'));
    		}
            $task_id = $request->input('task_id');
            $timer = new TimeEntries;
            $subtimer = new TimeEntriesTransactions;
            
        }
        elseif(!empty($request->input('tax_task_id')) && $request->input('tax_task_id') !=='')
        {
            $timerRun = \App\TaxTimeEntries::where([
                ['user_id', '=', \Auth::user()->id],
                ['final_submit_date', '=', null],
                ['is_submited', '=', 0]
                ])->where(function ($qury) {
                    $qury->where('is_pause', '=', 0)
                          ->orWhere('is_pause', '=', null);
                })->orderBy('id', 'DESC')->first();
            if(count($timerRun)){
    			if($request->has('ajax_submit')){
    	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error', 'redirect'=>'/taxtask/'.$timerRun->task_id.'']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	        }
    			return redirect('/taxtask')->withErrors(trans('messages.permission_denied'));
    		}        
            $task_id = $request->input('tax_task_id');
            $timer = new \App\TaxTimeEntries;
            $subtimer = new \App\TaxTimeEntriesTransactions;
            
            $task = \App\TaxTask::find($task_id);		
            $supporter_user = \App\SupporterTask::where('user_id',\Auth::user()->id)->where('task_id',$task_id)->first();	
        		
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
           
        }
            
                
        
            if($task_id != ''){
                $datetime = new \DateTime;
                //$timer = new TimeEntries;
                $timer->task_id =  $task_id;
                $timer->user_id =  \Auth::user()->id;
                $timer->is_submited = 0;
                $timer->hour = 0;
                $timer->actual_hour = 0;
                $timer->submit_date = $datetime;
               
                $timer->save();
        
                //$subtimer = new TimeEntriesTransactions;
                $subtimer->time_entries_id =  $timer->id;
                $subtimer->hour = 0;
                $subtimer->submit_date = $datetime;
                $subtimer->save();
                
                if(!empty($request->input('task_id')) && $request->input('task_id') !=='')
                 {
                    $this->logActivity(['module' => 'task','secondary_module' => 'timer_start','unique_id' => $task_id,'secondary_id' => $timer->id, 'activity' => 'activity_saved']);
                    $message='Task Started!';
                }
                 elseif(!empty($request->input('tax_task_id')) && $request->input('tax_task_id') !=='')
                 {
                    $this->logActivity(['module' => 'tax-task','secondary_module' => 'timer_start','unique_id' => $task_id,'secondary_id' => $timer->id, 'activity' => 'activity_saved']);
                    $message='Tax Task Started!';
                 }
                if($request->has('ajax_submit')){
                    $response = ['message'=>'Task Started!', 'status' => 'success']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
            }else{
                if($request->has('ajax_submit')){
                    $response = ['message'=>'Please Select Task First!', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
            }
            return redirect('/task');
        }
    public function task_note_home($id,$department){
	
            return view('taxtask.worknotehome',compact('id','department'));
        }    
    public function task_stop(Request $request){
            /*   if(!$this->taskAccessible($request->input('task_id'))){
                   if($request->has('ajax_submit')){
                       $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
                       return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                   }
                   return redirect('/task')->withErrors(trans('messages.permission_denied'));
               }*/
               $redirect = ($request->input('redirect')) ? $request->input('redirect') : '';
               $department_type=($request->input('department_type')) ? $request->input('department_type') : '';
       
               $finishTime = Carbon::now();
               $task_id = $request->input('task_id');
               $worknote = $request->input('worknote');
               $user_id =  \Auth::user()->id;
               $redirect = url()->current();
               if($department_type =='account' &&  $department_type!='')
               {
                   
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
                           $timer->worknote =$worknote;
                           $timer->final_submit_date = $finishTime;
                           $timer->save();
                           /* email send if working hours more then 80% of sla hours of client*/
                           $this->accountTaskTimeEmail($task_id);
                           /* end email */
                            $message='Task Stoped!';
                            $this->logActivity(['module' => 'task','secondary_module' => 'timer_stop','unique_id' => $task_id,'secondary_id' => $timer_id,'activity' => 'activity_saved']);
                            $redirect = url('/task/'.$task_id);
                    }        
               }
               elseif($department_type =='tax' &&  $department_type!='')
               {
                     $task_id_status = \App\TaxTask::find($task_id);
                      $timer = \App\TaxTimeEntries::where([
                       ['task_id', '=', $task_id],
                       ['user_id', '=', $user_id],
                       ['is_submited', '=', 0],
                       ['final_submit_date', '=', null]
                       ])->first();
                       if($timer && count($timer)){
                           $timer_id = $timer->id;   
                           $previosHour = round($timer->hour, 2);
                           $pausehour = 0; 
                           $subtimer = \App\TaxTimeEntriesTransactions::where([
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
                           $timer->status_cycle = $task_id_status->status_cycle;
                           $timer->is_pause = null;
                           $timer->is_submited = 1;
                           $timer->worknote =$worknote;
                           $timer->final_submit_date = $finishTime;
                           $timer->save(); 
                           /* email */
                               $this->taxTaskTimeEmail($task_id);
                           /* end email */
                           $message='Tax Task Stoped!';
                           $this->logActivity(['module' => 'tax-task','secondary_module' => 'timer_stop','unique_id' => $task_id,'secondary_id' => $timer_id,'activity' => 'activity_saved']);
                           $redirect = url('/taxtask/'.$task_id);
                       }
               }
              // $redirect = url('/taxtask/'.$task_id);
               //$redirect = url()->current();
               if($request->has('ajax_submit')){
                   if($redirect!= ''){
                       $response = ['message'=>'Tax Task Stoped!', 'status' => 'success', 'redirect'=>$redirect]; 
                   }else{
                       $response = ['message'=>'Tax Task Stoped!', 'status' => 'success']; 
                   }
                   return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
               }
               return redirect('/task')->withSuccess('Task Stoped!');
           }
    
   public function emailTemplate($body,$task,$user,$preparer_name,$reviewer_name,$task_time){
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

    public function sidebar(Request $request){
        $menu = explode(',',$request->input('menu'));
        $getAccountAccessType=getAccountAccessType(\Auth::user()->id);
        return view('layouts.menu',compact('menu','getAccountAccessType'));
    }

    public function activityTimeEntries(Request $request){
            $rows=array();
    		if($request->has('timeEntryDate')){
                $timeEntryDate = $request->input('timeEntryDate');
                
                $startDate = Carbon::createFromFormat('m-d-Y',$timeEntryDate)->format('Y-m-d').' 05:00:00'; 
                $endDate = Carbon::createFromFormat('m-d-Y',$timeEntryDate)->addDay()->format('Y-m-d').' 04:59:59'; 
    
                $user_id =  \Auth::user()->id;
                $query = \App\TimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date',[$startDate,$endDate]);
               /* $timeentries = \App\TimeEntries::with('task')
                ->leftJoin('tasks as t', 't.id', '=', 'time_entries.task_id')
                ->leftJoin('account_task_user_review as r', function ($join) {
                    $join->on('r.task_id', '=', 't.id')
                         ->on('r.user_id', '=', 'time_entries.user_id');
                })
                ->where('time_entries.user_id', $user_id)
                ->whereBetween('time_entries.final_submit_date', [$startDate, $endDate])
                ->select(
                    'time_entries.*',
                    'r.billed as review_billed'
                )
                ->get(); */
                $timeentries = $query->get();
                $task_datas_account=array();
                $task_datas_tax=array();
                foreach($timeentries as $t)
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
                
                
                  $billed = ($billedstatus == 2)? trans('messages.billed'): trans('messages.unbilled');
                //   $billed = ($billable == 2) ? 'Billable' : 'Non-Billable';
                   $task_datas_account[] = array(
                                   'title'=> ($t->task) ? $t->task->title:'',
                                   'taskclient'=>($t->task) ?$t->task->taskClient->full_name_with_company:'',
                                   'tasksubclient'=>($t->task) ?$t->task->TaskSubClient->name:'',
                                   'description' =>($t->task) ? $t->task->description:'',
                                   'final_submit_date'=>($t->task) ?showDate($t->final_submit_date):'',
                                   'due_date'=>($t->task) ?showDate($t->task->due_date):'',
                                   'actual_hour'=>($t->task) ?round($t->actual_hour,2):'',
                                   'hour'=>($t->task) ?round($t->hour,2):'',
                                   'billed'=>$billed,
                                   );	 
                }
    
                $querytax = \App\TaxTimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date',[$startDate,$endDate]);
                
                $taxtimeentries = $querytax->get();
    
                foreach($taxtimeentries as $t)
                {
                   $billed = ($t->task->billed == 2) ? 'Billable' : 'Non-Billable';
                   $task_datas_tax[] = array(
                   
                                   'title'=> ($t->task) ? $t->task->title:'',
                                   'taskclient'=>($t->task) ?$t->task->taskClient->full_name_with_company:'',
                                   'tasksubclient'=>($t->task) ?$t->task->TaskSubClient->name:'',
                                   'description' =>($t->task) ? $t->task->description:'',
                                   'final_submit_date'=>($t->task) ?showDate($t->final_submit_date):'',
                                   'due_date'=>($t->task) ?showDate($t->task->due_date):'',
                                   'actual_hour'=>($t->task) ?round($t->actual_hour,2):'',
                                   'hour'=>($t->task) ?round($t->hour,2):'',
                                   'billed'=>$billed,
                                   );	 
                }
                $querysupport = \App\SupportTimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date',[$startDate,$endDate]);
                $supporttimeentries = $querysupport->get();
                $support_time_entry=array();
                foreach($supporttimeentries as $t)
                {
                    $billed = ($t->task->billed == 2) ? 'Billable' : 'Non-Billable';
                   $support_time_entry[] = array(
                                   'title'=> ($t->task) ? $t->task->title:'',
                                   'taskclient'=>($t->task) ?$t->task->taskClient->full_name_with_company:'',
                                   'tasksubclient'=>'',
                                   'description' =>($t->task) ? $t->task->description:'',
                                   'final_submit_date'=>($t->task) ?showDate($t->final_submit_date):'',
                                   'due_date'=>($t->task) ?showDate($t->task->due_date):'',
                                   'actual_hour'=>($t->task) ?round($t->actual_hour,2):'',
                                   'hour'=>($t->task) ?round($t->hour,2):'',
                                   'billed'=>$billed,
                                   );
 
                }
                $timeentries1=array_merge($task_datas_account,$task_datas_tax);
                $timeentries=array_merge( $timeentries1,$support_time_entry) ;
              
                  
                $view = view('home.timeentryfetch',compact('timeentries'))->render();
                $response = ['message' => $view, 'status' => 'success']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    		}
    		if($request->has('ajax_submit')){
                $response = ['message' => trans('messages.task').' error!', 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
        }
    public function activityLog(){
        $table_data['activity-log-table'] = array(
            'source' => 'activity-log',
            'title' => 'Activity Log List',
            'id' => 'activity_log_table',
            'disable-sorting' => 1,
            'data' => array(
                'S No',
                trans('messages.user'),
                trans('messages.activity'),
                'IP',
                trans('messages.date'),
                'User Agent',
                ),
            'form' => 'activity-log-filter-form'
            );

        $query = getAccessibleUser();
        $users = $query->get()->pluck('full_name_with_designation','id')->all();

        $assets = ['datatable'];
        return view('activity_log.index',compact('table_data','assets','users'));
    }

    public function activityLogList(Request $request){

        $qry = getAccessibleUser();
        $users = $qry->pluck('id')->all();

        $query = \App\Activity::whereIn('user_id',$users);

        if($request->has('user_id'))
            $query->where('user_id','=',$request->input('user_id'));

        if($request->has('start_date') && $request->has('end_date'))
            $query->whereBetween('created_at',[$request->input('start_date').' 00:00:00',$request->input('end_date').' 23:59:59']);

        $activities = $query->orderBy('created_at','desc')->get();

        $rows = array();
        $i = 0;
        foreach($activities as $activity){
            $i++;

            $activity_detail = ($activity->activity == 'activity_added') ? trans('messages.new').' '.trans('messages.'.$activity->module).' '.trans('messages.'.$activity->activity) : trans('messages.'.$activity->module).' '.trans('messages.'.$activity->activity);
            $row = array(
                $i,
                $activity->User->full_name,
                $activity_detail,
                $activity->ip,
                showDateTime($activity->created_at),
                $activity->user_agent
                );

            $rows[] = $row;
        }

        $list['aaData'] = $rows;
        return json_encode($list);
    }

    public function lock(){
        if(session('locked'))
            return view('auth.lock');
        else
            return redirect('/home');
    }

    public function unlock(Request $request){
        if(!\Auth::check()){
            $response = ['message' => trans('messages.session_expire'), 'status' => 'success'];
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

        $validation = Validator::make($request->all(),[
            'password' => 'required'
        ]);

        if($validation->fails()){
            $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

        $password = $request->input('password');

        if(\Hash::check($password,\Auth::user()->password)){
            session()->forget('locked');
            $response = ['message' => '', 'status' => 'success'];
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

        $response = ['message' => trans('messages.unlock_failed'), 'status' => 'error'];
        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    }

    public function filter(Request $request){
        $response = ['message' => trans('messages.request').' '.trans('messages.submitted'), 'status' => 'success'];
        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    }
    public function dashboard(Request $request){
        
        if($request->has('start_date') && $request->has('end_date'))
		{
           
            $month_start = Carbon::createFromFormat('m-d-Y', $request->input('start_date'))->format('Y-m-d').' 00:00:00'; 
			$month_start   = Carbon::parse($month_start);

            $month_end = Carbon::createFromFormat('m-d-Y', $request->input('end_date'))->format('Y-m-d').' 23:59:00'; 
			$month_end   = Carbon::parse($month_end);
		
        }
        else
        {
            $month_start=Carbon::now()->startOfMonth();
            $month_end=Carbon::now()->endOfMonth();
        }   
        
        $completed_stage = config('config.completed_stage');
        $onhold_stage = config('config.onhold_stage');
        $tasks = array();
        
        
        $tasks['delayed_task'] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))->where(function ($query) use($completed_stage){
            $query->where(function ($q) use($completed_stage){
                    $q->whereNotIn('task_status_id',$completed_stage)->whereRaw('due_date < CURDATE()');
               })->orWhereRaw('complete_date > due_date');
        })->whereHas('taskSubClient', function ($query) {
            $query->whereNotIn('name', config('config.unison_tax_practice_subclient_name'));
        })
        ->whereBetween('created_at',[$month_start, $month_end])->get()->count();

        /*$query = \App\User::where('status','active')->with('profile')->whereHas('profile',function($qry){
           $qry->whereIn('designation_id',config('config.manager_designation_ids'));
           $qry->where('user_access_type','=',2);
        });*/     
        
        /*** Here, Territory Head ids fixed (Hard code) Code Start.. **/
        $tax_territory_head_ids = config('config.tax_territory_head_ids');
        $query = \App\User::where('status','active')->whereIn('id',$tax_territory_head_ids);
        $managers = $query->get()->pluck('full_name','id');
        
        $manager_list = $completed_task = $progress_task = $hold_task = $delayed_task = array();
        foreach($managers as $k=>$m){
            $manager_ids = \App\TeamUser::groupBy('user_id')->where('team_leader_id',$k)->pluck('user_id','id')->all();
           // $manager_ids_2 = \App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$manager_ids)->pluck('user_id','id')->all();
           // $manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
            array_push($manager_ids, $k);
            $manager_list[] = $m;
            
            $completed_task[] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
            ->whereIn('task_status_id', $completed_stage)
            ->where(function ($q) use ($manager_ids) {
                $q->whereIn('manager_id', $manager_ids)
                  ->orWhereIn('territory_head_id', $manager_ids);
            })
            ->whereHas('taskSubClient', function ($query) {
                $query->whereNotIn('name', config('config.unison_tax_practice_subclient_name'));
            })
            ->whereBetween('created_at', [$month_start, $month_end])
            ->count(); 
        

            $progress_task[] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
            ->whereNotIn('task_status_id',$completed_stage)
            ->where(function ($q) use ($manager_ids) {
                $q->whereIn('manager_id', $manager_ids)
                  ->orWhereIn('territory_head_id', $manager_ids);
            })
            ->whereHas('taskSubClient', function ($query) {
                $query->whereNotIn('name', config('config.unison_tax_practice_subclient_name'));
            })
            ->whereBetween('created_at', [$month_start, $month_end])
            ->count(); 
        
      

            $hold_task[] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id'))
            ->whereIn('task_status_id', $onhold_stage)
            ->where(function ($q) use ($manager_ids) {
                $q->whereIn('manager_id', $manager_ids)
                  ->orWhereIn('territory_head_id', $manager_ids);
            })
            ->whereHas('taskSubClient', function ($query) {
                $query->whereNotIn('name', config('config.unison_tax_practice_subclient_name'));
            })
            ->whereBetween('created_at', [$month_start, $month_end])
            ->count(); 


            $delayed_task[] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->where(function($q) use($manager_ids){
                $q->whereIn('manager_id', $manager_ids)->orWhereIn('territory_head_id',$manager_ids);
            })->where(function ($query) use($completed_stage){
                $query->where(function ($q) use($completed_stage){
                     $q->whereNotIn('task_status_id',$completed_stage)->whereRaw('due_date < CURDATE()');
                })->orWhereRaw('complete_date > due_date');
            })
            ->whereHas('taskSubClient', function ($query) {
                $query->whereNotIn('name', config('config.unison_tax_practice_subclient_name'));
            })
            ->whereBetween('created_at',[$month_start, $month_end])->get()->count();
           
          
           
        }

        $preparationTotalEntries = \App\TaxTimeEntries::selectRaw('sum(hour) as sum, count(*) as total')->where('task_status', 'In preparation')->groupBy('task_status')->first();
        $reviewTotalEntries = \App\TaxTimeEntries::selectRaw('sum(hour) as sum, count(*) as total')->where('task_status', 'In Review')->groupBy('task_status')->first();

        $assets = ['calendar','daterangepicker', 'chartjs','datatable'];
        $menu = 'dashboard';
       // $task_categories = \App\TaxTaskCategory::all()->pluck('name','id')->all();
       $task_categories = \App\CustomClient::whereHas('clientprofile',function($qry){
        $manager_ids = \DB::table('client_user')->pluck('client_id')->all();
        $qry->where('service_type_id',4);
       })->where('status','active')->get()->pluck('full_name_with_company','id')->all();

      
        foreach($task_categories as $k=>$m){
        
            $task_category[] = $m;
            $tasks['task_category_received'][] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->where('client_id',$k)->whereBetween('created_at',[$month_start, $month_end])->get()->count();
            $tasks['task_category_completed_task'][] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->where('client_id',$k)->whereIn('task_status_id',$completed_stage)->whereBetween('created_at',[$month_start, $month_end])->get()->count();
            $tasks['task_category_progress_task'][] = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->where('client_id',$k)->whereNotIn('task_status_id',$completed_stage)->whereNotIn('task_status_id',$onhold_stage)->whereBetween('created_at',[$month_start, $month_end])->get()->count();
            $tasks['task_category_hold_task'][]= \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->where('client_id',$k)->whereIn('task_status_id',$onhold_stage)->whereBetween('created_at',[$month_start, $month_end])->get()->count();
           

        }
        
        $input_start=$request->input('start_date');
        $input_end=$request->input('end_date');
        return view('taxdashboard',compact('assets','menu','input_start','input_end','month_start','month_end', 'tasks', 'manager_list', 'preparationTotalEntries', 'reviewTotalEntries', 'completed_task', 'progress_task', 'hold_task', 'delayed_task', 'task_category'));
    }
    public function fetch(Request $request,$month_start,$month_end){
        
        //$timeEntries = \App\TimeEntries::selectRaw('sum(hour) as sum, user_id, task_status')->groupBy('user_id')->groupBy('task_status')->get();
        $timeEntries = \App\TaxTimeEntries::selectRaw('sum(hour) as sum, user_id, task_id, task_status')->groupBy('user_id')->groupBy('task_status')->whereBetween('final_submit_date',[$month_start, $month_end])->groupBy('task_id')->get();
        $reportTime = array();
        foreach($timeEntries as $t){
            if($t->task_status == 'In preparation'){
               
                if (array_key_exists($t->user_id,$reportTime) && array_key_exists('preparation',$reportTime[$t->user_id])){
                    $reportTime[$t->user_id]['preparation'] = round($t->sum, 2) + $reportTime[$t->user_id]['preparation'];
                }else{
                    $reportTime[$t->user_id]['preparation'] = round($t->sum, 2);
                }
                /*$reportTime[$t->user_id] = array();
                $reportTime[$t->user_id]['preparation'] = array();
                $reportTime[$t->user_id]['username'] = array();
                $reportTime[$t->user_id]['preparation_tasks'] = array();*/

                $reportTime[$t->user_id]['preparation_tasks'][] = $t->task_id;
                $reportTime[$t->user_id]['username'] = $t->userprofiledetail->first_name.' '.$t->userprofiledetail->last_name;
                
            }elseif($t->task_status == 'In Review'){
                //$reportTime[$t->user_id]['review'] = $t->sum;
                if (array_key_exists($t->user_id,$reportTime) && array_key_exists('review',$reportTime[$t->user_id])){
                    $reportTime[$t->user_id]['review'] = round($t->sum, 2) + $reportTime[$t->user_id]['review'];
                }else{
                    $reportTime[$t->user_id]['review'] = round($t->sum, 2);
                }
                $reportTime[$t->user_id]['review_tasks'][] = $t->task_id;
                $reportTime[$t->user_id]['username'] = $t->userprofiledetail->first_name.' '.$t->userprofiledetail->last_name;
            }
        }
        $rows = array();
        $list = array();
        foreach($reportTime as $key => $t){
            $userid = $key;
            $userdata = \App\User::with('profile')->find($userid);

            $prepartionHrs = (array_key_exists('preparation',$t)) ? decimal_to_time($t['preparation']) : 0;
            $prepartionTasks = (array_key_exists('preparation_tasks',$t)) ? count(array_unique($t['preparation_tasks'])) : 0;

            $reviewHrs = (array_key_exists('review',$t)) ? decimal_to_time($t['review']) : 0;
            $reviewTasks = (array_key_exists('review_tasks',$t)) ? count(array_unique($t['review_tasks'])) : 0;

            $row = array(
                '<span style=text-transform:capitalize;>'.$t['username'].'</span>',
                $prepartionHrs,
                $prepartionTasks,
                $reviewHrs,
                $reviewTasks
            );
            $rows[] = $row;
        }
        $list['aaData'] = $rows;
        return json_encode($list);
        //return view('dashboard.fetch',compact('reportTime'))->render();
    }
    public function taskfetch(Request $request,$months_start,$months_end){
     
        $tasks = \App\TaxTask::select(
            'tax_tasks.id',
            'tax_tasks.title',
            'tax_tasks.client_id',
            'tax_tasks.subclient_id',
            'tax_tasks.charge',
            \DB::raw('COALESCE(SUM(tax_time_entries.hour), 0) as totalhrs')
        )
        ->leftJoin('tax_time_entries', 'tax_tasks.id', '=', 'tax_time_entries.task_id')
        ->leftJoin('client_subclients', 'tax_tasks.subclient_id', '=', 'client_subclients.id')
        ->whereNotIn('tax_tasks.client_id', config('config.unison_tax_practice_client_id'))
        ->whereNotIn('tax_tasks.subclient_id',config('config.unison_tax_practice_sub_client_id'))
        ->whereNotIn('client_subclients.name',config('config.unison_tax_practice_subclient_name'))
        ->whereBetween('tax_tasks.created_at',[$months_start, $months_end])
        ->groupBy('tax_tasks.id', 'tax_tasks.title', 'tax_tasks.client_id', 'tax_tasks.subclient_id', 'tax_tasks.charge')
        ->having('totalhrs', '>', 6) // Filter tasks with more than 6 hours
        ->get();

        
        $rows = [];
        foreach ($tasks as $task) {

            $task_charge = '';

            $task1 = \App\TaxTask::find($task->id);

			if ($task->charge >= 0 && $task->charge <= 100) {
				if($task->charge ==0)
				{
					$task_charge = '<span class="label" style="background:#8a8a8a">Trial Job</span>';
				}
				else
				{
					$task_charge = '<span class="label" style="background:#8a8a8a">Charge ' . $task->charge . '</span>';
				}	
			} else {
				$task_charge = '<span class="label" style="background:#8a8a8a"> </span>';
			}

            $status = '<span class="label" style="background:'.$task1->TaskStatus->color.'">'.$task1->TaskStatus->name.'</span>';
            $manager = \App\Profile::find($task1->manager_id);  
            $territory_head = \App\Profile::find($task1->territory_head_id);

            $spend_w_supporter = \DB::table("tax_time_entries")
			->select(\DB::raw("SUM(hour) as hours"))
			->where('task_id', $task1->id)
			->where('task_status', 'NOT LIKE', '%Supporter%')
			->groupBy("task_id")
			->first();

			$spend_w_supporter_time = round(isset($spend_w_supporter->hours) ? $spend_w_supporter->hours : 0, 2);

            $rows[] = [
                $task->id,
                $task->TaskClient->full_name_with_company,
                $status,
                $territory_head->first_name.' '.$territory_head->last_name,
                $manager->first_name.' '.$manager->last_name,
                
                ($task->TaskSubClient)?$task->TaskSubClient->name:'',
                round($task->totalhrs,2),
                $spend_w_supporter_time,
                $task_charge
              
            ];
        }
        $list['aaData'] = $rows;
        return json_encode($list);
    }
    public function tatfetch(Request $request,$months_start,$months_end){
     
        $tasks = \App\ControlSheet::whereNotNull('task_id')
        ->where('task_status_id','!=', 4)
        ->where('service_type_id', 4)
        ->whereBetween('receive_date', ['2025-01-01', '2025-12-31'])
        ->whereNotIn('client_id', config('config.unison_tax_practice_client_id', []))
        ->whereNotIn('sub_client_name', config('config.unison_tax_practice_subclient_name', []))
        ->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id', []))
        ->get();
        
        $rows = [];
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
				$tat1=($task->tat2)-$tat2_weekend_days;
			}else
			{
				$tat2=0;
			}
            if($tat>0 || $tat1>0 || $tat2>0)
            {
                $rows[] = [   
                    $task->task_id,
                    $status_cycle,
                    $task->firm_name,    
                    $task->territory_head,
                    $task->manager,
                    $task->sub_client_name,
                    showDate($task->due_date),
                    $tat,
                    $tat1,
                    $tat2,
                ];
            }
             
           
              
            
        }
       
        $list['aaData'] = $rows;
        return json_encode($list);
    }

    public function onholdfetch(Request $request,$months_start,$months_end){
     
       
        $tasks = \App\ControlSheet::where('task_status_id', 4)
            ->whereBetween('receive_date', ['2025-01-01','2025-12-31'])
            ->whereNotIn('client_id', config('config.unison_tax_practice_client_id', []))
            ->whereNotIn('sub_client_name', config('config.unison_tax_practice_subclient_name', []))
            ->whereNotIn('subclient_id', config('config.unison_tax_practice_sub_client_id', []))
            ->get();
       
        $rows = [];
     
        foreach ($tasks as $task) {
              $activities = \App\Activity::whereModule('tax-task')->whereUniqueId($task->task_id)->where('secondary_id',4)->orderBy('created_at','desc')->first();
                
                $maxDate_tat2 = Carbon::parse(Carbon::today());
			    $minDate_tat2 = Carbon::parse($activities->created_at);
		  
			    $weekend_days = $maxDate_tat2->diffInDaysFiltered(function (Carbon $date){
					return !$date->isWeekday();
				}, $minDate_tat2);	//count weekend days between onhold date and current date


                $startDate = Carbon::parse($activities->created_at)->addDays(7); // 7 days after on-hold status
                $endDate = Carbon::today(); // Current date
                
                // Calculate the difference and make it negative if startDate is in the future
                $day_count = $endDate->diffInDays($startDate) * ($endDate < $startDate ? -1 : 1);

               
                if ($minDate_tat2->isSaturday()) {
                    // Get the next day (Sunday)
                    $weekend_days= $weekend_days-1;
                    $day_count= $day_count-$weekend_days; // Only count Sunday
                } else {
                    $day_count= $day_count-$weekend_days;
                }    
               
               
                if($day_count > 0 )
                {
                    $rows[] = [   
                        $task->task_id,
                        $task->firm_name,    
                        $task->territory_head,
                        $task->manager,
                        $task->sub_client_name,
                        showDate($task->due_date),
                        $day_count
                    ];
                } 
                      
                

        }
       
        $list['aaData'] = $rows;
        return json_encode($list);
    }

    public function clientfetch(Request $request,$months_start,$months_end){
        
        $query = \App\CustomClient::with('clientprofile');
		$clients = $query->get()->all();
		
        $rows = array();
        $list = array();
        foreach($clients as $client)
        {
            $tasks = \App\TaxTask::where('client_id',$client->id)->pluck('id')->all();
            
            if(sizeof($tasks))
            {
                $reportTime = array();
                foreach($tasks as $task)
                {
                    $timeEntries = \App\TaxTimeEntries::selectRaw('sum(hour) as sum, user_id, task_id, task_status')->where('task_id',$task)->groupBy('task_status')->whereBetween('final_submit_date',[$months_start, $months_end])->get();
                    foreach($timeEntries as $t)
                    {
                            if($t->task_status == 'In preparation')
                            { 
                                if (array_key_exists($client->id,$reportTime) && array_key_exists('preparation',$reportTime[$client->id]))
                                {
                                   $reportTime[$client->id]['preparation'] = round($t->sum, 2) + $reportTime[$client->id]['preparation'];
                                }
                                else
                                {
                                    $reportTime[$client->id]['preparation'] = round($t->sum, 2);
                                }
                                $reportTime[$client->id]['preparation_tasks'][] = $task;
                            }
                            elseif($t->task_status == 'In Review')
                            {
                                if (array_key_exists($client->id,$reportTime) && array_key_exists('review',$reportTime[$client->id]))
                                {
                                    $reportTime[$client->id]['review'] = round($t->sum, 2) + $reportTime[$client->id]['review'];
                                }
                                else
                                {
                                    $reportTime[$client->id]['review'] = round($t->sum, 2);
                                }
                                $reportTime[$client->id]['review_tasks'][] = $task;
                            }        
                    } 
                }
                foreach($reportTime as $key => $t)
                {            
                    $prepartionHrs = (array_key_exists('preparation',$t)) ? decimal_to_time($t['preparation']) : 0;
                    $prepartionTasks = (array_key_exists('preparation_tasks',$t)) ? count(array_unique($t['preparation_tasks'])) : 0;
                    $reviewHrs = (array_key_exists('review',$t)) ? decimal_to_time($t['review']) : 0;
                    $reviewTasks = (array_key_exists('review_tasks',$t)) ? count(array_unique($t['review_tasks'])) : 0;

                    $rows[] = array(
                       //' <a href=# class="clientClickBtn" data-href=/clients/'.$client->id.' data-toggle=modal data-target=#myModal><span style=text-transform:capitalize;>'.$client->ClientProfile->title.'</span></a>',
                        $client->ClientProfile->title,
                        $prepartionHrs,
                        $prepartionTasks,
                        $reviewHrs,
                        $reviewTasks
                    );
                      
                }
            }else{
               /* $rows[] = array(
                    '<span style=text-transform:capitalize;>'.$client->ClientProfile->title.'</span>',
                    0,
                    0,
                    0,
                    0
                );*/
            }
        }
       
        $list['aaData'] = $rows;
        return json_encode($list);
    }
    function loadTaskFromClient($client_id){
      
        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            'Charge',
            trans('messages.status'),
            trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
            trans('messages.priority'),
            trans('messages.receive').' '.trans('messages.date'),
            trans('messages.due').' '.trans('messages.date'),
            trans('messages.complete').' '.trans('messages.date'),
            trans('messages.preparer').' '.trans('messages.user'),
            trans('messages.reviewer').' '.trans('messages.user'),
            trans('messages.year'),
            'Spending Hrs.',
        );
        
        $tasks =  \App\TaxTask::where('client_id',$client_id)->get();
        $spendrecord = \DB::table("tax_time_entries")
        ->select(\DB::raw("SUM(hour) as hours, task_id"))
        ->groupBy(\DB::raw("task_id"))
        ->get();

        $clients = \App\CustomClient::find($client_id);

        $manager_territory_id = \App\ClientProfile::where('client_user_id',$client_id)->first();
        
        $territoryHeadIds = getTerritoryHeadUserIds();
		$query = \App\User::whereHas('profile',function($qry){$qry->whereIn('user_access_type',[2,3]); });
		$query->whereIn('id',$territoryHeadIds);
		$managers = $query->get()->pluck('full_name','id')->all();
		
        $territory_head_id=$manager_territory_id->territory_head_id;
        $territory_head_name = '-';
        if(array_key_exists($territory_head_id, $managers)){
            $territory_head_name = $managers[$territory_head_id];
        }
        $completed_stage = config('config.completed_stage');
        $onhold_stage = config('config.onhold_stage');

        $completed_task=  \App\TaxTask::whereIn('task_status_id',$completed_stage)->where('client_id',$client_id)->get()->count();

        $progress_task = \App\TaxTask::whereNotIn('task_status_id',$completed_stage)->where('client_id',$client_id)->get()->count();
            
        $hold_task = \App\TaxTask::where('task_status_id',$onhold_stage)->where('client_id',$client_id)->get()->count();
      
        $received_task= \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_client_id'))->where('client_id',$client_id)->get()->count();

        $delayed_task = \App\TaxTask::WhereRaw('complete_date > due_date')->where('client_id',$client_id)->get()->count();


        return view('taxtask.loadclienttasktable', compact('datatable_heads','tasks','spendrecord','clients','completed_task','progress_task','hold_task','received_task','territory_head_name','delayed_task'));
    }
    
     function loadUserTimeEntry($user_id,$date){
 
        
        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.title'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            trans('messages.description'),
            'Status',
            trans('messages.submit').' '.trans('messages.date'),
            trans('messages.task').' '.trans('messages.due').' '.trans('messages.date'),
            'Actual Hrs spent',
            'Effective Hrs'
           
        );
        
            $user_access_type_q = \App\Profile::where('user_id',$user_id)->first();
             
                $startDate = Carbon::createFromFormat('Y-m-d',$date)->format('Y-m-d').' 05:00:00'; 
    	    	$endDate = Carbon::createFromFormat('Y-m-d',$date)->addDay()->format('Y-m-d').' 04:59:59'; 
              
            if($user_access_type_q->user_access_type ==1)
            {
                
                 $query = \App\TimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                 $timeentries = $query->get();
                 
                 foreach($timeentries as $t)
                 {
                     $option = '';
                    if(!in_array($t->task->client_id, config('config.unison_client_id'))){
                         $option ='<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>';
                    } 
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				$option,
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDateTime($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 	
            }
            elseif($user_access_type_q->user_access_type ==2)
            {
                 //$taxtimeEntryDate = $date;
                 $taxquery = \App\TaxTimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                 $timeentries = $taxquery->get();
                 
                 foreach($timeentries as $t)
                 {
                    $option = '';
                    if(!in_array($t->task->client_id, config('config.unison_tax_client_id'))){
                         $option ='<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>';
                    } 
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				 $option,
                                    'type'=>'tax',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDateTime($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 
            }
            elseif($user_access_type_q->user_access_type ==3)
            {
                
                 // $timeEntryDate = $date;
                  $query = \App\TimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                  $timeentries = $query->get();
                  $task_datas_tax=array();
                  $task_datas_account=array();
                 foreach($timeentries as $t)
                 {
                    $option = '';
                    if(!in_array($t->task->client_id, config('config.unison_client_id'))){
                         $option ='<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>';
                    } 
                     
                    $task_datas_account[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				$option,
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDateTime($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 
                // $taxtimeEntryDate = $date;
                 $taxquery = \App\TaxTimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                 $taxtimeentries = $taxquery->get();
                 
                 foreach($taxtimeentries as $t)
                 {
                     $option = '';
                    if(!in_array($t->task->client_id, config('config.unison_tax_client_id'))){
                         $option ='<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>';
                    } 
                     
                    $task_datas_tax[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				$option,
                                    'type'=>'tax',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDateTime($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 
                 $task_datas=array_merge($task_datas_account, $task_datas_tax);
                 
            }
            elseif($user_access_type_q->user_access_type ==4 || $user_access_type_q->user_access_type ==5)
            {
                 //$taxtimeEntryDate = $date;
                 $taxquery = \App\SupportTimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                 $timeentries = $taxquery->get();
                 
                 foreach($timeentries as $t)
                 {
                    $option = '';
                    if(!in_array($t->task->client_id, config('config.unison_tax_client_id'))){
                         $option ='<a href="/support-task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>';
                    } 
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				 $option,
                                    'type'=>'tax',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->taskClient->full_name_with_company,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDateTime($t->submit_date),
									'due_date'=>'-',
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 
            }
        return view('task.load_user_time_entry_table', compact('datatable_heads','user_id','date','timeentries','task_datas'));
    }
    
    
      function loadUserFullTimeEntry($user_id,$startDate,$endDate){
 
                $datatable_heads = array(
                    trans('messages.option'),
                    trans('messages.title'),
                    trans('messages.client'),
                    trans('messages.sub').' '.trans('messages.client'),
                    trans('messages.description'),
                    'Status',
                    trans('messages.submit').' '.trans('messages.date'),
                    trans('messages.task').' '.trans('messages.due').' '.trans('messages.date'),
                    'Actual Hrs spent',
                    'Effective Hrs'
                );
                
                $startDate = Carbon::createFromFormat('m-d-Y',$startDate)->format('Y-m-d').' 05:00:00'; 
    	    	$endDate = Carbon::createFromFormat('m-d-Y',$endDate)->addDay()->format('Y-m-d').' 04:59:59'; 
          
            $user_access_type_q = \App\Profile::where('user_id',$user_id)->first();
            if($user_access_type_q->user_access_type ==1)
            {
                
                 $query = \App\TimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                 $timeentries = $query->get();
                 
                 foreach($timeentries as $t)
                 {
                     
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 	
            }
            elseif($user_access_type_q->user_access_type ==2)
            {
                 $taxquery = \App\TaxTimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                 $timeentries = $taxquery->get();
                 
                 foreach($timeentries as $t)
                 {
                     
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'tax',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 
            }
            elseif($user_access_type_q->user_access_type ==3)
            {
                
                  $query = \App\TimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                  $timeentries = $query->get();
                  $task_datas_tax=array();
                  $task_datas_account=array();
                 foreach($timeentries as $t)
                 {
                     
                    $task_datas_account[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 
                 
                 $taxquery =  \App\TimeEntries::with('task')->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate]);
                 $taxtimeentries = $taxquery->get();
                 
                 foreach($taxtimeentries as $t)
                 {
                     
                    $task_datas_tax[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'tax',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->taskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 
                 $task_datas=array_merge($task_datas_account, $task_datas_tax);
                 
            }
        return view('task.load_user_time_entry_table', compact('datatable_heads','user_id','date','timeentries','task_datas'));
    }
    function loadUserBilledTimeEntry($user_id,$date){
 
       
        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.title'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            trans('messages.description'),
            'Status',
            trans('messages.submit').' '.trans('messages.date'),
            trans('messages.task').' '.trans('messages.due').' '.trans('messages.date'),
            'Actual Hrs spent',
            'Effective Hrs'
           
        );
        
            $user_access_type_q = \App\Profile::where('user_id',$user_id)->first();
            $startDate = Carbon::createFromFormat('Y-m-d',$date)->format('Y-m-d').' 05:00:00'; 
            $endDate = Carbon::createFromFormat('Y-m-d',$date)->addDay()->format('Y-m-d').' 04:59:59'; 
                  
            if($user_access_type_q->user_access_type ==1)
            {
                
               
                 $timeentries =  \App\TimeEntries::select('time_entries.*')
                                ->join('tasks as t', 't.id', '=', 'time_entries.task_id')
                                ->leftJoin('acc_supporter as s', function ($join) {
                                    $join->on('s.task_id', '=', 't.id')
                                        ->on('s.user_id', '=', 'time_entries.user_id');
                                })
                                ->leftJoin('account_task_user_review as r', function ($join) {
                                    $join->on('r.task_id', '=', 't.id')
                                        ->on('r.user_id', '=', 'time_entries.user_id');
                                })
                                ->where('time_entries.user_id', $user_id)
                                ->whereBetween('time_entries.final_submit_date', [$startDate, $endDate])
                                ->whereRaw('COALESCE(s.billed, r.billed, t.billed) = 2') // ✅ Billable check (2)
                                ->with('task') // Keep task relationship for extra info
                                ->get();
               
                 foreach($timeentries as $t)
                 {
                 
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 	
            }
            elseif($user_access_type_q->user_access_type ==2)
            {
                 
                 $timeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                    //$q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                    $q->where('billed',2);
                 })->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate])->get();

                 foreach($timeentries as $t)
                 {
                     
                    $task_datas[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
            }
            elseif($user_access_type_q->user_access_type ==3)
            {
                $task_datas_tax=array();
                $task_datas_account=array();
                

                $timeentries = \App\TimeEntries::select('time_entries.*')
                                ->join('tasks as t', 't.id', '=', 'time_entries.task_id')
                                ->leftJoin('acc_supporter as s', function ($join) {
                                    $join->on('s.task_id', '=', 't.id')
                                        ->on('s.user_id', '=', 'time_entries.user_id');
                                })
                                ->leftJoin('account_task_user_review as r', function ($join) {
                                    $join->on('r.task_id', '=', 't.id')
                                        ->on('r.user_id', '=', 'time_entries.user_id');
                                })
                                ->where('time_entries.user_id', $user_id)
                                ->whereBetween('time_entries.final_submit_date', [$startDate, $endDate])
                                ->whereRaw('COALESCE(s.billed, r.billed, t.billed) = 2') // ✅ Billable check (2)
                                ->with('task') // Keep task relationship for extra info
                                ->get();
                


                  
                  $task_datas_tax=array();
                  $task_datas_account=array();
                 foreach($timeentries as $t)
                 { 
                    $task_datas_account[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'account',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
              
                 $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                    //$q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                    $q->where('billed',2);
                 })->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate])->get();
                 
                 foreach($taxtimeentries as $t)
                 {
                     
                    $task_datas_tax[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
                 $task_datas=array_merge($task_datas_account, $task_datas_tax);
                 
            }
        return view('task.load_user_time_entry_table', compact('datatable_heads','user_id','date','timeentries','task_datas'));
    }

     function loadUserUnbilledTimeEntry($user_id,$date){

        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.title'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            trans('messages.description'),
            'Status',
            trans('messages.submit').' '.trans('messages.date'),
            trans('messages.task').' '.trans('messages.due').' '.trans('messages.date'),
            'Actual Hrs spent',
            'Effective Hrs'
           
        );
        
            $user_access_type_q = \App\Profile::where('user_id',$user_id)->first();
            $startDate = Carbon::createFromFormat('Y-m-d',$date)->format('Y-m-d').' 05:00:00'; 
            $endDate = Carbon::createFromFormat('Y-m-d',$date)->addDay()->format('Y-m-d').' 04:59:59'; 
          
            if($user_access_type_q->user_access_type ==1)
            {
                
               
                 $timeentries = \App\TimeEntries::select('time_entries.*')
                                ->join('tasks as t', 't.id', '=', 'time_entries.task_id')
                                ->leftJoin('acc_supporter as s', function ($join) {
                                    $join->on('s.task_id', '=', 't.id')
                                        ->on('s.user_id', '=', 'time_entries.user_id');
                                })
                                ->leftJoin('account_task_user_review as r', function ($join) {
                                    $join->on('r.task_id', '=', 't.id')
                                        ->on('r.user_id', '=', 'time_entries.user_id');
                                })
                                ->where('time_entries.user_id', $user_id)
                                ->whereBetween('time_entries.final_submit_date', [$startDate, $endDate])
                                ->whereRaw('COALESCE(s.billed, r.billed, t.billed) = 1') // ✅ Billable check (2)
                                ->with('task') // Keep task relationship for extra info
                                ->get();
                
                 foreach($timeentries as $t)
                 {
                    $task_datas[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'account',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 	 
                 }
                 	
            }
            elseif($user_access_type_q->user_access_type ==2)
            {
             
                $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                  // $q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                  $q->where('billed',1);
                })->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate])->get();
                 
                 foreach($taxtimeentries as $t)
                 {          
                    $task_datas[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
            }
            elseif($user_access_type_q->user_access_type ==3)
            {
                $task_datas_tax=array();
                $task_datas_account=array();
            
                $timeentries = \App\TimeEntries::select('time_entries.*')
                                ->join('tasks as t', 't.id', '=', 'time_entries.task_id')
                                ->leftJoin('acc_supporter as s', function ($join) {
                                    $join->on('s.task_id', '=', 't.id')
                                        ->on('s.user_id', '=', 'time_entries.user_id');
                                })
                                ->leftJoin('account_task_user_review as r', function ($join) {
                                    $join->on('r.task_id', '=', 't.id')
                                        ->on('r.user_id', '=', 'time_entries.user_id');
                                })
                                ->where('time_entries.user_id', $user_id)
                                ->whereBetween('time_entries.final_submit_date', [$startDate, $endDate])
                                ->whereRaw('COALESCE(s.billed, r.billed, t.billed) = 1') // ✅ Billable check (1)
                                ->with('task') // Keep task relationship for extra info
                                ->get();

                 
                 foreach($timeentries as $t)
                 {
                     
                    $task_datas_account[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'account',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 	 
          
                 }
               
                 $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                    //$q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                    $q->where('billed',1);
                 })->where('user_id', $user_id)->whereBetween('final_submit_date', [$startDate,$endDate])->get();
                  
                 foreach($taxtimeentries as $t)
                 {
                     
                    $task_datas_tax[] =array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'taxtask',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        	
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
                 $task_datas=array_merge($task_datas_account, $task_datas_tax);
                 
            }
        return view('task.load_user_time_entry_table', compact('datatable_heads','user_id','date','timeentries','task_datas'));
    }
    function loadUserMonthBilledTimeEntry($type,$user_id,$all_Month){
      
        $start_count_month1 =  Carbon::parse(date('Y-m-d',strtotime($all_Month)));
        $start_count_month1 = $start_count_month1->startOfMonth();  
        $start_Date_month_search  = Carbon::parse($start_count_month1);
        $start_Date_month_search = Carbon::createFromFormat('Y-m-d H:i:s',$start_Date_month_search)->format('Y-m-d').' 05:00:00'; 

        $end_count_month1 =  Carbon::parse(date('Y-m-d',strtotime($all_Month)));
        $end_count_month1 = $end_count_month1->endOfMonth();  
        $end_Date_month_search  = Carbon::parse($end_count_month1);
        $end_Date_month_search = Carbon::createFromFormat('Y-m-d H:i:s',$end_Date_month_search)->addDay()->format('Y-m-d').' 04:59:59'; 
        
        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.title'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            trans('messages.description'),
            'Status',
            trans('messages.submit').' '.trans('messages.date'),
            trans('messages.task').' '.trans('messages.due').' '.trans('messages.date'),
            'Actual Hrs spent',
            'Effective Hrs'
           
        );
        
            $user_access_type_q = \App\Profile::where('user_id',$user_id)->first();
                  
            if($user_access_type_q->user_access_type ==1)
            {
                 if($type=='billed')
                 {
                    $timeentries = \App\TimeEntries::select('time_entries.*')
                                    ->join('tasks as t', 't.id', '=', 'time_entries.task_id')

                                    ->leftJoin('account_task_user_review as r', function ($join) {
                                        $join->on('r.task_id', '=', 't.id')
                                            ->on('r.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->leftJoin('acc_supporter as s', function ($join) {
                                        $join->on('s.task_id', '=', 't.id')
                                            ->on('s.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->where('time_entries.user_id', $user_id)
                                    ->whereBetween('time_entries.final_submit_date', [
                                        $start_Date_month_search,
                                        $end_Date_month_search
                                    ])

                                    ->where(function ($q) {

                                        // ✅ CASE 1: time entry user = task owner → task.billed
                                        $q->where(function ($q1) {
                                            $q1->whereColumn('t.user_id', 'time_entries.user_id')
                                            ->where('t.billed', 2);
                                        })

                                        // ✅ CASE 2: time entry user ≠ task owner
                                        ->orWhere(function ($q2) {
                                            $q2->whereColumn('t.user_id', '!=', 'time_entries.user_id')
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

                                                    // fallback to task billed
                                                    ->orWhere(function ($y) {
                                                        $y->whereNull('r.billed')
                                                        ->whereNull('s.billed')
                                                        ->where('t.billed', 2);
                                                    });
                                            });
                                        });
                                    })

                                    ->with('task')
                                    ->get();


                 }
                 elseif($type=='unbilled')
                 {
                    $timeentries = \App\TimeEntries::select('time_entries.*')
                                    ->join('tasks as t', 't.id', '=', 'time_entries.task_id')

                                    ->leftJoin('account_task_user_review as r', function ($join) {
                                        $join->on('r.task_id', '=', 't.id')
                                            ->on('r.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->leftJoin('acc_supporter as s', function ($join) {
                                        $join->on('s.task_id', '=', 't.id')
                                            ->on('s.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->where('time_entries.user_id', $user_id)
                                    ->whereBetween('time_entries.final_submit_date', [
                                        $start_Date_month_search,
                                        $end_Date_month_search
                                    ])

                                    ->where(function ($q) {

                                        // ✅ CASE 1: time entry user = task owner → task.billed
                                        $q->where(function ($q1) {
                                            $q1->whereColumn('t.user_id', 'time_entries.user_id')
                                            ->where('t.billed', 1);
                                        })

                                        // ✅ CASE 2: time entry user ≠ task owner
                                        ->orWhere(function ($q2) {
                                            $q2->whereColumn('t.user_id', '!=', 'time_entries.user_id')
                                            ->where(function ($x) {

                                                    // review billed
                                                    $x->where(function ($y) {
                                                        $y->whereNotNull('r.billed')
                                                        ->where('r.billed', 1);
                                                    })

                                                    // supporter billed
                                                    ->orWhere(function ($y) {
                                                        $y->whereNull('r.billed')
                                                        ->whereNotNull('s.billed')
                                                        ->where('s.billed', 1);
                                                    })

                                                    // fallback to task billed
                                                    ->orWhere(function ($y) {
                                                        $y->whereNull('r.billed')
                                                        ->whereNull('s.billed')
                                                        ->where('t.billed', 1);
                                                    });
                                            });
                                        });
                                    })

                                    ->with('task')
                                    ->get();

                 }

                 foreach($timeentries as $t)
                 {
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 	
            }
            elseif($user_access_type_q->user_access_type ==2)
            {
                 if($type=='billed')
                 {
                    $timeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                     }
                 elseif($type=='unbilled')
                 {
                    $timeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }
              
                 foreach($timeentries as $t)
                 { 
                    $task_datas[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
            }
            elseif($user_access_type_q->user_access_type ==3)
            {
              
               
                if($type=='billed')
                {
                   $timeentries = \App\TimeEntries::select('time_entries.*')
                                    ->join('tasks as t', 't.id', '=', 'time_entries.task_id')

                                    ->leftJoin('account_task_user_review as r', function ($join) {
                                        $join->on('r.task_id', '=', 't.id')
                                            ->on('r.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->leftJoin('acc_supporter as s', function ($join) {
                                        $join->on('s.task_id', '=', 't.id')
                                            ->on('s.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->where('time_entries.user_id', $user_id)
                                    ->whereBetween('time_entries.final_submit_date', [
                                        $start_Date_month_search,
                                        $end_Date_month_search
                                    ])

                                    ->where(function ($q) {

                                        // ✅ CASE 1: time entry user = task owner → task.billed
                                        $q->where(function ($q1) {
                                            $q1->whereColumn('t.user_id', 'time_entries.user_id')
                                            ->where('t.billed', 2);
                                        })

                                        // ✅ CASE 2: time entry user ≠ task owner
                                        ->orWhere(function ($q2) {
                                            $q2->whereColumn('t.user_id', '!=', 'time_entries.user_id')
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

                                                    // fallback to task billed
                                                    ->orWhere(function ($y) {
                                                        $y->whereNull('r.billed')
                                                        ->whereNull('s.billed')
                                                        ->where('t.billed', 2);
                                                    });
                                            });
                                        });
                                    })

                                    ->with('task')
                                    ->get();


                }
                elseif($type=='unbilled')
                {
                    $timeentries = \App\TimeEntries::select('time_entries.*')
                                    ->join('tasks as t', 't.id', '=', 'time_entries.task_id')

                                    ->leftJoin('account_task_user_review as r', function ($join) {
                                        $join->on('r.task_id', '=', 't.id')
                                            ->on('r.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->leftJoin('acc_supporter as s', function ($join) {
                                        $join->on('s.task_id', '=', 't.id')
                                            ->on('s.user_id', '=', 'time_entries.user_id');
                                    })

                                    ->where('time_entries.user_id', $user_id)
                                    ->whereBetween('time_entries.final_submit_date', [
                                        $start_Date_month_search,
                                        $end_Date_month_search
                                    ])

                                    ->where(function ($q) {

                                        // ✅ CASE 1: time entry user = task owner → task.billed
                                        $q->where(function ($q1) {
                                            $q1->whereColumn('t.user_id', 'time_entries.user_id')
                                            ->where('t.billed', 1);
                                        })

                                        // ✅ CASE 2: time entry user ≠ task owner
                                        ->orWhere(function ($q2) {
                                            $q2->whereColumn('t.user_id', '!=', 'time_entries.user_id')
                                            ->where(function ($x) {

                                                    // review billed
                                                    $x->where(function ($y) {
                                                        $y->whereNotNull('r.billed')
                                                        ->where('r.billed', 1);
                                                    })

                                                    // supporter billed
                                                    ->orWhere(function ($y) {
                                                        $y->whereNull('r.billed')
                                                        ->whereNotNull('s.billed')
                                                        ->where('s.billed', 1);
                                                    })

                                                    // fallback to task billed
                                                    ->orWhere(function ($y) {
                                                        $y->whereNull('r.billed')
                                                        ->whereNull('s.billed')
                                                        ->where('t.billed', 1);
                                                    });
                                            });
                                        });
                                    })

                                    ->with('task')
                                    ->get();


                }

                  $task_datas_tax=array();
                  $task_datas_account=array();
                 foreach($timeentries as $t)
                 {
                    $task_datas_account[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'account',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                
                 if($type=='billed')
                 {
                    $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                       // $q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                       $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                     }
                 elseif($type=='unbilled')
                 {
                    $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }                 
                 foreach($taxtimeentries as $t)
                 { 
                    $task_datas_tax[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
                 $task_datas=array_merge($task_datas_account, $task_datas_tax);
                 
            }
        return view('task.load_user_time_entry_table', compact('datatable_heads','user_id','date','timeentries','task_datas'));
    }
    function loadTotalMonthsTimeEntry($type,$user_id,$month_start,$month_end)
    {
        $start_count_month1 =  Carbon::parse(date('Y-m-d',strtotime($month_start)));
        $start_count_month1 = $start_count_month1->startOfMonth();  
        $start_Date_month_search  = Carbon::parse($start_count_month1);
        $start_Date_month_search = Carbon::createFromFormat('Y-m-d H:i:s',$start_Date_month_search)->format('Y-m-d').' 05:00:00'; 
        $end_count_month1 =  Carbon::parse(date('Y-m-d',strtotime($month_end)));
        $end_count_month1 = $end_count_month1->endOfMonth();  
        $end_Date_month_search  = Carbon::parse($end_count_month1);
        $end_Date_month_search = Carbon::createFromFormat('Y-m-d H:i:s',$end_Date_month_search)->addDay()->format('Y-m-d').' 04:59:59'; 

        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.title'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            trans('messages.description'),
            'Status',
            trans('messages.submit').' '.trans('messages.date'),
            trans('messages.task').' '.trans('messages.due').' '.trans('messages.date'),
            'Actual Hrs spent',
            'Effective Hrs'
           
        );
        
            $user_access_type_q = \App\Profile::where('user_id',$user_id)->first();
           
            if($user_access_type_q->user_access_type ==1)
            {
                
                 if($type=='billed')
                 {
                   
                    $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                        $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }
                 elseif($type=='unbilled')
                 {
                    $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                        $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }

                 foreach($timeentries as $t)
                 {
                 
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 	
            }
            elseif($user_access_type_q->user_access_type ==2)
            {
               
                 if($type=='billed')
                 {
                    $timeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }
                 elseif($type=='unbilled')
                 {
                    $timeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }
                 
                 foreach($timeentries as $t)
                 {      
                    $task_datas[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
            }
            elseif($user_access_type_q->user_access_type ==3)
            {
                $task_datas_tax=array();
                $task_datas_account=array();
                
               
                if($type=='billed')
                {
                   $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                       $q->where('billed',2);
                    })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                }
                elseif($type=='unbilled')
                {
                   $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                       $q->where('billed',1);
                    })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                }

                  $task_datas_tax=array();
                  $task_datas_account=array();
                 foreach($timeentries as $t)
                 {   
                    $task_datas_account[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'account',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
              
                 if($type=='billed')
                 {
                    $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                       // $q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                       $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                     }
                 elseif($type=='unbilled')
                 {
                    $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                       // $q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                       $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }                 
                 foreach($taxtimeentries as $t)
                 {
                     
                    $task_datas_tax[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
                 $task_datas=array_merge($task_datas_account, $task_datas_tax);
                 
            }
        return view('task.load_user_time_entry_table', compact('datatable_heads','user_id','date','timeentries','task_datas'));
    }
    function loadTotalDateTimeEntry($type,$user_id,$date_start,$date_end)
    {
        $start_Date_month_search = Carbon::createFromFormat('m-d-Y',$date_start)->format('Y-m-d').' 05:00:00'; 
        $end_Date_month_search = Carbon::createFromFormat('m-d-Y',$date_end)->addDay()->format('Y-m-d').' 04:59:59'; 
       
        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.title'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            trans('messages.description'),
            'Status',
            trans('messages.submit').' '.trans('messages.date'),
            trans('messages.task').' '.trans('messages.due').' '.trans('messages.date'),
            'Actual Hrs spent',
            'Effective Hrs'
           
        );
        
            $user_access_type_q = \App\Profile::where('user_id',$user_id)->first();
          
            if($user_access_type_q->user_access_type ==1)
            {
                
                 if($type=='billed')
                 {
                   
                    $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                        $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }
                 elseif($type=='unbilled')
                 {
                    $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                        $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }

                 foreach($timeentries as $t)
                 {
                 
                    $task_datas[] = array(
                                    'action'=>'<div class="btn-group btn-group-xs">'.
                    				'<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                                    'type'=>'account',
                                    'task_id'=>$t->task->id,
									'title'=>$t->task->title,
									'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
									'tasksubclient'=>$t->task->TaskSubClient->name,
									'description' => $t->task->description,
									'task_status' => ($t->task_status) ? $t->task_status : '-',
									'final_submit_date'=>showDate($t->final_submit_date),
									'due_date'=>showDate($t->task->due_date),
									'actual_hour'=>round($t->actual_hour,2),
									'hour'=>round($t->hour,2),
									);	 
                 }
                 	
            }
            elseif($user_access_type_q->user_access_type ==2)
            {
                 if($type=='billed')
                 {
                   
                    $timeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }
                 elseif($type=='unbilled')
                 {
                    $timeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                }
                 
                 foreach($timeentries as $t)
                 {
                    $task_datas[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
            }
            elseif($user_access_type_q->user_access_type ==3)
            {
                $task_datas_tax=array();
                $task_datas_account=array();
              
               
                if($type=='billed')
                {
                   $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                       $q->where('billed',2);
                    })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                }
                elseif($type=='unbilled')
                {
                   $timeentries = \App\TimeEntries::with('task')->whereHas('task',function($q){
                       $q->where('billed',1);
                    })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                }
               
                  $task_datas_tax=array();
                  $task_datas_account=array();
                 foreach($timeentries as $t)
                 {
                    $task_datas_account[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/task/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'account',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
              
                 if($type=='billed')
                 {
                    $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                       // $q->whereNotIn('tax_tasks.client_id',config('config.unison_client_id'));
                       $q->where('billed',2);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                     }
                 elseif($type=='unbilled')
                 {
                    $taxtimeentries = \App\TaxTimeEntries::with('task')->whereHas('task',function($q){
                        //$q->whereIn('tax_tasks.client_id',config('config.unison_client_id'));
                        $q->where('billed',1);
                     })->where('user_id', $user_id)->whereBetween('final_submit_date', [$start_Date_month_search,$end_Date_month_search])->get();
                 }                 
                 foreach($taxtimeentries as $t)
                 {
                    $task_datas_tax[] = array(
                        'action'=>'<div class="btn-group btn-group-xs">'.
                        '<a href="/taxtask/'.$t->task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
                        'type'=>'tax',
                        'task_id'=>$t->task->id,
                        'title'=>$t->task->title,
                        'taskclient'=>$t->task->TaskClient->full_name_with_company,//$t->client_id,//$t->TaskClient->full_name_with_company,
                        'tasksubclient'=>$t->task->TaskSubClient->name,
                        'description' => $t->task->description,
                        'task_status' => ($t->task_status) ? $t->task_status : '-',
                        'final_submit_date'=>showDate($t->final_submit_date),
                        'due_date'=>showDate($t->task->due_date),
                        'actual_hour'=>round($t->actual_hour,2),
                        'hour'=>round($t->hour,2),
                        );	 
                 }
                 
                 $task_datas=array_merge($task_datas_account, $task_datas_tax);
            }
        return view('task.load_user_time_entry_table', compact('datatable_heads','user_id','date','timeentries','task_datas'));
    }
   
    function loadDataFromGraph($manager_name, $status_name,$month_start,$month_end){
        $manager_name = $manager_name;
        $status_value = $status_name;
        $territoryHeadIds = getTerritoryHeadUserIds();
		$query = \App\User::whereHas('profile',function($qry){$qry->whereIn('user_access_type',[2,3]); });
		$query->whereIn('id',$territoryHeadIds);
		$managers = $query->get()->pluck('full_name','id')->all();
        $tasks = $spendrecord = array();
        $datatable_heads = array(
            trans('messages.option'),
            trans('messages.client'),
            trans('messages.sub').' '.trans('messages.client'),
            'Charge',
            trans('messages.status'),
            trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),
            trans('messages.priority'),
            trans('messages.receive').' '.trans('messages.date'),
            trans('messages.due').' '.trans('messages.date'),
            trans('messages.complete').' '.trans('messages.date'),
            trans('messages.preparer').' '.trans('messages.user'),
            trans('messages.reviewer').' '.trans('messages.user'),
            trans('messages.year'),
            'Spending Hrs.',
            
        );
       
        if(array_search($manager_name, $managers)){
            $manager_id = array_search($manager_name, $managers); 
            $manager_ids = \App\TeamUser::groupBy('user_id')->where('team_leader_id',$manager_id)->pluck('user_id','id')->all();
            array_push($manager_ids, $manager_id);
            $completed_stage = config('config.completed_stage');
            $onhold_stage = config('config.onhold_stage');
            $spendrecord = \DB::table("tax_time_entries")
					->select(\DB::raw("SUM(hour) as hours, task_id"))
					->groupBy(\DB::raw("task_id"))
					->get();
            switch($status_value){
                case 'Completed':
                    $tasks =  \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->whereIn('task_status_id',$completed_stage)->where(function($q) use($manager_ids){
                        $q->whereIn('manager_id', $manager_ids)->orWhereIn('territory_head_id',$manager_ids);
                    })->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
					})->whereBetween('created_at',[$month_start, $month_end])->get();
                    break;
                case 'In Progress':
                    $tasks =  \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->whereNotIn('task_status_id',$completed_stage)->whereNotIn('task_status_id',$onhold_stage)->where(function($q) use($manager_ids){
                        $q->whereIn('manager_id', $manager_ids)->orWhereIn('territory_head_id',$manager_ids);
                    })->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
					})->whereBetween('created_at',[$month_start, $month_end])->get();
                    break;
                case 'On Hold':
                    $tasks =  \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->whereIn('task_status_id',$onhold_stage)->where(function($q) use($manager_ids){
                        $q->whereIn('manager_id', $manager_ids)->orWhereIn('territory_head_id',$manager_ids);
                    })->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
					})->whereBetween('created_at',[$month_start, $month_end])->get();
                    break;
                case 'Delayed':
                    array_push($datatable_heads, 'Delay days');
                    $tasks = \App\TaxTask::whereNotIn('client_id', config('config.unison_tax_practice_client_id'))->whereNotIn('subclient_id',config('config.unison_tax_practice_sub_client_id'))->where(function($q) use($manager_ids){
                        $q->whereIn('manager_id', $manager_ids)->orWhereIn('territory_head_id',$manager_ids);
                    })->where(function ($query) use($completed_stage){
                        $query->where(function ($q) use($completed_stage){
                             $q->whereNotIn('task_status_id',$completed_stage)->whereRaw('due_date < CURDATE()');
                        })->orWhereRaw('complete_date > due_date');
                    })->whereHas('taskSubClient', function ($query) {
						$query->whereNotIn('name',config('config.unison_tax_practice_subclient_name'));
					})->whereBetween('created_at',[$month_start, $month_end])->get();
                    break;    
            }
        }

        return view('loaddatatable', compact('status_value','manager_name', 'manager_id', 'tasks','datatable_heads', 'spendrecord'));
    }
}
