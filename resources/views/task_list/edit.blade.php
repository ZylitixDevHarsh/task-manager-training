
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.task').' '.trans('messages.name') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task_list,['method' => 'PATCH','route' => ['task-list.update',$task_list->id] ,'class' => 'task-list-form','id' => 'task-list-form-edit','data-table-refresh' => 'task-list-table']) !!}
			@include('task_list._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>
