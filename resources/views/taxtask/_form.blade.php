	<div class="row">
		<!--<div class="col-md-4">
			<div class="form-group">
				{!! Form::label('title',trans('messages.title'),[])!!}*
				{!! Form::input('text','title',isset($task->title) ? $task->title : '',['class'=>'form-control','placeholder'=>trans('messages.title')])!!}
			</div>
		</div>-->
		<div class="col-md-4">
			<div class="form-group">
				{!! Form::label(trans('messages.clients'))!!}*
				@if(isset($task->subclient_id) && !in_array($task->client_id, config('config.unison_tax_client_id')))
					{!! Form::select('client_id', $clients,isset($task->client_id) ? $task->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required','disabled'=>'true']) !!}
				@else
					{!! Form::select('client_id', $clients,'',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
				@endif
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				{!! Form::label(trans('messages.sub').' '.trans('messages.clients'))!!}*
				@if(isset($task->subclient_id))
				{!! Form::select('client_id', $subclients,isset($task->subclient_id) ? $task->subclient_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required','disabled'=>'true']) !!}
				@else
				<select class="form-control show-tick subclient" title="Select One" data-actions-box="true" required="required" name="subclient_id">
				</select>
				@endif
			</div>
			
		</div>
		<div class="col-md-4 manualtimeentry-div" style="display:flex">
			<div class="form-group" style="width: 50px;">
				<p> </p> <br>
				<a href="#" id="add-subclient-button" data-href="/subclient/add" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> 
					<i class="fa fa-plus" data-toggle="tooltip" title="Add {{trans('messages.sub').' '.trans('messages.clients')}}"></i> 
				</a>
			</div>	
		</div>
		<div class="col-md-6 billed" style="display:none">
			<div class="form-group">
				{!! Form::label('billed','Bill '.trans('messages.type'),[])!!}*
				{!! Form::select('billed', [1=>'unBilled', 2=>'Billed'],isset($task->billed) ? $task->billed : '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'required'=>'required'])!!}
			  </div>
		</div>	
	</div>
	<div class="row">
		<div class="col-md-6">
			<div class="row">
				<div class="col-md-6 task_category_id">
					<div class="form-group">
					    {!! Form::label('task_category_id',trans('messages.taxtask').'/'.trans('messages.service').' '.trans('messages.type'),[])!!}*
						{!! Form::select('task_category_id', $task_categories,isset($task->task_category_id) ? $task->task_category_id : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
				  	</div>
				</div>
				<div class="col-md-6 taskYear">
					<div class="form-group">
						{!! Form::label('taskYear',trans('messages.year'),[])!!}*
						{!! Form::input('text','taskYear',isset($task->taskYear) ? $task->taskYear : '',['class'=>'form-control','placeholder'=>trans('messages.year')])!!}
					</div>
				</div>
				
				<!--<div class="col-md-6">
					<div class="form-group">
					    {!! Form::label('task_frequency_id',trans('messages.frequency'),[])!!}*
						{!! Form::select('task_frequency_id', $task_frequency,isset($task->task_frequency_id) ? $task->task_frequency_id : '1',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
				  	</div>
				</div>-->
			</div>
			<div class="row">
				<div class="col-md-4 preparer">
					<div class="form-group">
						{!! Form::label('user',trans('messages.preparer').' '.trans('messages.user'),[])!!}*
						{!! Form::select('user_id', $users, isset($preparer_user) ? $preparer_user : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
					</div>
				</div>
				<div class="col-md-4 reviewer">
					<div class="form-group">
						{!! Form::label('user',trans('messages.reviewer').' '.trans('messages.user'),[])!!}*
						{!! Form::select('review_user_id', $users, isset($reviewer_user) ? $reviewer_user : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
					</div>
				</div>
				<div class="col-md-4 second-reviewer">
					<div class="form-group">
						{!! Form::label('user','Second '.trans('messages.reviewer').' '.trans('messages.user'),[])!!}
						{!! Form::select('second_review_user_id', $users, isset($second_reviewer_user) ? $second_reviewer_user : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
					</div>
				</div>
			</div>	
				<div class="row">
				<div class="col-md-6 documenter">
					<div class="form-group">
						{!! Form::label('user',' Documenter '.trans('messages.user'),[])!!}
						{!! Form::select('documenter_user_id', $users, isset($documenter_user) ? $documenter_user : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
					</div>
				</div>
				<div class="col-md-6 start_date">
					<div class="form-group">
						{!! Form::label('start_date',trans('messages.start').' '.trans('messages.date').'/Revised Date',[])!!}*
						{!! Form::input('text','start_date',isset($task->start_date) ? date('m-d-Y',strtotime($task->start_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.start').' '.trans('messages.date')])!!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6 receive_date">
					<div class="form-group">
						{!! Form::label('receive_date',trans('messages.receive').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','receive_date',isset($task->receive_date) ? date('m-d-Y',strtotime($task->receive_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.receive').' '.trans('messages.date')])!!}
					</div>
				</div>
				<div class="col-md-6 due_date">
					<div class="form-group">
						{!! Form::label('due_date',trans('messages.due').' '.trans('messages.date'),[])!!}*
						{!! Form::input('text','due_date',isset($task->due_date) ? date('m-d-Y',strtotime($task->due_date)) : '',['id'=>'receive_date','class'=>'form-control datepicker','placeholder'=>trans('messages.due').' '.trans('messages.date'),'readonly' => 'readonly'])!!}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-4 task_priority_id">
					<div class="form-group">
					    {!! Form::label('task_priority_id',trans('messages.priority'),[])!!}*
						{!! Form::select('task_priority_id', $task_priorities,isset($task->task_priority_id) ? $task->task_priority_id : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
				  	</div>
				</div>
				<div class="col-md-4 tags">
					<div class="form-group">
						{!! Form::label('tags',trans('messages.tags'),[])!!}
						{!! Form::input('text','tags',isset($task->tags) ? $task->tags : '',['class'=>'form-control','placeholder'=>trans('messages.tags'),'data-role' => 'tagsinput'])!!}
					</div>
				</div>

			</div>	
		</div>
		<div class="col-md-6">
			<div class="form-group">
				{!! Form::label('description',trans('messages.description'),[])!!}*
				{!! Form::textarea('description',isset($task->description) ? $task->description : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
			</div>
			<div class="row">
			    @if(isset($task->subclient_id))
			    <div class="col-md-6 territory_head_id">
					<div class="form-group">
						{!! Form::label('territory_head_id','Territory Head',[])!!}
						{!! Form::select('territory_head_id', $territoryHeadUsers, isset($task->territory_head_id) ? $task->territory_head_id : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
					</div>
				</div>
				@endif
				
				<div class="col-md-6 task_assign_email">
					<div class="form-group">
						{!! Form::label('task_assign_email',trans('messages.send').' '.trans('messages.taxtask').' '.trans('messages.assign').' ' .trans('messages.email'),['class' => 'control-label '])!!}
						<div class="checkbox">
							<input name="task_assign_email" type="checkbox" checked readonly class="switch-input" data-size="mini" data-on-text="Yes" data-off-text="No" value="1" data-off-value="0">
						</div>
					</div>
				</div>
				
			</div>	
		</div>
	</div>
	<!--{{ getCustomFields('task-form',$custom_field_values) }}-->
	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}

	@push('push_scripts')

		<script type="text/javascript">

				$(document).on('shown.bs.modal', '#myModal', function () {  

					function AddWeekDays(weekDaysToAdd, start_date) {
						let mydate = new Date(start_date);
						let addedDays = 0;

						while (addedDays < weekDaysToAdd) {
							mydate.setDate(mydate.getDate() + 1);
							if (mydate.getDay() !== 0 && mydate.getDay() !== 6) { // Skip Sundays & Saturdays
								addedDays++;
							}
						}
						return mydate;
					}

					// Remove previous event handlers to prevent multiple bindings
					$(this).off("change", "#start_date").on("change", "#start_date", function () {
						var start_date = $(this).val();

						if (start_date !== '') {
							start_date = moment(start_date, 'MM-DD-YYYY').format('YYYY-MM-DD');
							let end_date = AddWeekDays(3, start_date);
							let formattedDueDate = moment(end_date).format('MM-DD-YYYY');

							// Set the due date value
							$("#tax-task-form-edit input[name='due_date']").val(formattedDueDate).datepicker("setDate", formattedDueDate);
							$("#tax-task-form-edit input[name='due_date']").datepicker("update");

						}
					});

				});		
			</script>
				
	@endpush		