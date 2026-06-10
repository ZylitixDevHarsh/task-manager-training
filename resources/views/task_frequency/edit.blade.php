
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.task').' '.trans('messages.frequency') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task_frequency,['method' => 'PATCH','route' => ['task-frequency.update',$task_frequency->id] ,'class' => 'task-frequency-form','id' => 'task-frequency-form-edit','data-table-refresh' => 'task-frequency-table']) !!}
			@include('task_frequency._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>
