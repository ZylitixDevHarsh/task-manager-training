	@if(count($task_frequencies))
		@foreach($task_frequencies as $task_frequency)
		<tr>
			<td>{{$task_frequency->name}}</td>
			<td>
				<div class="btn-group btn-group-xs">
					<a href="#" data-href="/task-frequency/{{$task_frequency->id}}/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
					{!! delete_form(['task-frequency.destroy',$task_frequency->id],['table-refresh' => 'task-frequency-table'])!!}
				</div>
			</td>
		</tr>
		@endforeach
	@else
		<tr><td colspan="3">{{trans('messages.no_data_found')}}</td></tr>
	@endif