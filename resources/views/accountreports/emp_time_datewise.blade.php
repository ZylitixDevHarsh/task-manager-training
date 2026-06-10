    @extends('layouts.app')
@section('content')

<div class="box-info full">

    <h2><strong> {!! trans('messages.emp_daily_log') !!}</strong>
</div>   
<div class="box-info">
        <div>
            <form name="emp-time-datewise" id="emp-time-datewise" method="get" action="{{url('emp-time-datewise')}}" data-submit = "noAjax" onsubmit="return validateForm();">
                <div class="row">
                    <div class="col-md-3">
					  	<div class="form-group">
							<label for="to_date">{!! trans('messages.user') !!}</label>
							{!! Form::select('user_id[]', $users, $selected_userids,['class'=>'form-control show-tick','multiple' => 'multiple','title'=>trans('messages.select_one'), 'data-actions-box' => "true"])!!}
					  	</div>
					</div>
                    <div class="col-md-6" >
                        <div class="form-group">
                            <label for="start_date_range">{{'Select Date'}}</label>
                            <div class="input-daterange input-group">
							    <input type="text" class="input-sm form-control" name="date_start" autocomplete='off' value="{{$startss}}" readonly  />
							    <span class="input-group-addon">to</span>
							    <input type="text" class="input-sm form-control" name="date_end" autocomplete='off' value="{{$endDate}}" readonly />
							</div>
                          
                        </div>
                    </div>
                    <div class="col-md-2 form-group" style="margin: 21px 0 0 -15px;">
                        <input type="submit" value="Filter" class="btn-primary btn" />
                    </div>
                </div>                        
            </form>
        </div>
        <div class="row">
            <div class="col-md-2">
                <div  style="height: 25px;width: 25px; background-color:rgb(90, 102, 134); color: #140f0f; margin:0 41px;"></div><div style='margin:0 27px;'> No Data</div>
            </div>  
            <div class="col-md-2">            
                <div  style="height: 25px;width: 25px; background-color:orangered; color: #ffff; margin:0 41px;"></div><div>Less than 8 hours</div>
            </div> 
            <div class="col-md-2">            
                <div  style="height: 25px;width: 25px; background-color:gray; color: #140f0f; margin:0 41px;"></div><div>Saturday & Sunday</div>
            </div> 
             <div class="col-md-2">            
                <div  style="height: 25px;width: 25px; background-color:cornflowerblue; color: #140f0f; margin:0 27px;"></div><div st>Leave/Holiday</div>
            </div>
            <div class="col-md-2">            
                <div  style="height: 25px;width: 25px; background-color:cadetblue; color: #140f0f; margin:0 16px;"></div><div st>Half-Leave</div>
            </div>
        </div> 
    </h2>
</div>

