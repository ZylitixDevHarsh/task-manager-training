@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/taxtask">{!! trans('messages.taxtask') !!}</a></li>
<!--<li class="active">{{$task->title}}</li> -->
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-md-8">
				<div class="box-info full">
					<ul class="nav nav-tabs nav-justified">
					  <li class="active"><a href="#detail-tab" data-toggle="tab"><i class="fa fa-home"></i> {!! trans('messages.detail') !!}</a></li>
					  <li><a href="#checklist-task-tab" data-toggle="tab"><i class="fa fa-check"></i> Checklists </a></li> 
					  <li><a href="#supporter-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-support"></i> {!! ' Supporter '!!}</a></li>
					  <li><a href="#sub-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-tasks"></i> {!! trans('messages.sub').' '.trans('messages.taxtask') !!}</a></li>
					  <li><a href="#comment-tab" data-toggle="tab"><i class="fa fa-comment"></i> {!! trans('messages.comment') !!}</a></li>
					  <li><a href="#note-tab" data-toggle="tab"><i class="fa fa-pencil"></i> {!! trans('messages.note') !!}</a></li>
					  <li><a href="#attachment-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-paperclip"></i> {!! trans('messages.attachment') !!}</a></li>
					  <li><a href="#activity-log-tab" data-toggle="tab"><i class="fa fa-bars"></i> {!! trans('messages.activity') !!}</a></li>
					  
					</ul>
					<div class="tab-content">
						<div class="tab-pane animated active fadeInRight" id="detail-tab">
							<div class="user-profile-content">
								
								<div id="load-task-description" data-extra="&id={{$task->id}}" data-source="/tax-task-description"></div>
							
				                
				                {!! Form::model($task,['method' => 'POST','route' => ['taxtask.progress',$task] ,'class' => 'tax-task-progress-form','id' => 'tax-task-progress-form','data-refresh' => 'load-task-detail']) !!}

				                <div class="row" style="padding-top: 20px;">
				                	<div class="col-md-4">
				                	</div>
				                		<div class="col-md-4">
				                		</div>	
									<div class="col-md-4"  >
						            
											
									    @php $prepare= array();@endphp
										
											@foreach($task->taxuser as $user)
												@php $prepare[] = $user->id;@endphp
											@endforeach
										@if($task->client_id != 9 && ($runninghometask->seconds == '' || $runninghometask->task_id == $task->id)) 	
										@if(in_array($task->TaskStatus->name,config('config.active_stages_for_preparer'))  && in_array(Auth::user()->id, $prepare) )
											<div id="clock_divbar">	
											   <div id="tt" class="badge">00:00</div>
											   <a href="#."  data-source="/taxtask-start" data-ajax="1" data-extra="&task_id={{$task->id}}" class="btn btn-success btn-sm timerbtn">Start</a>
											   <a href="#." data-href="/taxtask-note/{{$task->id}}" data-toggle="modal" data-target="#myModal" id='tax-task-stop' class="btn btn-primary btn-sm timerbtn" data-refresh="load-tax-task-timer-activity" > Stop </a>   
											</div>	
										@endif @endif
                                        
                                         @php $documenter = array();@endphp
										@foreach($task->user_documenter as $user)
											    @php $documenter[]=$user->id;@endphp	
									    @endforeach
										
										@if($task->client_id != 9 && ($runninghometask->seconds == '' || $runninghometask->task_id == $task->id))
										@if(in_array($task->TaskStatus->name,config('config.active_stages_for_documenter'))  && in_array(Auth::user()->id, $documenter) )
										 <div id="clock_divbar">	
											<div id="tt" class="badge">00:00</div>
											<a href="#."  data-source="/taxtask-start" data-ajax="1" data-extra="&task_id={{$task->id}}" class="btn btn-success btn-sm timerbtn">Start</a>
											  <a href="#." data-href="/taxtask-note/{{$task->id}}" data-toggle="modal" data-target="#myModal" id='tax-task-stop' class="btn btn-primary btn-sm timerbtn" data-refresh="load-tax-task-timer-activity" > Stop </a>   
										 </div>	
										@endif @endif
										
										@php $review = array();@endphp
										 
										@foreach($task->user_review as $user)
											    @php $review[]=$user->id;@endphp	
									    @endforeach
										
										@if($task->client_id != 9 && ($runninghometask->seconds == '' || $runninghometask->task_id == $task->id))
											@if(in_array($task->TaskStatus->name,config('config.active_stages_for_reviewer'))  && in_array(Auth::user()->id, $review) )
											<div id="clock_divbar">	
												<div id="tt" class="badge">00:00</div>
												<a href="#."  data-source="/taxtask-start" data-ajax="1" data-extra="&task_id={{$task->id}}" class="btn btn-success btn-sm timerbtn">Start</a>
												<a href="#." data-href="/taxtask-note/{{$task->id}}" data-toggle="modal" data-target="#myModal" id='tax-task-stop' class="btn btn-primary btn-sm timerbtn" data-refresh="load-tax-task-timer-activity" > Stop </a>   
											</div>	
											@endif
										@endif
										
										@php $supporter = array();@endphp
										 
										@foreach($task->user_support as $user)
											    @php $supporter[]=$user->id; @endphp	
									    @endforeach
										
										@if($task->client_id != 9 && ($runninghometask->seconds == '' || $runninghometask->task_id == $task->id))
											@if( in_array(Auth::user()->id, $supporter)  && in_array($task->TaskStatus->name,config('config.active_clock_stages')))
											<div id="clock_divbar">	
												<div id="tt" class="badge">00:00</div>
												<a href="#."  data-source="/taxtask-start" data-ajax="1" data-extra="&task_id={{$task->id}}" class="btn btn-success btn-sm timerbtn">Start</a>
												<a href="#." data-href="/taxtask-note/{{$task->id}}" data-toggle="modal" data-target="#myModal" id='tax-task-stop' class="btn btn-primary btn-sm timerbtn" data-refresh="load-tax-task-timer-activity" > Stop </a>   
											</div>	
											@endif
										@endif


				        		    </div>
				        		</div>
								
				                {!! Form::close() !!}

				                <div class="clear"></div>
								@push('push_scripts')
								
								<script type="text/javascript">
									
									$(function(){
										$("#clock_divbar").hide();
										$(".timerbtn").hide();
										$("a[data-source='/taxtask-start']").show();
										$(".timerbtn").click(function(){
											switch($(this).attr("data-source"))
											{
												case "/taxtask-start":
													s = parseInt($("input[name='s']").val());
													if(isNaN(s))
													{
														s = 0;
														$("input[name='s']").val(0);
													}
													//you can specify action via object or a string
													$("#tt").timer({
														action: 'start', 
														seconds:s
													});
													$(".timerbtn").hide();
													$("a[data-source='/taxtask-pause']").show();
													$("#tax-task-stop").show();
													//$("input[name='s']").attr("disabled", "disabled");
													$("#t").addClass("badge-important");
													break;
												
												case "/taxtask-resume":
													//you can specify action via string
													$("#tt").timer({action: 'resume'});
													$(".timerbtn").hide();
													$("a[data-source='/taxtask-pause']").show();
													$("#tax-task-stop").show();
													$("#tt").addClass("badge-important");
													break;
												
												case "/taxtask-pause":
													//you can specify action via object
													$("#tt").timer({action: 'pause'});
													$(".timerbtn").hide();
													$("a[data-source='/taxtask-resume']").show();
													$("#tax-task-stop").show();
													$("#tt").removeClass("badge-important");
													break;

												case "/taxtask-stop":
													//you can specify action via object
													$("#tt").timer('reset');
													$("#tt").html('00:00');
													$("#tax-task-stop").hide();
													$("a[data-source='/taxtask-start']").show();
													$("#tt").removeClass("badge-important");
													break;	
											}
											/*var tv = $("#t").html();
											var tva = tv.split(':');
											if(tva.length>2){
												hours = tva[0],
												minutes = tva[1],
												seconds = tva[2];
											}else{
												hours = 00,
												minutes = tva[0],
												seconds = tva[1];
											}*/
											
										});

										String.prototype.toHHMMSS = function () {
											var sec_num = parseInt(this, 10); // don't forget the second param
											var hours   = Math.floor(sec_num / 3600);
											var minutes = Math.floor((sec_num - (hours * 3600)) / 60);
											var seconds = sec_num - (hours * 3600) - (minutes * 60);

											if (hours   < 10) {hours   = "0"+hours;}
											if (minutes < 10) {minutes = "0"+minutes;}
											if (seconds < 10) {seconds = "0"+seconds;}
											if(hours>0){return hours+':'+minutes+':'+seconds;}
											return minutes+':'+seconds;
										}
										
									});
									</script>
									@if($runningseconds->ispause == 1)
										<script type="text/javascript">
											$(function(){
												var s = '{{ $runningseconds->seconds }}';
												$("#tt").timer({
													action: 'pause', 
													seconds:s
												});
												$("#tt").html(s.toHHMMSS());
												$(".timerbtn").hide();
												$("a[data-source='/taxtask-resume']").show();
												$("#tax-task-stop").show();
												$("#tt").removeClass("badge-important");
											});
										</script>	
									@elseif($runningseconds->seconds != 0)
									<script type="text/javascript">
											$(function(){
												var s = '{{ $runningseconds->seconds }}';
												$("#tt").timer({
													action: 'start', 
													seconds:s
												});
												$(".timerbtn").hide();
												$("a[data-source='/taxtask-pause']").show();
												$("#tax-task-stop").show();
												$("#t").addClass("badge-important");
											});
										</script>	
									@endif
									<script type="text/javascript">
											/*$(function(){
												var arrayvalue = {!! json_encode(config('config.active_clock_stages')) !!};
												$('select#taskstatus').on('change', function (e) {
													var optionSelected = $(this).find("option:selected");
    												var valueSelected = optionSelected.text();
													if(jQuery.inArray(valueSelected, arrayvalue) !== -1){
														$("#clock_divbar").show();
													}else{
														$("#clock_divbar").hide();
													}
												});
											});*/
									</script>
									<script type="text/javascript">
											$(function(){
												$("#status_reason_div").hide();
												$("#due_date_hold_div").hide();
												$("#second_reviewer_div").hide();
												var arrayvalue = {!! json_encode(config('config.onhold_stage')) !!};
												var statusvalue = {!! json_encode(config('config.active_stages_for_second_reviewer')) !!};
												
												var previous_status = $('select#taskstatus').val();
												if(jQuery.inArray(previous_status, statusvalue) !== -1)
												{
													$("#second_reviewer_div").show();
												}
												else
												{
													$("#second_reviewer_div").hide();
												}
												$('select#taskstatus').on('change', function (e) {
													var optionSelected = $(this).find("option:selected");
    												var valueSelected = optionSelected.val();
													
													if(jQuery.inArray(valueSelected, arrayvalue) !== -1){
														$("#status_reason_div").show();
													}else{
														$("#status_reason_div").hide();
													}
													if(jQuery.inArray(previous_status, arrayvalue) !== -1){
														$("#due_date_hold_div").show();
													}else{
														$("#due_date_hold_div").hide();
													}
													
													if(jQuery.inArray(valueSelected, statusvalue) !== -1)
													{
														$("#second_reviewer_div").show();
													}
													else
													{
														$("#second_reviewer_div").hide();
													}
													previous_status = valueSelected;
												});
											});
									</script>
									
									@if(in_array($task->TaskStatus->name, config('config.active_clock_stages'))) 
										<script type="text/javascript">
											$(function(){
												$("#clock_divbar").show();
											});
										</script>
									@endif
								@endpush

							</div>

							<h2><strong>{!! trans('messages.taxtask') !!}</strong> {!! trans('messages.activity') !!}</h2>
							<div class="table-responsive" style="padding: 15px;">
								<table class="table table-hover table-striped table-bordered  show-table" id="load-task-timer-activity" data-extra="&id={{$task->id}}" data-source="/tax-task-time-activity">
								</table>
							</div>	
						</div>
						<div class="tab-pane animated fadeInRight" id="checklist-task-tab">
                            <div class="user-profile-content">
                                <p class="text-right"></p>
                                    <div id="load-task-checklists" data-extra="&id={{$task->id}}" data-source="/task-checklists">
										<div class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
									</div>
                               
                            </div>  
                        </div>
                        
                        <div class="tab-pane animated fadeInRight" id="supporter-task-tab">
							<div class="user-profile-content" style="margin-bottom: 112px;">
								<div class="row">
									<div class="col-md-12">
										{!! Form::model($task,['method' => 'POST','route' => ['tax-task.add-supporter-task',$task->id] ,'class' => 'tax-supporter-task-form','id' => 'tax-supporter-task-form','data-table-refresh' => 'tax-supporter-task-table']) !!}
											<div class="form-group">
												{!! Form::label('user',' Supporter '.trans('messages.user'),[])!!}*
												{!! Form::select('user_id', $users,'', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}									
											</div>
											
											<div class="form-group">
												{!! Form::label('billed','Bill '.trans('messages.type'),[])!!}*
												{!! Form::select('billed', [1=>'Non-Billable', 2=>'Billable'],isset($task->billed) ? $task->billed : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
											</div>	
											<div class="form-group">
												{!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right btn-sm']) !!}
											</div>
										{!! Form::close() !!}
									</div>
								</div>
								<div class="row" style="margin-top: 15px;">
									<div class="col-md-12">
										<div class="table-responsive">
											<table data-sortable class="table table-hover table-striped table-bordered "  id="tax-supporter-task-table" data-source="/tax-supporter-task/lists" data-extra="&task_id={{$task->id}}">
												<thead>
													<tr>
														<th>{!! 'Bill Type' !!}</th>
														<th>{!! trans('messages.user') !!}</th>
														<th>{!! trans('messages.date') !!}</th>
														<th data-sortable="false" >{!! trans('messages.option') !!}</th>
													</tr>
												</thead>
												<tbody>
													<tr><td colspan="4" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane animated fadeInRight" id="sub-task-tab">
							<div class="user-profile-content">
								<div class="row">
									<div class="col-md-12">
										{!! Form::model($task,['method' => 'POST','route' => ['tax-task.add-sub-task',$task->id] ,'class' => 'tax-sub-task-form','id' => 'tax-sub-task-form','data-table-refresh' => 'tax-sub-task-table']) !!}
											<div class="form-group">
												{!! Form::label('title',trans('messages.title'),[])!!}
												{!! Form::input('text','title','',['class'=>'form-control','placeholder'=>trans('messages.title')])!!}
											</div>
										  <div class="form-group">
										    {!! Form::textarea('description','',['size' => '30x3', 'class' => 'form-control ', 'placeholder' => trans('messages.description'),'data-autoresize' => 1,"data-show-counter" => 1,"data-limit" => config('config.textarea_limit')])!!}
										    <span class="countdown"></span>
										  </div>
										  <div class="form-group">
										  	{!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right btn-sm']) !!}
										  </div>
										{!! Form::close() !!}
									</div>
								</div>
								<div class="row" style="margin-top: 15px;">
									<div class="col-md-12">
										<div class="table-responsive">
											<table data-sortable class="table table-hover table-striped table-bordered "  id="tax-sub-task-table" data-source="/tax-sub-task/lists" data-extra="&task_id={{$task->id}}">
												<thead>
													<tr>
														<th>{!! trans('messages.title') !!}</th>
														<th>{!! trans('messages.description') !!}</th>
														<th>{!! trans('messages.user') !!}</th>
														<th>{!! trans('messages.date') !!}</th>
														<th data-sortable="false" >{!! trans('messages.option') !!}</th>
													</tr>
												</thead>
												<tbody>
													<tr><td colspan="5" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane animated fadeInRight" id="comment-tab">
							<div class="user-profile-content">
							{!! Form::model($task,['method' => 'POST','route' => ['tax-task-comment.store',$task->id] ,'class' => 'tax-task-comment-form','id' => 'tax-task-comment-form','data-refresh' => 'load-task-comment']) !!}
								  <div class="form-group">
								    {!! Form::textarea('comment','',['size' => '30x1', 'class' => 'form-control ', 'placeholder' => 'Enter Your '.trans('messages.comment'),'data-autoresize' => 1,'style' => 'border:0px;border-bottom:1px solid #cccccc;'])!!}
								    <span class="countdown"></span>
								  </div>
								  {!! Form::submit(trans('messages.post'),['class' => 'btn btn-primary pull-right btn-sm']) !!}
								{!! Form::close() !!}
								<div class="clear"></div>

								<h2><strong>{!! trans('messages.comment') !!}</strong> {!! trans('messages.list') !!}</h2>
								<div id="load-task-comment" data-extra="&id={{$task->id}}" data-source="/tax-task-comment">
									<div class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
								</div>
							</div>
						</div>
						<div class="tab-pane animated fadeInRight" id="note-tab">
							<div class="user-profile-content">
							{!! Form::model($task,['method' => 'POST','route' => ['tax-task-note.store',$task->id] ,'class' => 'tax-task-note-form','id' => 'tax-task-note-form','data-no-form-clear' => 1]) !!}
							   <div class="form-group">
							    {!! Form::textarea('note',($task->TaskNote->where('user_id',Auth::user()->id)->count()) ? $task->TaskNote->where('user_id',Auth::user()->id)->first()->note : '',['size' => '30x10', 'class' => 'form-control notebook', 'placeholder' => trans('messages.note'),'data-autoresize' => 1])!!}
							    <span class="countdown"></span>
							   </div>
						 	{!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
							{!! Form::close() !!}
							<div class="clear"></div>
							</div>
						</div>
						<div class="tab-pane animated fadeInRight" id="attachment-tab">
							<div class="user-profile-content">
							{!! Form::model($task,['files'=>'true','method' => 'POST','route' => ['tax-task-attachment.store',$task->id] ,'class' => 'tax-task-attachment-form','id' => 'tax-task-attachment-form','data-table-refresh' => 'tax-task-attachment-table']) !!}
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											{!! Form::label('title',trans('messages.title'),[])!!}
											{!! Form::input('text','title','',['class'=>'form-control','placeholder'=>trans('messages.title')])!!}
										</div>
										<div class="form-group">
											<input type="file" name="attachments" id="attachments" class="btn btn-default" title="{!! trans('messages.select').' '.trans('messages.file') !!}">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											{!! Form::label('description',trans('messages.description'),[])!!}
											{!! Form::textarea('description','',['size' => '30x3', 'class' => 'form-control', 'placeholder' => trans('messages.description'),"data-show-counter" => 1,"data-limit" => config('config.textarea_limit'),'data-autoresize' => 1])!!}
											<span class="countdown"></span>
										</div>
									</div>
								</div>
								{!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}	
								{!! Form::close() !!}
								<div class="clear"></div>
								<h2><strong>{!! trans('messages.attachment') !!}</strong> {!! trans('messages.list') !!}</h2>
								<div class="table-responsive">
									<table class="table table-hover table-striped table-bordered" id="tax-task-attachment-table" data-source="/tax-task-attachment/lists" data-extra="&task_id={{$task->id}}">
										<thead>
											<tr>
												<th>{!! trans('messages.title') !!}</th>
												<th>{!! trans('messages.description') !!}</th>
												<th>{!! trans('messages.date') !!}</th>
												<th>{!! trans('messages.option') !!}</th>
											</tr>
										</thead>
										<tbody>
											<tr><td colspan="4" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="tab-pane animated fadeInright" id="activity-log-tab">

							<div class="user-profile-content" id="load-task-activity" data-extra="&id={{$task->id}}" data-source="/tax-task-activity">
								<div class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
							</div>
						</div>	
					</div>					
				</div>

				<div class="box-info">
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.rating') !!}
					</h2>
					@if($task->user_id == Auth::user()->id)
					<div class="additional-btn">
						<a class="additional-icon" id="dropdownMenu4" data-toggle="dropdown">
							<i class="fa fa-cog fa-lg icon"></i>
						</a>
						<ul class="dropdown-menu pull-right animated half flipInX" role="menu" aria-labelledby="dropdownMenu4">
							<li role="presentation"><a role="menuitem" tabindex="-1" href="#" data-ajax="1" data-extra="&task_id={{$task->id}}&sub_task_rating=0" data-source="/tax-task-rating-type" style="color:black;" data-refresh="show-rating-table">{{trans('messages.taxtask').' '.trans('messages.rating')}}</a></li>
							<li role="presentation"><a role="menuitem" tabindex="-1" href="#" data-ajax="1" data-extra="&task_id={{$task->id}}&sub_task_rating=1" data-source="/tax-task-rating-type" style="color:black;" data-refresh="show-rating-table">{{trans('messages.sub').' '.trans('messages.taxtask').' '.trans('messages.rating')}}</a></li>
						</ul>
					</div>
					@endif
					@if(!$task->sub_task_rating)
						<div class="table-responsive">
							<table data-sortable class="table table-hover table-striped table-bordered ajax-table show-table" id="tax-task-rating-table" data-source="/tax-task-rating/lists" data-extra="&task_id={{$task->id}}">
								<thead>
									<tr>
										<th>{{ trans('messages.user') }}</th>
										<th>{{ trans('messages.rating') }}</th>
										<th>{{ trans('messages.comment') }}</th>
										<th>{{ trans('messages.date') }}</th>
										@if($task->user_id == Auth::user()->id)
											<th data-sortable="false">{{ trans('messages.option') }}</th>
										@endif
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>
						</div>
					@else
						<div class="table-responsive">
							<table data-sortable class="table table-hover table-striped table-bordered ajax-table show-table" id="tax-sub-task-rating-table" data-source="/tax-sub-task-rating/lists" data-extra="&task_id={{$task->id}}">
								<thead>
									<tr>
										<th>{{ trans('messages.user') }}</th>
										<th>{{ trans('messages.rating') }}</th>
										@if($task->user_id == Auth::user()->id)
											<th data-sortable="false">{{ trans('messages.option') }}</th>
										@endif
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>
						</div>
					@endif
				</div>
			</div>
			<div class="col-md-4">
                <div class="box-info full" style="position: relative;">
                   	<h2><strong>{!!trans('messages.taxtask').'</strong> '.trans('messages.detail')!!} 
						@if($task->status_cycle==1)
							<span class="label" style="background:#8a8a8a" > Update 1 </span>
						@elseif($task->status_cycle==2)
							<span class="label" style="background:#383838" > Update 2 </span>
						@else
							<span class="label" style="background:#ddd" > Normal </span>
						@endif
                   		<div class="additional-btn">
							<div class="btn-group">
							  	@if(Entrust::can('edit-task') && $task->user_id == Auth::user()->id)
							  		<a href="#" data-href="/taxtask/{{$task->id}}/edit" class="btn btn-default btn-xs" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
							  	@endif
							  	@if(Entrust::can('delete-task'))
							  		{!! delete_form(['taxtask.destroy',$task->id],['redirect' => '/taxtask']) !!}
							  	@endif
							</div>
                   		</div>
                   	</h2>
					<!--<p class="text-center"><strong>{{$task->title}}</strong></p> -->
					  <div class="taskstatusdiv">
					 
					  {!! Form::model($task,['method' => 'POST','route' => ['tax-task.status',$task] ,'class' => 'task-status-form2','data-redirect' => '/taxtask/'.$task->id, 'id' => 'task-status-form2']) !!}

						@php  $colorbg = ''; @endphp
						
						@foreach($task_statuses as $status)
							@if($task->TaskStatus->name == $status->name)
								@php
									$colorbg = $status->color;
								@endphp
							@endif  
						@endforeach
						  
						<select class="form-control" id="taskstatus" name="taskstatus" style="border-color: transparent;"  > 
							@foreach($task_statuses as $status)
								@if(in_array($status->name, $userWiseTaskStatus)) 
									<option value="{{ $status->id }}"  {{ ($task->TaskStatus->name == $status->name) ? 'selected':'' }}  >{{ $status->name }}</option>
								@else  
									<option style="color: #fff; background:#ddd;" value="{{ $status->id }}" disabled {{ ($task->TaskStatus->name == $status->name) ? 'selected':'' }}  >{{ $status->name }}</option>
								@endif
								
							@endforeach
						</select>
						<div class="row" id="status_reason_div">
							<div class="col-sm-2"></div>
							<div class="col-sm-8" > 
								<div class="form-group">
									{!! Form::textarea('status_reason','',['size' => '30x1', 'class' => 'form-control ', 'placeholder' => 'Enter Task On Hold Reason','data-autoresize' => 1,'style' => 'border:0px;border-bottom:1px solid #cccccc;'])!!}
									<span class="countdown"></span>
								</div>
							</div>
							
						</div>	
						
						<div class="row" id="due_date_hold_div">
							<div class="col-md-3"></div>
							<div class="col-md-6">
								<div class="form-group text-left">
									{!! Form::label('due_date',trans('messages.due').' '.trans('messages.date'),[])!!} <small>(if you want to change)</small>
									{!! Form::input('text','due_date',isset($task->due_date) ?  date('m-d-Y',strtotime($task->due_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.due').' '.trans('messages.date'),'readonly' => 'true'])!!}
								</div>
							</div>
						</div>
						<div class="row" id="second_reviewer_div">
							<div class="col-md-3"></div>
							<div class="col-md-6">
								<div class="form-group text-left">
									<input type="hidden" name="first_reviewer_user_id" value="{{$reviewer_user}}">
									{!! Form::label('user','Second '.trans('messages.reviewer').' '.trans('messages.user'),[])!!}
					            	{!! Form::select('second_review_user_id', $users, isset($second_reviewer_user) ? $second_reviewer_user : '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
								</div>
							</div>
						</div>
						{!! Form::submit('Submit', ['class' => 'btn btn-primary btn-sm']) !!}
						
						{!! Form::close() !!}
					  </div>   
					  

                   	  <div id="load-task-detail" data-extra="&id={{$task->id}}" data-source="/tax-task-detail"></div>
                </div>
			</div>
		</div>

		<div class="modal fade" id="reasonModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">

			<div class="modal-dialog" role="document">
				<div class="modal-content">

					<div class="modal-header">
						<h4 class="modal-title">Task Due Date Reason Required</h4>
					</div>

					<div class="modal-body">
						<textarea id="due_reason"
								class="form-control"
								placeholder="Please enter due reason"
								rows="3"></textarea>

						<small id="reason_error"
							style="color:red; display:none;">
							Task Due Date Reason is required.
						</small>
					</div>

					<div class="modal-footer">
						<button type="button"
								id="saveReason"
								class="btn btn-primary">
							Submit
						</button>
					</div>

				</div>
			</div>
		</div>
	@stop
	@push('push_scripts')
    <script type="text/javascript">
        $(function (){
			var loadChecklists = 0;
			$('a[href="#checklist-task-tab"]').on('click', function (e) {
                e.preventDefault();
				var t='load-task-checklists',
                a = "ajax=1" + $("#" + t).attr("data-extra"),
                e = $("#" + t).attr("data-source");
				if(loadChecklists == 0){
					$.ajax({
						url: e,
						error: function(t) {},
						data: a,
						dataType: "html",
						success: function(a) {
							$("#" + t).html(a), $("#" + t + " .textAvatar").nameBadge(), $(".show-table td:last-child").addClass("text-right");
							$('.icheck').iCheck({
								checkboxClass: "icheckbox_flat-blue",
								radioClass: "icheckbox_flat-blue",
								increaseArea: "20%"
							});
							loadChecklists++; 
						},
						type: "POST"
					});
				}
			});	
			var loadActivitys = 0;
            $('a[href="#activity-log-tab"]').on('click', function (e) {
				if(loadActivitys!=0){return;}
				e.preventDefault();
				var t='load-task-activity',
                a = "ajax=1" + $("#" + t).attr("data-extra"),
                e = $("#" + t).attr("data-source");
                $.ajax({
                    url: e,
                    error: function(t) {},
                    data: a,
                    dataType: "html",
                    success: function(a) {
                        $("#" + t).html(a), $("#" + t + " .textAvatar").nameBadge(), $(".show-table td:last-child").addClass("text-right");
                        $('.icheck').iCheck({
                            checkboxClass: "icheckbox_flat-blue",
                            radioClass: "icheckbox_flat-blue",
                            increaseArea: "20%"
                        });
						loadActivitys++;
                    },
                    type: "POST"
                });
			});	
			var loadComment = 0;
			$('a[href="#comment-tab"]').on('click', function (e) {
				if(loadComment!=0){return;}
				e.preventDefault();
				var t='load-task-comment',
                a = "ajax=1" + $("#" + t).attr("data-extra"),
                e = $("#" + t).attr("data-source");
                $.ajax({
                    url: e,
                    error: function(t) {},
                    data: a,
                    dataType: "html",
                    success: function(a) {
                        $("#" + t).html(a), $("#" + t + " .textAvatar").nameBadge(), $(".show-table td:last-child").addClass("text-right");
                        $('.icheck').iCheck({
                            checkboxClass: "icheckbox_flat-blue",
                            radioClass: "icheckbox_flat-blue",
                            increaseArea: "20%"
                        });
						loadComment++;
                    },
                    type: "POST"
                });
			});	
			
			function m(t) {
				//var t = t.replace('#', '');
				var table = $(document).find(t).find("table"); // Find the table inside the target div
				
				if (table.attr("data-extra")) var a = "table=table" + table.attr("data-extra");
				else var a = "table=table";

				$.ajax({
					url: table.attr("data-source"),
					data: a,
					error: function(t) {},
					dataType: "html",
					success: function(a) {
						$(document).find(t).find("table > tbody").html(a); 
						$(document).find(t).find("table  td:last-child").addClass("text-right");
					},
					type: "POST"
				})
			}
			$(function (){
				var loadedArray = [];
				$('a.ajax-tab-link').on('click', function (e) {
					e.preventDefault();
					var d = $(this).attr("href");
					if($.inArray(d, loadedArray) === -1){ m(d); loadedArray.push(d);}
				});   
			}); 
           
        });

		$(document).ready(function () {

		$('#taskstatus').on('change', function () {

				let selectedStatus = $('#taskstatus option:selected').text().trim();
				let dueDate = $('input[name="due_date"]').val();

				if (selectedStatus === 'Completed' && dueDate !== '') {

					// ✅ SAFE date parsing (mm-dd-yyyy)
					let parts = dueDate.split('-');
					let due = new Date(parts[2], parts[0]-1, parts[1]);
					let today = new Date();

					due.setHours(0,0,0,0);
					today.setHours(0,0,0,0);

					if (due < today) {

						$('#reasonModal').modal({
							backdrop: 'static',   // prevent outside click close
							keyboard: false       // prevent ESC close
						});

						$('#due_reason').val('').focus();
					}
				}
			});


			$('#saveReason').click(function(){

				let reason = $('#due_reason').val().trim();

				if(reason === ''){
					alert('Please enter reason');
					$('#due_reason').focus();
					return;
				}

				// remove old hidden field if exists
				$('input[name="due_reason"]').remove();

				// append hidden field to form
				$('<input>').attr({
					type: 'hidden',
					name: 'due_reason',
					value: reason
				}).appendTo('#task-status-form2');

				$('#reasonModal').modal('hide');
			});

		});

    </script>
    @endpush
