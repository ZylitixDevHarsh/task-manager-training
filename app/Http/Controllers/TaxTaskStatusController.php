<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaxTaskStatusRequest;
use App\TaxTaskStatus;

Class TaxTaskStatusController extends Controller{
    use BasicController;

	public function index(){
	}

	public function show(){
	}

	public function create(){
		return view('tax_task_status.create');
	}

	public function lists(){
		$task_statuses = TaxTaskStatus::all();
		return view('tax_task_status.list',compact('task_statuses'))->render();
	}

	public function edit(TaxTaskStatus $task_status){
		return view('tax_task_status.edit',compact('task_status'));
	}

	public function store(TaxTaskStatusRequest $request, TaxTaskStatus $task_status){	

		$task_status->fill($request->all())->save();

		$this->logActivity(['module' => 'tax_task_status','unique_id' => $task_status->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
        	$new_data = array('value' => $task_status->name,'id' => $task_status->id,'field' => 'task_status_id');
        	$data = $this->lists();
            $response = ['message' => trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.added'), 'status' => 'success','data' => $data,'new_data' => $new_data]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.added'));				
	}

	public function update(TaxTaskStatusRequest $request, TaxTaskStatus $task_status){

		$task_status->fill($request->all())->save();

		$this->logActivity(['module' => 'tax_task_status','unique_id' => $task_status->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect('/configuration#task-tab')->withSuccess(trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.updated'));
	}

	public function destroy(TaxTaskStatus $task_status,Request $request){

		$this->logActivity(['module' => 'tax_task_status','unique_id' => $task_status->id,'activity' => 'activity_deleted']);

        $task_status->delete();

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.deleted'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

        return redirect('/configuration#task-tab')->withSuccess(trans('messages.taxtask').' '.trans('messages.status').' '.trans('messages.deleted'));
	}
}
?>