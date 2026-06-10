<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
			<div class="row">
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label('title',trans('messages.title'),[])!!}*
				        <select class="form-control show-tick client" name="title" required="required">
							<option value="{{isset($task->title) ? $task->title : ''}}">	{{isset($task->title) ? $task->title :  trans('messages.select_one')}}</option>		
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
						    <input type="hidden" name="client_id" value={{ $task->client_id }}>
							{!! Form::select('client_id', $clients,isset($task->client_id) ? $task->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required','disabled'=>'true']) !!}
						@else 
							{!! Form::select('client_id', $clients,isset($task->client_id) ? $task->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
						@endif
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label(trans('messages.sub').' '.trans('messages.clients'))!!}*
						@if(isset($task->subclient_id)) 
						{!! Form::select('subclient_id', $subclients,isset($task->subclient_id) ? $task->subclient_id : '',['class'=>'form-control show-tick subclient','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
						@else   
						<select class="form-control show-tick subclient" title="Select One" data-actions-box="true" required="required" name="subclient_id">
						</select>
						@endif
					</div>
			    </div>
			    
			    <div class="col-md-3" style="padding: 29px 7px 0 3px;">
					<div class="form-group" >
						<a href="#" id="add-subclient-button" data-href="/subclient/acc_add" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> 
							<i class="fa fa-plus" data-toggle="tooltip" title="Add {{trans('messages.sub').' '.trans('messages.clients')}}"></i> 
						</a>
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
					    {!! Form::label('task_frequency_id',trans('messages.frequency'),[])!!}*
						{!! Form::select('task_frequency_id', $task_frequency,isset($task->task_frequency_id) ? $task->task_frequency_id : '1',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
				  	</div>
				</div>
			</div>
			<div class="row frequency_date">
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('frequency_start_date',trans('messages.frequency').' '.trans('messages.start').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','frequency_start_date',isset($task->frequency_start_date) ? date('d-m-Y',strtotime($task->frequency_start_date)) : '',['class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>trans('messages.frequency').' '.trans('messages.start').' '.trans('messages.date')])!!}
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('frequency_end_date',trans('messages.frequency').' '.trans('messages.end').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','frequency_end_date',isset($task->frequency_end_date) ? date('d-m-Y',strtotime($task->frequency_end_date)) : '',['class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>trans('messages.frequency').' '.trans('messages.end').' '.trans('messages.date')])!!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('period_start_date',trans('messages.period').' '.trans('messages.start').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','period_start_date',isset($task->period_start_date) ? date('m-d-Y',strtotime($task->period_start_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.period').' '.trans('messages.start').' '.trans('messages.date')])!!}
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('period_end_date',trans('messages.period').' '.trans('messages.end').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','period_end_date',isset($task->period_end_date) ? date('m-d-Y',strtotime($task->period_end_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.period').' '.trans('messages.end').' '.trans('messages.date')])!!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('receive_date',trans('messages.receive').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','receive_date',isset($task->receive_date) ? date('m-d-Y',strtotime($task->receive_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.receive').' '.trans('messages.date')])!!}
					</div>
				</div>
				
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('due_date',trans('messages.due').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','due_date',isset($task->due_date) ? date('m-d-Y',strtotime($task->due_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.due').' '.trans('messages.date')])!!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
					    {!! Form::label('task_priority_id',trans('messages.priority'),[])!!}*
						{!! Form::select('task_priority_id', $task_priorities,isset($task->task_priority_id) ? $task->task_priority_id : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
				  	</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
					{!! Form::label('start_date',trans('messages.start').' '.trans('messages.date'),[])!!}
					{!! Form::input('text','start_date',isset($task->start_date) ? date('m-d-Y',strtotime($task->start_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.start').' '.trans('messages.date')])!!}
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
					    {!! Form::label('No. of transactions',[])!!}*
						{!! Form::input('number','no_transaction',isset($task->no_transaction) ? $task->no_transaction : '',['class'=>'form-control','placeholder'=>'No. of transactions'])!!}
				  	</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<div class="form-group">
							{!! Form::label('wrkhours',"Job hrs.",[])!!}
							{!! Form::input('number','wrkhours',isset($task->wrkhours) ? $task->wrkhours : '',['class'=>'form-control','placeholder'=>"Job hrs."])!!}
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				{!! Form::label('description',trans('messages.description').'/ Memo',[])!!}*
				{!! Form::textarea('description',isset($task->description) ? $task->description : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('user',trans('messages.user'),[])!!}*
						{!! Form::select('user_id[]', $users,$selected_user,['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
					</div>
				</div>
			
				<div class="col-md-6">

					<div class="form-group">

						{!! Form::label('review_user','Reviewer '.trans('messages.user'),[])!!}*

						{!! Form::select('review_user_id[]', $review_user,isset($selected_review_user)?$selected_review_user:'',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>"required"])!!}

					</div>

				</div>
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('tags',trans('messages.tags'),[])!!}
						{!! Form::input('text','tags',isset($task->tags) ? $task->tags : '',['class'=>'form-control','placeholder'=>trans('messages.tags'),'data-role' => 'tagsinput'])!!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('task_assign_email',trans('messages.send').' '.trans('messages.task').' '.trans('messages.assign').' ' .trans('messages.email'),['class' => 'control-label '])!!}
						<div class="checkbox">
							<input name="task_assign_email" type="checkbox" class="switch-input" data-size="mini" data-on-text="Yes" data-off-text="No" value="1" data-off-value="0">
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('send_to_task_detail','Go To'.' '.trans('messages.task').' '.'Detail'.' ' ,['class' => 'control-label '])!!}
						<div class="checkbox">
							<input name="send_to_task_detail" type="checkbox" class="switch-input" data-size="mini" data-on-text="Yes" data-off-text="No" value="1" data-off-value="0">
						</div>
					</div>
				</div>
				<div class="col-md-6 manualtimeentry-div">
			    </div>    
			</div>	
		</div>
	</div>
	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
