		<ul class="media-list custom-scrollbar">
			@if(count($task->TaskComment))
				@foreach($task->TaskComment->sortByDesc('id') as $task_comment)
				  <li class="media">
					<a class="pull-left" href="#">
					  {!! getAvatar($task_comment->user_id,40) !!}
					</a>
					<div class="media-body">
					  <h4 class="media-heading"><a href="#">{!! $task_comment->userAdded->full_name !!}</a> <small>{!! showDateTime($task_comment->created_at) !!}</small>
					  
					@if(Auth::user()->id == $task_comment->user_id && !in_array($task_comment->task_status, config('config.onhold_stage')) && $task_comment->task_status!=101 && $task_comment->task_status!=102)
						<div class="pull-right">{!! delete_form(['tax-task-comment.destroy',$task_comment->id],['refresh-content' => 'load-task-comment']) !!}</div>
				      @endif
				      </h4>
					  @if(in_array($task_comment->task_status, config('config.onhold_stage')))
					  	<b> "{!! getStatusTitle($task_comment->task_status) !!}" Status Reason:</b> <br>
					  @endif

                       @if($task_comment->task_status==101 || $task_comment->task_status==102 || $task_comment->task_status==103)
                        <b>"Checklist's extra notes"</b> <br>
                      @endif
				      {!! $task_comment->comment !!}
					  
					</div>
				  </li>
				@endforeach
			@endif
		</ul>
	