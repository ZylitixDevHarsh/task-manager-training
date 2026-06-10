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
                        {!! Form::select('client_id', array('9'=>'Unison Globus (Internal - Admin)'),isset($task->client_id) ? $task->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required','disabled'=>'true']) !!}
                    @else
                        {!! Form::select('client_id', array('9'=>'Unison Globus (Internal - Admin)'),'',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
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
                    
                   
                </div>
                <div class="row">
                    <div class="col-md-6 preparer">
                        <div class="form-group">
                            {!! Form::label('user',trans('messages.user'),[])!!}*
                            {!! Form::select('user_id', $users, isset($preparer_user) ? $preparer_user : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                        </div>
                    </div>
                    
                    <div class="col-md-6 start_date">
                        <div class="form-group">
                            {!! Form::label('start_date','Manual TimeEntry '.trans('messages.date'),[])!!}*
                            {!! Form::input('text','start_date',isset($task->start_date) ? date('m-d-Y',strtotime($task->start_date)) : '',['class'=>'form-control datepicker_unison_past','readonly' => 'true','placeholder'=>trans('messages.start').' '.trans('messages.date'),'autocomplete'=>'off'])!!}
                        </div>
                    </div>
                    <input type="hidden" name="task_status" value="Manual">
                   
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
                </div>	 
            </div>
        </div>

        {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
