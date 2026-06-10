
				<div class="form-group">
					{!! Form::label('type','Tax returns '.trans('messages.type'),[])!!}
					{!! Form::select('type', config('config.tax_types'), isset($task_category->type) ? $task_category->type : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
				</div> 
			  <div class="form-group">
			    {!! Form::label('name',trans('messages.task').' '.trans('messages.category'),[])!!}
				{!! Form::input('text','name',isset($task_category->name) ? $task_category->name : '',['class'=>'form-control','placeholder'=>trans('messages.task').' '.trans('messages.category')])!!}
			  </div>
			  <div class="form-group">
			    {!! Form::label('description',trans('messages.description'),[])!!}
			    {!! Form::textarea('description',isset($task_category->description) ? $task_category->description : '',['size' => '30x3', 'class' => 'form-control', 'placeholder' => trans('messages.description'),"data-show-counter" => 1,"data-limit" => config('config.textarea_limit'),'data-autoresize' => 1])!!}
			    <span class="countdown"></span>
			  </div>
			  	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
			  	
