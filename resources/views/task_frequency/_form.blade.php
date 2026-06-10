
			  <div class="form-group">
			    {!! Form::label('name',trans('messages.task').' '.trans('messages.frequency'),[])!!}
				{!! Form::input('text','name',isset($task_frequency->name) ? $task_frequency->name : '',['class'=>'form-control','placeholder'=>trans('messages.task').' '.trans('messages.frequency')])!!}
			  </div>
			 
			  	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
			  	
