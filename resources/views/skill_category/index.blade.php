@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.skill').' '.trans('messages.category') !!}</li>
		</ul>
	@stop
	
	@section('content')
    <div class="row">
        @if(Entrust::can('create-skill-category'))
        <div class="col-sm-12 collapse" id="box-detail">
            <div class="box-info">
                <h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.skill').' '.trans('messages.category') !!}
                <div class="additional-btn">
                    <button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
                </div></h2>
                {!! Form::open(['route' => 'skill-category.store','role' => 'form', 'class'=>'skill-category-form','id' => 'skill-category-form']) !!}
                    @include('skill_category._form')
                {!! Form::close() !!}
            </div>
        </div>
        @endif

        <div class="col-sm-12">
            <div class="box-info full">
                <h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.skill').' '.trans('messages.category') !!}
                <div class="additional-btn">
                    @if(Entrust::can('create-skill-category'))
                        <a href="#" data-toggle="collapse" data-target="#box-detail"><button class="btn btn-sm btn-primary"><i class="fa fa-plus icon"></i> {!! trans('messages.add_new') !!}</button></a>
                    @endif
                </div>
                </h2>
            @include('global.datatable',['table' => $table_data['skill-category-table']])
            </div>
        </div>
    </div>    
	@stop