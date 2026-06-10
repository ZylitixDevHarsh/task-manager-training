<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaskFrequencyRequest;
use App\TaskFrequency;

Class TaskFrequencyController extends Controller{
    use BasicController;

	public function index(){
	}

	public function show(){
	}

	public function create(){
		return view('task_frequency.create');
	}

	public function lists(){
		$task_frequencies = TaskFrequency::all();
		return view('task_frequency.list',compact('task_frequencies'))->render();
	}

	public function edit(TaskFrequency $task_frequency){
		return view('task_frequency.edit',compact('task_frequency'));
	}

	public function store(TaskFrequencyRequest $request, TaskFrequency $task_frequency){	

		$task_frequency->fill($request->all())->save();

		$this->logActivity(['module' => 'task_frequency','unique_id' => $task_frequency->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
        	$new_data = array('value' => $task_frequency->name,'id' => $task_frequency->id,'field' => 'task_frequency_id');
        	$data = $this->lists();
            $response = ['message' => trans('messages.task').' '.trans('messages.frequency').' '.trans('messages.added'), 'status' => 'success','data' => $data,'new_data' => $new_data]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.frequency').' '.trans('messages.added'));				
	}

	public function update(TaskFrequencyRequest $request, TaskFrequency $task_frequency){

		$task_frequency->fill($request->all())->save();

		$this->logActivity(['module' => 'task_frequency','unique_id' => $task_frequency->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.frequency').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.frequency').' '.trans('messages.updated'));
	}

	public function destroy(TaskFrequency $task_frequency,Request $request){

		$this->logActivity(['module' => 'task_frequency','unique_id' => $task_frequency->id,'activity' => 'activity_deleted']);

        $task_frequency->delete();

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.frequency').' '.trans('messages.deleted'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

        return redirect('/configuration#task-tab')->withSuccess(trans('messages.task').' '.trans('messages.frequency').' '.trans('messages.deleted'));
	}
}
?>