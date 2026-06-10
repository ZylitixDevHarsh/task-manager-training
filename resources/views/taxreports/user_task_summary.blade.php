@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/task">{!! trans('messages.task') !!}</a></li>
		    <li class="active">Tax {!! trans('messages.user').' '.trans('messages.task').' '.trans('messages.summary') !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-sm-12">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong>
					</h2>
						<form name="tax-user-task-summary" id="tax-user-task-summary" method="get" action="{{url('tax-user-task-summary')}}" data-submit = "noAjax">
						<div class="row">
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.user') !!}</label>
									{!! Form::select('user_id', $users,isset($selected_users) ? $selected_users : '',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
								
							  	</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.category') !!}</label>
									{!! Form::select('task_category_id[]', $task_categories,isset($selected_cat)? $selected_cat : '',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.priority') !!}</label>
									{!! Form::select('task_priority_id[]', $task_priorities,isset($selected_priority)?$selected_priority :'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
							
							<div class="col-md-4">
								<div class="form-group">
									<label for="start_date_range">{{ 'Select '.trans('messages.date')}}</label>
									<div class="input-daterange input-group">
									    <input type="text" class="input-sm form-control" name="start_date_start" value='{!!$startDate!!}' readonly />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" name="start_date_end" value='{!!$endDate!!}' readonly />
									</div>
								</div>
							</div>
							<!--<div class="col-md-4">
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
									    <input type="text" class="input-sm form-control" name="complete_date_start" value='{!!$completeDatestart!!}' readonly />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" name="complete_date_end"  value='{!!$completeDateEnd!!}' readonly />
									</div>
								</div>
							</div>-->
						</div>
						<div class="form-group">
						<button type="submit" class="btn btn-default btn-success pull-right">{!! trans('messages.filter') !!}</button>
						</div>
					{!! Form::close() !!}
				</div>
			</div>
		
	<div class="col-sm-12">
				<div class="box-info full">
					<h2><strong>{!! trans('messages.list').' '.'Tax' !!}</strong> {!! trans('messages.user') . ' ' . trans('messages.task') . ' ' . trans('messages.summary') !!}
					</h2>
				
					<table  style="width: 100%;" id="employee_data" class="table" >
						<thead >
							<tr>
								<th >{{trans('messages.option')}}</th> 
								<th >{{trans('messages.client')}}</th> 
								<th >{{trans('messages.sub').' '.trans('messages.client')}}</th> 
								<th>{{trans('messages.status')}}</th>
								<th>{{trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type')}}</th>
								<th>{{trans('messages.priority')}}</th>
								<th>{{'Submit '.trans('messages.date')}}</th>
								
								<th>{{trans('messages.complete').' '.trans('messages.date')}}</th>
								<th>{{trans('messages.total')}}</th>
								<th>Prepare User</th>
								<th>Reviewer User</th>
								<th>Documenter User</th>
								<th>Clock Status</th>
								<th>Description/Memo</th>
								<th>Billable / Non-Billable</th>
							</tr>
						</thead>
						<tbody>
							@if(!empty($taxsummary))
							@foreach($taxsummary as $taxsummarye)
							<tr>
								<td>@if(!in_array($taxsummarye['client_id'], config('config.unison_tax_client_id')))
								    <div class="btn-group btn-group-xs"><a href="/taxtask/{{$taxsummarye['task_id']}}" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="View"></i></a> </div>
								    @endif
								</td> 
								<td>{{$taxsummarye['client']}}</td>
								<td>{{$taxsummarye['sub_client']}}</td>
								<td><span class="label" style="background:{{$taxsummarye['status_color']}}">{{$taxsummarye['status_name']}}</span></td>
								<td >{{$taxsummarye['task_type']}}</td> 
								<td >{{$taxsummarye['priority']}}</td> 
								<td >{{$taxsummarye['submit_date']}}</td> 
								<td>{{$taxsummarye['complete_date']}}</td>
								<td >{{$taxsummarye['TotalHours']}}</td> 
								<td >{{$taxsummarye['user_id']}}</td> 
								<td >{{$taxsummarye['user_review']}}</td> 
								<td >{{$taxsummarye['user_documenter']}}</td>
								<td >{{$taxsummarye['task_status']}}</td> 
								<td >{{$taxsummarye['description']}}</td> 
								<td >{{$taxsummarye['billed']}}</td> 
							</tr>
							@endforeach
							@endif
						</tbody>
					</table> 
				</div>
			</div>
			<div class="col-sm-12">
				<div class="box-info full">
					<h2><strong>{!! trans('messages.list').' '.'Account' !!}</strong> {!! trans('messages.user') . ' ' . trans('messages.task') . ' ' . trans('messages.summary') !!}
					</h2>
					
					<table  style="width: 100%;" id="employee_data" class="table" >
						<thead >
							<tr>
								<th >{{trans('messages.option')}}</th> 
								<th >{{trans('messages.client')}}</th> 
								<th >{{trans('messages.sub').' '.trans('messages.client')}}</th> 
								<th>{{trans('messages.status')}}</th>
								<th>{{trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type')}}</th>
								<th>{{trans('messages.priority')}}</th>
								<th>{{'Submit '.trans('messages.date')}}</th>
								<th>{{trans('messages.complete').' '.trans('messages.date')}}</th>
								<th>{{trans('messages.total').' '.trans('messages.total')}}</th>
								<th>Employee name</th>
								<th>Description/Memo</th>
								<th>Billable / Non-Billable</th>
							</tr>
						</thead>
						<tbody>
							@if(!empty($accountsummary))
							@foreach($accountsummary as $accountsummarye)
							<tr>
								<td ><div class="btn-group btn-group-xs"><a href="/task/{{$accountsummarye['task_id']}}" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="View"></i></a> </div></td> 
								<td>{{$accountsummarye['client']}}</td>
								<td>{{$accountsummarye['sub_client']}}</td>
								<td><span class="label" style="background:{{$accountsummarye['status_color']}}">{{$accountsummarye['status_name']}}</span></td>
								<td >{{$accountsummarye['task_type']}}</td> 
								<td >{{$accountsummarye['priority']}}</td> 
								<td >{{$accountsummarye['submit_date']}}</td> 
							
								<td >{{$accountsummarye['complete_date']}}</td>
								<td >{{$accountsummarye['TotalHours']}}</td> 
								<td >{{$accountsummarye['user_id']}}</td> 
								<td >{{$accountsummarye['description']}}</td> 
								<td >{{$accountsummarye['billed']}}</td> 
									
							</tr>
							
							@endforeach
							@endif
						</tbody>
					</table> 
				</div>
			</div>
		</div>
		<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
	<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
	<script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
		<script>
			$(document).ready( function () {
				  //$('.table').DataTable();
				  $('#employee_data ').DataTable({
						"ordering":false,
						"sScrollX": '100%',
						"pageLength": 50,
						"fixedColumns": {
							left: 1,
							},
						//'responsive': true,
						dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
						buttons: [
							{
								extend:    'copyHtml5',
								text:      '<i class="fa fa-files-o"></i>',
								titleAttr: 'Copy'
							},
							{
								extend:    'excelHtml5',
								text:      '<i class="fa fa-file-excel-o"></i>',
								titleAttr: 'Excel'
							},
							{
								extend:    'csvHtml5',
								text:      '<i class="fa fa-file-text-o"></i>',
								titleAttr: 'CSV'
							},
							{
								extend:    'pdfHtml5',
								text:      '<i class="fa fa-file-pdf-o"></i>',
								titleAttr: 'PDF'
							}
						],
						columnDefs: [
							{
								targets:[0],
								visible: true
								
							}
						],
					  /*  'rowsGroup': [0],
						'createdRow': function(row, data, dataIndex){
								// Use empty value in the "Office" column
								// as an indication that grouping with COLSPAN is needed
							   
									// Add COLSPAN attribute
									$('td:eq(1)', row).attr('colspan',2);
	
									// Hide required number of columns
									// next to the cell with COLSPAN attribute
									$('td:eq(2)', row).css('display', 'none');
							} */
					});
			 });
		</script>  
	@stop
