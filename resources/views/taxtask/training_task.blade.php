@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.taxtask') !!}</li>
		</ul>
	@stop
	
	@section('content')
	<div class="row">
		
		<div class="col-sm-12 collapse" id="box-detail">
			<div class="box-info">
				<h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.taxtask') !!}
				<div class="additional-btn">
					<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
				</div>
				</h2>
				{!! Form::open(['route' => 'taxtask.training.store','role' => 'form', 'class'=>'tax-task-form','id' => 'tax-task-form']) !!}
					@include('taxtask.training_form')
				{!! Form::close() !!}
			</div>
		</div>

			
			
		<div class="col-sm-12 collapse" id="box-detail-filter">
			<div class="box-info">
				<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.taxtask') !!}
				<div class="additional-btn">
					<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
				</div></h2>
				{!! Form::open(['url' => 'filter','id' => 'training-tax-task-filter-form','data-no-form-clear' => 1]) !!}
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
					<!--<div class="col-md-4">
							<div class="form-group">
								<label for="start_date_range">{{trans('messages.start').' '.trans('messages.date')}}</label>
								<div class="input-daterange input-group">
									<input type="text" class="input-sm form-control" name="start_date_start" readonly />
									<span class="input-group-addon">to</span>
									<input type="text" class="input-sm form-control" name="start_date_end" readonly />
								</div>
							</div>
						</div>-->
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
						<div class="col-md-4">
							<div class="form-group">
								<label for="start_date_range">{{trans('messages.receive').' '.trans('messages.date')}}</label>
								<div class="input-daterange input-group">
									<input type="text" class="input-sm form-control" name="receive_date_start" readonly />
									<span class="input-group-addon">to</span>
									<input type="text" class="input-sm form-control" name="receive_date_end" readonly />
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
								<label for="to_date">{!! trans('messages.status') !!}</label>
								{!! Form::select('task_status_id[]', $task_statuses,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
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
				<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! 'Training Task' !!}
				<div class="additional-btn">
					<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
					<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button>
				
					@if(Entrust::can('past-manual-entry-task') || checkManualAccessForAll())
					<!--	<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-manual-task-entry"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new').' Past Manual Entry' !!}</button> -->
					@endif 
					@if(Entrust::can('delete-task'))
						<!--<a href="/tax-task/alldelete" class="btn btn-sm btn-primary" onclick="return confirm('Are you sure delete all data?')" ><i class="fa fa-trash-o icon"></i> All Data Delete</a> -->
					@endif
					<!--<a href="/user-task-rating" class="btn btn-sm btn-primary"><i class="fa fa-bars icon"></i> {{trans('messages.user').' '.trans('messages.taxtask').' '.trans('messages.rating')}}</a>-->
				</div>
				</h2>
				<!--
				@include('global.datatable',['table' => $table_data['tax-task-table']]) -->
				@php
					$table = $table_data['tax-task-table'];
				@endphp
				<div class="">
					<table id="table" class="table table-hover no-footer" name='tax-task-table1' >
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
		@if(!Entrust::can('create-task'))
		 <script type="text/javascript">
			$(function(){
    			$(".task_category_id").hide();
				$(".taskYear").hide();
				$(".documenter").hide();
				$(".preparer").hide();
				$(".reviewer").hide();
				$(".receive_date").hide();
				$(".due_date").hide();
				$(".task_priority_id").hide();
				$(".territory_head_id").hide();
				$(".start_date").hide();
				$(".tags").hide();
				$("#job-hrs-").hide();
				
				$(".task_assign_email").hide();
				$('label[for="job-hrs-"]').hide();
				$(".billed").show();
			});
		 </script>    
		@endif
	<script type="text/javascript">
		$(function(){
			function AddWeekDays(weekDaysToAdd,start_date) {
				var daysToAdd = 0
				var mydate = new Date(start_date);
				var day = mydate.getDay();
				weekDaysToAdd = weekDaysToAdd - (5 - day);
				if ((5 - day) < weekDaysToAdd || weekDaysToAdd == 1) {
					daysToAdd = (5 - day) + 2 + daysToAdd
				} else { // (5-day) >= weekDaysToAdd
					daysToAdd = (5 - day) + daysToAdd
				}
				while (weekDaysToAdd != 0) {
					var week = weekDaysToAdd - 5
					if (week > 0) {
						daysToAdd = 7 + daysToAdd
						weekDaysToAdd = weekDaysToAdd - 5
					} else { // week < 0
						daysToAdd = (5 + week) + daysToAdd
						weekDaysToAdd = weekDaysToAdd - (5 + week)
					}
				}
				return daysToAdd;
			}

			$("#tax-task-form input[name='receive_date']").on("change", function(t) {
				var start_date= $(this).val();
				if(start_date !== ''){
					start_date = moment(start_date,'MM-DD-YYYY').format('YYYY-MM-DD');
					var weekDays = AddWeekDays(3,start_date);
					var end_date = new Date(start_date); 
					
					end_date.setDate(end_date.getDate() + weekDays);
					var end= $("#tax-task-form input[name='due_date']").val( ( (end_date.getMonth() + 1)+ '-' + end_date.getDate() + '-' +  end_date.getFullYear()  ));
					$("#tax-task-form input[name='due_date']").datepicker('update');
				}
				
			});
			



			$("#tax-task-form select[name='client_id']").on("change", function(t) {
				let sel_t = this.value;
				var a = "ajax_submit=1";

				var unison_status = 0;
				var unisonglobus = JSON.parse('{{ json_encode(config("config.unison_client_id")) }}');
				$.each(unisonglobus, function(y,t){
					if(sel_t == t){
						unison_status = 1;
					}
				});
				//$('#add-subclient-button').attr("data-extra","&client_id="+sel_t);
				$.ajax({
					url: '/subclient/fetch/'+sel_t,
					type: "post",
					dataType: "json",
					data:  {
						client_id: sel_t
					},
					success: function(e) {
						$('#tax-task-form select[name="subclient_id"]').html('');
						$.each(e.message, function(i, v){
							$('#tax-task-form  select[name="subclient_id"]').append('<option value="'+i+'">'+v+'</option>');
						});
						$('#tax-task-form .subclient').selectpicker('refresh');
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
					$('select[name="user_id"]').val(user_id);
					$('select[name="review_user_id"]').val(user_id);
					$('select[name="task_category_id"]').val('28');
					$('select[name="territory_head_id"]').val($("#territory_head_id option:last").val());
					$('input[name="taskYear"]').val(year);
					$("#task_priority_id").val($("#task_priority_id option:last").val());
					$('.show-tick').selectpicker('refresh');
					$(".datepicker").datepicker("setDate", new Date());
					
					var todayhrs = 0;
					var todaymin = 0;
					$.ajax({
						url: '/tax-today-timeentry-total/{!! Auth::user()->id !!}',
						type: "post",
						dataType: "json",
						async:false,
						data:  {
							todaydate: new Date()
						},
						success: function(e) {
							todayhrs = e.todayhrs;
							todaymin = e.totalmin;
						},
						error: function(a) {
							
						},
						complete: function(a) {
							
						}	
					});
					var onchangetxt = '';
					if(todayhrs >= 12){
						var onchangetxt = 'onchange="confirm(`Your today time-entries of '+todayhrs+' hours have been recorded. Are you enter more hrs.?`)"';
					}

					$(".manualtimeentry-div").append('<div class="form-group manualtime" style="min-width: 250px;">\
						<label for="time" style="color:red;">Time in Minutes*</label> -- Today`s recorded '+todayhrs+' Hrs.\
						<input placeholder="Manual Time Entry in Minutes" name="manualtime" type="number" class="form-control" '+onchangetxt+' id="manualtime" min="1" max="480" autocomplete="off">\
					</div>');
					
					$(".task_category_id").hide();
					$(".taskYear").hide();
					$(".documenter").hide();
					$(".preparer").hide();
					$(".reviewer").hide();
					$(".territory_head_id").hide();
					$(".receive_date").hide();
					$(".due_date").hide();
					$(".task_priority_id").hide();
					$(".start_date").hide();
					$(".tags").hide();
					$("#job-hrs-").hide();
					$(".task_assign_email").hide();
					$('label[for="job-hrs-"]').hide();
					$(".billed").show();

				}else if(unison_status==0){
					$(".task_category_id").show();
					$(".taskYear").show();
					$(".documenter").show();
					$(".preparer").show();
					$(".reviewer").show();
					$(".territory_head_id").show();
					$(".receive_date").show();
					$(".due_date").show();
					$(".task_priority_id").show();
					$(".start_date").show();
					$(".tags").show();
					$("#job-hrs-").show();
					$(".task_assign_email").show();
					$('label[for="job-hrs-"]').show();
					$(".billed").show();
				}
				if(unison_status==0){
					/*$('select[name="user_id"]').val('');
					$('select[name="review_user_id"]').val('');
					$('select[name="task_category_id"]').val('');
					$('input[name="taskYear"]').val('');
					$("#task_priority_id").val('');
					$('.show-tick').selectpicker('refresh');*/
					$(".manualtimeentry-div .manualtime").remove();
				}
				
			});
				//for past manual entry fetch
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
				//$('#add-subclient-button').attr("data-extra","&client_id="+sel_t);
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
					$("#task-manual-unison-form .manualtimeentry-div").append('<div class="form-group manualtime" style="min-width: 250px;">\
						<label for="time" style="color:red;">Time in Minutes*</label>\
						<input placeholder="Manual Time Entry in Minutes" name="manualtime" type="number" class="form-control"  id="manualtime" min="1" max="480" autocomplete="off">\
					</div>');
				}else if(unison_status==0){
					$(".taskYear").show();
					$(".preparer").show();
					$(".start_date").show();
					
				}
				
			});
		});	
			$(document).ready(function () {
					var mainurl =  "/tax-task/training/lists";
					var taskTable = $('#table').DataTable({
						"bProcessing": true,
						"serverSide": true,
						dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                title: 'tax_task_list',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                title: 'tax_task_list',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                title: 'tax_task_list',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                title: 'tax_task_list',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
                            }
                        ],
						"ajax":{
							url :mainurl, // json
							type: "post",  
							error: function(t){  
								console.log(t);
							},
							data: function ( d ) {
								d.form = $("#training-tax-task-filter-form").serializeArray();
							},
							
						},
						scrollX: true,
						ordering: !0,
                		autoWidth: !0,
						order: [[8, "desc"]],
					});
					
					$(document).on('submit','#training-tax-task-filter-form',function(){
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
		</script>	
		
	@endpush