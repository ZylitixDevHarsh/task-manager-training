<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\SupportTaskListRequest;
use App\SupportTaskList;

Class SupportTaskListController extends Controller{
    use BasicController;

    public function index(){
	}

	public function show(){
	}

	public function create(){
		return view('support_task_list.create');
	}
    public function store(SupportTaskListRequest $request, SupportTaskList $task_list){	

		$task_list->fill($request->all())->save();

		$this->logActivity(['module' => 'support_task_list','unique_id' => $task_list->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
        	$new_data = array('value' => $task_list->name,'id' => $task_list->id,'field' => 'task_list_id');
        	$data = $this->lists();
            $response = ['message' => 'Support '.trans('messages.task').' '.trans('messages.list').' '.trans('messages.added'), 'status' => 'success','data' => $data,'new_data' => $new_data]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

		return redirect('/configuration#support-task-tab')->withSuccess(trans('messages.task').' '.trans('messages.list').' '.trans('messages.added'));				
	}
    public function lists(){
		$task_list = SupportTaskList::groupBy('name')->get();
      
		return view('support_task_list.list',compact('task_list'))->render();
	}

    public function edit(SupportTaskList $task_list){
		return view('support_task_list.edit',compact('task_list'));
	}

    
	public function update(SupportTaskListRequest $request, SupportTaskList $task_list){

		$task_list->fill($request->all())->save();

		$this->logActivity(['module' => 'support_task_list','unique_id' => $task_list->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => 'Support '.trans('messages.task').' '.trans('messages.list').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect('/configuration#support-task-tab')->withSuccess('Support '.trans('messages.task').' '.trans('messages.list').' '.trans('messages.updated'));
	}

    
	public function destroy(SupportTaskList $task_list,Request $request){

		$this->logActivity(['module' => 'support_task_list','unique_id' => $task_list->id,'activity' => 'activity_deleted']);

        $task_list->delete();

        if($request->has('ajax_submit')){
	        $response = ['message' => 'Support '.trans('messages.task').' '.trans('messages.list').' '.trans('messages.deleted'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

        return redirect('/configuration#support-task-tab')->withSuccess('Support '.trans('messages.task').' '.trans('messages.deleted'));
	}

}