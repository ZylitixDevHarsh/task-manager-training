<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaskStatusRequest;
use App\TaskStatus;

Class TaskStatusController extends Controller{
    use BasicController;

	public function index(){
	}

	public function show(){
	}

	public function create(){
		return view('task_status.create');
	}

	public function lists(){
		$task_statuses = TaskStatus::all();
		return view('task_status.list',compact('task_statuses'))->render();
	}

	public function edit(TaskStatus $task_status){
		return view('task_status.edit',compact('task_status'));
	}

	public function store(TaskStatusRequest $request, TaskStatus $task_status){	

		$task_status->fill($request->all())->save();

		$this->logActivity(['module' => 'task_status','unique_id' => $task_status->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
        	$new_data = array('value' => $task_status->name,'id' => $task_status->id,'field' => 'task_status_id');
        	$data = $this->lists();
            $response = ['message' => trans('messages.task').' '.trans('messages.status').' '.trans('messages.added'), 'status' => 'success','data' => $data,'new_data' => $new_data]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.status').' '.trans('messages.added'));				
	}

	public function update(TaskStatusRequest $request, TaskStatus $task_status){

		$task_status->fill($request->all())->save();

		$this->logActivity(['module' => 'task_status','unique_id' => $task_status->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.status').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.status').' '.trans('messages.updated'));
	}

	public function destroy(TaskStatus $task_status,Request $request){

		$this->logActivity(['module' => 'task_status','unique_id' => $task_status->id,'activity' => 'activity_deleted']);

        $task_status->delete();

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.status').' '.trans('messages.deleted'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

        return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.status').' '.trans('messages.deleted'));
	}
}
?>