
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' Support '.trans('messages.task').' '.trans('messages.name') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task_list,['method' => 'PATCH','route' => ['support-task-list.update',$task_list->id] ,'class' => 'support-task-list-form','id' => 'support-task-list-form-edit','data-table-refresh' => 'support-task-list-table']) !!}
			@include('support_task_list._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>
