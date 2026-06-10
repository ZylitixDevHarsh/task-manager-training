@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		   
		    <li class="active">{!! trans('messages.employee').' Today Time Entry'!!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">	
			<div class="box-info">
			     <div class="row">	
                    <div class="col-md-6" ><button id='completed'class="btn btn-success btn-sm" style="margin: 4px 0px;"></button></div>
                    <div class="col-md-6" style="text-align: right;"><button id='remaining' style="padding:5px 10px;font-size: 12px; line-height: 1.5; border:1px solid; border-radius:2px;border-color:#c9302c;margin: 4px 0px;color:#fff;background-color:#c9302c;"></button></div>
                   </div> 
                    <div class="progress">
                    <div class="progress-bar" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="10" style="width:0%"></div>
                  </div>
			<div>	<h2>  {{Auth::guard('web')->user()->full_name}}'s <strong> Time Entry</strong> 	</h2></div>
					<div style="float:right;margin: -60px 131px;"> 
						{!! Form::open(['route' => 'task.dailytime', 'class'=>'task-dailytime-form','id' => 'task-dailytime-form', 'data-submit'=>'noAjax']) !!} 
						<input class="form-control datepicker-qk" type="text" value="{!! date('m-d-Y') !!}" name="timeEntryDate"/> 
						{!! Form::close() !!}    
					</div> 
			
				<div class="custom-scrollbar">
					<div class="table-responsive">
						<table class="table table-bordered table-hover table-striped show-table" id="task-timeentry-table" >
							<thead>
								<tr>
									<th>{!! trans('messages.title') !!}</th>
									<th>{!! trans('messages.client') !!}</th>
									<th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
									<th>{!! trans('messages.description') !!}</th>
									<th>{!! 'Clock Submit '.trans('messages.date') !!}</th>
									<th>{!! 'Task '.trans('messages.due').' '.trans('messages.date') !!}</th>
									<th>Actual Hrs spent</th>
									<th>Effective Hrs</th>
                                    <th>Billable</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
				</div>
			</div>	
		<div>	

	@stop
	@push('push_scripts')
      <script type="text/javascript">
        $(function (){
            var e = new FormData($("#task-dailytime-form")[0]);
            e.append("ajax_submit", 1);
            $.ajax({
                url: "{!! url('/dailytimeentries') !!}",
                type: "post",
                contentType: !1,
                processData: !1,
                data: e,
                success: function(m){
                    toastr.clear(); 
                    if("error" == m.status) { 
                        toastr.error(m.message, "", {
                            positionClass: $("#js-var").attr("data-toastr-position")
                        });
                    }else if("success" == m.status){
                        $('#task-timeentry-table tbody').html(m.message);
                          var res = $('#effective').text();
                            res = parseFloat(res);
                             res = res.toFixed(2);
                             res = isNaN(res) ? '0.00' : res;
                            var time_persentage=res/8*100;
                            $('.progress-bar').css('width', time_persentage +'%');
                           
                            $("#completed").html(res+" Hours Complete");
                            var remain_time=parseFloat(8-res).toFixed(2);
                            $("#remaining").html((remain_time)+" Hours Remaining");
                    }
                }
            });
            
            $(".datepicker-qk").attr("readonly", "readonly");
            $('.datepicker-qk').datepicker({
                format: "mm-dd-yyyy",
                autoclose: !0,
                multidate: !1,
                clearBtn: !0,
                endDate: "today",
                todayHighlight: !0
            }).datepicker("setDate",'now').on("changeDate", function() {
                var e = new FormData($("#task-dailytime-form")[0]);
                e.append("ajax_submit", 1);
                $.ajax({
                    url: "{!! url('/dailytimeentries') !!}",
                    type: "post",
                    contentType: !1,
                    processData: !1,
                    data: e,
                    success: function(m) {
                        toastr.clear(); 
                        if("error" == m.status) { 
                            toastr.error(m.message, "", {
                                positionClass: $("#js-var").attr("data-toastr-position")
                            });
                        }else if("success" == m.status){
                            $('#task-timeentry-table tbody').html(m.message);
                              var res = $('#effective').text();
                             res = parseFloat(res);
                             res = res.toFixed(2);
                             res = isNaN(res) ? '0.00' : res;
                            var time_persentage=res/8*100;
                            $('.progress-bar').css('width', time_persentage +'%');
                           
                            $("#completed").html(res+" Hours Complete");
                            var remain_time=parseFloat(8-res).toFixed(2);
                            if(remain_time<0)
                            {
                                remain_time=0;
                            }
                            $("#remaining").html((remain_time)+" Hours Remaining");
                        }
                    }
                });
            });
        }); 
         </script> 
    @endpush 