<div class="box-info full">
    <table  style="width: 100%;" id="employee_data" class="table table-bordered">
            <thead>
                <tr>
                    <th style="text-align: center;">Employee code</th>
                    <th style="text-align: center;">Employee Name</th> 
                    <th style="text-align: center;">Designation</th>
                    <th style="text-align: center;">Department</th>
                    <th style="text-align: center;">Reporting Person</th>
                    <th style="text-align: center;">Location</th>
                     <th style="text-align: center;">Joining Date</th>
                    <th></th>
                    
                    @foreach($all_dates as $alldate)
                    <th style="text-align: center;">{{date('d-m',strtotime($alldate))}}</th>
                    @endforeach            
                    <th style="text-align: center;">Total</th>
                </tr>
            </thead>
        <tbody>
        
                @foreach($user_datas as $user_data)  
                
                       @if($user_data['user_status'] !='banned' || $user_data['blockuser_time_entries']>0)
                    
                        @php $total=0;@endphp
                            <tr style="text-align: center;">
                            <td> <h5><b>{{$user_data['employee_code']}} </b> </h5>  </td>
                            <td> <h5><b>{{$user_data['emp_name']}} </b> </h5> </td>
                            <td> {{$user_data['designation']}}  </td>
                            <td> {{$user_data['department']}}    </td>
                            <td>{!!$user_data['team_username']!!}</td>
                            <td> {{$user_data['location']}}    </td>
                            <td> {{$user_data['join_date']}}    </td>
                            
                            <td></td>
                          
                                @php $total=0;@endphp
        
                                @foreach($task_time as $task_tim)
                                
                                    @if($user_data['user_id'] == $task_tim['user_id'])
                                          
                                      @if( $task_tim['week_day']=='Saturday' || $task_tim['week_day']=='Sunday')
                                          @if($task_tim['hours'] >0)
                                          <td style="background: gray;color: #ffff;"><a href=# style="background: gray;color: #ffff;" class="clientClickBtn" data-href={{'/userdatafetch/'.$user_data['user_id'].'/'.$task_tim['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['hours']}}</span></a></td>
                                          @else
                                          <td style="background: gray;color: #ffff;">{{$task_tim['hours']}}</td>
                                          @endif
                                      
                                      @elseif( $task_tim['hours'] == 0 )
                                      <td style="background: rgb(90, 102, 134);color: #ffff;">{{$task_tim['hours']}}</td>
                                       @elseif($task_tim['hours']>= 8.0 && $task_tim['leave_time_entries']==4)
                                      <td style="background: cadetblue;color: #ffff;"><a href=# style="background: cadetblue;color: #ffff;" class="clientClickBtn" data-href={{'/userdatafetch/'.$user_data['user_id'].'/'.$task_tim['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['hours']}}</span></a></td>
                                      @elseif($task_tim['hours']<= 8.0 && $task_tim['leave_time_entries']==4 )
                                      <td style="background: cadetblue;color: #ffff;"><a href=# class="clientClickBtn" style="background: cadetblue;color: #ffff;" data-href={{'/userdatafetch/'.$user_data['user_id'].'/'.$task_tim['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['hours']}}</span></a></td>
                                      @elseif($task_tim['task_status'] =='Leave' && $task_tim['hours']>= 8.0)
                                      <td style="background: cornflowerblue;color: #ffff;"><a href=# style="background: cornflowerblue;color: #ffff;" class="clientClickBtn" data-href={{'/userdatafetch/'.$user_data['user_id'].'/'.$task_tim['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['hours']}}</span></a></td>
                                       @elseif($task_tim['task_status'] =='Holiday' && $task_tim['hours']>= 8.0)
                                      <td style="background: cornflowerblue;color: #ffff;"><a href=# style="background: cornflowerblue;color: #ffff;" class="clientClickBtn" data-href={{'/userdatafetch/'.$user_data['user_id'].'/'.$task_tim['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['hours']}}</span></a></td>
                                      @elseif($task_tim['hours']>=8.00 )
                                      <td><a href=# class="clientClickBtn" data-href={{'/userdatafetch/'.$user_data['user_id'].'/'.$task_tim['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['hours']}}</span></a></td>
                                      @else
                                      <td style="background: orangered;color: #fff;"><a href=# style="background: orangered;color: #fff;" class="clientClickBtn" data-href={{'/userdatafetch/'.$user_data['user_id'].'/'.$task_tim['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['hours']}}</span></a></td>
                                      @endif  
        
                                      @php  $total+=$task_tim['hours'];@endphp 
                                    @endif
                                    
                                @endforeach 
                                <td><h5><b>
                                    @if($total>0)
                                    <a  style="color: black;" href=# class="clientClickBtn" data-href={{'/userdatafetchtotal/'.$user_data['user_id'].'/'.$startss.'/'.$endDate}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$total}}</span></a>
                                    @else
                                    {{$total}}
                                    @endif
                                    </b>
                                    </h5></td>
                            </tr>
                      @endif        
                @endforeach                     
        </tbody>
    </table>  
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
    <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
      <script>
        function validateForm() {
          let date_start = document.forms["emp-time-datewise"]["date_start"].value;
           let date_end = document.forms["emp-time-datewise"]["date_end"].value;
          if (date_start == "") {
            alert("Start date must be filled out");
            return false;
          }
          else if(date_end == ""){
           alert("End date must be filled out");
            return false;
          }
          else if(date_start >date_end){
           alert("Please enter right start date and end date ");
            return false;
          }
        }
        </script>
    <script>
        $(document).ready( function () {
              //$('.table').DataTable();
              $('#employee_data').DataTable({
                    "ordering":false,
                    "sScrollX": '100%',
                     "pageLength": 50,
                    //'responsive': true,
                    "fixedColumns": {
                                left: 2
                            },
                    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            title: 'Employee_Daily_log_Report',
                            text:      '<i class="fa fa-files-o"></i>',
                            titleAttr: 'Copy'
                        },
                        {
                            extend:    'excelHtml5',
                            title: 'Employee_Daily_log_Report',
                            text:      '<i class="fa fa-file-excel-o"></i>',
                            titleAttr: 'Excel'
                        },
                        {
                            extend:    'csvHtml5',
                            title: 'Employee_Daily_log_Report',
                            text:      '<i class="fa fa-file-text-o"></i>',
                            titleAttr: 'CSV'
                        },
                        {
                            extend:    'pdfHtml5',
                            title: 'Employee_Daily_log_Report',
                            text:      '<i class="fa fa-file-pdf-o"></i>',
                            titleAttr: 'PDF'
                        }
                    ],
                    columnDefs: [
                        {
                            targets: [7],
                            visible: false
                            
                        }
                    ],
                });
         });
    </script>  
    @push('push_scripts')
    <script type="text/javascript">
      $(function (){
           $('#emp-time-datewise select').selectpicker({
                size: 5,
                liveSearch: !0
            });
          $(".daterangepicker-field").attr("readonly", "readonly");
          $(".daterangepicker-field").daterangepicker({
              single: true,
              periods: ['month'],
              forceUpdate: true,
              daterangepickerFormat: 'MMMM YYYY',
              startDate: moment().format('MMMM YYYY'),
              callback: function(startDate, endDate, period){
                  var title = startDate.format('MMMM YYYY');
                  $(this).val(title)
              }
          });
      });    
      
        $(document).ready(function () {
              
                    var isds=0;
                    $('#myModal').on('shown.bs.modal', function (e) {
                        var isds=0;
                        if($('#loadclienttaskdata_wrapper').length > 0){
                            $('#loadclienttaskdata_wrapper').parent().parent().html('');
                        }
                        setInterval(function(){ 
                            if($('.loadclienttaskdata').length > 0  && isds==0){
                                $('.loadclienttaskdata').DataTable({
                                    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                                    ordering: 0,
                                    autoWidth: !0,
                                    scrollX: true,
                                    pageLength: 20,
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
</div>    
@stop