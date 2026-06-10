@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.client') !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			@if(Entrust::can('create-client'))
			<div class="col-sm-12 collapse" id="box-detail">
				<div class="box-info">
					<h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.client') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['route' => 'register-c','role' => 'form', 'class'=>'client-form','id' => 'client-form']) !!}
						@include('client._form')
					{!! Form::close() !!}
				</div>
			</div>
			@endif
			<div class="col-sm-12 collapse" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.client') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','id' => 'client-filter-form','data-no-form-clear' => 1]) !!}
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									{!! Form::label('territory_head_id','Territory Head',[])!!}
									{!! Form::select('territory_head_id', $territoryHeadUsers, '', ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
								</div>
                    		</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label>{!! trans('messages.manager') !!}</label>
									{!! Form::select('manager_id[]', $managers,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
								{!! Form::label('service_type_id',trans('messages.service').' '.trans('messages.type'),[])!!}*
								{!! Form::select('service_type_id', $task_categories,isset($task->task_category_id) ? $task->task_category_id : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
								</div>
                    		</div>
							<div class="col-md-3">
							  	<div class="form-group">
									<label>{!! trans('messages.status') !!}</label>
									{!! Form::select('status[]', [
										'active' => 'Active',
										'in-active' => 'In-active',
										'pending_activation' => 'Pending Activation',
										'pending_approval' => 'Pending Approval',
										'banned' => 'Banned'],'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
							  	</div>
							</div>
						</div>
						<div class="form-group">
						<button type="submit" class="btn btn-default btn-success pull-right">{!! trans('messages.filter') !!}</button>
						</div>
					{!! Form::close() !!}
				</div>
			</div>
            @if(Entrust::can('import-clients'))
			<div class="col-sm-12 collapse" id="client-import-detail">
				<div class="box-info">
					<h2><strong>Import</strong> {!! trans('messages.clients') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#task-import-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div>
					</h2>
					{!! Form::open(['route' => 'client.imports','role' => 'form', 'class'=>'client-import-form', 'enctype' => 'multipart/form-data', 'id' => 'client-import-form']) !!}
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label for="to_date">{!! trans('messages.select_csv') !!}</label>
									{!! Form::file('client_excel', ['class'=>'form-control','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
								</div>
								<p><small>sample csv for import clients - <a href="{{ url('/assets/import-client-sample-unison-task.csv') }}" target="_blank">download here</a></small></p>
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

			<div class="col-sm-12">
				<div class="box-info full">
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.client') !!}
					<div class="additional-btn">
						<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
						@if(Entrust::can('create-client'))
							<a href="#" data-toggle="collapse" data-target="#box-detail"><button class="btn btn-sm btn-primary"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button></a>
						@endif
						@if(Entrust::can('import-clients'))
							<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#client-import-detail"><i class="fa fa-file-excel-o icon"></i> Clients Import</button>
						@endif
					</div>
					</h2>
					@include('global.datatable',['table' => $table_data['client-table']])
				</div>
			</div>
		</div>

	@stop