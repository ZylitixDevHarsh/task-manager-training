    @foreach($task->TaxUser as $user)
		<tr>
		      @php $preparer=$user->id @endphp
			<td>{{ $user->full_name }} - Preparer</td>
			<td>{!! $user->pivot->rating ? getRatingStar($user->pivot->rating) : '' !!}
			<td>{{ $user->pivot->rating ? $user->pivot->comment : '' }}</td>
			<td>{{ $user->pivot->rating ? showDateTime($user->pivot->updated_at) : '' }}</td>
			@if($task->user_id == Auth::user()->id || Auth::user()->Profile->Designation->Department->id == 1 || in_array(Auth::user()->id, $review_users))
				<td>
					<div class="btn-group btn-group-xs">
						<a href="#" data-href="/tax-task-rating/{{$task->id}}/{{$user->id}}/preparer"  data-toggle="modal" data-target="#myModal" class="btn btn-xs btn-default">
						@if($user->pivot->rating)
						<i class="fa fa-edit icon" data-toggle="tooltip" title="{{trans('messages.edit').' '.trans('messages.rating')}}"></i>
						@else
						<i class="fa fa-plus icon" data-toggle="tooltip" title="{{trans('messages.add').' '.trans('messages.rating')}}"></i>
						@endif
						</a>

						@if($user->pivot->rating)
						<a href="#" data-ajax="1" data-extra="&task_id={{$task->id}}&user_id={{$user->id}}&type=preparer" data-source="/tax-task-rating-destroy" class="btn btn-xs btn-danger" data-table-refresh="task-rating-table" data-refresh="load-task-activity"> <i class="fa fa-trash" data-toggle="tooltip" title="{{trans('messages.delete').' '.trans('messages.rating')}}" ></i></a>
						@endif
                    </div>
				</td>
			@endif
		</tr>
	@endforeach
	

			@foreach($task->user_review as $users)
				<tr>
					@if($users->pivot->type==0)
							<td>{{ $users->full_name }} - Reviewer</td>
							<td>{!! $users->pivot->rating ? getRatingStar($users->pivot->rating) : '' !!}
							<td>{{ $users->pivot->rating ? $users->pivot->comment : '' }}</td>
							<td>{{ $users->pivot->rating ? showDateTime($users->pivot->updated_at) : '' }}</td>
								<td>
									<div class="btn-group btn-group-xs">
										<a href="#" data-href="/tax-task-rating/{{$task->id}}/{{$users->id}}/reviewer"  data-toggle="modal" data-target="#myModal" class="btn btn-xs btn-default">
										@if($users->pivot->rating)
										<i class="fa fa-edit icon" data-toggle="tooltip" title="{{trans('messages.edit').' '.trans('messages.rating')}}"></i>
										@else
										<i class="fa fa-plus icon" data-toggle="tooltip" title="{{trans('messages.add').' '.trans('messages.rating')}}"></i>
										@endif
										</a>
										@if($users->pivot->rating)
										<a href="#" data-ajax="1" data-extra="&task_id={{$task->id}}&user_id={{$user->id}}&type=reviewer" data-source="/tax-task-rating-destroy" class="btn btn-xs btn-danger" data-table-refresh="task-rating-table" data-refresh="load-task-activity"> <i class="fa fa-trash" data-toggle="tooltip" title="{{trans('messages.delete').' '.trans('messages.rating')}}" ></i></a>
										@endif
									</div>
							    </td>
					@endif
				</tr>
			@endforeach

	@foreach($task->user_documenter as $user)
		<tr>
			<td>{{ $user->full_name }} - Documenter</td>
			<td>{!! $user->pivot->rating ? getRatingStar($user->pivot->rating) : '' !!}
			<td>{{ $user->pivot->rating ? $user->pivot->comment : '' }}</td>
			<td>{{ $user->pivot->rating ? showDateTime($user->pivot->updated_at) : '' }}</td>
			@if($task->user_id == Auth::user()->id || Auth::user()->Profile->Designation->Department->id == 1 || $preparer==Auth::user()->id ))
				<td>
					<div class="btn-group btn-group-xs">
						<a href="#" data-href="/tax-task-rating/{{$task->id}}/{{$user->id}}/documenter"  data-toggle="modal" data-target="#myModal" class="btn btn-xs btn-default">
						@if($user->pivot->rating)
						<i class="fa fa-edit icon" data-toggle="tooltip" title="{{trans('messages.edit').' '.trans('messages.rating')}}"></i>
						@else
						<i class="fa fa-plus icon" data-toggle="tooltip" title="{{trans('messages.add').' '.trans('messages.rating')}}"></i>
						@endif
						</a>

						@if($user->pivot->rating)
						<a href="#" data-ajax="1" data-extra="&task_id={{$task->id}}&user_id={{$user->id}}&type=documenter" data-source="/tax-task-rating-destroy" class="btn btn-xs btn-danger" data-table-refresh="task-rating-table" data-refresh="load-task-activity"> <i class="fa fa-trash" data-toggle="tooltip" title="{{trans('messages.delete').' '.trans('messages.rating')}}" ></i></a>
						@endif
                    </div>
				</td>
			@endif
		</tr>
	@endforeach