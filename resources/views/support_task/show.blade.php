@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/support-task">{!! 'Support '.trans('messages.taxtask') !!}</a></li>
<!--<li class="active">{{$task->title}}</li> -->
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-md-12">
				<div class="box-info">
					<ul class="nav nav-tabs nav-justified">
					  <li ><a href="#detail-tab" data-toggle="tab"><i class="fa fa-home"></i> {!! trans('messages.detail') !!}</a></li>
					 
					  
					</ul>
					<div class="tab-content">
						<div class="tab-pane animated active fadeInRight" id="detail-tab">
							<div class="user-profile-content">
								
								<div id="load-task-description" data-extra="&id={{$task->id}}" data-source="/support-task-description"></div>
								<!--<div id="load-task-activity" data-extra="&id={{$task->id}}" data-source="/task-activity"></div> -->

							</div>

							<h2><strong>{!! 'Support '. trans('messages.task') !!}</strong> {!! trans('messages.activity') !!}</h2>
							<div class="table-responsive" style="padding: 15px;">
								<table class="table table-hover table-striped table-bordered  show-table" id="load-task-timer-activity" data-extra="&id={{$task->id}}" data-source="/support-task-time-activity">
								</table>
							</div>	
						</div>

					</div>					
				</div>

			</div>

		</div>
	@stop

 