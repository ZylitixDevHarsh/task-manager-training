@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.client').' '.trans('messages.feedback') !!}</li>
		</ul>
	@stop
	
	@section('content')
    <div class="row">
        @if(Entrust::can('create-client-feedback'))
        <div class="col-sm-12 collapse" id="box-detail">
            <div class="box-info">
                <h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.client').' '.trans('messages.feedback') !!}
                <div class="additional-btn">
                    <button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
                </div></h2>
                {!! Form::open(['route' => 'client-feedback.store','role' => 'form', 'class'=>'client-feedback-form','id' => 'client-feedback-form']) !!}
                @include('client_feedback._form')
                {!! Form::close() !!}
            </div>
        </div>
        @endif

        <div class="col-sm-12">
            <div class="box-info full">
                <h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.client').' '.trans('messages.feedback') !!}
                <div class="additional-btn">
                    @if(Entrust::can('create-client-feedback'))
                        <a href="#" data-toggle="collapse" data-target="#box-detail"><button class="btn btn-sm btn-primary"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button></a>
                    @endif
                </div>
                </h2>
            @include('global.datatable',['table' => $table_data['client-feedback-table']])
            </div>
        </div>
    </div>    
	@stop

    @push('push_scripts')
		<script type="text/javascript">
			$(function(){
                $("#client-feedback-form input[name='client_response']").on("change", function(t) {
                    $('#client-feedback-form .div_feedback').hide();
                    var  classId = $(this).attr('id');
                    $('#client-feedback-form .div_'+classId).show();
                });    

                $("#client-feedback-form-edit input[name='client_response']").on("change", function(t) {
                    $('#client-feedback-form-edit .div_feedback').hide();
                    var  classId = $(this).attr('id');
                    $('#client-feedback-form-edit .div_'+classId).show();
                }); 
                
                $('#myModal').on('hidden.bs.modal', function (e) {
    			    location.reload();
				});
            });	
		</script>		
	@endpush