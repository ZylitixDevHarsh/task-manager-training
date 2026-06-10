
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.tasktask').' '.trans('messages.status') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task_status,['method' => 'PATCH','route' => ['tax-task-status.update',$task_status->id] ,'class' => 'task-priority-form','id' => 'tax-task-status-form-edit','data-table-refresh' => 'tax-task-status-table']) !!}
			@include('tax_task_status._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>
