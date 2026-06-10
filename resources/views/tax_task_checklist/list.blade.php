	@if(count($task_checklists))
		@foreach($task_checklists as $task_checklist)
		<tr>
			<td>{{$task_checklist->title}}</td>
			<td>{{ $task_checklist->tax_type }}</td>
			<td>{{$task_checklist->stage_type}}</td>
			<td>
				<div class="btn-group btn-group-xs">
					<a href="#" data-href="/task-checklist/{{$task_checklist->id}}/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
					{!! delete_form(['task-checklist.destroy',$task_checklist->id],['table-refresh' => 'task-checklist-table'])!!}
				</div>
			</td>
		</tr>
		@endforeach
	@else
		<tr><td colspan="3">{{trans('messages.no_data_found')}}</td></tr>
	@endif