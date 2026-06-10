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
					{!! Form::open(['route' => 'taxtask.store','role' => 'form', 'class'=>'tax-task-form','id' => 'tax-task-form']) !!}
						@include('taxtask._form')
					{!! Form::close() !!}
				</div>
			</div>
				@if(Entrust::can('create-task'))
        			@if(Entrust::can('import-task'))
        			<div class="col-sm-12 collapse" id="task-import-detail">
        				<div class="box-info">
        					<h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.taxtask') !!}
        					<div class="additional-btn">
        						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#task-import-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
        					</div>
        					</h2>
        					{!! Form::open(['route' => 'taxtask.store','role' => 'form', 'class'=>'task-import-form', 'enctype' => 'multipart/form-data', 'id' => 'task-import-form']) !!}
        						<div class="row">
        							<div class="col-md-3">
        								<div class="form-group">
        									<label for="to_date">{!! trans('messages.select_csv') !!}</label>
        									{!! Form::file('task_excel', ['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
        								</div>
        							</div>
        							<div class="col-md-3">
        								<div class="form-group">
        									<br>
        									<button type="submit" class="btn btn-default btn-success pull-left">{!! trans('messages.import') !!}</button>
        								</div>
        							</div>
        						</div>	
        					{!! Form::close() !!}
        				</div>
        			</div>
        			@endif
			
			    @endif
			    
			    @if(Entrust::can('past-manual-entry-task') || checkManualAccessForAll())
				<div class="col-sm-12 collapse" id="box-detail-manual-task-entry">
					<div class="box-info">
						<h2><strong>{!! trans('messages.add_new') !!}</strong> {!! ' Past Manual Entry' !!}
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
			<div class="col-sm-12 collapse" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.taxtask') !!}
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
								  {!! Form::select('year',$yearOptions,'',['id'=>'year','title'=>trans('messages.select_one'),'class'=>'form-control show-tick','data-actions-box' => "true"])!!}
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
								  <label for="to_date">{!! trans('messages.territory_head') !!}</label>
								  {!! Form::select('territory_head[]', $territoryHeadUsers,'',['class'=>'form-control show-tick','multiple' => 'multiple','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
								</div>
						  </div>
						  <div class="col-md-3">
								<div class="form-group">
								  <label for="to_date">{!! trans('messages.location') !!}</label>
								  {!! Form::select('location_id[]', $locations,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
								</div>
						  </div>

						  <div class="col-md-3">
							<div class="form-group">
								{!! Form::label('user','Documenter'.' '.trans('messages.user'),[])!!}*
							  {!! Form::select('documenter_user[]', $document_user,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							</div>
					     </div>

						 <div class="col-md-3">
							<div class="form-group">
								{!! Form::label('user',trans('messages.preparer').' '.trans('messages.user'),[])!!}*
							  {!! Form::select('preparer_user[]', $document_user,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							</div>
					     </div>

						 <div class="col-md-3">
							<div class="form-group">
								{!! Form::label('user',trans('messages.reviewer').' '.trans('messages.user'),[])!!}*
							  {!! Form::select('reviewer_user[]', $document_user,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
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
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.taxtask') !!}
					<div class="additional-btn">
						<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button>
						
						@if(Entrust::can('create-task')) 
						    @if(Entrust::can('import-task'))
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#task-import-detail"><i class="fa fa-file-excel-o icon"></i> {!! trans('messages.imports') !!}</button>
						    @endif 
						@endif
						@if(Entrust::can('past-manual-entry-task') || checkManualAccessForAll())
						<!--	<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-manual-task-entry"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new').' Past Manual Entry' !!}</button> -->
						@endif 
						@if(Entrust::can('delete-task'))
							<!--<a href="/tax-task/alldelete" class="btn btn-sm btn-primary" onclick="return confirm('Are you sure delete all data?')" ><i class="fa fa-trash-o icon"></i> All Data Delete</a> -->
						@endif
						<!--<a href="/user-task-rating" class="btn btn-sm btn-primary"><i class="fa fa-bars icon"></i> {{trans('messages.user').' '.trans('messages.taxtask').' '.trans('messages.rating')}}</a>-->
					</div>
					</h2>
					
					@php
						$table = $table_data['tax-task-table'];
					@endphp
					<div class="">
						<table id="table" class="table table-hover no-footer" name='tax-task-table1' >
							<thead>
								<tr>
									@foreach($table['data'] as $col_head)
										@if($col_head == 'Option')
											<th data-orderable="false" style="min-width:100px;">{!! $col_head !!}</th>
										@else
											<th >{{ $col_head }}</th>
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
			var paggingQuota = [[10, 15, 25, 50, 100, 200], [10, 15, 25, 50, 100, 200]];	
		</script>
		@if(Entrust::can('manage-all-task'))

		<script type="text/javascript">
				var paggingQuota = [[10, 15, 25, 50, 100, 200, -1], [10, 15, 25, 50, 100, 200, "All"]];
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

				$("#tax-task-form input[name='start_date']").on("change", function(t) {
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
					

					var mainurl =  "/taxtask/lists";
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
								d.form = $("#task-filter-form").serializeArray();
							},
							
						},
						scrollX: true,
						ordering: !0,
                		autoWidth: !0,
						aLengthMenu: paggingQuota,
						order: [[8, "desc"]],
						"initComplete": function() {
							var years = {!! json_encode($year) !!};
							var options = '';
							$.each(years, function( index, value ) {
								 options += '<option value="'+value+'">'+value+'</option>';
							});
							$('<label class="pull-right"> Year: ' +
								'<select  title="Select One" class="form-control show-tick year" style="margin-right:10px" data-actions-box="true" name="year" tabindex="-98">'+options+'</select>' + 
								'</label>').appendTo("#table_filter"); //example is our table id

							$("#table_filter label").addClass("pull-right");
							$("#task-filter-form #year").val($('#table_filter .year').val());
							$('#task-filter-form #year').selectpicker('refresh');
						}
					});
					
					$(document).on('submit','#task-filter-form',function(){
						taskTable.ajax.reload();
					});
					$(document).on('change','#table_filter .year',function(){
						$("#task-filter-form #year").val($(this).val());
						$('#task-filter-form #year').selectpicker('refresh');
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