<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Entrust;
use Carbon\Carbon;

trait BasicController {

    public function logActivity($data) {
    	$data['user_id'] = isset($data['user_id']) ? $data['user_id'] : ((\Auth::guard('customclient')->check()) ? \Auth::guard('customclient')->user()->id : ((\Auth::check()) ? \Auth::user()->id : null));
    	$data['ip'] = \Request::getClientIp();
        $data['secondary_id'] = isset($data['secondary_id']) ? $data['secondary_id'] : null;
        $data['user_agent'] = \Request::header('User-Agent');
        if(config('config.enable_activity_log'))
    	$activity = \App\Activity::create($data);
    }
    
    public function logEmail($data){
        $data['to_address'] = $data['to'];
        unset($data['to']);
        $data['from_address'] = config('mail.from.address');
        if(config('config.enable_email_log'))
        \App\Email::create($data);
    }

    public function getRunningSecond($task_id){
        $object = new \stdClass();
        $tt = new \stdClass();
        $time_entries = \App\TimeEntries::where([
			['task_id',$task_id],
			['user_id',\Auth::user()->id],
			['is_submited',0],
			['final_submit_date',null]
			])->with('timeentriestransactions')->first();
        $object->seconds = 0;
        $object->ispause = 0;
        $tt->hour = 0;
        if(count($time_entries)){
            foreach($time_entries->timeentriestransactions as $t){
                $tt->submitdate = $t->submit_date;
                $tt->hour = $tt->hour + $t->hour;
            }
            if(isset($time_entries->is_pause) && $time_entries->is_pause==1){
                $object->seconds = $tt->hour * 60 * 60;    
                $object->seconds = round($object->seconds, 2);
                $object->ispause = 1;
            }else{
                $currentTime = Carbon::now();
                $startTime = Carbon::parse($tt->submitdate);
		        $object->seconds = $currentTime->diffInSeconds($startTime);
                $object->ispause = 0 ;
            }
            
        }
        
        return $object;
    }


    public function getRunningSecondbyUser(){
        $object = new \stdClass();
        $tt = new \stdClass();
        $user_id = \Auth::user()->id;
        $time_entries = \App\TimeEntries::where([
			['user_id',$user_id],
			['is_submited',0],
			['final_submit_date',null],
			['is_pause',null],
			])->with('timeentriestransactions','task')->first();
        $object->department_type = 'account';           
        if(count($time_entries)==0)
        {
            $time_entries = \App\TaxTimeEntries::where([
                ['user_id',$user_id],
                ['is_submited',0],
                ['final_submit_date',null],
                ['is_pause',null],
                ])->with('timeentriestransactions','task')->first();
          $object->department_type = 'tax';       
        }
        $object->seconds = $time_entries;
        $object->ispause = 0;
        $tt->hour = 0;
        $object->task_name = '';
        $object->task_id = 0;
       
        if(count($time_entries)){
            foreach($time_entries->timeentriestransactions as $t){
                $tt->submitdate = $t->submit_date;
                $tt->hour = $tt->hour + $t->hour;
            }
            $task = $time_entries->task;
            
            if(isset($time_entries->is_pause) && $time_entries->is_pause==1){
                $object->seconds = $tt->hour * 60 * 60;
                $object->seconds = round($object->seconds, 2);
                $object->ispause = 1;
                $object->task_name = ($task) ? $task->task_with_client_subclient:'';
                $object->task_id = $time_entries->task_id;
               
            }else{
                $currentTime = Carbon::now();
                $startTime = Carbon::parse($tt->submitdate);
		        $object->seconds = $currentTime->diffInSeconds($startTime);
                $object->ispause = 0;
                $object->task_name = ($task) ? $task->task_with_client_subclient:'';
                $object->task_id = $time_entries->task_id;
                $object->startTime=$startTime;
                $object->currentTime=$currentTime;
                
            }
             
            
        }
        return $object;
    }
    
