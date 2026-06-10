<?php
namespace App\Http\Controllers;
use App\TaskComment;
use Illuminate\Http\Request;
use App\Http\Requests\TaskCommentRequest;

Class TaskCommentController extends Controller{
    use BasicController;

	public function store(TaskCommentRequest $request, $id){

		$task_comment = new TaskComment;
	    $task_comment->fill($request->all());
	    $task_comment->comment = clean($request->input('comment'));
	    $task_comment->task_id = $id;
	    $task_comment->user_id = \Auth::user()->id;
		$task_comment->save();
		$this->logActivity(['module' => 'task','secondary_module' => 'comment','unique_id' => $id,'secondary_id' => $task_comment->id,'activity' => 'activity_added']);
	    
		$template = \App\Template::whereSlug('task-comment-email')->first();
		$body = ($template) ? $template->body : '';
		$subject = ($template) ? $template->subject : '';
		$task = \App\Task::find($id);
		$addedusername = \Auth::user()->full_name;
		$subject = str_replace('[NAME]',$addedusername,$subject);
		$body = $this->emailTemplate($body,$task,\Auth::user(),clean($request->input('comment')));
		foreach($task->User as $user){
			$mail['subject'] = $subject;
	        $mail['email'] = $user->email;
			if($user->id != \Auth::user()->id){
				\Mail::queue('emails.email', compact('body'), function($message) use ($mail){
					$message->to($mail['email'])->cc('noreply@task.initor-global.co.uk')->subject($mail['subject']);
				});
			}
		}
		$managers = getManagers();
		foreach($managers as $manager){
			$mail['subject'] = $subject;
	        $mail['email'] = $manager->email;
			if($manager->id != \Auth::user()->id){
				\Mail::queue('emails.email', compact('body'), function($message) use ($mail){
					$message->to($mail['email'])->cc('noreply@task.initor-global.co.uk')->subject($mail['subject']);
				});
			}
		}
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.comment').' '.trans('messages.posted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
	    return redirect('/task/'.$id."#comment-tab")->withSuccess(trans('messages.comment').' '.trans('messages.posted'));
	}

	public function emailTemplate($body,$task,$user,$comment=''){
		$body = str_replace('[COMMENT]',$comment,$body);
		$body = str_replace('[NAME]',$user->full_name,$body);
		$body = str_replace('[USERNAME]',$user->username,$body);
		$body = str_replace('[EMAIL]',$user->email,$body);
		$body = str_replace('[DESIGNATION]',$user->Profile->Designation->name,$body);
		$body = str_replace('[DEPARTMENT]',$user->Profile->Designation->Department->name,$body);
		$body = str_replace('[TASK_TITLE]',$task->title,$body);
		$body = str_replace('[TASK_CATEGORY]',$task->TaskCategory->name,$body);
		$body = str_replace('[TASK_PRIORITY]',$task->TaskPriority->name,$body);
		$body = str_replace('[TASK_START_DATE]',showDate($task->start_date),$body);
		$body = str_replace('[TASK_DUE_DATE]',showDate($task->due_date),$body);
		$body = str_replace('[TASK_OWNER_NAME]',$task->UserAdded->full_name,$body);
		$body = str_replace('[TASK_OWNER_EMAIL]',$task->UserAdded->email,$body);
		$body = str_replace('[TASK_OWNER_DESIGNATION]',$task->UserAdded->Profile->Designation->name,$body);
		$body = str_replace('[TASK_OWNER_DEPARTMENT]',$task->UserAdded->Profile->Designation->Department->name,$body);
        $body = str_replace('[CURRENT_DATE_TIME]',showDateTime(date('Y-m-d H:i:s')),$body);
        $body = str_replace('[CURRENT_DATE]',showDate(date('Y-m-d')),$body);

        return $body;
	}

	public function destroy($id,Request $request){

		$task_comment = TaskComment::find($id);

		if($task_comment->user_id != \Auth::user()->id){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.invalid_link'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect()->back()->withErrors(trans('messages.invalid_link'));
		}

		$this->logActivity(['module' => 'task','secondary_module' => 'comment','secondary_id' => $task_comment->id,'unique_id' => $task_comment->Task->id, 'activity' => 'activity_deleted']);
		$id = $task_comment->Task->id;
		$task_comment->delete();
		
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.comment').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/task/'.$id.'#comment-tab')->withSuccess(trans('messages.comment').' '.trans('messages.deleted'));
	}
}
?>