@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li>{!! trans('messages.report') !!}</li>
		    <li class="active">Tax {!! trans('messages.task').' Delay '.trans('messages.summary') !!}</li>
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
					{!! Form::open(['url' => 'filter','id' => 'tax-task-delay-summary-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							<!--<div class="col-md-3">
								<div class="form-group">
									<label for="reportmonth">{!! trans('messages.month') !!}</label>
									<input class="daterangepicker-field form-control" type="text"  name="reportmonth"/>
								</div>
							</div>-->
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.manager') !!}</label>
									{!! Form::select('manager_id[]', $managers,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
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
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.task').' Delay '.trans('messages.summary') !!}
						<div class="additional-btn">
							<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
						</div>
					</h2>
					@include('global.datatable',['table' => $table_data['tax-task-delay-summary-table']])
				</div>
			</div>
		</div>

	@stop

	@push('push_scripts')
    <script type="text/javascript">
       /* $(function (){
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
        });*/
    </script>
    @endpush