    public function getTaxRunningSecond($task_id){
        $object = new \stdClass();
        $tt = new \stdClass();
        $time_entries = \App\TaxTimeEntries::where([
			['task_id',$task_id],
			['user_id',\Auth::user()->id],
			['is_submited',0],
			['final_submit_date',null]
			])->with('timeentriestransactions')->first();
        $object->seconds = 0;
        $object->ispause = 0;
        $tt->hour = 0;
        if(count($time_entries)){
            foreach($time_entries->timeentriestransactions as $t){
                $tt->submitdate = $t->submit_date;
                $tt->hour = $tt->hour + $t->hour;
            }
            if(isset($time_entries->is_pause) && $time_entries->is_pause==1){
                $object->seconds = $tt->hour * 60 * 60;    
                $object->seconds = round($object->seconds, 2);
                $object->ispause = 1;
            }else{
                $currentTime = Carbon::now();
                $startTime = Carbon::parse($tt->submitdate);
		        $object->seconds = $currentTime->diffInSeconds($startTime);
                $object->ispause = 0 ;
            }
            
        }
        
        return $object;
    }

    public function getTaxRunningSecondbyUser(){
        $object = new \stdClass();
        $tt = new \stdClass();
        $time_entries = \App\TaxTimeEntries::where([
			['user_id',\Auth::user()->id],
			['is_submited',0],
			['final_submit_date',null],
			['is_pause',null],
			])->with('timeentriestransactions','task')->first();
        $object->seconds = $time_entries;
        $object->ispause = 0;
        $tt->hour = 0;
        $object->task_name = '';
        $object->task_id = 0;
        if(count((array)$time_entries)){
            foreach($time_entries->timeentriestransactions as $t){
                $tt->submitdate = $t->submit_date;
                $tt->hour = $tt->hour + $t->hour;
            }
            $task = $time_entries->task;
            
            if(isset($time_entries->is_pause) && $time_entries->is_pause==1){
                $object->seconds = $tt->hour * 60 * 60;
                $object->seconds = round($object->seconds, 2);
                $object->ispause = 1;
                $object->task_name = ($task) ? $task->task_with_client_subclient:'';
                $object->task_id = $time_entries->task_id;
            }else{
                $currentTime = Carbon::now();
                $startTime = Carbon::parse($tt->submitdate);
		        $object->seconds = $currentTime->diffInSeconds($startTime);
                $object->ispause = 0;
                $object->task_name = ($task) ? $task->task_with_client_subclient:'';
                $object->task_id = $time_entries->task_id;
            }
            
        }
        return $object;
    }

    public function getSetupGuide($response, $menu = null){
        if($menu && \App\Setup::whereModule($menu)->whereCompleted(0)->first())
            \App\Setup::whereModule($menu)->whereCompleted(0)->update(['completed' => 1]);

        if(config('config.setup_guide') && defaultRole()){
            $setup_guide = setupGuide();
            $response['setup_guide'] = $setup_guide;
        }
        return $response;
    }

    public function designationAccessible($designation){
        if(Entrust::can('manage-all-designation') || (Entrust::can('manage-subordinate-designation') && isChild($designation->id)))
            return 1;
        else
            return 0;
    }

    public function AnnouncementAccessible($announcement){
        if(Entrust::can('manage-all-announcement') || (Entrust::can('manage-subordinate-announcement') && (isChild($announcement->User->Profile->designation_id) || $announcement->user_id == \Auth::user()->id)))
            return 1;
        else
            return 0;
    }

    public function userAccessible($user_id){
        if(in_array($user_id, getAccessibleUserList()))
            return 1;
        else
            return 0;
    }

    public function clientAccessible($user_id){
        if(in_array($user_id, getAccessibleClientList()))
            return 1;
        else
            return 0;
    }

