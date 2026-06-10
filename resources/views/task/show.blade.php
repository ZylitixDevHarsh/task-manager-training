@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/task">{!! trans('messages.task') !!}</a></li>
		    <li class="active">{{$task->title}}</li>
		</ul>
	@stop
        
	@section('content')
	    <link rel="Stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.15/themes/base/jquery-ui.css" />
        	<style>
        	.switch-blue {
        	position: relative;
        	display: inline-block;
        	width: 48px;
        	height: 22px;
        	}
        
        	.switch-blue input {
        	opacity: 0;
        	width: 0;
        	height: 0;
        	}
        
        	.slider-blue {
        	position: absolute;
        	cursor: pointer;
        	top: 0;
        	left: 0;
        	right: 0;
        	bottom: 0;
        	background-color: #ccc;
        	transition: 0.4s;
        	border-radius: 34px;
        	}
        
        	.slider-blue:before {
        	position: absolute;
        	content: "";
        	height: 17px;
        	width: 17px;
        	left: 3px;
        	bottom: 3px;
        	background-color: white;
        	transition: 0.4s;
        	border-radius: 50%;
        	}
        
        	.switch-blue input:checked + .slider-blue {
        	background-color: #2196F3; /* blue when active */
        	}
        
        	.switch-blue input:checked + .slider-blue:before {
        	transform: translateX(24px);
        	}
        
        	/* Optional subtle shadow for the toggle knob */
        	.slider-blue:before {
        	box-shadow: 0 0 2px rgba(0,0,0,0.3);
        	}
        </style>
		<div class="row">
			<div class="col-md-8">
				<div class="box-info full">
					<ul class="nav nav-tabs nav-justified">
					  <li class="active"><a href="#detail-tab" data-toggle="tab"><i class="fa fa-home"></i> {!! trans('messages.detail') !!}</a></li>
					  <li><a href="#checklist-task-tab" data-toggle="tab"><i class="fa fa-check"></i> Checklists </a></li> 
					  <li><a href="#supporter-task-tab" class="ajax-tab-link"  data-toggle="tab"><i class="fa fa-support"></i> {!! ' Supporter '!!}</a></li>
					  <li><a href="#sub-task-tab" class="ajax-tab-link"  data-toggle="tab"><i class="fa fa-tasks"></i> {!! trans('messages.sub').' '.trans('messages.task') !!}</a></li>
					  <li><a href="#comment-tab" data-toggle="tab"><i class="fa fa-comment"></i> {!! trans('messages.comment') !!}</a></li>
					  <li><a href="#note-tab" data-toggle="tab"><i class="fa fa-pencil"></i> {!! trans('messages.note') !!}</a></li>
					  <li><a href="#attachment-tab" class="ajax-tab-link"  data-toggle="tab"><i class="fa fa-paperclip"></i> {!! trans('messages.attachment') !!}</a></li>
					  <li><a href="#activity-log-tab" data-toggle="tab"><i class="fa fa-bars"></i> {!! trans('messages.activity') !!}</a></li>
					  
					</ul>
					<div class="tab-content">
						<div class="tab-pane animated active fadeInRight" id="detail-tab">
							<div class="user-profile-content">
								
								<div id="load-task-description" data-extra="&id={{$task->id}}" data-source="/task-description"></div>
				                {!! Form::model($task,['method' => 'POST','route' => ['task.progress',$task] ,'class' => 'task-progress-form','id' => 'task-progress-form','data-refresh' => 'load-task-detail']) !!}

				                <div class="row" style="padding-top: 20px;">
				                	<div class="col-md-4">
				                	</div>
				                		<div class="col-md-4">
				                		</div>	
									<div class="col-md-4">
										
						                @php $supporter = array();@endphp
										 
										@foreach($task->user_support as $user)
											    @php $supporter[]=$user->id;@endphp	
									    @endforeach
										@if($task->client_id != 9 && $runninghometask->seconds == '')
											@if($task->TaskStatus->is_last!=1 ||  in_array(Auth::user()->id, $supporter))
												<div id="t1" class="badge">00:00</div>
												<a href="#."  data-source="/task-start" data-ajax="1" data-extra="&task_id={{$task->id}}" class="btn btn-success btn-sm timerbtn1">Start</a>
												<a href="#."  data-source="/task-resume" data-ajax="1" data-extra="&task_id={{$task->id}}" class="btn btn-success btn-sm timerbtn1">Resume</a>
												<a href="#." data-source="/task-stop" data-ajax="1" data-extra="&task_id={{$task->id}}" class="btn btn-primary btn-sm timerbtn1" data-refresh="load-task-timer-activity" > Stop </a>
											@endif
										@endif
									</div>	
				        		</div>
								
				                {!! Form::close() !!}
				                <div class="clear"></div>
								@if($task->TaskStatus->is_last!=1)
									@push('push_scripts')
									<script type="text/javascript">
										$(function(){
											$(".timerbtn1").hide();
											$("a[data-source='/task-start']").show();
											$(".timerbtn1").click(function(){
												switch($(this).attr("data-source"))
												{
													case "/task-start":
														s = parseInt($("input[name='s']").val());
														if(isNaN(s))
														{
															s = 0;
															$("input[name='s']").val(0);
														}
														//you can specify action via object or a string
														$("#t1").timer({
															action: 'start', 
															seconds:s
														});
														$(".timerbtn1").hide();
														$("a[data-source='/task-pause']").show();
														$("a[data-source='/task-stop']").show();
														//$("input[name='s']").attr("disabled", "disabled");
														$("#t1").addClass("badge-important");
														break;
													
													case "/task-resume":
														//you can specify action via string
														$("#t1").timer({action: 'resume'});
														$(".timerbtn1").hide();
														$("a[data-source='/task-pause']").show();
														$("a[data-source='/task-stop']").show();
														$("#t").addClass("badge-important");
														break;
													
													case "/task-pause":
														//you can specify action via object
														$("#t1").timer({action: 'pause'});
														$(".timerbtn1").hide();
														$("a[data-source='/task-resume']").show();
														$("a[data-source='/task-stop']").show();
														$("#t1").removeClass("badge-important");
														break;

													case "/task-stop":
														//you can specify action via object
														$("#t1").timer('reset');
														$("#t1").html('00:00');
														$(".timerbtn1").hide();
														$("a[data-source='/task-start']").show();
														$("#t1").removeClass("badge-important");
														break;	
												}
												
												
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
													$("#t1").timer({
														action: 'pause', 
														seconds:s
													});
													$("#t1").html(s.toHHMMSS());
													$(".timerbtn1").hide();
													$("a[data-source='/task-resume']").show();
													$("a[data-source='/task-stop']").show();
													$("#t1").removeClass("badge-important");
												});
											</script>	
										@elseif($runningseconds->seconds != 0)
										<script type="text/javascript">
												$(function(){
													var s = '{{ $runningseconds->seconds }}';
													$("#t1").timer({
														action: 'start', 
														seconds:s
													});
													$(".timerbtn1").hide();
													$("a[data-source='/task-pause']").show();
													$("a[data-source='/task-stop']").show();
													$("#t1").addClass("badge-important");
												});
											</script>	
										@endif
									@endpush
								@endif
							</div>

							<h2><strong>{!! trans('messages.task') !!}</strong> {!! trans('messages.activity') !!}</h2>
							<div class="table-responsive" style="padding: 15px;">
								<table class="table table-hover table-striped table-bordered  show-table" id="load-task-timer-activity" data-extra="&id={{$task->id}}" data-source="/task-time-activity">
								</table>
							</div>	
						</div>
						<div class="tab-pane animated fadeInRight" id="checklist-task-tab">
                            <div class="user-profile-content">
                                <p class="text-right"></p>
									
                                    <div id="load-acc-task-checklists" data-extra="&id={{$task->id}}&title={{$task->title}}" data-source="/acc-task-checklists">
										<div class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>	
									</div> 
                            </div>  
                        </div>
                        	<div class="tab-pane animated fadeInRight" id="supporter-task-tab">
							<div class="user-profile-content" style="margin-bottom: 112px;">
								<div class="row">
									<div class="col-md-12">
										{!! Form::model($task,['method' => 'POST','route' => ['task.add-supporter-task',$task->id] ,'class' => 'supporter-task-form','id' => 'supporter-task-form','data-table-refresh' => 'supporter-task-table']) !!}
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
											<table data-sortable class="table table-hover table-striped table-bordered "  id="supporter-task-table" data-source="/supporter-task/lists" data-extra="&task_id={{$task->id}}">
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
										{!! Form::model($task,['method' => 'POST','route' => ['task.add-sub-task',$task->id] ,'class' => 'sub-task-form','id' => 'sub-task-form','data-table-refresh' => 'sub-task-table']) !!}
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
											<table data-sortable class="table table-hover table-striped table-bordered "  id="sub-task-table" data-source="/sub-task/lists" data-extra="&task_id={{$task->id}}">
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
							{!! Form::model($task,['method' => 'POST','route' => ['task-comment.store',$task->id] ,'class' => 'task-comment-form','id' => 'task-comment-form','data-refresh' => 'load-task-comment']) !!}
								  <div class="form-group">
								    {!! Form::textarea('comment','',['size' => '30x1', 'class' => 'form-control ', 'placeholder' => 'Enter Your '.trans('messages.comment'),'data-autoresize' => 1,'style' => 'border:0px;border-bottom:1px solid #cccccc;'])!!}
								    <span class="countdown"></span>
								  </div>
								  {!! Form::submit(trans('messages.post'),['class' => 'btn btn-primary pull-right btn-sm']) !!}
								{!! Form::close() !!}
								<div class="clear"></div>

								<h2><strong>{!! trans('messages.comment') !!}</strong> {!! trans('messages.list') !!}</h2>
								<div id="load-task-comment" data-extra="&id={{$task->id}}" data-source="/task-comment">
									<div class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
								</div>
							</div>
						</div>
						<div class="tab-pane animated fadeInRight" id="note-tab">
							<div class="user-profile-content">
							{!! Form::model($task,['method' => 'POST','route' => ['task-note.store',$task->id] ,'class' => 'task-note-form','id' => 'task-note-form','data-no-form-clear' => 1]) !!}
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
							{!! Form::model($task,['files'=>'true','method' => 'POST','route' => ['task-attachment.store',$task->id] ,'class' => 'task-attachment-form','id' => 'task-attachment-form','data-table-refresh' => 'task-attachment-table']) !!}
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
									<table class="table table-hover table-striped table-bordered " id="task-attachment-table" data-source="/task-attachment/lists" data-extra="&task_id={{$task->id}}">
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

							<div class="user-profile-content" id="load-task-activity" data-extra="&id={{$task->id}}" data-source="/task-activity">
								<div class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
							</div>
						</div>	
					</div>					
				</div>

				<div class="box-info">
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.rating') !!}
					</h2>
				    @php 
					 $review_user = $task->user_review->first();
					@endphp
						
					@if((isset($review_user->pivot->user_id) && $review_user->pivot->user_id == Auth::user()->id) || in_array(Auth::user()->id, $teamLeaderId))
					<div class="additional-btn">
						<a class="additional-icon" id="dropdownMenu4" data-toggle="dropdown">
							<i class="fa fa-cog fa-lg icon"></i>
						</a>
						<ul class="dropdown-menu pull-right animated half flipInX" role="menu" aria-labelledby="dropdownMenu4">
							<li role="presentation"><a role="menuitem" tabindex="-1" href="#" data-ajax="1" data-extra="&task_id={{$task->id}}&sub_task_rating=0" data-source="/task-rating-type" style="color:black;" data-refresh="show-rating-table">{{trans('messages.task').' '.trans('messages.rating')}}</a></li>
							<li role="presentation"><a role="menuitem" tabindex="-1" href="#" data-ajax="1" data-extra="&task_id={{$task->id}}&sub_task_rating=1" data-source="/task-rating-type" style="color:black;" data-refresh="show-rating-table">{{trans('messages.sub').' '.trans('messages.task').' '.trans('messages.rating')}}</a></li>
						</ul>
					</div>
					@endif
					@if(!$task->sub_task_rating)
						<div class="table-responsive">
							<table data-sortable class="table table-hover table-striped table-bordered ajax-table show-table" id="task-rating-table" data-source="/task-rating/lists" data-extra="&task_id={{$task->id}}">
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
							<table data-sortable class="table table-hover table-striped table-bordered ajax-table show-table" id="sub-task-rating-table" data-source="/sub-task-rating/lists" data-extra="&task_id={{$task->id}}">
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
                   	<h2><strong>{!!trans('messages.task').'</strong> '.trans('messages.detail')!!}
                   		<div class="additional-btn">
							<div class="btn-group">
					
								@if($task->client_id != 9)
							  	@if(Entrust::can('edit-task') && $task->user_id == Auth::user()->id || (isset($review_user->pivot->user_id) && $review_user->pivot->user_id == Auth::user()->id))
							  		<a href="#" data-href="/task/{{$task->id}}/edit" class="btn btn-default btn-xs" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
							  	@endif
								@endif
							  	@if(Entrust::can('delete-task'))
							  		{!! delete_form(['task.destroy',$task->id],['redirect' => '/task']) !!}
							  	@endif
							</div>
                   		</div>
                   	</h2>
					<p class="text-center"><strong>{{$task->title}}</strong></p>
					  <div class="taskstatusdiv" >
					  {!! Form::model($task,['method' => 'POST','route' => ['task.status',$task] ,'class' => 'task-status-form','id' => 'task-status-form', 'data-submit'=>'2', 'data-redirect-duration'=>'1000', 'data-redirect'=>'/task/'.$task->id]) !!}

						<select class="form-control" id="taskstatus" name="taskstatus" style="border-color: transparent;"  > 
						@foreach($task_statuses as $status)
								<option value="{{ $status->id }}" {{ ($task->TaskStatus->name == $status->name) ? 'selected':'' }}   >{{ $status->name }}</option>
						@endforeach
						</select>
						
						{!! Form::close() !!}
					  </div>   
					  
					  @if($task->TaskStatus->is_last==1)

					    {!! Form::model($task,['method' => 'POST','route' => ['task.billed',$task] ,'class' => 'task-billed-form','id' => 'task-billed-form', 'data-submit'=>'1', 'data-redirect-duration'=>'100', 'data-redirect'=>'/task/'.$task->id]) !!}
					  
					    <div class="row">
							<div class="col-md-3">
							</div>	
							<div class="form-check form-group col-md-3">
								<input class="form-check-input" type="radio" name="billed" value="2"  id="billed" {{ ($task->billed == 2) ? 'checked':'' }}>
								<label class="form-check-label" for="billed">
									Billed
								</label>
							</div>
							<div class="form-check form-group col-md-3">
								<input class="form-check-input" type="radio" name="billed" id="unbilled" value="1" {{ ($task->billed == 1) ? 'checked':'' }} >
								<label class="form-check-label" for="unbilled">
									Un-Billed
								</label>
							</div>
						</div>
						{!! Form::close() !!}
					  @endif

                   	  <div id="load-task-detail" data-extra="&id={{$task->id}}" data-source="/task-detail"></div>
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
				var t='load-acc-task-checklists',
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
    </script>
    @endpush