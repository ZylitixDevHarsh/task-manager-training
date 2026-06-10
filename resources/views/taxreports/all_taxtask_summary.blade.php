@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li>{!! trans('messages.report') !!}</li>
		    <li class="active">All Tax {!! trans('messages.task').' '.trans('messages.summary') !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<!--<div class="col-sm-12 collapse in" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong>
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','id' => 'all-taxtask-summary-form','data-no-form-clear' => 1]) !!}
						<div class="form-group">
							<button type="submit" class="btn btn-default btn-success pull-right">{!! trans('messages.filter') !!}</button>
						</div>
					{!! Form::close() !!}
				</div>
			</div> -->
			<div class="col-sm-12">
				<div class="box-info full">
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.task').' '.trans('messages.summary') !!}
						<!--<div class="additional-btn">
							<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
						</div>-->
					</h2>
					@include('global.datatable',['table' => $table_data['all-taxtask-summary-table']])
				</div>
			</div>
		</div>

	@stop

	@push('push_scripts')
    <script type="text/javascript">
      
    </script>
    @endpush