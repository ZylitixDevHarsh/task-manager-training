	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit') !!} Time Entries</h4>
	</div>
	<div class="modal-body">
    
		{!! Form::model($timeEntries,['method' => 'PATCH','route' => ['support-task.timeupdate',$timeEntries] ,'class' => 'support-timer-edit-form','id' => 'support-timer-edit-form','data-table-refresh' => 'load-task-timer-activity']) !!}
        
                <div class="col-md-3">
                    <div class="form-group">
                        <label>{!! trans('messages.user') !!}</label>
                        <div class=" input-group">
                            {{ $timeEntries->userprofiledetail->first_name }} {{ $timeEntries->userprofiledetail->last_name }}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Start {{ trans('messages.date') }}</label>
                        <div class=" input-group">
                            {{ $timeEntries->submit_date }} 
                        </div> 
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Submit  {{ trans('messages.date') }}</label>
                        <div class=" input-group">
                            {{ $timeEntries->final_submit_date }} 
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Actual {{ trans('messages.hours') }} </label>
                        <div class=" input-group">
                        {{ round($timeEntries->actual_hour, 2) }}  
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label> {{ trans('messages.hours') }}</label>
                        {!! Form::input('text','hour',isset($timeEntries->hour) ? $timeEntries->hour : '',['class'=>'form-control','placeholder'=>trans('messages.hours')])!!}
                    </div> 
                </div>
                <div class="col-md-8">
                    <div class="form-group">
                        <label> {{ trans('messages.reason') }} <small> {{ 'For Change Hours' }} </small></label>
                        {!! Form::textarea('reason',isset($task->reason) ? $task->reason : '',['size' => '5x3', 'class' => 'form-control', 'placeholder' => trans('messages.reason'),'data-height' => 100])!!}
                    </div> 
                </div>
                <div class="col-md-3">    
                    <div class="form-group" >
                        <br>
                        {!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-left btn-sm']) !!}
                    </div>
                </div>
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>