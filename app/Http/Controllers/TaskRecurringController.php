<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRecurringRequest;
use App\TaskRecurring;
use Entrust;
use Validator;
use Carbon\Carbon;


Class TaskRecurringController extends Controller{
    use BasicController;

	public function index(){
        if(!Entrust::can('list-recurring-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
        $data = array(
                trans('messages.title'),
                trans('messages.client'),
                trans('messages.sub').' '.trans('messages.client'),
                trans('messages.status'),
                trans('messages.task').' Frequency',
                trans('messages.priority'),
                'Frequency Start '.trans('messages.date'),
                'Frequency End '.trans('messages.date'),
      'Original Task View',
      'Last task'
            );
        $table_data['task-recurring-table'] = array(
            'source' => 'task-recurring',
            'title' => 'Task Recurring List',
            'id' => 'task_recurring_table',
            'data' => $data,
            'form' => 'task-filter-form'
        );
        $task_frequency = \App\TaskFrequency::all()->pluck('name','id')->all();
		$clients = \App\CustomClient::all()->pluck('full_name_with_company_manager','id')->all();
        $assets = ['datatable','slider'];
		$menu = 'task-recurring';
        return view('task_recurring.index', compact('table_data','assets','menu', 'task_frequency', 'clients'));
	}

	public function lists(Request $request){
		if(!Entrust::can('list-recurring-task'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
        
        $query = $this->fetchRecurringTask(); 
        if($request->has('client_id'))
            $query->where('client_id',$request->input('client_id'));    
        if($request->has('task_frequency_id'))
            $query->whereIn('task_frequency_id',$request->input('task_frequency_id'));   
        if($request->has('status_id'))
            $query->where('isActive',$request->input('status_id'));         
        
        $tasks = $query->get();
        $rows = array();

        foreach($tasks as $task){
      $isActive = '<a class="btn btn-xs btn-danger billedBtn"
        data-submit-confirm-text="1"
        data-ajax="1"
        data-extra="&amp;task_recurring_id='.$task->id.'"
        data-toggle="tooltip"
        title="'.trans('messages.change_recurring_task_status').'" 
        data-source="/task-recurring/active" > '.trans('messages.inactive').' </a>';
			if($task->isActive==1) { $isActive = '<a class="btn btn-xs btn-success billedBtn" data-submit-confirm-text="1" data-ajax="1" data-extra="&amp;task_recurring_id='.$task->id.'" data-toggle="tooltip" title="'.trans('messages.change_recurring_task_status').'" data-source="/task-recurring/active" > '.trans('messages.active').' </a>';}
			$row = array(
				$task->task_title,
				$task->TaskClient->full_name_with_company,
				$task->TaskSubClient->name,
				$isActive,
				$task->TaskFrequency->name,
                $task->TaskOrigin->TaskPriority->name,
                showDate($task->recurring_start_date),
                showDate($task->recurring_end_date),
                '<div class="btn-group btn-group-xs">'.
				'<a href="/task/'.$task->TaskOrigin->id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
          '</div>',
                ($task->last_task_id) ? '<div class="btn-group btn-group-xs">'.
				'<a href="/task/'.$task->last_task_id.'" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a>'.
				'</div>' : ''
				);
            
            $rows[] = $row;
        }
        $list['aaData'] = $rows;
        return json_encode($list);
	}

	public function update(TaskRecurringRequest $request, TaskRecurring $task_recurring){
        if(!Entrust::can('edit-recurring-task')){
            if($request->has('ajax_submit')){
                $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$task_recurring->fill($request->all())->save();

		$this->logActivity(['module' => 'task_recurring','unique_id' => $task_recurring->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.priority').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect('/task-recurring')->withSuccess(trans('messages.task').' '.trans('messages.updated'));
	}

	public function active(Request $request){
		if(!Entrust::can('edit-recurring-task')){
			if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/task-recurring')->withErrors(trans('messages.permission_denied'));
		}

		$taskRecurring = TaskRecurring::find($request->input('task_recurring_id'));

		if($taskRecurring->isActive==0){
            $taskRecurring->isActive=1;
            $taskRecurring->save();
            $responses = 'Recurring task successfully activated!';
        }else{
            $taskRecurring->isActive=0;
            $taskRecurring->save();
            $responses = 'Recurring task successfully deactivated!';
        }	

        $this->logActivity(['module' => 'task_recurring','unique_id' => $taskRecurring->id,'activity' => 'activity_updated']);

		if($request->has('ajax_submit')){
            $response = ['message' => $responses, 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task-recurring')->withSuccess($responses);
	}
}
?>