   public function fetchTask(){
        if(Entrust::can('manage-all-task'))
            $query = \App\Task::whereNotNull('tasks.id');
        elseif(Entrust::can('manage-subordinate-task')){
        
              $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
            $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
            $subordinate_users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
            array_push($subordinate_users, \Auth::user()->id);
           // $user_query = getAccessibleUser(\Auth::user()->id,1);
           // $subordinate_users = $user_query->get()->pluck('id')->all();
           $query = \App\Task::where(function($q) use($subordinate_users) {
                $q->whereHas('user', function($q1) use($subordinate_users) {
                    $q1->whereIn('user_id', $subordinate_users);
                })
                ->orWhereHas('user_review', function($q2) use($subordinate_users) {
                    $q2->whereIn('user_id', $subordinate_users);
                })
                ->orWhere('user_id', \Auth::user()->id);
            });
        } else {
           
            $query = \App\Task::where(function($q) {
                $authId = \Auth::user()->id;

                $q->whereHas('user', function($q1) use ($authId) {
                    $q1->where('user_id', $authId);
                })
                ->orWhere(function($q1) use ($authId) {
                    $q1->whereIn('task_status_id', config('config.ready_for_review_id_for_reviwer'))
                    ->whereHas('user_review', function($q2) use ($authId) {
                        $q2->where('user_id', $authId);
                    })
                    ->orWhere('user_id', $authId);
                });
            });
        }
        
        if(\Auth::user()->Profile->Designation->Department->id != 1){
			$query->whereHas('useradded.profile.designation',function($q){
				$q->where('department_id',\Auth::user()->Profile->Designation->Department->id);
			});
		}
        return $query;
    }


    
    public function fetchTaskTax(){
        if(Entrust::can('manage-all-task')){
            $query = \App\TaxTask::whereNotNull('id');
        }elseif(Entrust::can('manage-subordinate-task')){
            //$user_query = getAccessibleUser(\Auth::user()->id,1);
            //$subordinate_users = $user_query->get()->pluck('id')->all();
            //array_push($subordinate_users, \Auth::user()->id); 
             $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
             $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
             $subordinate_users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
            array_push($subordinate_users, \Auth::user()->id);
            $query = \App\TaxTask::where(function($q) use($subordinate_users){
                $q->whereHas('taxuser', function($q1) use($subordinate_users){
                    $q1->whereIn('user_id',$subordinate_users);
                })->orwhereHas('user_review', function($q2) use($subordinate_users){
                    $q2->whereIn('user_id',$subordinate_users);
                })->orwhereHas('supportertask', function($q4) use($subordinate_users){
                    $q4->whereIn('user_id',$subordinate_users);
                })->orwhereHas('user_documenter', function($q3) use($subordinate_users){
                    $q3->whereIn('user_id',$subordinate_users);    
                })->orWhere('user_id','=',\Auth::user()->id)->orWhere(function($q1){
                    $q1->whereHas('taskclient.clientprofile', function($q3){
                        $q3->where('manager_id',\Auth::user()->id);
                    });
                })->orWhere('manager_id','=',\Auth::user()->id);
            });
        } else {
            /*$query = \App\Task::where(function($q){
                $q->whereHas('user', function($q1){
                    $q1->where('user_id',\Auth::user()->id)->where('type',0);
                })->orWhereHas('user', function($q1){
                    $q1->where('user_id',\Auth::user()->id)->where('type',1);
                    $q1->where('task.task_status_id',config('confug.active_clock_stages.ready_for_review_id_for_reviwer'));
                })->orWhere('user_id','=',\Auth::user()->id);
            });*/
             $query = \App\TaxTask::where(function($q){
                $q->where(function($q1){
                    $q1->whereHas('taxuser', function($q2){
                        $q2->where('user_id',\Auth::user()->id);
                    });
                })->orWhere(function($q1){
                    $q1->whereIn('task_status_id',config('config.ready_for_review_id_for_reviwer'));
                    $q1->whereHas('user_review', function($q2){
                        $q2->where('user_id',\Auth::user()->id);
                        
                    });
    
                })->orWhere(function($q1){
                    $q1->whereHas('supportertask', function($q3){
                        $q3->where('user_id',\Auth::user()->id);
                    });
                })->orWhere(function($q1){
                    $q1->whereHas('user_documenter', function($q3){
                        $q3->where('user_id',\Auth::user()->id);
                    });    
                })->orWhere(function($q1){
                    $q1->whereHas('taskclient.clientprofile', function($q3){
                        $q3->where('manager_id',\Auth::user()->id);
                    });
                })->orWhere('user_id','=',\Auth::user()->id);
            });    
            
        
        }
        if(\Auth::user()->Profile->Designation->Department->id != 1){
    			/*$query->whereHas('useradded.profile.designation',function($q){
    			    $id=\Auth::user()->Profile->Designation->department_id; 
    				$q->where('department_id',$id);
    			});*/
		}
        return $query;
    }
      public function SupportfetchTask(){
        if(Entrust::can('manage-all-task'))   
         {
            $query = \App\SupportTask::whereNotNull('id');
          
         }elseif(Entrust::can('manage-subordinate-task')){
            $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
            $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
            $subordinate_users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
            array_push($subordinate_users, \Auth::user()->id);
            $query = \App\SupportTask::where(function($q) use($subordinate_users){
                $q->whereHas('user', function($q1) use($subordinate_users){
                    $q1->whereIn('user_id',$subordinate_users);
                    
                })->orWhereIn('user_id',$subordinate_users);
            });
           
        }else{
            $query = \App\SupportTask::where(function($q){
                $q->whereHas('user', function($q1){
                    $q1->where('user_id',\Auth::user()->id);
                })->orWhere('user_id','=',\Auth::user()->id);
            });
        }

        return $query;
    }
    public function taskAccessible($task_id){

        $query = $this->fetchTask();

        $tasks = $query->get()->pluck('id')->all();

        if(in_array($task_id, $tasks))
            return 1;
        else
            return 0;
    }
    
