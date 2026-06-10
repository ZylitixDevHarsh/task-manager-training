@extends('layouts.app')
	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.task') !!}</li>
		</ul>
	@stop
	@section('content')
		<div class="row">
			
			

			<div class="col-sm-12 collapse" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong> Recurring {!! trans('messages.task') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','id' => 'task-filter-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									{!! Form::label(trans('messages.clients'))!!}
									{!! Form::select('client_id', $clients, '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
								</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label>{!! trans('messages.frequency') !!}</label>
									{!! Form::select('task_frequency_id[]', $task_frequency,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'), 'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label >{!! trans('messages.status') !!}</label>
									{!! Form::select('status_id',['1' => trans('messages.active'),'0' => trans('messages.inactive')],'',['class'=>'form-control show-tick','title'=>trans('messages.select_one')])!!}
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
					<h2><strong>{!! trans('messages.list_all') !!}</strong> Recurring {!! trans('messages.task') !!}
					<div class="additional-btn">
						<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
					</div>
					</h2>
					@include('global.datatable',['table' => $table_data['task-recurring-table']])
				</div>
			</div>
		</div>

	@stop

	@push('push_scripts')
		<script type="text/javascript">
			
			$(function(){
				$("input[name='isActive']").click(function() {
					let sel_t = this.value;
					alert(sel_t);
					console.log(123);
				});
				
				
			});	
		</script>		
	@endpush
