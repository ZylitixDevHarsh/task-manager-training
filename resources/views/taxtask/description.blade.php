
       	<h2><strong>{!!trans('messages.assigned').'</strong> '.trans('messages.user')!!}

        </h2>
        <div style="padding:5px 10px;">
			@if($task->user_documenter->count())
				@foreach($task->user_documenter as $user)
				<div class="row" style="margin-bottom: 5px;">
				<div style="width:60px;float:left;">
					{!! getAvatar($user->id,45) !!}
				</div>
					<p> {{$user->full_name_with_designation}} 
					(<b>{{' Documenter'}}</b>)
				</p>
				@if($task->user_id == Auth::user()->id)
				<a href="#" data-href="/task-user-email/{{$task->id}}/{{$user->id}}" data-toggle="modal" data-target="#myModal" style="color:inherit;"><i class="fa fa-envelope fa-lg" data-toggle="tooltip" title="{{trans('messages.email').' '.trans('messages.user')}}"></i> </a>
			   @endif
				</div>	
				@endforeach
			@endif
		</div>
        <div style="padding:5px 10px;">
            	@php $editRights = 0; @endphp
        	@if($task->TaxUser->count())
	        	@foreach($task->taxuser as $user)
	        		 @if($user->id==\Auth::user()->id ) @php $editRights = 1; @endphp @endif
	        		<div class="row" style="margin-bottom: 5px;">
	        			<div style="width:60px;float:left;">
	        				{!! getAvatar($user->id,45) !!}
	        			</div>
	        			<p> {{$user->full_name_with_designation}} 
							(<b>{!! trans('messages.preparer') !!}</b>)
						</p>

                        @if($task->user_id == Auth::user()->id)
                            <a href="#" data-href="/task-user-email/{{$task->id}}/{{$user->id}}" data-toggle="modal" data-target="#myModal" style="color:inherit;"><i class="fa fa-envelope fa-lg" data-toggle="tooltip" title="{{trans('messages.email').' '.trans('messages.user')}}"></i> </a>
                        @endif
	        		</div>
	        	@endforeach
        	@else
        		@if($task->user_id == Auth::user()->id)
        			<div class="alert alert-danger"><i class="fa fa-times icon"></i> <a href="#" data-href="/task/{{$task->id}}/edit" data-toggle="modal" data-target="#myModal" style="color: inherit;">{{trans('messages.assign_user_info')}}</a></div>
        		@endif
        	@endif
        </div>
		<div style="padding:5px 10px;">
		    	@php $editRights1= 0; @endphp
        	@if($task->User_review->count())
	        	@foreach($task->user_review as $user)
	        		 @if($user->id==\Auth::user()->id ) @php $editRights1 = 1; @endphp @endif
	        		<div class="row" style="margin-bottom: 5px;">
	        			<div style="width:60px;float:left;">
	        				{!! getAvatar($user->id,45) !!}
	        			</div>
	        			
	        			<p> {{$user->full_name_with_designation}}
						
							@if($user->pivot->type==1)
							(<b>{!!  'Second '.trans('messages.reviewer') !!}</b>)
							<a href="/tax-task-delete-second-reviewer/{{$task->id}}/{{$user->id}}"  class="btn btn-sm btn-default btn-primary" > <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i> Delete Second Reviewer </a>
							@else
							(<b>{!!  trans('messages.reviewer') !!}</b>)
							@endif
							
						</p>

                        @if($task->user_id == Auth::user()->id)
                            <a href="#" data-href="/task-user-email/{{$task->id}}/{{$user->id}}" data-toggle="modal" data-target="#myModal" style="color:inherit;"><i class="fa fa-envelope fa-lg" data-toggle="tooltip" title="{{trans('messages.email').' '.trans('messages.user')}}"></i> </a>
                        @endif
	        		</div>
	        	@endforeach
        	@endif
        	
        	@if($task->user_support->count())
			     @foreach($task->user_support as $user)
				 <div class="row" style="margin-bottom: 5px;">
					<div style="width:60px;float:left;">
						{!! getAvatar($user->id,45) !!}
					</div>
				 <p> {{$user->full_name_with_designation .' (Supporter) '}}</p>
				
				 </div>	
				 @endforeach
			@endif
        </div>
       	<h2><strong>{!!trans('messages.taxtask').'</strong> '.trans('messages.description')!!}</h2>
		<div class="custom-scrollbar" style="margin-top: 15px;">
        	<div class="the-notes info">
				{!! $task->description !!}
			</div>
        </div>
            @if($editRights == 1 || $editRights1==1)	 	 	
			<a href="#" data-href='/tax-task-edit-description/{{$task->id}}' class="btn btn-sm btn-default btn-primary" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i> Edit {!!trans('messages.task').'</strong> '.trans('messages.description')!!}</a>
			@endif