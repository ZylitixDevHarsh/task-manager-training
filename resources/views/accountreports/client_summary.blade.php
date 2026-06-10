@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li>{!! trans('messages.report') !!}</li>
		    <li class="active">{!! trans('messages.client').' Wise '.trans('messages.summary') !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-sm-12 collapse in" id="">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.client') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','id' => 'client-summary-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.client') !!}*</label>
									{!! Form::select('client_id[]', $clients,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true",'multiple' => 'multiple'])!!}
							  	</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="report_date_range">{{trans('messages.submit').' '.trans('messages.date')}} *</label>
									<div class="input-daterange input-group">
									    <input type="text" class="input-sm form-control" autocomplete="off" name="report_date_start"  />
									    <span class="input-group-addon">to</span>
									    <input type="text" class="input-sm form-control" autocomplete="off" name="report_date_end"  />
									</div>
								</div>
							</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label for="to_date">{!! trans('messages.status') !!}</label>
									{!! Form::select('task_status', [2=> 'Billable', 1=> 'Non-Billable'],'1',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
							  	</div>
							</div>
							
						</div>
						<div class="form-group">
							<button type="submit" class="btn btn-default btn-success pull-right">{!! trans('messages.submit') !!}</button>
						</div>
					{!! Form::close() !!}
				</div>
			</div>
			<div class="col-sm-12">
				<div class="box-info full">
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.client').' '.trans('messages.summary') !!}
						
					</h2>
					<table id="client-summary-table" class="table table-bordered"></table>
				</div>
			</div>
		</div>

	@stop

	@push('push_scripts')
		<script type="text/javascript">
			$(document).ready(function () {
					/*var mainurl =  "/task/lists";
					var taskTable = $('#table').DataTable({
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
						ordering: !0,
                		autoWidth: !0,
						order: [[8, "desc"]],
					});*/
					
					$(document).on('submit','#client-summary-form',function(){
						//taskTable.ajax.reload();
						$.ajax({
							type: 'POST',
							dataType: 'json',
							url: '/client-summary/lists',
							data: $("#client-summary-form").serialize(),
							success: function(d) {
								//console.log($('#client-summary-table').height());
								
								if($('#client-summary-table').height()>0){$('#client-summary-table').DataTable().destroy();}
								$('#client-summary-table').html(' ');
								$('#client-summary-table').DataTable({
									dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
									buttons: [{
										extend: "excel",
										text: '<i class="fa fa-file-excel-o"></i>',
										exportOptions: {
											columns: ":visible"
										}
									}, {
										extend: "copy",
										text: '<i class="fa fa-files-o"></i>',
										exportOptions: {
											columns: ":visible"
										}
									},{
                                        extend: "pdf",
                                        text: '<i class="fa fa-file-pdf-o"></i>',
                                        orientation: 'landscape',
                                        pageSize: 'LEGAL',
                                        exportOptions: {
                                            columns: ":visible"
                                        }
                                    }, {
										extend: "colvis",
										text: '<i class="fa fa-columns"></i>'
									}],
									data: d.data,
									"sScrollX": '100%',
									lengthMenu: [ 5, 10, 20, 50, 100],
									columns: d.columns,
									ordering: !0,
									/*footerCallback: function (row, data, start, end, display) {
										var api = this.api(), data;
										var intVal = function ( i ) {
											return typeof i === 'string' ?
												i.replace(/[\$,]/g, '')*1 :
												typeof i === 'number' ?
													i : 0;
										};

										totalcount = api.columns().count() - 1;

										totalcount_2 = api.columns().count() - 5;

										var footer_totals = ['','','','','Totals'];

										for (let j = 1; j <= totalcount_2; j++){
											footer_totals.push(0);
										}

										$(api.column(4).footer()).html('Totals');

 										for(var i=5; i<=totalcount; i++) {
											var col_vals = api.column(i).data();
											let sum = 0;
											$.each(col_vals, function (key, val) {
												if(val != ''){
													sum = sum + intVal(val);
												}
											});
											
											//console.log(sum);
											$(api.column(i).footer()).html(sum);
											//console.log(footer_totals);
										}
										
									},*/
									
										
									/*initComplete: function(settings, json) {
										doSum(settings, json);
									}*/
								});
								$('#client-summary-table').append(d.tfoot);
								doSumNew();
							}
						});
					});
				
					
				function doSumNew() {
					var table = $('#client-summary-table').DataTable();
					totalcount = table.columns().count();
					totalcount_2 = numberFromString(totalcount) - 6;
					var totals = ['','','','','','Totals'];
					totalcount = table.columns().count() - 1;

					for (let j = 1; j <= totalcount_2; j++){
						totals.push("0");
					}
					var strFoot = '<tr> <th></th> <th></th> <th></th> <th></th> <th></th> <th>Totals</th>';
					for(var i=6; i<=totalcount; i++) {
						var col_vals = table.column(i).data();
						let sum = 0;
						$.each(col_vals, function (key, val) {
							if(val != ''){
								sum = sum + numberFromString(val);
							}
						});
						strFoot += '<th>'+formatNumber(sum)+'</th>';
						
					}
					strFoot += '</tr>';
					$('#client-summary-table tfoot').html(strFoot);
				}	

				// This provides the sum of all records:
				/*function doSum() {
					table = $('#client-summary-table').DataTable();
					totalcount = table.columns().count();
					totalcount_2 = numberFromString(totalcount) - 5;
					totalcount = numberFromString(totalcount) - 1;
					// get the DataTables API object:
					//var table = $('#client-summary-table').DataTable();
					// set up the initial (unsummed) data array for the footer row:
					var totals = ['','','','','Totals'];

					for (let j = 1; j <= totalcount_2; j++){
						totals.push("0");
					}
					
					// iterate all rows - use table.rows( {search: 'applied'} ).data()
					// if you want to sum only filtered (visible) rows:
					totals = table.rows().data().reduce( function ( sum, record ) {
						for (let i = 5; i <= totalcount; i++) {
							sum[i] = sum[i] + numberFromString(record[i]);
						} 
						return sum;
					}, totals ); 
					// place the sum in the relevant footer cell:
					for (let i = 4; i <= totalcount; i++) {
						var column = table.column( i );
						$( column.footer() ).html( formatNumber(totals[i]) );
					}
				}
				*/
				function numberFromString(s) {
					return typeof s === 'string' ?
					s.replace(/[\$,]/g, '') * 1 :
					typeof s === 'number' ?
					s : 0;
				}

				function formatNumber(n) {
					return n.toLocaleString(); // or whatever you prefer here
				}
					
				
			});
		</script>
	@endpush
