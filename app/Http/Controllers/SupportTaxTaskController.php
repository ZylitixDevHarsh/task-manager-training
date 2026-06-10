<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\SupportTaskRequest;
use App\SupportTask;
use Entrust;
use Validator;
use Carbon\Carbon;
use DB;


Class SupportTaxTaskController extends Controller{
    use BasicController;

    protected $form = 'support-task-form';

	public function index(){
		$getAccountAccessType=getAccountAccessType(\Auth::user()->id);
		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		
		$data = array(
	        		trans('messages.option'),
					trans('messages.title'),
					trans('messages.client'),
					trans('messages.user'),
					trans('messages.submit').' '.trans('messages.date'),
					'Hrs.',
					'Description /Memo.',
        		);

		$data = putCustomHeads($this->form, $data);
		
		$table_data['support-task-table'] = array(
				'source' => 'support-task',
				'title' => 'Support Task List',
				'id' => 'support_task_table',
				'data' => $data,
				'form' => 'support-task-filter-form'
			);
			$title=\App\SupportTaskList::groupBy('name')->get()->pluck('name','id')->all();
	
        $query = getAccessibleTaxUser();
        
        $clients[9] = 'Unison Globus (Internal - Admin)';
		$users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
		$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
		$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
		$users = \App\User::whereIn('id',$users)->where('status', 'active')->get()->pluck('full_name_with_designation','id')->all();
		$users[\Auth::user()->id]  = \Auth::user()->full_name_with_designation;
		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'support-task';
		return view('support_task.index',compact('table_data','assets','menu','title','users'));
	}

	public function store(SupportTaskRequest $request, SupportTask $task){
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
		$user_id=\Auth::user()->id;
		$data = $request->all();
		$data['title'] =$request->input('title');
		$data['start_date'] = date('Y-m-d');;
		$data['user_id']=$user_id;
		$data['client_id']=9;
		$task->description = clean($request->input('description'));
	    $task->fill($data);
	   
		$task->save();
		$manualDate =  date('Y-m-d 15:00:00');
		$complete_date = Carbon::now()->format('Y-m-d');
		if(date('H:i:s') > '00:00:00' && date('H:i:s') < '04:59:59'){
			$manualDate = Carbon::now()->subDays(1)->format('Y-m-d 15:00:00');
			$complete_date = Carbon::now()->subDays(1)->format('Y-m-d');
		}
		
			$manualtime = $request->input('manualtime');
            if (is_numeric($manualtime)) {$manualHour = $manualtime / 60;}else{$manualHour = 0;}
            $manualDateEnd = date('Y-m-d H:i:s',strtotime('+'.$manualtime.' minutes',strtotime($manualDate)));
			
			if($manualHour!=0){
				$TimeEntries = \App\SupportTimeEntries::create([
					'task_id' => $task->id,
					'user_id' => $user_id,
					'hour' => $manualHour,
					'actual_hour' => $manualHour,
					'task_status' =>'Manual',
					'submit_date' =>$manualDate,
					'final_submit_date' => $manualDateEnd,
					'is_submited' => '1'
				]);
				
				$TimeEntriesTrans = \App\SupportTimeEntriesTransactions::create([
					'time_entries_id' => $TimeEntries->id,
					'hour' => $manualHour,
					'submit_date' => $manualDate,
					'end_date' =>$manualDateEnd
				]);
				
			}
		$this->logActivity(['module' => 'task','unique_id' => $task->id,'activity' => 'activity_added']);
        if($request->has('ajax_submit')){
				$response = ['message' => trans('messages.task').' '.trans('messages.added'), 'status' => 'success'];  
		
			return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.added'));	
	}
	public function lists(Request $request){
		if(!Entrust::can('list-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		$query = $this->SupportfetchTask();
		if($request->has('start_date_start') && $request->has('start_date_end'))
		$query->whereBetween('start_date',[convertDate($request->input('start_date_start')),convertDate($request->input('start_date_end'))]);
        
		if($request->has('user_id'))
		$query->whereHas('user',function($q) use($request){
			$q->whereIn('user_id',$request->input('user_id'));
		});
		
		$tasks = $query->get();
		
        $col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();

        foreach($tasks as $task){
			
			$spendarray = \DB::table("support_time_entries")
					->select(\DB::raw("SUM(hour) as hours"))
					->where('task_id', $task->id)
					->groupBy(\DB::raw("task_id"))
					->first();
			$spendHrs = round(isset($spendarray->hours) ? $spendarray->hours : 0, 2);
			
			$row = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="/support-task/'.$task->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				(Entrust::can('edit-task') ? '<a href="#" data-href="/support-task/'.$task->id.'/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-task') ? delete_form(['support-task.destroy',$task->id]) : '')
				.'</div>',
				$task->title,
				$task->TaskClient->full_name_with_company,
				$task->user->full_name,	
				showDate($task->start_date),
				$spendHrs,
				$task->description,
				);
			$id = $task->id;
			//\Auth::user()->Profile->Designation->Department->id;	
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
			
			//array_push($row,isset($task->wrkhours) ? $task->wrkhours : '');

			$rows[] = $row;
        }
        $list['aaData'] = $rows;
        return json_encode($list);
	}
	public function edit(SupportTask $task){
		
		if(!Entrust::can('edit-global-task')){
			if($task->user_id != \Auth::user()->id || !Entrust::can('edit-task')){
				return view('global.error',['message' => trans('messages.permission_denied')]);
			}
		}
		$title=\App\SupportTaskList::all()->pluck('name','id')->all();
        return view('support_task.edit',compact('task','custom_field_values','title'));
	}

	public function update(SupportTaskRequest $request, SupportTask $task){

		if(!Entrust::can('edit-global-task')){
			if(!Entrust::can('edit-task') || $task->user_id != \Auth::user()->id){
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
        $user_id=\Auth::user()->id;
		$data = $request->all();
		$data['client_id']=9;
		$data['title'] =$request->input('title');
		$data['start_date'] = date('Y-m-d');;
		$data['user_id']=$user_id;
		$task->description = clean($request->input('description'));
		$task->fill($data);
	   
	    $task->save();
	  
		updateCustomField($this->form,$task->id, $data);
		$this->logActivity(['module' => 'support-task','unique_id' => $task->id,'activity' => 'activity_updated']);
		
        if($request->has('ajax_submit')){
            $response = ['message' => 'Support '.trans('messages.task').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/support-task')->withSuccess('Support '.trans('messages.task').' '.trans('messages.updated'));
	}

	public function destroy(SupportTask $task, Request $request){
		if(!Entrust::can('delete-task') || $task->user_id != \Auth::user()->id){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$this->logActivity(['module' => 'support-task','unique_id' => $task->id,'activity' => 'activity_deleted']);
		deleteCustomField($this->form, $task->id);
		deleteSupportTimeEntriesField($task->id);
		$task->delete();
        if($request->has('ajax_submit')){
            $response = ['message' =>'Support '.trans('messages.task').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/support-task')->withSuccess('Support'.trans('messages.task').' '.trans('messages.deleted'));
	}

	public function show(SupportTask $task){
		if(!$this->SupportTaskAccessible($task->id))
			return redirect('/task')->withErrors(trans('messages.permission_denied'));
		$assets = ['summernote','tags','slider','timer'];
		return view('support_task.show',compact('task','assets'));
	}

	public function description(Request $request){
		$task = SupportTask::find($request->input('id'));
		
		return view('support_task.description',compact('task'));
		return $task->description;
	}
	public function timeActivity(Request $request){
		$activities = \App\SupportTimeEntries::where('task_id', $request->input('id'))->orderBy('updated_at','desc')->with(['userprofiledetail' => function ($query) {
			$query->select('user_id', 'first_name', 'last_name');
		}])->get();

		$task = SupportTask::find($request->input('id'));
		$assign_users = $task->user->id;
	
		$taskdetaill = $task;
		return view('support_task.time_activity',compact('activities','assign_users', 'taskdetaill'))->render();
	}
	public function timeActivityEdit($id){
		$timeEntries = \App\SupportTimeEntries::where('id', $id)->orderBy('updated_at','desc')->with(['userprofiledetail' => function ($query) {
			$query->select('user_id', 'first_name', 'last_name');
		}])->first();
    	if(!Entrust::can('edit-time-entry'))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        return view('support_task.edit_time_entries',compact('timeEntries'));
	}
	public function timeActivityUpdate($id,Request $request){
		if(!Entrust::can('edit-time-entry')){
		 if($request->has('ajax_submit')){
			 $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
			 return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
		 }
		 return redirect()->back()->withErrors(trans('messages.permission_denied'));
	 }
	 $timeEntries = \App\SupportTimeEntries::find($id);
	 $timeEntries->hour = $request->input('hour');
	 $timeEntries->reason = $request->input('reason');
	 //$timeEntries->task_status = $request->input('reason');
	 $timeEntries->save();

	 $this->logActivity(['module' => 'support-task','secondary_module' => 'support-time-entry','unique_id' => $timeEntries->task_id,'secondary_id' => $timeEntries->id,'activity' => 'activity_updated']);

	 if($request->has('ajax_submit')){
		 $response = ['message' => 'Support Task Time Entry '.trans('messages.updated'), 'status' => 'success']; 
		 return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	 }
	 return redirect()->back()->withSuccess('Support Task Time Entry '.trans('messages.updated'));
 }

}