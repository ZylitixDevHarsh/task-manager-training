@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li>{!! trans('messages.report') !!}</li>
		    <li class="active">{!! 'monthly'.' '.trans('messages.task').' '.trans('messages.summary') !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-sm-12 collapse in" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong>
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','id' => 'monthly-task-summary-demo-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label >Clock Stop Date Range </label>
									<div class="input-daterange input-group">
									    <input type="text" class="input-sm form-control" name="clock_daterange_start" value="{!! date('m-01-Y') !!}" readonly />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" name="clock_daterange_end" value="{!! date('t-m-Y') !!}" readonly />
									</div>
								</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.category') !!}</label>
									{!! Form::select('task_category_id[]', $task_categories,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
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
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! 'Monthly '.trans('messages.summary') !!}
						<div class="additional-btn">
							<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
						</div>
					</h2>
					@include('global.datatable',['table' => $table_data['monthly-task-summary-table']])
				</div>
			</div>
		</div>

	@stop

	@push('push_scripts')
<script type="text/javascript">
    $(function (){
        $(".daterangepicker-field").attr("readonly", "readonly");
        $(".daterangepicker-field").daterangepicker({
            single: true,
            periods: ['month'],
            forceUpdate: true,
            daterangepickerFormat: 'MMMM YYYY',
            startDate: moment().format('MMMM YYYY'),
            callback: function(startDate, endDate, period){
                var title = startDate.format('MMMM YYYY');
                $(this).val(title)
            }
        });
	});
    
</script>
@endpush