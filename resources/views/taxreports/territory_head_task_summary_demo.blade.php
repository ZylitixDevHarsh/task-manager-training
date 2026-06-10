@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li>{!! trans('messages.report') !!}</li>
		    <li class="active">Tax {!! trans('messages.client').' '.trans('messages.task').' '.trans('messages.summary') !!}</li>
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
					{!! Form::open(['url' => 'filter', 'id' => 'tax-territory-head-task-summary-form-demo','data-no-form-clear' => 1]) !!}
						<div class="row">
							
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.territory_head') !!}</label>
									{!! Form::select('territory_head', $territory_head,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
							  	</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									{!! Form::label(trans('messages.manager'))!!}*
									{!! Form::select('manager[]',$managers,'',['class'=>'form-control show-tick client','multiple' => 'multiple','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
								</div>
							</div>	

							<div class="col-md-3">
								<div class="form-group">
									{!! Form::label(trans('messages.clients'))!!}
									{!! Form::select('client_id[]', $clients, '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"]) !!}
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
								  <label for="to_date">{!! trans('messages.status') !!}</label>
								  {!! Form::select('task_status_id[]', $task_statuses,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
								</div>
						  </div>
							<div class="col-md-3">
								<div class="form-group">
								<label>{!! 'Year' !!}</label>
								@php
											
											$year = array_filter($year, function($item) {
												return $item != 1970;
											});
											$year = array_values($year);
											$yearOptions = array_combine($year, $year);
										@endphp
								{!! Form::select('year',$yearOptions,'',['id'=>'year','title' => trans('messages.select_one'),'class'=>'form-control show-tick','data-actions-box' => "true"])!!}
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
					@include('global.datatable',['table' => $table_data['tax-territory-head-task-summary-table']])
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
              $("#tax-territory-head-task-summary-form select[name='territory_head']").on("change", function(t) {
		
					let sel_t = this.value;
					var a = "ajax_submit=1";
					
					$.ajax({
						url: '/manager/fetch/'+sel_t,
						type: "post",
						dataType: "json",
						data:  {
							client_id: sel_t
						},
						success: function(e) {
							$('#tax-territory-head-task-summary-form select[name="manager[]"]').html('');
							$.each(e.message, function(i, v){
								$('#tax-territory-head-task-summary-form  select[name="manager[]"]').append('<option value="'+i+'">'+v+'</option>');
							});
							$('#tax-territory-head-task-summary-form .client').selectpicker('refresh');
						},
						error: function(a) {
							
						},
						complete: function(a) {
							
						}	
					});		
				});
</script>
@endpush