@if(count($tasks))
		@foreach($tasks as $task)

		<tr>
		    <td>
				<div class="btn-group btn-group-xs">
					@if($type == 'starred')
					<!--<a href="#" data-ajax="1" data-extra="&task_id={{$task->id}}" data-source="/task-starred" class="btn btn-xs btn-default" data-table-refresh="task-starred-table"> <i class="fa fa-star starred" data-toggle="tooltip" title="{{trans('messages.remove').' '.trans('messages.favourite')}}"></i></a>-->
					@endif
					
					<a href="/task/{{$task->id}}" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="{{trans('messages.view')}}"></i></a>
					@if($runninghometask->seconds == '')
					<a href="#."  data-href="/timer-start?task_id={{$task->id}}" data-toggle="modal" data-target="#myModal"  class="btn btn-success btn-sm timerbtn timerbtn_line"><i class="fa fa-play-circle" data-toggle="tooltip" title="Start Task"></i></a>
					@endif
				</div>
			</td>
			@if($type == 'reviewer')
			<td>
					<div class="btn-group btn-group-xs">
					No
					<label class="switch-blue">
						<input type="checkbox" 
							class="toggle-review-switch" 
							data-id="{{ $task->id }}" 
							{{ $task->review_require == 1 ? 'checked' : '' }}>
						<span class="slider-blue"></span>
					</label>
					Yes
					</div>
					
			</td>
			@endif
			<td>{{$task->title}}</td>
			<td>{{$task->client_first_name.' '.$task->client_last_name.' ('.$task->client_company_name.')'}}</td>
			<td>{{$task->subclient_name}}</td>
			<td><span class="label" style="background:{{$task->status_color}}">{{$task->status_name}}</span></td>
			<td>{{$task->category_name}}</td>
			<td><span class="label" style="background:{{$task->priority_color}}">{{$task->priority_name}}</span></td>
			<td>{{showDate($task->period_end_date)}}</td>
			<td>{{showDate($task->receive_date)}}</td>
			<td>{{showDate($task->due_date)}}
				<div class="tooltip">Hover over me
					<span class="tooltiptext">Tooltip text</span>
				</div>
			</td>
		
			<td>
						{!! isset($task->total_spent_hours) ? round($task->total_spent_hours, 2) : 0 !!}
			</td>
			<td>
			@foreach($col_ids as $col_id)
				{{ isset($values[$task->id][$col_id]) ? $values[$task->id][$col_id] : '' }}
			@endforeach
			</td> 
			
		</tr>
		@endforeach
	@else
		<tr><td colspan="13" style="text-align: center;">{{trans('messages.no_data_found')}}</td></tr>
	@endif
	
	<script>
		$(document).on('change', '.toggle-review-switch', function () {
			var checkbox = $(this);
			var reviewId = checkbox.data('id');
			var newValue = checkbox.is(':checked') ? 1 : 0;

			$.ajax({
				url: '{{ url('account-task-review/toggle-review') }}',
				type: 'POST',
				data: {
					_token: '{{ csrf_token() }}',
					id: reviewId,
					review_require: newValue
				},
			success: function (response) {
						if (response.status === 'success') {

							checkbox.data('value', newValue);
							toastr.success(response.message);

							// ---- Build form data (POST)
							let baseUrl = $('#task-reviewer-table').data('source'); 
							let formData = { type: "reviewer" };

							// ---- Reload tbody with POST request
							$("#task-reviewer-table tbody").load(baseUrl, formData);

						} else {
							toastr.error(response.message || 'Update failed.');
						}
					}
			});
		});
	</script>