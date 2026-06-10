			  <div class="form-group">
			    	{!! Form::label('name',trans('messages.task').' '.trans('messages.checklist').' '.trans('messages.title'),[])!!}
					{!! Form::textarea('title',isset($task_checklist->title) ? $task_checklist->title : '',['size' => '30x3', 'class' => 'form-control', 'placeholder' => trans('messages.checklist'),"data-show-counter" => 1,"data-limit" => config('config.textarea_limit'),'data-autoresize' => 1])!!}
			  </div>
			  <div class="form-group">
					{!! Form::label('tax_type','Tax returns '.trans('messages.type'),[])!!}
					{!! Form::select('tax_type', config('config.tax_types'), isset($task_checklist->tax_type) ? $task_checklist->tax_type : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
			  </div>
			  <div class="form-group">
					{!! Form::label('stage_type','Checklist For',[])!!}
					{!! Form::select('stage_type', config('config.checklist_stage_types'), isset($task_checklist->stage_type) ? $task_checklist->stage_type : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
			  </div>
			  {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
			  	
