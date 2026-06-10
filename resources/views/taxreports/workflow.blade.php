@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/workflow">{{ 'workflow'}}</a></li>
		    <li class="active">{{'Work Flow'}}</li>
		</ul>
	@stop
	
	@section('content')
	    <link rel="Stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.15/themes/base/jquery-ui.css" />

		<ul class="nav nav-tabs">
   			<li class={{ $active == 'preparer_active' ? 'active' : '' }}><a href="#preparer"  class="btn btn-primary btn-lg {{ $active == 'preparer_active' ? 'active' : '' }}" data-toggle="tab"><i class="fa fa-tasks"></i> Preparer work flow</a></li> 
   			<li class={{ $active == 'reviewer_active' ? 'active' : '' }}><a href="#reviewer"  class="btn btn-primary btn-lg" {{ $active == 'reviewer_active' ? 'active' : '' }} data-toggle="tab"><i class="fa fa-tasks"></i> Reviewer work flow</a></li>
		</ul>

	<div class="tab-content">

		
		<div class="tab-pane animated fadeInRight {{ $active == 'preparer_active' ? 'active' : '' }}" id="preparer">

			<div class="row">
				<div class="col-sm-12 collapse" id="box-detail-filter">
					<div class="box-info">
						<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.taxtask') !!}
						<div class="additional-btn">
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
						</div></h2>
						    <form name="preparer-workflow" id="preparer-workflow" method="get" data-submit = "noAjax"  action="{{url('workflow')}}" >
							<div class="row">
							
								<div class="col-md-3">
									<div class="form-group">
										<label for="to_date">{!! trans('messages.location') !!}</label>
										{!! Form::select('location_id[]', $locations,$location_id,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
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
										{!! Form::select('year',$yearOptions,$prepare_year,['id'=>'year','title' => trans('messages.select_one'),'class'=>'form-control show-tick','data-actions-box' => "true"])!!}
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										{!! Form::label(trans('messages.manager'))!!}
										{!! Form::select('prepare_manager[]',$managers,$prepare_manager,['class'=>'form-control show-tick client', 'multiple' => 'multiple','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
									</div>
								</div>	
								<div class="col-md-3">
									<div class="form-group">
									<label for="to_date">{!! trans('messages.status') !!}</label>
									{!! Form::select('status[]', [
										'active' => 'Active',
										'banned' => 'In-active',
										],$status,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
									</div>
						       </div>

								<input type="hidden" value="{{'preparer_active'}}" name="active">
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-default btn-success pull-right">{!! trans('messages.filter') !!}</button>
							</div>
						{!! Form::close() !!}
					</div>
			    </div>
				<div class="col-sm-12">
					<div class="box-info full">
						<h2><strong>{{ 'Work Flow'}}</strong>
							<div class="additional-btn">
								<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
							</div>
						</h2>
		
						<table  style="width: 100%;" id="work_data" class="table" >
							<thead >
								<tr>
								  <th>Name</th>
								  <th>Not Started</th>
								  <th>Ready to be Prepared</th>
								  <th>In Preparation</th>
								  <th>On Hold</th>
								  <th>Total</th>
								</tr>
							<thead>
							<tbody>
						
							@foreach($preparerss as $preparer)
								<tr>
									<td>{{$preparer['name']}}</td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/1/{{$preparer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$preparer['not_started']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/2/{{$preparer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$preparer['ready_to_be_prepared']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/3/{{$preparer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$preparer['in_preparation']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/4/{{$preparer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$preparer['on_hold']}} </span></a></td>
	
									<td>{{$preparer['total']}}</td>
								</tr>
							@endforeach	
							</tbody>	
						</table>
					</div>
			    </div>
			</div>
		</div>	

		
			<div class="tab-pane animated fadeInRight {{ $active == 'reviewer_active' ? 'active' : '' }}" id="reviewer">
			<div class="row">
			
				<div class="col-sm-12 collapse" id="box-detail-filter-reviewer">
					<div class="box-info">
						<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.taxtask') !!}
						<div class="additional-btn">
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
						</div></h2>
						    <form name="reviewer-workflow" id="reviewer-workflow" method="get" data-submit = "noAjax"  action="{{url('workflow')}}" >
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label for="to_date">{!! trans('messages.location') !!}</label>
										{!! Form::select('location_id_review[]', $locations,$location_id_review,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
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
										{!! Form::select('reviewer_year',$yearOptions,$reviewer_year,['id'=>'year','title' => trans('messages.select_one'),'class'=>'form-control show-tick','data-actions-box' => "true"])!!}
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										{!! Form::label(trans('messages.manager'))!!}
										{!! Form::select('reviewer_manager[]',$managers,$reviewer_manager,['class'=>'form-control show-tick client', 'multiple' => 'multiple','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
									</div>
								</div>	
								<div class="col-md-3">
									<div class="form-group">
									<label for="to_date">{!! trans('messages.status') !!}</label>
									{!! Form::select('status_review[]', [
										'active' => 'Active',
										'banned' => 'In-active',
										],$status_review,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
									</div>
						       </div>
								<input type="hidden" value="{{'reviewer_active'}}" name="active">
							
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-default btn-success pull-right">{!! trans('messages.filter') !!}</button>
							</div>
						{!! Form::close() !!}
					</div>
			    </div>
				<div class="col-sm-12">
					<div class="box-info full">
						<h2><strong>{{ 'Work Flow'}}</strong>
							<div class="additional-btn">
								<a href="#" data-toggle="collapse" data-target="#box-detail-filter-reviewer"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
							</div>
						</h2>
						<table  style="width: 100%;" id="work_data1" class="table" >
							<thead >
								<tr>
								  <th>Name</th>
								  <th>Review Comments Received</th>
								  <th>Not Started</th>
								  <th>Ready to be Prepared</th>
								  <th>In Preparation</th>
								  <th>On Hold</th>
								  <th>Ready for Review</th>
								  <th>In Review</th>
								  <th>Total</th>
								</tr>
							<thead>
							<tbody>
									
							@foreach($reviewers as $reviewer)
								<tr>
									<td>{{$reviewer['name']}}</td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/9/{{$reviewer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$reviewer['review_comment']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/1/{{$reviewer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$reviewer['not_started']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/2/{{$reviewer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$reviewer['ready_to_be_prepared']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/3/{{$reviewer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$reviewer['in_preparation']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/4/{{$reviewer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$reviewer['on_hold']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/5/{{$reviewer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$reviewer['ready_for_review']}} </span></a></td>
									<td><a href=# class="clientClickBtn" data-href="/userTaskFetch/6/{{$reviewer['user_id']}}" data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;"> {{$reviewer['in_review']}} </span></a></td>
									<td>{{$reviewer['total']}}</td>
								</tr>
							@endforeach	
					
							</tbody>	
						</table>
					</div>
			    </div>
			</div>
		</div>	
	</div>	

	<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
	<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
	<script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
	 
	@stop
@push('push_scripts')
	<script>
			$(document).ready( function () {
				  //$('.table').DataTable();
				  $('#work_data').DataTable({
						"ordering":false,
						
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
						
					 
					});
			 });


			 $(document).ready( function () {
				  //$('.table').DataTable();
				  $('#work_data1').DataTable({
						"ordering":false,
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
						
					 
					});
			 });
		</script> 
@endpush