
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.taxtask').' '.trans('messages.category') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task_category,['method' => 'PATCH','route' => ['tax-task-category.update',$task_category->id] ,'class' => 'tax-task-category-form','id' => 'tax-task-category-form-edit','data-table-refresh' => 'tax-task-category-table']) !!}
			@include('tax_task_category._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>
