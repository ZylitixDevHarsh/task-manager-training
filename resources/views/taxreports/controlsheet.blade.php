@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! 'Control Sheet' !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-sm-12 collapse" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong> {!! 'Control Sheet' !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','name'=>'task-filter-form','id' => 'task-filter-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							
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
												{!! Form::select('year',$yearOptions,'',['id'=>'year','class'=>'form-control show-tick','data-actions-box' => "true"])!!}
											</div>
									</div>
										
									<div class="col-md-3">
										<div class="form-group">
										<label for="to_date">{!! trans('messages.status') !!}</label>
										{!! Form::select('task_status_id[]',$task_statuses,'',[
												'id' => 'task_status_id',
												'class' => 'form-control show-tick',
												'title' => trans('messages.select_one'),
												'multiple' => 'multiple',
												'data-actions-box' => "true"
											]
										) !!}
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
										<label for="to_date">{!! trans('messages.manager') !!}</label>
										
										{!! Form::select('manager_id[]',$managers,'',[
											'id' => 'manager_id',
											'class' => 'form-control show-tick',
											'title' => trans('messages.select_one'),
											'multiple' => 'multiple',
											'data-actions-box' => "true"
										]
										) !!}
										</div>
									</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
								<label for="to_date">{!! 'POC' !!}</label>
								
								{!! Form::select('territory_head_id[]',$poc,'',[
									'id' => 'territory_head_id',
									'class' => 'form-control show-tick',
									'title' => trans('messages.select_one'),
									'multiple' => 'multiple',
									'data-actions-box' => "true"
								]
								) !!}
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
					<h2><strong>{!! 'Control Sheet' !!}
					<div class="additional-btn">
						<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
					</div>
					</h2>
					
					@php
						$table = $table_data['tax-task-table'];
					@endphp
					<div class="">
						<table id="taskTable" class="table table-bordered" name='tax-task-table' >
							<thead>
							  <tr>
								<!-- 43 column-->
								    <td ><input type="text" class="form-control" id="SRNoFilter" name="SRNoFilter" placeholder="Filter Task Id."></td>
								    <td ><input type="text" class="form-control" id="StatusFilter" name="StatusFilter" placeholder="Filter Status"></td>
									<td ><input type="text" class="form-control" id="StatusCycleFilter" name="StatusCycleFilter" placeholder="Filter Status Cycle"></td>
									<td ><input type="text" class="form-control" id="FirmNameFilter" name="FirmNameFilter" placeholder="Filter Firm Name"></td>
									<td ><input type="text" class="form-control" id="CPANameFilter" name="CPANameFilter" placeholder="Filter CPA Name"></td>
									<td ><input type="text" class="form-control" id="ManagerFilter" name="ManagerFilter" placeholder="Filter Manager"> </td>
									<td ><input type="text" class="form-control" id="PointofContactFilter" name="PointofContactFilter" placeholder="Filter Point of Contact "></td>
									
									<td ><input type="text" class="form-control" id="SubClientNameFilter" name="SubClientNameFilter" placeholder="Filter Sub Client Name"></td>
									<td ><input type="text" class="form-control" id="CommentsFilter" name="CommentsFilter" placeholder="Filter Comments"></td>
									<td ><input type="text" class="form-control" id="ReturnTypeFilter"  name="ReturnTypeFilter" placeholder="Filter Return Type"></td>
									<td ><input type="text" class="form-control" id="TaxYearFilter" name="TaxYearFilter" placeholder="Filter Tax Year"></td>
									<td ><input type="text" class="form-control" id="CommittedReturnsFilter" name="CommittedReturnsFilter" placeholder="Filter Committed Returns"></td>
									<td ><input type="text" class="form-control" id="ReceivedDateFilter" name="ReceivedDateFilter" placeholder="Filter Received Date"></td>
									<td ><input type="text" class="form-control" id="DueDateFilter" name="DueDateFilter" placeholder="Filter Due Date"></td>
								<!-- <td ><input type="text" class="form-control" name="RevisedDateFilter" placeholder="Filter Revised Date"></td>-->
									
									<td ><input type="text" class="form-control" id="DocumenterFilter" name="DocumenterFilter" placeholder="Filter Documenter"></td>
									<td ><input type="text" class="form-control" id="DocumentationDateFilter" name="DocumentationDateFilter" placeholder="Filter Documentation Date"></td>
									<td ><input type="text" class="form-control" id="DocumentationTimeFilter" name="DocumentationTimeFilter" placeholder="Filter Documentation Time"></td>
									<td ><input type="text" class="form-control" id="PreparerFilter" name="PreparerFilter" placeholder="Filter Preparer"></td>
									<td ><input type="text" class="form-control" id="PreparationDateFilter" name="PreparationDateFilter" placeholder="Filter Preparation Date"></td>
									<td ><input type="text" class="form-control" id="PreparationTimeFilter" name="PreparationTimeFilter" placeholder="Filter Preparation Time"></td>
									<td ><input type="text" class="form-control" id="ReviewerFilter" name="ReviewerFilter" placeholder="Filter Reviewer"></td>
									<td ><input type="text" class="form-control" id="ReviewDateFilter" name="ReviewDateFilter" placeholder="Filter Review Date"></td>
									<td ><input type="text" class="form-control" id="ReviewTimeFilter" name="ReviewTimeFilter" placeholder="Filter Review Time"></td>
								
									<td ><input type="text" class="form-control" id="SenttoclientFilter" name="SenttoclientFilter" placeholder="Filter Sent to client"></td>
									
									<td ><input type="text" class="form-control" id="Sentto1stUpdateReceivedDateFilter" name="Sentto1stUpdateReceivedDateFilter" placeholder="Filter 1st Update Received Date"></td>
									<td ><input type="text" class="form-control" id="Sentto1stUpdatePreparationDateFilter" name="Sentto1stUpdatePreparationDateFilter" placeholder="Filter 1st Update Preparation Date"></td>
									<td ><input type="text" class="form-control" id="Sentto1stUpdatePreparationTimeFilter" name="Sentto1stUpdatePreparationTimeFilter" placeholder="Filter 1st Update Preparation Time"></td>
									
									<td ><input type="text" class="form-control" id="1stUpdateReviewDateFilter" name="1stUpdateReviewDateFilter" placeholder="Filter 1st Update Review Date"></td>
									<td ><input type="text" class="form-control" id="1stUpdateReviewTimeFilter" name="1stUpdateReviewTimeFilter" placeholder="Filter 1st Update Review Time"></td>
									<td ><input type="text" class="form-control" id="1stUpdateSenttoClientDateFilter" name="1stUpdateSenttoClientDateFilter" placeholder="Filter 1st Update Sent to Client Date"></td>
									<td ><input type="text" class="form-control" id="2ndUpdateReceivedDateFilter" name="2ndUpdateReceivedDateFilter" placeholder="Filter 2nd Update Received Date"></td>
									<td ><input type="text" class="form-control" id="2ndUpdatePreparationDateFilter" name="2ndUpdatePreparationDateFilter" placeholder="Filter 2nd Update Preparation Date"></td>
									<td ><input type="text" class="form-control" id="2ndUpdatePreparationTimeFilter" name="2ndUpdatePreparationTimeFilter" placeholder="Filter 2nd Update Preparation Time"></td>
									<td ><input type="text" class="form-control" id="2ndUpdateReviewDateFilter" name="2ndUpdateReviewDateFilter" placeholder="Filter 2nd Update Review Date"></td>
									<td ><input type="text" class="form-control" id="2ndUpdateReviewTimeFilter" name="2ndUpdateReviewTimeFilter" placeholder="Filter 2nd Update Review Time"></td>
									<td ><input type="text" class="form-control" id="2ndUpdateSenttoClientDateFilter" name="2ndUpdateSenttoClientDateFilter" placeholder="Filter 2nd Update Sent to Client Date"></td>
									<td ><input type="text" class="form-control" id="TATFilter" name="TATFilter" placeholder="Filter TAT"></td>
									<td ><input type="text" class="form-control" id="TAT-1Filter" name="TAT-1Filter" placeholder="Filter TAT-1"></td>
									<td ><input type="text" class="form-control" id="TAT-2Filter" name="TAT-2Filter" placeholder="Filter TAT-2"></td>
									<td ><input type="text" class="form-control" id="LastfollowupdateforONHOLDreturnsFilter" name="LastfollowupdateforONHOLDreturnsFilter" placeholder="Filter Last follow up date for ON HOLD returns"></td>
								<!-- <td ><input type="text" class="form-control" name="PreparationTimeFilter" placeholder="Filter Preparation Time"></td>
									<td ><input type="text" class="form-control" name="ReviewTimeFilter" placeholder="Filter Review Time"></td>-->
									<td ><input type="text" class="form-control" id="TotalTimeFilter" name="TotalTimeFilter" placeholder="Filter Total Time"></td>
									<td ><input type="text" class="form-control" id="TotalSupporterTimeFilter" name="TotalSupporterTimeFilter" placeholder="Filter Total Supporter Time"></td>
									<td ><input type="text" class="form-control" id="chargeFilter" name="chargeFilter" placeholder="Filter Charge"></td>
									<td ><input type="text" class="form-control" id="dueReasonFilter" name="dueReasonFilter" placeholder="Filter Task Due Reason"></td>
								</tr>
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
						var paggingQuota = [[10, 15, 25, 50, 100, -1], [10, 15, 25, 50, 100, "All"]]
				</script>
		 		@if(Entrust::can('manage-all-task'))

				 <script type="text/javascript">
						var paggingQuota = [[10, 15, 25, 50, 100 , -1], [10, 15, 25, 50, 100, "All"]]
				</script>

				@endif
	           <script type="text/javascript">
                    $(document).ready(function () {
					var mainurl =  "/control-sheet/lists";
					var taskTable = $('#taskTable').DataTable({
					

						fixedHeader: true,          // ✅ correct
						processing: true,           // modern syntax
						serverSide: true,
						searching: false,           // instead of bFilter

						scrollY: '500px',           // ✅ IMPORTANT for scroll
						scrollCollapse: true,
						dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                title: 'control_sheet',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                title: 'control_sheet',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                title: 'control_sheet',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                title: 'control_sheet',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
                            }
                        ],
						"ajax":{
							url :mainurl, // json
							type: "post", 
							 data: function(d) {
								// Collect all filter values and add them to the AJAX request
								d.FirmNameFilter = $('#FirmNameFilter').val();
								d.CPANameFilter = $('#CPANameFilter').val();
								d.ManagerFilter = $('#ManagerFilter').val();
								d.PointofContactFilter = $('#PointofContactFilter').val();
								d.SRNoFilter = $('#SRNoFilter').val();
								d.SubClientNameFilter = $('#SubClientNameFilter').val();
								d.CommentsFilter = $('#CommentsFilter').val();
								d.ReturnTypeFilter = $('#ReturnTypeFilter').val();
								d.TaxYearFilter = $('#TaxYearFilter').val();
								d.CommittedReturnsFilter = $('#CommittedReturnsFilter').val();
								d.ReceivedDateFilter = $('#ReceivedDateFilter').val();
								d.DueDateFilter = $('#DueDateFilter').val();
								d.StatusFilter = $('#StatusFilter').val();
								d.DocumenterFilter = $('#DocumenterFilter').val();
								d.DocumentationDateFilter = $('#DocumentationDateFilter').val();
								d.DocumentationTimeFilter = $('#DocumentationTimeFilter').val();
								d.PreparerFilter = $('#PreparerFilter').val();
								d.PreparationDateFilter = $('#PreparationDateFilter').val();
								d.PreparationTimeFilter = $('#PreparationTimeFilter').val();
								d.ReviewerFilter = $('#ReviewerFilter').val();
								d.ReviewDateFilter = $('#ReviewDateFilter').val();
								d.ReviewTimeFilter = $('#ReviewTimeFilter').val();
								d.SenttoclientFilter = $('#SenttoclientFilter').val();
								d.StatusCycleFilter = $('#StatusCycleFilter').val();
								d.Sentto1stUpdateReceivedDateFilter = $('#Sentto1stUpdateReceivedDateFilter').val();
								d.Sentto1stUpdatePreparationDateFilter = $('#Sentto1stUpdatePreparationDateFilter').val();
								d.Sentto1stUpdatePreparationTimeFilter = $('#Sentto1stUpdatePreparationTimeFilter').val();
								d['1stUpdateReviewDateFilter'] = $('#1stUpdateReviewDateFilter').val();
								d['1stUpdateReviewTimeFilter'] = $('#1stUpdateReviewTimeFilter').val();
								d['1stUpdateSenttoClientDateFilter'] = $('#1stUpdateSenttoClientDateFilter').val();
								d['2ndUpdateReceivedDateFilter'] = $('#2ndUpdateReceivedDateFilter').val();
								d['2ndUpdatePreparationDateFilter'] = $('#2ndUpdatePreparationDateFilter').val();
								d['2ndUpdatePreparationTimeFilter'] = $('#2ndUpdatePreparationTimeFilter').val();
								d['2ndUpdateReviewDateFilter'] = $('#2ndUpdateReviewDateFilter').val();
								d['2ndUpdateReviewTimeFilter'] = $('#2ndUpdateReviewTimeFilter').val();
								d['2ndUpdateSenttoClientDateFilter'] = $('#2ndUpdateSenttoClientDateFilter').val();
								d.TATFilter = $('#TATFilter').val();
								d['TAT-1Filter'] = $('#TAT-1Filter').val();
								d['TAT-2Filter'] = $('#TAT-2Filter').val();
								d.LastfollowupdateforONHOLDreturnsFilter = $('#LastfollowupdateforONHOLDreturnsFilter').val();
								d.TotalTimeFilter = $('#TotalTimeFilter').val();
								d.TotalSupporterTimeFilter = $('#TotalSupporterTimeFilter').val();
								
								d.chargeFilter = $('#chargeFilter').val();
								d.dueReasonFilter = $('#dueReasonFilter').val();
								d.year= $('#year').val();
								d.task_status_id=$('#task_status_id').val();
								d.manager_id=$('#manager_id').val();
								d.territory_head_id=$('#territory_head_id').val();
							}, 
						
							error: function(t){  
								console.log(t);
							}
							
							
						},
						  initComplete: function () {
							// Apply the column filters
							this.api().columns().every(function () {
								var column = this.th;
								var input = $('<input type="text" placeholder="Search...">')
									
									.on('keyup change', function () {
										column.search($(this).val(), false, false).draw();
									});
							});
						},
						scrollX: true,
						ordering: !0,
                		autoWidth: !0,
						aLengthMenu: paggingQuota,
						order: [[8, "desc"]],
					});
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
					 // You can also add specific filter behavior for each column if needed
					$('#FirmNameFilter').on('keyup', function () {
						taskTable.columns(0).search(this.value).draw();
					});
					$('#CPANameFilter').on('keyup', function () {
						taskTable.columns(1).search(this.value).draw();
					});
					$('#ManagerFilter').on('keyup', function () {
						taskTable.columns(2).search(this.value).draw();
					});
					$('#PointofContactFilter').on('keyup', function () {
						taskTable.columns(3).search(this.value).draw();
					});
					$('#SRNoFilter').on('keyup', function () {
						taskTable.columns(4).search(this.value).draw();
					});
					$('#SubClientNameFilter').on('keyup', function () {
						taskTable.columns(5).search(this.value).draw();
					});
					$('#CommentsFilter').on('keyup', function () {
						taskTable.columns(6).search(this.value).draw();
					});
					$('#ReturnTypeFilter').on('keyup', function () {
						taskTable.columns(7).search(this.value).draw();
					});
					$('#TaxYearFilter').on('keyup', function () {
						taskTable.columns(8).search(this.value).draw();
					});
					$('#CommittedReturnsFilter').on('keyup', function () {
						taskTable.columns(9).search(this.value).draw();
					});
					$('#ReceivedDateFilter').on('keyup', function () {
						taskTable.columns(9).search(this.value).draw();
					});
					$('#RevisedDateFilter').on('keyup', function () {
						taskTable.columns(10).search(this.value).draw();
					});
					$('#StatusFilter').on('keyup', function () {
						taskTable.columns(11).search(this.value).draw();
					});
					$('#Preparer1Filter').on('keyup', function () {
						taskTable.columns(12).search(this.value).draw();
					});
					$('#Preparer1DateFilter').on('keyup', function () {
						taskTable.columns(13).search(this.value).draw();
					});
					$('#Preparer1TimeFilter').on('keyup', function () {
						taskTable.columns(14).search(this.value).draw();
					});
					$('#PreparerFilter').on('keyup', function () {
						taskTable.columns(15).search(this.value).draw();
					});
					$('#PreparationDateFilter').on('keyup', function () {
						taskTable.columns(16).search(this.value).draw();
					});
					$('#PreparationTimeFilter').on('keyup', function () {
						taskTable.columns(17).search(this.value).draw();
					});
					$('#ReviewerFilter').on('keyup', function () {
						taskTable.columns(18).search(this.value).draw();
					});
					$('#ReviewDateFilter').on('keyup', function () {
						taskTable.columns(19).search(this.value).draw();
					});
					$('#ReviewTimeFilter').on('keyup', function () {
						taskTable.columns(20).search(this.value).draw();
					});
					$('#DueDateFilter').on('keyup', function () {
						taskTable.columns(21).search(this.value).draw();
					});
					$('#SenttoclientFilter').on('keyup', function () {
						taskTable.columns(22).search(this.value).draw();
					});
					$('#StatusCycleFilter').on('keyup', function () {
						taskTable.columns(22).search(this.value).draw();
					});
					$('#Sentto1stUpdateReceivedDateFilter').on('keyup', function () {
						taskTable.columns(23).search(this.value).draw();
					});
					$('#Sentto1stUpdatePreparationDateFilter').on('keyup', function () {
						taskTable.columns(24).search(this.value).draw();
					});
					$('#Sentto1stUpdatePreparationTimeFilter').on('keyup', function () {
						taskTable.columns(25).search(this.value).draw();
					});
					$('#1stUpdateReviewDateFilter').on('keyup', function () {
						taskTable.columns(26).search(this.value).draw();
					});
					$('#1stUpdateReviewTimeFilter').on('keyup', function () {
						taskTable.columns(27).search(this.value).draw();
					});
					$('#1stUpdateSenttoClientDateFilter').on('keyup', function () {
						taskTable.columns(28).search(this.value).draw();
					});
					$('#2ndUpdateReceivedDateFilter').on('keyup', function () {
						taskTable.columns(29).search(this.value).draw();
					});
					$('#2ndUpdatePreparationDateFilter').on('keyup', function () {
						taskTable.columns(30).search(this.value).draw();
					});
					$('#2ndUpdatePreparationTimeFilter').on('keyup', function () {
						taskTable.columns(31).search(this.value).draw();
					});
					$('#2ndUpdateReviewDateFilter').on('keyup', function () {
						taskTable.columns(32).search(this.value).draw();
					});
					$('#2ndUpdateReviewTimeFilter').on('keyup', function () {
						taskTable.columns(33).search(this.value).draw();
					});
					$('#2ndUpdateSenttoClientDateFilter').on('keyup', function () {
						taskTable.columns(34).search(this.value).draw();
					});
					$('#TATFilter').on('keyup', function () {
						taskTable.columns(35).search(this.value).draw();
					});
					$('#TAT-1Filter').on('keyup', function () {
						taskTable.columns(36).search(this.value).draw();
					});
					$('#TAT-2Filter').on('keyup', function () {
						taskTable.columns(37).search(this.value).draw();
					});
					$('#LastfollowupdateforONHOLDreturnsFilter').on('keyup', function () {
						taskTable.columns(38).search(this.value).draw();
					});
					$('#PreparationTimeFilter').on('keyup', function () {
						taskTable.columns(39).search(this.value).draw();
					});
					$('#ReviewTimeFilter').on('keyup', function () {
						taskTable.columns(40).search(this.value).draw();
					});
					$('#ReviewTimeFilter').on('keyup', function () {
						taskTable.columns(41).search(this.value).draw();
					});
					$('#TotalTimeFilter').on('keyup', function () {
						taskTable.columns(42).search(this.value).draw();
					});
					$('#chargeFilter').on('keyup', function () {
						taskTable.columns(43).search(this.value).draw();
					});
					$('#dueReasonFilter').on('keyup', function () {
						taskTable.columns(47).search(this.value).draw();
					});
					$('#TotalSupporterTimeFilter').on('keyup', function () {
						taskTable.columns(44).search(this.value).draw();
					});
					

			});
		</script>	

        @endpush