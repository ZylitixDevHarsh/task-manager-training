<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\TimeEntries;
use App\TimeEntriesTransactions;
use App\TaxTimeEntries;
use App\TaxTimeEntriesTransactions;
use Carbon\Carbon;
use DB;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\TrackActiveSessions::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')
        //          ->hourly();
       
        $schedule->call(function(){
            /*
            $users =  \App\User::whereNotNull('due_date')->whereDate('due_date','<', \DB::raw('curdate()'))->where('status','active')->get();
            foreach($users as $user){
                $userR = \App\User::find($user->id);
                $userR->status = 'banned';
                $userR->save();
            }
            */
        });
        
        $schedule->call(function(){
             $timeTransactions =  TimeEntriesTransactions::where(function($q) {
                $q->where('end_date', null)
                  ->orWhere('end_date', '');
            })->whereDate('submit_date','<', \DB::raw('curdate()'))->get();
            foreach($timeTransactions as $t){
                $finishTime = date('Y-m-d 23:30:00',strtotime($t->submit_date));
                $finishTime = Carbon::parse($finishTime);
                $startTime = Carbon::parse($t->submit_date);
                $totalDuration = $finishTime->diffInSeconds($startTime);
                $pausehour = $totalDuration / 3600;
                $pausehour = round($pausehour, 2);
                $t->hour = $pausehour;
                $t->end_date = $finishTime; 
                $t->updated_at = Carbon::now();
                $t->save();
                $timerRun = TimeEntries::where([
                    ['id', $t->time_entries_id]
                    ])->first();
                $timerRun->hour = $timerRun->hour + $pausehour;
                $timerRun->actual_hour = $timerRun->actual_hour + $pausehour;
                $timerRun->is_pause = null;
                $timerRun->is_submited = 1;
                $timerRun->final_submit_date = $finishTime;
                $timerRun->updated_at = Carbon::now();
                $timerRun->save();
            }
            $timePauseTransactions = TimeEntries::where([
                    ['is_submited', '=', 0],
					['final_submit_date', '=', null],
					['is_pause', '=', 1]
                ])->get();
            foreach($timePauseTransactions as $t){
                $startTime = Carbon::parse($t->submit_date);
                $actualSeconds = $t->actual_hour * 3600;
                $finishTime = Carbon::parse($t->submit_date)->addSeconds($actualSeconds)->format('Y-m-d H:i:s');
                $t->final_submit_date = $finishTime; 
                $t->is_submited = 1;
                $t->is_pause = NULL;
                $t->updated_at = Carbon::now();
                $t->save();
            }
            $timeT = count($timeTransactions);
         
            DB::table('testing')->insert(['name' => 'jatinTEST--'.$timeT, 'description' => 'Unison Globus '. date("d-m-Y h:i:s")]);
        });
         $schedule->call(function () {
          
            DB::table('testing')->insert(['name' => 'johnexamplecom', 'description' => 'Its not about time '. date("d-m-Y h:i:s")]);
        });
        
        /****
         * For Tax Task auto End after midnight.
         */
        $schedule->call(function(){
             $timeTransactions =  TaxTimeEntriesTransactions::where(function($q) {
                $q->where('end_date', null)
                  ->orWhere('end_date', '');
            })->whereDate('submit_date','<', \DB::raw('curdate()'))->get();
            foreach($timeTransactions as $t){
                $finishTime = date('Y-m-d 23:30:00',strtotime($t->submit_date));
                $finishTime = Carbon::parse($finishTime);
                $startTime = Carbon::parse($t->submit_date);
                $totalDuration = $finishTime->diffInSeconds($startTime);
                $pausehour = $totalDuration / 3600;
                $pausehour = round($pausehour, 2);
                $t->hour = $pausehour;
                $t->end_date = $finishTime; 
                $t->updated_at = Carbon::now();
                $t->save();
                $timerRun = TaxTimeEntries::where([
                    ['id', $t->time_entries_id]
                    ])->first();
                $timerRun->hour = $timerRun->hour + $pausehour;
                $timerRun->actual_hour = $timerRun->actual_hour + $pausehour;
                $timerRun->is_pause = null;
                $timerRun->is_submited = 1;
                $timerRun->final_submit_date = $finishTime;
                $timerRun->updated_at = Carbon::now();
                $timerRun->save();
            }
            $timePauseTransactions = TaxTimeEntries::where([
                    ['is_submited', '=', 0],
					['final_submit_date', '=', null],
					['is_pause', '=', 1]
                ])->get();
            foreach($timePauseTransactions as $t){
                $startTime = Carbon::parse($t->submit_date);
                $actualSeconds = $t->actual_hour * 3600;
                $finishTime = Carbon::parse($t->submit_date)->addSeconds($actualSeconds)->format('Y-m-d H:i:s');
                $t->final_submit_date = $finishTime; 
                $t->is_submited = 1;
                $t->is_pause = NULL;
                $t->updated_at = Carbon::now();
                $t->save();
            }
            $timeT = count($timeTransactions) + count($timePauseTransactions);
         
            DB::table('testing')->insert(['name' => 'jatinTAX--'.$timeT, 'description' => 'Unison Globus Tax'. date("d-m-Y h:i:s")]);
        });
                $schedule->call(function () {
            $dt = Carbon::now();
            
            $taskRecurring = TaskRecurring::with('taskorigin')->with('tasklast')->where('isActive', 1)->whereRaw('"'.$dt.'" between `recurring_start_date` and `recurring_end_date`')->get();
           
            foreach($taskRecurring as $t){
                $dataOfTask = array();
                            
                $dataOfTask['task_category_id'] = $t->taskorigin->task_category_id;
                $dataOfTask['task_priority_id'] = $t->taskorigin->task_priority_id;
                $dataOfTask['task_status_id'] = 1; /*** InProcess Status */
                $dataOfTask['task_frequency_id'] = 1; /*** None Frequency */
                $dataOfTask['client_id'] = $t->client_id;
                $dataOfTask['subclient_id'] = $t->subclient_id;
                $dataOfTask['title'] = $t->task_title;
                $dataOfTask['description'] = $t->taskorigin->description;
                $dataOfTask['revenue'] = $t->taskorigin->revenue;
                $dataOfTask['wrkhours'] = $t->taskorigin->wrkhours;
                $dataOfTask['user_id'] = $t->user_id;
                $dataOfTask['type'] = 'Auto';

                $task = new \App\Task; /** create new task */
                
                 /** check Last task is completed */
                
                $user_ids = array(); /*** Assign user get from original task */
                $taskorigin_detail = \App\Task::find($t->origin_task_id);
                foreach($taskorigin_detail->user as $user){
                    $user_ids[] = $user->id;
                }
                foreach($taskorigin_detail->user_review as $user){
                    $review_user_ids[] = $user->id;
                }
                /***** Custom fields data duplicate from original task */
                $col_ids = getCustomColId('task-form');
                $values = fetchCustomValues('task-form');
                $custom_data = array();
                $id = $t->origin_task_id;
                foreach($col_ids as $col_id){
                    $col_detail = \App\CustomField::find($col_id);
                    $col_name = $col_detail->name; 
                    $custom_data[$col_name] = array();
                    array_push($custom_data[$col_name],isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
                }
                
                switch($t->taskfrequency->name){
                    case 'Daily':
                        $timestamp = time();
                        if(date('D', $timestamp) != 'Sat' && date('D', $timestamp) != 'Sun'){
                            $dataOfTask['period_start_date'] = date('Y-m-d');
                            $dataOfTask['period_end_date'] = date('Y-m-d');
                            $dataOfTask['receive_date'] = date('Y-m-d');
                            $dataOfTask['due_date'] = date('Y-m-d');
                            $dataOfTask['start_date'] = date('Y-m-d');
                             
                            $dataOfTask['user_id'] = $t->user_id;
                            $status_is_last = 0;
                            if($t->last_task_id){
                                $lastTaskStatusid = $t->tasklast->task_status_id; /** check Last task is completed */
                                $status = \App\TaskStatus::find($lastTaskStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }elseif($t->last_task_id == NULL){
                               
                                $taskoriginStatusid = $t->taskorigin->task_status_id; /** check original task is completed */
                                $status = \App\TaskStatus::find($taskoriginStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }
                            if($status_is_last==1){
                                $task->user_id = $t->user_id;
                                $task->fill($dataOfTask);
                                $task->save();
                                
                                $task->user()->sync($user_ids);
                                $task->user_review()->sync($review_user_ids);
                                storeCustomField('task-form',$task->id, $custom_data);
                                /*** Store new records in recurring database */
                                $taskRecurring = TaskRecurring::find($t->id);
                                $taskRecurring->last_task_id = $task->id;
                                $taskRecurring->save();
                              //  DB::table('testing')->insert(['name' => 'johnexamplecom', 'description' => $t->id.' Daily '. date("d-m-Y h:i:s")]);
                            }
                        }
                    break;
                    case 'Weekly':
                        $timestamp = time();
                        if(date('D', $timestamp) === 'Mon'){
                            $startdate = Carbon::now()->format('Y-m-d');
                            $enddate = Carbon::now()->addDays(6);
                            $dataOfTask['period_start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['period_end_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['receive_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['due_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['user_id'] = $t->user_id;
                            $status_is_last = 0;
                            if($t->last_task_id){
                                $lastTaskStatusid = $t->tasklast->task_status_id; /** check Last task is completed */
                                $status = \App\TaskStatus::find($lastTaskStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }elseif($t->last_task_id == NULL){
                               $taskoriginStatusid = $t->taskorigin->task_status_id; /** check original task is completed */
                                $status = \App\TaskStatus::find($taskoriginStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }
                            if($status_is_last==1){
                                $task->fill($dataOfTask);
                                $task->save();
                                
                                $task->user()->sync($user_ids);
                                storeCustomField('task-form',$task->id, $custom_data);
                                /*** Store new records in recurring database */
                                $taskRecurring = TaskRecurring::find($t->id);
                                $taskRecurring->last_task_id = $task->id;
                                $taskRecurring->save();
                              //  DB::table('testing')->insert(['name' => 'johnexamplecom', 'description' => $t->id.' Weekly '. date("d-m-Y h:i:s")]);
                            }
                        } 
                            

                    break;
                    case 'Biweekly':
                        $timestamp = time();
                        if(date('j', $timestamp) === '1') {
                            $startdate = Carbon::now()->format('Y-m-d');
                            $enddate = Carbon::now()->format('Y-m-15');
                           
                            $dataOfTask['period_start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['period_end_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['receive_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['due_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['user_id'] = $t->user_id;
                            $status_is_last = 0;
                            if($t->last_task_id){
                                $lastTaskStatusid = $t->tasklast->task_status_id; /** check Last task is completed */
                                $status = \App\TaskStatus::find($lastTaskStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }elseif($t->last_task_id == NULL){
                                $taskoriginStatusid = $t->taskorigin->task_status_id; /** check original task is completed */
                                $status = \App\TaskStatus::find($taskoriginStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }
                            if($status_is_last==1){
                                $task->fill($dataOfTask);
                                $task->save();
                               
                                $task->user()->sync($user_ids);
                                storeCustomField('task-form',$task->id, $custom_data);
                                /*** Store new records in recurring database */
                                $taskRecurring = TaskRecurring::find($t->id);
                                $taskRecurring->last_task_id = $task->id;
                                $taskRecurring->save();
                                //DB::table('testing')->insert(['name' => 'johnexamplecom', 'description' => $t->id.' Biweekly '. date("d-m-Y h:i:s")]);
                            }
                            
                        }elseif(date('j', $timestamp) === '16') {
                            $startdate = Carbon::now()->format('Y-m-16');
                            $enddate = Carbon::now()->format('Y-m-t');
                            
                            $dataOfTask['period_start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['period_end_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['receive_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['due_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['user_id'] = $t->user_id;
                            $status_is_last = 0;
                            if($t->last_task_id){
                                $lastTaskStatusid = $t->tasklast->task_status_id; /** check Last task is completed */
                                $status = \App\TaskStatus::find($lastTaskStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }elseif($t->last_task_id == NULL){
                                $taskoriginStatusid = $t->taskorigin->task_status_id; /** check original task is completed */
                                $status = \App\TaskStatus::find($taskoriginStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }
                            if($status_is_last==1){
                                $task->fill($dataOfTask);
                                $task->save();
                                
                                $task->user()->sync($user_ids);
                                storeCustomField('task-form',$task->id, $custom_data);
                                /*** Store new records in recurring database */
                                $taskRecurring = TaskRecurring::find($t->id);
                                $taskRecurring->last_task_id = $task->id;
                                $taskRecurring->save();
                              //  DB::table('testing')->insert(['name' => 'johnexamplecom', 'description' => $t->id.' Biweekly '. date("d-m-Y h:i:s")]);
                            }
                        }

                    break;

                     case 'Monthly':
                        $timestamp = time();
                      //  if(date('j', $timestamp) === '1') {
                            $startdate = Carbon::now()->format('Y-m-01');
                            $enddate = Carbon::now()->format('Y-m-t');

                            $dataOfTask['period_start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['period_end_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['receive_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['due_date'] = date('Y-m-d',strtotime($enddate));
                            $dataOfTask['start_date'] = date('Y-m-d',strtotime($startdate));
                            $dataOfTask['user_id'] = $t->user_id;
                            $status_is_last = 0;

                            if($t->last_task_id){
                                $lastTaskStatusid = $t->tasklast->task_status_id; /** check Last task is completed */
                                $status = \App\TaskStatus::find($lastTaskStatusid);
                                $last_due_date = date('Y-m',strtotime($t->tasklast->due_date));
                                $last_month_date = date('Y-m', strtotime('last month'));
                                if($status->is_last && $last_due_date==$last_month_date){
                                    $status_is_last = 1;
                                }
                            }elseif($t->last_task_id == NULL){
                                $taskoriginStatusid = $t->taskorigin->task_status_id; /** check original task is completed */
                                $status = \App\TaskStatus::find($taskoriginStatusid);
                                if($status->is_last){
                                    $status_is_last = 1;
                                }
                            }
                            if($status_is_last==1){
                                $task->fill($dataOfTask);
                                $task->save();
                                
                                $task->user()->sync($user_ids);
                                storeCustomField('task-form',$task->id, $custom_data);
                                /*** Store new records in recurring database */
                                $taskRecurring = TaskRecurring::find($t->id);
                                $taskRecurring->last_task_id = $task->id;
                                $taskRecurring->save();
                               // DB::table('testing')->insert(['name' => 'johnexamplecomMonthly', 'description' => $t->id.' Monthly '. date("d-m-Y h:i:s")]);
                            }
                       // }

                    break;
                    case 'Quarterly':
                    
                    break;
                    case 'Half Yearly':
                    
                    break;
                    case 'Yearly':
                    
                    break;
                }
            }
        });
    }

    /**
     * Register the Closure based commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        require base_path('routes/console.php');
    }

    protected function stopAutoTaskTimer(){
        /*$body = '<p>Running Successfully! <br> '.date("d-m-Y h:i:s").'</p>';
        \Mail::send('emails.email', compact('body'), function($message){
            $message->to('noreply@task.initor-global.co.uk')->subject('Cron JOB RUNNING');
        });*/
        $timeTransactions =  TimeEntriesTransactions::where(function($q) {
            $q->where('end_date', null)
              ->orWhere('end_date', '');
        })->whereDate('submit_date','<', \DB::raw('curdate()'))->get();
        foreach($timeTransactions as $t){
            $finishTime = date('Y-m-d 23:30:00',strtotime($t->submit_date));
            $finishTime = Carbon::parse($finishTime);
            $startTime = Carbon::parse($t->submit_date);
            $totalDuration = $finishTime->diffInSeconds($startTime);
            $pausehour = $totalDuration / 3600;
            $pausehour = round($pausehour, 2);
            $t->hour = $pausehour;
            $t->end_date = $finishTime; 
            $t->updated_at = Carbon::now();
            $t->save();
            $timerRun = TimeEntries::where([
                ['id', $t->time_entries_id]
                ])->first();
            $timerRun->hour = $timerRun->hour + $pausehour;
            $timerRun->actual_hour = $timerRun->actual_hour + $pausehour;
            $timerRun->is_pause = null;
            $timerRun->is_submited = 1;
            $timerRun->final_submit_date = $finishTime;
            $timerRun->updated_at = Carbon::now();
            $timerRun->save();
        }
      /* $schedule->call(function () {
            DB::table('testing')->insert(['name' => 'jatin', 'description' => 'Its about time '. date("d-m-Y h:i:s")]);
        });*/
       //return 'ok';   

    }
}
