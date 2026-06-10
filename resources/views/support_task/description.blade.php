
       	<h2><strong>{!!trans('messages.assigned').'</strong> '.trans('messages.user')!!}

        </h2>
		
        <div style="padding:5px 10px;">
	        		<div class="row" style="margin-bottom: 5px;">
	        			<div style="width:60px;float:left;">
	        				{!! getAvatar($task->user->id,45) !!}
	        			</div>
	        			<p>{{$task->user->full_name_with_designation}}</p>

	        		</div> 	
        </div>
       	<h2><strong>{!!trans('messages.task').'</strong> '.trans('messages.description').' / Memo'!!}</h2>
		<div class="custom-scrollbar" style="margin-top: 15px;">
        	<div class="the-notes info">
				{!! $task->description !!}
			</div>
        </div>
       
	 <!-- <a href="#" data-href='/task-edit-description/{{$task->id}}' class="btn btn-success btn-sm" data-toggle="modal" data-target="#myModal"> {{trans('messages.edit').' '.trans('messages.description').' / Memo'}}</i></a> -->
       	