            <div class="row">
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label('title',trans('messages.title'),[])!!}*
				        <select class='form-control show-tick client' name="title" required='required'>
							<option value={{isset($task->title) ? $task->title : ''}}>	{{isset($task->title) ? $task->title :  trans('messages.select_one')}}</option>		
							@foreach($title as $titles)
							<option value="{{$titles}}">	{{$titles}}</option>
							@endforeach	
						</select>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label(trans('messages.clients'))!!}*
						@if(isset($task->client_id) && !in_array($task->client_id, config('config.unison_client_id')))
							{!! Form::select('client_id', array('9'=>'Unison Globus (Internal - Admin)'),isset($task->client_id) ? $task->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required','disabled'=>'true']) !!}
						@else 
							{!! Form::select('client_id', array('9'=>'Unison Globus (Internal - Admin)'),isset($task->client_id) ? $task->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
						@endif
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label(trans('messages.sub').' '.trans('messages.clients'))!!}*
						@if(isset($task->subclient_id)) 
                       
						{!! Form::select('subclient_id','',isset($task->subclient_id) ? $task->subclient_id : '',['class'=>'form-control show-tick subclient','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
						@else   
						{!! Form::select('subclient_id', array(),isset($task->subclient_id) ? $task->subclient_id : '',['class'=>'form-control show-tick subclient','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
						@endif
					</div>
			    </div>
			</div>
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('task_category_id',trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'),[])!!}*
                                {!! Form::select('task_category_id', $task_categories,isset($task->task_category_id) ? $task->task_category_id : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
                              </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                            {!! Form::label('start_date','Manual TimeEntry '.trans('messages.date'),[])!!}*
                            {!! Form::input('text','start_date',isset($task->start_date) ? date('d-m-Y',strtotime($task->start_date)) : '',['class'=>'form-control datepicker_unison_past','data-date-end-date'=>'d', 'readonly' => 'true','placeholder'=>'Manual TimeEntry '.trans('messages.date'),'autocomplete'=>'off'])!!}
                            </div>
                        </div>
                    </div>
        
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('billed','Bill '.trans('messages.type'),[])!!}*
                                {!! Form::select('billed', [1=>'unBilled', 2=>'Billed'],isset($task->billed) ? $task->billed : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
                              </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('user',trans('messages.user'),[])!!}*
                                {!! Form::select('user_id', $users,$selected_user,['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 manualtimeentry-div">
                        </div>  
                    </div>  
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('description',trans('messages.description').'/ Memo',[])!!}*
                        {!! Form::textarea('description',isset($task->description) ? $task->description : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
                    </div>
                </div>
            </div>
             {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
    {!! Form::close() !!}
