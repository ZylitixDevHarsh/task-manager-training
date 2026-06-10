
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.task') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task,['method' => 'PATCH','route' => ['support-task.update',$task] ,'class' => 'support-task-form','id' => 'support-task-form-edit','data-refresh' => 'load-task-detail,load-task-description,load-task-activity']) !!}
			@include('support_task._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>

	
