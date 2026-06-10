<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.description').' / Memo' !!}</h4>
</div>
<div class="modal-body">
  
    {!! Form::model($task,['method' => 'PATCH','route' => ['task.updatedescription',$task->id] ,'class' => 'task-form','id' => 'task-description-edit','data-refresh' => 'load-task-description,load-task-activity']) !!}
    <div class="form-group">
        {!! Form::label('description',trans('messages.description'),[])!!}
        {!! Form::textarea('description',isset($task->description) ? $task->description : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
    </div>
    <button type="submit" class="btn btn-primary pull-right" value="Update" >Update</button>
    {!! Form::close() !!}
    <div class="clear"></div>
</div>