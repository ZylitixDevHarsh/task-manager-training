@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!!'Support '.trans('messages.task') !!}</li>
		</ul>
	@stop
	
	@section('content')
	<div class="row">
		@if(Entrust::can('create-task'))
			<div class="col-sm-12 collapse" id="box-detail">
				<div class="box-info">
					<h2><strong>{!! trans('messages.add_new') !!}</strong> {!!'Support '.trans('messages.task') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div>
					</h2>
					{!! Form::open(['route' => 'support-task.store','role' => 'form', 'class'=>'support-task-form','id' => 'support-task-form']) !!}
						@include('support_task._form')
					{!! Form::close() !!}
				</div>
			</div>
		@endif
		
		<div class="col-sm-12 collapse" id="box-detail-filter">
			<div class="box-info">
				<h2><strong>{!! trans('messages.filter') !!}</strong> {!! 'Support '.trans('messages.task') !!}
				<div class="additional-btn">
					<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
				</div></h2>
				{!! Form::open(['url' => 'filter','id' => 'support-task-filter-form','data-no-form-clear' => 1]) !!}
					<div class="row">
					    <div class="col-md-3">
							<div class="form-group">
							  <label for="to_date">{!! trans('messages.user') !!}</label>
							  {!! Form::select('user_id[]', $users,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							</div>
					    </div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="start_date_range">{{trans('messages.submit').' '.trans('messages.date')}}</label>
								<div class="input-daterange input-group">
									<input type="text" class="input-sm form-control" name="start_date_start" readonly />
									<span class="input-group-addon">to</span>
									<input type="text" class="input-sm form-control" name="start_date_end" readonly />
								</div>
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
				<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! 'Support '.trans('messages.task') !!}
				<div class="additional-btn">
					<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
					@if(Entrust::can('create-task'))
					<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button>
					@endif
				</div>
				</h2>
				@include('global.datatable',['table' => $table_data['support-task-table']])
			</div>
		</div>
	</div>
	@stop

	@push('push_scripts')
		<script type="text/javascript">
			$(function(){
				
			$('#myModal').on('hidden.bs.modal', function (e) {
    			location.reload();
				});
			});	
		</script>		
	@endpush