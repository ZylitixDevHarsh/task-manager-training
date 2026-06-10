@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.taxtask').' '.trans('messages.checklist') !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			@if(Entrust::can('create-task-checklist'))
				<div class="col-sm-12 collapse" id="box-detail">
					<div class="box-info">
						<h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.task').' '.trans('messages.checklist') !!}
						<div class="additional-btn">
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
						</div>
						</h2>
						{!! Form::open(['route' => 'task-checklist.store','role' => 'form', 'class'=>'task-checklist-form','id' => 'task-checklist-form']) !!}
							@include('tax_task_checklist._form')
						{!! Form::close() !!}
					</div>
				</div>
			@endif
			<div class="col-sm-12 collapse" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.task') !!}
						<div class="additional-btn">
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
						</div>
					</h2>
					{!! Form::open(['url' => 'filter','id' => 'task-checklist-filter-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! 'Tax returns '.trans('messages.type') !!}</label>
									{!! Form::select('tax_type', config('config.tax_types'),'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
							  	</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">Checklist Stage</label>
									{!! Form::select('stage_type', config('config.checklist_stage_types'),'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
							  	</div>
							</div>
						</div>
						<div class="form-group">
							<button type="submit" class="btn btn-default btn-success pull-right">{!! trans('messages.filter') !!}</button>
						</div>
					{!! Form::close() !!}
				</div>
			</div>

			<div class="col-sm-12">
				<div class="box-info full">
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.task') !!}
					<div class="additional-btn">
						<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
						@if(Entrust::can('create-task-checklist'))
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button>
						@endif
					</div>
					</h2>
					@include('global.datatable',['table' => $table_data['task-table']]) 
				</div>
			</div>

		</div>

	@stop

	@push('push_scripts')
		<script type="text/javascript">
			$(function(){
				
			});	
		</script>	
	@endpush