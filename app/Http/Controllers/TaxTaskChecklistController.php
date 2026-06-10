<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\TaxTaskChecklistRequest;
use App\TaxTaskChecklist;
use Entrust;

Class TaxTaskChecklistController extends Controller{
    use BasicController;

	public function index(){
        if(!Entrust::can('list-task-checklist'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));

		$data = array(
	        		trans('messages.option'),
					trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.title'),
					'Tax returns '.trans('messages.type'),
	        		'Checklist For'
        		);

		$table_data['task-table'] = array(
				'source' => 'task-checklist',
				'title' => 'Task Checklists List',
				'id' => 'task_checklist_table',
				'data' => $data,
				'form' => 'task-checklist-filter-form'
			);

		$assets = ['datatable','summernote','tags','slider'];
		$menu = 'task-checklist';
		return view('tax_task_checklist.index',compact('table_data','assets','menu'));
	}

	public function show(){
	}

	public function create(){
		//return view('task_checklist.create');
	}

	public function lists(Request $request){
        if(!Entrust::can('list-task-checklist'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));

		$query = TaxTaskChecklist::whereNotNull('id');

        if($request->has('tax_type'))
        	$query->where('tax_type',$request->input('tax_type'));

        if($request->has('stage_type'))
        	$query->where('stage_type',$request->input('stage_type'));

        $task_checklists = $query->get();
        $rows = array();
        $tax_types = config('config.tax_types');
        $checklist_stage_types = config('config.checklist_stage_types');
        foreach($task_checklists as $task_checklist){
            $row = array(
				'<div class="btn-group btn-group-xs">'.
				(Entrust::can('edit-task-checklist') ? '<a href="#" data-href="/task-checklist/'.$task_checklist->id.'/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-task-checklist') ? delete_form(['task-checklist.destroy',$task_checklist->id]) : '').
				'</div>',
                $task_checklist->title,
                $tax_types[$task_checklist->tax_type],
                $checklist_stage_types[$task_checklist->stage_type]
            );  
            $rows[] = $row;
        }
        $list['aaData'] = $rows;
        return json_encode($list);
		//return view('task_checklist.list',compact('task_checklists'))->render();
	}

	public function edit(TaxTaskChecklist $task_checklist){
		return view('tax_task_checklist.edit',compact('task_checklist'));
	}

	public function store(TaxTaskChecklistRequest $request, TaxTaskChecklist $task_checklist){	

        if(!Entrust::can('create-task-checklist')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		$task_checklist->fill($request->all())->save();

		$this->logActivity(['module' => 'task_checklist','unique_id' => $task_checklist->id,'activity' => 'activity_added']);

       
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.added'));
	}

	public function update(TaxTaskChecklistRequest $request, TaxTaskChecklist $task_checklist){

        if(!Entrust::can('edit-task-checklist')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$task_checklist->fill($request->all())->save();

		$this->logActivity(['module' => 'task_checklist','unique_id' => $task_checklist->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.updated'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

		return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.updated'));
	}

	public function destroy(TaxTaskChecklist $task_checklist,Request $request){

		$this->logActivity(['module' => 'task_checklist','unique_id' => $task_checklist->id,'activity' => 'activity_deleted']);

        $task_checklist->delete();

        if($request->has('ajax_submit')){
	        $response = ['message' => trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.deleted'), 'status' => 'success']; 
	        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	    }

        return redirect()->back()->withSuccess(trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.deleted'));
	}

	public function taskchecklists(Request $request) {
		$task = \App\TaxTask::find($request->input('id'));
		$task_type = $task->TaskCategory->type;
		$taskchecklists = TaxTaskChecklist::where('tax_type', $task_type)->get();
		$preparer_notes = \App\TaxTaskComment::where('task_status', '101')->where('tax_task_id', $request->input('id'))->first();
		if($preparer_notes) $preparer_notes = $preparer_notes->comment;
				
		$reviewer_notes = \App\TaxTaskComment::where('task_status', '102')->where('tax_task_id', $request->input('id'))->first();
		if($reviewer_notes) $reviewer_notes = $reviewer_notes->comment;

		$taskchecklists_ans = \DB::table('tax_task_checklists_ans')->where('task_id',$request->input('id'))->get()->pluck('answer','checklist_id')->all();
		
		return view('tax_task_checklist.add_checklist',compact('task','taskchecklists', 'preparer_notes', 'reviewer_notes', 'taskchecklists_ans'));
	}

	public function editchecklists($task_id, Request $request) {
		$task = \App\TaxTask::find($task_id);
		$status_name = $task->TaskStatus->name;
		$input = $request->all();
		$insert = array();

		
		if(in_array($status_name, config('config.active_clock_stages'))){
			if(getUserChecklistsAccessInTask($task_id, 'In preparation') ||   \Auth::user()->id == 1){
				$answers_1 = ($request->input('answer_1')) ? : [];
				foreach($answers_1 as $key => $answer){
						$insert[] = array('checklist_id' => $key, 'answer' => $answer, 'stagetype' =>1, 'user_id' => \Auth::user()->id, 'task_id' => $task_id );
				}
				\DB::table('tax_task_checklists_ans')->where('task_id',$task_id)->where('stagetype',1)->delete();
				\DB::table('tax_task_checklists_ans')->insert($insert);

				$task_comment_prep = \App\TaxTaskComment::where('task_status', '101')->where('tax_task_id', $task_id)->first();
				if(!$task_comment_prep){
					$task_comment_prep = new \App\TaxTaskComment;
				}
				$task_comment_prep->comment = $request->input('extra_notes_preparer');
				$task_comment_prep->tax_task_id = $task_id;
				$task_comment_prep->task_status = 101;
				$task_comment_prep->user_id = \Auth::user()->id;
				$task_comment_prep->save();

				$this->logActivity(['module' => 'tax-task','secondary_module' => 'prep_checklists','unique_id' => $task_id,'activity' => 'activity_updated']);
			}

			if(getUserChecklistsAccessInTask($task_id, 'In Review') && getSecondReviewerInTask($task->id, 'checkUserId') ){
				$answers_2 = ($request->input('answer_2')) ? : [];
				$insert = array();
				foreach($answers_2 as $key => $answer){
						$insert[] = array('checklist_id' => $key, 'answer' => $answer, 'stagetype' =>2, 'user_id' => \Auth::user()->id, 'task_id' => $task_id );
				}

				\DB::table('tax_task_checklists_ans')->where('task_id',$task_id)->where('stagetype',2)->delete();
				\DB::table('tax_task_checklists_ans')->insert($insert);

				$task_comment = \App\TaxTaskComment::where('task_status', '102')->where('tax_task_id', $task_id)->first();
				if(!$task_comment){
					$task_comment = new \App\TaxTaskComment;
				}
				$task_comment->comment = $request->input('extra_notes_reviewer');
				$task_comment->tax_task_id = $task_id;
				$task_comment->task_status = 102;
				$task_comment->user_id = \Auth::user()->id;
				$task_comment->save();

				$this->logActivity(['module' => 'tax-task','secondary_module' => 'review_checklists','unique_id' => $task_id,'activity' => 'activity_updated']);
			}
			
			if(getUserChecklistsAccessInTask($task_id, 'In Review') && getSecondReviewerInTask($task->id, 'checkSecondUserId')){
				$answers_3 = ($request->input('answer_3')) ? : [];
				$insert = array();
				foreach($answers_3 as $key => $answer){
						$insert[] = array('checklist_id' => $key, 'answer' => $answer, 'stagetype' =>3, 'user_id' => \Auth::user()->id, 'task_id' => $task_id );
				}

				\DB::table('tax_task_checklists_ans')->where('task_id',$task_id)->where('stagetype',3)->delete();
				\DB::table('tax_task_checklists_ans')->insert($insert);

				$task_comment = \App\TaxTaskComment::where('task_status', '102')->where('tax_task_id', $task_id)->first();
				if(!$task_comment){
					$task_comment = new \App\TaxTaskComment;
				}
				$task_comment->comment = $request->input('extra_notes_reviewer');
				$task_comment->tax_task_id = $task_id;
				$task_comment->task_status = 103;
				$task_comment->user_id = \Auth::user()->id;
				$task_comment->save();

				$this->logActivity(['module' => 'tax-task','secondary_module' => 'review_checklists','unique_id' => $task_id,'activity' => 'activity_updated']);
			}	

			if($request->has('ajax_submit')){
				$response = ['message' => 'Checklists '.trans('messages.updated'), 'status' => 'success']; 
				return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
			}
			return redirect()->back()->withSuccess('Checklists '.trans('messages.updated'));
		}
		if($request->has('ajax_submit')){
            $response = ['message' => 'Task status must be in preparation & review!', 'status' => 'error']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    	}
		return redirect()->back()->withErrors('Task status must be in preparation & review!');
	}
}
?>