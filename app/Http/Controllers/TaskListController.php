<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaskListRequest;
use App\TaskList;

Class TaskListController extends Controller{
    use BasicController;

    public function index(){
	}

	public function show(){
	}

	public function create(){
		return view('task_list.create');
	}
    public function store(TaskListRequest $request, TaskList $task_list){	

		$task_list->fill($request->all())->save();

		$this->logActivity(['module' => 'task_list','unique_id' => $task_list->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
        	$new_data = array('value' => $task_list->name,'id' => $task_list->id,'field' => 'task_list_id');
        	$data = $this->lists();
            $response = ['message' => trans('messages.task').' '.trans('messages.list').' '.trans('messages.added'), 'status' => 'success','data' => $data,'new_data' => $new_data]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.list').' '.trans('messages.added'));				
	}
    public function lists(){
		$task_list = TaskList::groupBy('name')->get();
      
		return view('task_list.list',compact('task_list'))->render();
	}

    public function edit(TaskList $task_list){
		return view('task_list.edit',compact('task_list'));
	}

    
	public function update(TaskListRequest $request, TaskList $task_list){

		$task_list->fill($request->all())->save();

		$this->logActivity(['module' => 'task_list','unique_id' => $task_list->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.list').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.list').' '.trans('messages.updated'));
	}

    
	public function destroy(TaskList $task_list,Request $request){

		$this->logActivity(['module' => 'task_list','unique_id' => $task_list->id,'activity' => 'activity_deleted']);

        $task_list->delete();

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.list').' '.trans('messages.deleted'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

        return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.category').' '.trans('messages.deleted'));
	}

}