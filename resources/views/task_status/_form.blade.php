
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
			  	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
			  	
