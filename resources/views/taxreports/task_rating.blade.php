@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/task">{!! trans('messages.task') !!}</a></li>
		    <li class="active">{!! trans('messages.task').' '.trans('messages.rating') !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-sm-12 collapse" id="box-detail-filter">
				<div class="box-info">
					<h2><strong>{!! trans('messages.filter') !!}</strong> {!! trans('messages.user') !!}
					<div class="additional-btn">
						<button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#box-detail-filter"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
					</div></h2>
					{!! Form::open(['url' => 'filter','id' => 'tax-task-rating-form','data-no-form-clear' => 1]) !!}
						<div class="row">

                          <div class="col-md-3">
                                <div class="form-group">
                                  <label for="to_date">{!! trans('messages.territory_head') !!}</label>
                                  {!! Form::select('territory_head', $territory_head,'',['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'data-actions-box' => "true"])!!}
                                </div>
                          </div>
                          <div class="col-md-3">
                              <div class="form-group">
                                  {!! Form::label(trans('messages.manager'))!!}*
                                  {!! Form::select('manager[]',$managers,'',['class'=>'form-control show-tick client','multiple' => 'multiple','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
                              </div>
                          </div>	

                          <div class="col-md-3">
                              <div class="form-group">
                                  {!! Form::label(trans('messages.clients'))!!}
                                  {!! Form::select('client_id[]', $clients, '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"]) !!}
                              </div>
                          </div>
							<div class="col-md-3">
                                <div class="form-group">
                                    <label for="start_date_range">{{trans('messages.complete').' '.trans('messages.date')}}</label>
                                    <div class="input-daterange input-group">
                                        <input type="text" class="input-sm form-control" name="complete_date_start" readonly />
                                        <span class="input-group-addon">to</span>
                                        <input type="text" class="input-sm form-control" name="complete_date_end" readonly />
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
					<h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.task').' '.trans('messages.rating') !!}
						<div class="additional-btn">
							<a href="#" data-toggle="collapse" data-target="#box-detail-filter"><button class="btn btn-sm btn-primary"><i class="fa fa-filter icon"></i> {!! trans('messages.filter') !!}</button></a>
						</div>
					</h2>
					@include('global.datatable',['table' => $table_data['tax-task-rating-table']])
				</div>
			</div>
		</div>

	@stop
	@push('push_scripts')
    <style>
        .box-info a i.fa-sort-desc::before{
            content:"\f0de";
        }
        .box-info a.collapsed i.fa-sort-desc::before{
            content: "\f0dd";
        }
    </style>
    <script>
                    $(document).ready(function () {
                        $("#tax-task-rating-form select[name='territory_head']").on("change", function(t) {
                    
                    let sel_t = this.value;
                    var a = "ajax_submit=1";
                    
                    $.ajax({
                        url: '/manager/fetch/'+sel_t,
                        type: "post",
                        dataType: "json",
                        data:  {
                            client_id: sel_t
                        },
                        success: function(e) {
                            $('#tax-task-rating-form select[name="manager[]"]').html('');
                            $.each(e.message, function(i, v){
                                $('#tax-task-rating-form  select[name="manager[]"]').append('<option value="'+i+'">'+v+'</option>');
                            });
                            $('#tax-task-rating-form .client').selectpicker('refresh');
                        },
                        error: function(a) {
                            
                        },
                        complete: function(a) {
                            
                        }	
                    });		
                });
			$('#myModal').on('shown.bs.modal', function (e) {
                        var isds=0;
                        setInterval(function(){ 
                            if($('.loadclienttaskdata').length > 0  && isds==0){
                                $('.loadclienttaskdata').DataTable({
                                    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                                    ordering: 0,
                                    autoWidth: !0,
                                    scrollX: true,
                                    pageLength: 10,
                                    lengthMenu: [5, 10, 20, 50, 100, 200, 500],
                                    buttons: [{
                                        extend: "print",
                                        text: '<i class="fa fa-print"></i>',
                                        title: $(".loadclienttaskdata").attr("data-table-title"),
                                        exportOptions: {
                                            columns: ":visible"
                                        }
                                    }, {
                                        extend: "excel",
                                        text: '<i class="fa fa-file-excel-o"></i>',
                                        exportOptions: {
                                            columns: ":visible"
                                        }
                                    }, {
                                        extend: "pdf",
                                        text: '<i class="fa fa-file-pdf-o"></i>',
                                        title: $(".loadclienttaskdata").attr("data-table-title"),
                                        exportOptions: {
                                            columns: ":visible"
                                        }
                                    }, {
                                        extend: "copy",
                                        text: '<i class="fa fa-files-o"></i>',
                                        exportOptions: {
                                            columns: ":visible"
                                        }
                                    }]
                                });   
                                isds++;
                            }
                        }, 1000);
                    });
		 });	
   </script>
@endpush