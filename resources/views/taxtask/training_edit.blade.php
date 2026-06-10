
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.taxdddtask') !!}</h4>
</div>
<div class="modal-body">
    {!! Form::model($task,['method' => 'PATCH','route' => ['taxtask.training.update',$task] ,'class' => 'tax-task-form','id' => 'tax-task-form-edit','data-refresh' => 'load-task-detail,load-task-description,load-task-activity']) !!}
        @include('taxtask.training_form', ['buttonText' => trans('messages.update')])
    {!! Form::close() !!}
    <div class="clear"></div>
</div>