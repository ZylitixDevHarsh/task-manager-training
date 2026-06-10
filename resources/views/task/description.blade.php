
       	<h2><strong>{!!trans('messages.assigned').'</strong> '.trans('messages.user')!!}

        </h2>
        <div style="padding:5px 10px;">
            	@php $editRights = 0; @endphp
        	@if($task->User->count())
	        	@foreach($task->user as $user)
	        	 @if($user->id==\Auth::user()->id ) @php $editRights = 1; @endphp @endif
	        		<div class="row" style="margin-bottom: 5px;">
	        			<div style="width:60px;float:left;">
	        				{!! getAvatar($user->id,45) !!}
	        			</div>
	        			<p>{{$user->full_name_with_designation}}</p>
                         <a href="#" data-href="/task-user-email/{{$task->id}}/{{$user->id}}" data-toggle="modal" data-target="#myModal" style="color:inherit;"><i class="fa fa-envelope fa-lg" data-toggle="tooltip" title="{{trans('messages.email').' '.trans('messages.user')}}"></i> </a>
	        		</div>
	        	@endforeach
        	@else
        		@if($task->user_id == Auth::user()->id)
        			<div class="alert alert-danger"><i class="fa fa-times icon"></i> <a href="#" data-href="/task/{{$task->id}}/edit" data-toggle="modal" data-target="#myModal" style="color: inherit;">{{trans('messages.assign_user_info')}}</a></div>
        		@endif
        	@endif
        	
        	@if($task->user_support->count())
				@foreach($task->user_support as $user)
				<div class="row" style="margin-bottom: 5px;">
				<div style="width:60px;float:left;">
					{!! getAvatar($user->id,45) !!}
				</div>
				<p> {{$user->full_name_with_designation .' (Supporter) '}}</p>
				
                    <a href="#" data-href="/task-user-email/{{$task->id}}/{{$user->id}}" data-toggle="modal" data-target="#myModal" style="color:inherit;"><i class="fa fa-envelope fa-lg" data-toggle="tooltip" title="{{trans('messages.email').' '.trans('messages.user')}}"></i> </a>

				</div>	
				@endforeach
	  		 @endif

			 @if($task->user_review->count())
				@foreach($task->user_review as $user)
				<div class="row " style="margin-bottom: 5px; ">
			
				<div style="width:60px;float:left;">
					{!! getAvatar($user->id,45) !!}
				</div>

				
				<p>
					{{$user->full_name_with_designation .' (Reviewer) '}}
				</p>

				<!-- Email Icon -->
				<a href="#" 
				data-href="/task-user-email/{{$task->id}}/{{$user->id}}" 
				data-toggle="modal" 
				data-target="#myModal" 
				style="color:inherit;">
					<i class="fa fa-envelope fa-lg" data-toggle="tooltip" title="{{trans('messages.email').' '.trans('messages.user')}}"></i>
				</a>
				

				
				<!-- Billed Select (only for current user) -->
				@if($user->id==\Auth::user()->id)
					<select class="form-control billed-select" 
							style="width:120px;margin:-22px 0 0 125px;"
							data-id="{{ $task->id }}">
						<option value="1" {{ $user->pivot->billed == 1 ? 'selected' : '' }}>Non Billable</option>
						<option value="2" {{ $user->pivot->billed == 2 ? 'selected' : '' }}>Billable</option>
					</select>
				@endif
			</div>
				@endforeach
	  		 @endif

        </div>
       	<h2><strong>{!!trans('messages.task').'</strong> '.trans('messages.description').' / Memo'!!}</h2>
		<div class="custom-scrollbar" style="margin-top: 15px;">
        	<div class="the-notes info">
				{!! $task->description !!}
			</div>
        </div>
        @if($editRights == 1)
	  <a href="#" data-href='/task-edit-description/{{$task->id}}' class="btn btn-success btn-sm" data-toggle="modal" data-target="#myModal"> {{trans('messages.edit').' '.trans('messages.description').' / Memo'}}</i></a> 
       	@endif	



		<script>
			$(document).on('change', '.billed-select', function () {
				var dropdown = $(this);
				var reviewId = dropdown.data('id');
				var newValue = dropdown.val();

				$.ajax({
					url: '{{ url('account-task-review/update-billed') }}',
					type: 'POST',
					data: {
						_token: '{{ csrf_token() }}',
						id: reviewId,
						billed: newValue
					},
					success: function (response) {
						if (response.status === 'success') {
							  toastr.success(response.message);
						} else {
							toastr.error(response.message || 'Update failed.');
						}
					},
					error: function () {
						toastr.error(response.message || 'Something went wrong.');
					}
				});
			});
		</script>