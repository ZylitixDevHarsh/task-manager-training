	@if(count($task_statuses))
		@foreach($task_statuses as $task_status)
		<tr>
			<td><span class="btn btn-sm" style="color:#fff; background:{{isset($task_status->color) ? $task_status->color : '#ddd'}}">{{$task_status->name}}</span></td>
			<td>{{ isset($task_status->is_last) ? 'Yes' : 'No'}}</td>
			<td>
				<div class="btn-group btn-group-xs">
					<a href="#" data-href="/tax-task-status/{{$task_status->id}}/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
					{!! delete_form(['tax-task-status.destroy',$task_status->id],['table-refresh' => 'tax-task-status-table'])!!}
				</div>
			</td>
		</tr>
		@endforeach
	@else
		<tr><td colspan="3">{{trans('messages.no_data_found')}}</td></tr>
	@endif