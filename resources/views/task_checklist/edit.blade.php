
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.task').' '.trans('messages.checklist') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task_checklist,['method' => 'PATCH','route' => ['acc-task-checklist.update',$task_checklist->id] ,'class' => 'task-checklist-form','id' => 'task-checklist-form-edit','data-table-refresh' => 'task-checklist-table']) !!}
			@include('task_checklist._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>