     public function taxtaskAccessible($task_id){

        $query = $this->fetchTaskTax();

        $tasks = $query->get()->pluck('id')->all();

        if(in_array($task_id, $tasks))
            return 1;
        else
            return 0;
    }
     public function SupportTaskAccessible($task_id){

        $query = $this->SupportfetchTask();

        $tasks = $query->get()->pluck('id')->all();

        if(in_array($task_id, $tasks))
            return 1;
        else
            return 0;
    }
    public function TaskCountPerMonthCommon($reportmonth, $monthtype = 'start_date')
    {
        $rows=array();
        $startdate = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        $enddate = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
        /*$rows['startdate']= $startdate;
        $rows['enddate']= $enddate;*/
        $laststage = \DB::table("task_status")->select('id')->where('is_last', 1)->first();
        if(count((array)$laststage)){ $laststageid = $laststage->id; }else{ $laststageid = 0; }
        
        if(\Auth::user()->Profile->Designation->Department->id != 1){
            $department_id = \Auth::user()->Profile->Designation->Department->id;
            if(Entrust::can('manage-all-task')){
                $total_tasks = \App\Task::select('task_status_id', 'due_date', 'user_id')->whereHas('useradded.profile.designation',function($q) use($department_id){ $q->where('department_id',$department_id);})->whereBetween($monthtype,[$startdate,$enddate])->whereNotIn('client_id',config('config.unison_client_id'))->get();
                $rows['total_task_count'] = 0;
                $rows['pending_task_count'] = 0;
                $rows['overdue_task_count'] = 0;
                $rows['complete_task_count'] = 0;
                $rows['owned_task_count'] = 0;
                $rows['unassigned_task_count'] = 0;
                foreach($total_tasks as $tsk){
                        $rows['total_task_count'] =  $rows['total_task_count'] + 1;
                    if($tsk->due_date >= date('Y-m-d') && $tsk->task_status_id != $laststageid){
                        $rows['pending_task_count'] =  $rows['pending_task_count'] + 1;
                    }elseif($tsk->task_status_id == $laststageid){
                        $rows['complete_task_count'] =  $rows['complete_task_count'] + 1;
                        /*if($tsk->due_date < date('Y-m-d', strtotime($tsk->complete_date))){
                            $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                        }*/
                    }
                    if($tsk->due_date < date('Y-m-d') && $tsk->task_status_id != $laststageid ){
                        $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                    }
                    if($tsk->user_id == \Auth::user()->id ){
                        $rows['owned_task_count'] = $rows['owned_task_count'] + 1;
                    }
                }
            }else{
                $total_tasks = \App\Task::select('task_status_id', 'due_date', 'user_id')->whereHas('useradded.profile.designation',function($q) use($department_id){ 
                    $q->where('department_id',$department_id);
                })->whereNotIn('client_id',config('config.unison_client_id'))->where(function($q){
                    $q->whereHas('user', function($q1){
                        $q1->where('user_id',\Auth::user()->id);
                    })->orWhere('user_id','=',\Auth::user()->id);
                })->get();
                $rows['total_task_count'] = 0;
                $rows['pending_task_count'] = 0;
                $rows['overdue_task_count'] = 0;
                $rows['complete_task_count'] = 0;
                $rows['owned_task_count'] = 0;
                $rows['unassigned_task_count'] = 0;
                foreach($total_tasks as $tsk){
                        $rows['total_task_count'] =  $rows['total_task_count'] + 1;
                    if($tsk->due_date >= date('Y-m-d') && $tsk->task_status_id != $laststageid){
                        $rows['pending_task_count'] =  $rows['pending_task_count'] + 1;
                    }elseif($tsk->task_status_id == $laststageid){
                        $rows['complete_task_count'] =  $rows['complete_task_count'] + 1;
                        /*if($tsk->due_date < date('Y-m-d', strtotime($tsk->complete_date))){
                            $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                        }*/
                    }
                    if($tsk->due_date < date('Y-m-d') && $tsk->task_status_id != $laststageid ){
                        $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                    }
                    if($tsk->user_id == \Auth::user()->id ){
                        $rows['owned_task_count'] = $rows['owned_task_count'] + 1;
                    }
                }
            }
        }else{
            $total_tasks = \App\Task::select('task_status_id', 'due_date', 'user_id')->whereBetween($monthtype,[$startdate,$enddate])->get();
            $rows['total_task_count'] = 0;
            $rows['pending_task_count'] = 0;
            $rows['overdue_task_count'] = 0;
            $rows['complete_task_count'] = 0;
            $rows['owned_task_count'] = 0;
            $rows['unassigned_task_count'] = 0;
            foreach($total_tasks as $tsk){
                    $rows['total_task_count'] =  $rows['total_task_count'] + 1;
                if($tsk->due_date >= date('Y-m-d') && $tsk->task_status_id != $laststageid){
                    $rows['pending_task_count'] =  $rows['pending_task_count'] + 1;
                }elseif($tsk->task_status_id == $laststageid){
                    $rows['complete_task_count'] =  $rows['complete_task_count'] + 1;
                    /*if($tsk->due_date < date('Y-m-d', strtotime($tsk->complete_date))){
                        $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                    }*/
                }
                if($tsk->due_date < date('Y-m-d') && $tsk->task_status_id != $laststageid ){
                    $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                }
                if($tsk->user_id == \Auth::user()->id ){
                    $rows['owned_task_count'] = $rows['owned_task_count'] + 1;
                }
            }
        }
        return $rows;
    }


