@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">Manual Time Entries</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			@if(checkManualAccess() || checkManualAccessForAll())
				<div class="col-sm-12 collapse" id="box-detail">
					<div class="box-info">
						<h2><strong>{!! trans('messages.add_new') !!}</strong> Entries
						<div class="additional-btn">
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
						</div>
						</h2>
					    {!! Form::open(['route' => 'task.taxmanualstore','role' => 'form', 'class'=>'manual-form','id' => 'manual-form']) !!}
							@include('tax_manual_time_entries._form')
						{!! Form::close() !!}
					</div>
				</div>
			@endif
			@if(Entrust::can('past-manual-entry-task') || checkManualAccessForAll())
				<div class="col-sm-12 collapse" id="box-detail-manual-task-entry">
					<div class="box-info">
						<h2><strong>{!! trans('messages.add_new') !!}</strong> {!! ' Unisons Past Manual Entry' !!}
						<div class="additional-btn">
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-manual-task-entry"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
						</div>
						</h2>
						{!!  Form::open(['route' => 'taxtask.taxpastmanualentrystore','role' => 'form', 'class'=>'task-manual-unison-form','id' => 'task-manual-unison-form']) !!}
							@include('taxtask.tax_past_manual_entry')
						{!! Form::close() !!}
					</div>
				</div>	
			@endif
			<div class="col-sm-12">
				<div class="box-info full">
					<h2><strong>{!! trans('messages.list_all') !!}</strong> Manual Time Entries
						<div class="additional-btn">
							@if(checkManualAccess() || checkManualAccessForAll())
								<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button>
							@endif
							@if(Entrust::can('past-manual-entry-task') || checkManualAccessForAll())
    						    <button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-manual-task-entry"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new').' Unison Past Manual Entry' !!}</button>
    						@endif
						</div>
					</h2>

					 @include('global.datatable',['table' => $table_data['taxmanualentries-table']]) 
				</div>
			</div>

		</div>

	@stop

	@if(checkManualAccessForAll())
		@push('push_scripts')
			<script type="text/javascript">
				$(function(){
					var enabledDates = [<?php echo '"'.implode('","',  $accessDateRange ).'"' ?>];
					$('.datepicker_unison_past').datepicker({
						format: "mm-dd-yyyy",
						autoclose: !0,
						multidate: !1,
						clearBtn: !0,
						todayHighlight: !0,
						beforeShowDay: function(date) {
							var sdate = moment(date).format('MM-DD-YYYY');
							if ($.inArray(sdate, enabledDates) !== -1) {
								return {
								enabled: true
								}
							} else {
								return {
								enabled: false
								}
							}
						}
					});
				});	
			</script>		
		@endpush
	@else
	@push('push_scripts')
			<script type="text/javascript">
				$(function(){
					$('.datepicker_unison_past').datepicker({
						format: "mm-dd-yyyy",
						autoclose: !0,
						multidate: !1,
						clearBtn: !0,
						todayHighlight: !0,
						endDate: new Date()

					});
				});	
			</script>		
		@endpush
	@endif
	@push('push_scripts')
		<script type="text/javascript">
			$(function(){
				var enabledDates = [<?php echo '"'.implode('","',  $accessDateRange ).'"' ?>];
				$('.datepicker-past').datepicker({
					format: "mm-dd-yyyy",
					autoclose: !0,
					multidate: !1,
					clearBtn: !0,
					todayHighlight: !0,
					beforeShowDay: function(date) {
						var sdate = moment(date).format('MM-DD-YYYY');
						if ($.inArray(sdate, enabledDates) !== -1) {
							return {
							enabled: true
							}
						} else {
							return {
							enabled: false
							}
						}
					}
				});
				
				$("#task-manual-unison-form select[name='client_id']").on("change", function(t) {
					let sel_t = this.value;
					var a = "ajax_submit=1";
					
					var unison_status = 0;
					var unisonglobus = JSON.parse('{{ json_encode(config("config.unison_client_id")) }}');
					$.each(unisonglobus, function(y,t){
						if(sel_t == t){
							unison_status = 1;
						}
					});
					
					
					$.ajax({
						url: '/subclient/fetch/'+sel_t,
						type: "post",
						dataType: "json",
						data:  {
							client_id: sel_t
						},
						success: function(e) {
							$('#task-manual-unison-form select[name="subclient_id"]').html('');
							$.each(e.message, function(i, v){
								$('#task-manual-unison-form  select[name="subclient_id"]').append('<option value="'+i+'">'+v+'</option>');
							});
							$('#task-manual-unison-form .subclient').selectpicker('refresh');
						},
						error: function(a) {
							
						},
						complete: function(a) {
							
						}	
					});	
					
					if(unison_status==1){
						const d = new Date();
						let year = d.getFullYear();
						var user_id = '{{ \Auth::user()->id }}';
						$('#task-manual-unison-form select[name="user_id"]').val(user_id);
						$('#task-manual-unison-form select[name="billed"]').val('1');
						$('.show-tick').selectpicker('refresh');
						
						$(".manualtimeentry-div").append('<div class="form-group manualtime" style="min-width: 250px;">\
							<label for="time" style="color:red;">Time in Minutes*</label> \
							<input placeholder="Manual Time Entry in Minutes" name="manualtime" type="number" class="form-control"   id="manualtime" min="1" max="480" autocomplete="off">\
						</div>');
					}
					if(unison_status==0){
						/*$('select[name="user_id"]').val('');
						$('select[name="review_user_id"]').val('');
						$('select[name="task_category_id"]').val('');
						$('input[name="taskYear"]').val('');
						$("#task_priority_id").val('');
						$('.show-tick').selectpicker('refresh');*/
						$("#task-manual-unison-form .manualtimeentry-div .manualtime").remove();
					}
				});
			});	
		</script>	
		
	@endpush