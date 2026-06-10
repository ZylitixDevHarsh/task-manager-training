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
					<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.task') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','id' => 'task-filter-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.category') !!}</label>
									{!! Form::select('task_category_id[]', $task_categories,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.priority') !!}</label>
									{!! Form::select('task_priority_id[]', $task_priorities,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
							
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.user') !!}</label>
									{!! Form::select('user_id[]', $users,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									{!! Form::label(trans('messages.clients'))!!}
									{!! Form::select('client_id', $clients, '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="start_date_range">{{trans('messages.start').' '.trans('messages.date')}}</label>
									<div class="input-daterange input-group">
									    <input type="text" class="input-sm form-control" name="start_date_start" readonly />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" name="start_date_end" readonly />
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="start_date_range">{{trans('messages.due').' '.trans('messages.date')}}</label>
									<div class="input-daterange input-group">
									    <input type="text" class="input-sm form-control" name="due_date_start" readonly />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" name="due_date_end" readonly />
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="start_date_range">{{trans('messages.complete').' '.trans('messages.date')}}</label>
									<div class="input-daterange input-group">
									    <input type="text" class="input-sm form-control" name="complete_date_start" readonly />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" name="complete_date_end" readonly />
									</div>
								</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.type') !!}</label>
									{!! Form::select('type',['all' => trans('messages.all'),'owned' => trans('messages.owned').' by Me', 'assigned' => trans('messages.assigned').' to Me'],'',['class'=>'form-control show-tick','title'=>trans('messages.select_one')])!!}
							  	</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.billed_status') !!}</label>
									{!! Form::select('billed_id',['1' => trans('messages.unbilled'),'2' => trans('messages.billed')],'',['class'=>'form-control show-tick','title'=>trans('messages.select_one')])!!}
							  	</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="start_date_range">{{trans('messages.receive').' '.trans('messages.date')}}</label>
									<div class="input-daterange input-group">
									    <input type="text" class="input-sm form-control" name="receive_date_start" readonly />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" name="receive_date_end" readonly />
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
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.completed') !!} {!! trans('messages.task') !!}
					<div class="additional-btn">
						<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>

					</div>
					</h2>
					@php
					$table = $table_data['task-completed-table'];
					@endphp
			
					<div class="">
						<table id="table" class="table table-hover no-footer" name='task-completed-table' >
							<thead>
								<tr>
									@foreach($table['data'] as $col_head)
										@if($col_head == 'Option')
											<th style="min-width:100px;">{!! $col_head !!}</th>
										@else
											<th>{{ $col_head }}</th>
										@endif
									@endforeach
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>

	@stop

	@push('push_scripts')
		<script type="text/javascript">
		$(document).ready(function () {
					var mainurl =  "/task/completed/lists";
					var taskTable = $('#table').DataTable({
					    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        "bProcessing": true,
						"serverSide": true,
						"ajax":{
							url :mainurl, // json
							type: "post",  
							error: function(t){  
								console.log(t);
							},
							data: function ( d ) {
								d.form = $("#task-filter-form").serializeArray();
							},
							
						},
						scrollX: true,
						ordering: !0,
                		autoWidth: !0,
						order: [[8, "desc"]],
						buttons: [
                            {
                                extend: "excel",
                                text: '<i class="fa fa-file-excel-o"></i>',
                                "action": newexportaction
                            },
                        ]
					});
					
					function newexportaction(e, dt, button, config) {
                         var self = this;
                         var oldStart = dt.settings()[0]._iDisplayStart;
                         dt.one('preXhr', function (e, s, data) {
                             // Just this once, load all data from the server...
                             data.start = 0;
                             data.length = 2147483647;
                             dt.one('preDraw', function (e, settings) {
                                 // Call the original action function
                                 if (button[0].className.indexOf('buttons-copy') >= 0) {
                                     $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
                                 } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                                     $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                                         $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                                         $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
                                 } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                                     $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                                         $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                                         $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
                                 } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                                     $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                                         $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                                         $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
                                 } else if (button[0].className.indexOf('buttons-print') >= 0) {
                                     $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                                 }
                                 dt.one('preXhr', function (e, s, data) {
                                     // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                                     // Set the property to what it was before exporting.
                                     settings._iDisplayStart = oldStart;
                                     data.start = oldStart;
                                 });
                                 // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                                 setTimeout(dt.ajax.reload, 0);
                                 // Prevent rendering of the full data to the DOM
                                 return false;
                             });
                         });
                         // Requery the server with the new one-time export settings
                         dt.ajax.reload();
                     }

					$(document).on('submit','#task-filter-form',function(){
						taskTable.ajax.reload();
					});

					function getFormData($form){
						var unindexed_array = $form.serializeArray();
						var indexed_array = {};

						$.map(unindexed_array, function(n, i){
							indexed_array[n['name']] = n['value'];
						});

						return indexed_array;
					}
			});
			$(function(){
				$("#task-form select[name='client_id']").on("change", function(t) {
					let sel_t = this.value;
					var a = "ajax_submit=1";
					$.ajax({
						url: '/subclient/fetch/'+sel_t,
						type: "post",
						dataType: "json",
						data:  {
							client_id: sel_t
						},
						success: function(e) {
							$('#task-form select[name="subclient_id"]').html('');
							$.each(e.message, function(i, v){
								$('#task-form  select[name="subclient_id"]').append('<option value="'+i+'">'+v+'</option>');
							});
							$('#task-form .subclient').selectpicker('refresh');
						},
						error: function(a) {
							
						},
						complete: function(a) {
							
						}	
					});						
				});
				
				$(".billedBtn").click(function(){
					//confirm('Do you want to change task billed status?');
					if($(this).hasClass('btn-danger')){
						$(this).removeClass('btn-danger');
						$(this).addClass('btn-success');
						$(this).html('Billed');
					}else{
						$(this).removeClass('btn-success');
						$(this).addClass('btn-danger');
						$(this).html('Unbilled');
					}
					
					//onclick="return confirm(`Do you want to change task billed status?`)"
				});
				
			});	
		</script>		
	@endpush