	@if(count($tasks))
		@foreach($tasks as $task)
		<tr>
			<td>{{$task->TaskClient->full_name_with_company}}</td>
			<td>{{$task->TaskSubClient->name}}</td>
			<td><span class="label" style="background:{{$task->TaskStatus->color}}">{{$task->TaskStatus->name}}</span></td>
			<td>
				@if($task->status_cycle==1)
					<span class="label" style="background:#8a8a8a" >Update 1</span>
				@elseif($task->status_cycle==2)
					<span class="label" style="background:#383838" >Update 2</span>
				@else
					<span class="label" style="background:#ddd" >Normal</span>
				@endif
			</td>
			<td>{{$task->TaskCategory->name}}</td>
			<td>{{$task->TaskPriority->name}}</td>
			<td>{{showDate($task->receive_date)}}</td>
			<td>{{showDate($task->due_date)}}</td>
			<td> 
        		@foreach($task->user as $user)
					@if($user->pivot->type==0)
        			 {{ $user->full_name }} 
					@endif 
				@endforeach
			</td>
			<td> 
        		@foreach($task->user_review as $user)
        			 {{ $user->full_name }} 
				@endforeach
			</td>
			<td>{{$task->taskYear}}</td>
			<td>
				@foreach($spendrecord as $spend)
					@if($spend->task_id == $task->id)
						{!! isset($spend->hours) ? round($spend->hours, 2) : 0 !!}
					@endif
				@endforeach
			</td>
			<td>
				<div class="btn-group btn-group-xs">
					@if($type == 'starred')
					<!--<a href="#" data-ajax="1" data-extra="&task_id={{$task->id}}" data-source="/task-starred" class="btn btn-xs btn-default" data-table-refresh="task-starred-table"> <i class="fa fa-star starred" data-toggle="tooltip" title="{{trans('messages.remove').' '.trans('messages.favourite')}}"></i></a>-->
					@endif
					<a href="/task/{{$task->id}}" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="{{trans('messages.view')}}"></i></a>
				</div>
			</td>

			
		</tr>
		@endforeach
	@else
		<tr><td colspan="7">{{trans('messages.no_data_found')}}</td></tr>
	@endif