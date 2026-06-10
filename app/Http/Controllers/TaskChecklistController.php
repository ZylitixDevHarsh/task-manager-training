<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaskChecklistRequest;
use App\TaskChecklist;
use Entrust;

Class TaskChecklistController extends Controller{
    use BasicController;

	public function index(){
        if(!Entrust::can('list-task-checklist'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));

		$data = array(
	        		trans('messages.option'),
					trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.title'),
					trans('messages.task').' '.trans('messages.list'),
					'Checklist For'
        		);

		$table_data['task-table'] = array(
				'source' => 'acc-task-checklist',
				'title' => 'Task Checklists List',
				'id' => 'task_checklist_table',
				'data' => $data,
				'form' => 'acc-task-checklist-filter-form'
			);

		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'acc-task-checklist';

		$title=\App\TaskList::groupBy('name')->get()->pluck('name','id')->all();

		return view('task_checklist.index',compact('table_data','assets','menu','title'));
	}

	public function show(){
	}

	public function create(){
		//return view('task_checklist.create');
	}

	public function lists(Request $request){
        if(!Entrust::can('list-task-checklist'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		$query = TaskChecklist::whereNotNull('id');
	
        if($request->has('task_list'))
		{
			$query->where('task_list_id',$request->input('task_list'));
		}        	
		if($request->has('stage_type'))
        	$query->where('stage_type',$request->input('stage_type'));
		
        $task_checklists = $query->get();
        $rows = array();
        $tax_types = config('config.tax_types');
		$checklist_stage_types = config('config.checklist_stage_types');
        foreach($task_checklists as $task_checklist){
			
			$task_list_name = \App\TaskList::where('id',$task_checklist->task_list_id)->first();
			
            $row = array(
				'<div class="btn-group btn-group-xs">'.
				(Entrust::can('edit-task-checklist') ? '<a href="#" data-href="/acc-task-checklist/'.$task_checklist->id.'/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-task-checklist') ? delete_form(['acc-task-checklist.destroy',$task_checklist->id]) : '').
				'</div>',
                $task_checklist->title,
                $task_list_name->name,
				$checklist_stage_types[$task_checklist->stage_type],
                
            );  
            $rows[] = $row;
        }
        $list['aaData'] = $rows;
        return json_encode($list);
		//return view('task_checklist.list',compact('task_checklists'))->render();
	}

	public function edit(TaskChecklist $task_checklist){
		$title=\App\TaskList::groupBy('name')->get()->pluck('name','id')->all();
		return view('task_checklist.edit',compact('task_checklist','title'));
	}

	public function store(TaskChecklistRequest $request, TaskChecklist $task_checklist){	

        if(!Entrust::can('create-task-checklist')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
	    $task_checklist->fill($request->all());
		$task_checklist->task_list_id = $request->input('task_list');
		$task_checklist->save();

		$this->logActivity(['module' => 'acc_task_checklist','unique_id' => $task_checklist->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.added'));
	}

	public function update(TaskChecklistRequest $request, TaskChecklist $task_checklist){

        if(!Entrust::can('edit-task-checklist')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
        dd($request);
		$task_checklist->fill($request->all());
		$task_checklist->task_list_id = $request->input('task_list');
		$task_checklist->save();

		$this->logActivity(['module' => 'task_checklist','unique_id' => $task_checklist->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.updated'));
	}

	public function destroy(TaskChecklist $task_checklist,Request $request){

		$this->logActivity(['module' => 'task_checklist','unique_id' => $task_checklist->id,'activity' => 'activity_deleted']);

        $task_checklist->delete();

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.deleted'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }
        return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.deleted'));
	}

	public function taskchecklists(Request $request) {

		$task = \App\Task::find($request->input('id'));
		
		if($request->input('title') == 'Sales Tax & Use Tax Preparation' || $request->input('title')=='Sales Tax ')
		{
			$task_title='Sales Tax & Use Tax Preparation';
		}
		elseif($request->input('title')=='Depreciation ' || $request->input('title')=='Depreciation & Amortization Workings/Entries' )
		{
			$task_title='Depreciation & Amortization Workings/Entries';
		}
		else
		{
			$task_title= $request->input('title');
		}
		
		$task_list = \App\TaskList::where('name',$task_title)->first();
		
		$task_list_id = $task_list->id;
		
		
		$taskchecklists = TaskChecklist::where('task_list_id', $task_list->id)->get();
		
		
		$taskchecklists_ans = \DB::table('task_checklists_ans')->where('task_id',$request->input('id'))->get()->pluck('answer','checklist_id')->all();
		$preparer_notes = \App\TaskComment::where('task_status', '101')->where('task_id', $request->input('id'))->first();
		if($preparer_notes) $preparer_notes = $preparer_notes->comment;
				
		$reviewer_notes = \App\TaskComment::where('task_status', '102')->where('task_id', $request->input('id'))->first();
		if($reviewer_notes) $reviewer_notes = $reviewer_notes->comment;
		

		return view('task_checklist.add_checklist',compact('task','taskchecklists', 'taskchecklists_ans','preparer_notes','reviewer_notes'));
	}

	
	public function editchecklists($task_id, Request $request) {
		$task = \App\Task::find($task_id);
		$status_name = $task->TaskStatus->name;
		$input = $request->all();
		$insert = array();

		 if($status_name == 'Under Process')
			{
    			if(getUserChecklistsAccessInAccountTask($task_id, 'Under Process') ||   \Auth::user()->id == 1){
    				$answers_1 = ($request->input('answer_1')) ? : [];
    				foreach($answers_1 as $key => $answer){
    						$insert[] = array('checklist_id' => $key, 'answer' => $answer, 'stagetype' =>1, 'user_id' => \Auth::user()->id, 'task_id' => $task_id );
    				}
    				\DB::table('task_checklists_ans')->where('task_id',$task_id)->where('stagetype',1)->delete();
    				\DB::table('task_checklists_ans')->insert($insert);
    
    				$task_comment_prep = \App\TaskComment::where('task_status', '101')->where('task_id', $task_id)->first();
    				if(!$task_comment_prep){
    					$task_comment_prep = new \App\TaskComment;
    				}
    				$task_comment_prep->comment = $request->input('extra_notes_preparer');
    				$task_comment_prep->task_id = $task_id;
    				$task_comment_prep->task_status = 101;
    				$task_comment_prep->user_id = \Auth::user()->id;
    				$task_comment_prep->save();
    
    				$this->logActivity(['module' => 'task','secondary_module' => 'prep_checklists','unique_id' => $task_id,'activity' => 'activity_updated']);
    			}
			}
		  else
		   {
    			if(getUserChecklistsAccessInAccountTask($task_id, 'Under Review') ||   \Auth::user()->id == 1){
    				$answers_2 = ($request->input('answer_2')) ? : [];
    				$insert = array();
    				foreach($answers_2 as $key => $answer){
    						$insert[] = array('checklist_id' => $key, 'answer' => $answer, 'stagetype' =>2, 'user_id' => \Auth::user()->id, 'task_id' => $task_id );
    				}
    
    				\DB::table('task_checklists_ans')->where('task_id',$task_id)->where('stagetype',2)->delete();
    				\DB::table('task_checklists_ans')->insert($insert);
    
    				$task_comment = \App\TaskComment::where('task_status', '102')->where('task_id', $task_id)->first();
    				if(!$task_comment){
    					$task_comment = new \App\TaskComment;
    				}
    				$task_comment->comment = $request->input('extra_notes_reviewer');
    				$task_comment->task_id = $task_id;
    				$task_comment->task_status = 102;
    				$task_comment->user_id = \Auth::user()->id;
    				$task_comment->save();
    
    				$this->logActivity(['module' => 'task','secondary_module' => 'review_checklists','unique_id' => $task_id,'activity' => 'activity_updated']);
    			}
		    }
			if($request->has('ajax_submit')){
				$response = ['message' => 'Checklists '.trans('messages.updated'), 'status' => 'success']; 
				return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
			}
			return redirect()->back()->withSuccess('Checklists '.trans('messages.updated'));
		
		if($request->has('ajax_submit')){
            $response = ['message' => 'Task status must be in preparation & review!', 'status' => 'error']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	}
		return redirect()->back()->withErrors('Task status must be in preparation & review!');
	}
}
?>