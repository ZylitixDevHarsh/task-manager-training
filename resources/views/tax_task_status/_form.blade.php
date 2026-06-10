
			  <div class="form-group">
			    {!! Form::label('name',trans('messages.task').' '.trans('messages.status'),[])!!}
				{!! Form::input('text','name',isset($task_status->name) ? $task_status->name : '',['class'=>'form-control','placeholder'=>trans('messages.task').' '.trans('messages.status')])!!}
			  </div>
			  <div class="form-group">
			    {!! Form::label('color',trans('messages.status').' '.trans('messages.color'),[])!!}
			    {!! Form::input('color','color',isset($task_status->color) ? $task_status->color : '',['class'=>'form-control','placeholder'=>trans('messages.task').' '.trans('messages.status').' '.trans('messages.color')])!!}
			  </div>
			  <div class="form-group">
			  	  {!! Form::label('is_last',trans('messages.is_last'),[])!!}
				  {{ Form::checkbox('is_last', '1', isset($task_status->is_last) ? TRUE : '') }} 
			  </div>
			  <!--<div class="form-group">
			  {!! Form::label('type',trans('messages.status').' Access For')!!}
				<div class="radio-inline">
					{{ Form::radio('type', '1', isset($task_status->type) ? ($task_status->type==1) ? TRUE:'' : '',array('id'=>'type-1')) }} 
					{!! Form::label('type-1',trans('messages.preparer'),[])!!}
				</div>
				<div class="radio-inline">
					{{ Form::radio('type', '2', isset($task_status->type) ? ($task_status->type==2) ? TRUE:'' : '',array('id'=>'type-2')) }} 
					{!! Form::label('type-2',trans('messages.reviewer'),[])!!}
				</div>
				<div class="radio-inline">
					{{ Form::radio('type', '3', isset($task_status->type) ? ($task_status->type==3) ? TRUE:'' : '',array('id'=>'type-3')) }} 
					{!! Form::label('type-3',trans('messages.manager'),[])!!}
				</div>
			  </div> -->
			  	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
			  	
