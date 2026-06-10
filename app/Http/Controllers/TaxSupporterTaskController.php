<?php
namespace App\Http\Controllers;
use App\SupporterTask;
use Illuminate\Http\Request;
use Validator;

Class TaxSupporterTaskController extends Controller{
    use BasicController;

    public function store($id,Request $request){
        $message = array('user_id.required' => 'Select Supporter name','billed.required'=>'Select Billable or Non-billable');
        $validation = Validator::make($request->all(),[
            'user_id' => 'required',
            'billed' => 'required'
        ],$message);

        if($validation->fails()){
	        if($request->has('ajax_submit')){
	            $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }
      
        $supporter_task = new SupporterTask;
        $supporter_task->task_id = $id;
        $supporter_task->billed = $request->input('billed');
        $supporter_task->user_id = $request->input('user_id');
        $supporter_task->save();

        $this->logActivity(['module' => 'task','secondary_module' => 'task','unique_id' => $supporter_task->task_id,'secondary_id' => $supporter_task->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' => ' Supporter '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withInput()->withSuccess('Supporter'.trans('messages.added'));
    }

    public function lists(Request $request){
        $task = \App\SupporterTask::where('task_id',$request->input('task_id'))->get();
     
        return view('taxtask.supporter_task_list',compact('task'))->render();
    }

    public function destroy($id,Request $request){
    	$supporter_task = SupporterTask::find($id);
       
        $this->logActivity(['module' => 'task','secondary_module' => 'supporter_task','unique_id' => $supporter_task->task_id,'secondary_id' => $supporter_task->id,'activity' => 'activity_deleted']);

		$supporter_task->delete();
        
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.sub').' '.trans('messages.task').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess(trans('messages.sub').' '.trans('messages.task').' '.trans('messages.deleted'));
    }

    public function EmpoyeeSupportTasklists(){
        $menu = 'employee-support-task-list';
        $tasks=\App\SupporterTask::where('user_id',\Auth::user()->id)->with('task')->get();
        return view('taxtask.employee_support_task_list',compact('tasks', 'menu'));
    }

}