    public function TaxTaskCountPerMonthCommon($reportmonth, $monthtype = 'start_date')
    {
        $rows=array();
        $startdate = Carbon::createFromFormat('M Y', $reportmonth)->firstOfMonth();
        $enddate = Carbon::createFromFormat('M Y', $reportmonth)->endOfMonth();
        /*$rows['startdate']= $startdate;
        $rows['enddate']= $enddate;*/
        $laststage = \DB::table("tax_task_status")->select('id')->where('is_last', 1)->first();
       if(count($laststage)){ $laststageid = $laststage->id; }else{ $laststageid = 0; }
        
        if(\Auth::user()->Profile->Designation->Department->id != 1){
            /*** which user have all task manage access - display all counts **/
            if(Entrust::can('manage-all-task')){
                $department_id = \Auth::user()->Profile->Designation->Department->id;
                $total_tasks = \App\TaxTask::select('task_status_id', 'due_date', 'user_id')->whereHas('useradded.profile.designation',function($q) use($department_id){ $q->where('department_id',$department_id);})->whereNotIn('client_id',config('config.unison_client_id'))->get();
                $rows['total_task_count'] = 0;
                $rows['pending_task_count'] = 0;
                $rows['overdue_task_count'] = 0;
                $rows['complete_task_count'] = 0;
                $rows['owned_task_count'] = 0;
                $rows['unassigned_task_count'] = 0;
                foreach($total_tasks as $tsk){
                        $rows['total_task_count'] =  $rows['total_task_count'] + 1;
                    if($tsk->due_date >= date('Y-m-d') && $tsk->task_status_id != $laststageid){
                        $rows['pending_task_count'] =  $rows['pending_task_count'] + 1;
                    }elseif($tsk->task_status_id == $laststageid){
                        $rows['complete_task_count'] =  $rows['complete_task_count'] + 1;
                        /*if($tsk->due_date < date('Y-m-d', strtotime($tsk->complete_date))){
                            $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                        }*/
                    }
                    if($tsk->due_date < date('Y-m-d') && $tsk->task_status_id != $laststageid ){
                        $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                    }
                    if($tsk->user_id == \Auth::user()->id ){
                        $rows['owned_task_count'] = $rows['owned_task_count'] + 1;
                    }
                }

            }else{
                
                $department_id = \Auth::user()->Profile->Designation->Department->id;
                $total_tasks = \App\TaxTask::select('task_status_id', 'due_date', 'user_id')->whereHas('useradded.profile.designation',function($q) use($department_id){ 
                    $q->where('department_id',$department_id);
                })
                ->whereNotIn('client_id',config('config.unison_client_id'))
                ->where(function($qt){
                    $qt->where(function($q1){
                        $q1->whereHas('taxuser', function($q2){
                            $q2->where('user_id',\Auth::user()->id);
                        });
                    })->orWhere(function($q1){
                        //$q1->whereIn('task_status_id',config('config.ready_for_review_id_for_reviwer'));
                        $q1->whereHas('user_review', function($q2){
                            $q2->where('user_id',\Auth::user()->id);
                            
                        });
                    })->orWhere('user_id','=',\Auth::user()->id);
                })->get();

                $rows['total_task_count'] = 0;
                $rows['pending_task_count'] = 0;
                $rows['overdue_task_count'] = 0;
                $rows['complete_task_count'] = 0;
                $rows['owned_task_count'] = 0;
                $rows['unassigned_task_count'] = 0;
                foreach($total_tasks as $tsk){
                        $rows['total_task_count'] =  $rows['total_task_count'] + 1;
                    if($tsk->due_date >= date('Y-m-d') && $tsk->task_status_id != $laststageid){
                        $rows['pending_task_count'] =  $rows['pending_task_count'] + 1;
                    }elseif($tsk->task_status_id == $laststageid){
                        $rows['complete_task_count'] =  $rows['complete_task_count'] + 1;
                        
                        /*if($tsk->due_date < date('Y-m-d', strtotime($tsk->complete_date))){
                            $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                        }*/
                    }
                    if($tsk->due_date < date('Y-m-d') && $tsk->task_status_id != $laststageid ){
                        $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                    }
                    if($tsk->user_id == \Auth::user()->id ){
                        $rows['owned_task_count'] = $rows['owned_task_count'] + 1;
                    }
                }
            }
        }else{
            $total_tasks = \App\TaxTask::select('task_status_id', 'due_date', 'user_id')->whereNotNull('id')->whereNotIn('client_id',config('config.unison_client_id'))->get();
            $rows['total_task_count'] = 0;
            $rows['pending_task_count'] = 0;
            $rows['overdue_task_count'] = 0;
            $rows['complete_task_count'] = 0;
            $rows['owned_task_count'] = 0;
            $rows['unassigned_task_count'] = 0;
            foreach($total_tasks as $tsk){
                    $rows['total_task_count'] =  $rows['total_task_count'] + 1;
                if($tsk->due_date >= date('Y-m-d') && $tsk->task_status_id != $laststageid){
                    $rows['pending_task_count'] =  $rows['pending_task_count'] + 1;
                }elseif($tsk->task_status_id == $laststageid){
                    $rows['complete_task_count'] =  $rows['complete_task_count'] + 1;
                    
                    /*if($tsk->due_date < date('Y-m-d', strtotime($tsk->complete_date))){
                        $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                    }*/
                }
                if($tsk->due_date < date('Y-m-d') && $tsk->task_status_id != $laststageid ){
                    $rows['overdue_task_count'] = $rows['overdue_task_count'] + 1;
                }
                if($tsk->user_id == \Auth::user()->id ){
                    $rows['owned_task_count'] = $rows['owned_task_count'] + 1;
                }
            }
        }
        return $rows;
    }
    
    
    public function accountTaskTimeEmail($task_id)
    {

            $task = \App\Task::find($task_id);
            $client_sla_hours=$task->TaskClient->ClientProfile->sla_hours;
        
            if($client_sla_hours !=''){
             if($client_sla_hours != 0 || $client_sla_hours > 0){
                    $tasks_ids= \App\Task::all()->where('client_id',$task->TaskClient->id)->pluck('id');
        
                    $today = Carbon::now();
                    $startDate = $today->firstOfMonth();  		
                    $mytime = Carbon::now();
                    $endDate= $mytime->toDateTimeString();	
                    
                    
                    //$timeentries_count = \App\TimeEntries::whereIn('task_id',$tasks_ids)->whereBetween('final_submit_date',[$startDate,$endDate])->sum('hour');
                      $timeentries_count = \App\TimeEntries::with('tasks')->whereHas('task',function($qry){
                        $qry->where('billed',2);
                    })->whereIn('task_id',$tasks_ids)->where('user_id',\Auth::user()->id)->whereBetween('final_submit_date',[$startDate,$endDate])->sum('hour');
               
                    
                    $timeentries_count =round($timeentries_count, 2);
                    $eighty= (80 / 100) * $timeentries_count;
                    $sla_eight_per= (80 / 100) * $client_sla_hours;
                    if($eighty >$sla_eight_per)
                    {
                        $template = \App\Template::whereSlug('account-task-time-email')->first();
                        $body = ($template) ? $template->body : '';
                        $subject = ($template) ? $template->subject : '';
                        foreach($task->User as $user)
                        {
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
                                        $body = $this->emailTemplate($body,$task,$user,'','', $timeentries_count);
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
                                                        "ccRecipients" => $row
                                                        ],
                                                        "saveToSentItems" => "true",
                                            ];		
                                    $message=json_encode($Body_Message, true);  
                                    EmailController::send_email_graph($subject,$message);
                            }
                    }
                }  
            }    
    }
    public function fetchRecurringTask()
    {
        $query = \App\TaskRecurring::query();

        if (Entrust::can('list-recurring-task')) {
    
            $level1Users = \App\TeamUser::where('team_leader_id', \Auth::id())
                ->pluck('user_id')
                ->toArray();
    
            $level2Users = \App\TeamUser::whereIn('team_leader_id', $level1Users)
                ->pluck('user_id')
                ->toArray();
    
            $subordinate_users = array_unique(array_merge(
                $level1Users,
                $level2Users,
                [\Auth::id()]
            ));
    
            $query->whereIn('user_id', $subordinate_users);
        }
    
        if (\Auth::user()->Profile->Designation->Department->id != 1) {
            $query->whereHas('useradded.profile.designation', function ($q) {
                $q->where('department_id', \Auth::user()->Profile->Designation->Department->id);
            });
        }
    
        return $query;
    }
    public function taxTaskTimeEmail($task_id)
    {
        $timeentries_count = \App\TaxTimeEntries::where('task_id',$task_id)->where('task_status','!=','In Review - Supporter')->where('task_status','!=','In preparation - Supporter')
        ->selectRaw('sum(hour) as sum')
        ->first();
        $task_time=round($timeentries_count->sum);
        if($task_time > 6)
        {
             $task = \App\TaxTask::find($task_id);
             $client = \App\ClientProfile::where('client_user_id',$task->client_id)->first();
             $preparer_name='';
             $reviewer_name='';
             $user_list_re = '';
             $user_list = '';
             $user_list_second_re='';
             foreach($task->taxuser as $user){
                 $preparer_name .= $user->full_name;
                 $user_list = \App\User::find($user->id); 
             }	
             foreach($task->user_review as $user){
                 if($user->pivot->type ==0)
                 {
                     $reviewer_name .= $user->full_name;
                     $user_list_re = \App\User::find($user->id); 
                 }
             }

             $manager_id =\App\User::find($client->manager_id);
             $territory_head_id =\App\User::find($client->territory_head_id);
         
             if(isset($manager_id['email']))
             {
                 $manager_id=$manager_id['email'];
             }
             else
             {
                 $manager_id='noreply@unisonglobus.com'; 
             }
             if(	isset($territory_head_id['email']))
             {
                 $territory_head_id=$territory_head_id['email'];
             }
             else
             {
                 $territory_head_id='noreply@unisonglobus.com'; 
             }

             $template = \App\Template::whereSlug('task-time-email')->first();
             $body = ($template) ? $template->body : '';
             $subject = ($template) ? $template->subject : '';
             

             $body = $this->emailTemplate($body,$task,$user,$preparer_name,$reviewer_name,$task_time);
             $mail['subject'] = $subject;
           
             $Body_Message = [
                             "message" => [
                                     "subject" => $subject,
                                     "body"    => [
                                             "contentType" => "HTML",
                                                 "content" => $body,
                                             ],
                                         "toRecipients" => [
                                             ["emailAddress" => ["address" => $user_list['email']]],
                                         ],
                                         "ccRecipients"=> [
                                           
                                             ["emailAddress" => ["address" =>$user_list_re['email']]],
                                             ["emailAddress" => ["address" =>$manager_id]],
                                             ["emailAddress" => ["address" =>$territory_head_id]],
                                         ],
                                     ],
                                         "saveToSentItems" => "true",
                             ];		
             $message=json_encode($Body_Message, true);  
             $response_email = EmailController::send_email_graph($subject,$message);
       }
    }
}