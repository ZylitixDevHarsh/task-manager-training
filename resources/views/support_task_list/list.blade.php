	@if(count($task_list))
		@foreach($task_list as $task_list)
		<tr>
			<td>{{$task_list->name}}</td>
			<td>{{$task_list->description}}</td>
			<td>
				<div class="btn-group btn-group-xs">
					<a href="#" data-href="/support-task-list/{{$task_list->id}}/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
					{!! delete_form(['support-task-list.destroy',$task_list->id],['table-refresh' => 'support-task-list-table'])!!}
				</div>
			</td>
		</tr>
		@endforeach
	@else
		<tr><td colspan="3">{{trans('messages.no_data_found')}}</td></tr>
	@endif