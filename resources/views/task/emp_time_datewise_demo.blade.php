@extends('layouts.app')
@section('content')

<div class="box-info full">
    <h2><strong>{!! trans('messages.emp_daily_log') !!}</strong></h2>
</div>   

<div class="box-info">
        <div>
            <form name="emp-time-datewise" id="emp-time-datewise" method="get" action="{{url('emp-time-datewise-demo')}}" data-submit = "noAjax" onsubmit="return validateForm();">
                <div class="row">
                    <div class="col-md-3">
					  	<div class="form-group">
							<label for="to_date">{!! trans('messages.user') !!}</label>
							{!! Form::select('user_id[]', $users, $selectedUserIds,['class'=>'form-control show-tick','multiple' => 'multiple','title'=>trans('messages.select_one'), 'data-actions-box' => "true"])!!}
					  	</div>
					</div>
                    <div class="col-md-6" >
                        <div class="form-group">
                            <label for="start_date_range">{{'Select Date'}}</label>
                            <div class="input-daterange input-group">
							    <input type="text" class="input-sm form-control" name="date_start" autocomplete='off' value="{{$searchStartDate}}" readonly  />
							    <span class="input-group-addon">to</span>
							    <input type="text" class="input-sm form-control" name="date_end" autocomplete='off' value="{{$searchEndDate}}" readonly />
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
    <table style="width: 100%;" id="employee_data" class="table table-bordered">
        <thead>
            <tr>
                <th>Employee Code</th>
                <th>Employee Name</th>
                <th>Designation</th>
                <th>Department</th>
                <th>Reporting Person</th>
                <th>Location</th>
                <th>Joining Date</th>
                <th></th>
                @foreach($all_dates as $date)
                    <th>{{ date('d-m', strtotime($date)) }}</th>
                @endforeach            
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $groupedTaskTime = collect($task_time)->groupBy('user_id');
            @endphp
            @foreach($user_datas  as $user)
                @if($user['user_status'] != 'banned' || $user['blockuser_time_entries'] > 0)
                    @php $total = 0; @endphp
                    <tr>
                        <td><b>{{ $user['employee_code'] }}</b></td>
                        <td><b>{{ $user['emp_name'] }}</b></td>
                        <td>{{ $user['designation'] }}</td>
                        <td>{{ $user['department'] }}</td>
                        <td>{!! $user['team_username'] !!}</td>
                        <td>{{ $user['location'] }}</td>
                        <td>{{ $user['join_date'] }}</td>
                       <td></td>
                        @foreach($all_dates as $date)
                            @php
                                $task = $groupedTaskTime[$user['user_id']]->where('submit_date', $date)->first();
                                $hours = $task['hours'] ?? 0;
                                $color = 'orangered';
                              
                                if($task['week_day'] == 'Saturday' || $task['week_day'] == 'Sunday')$color = 'rgb(105, 105, 105)';
                                elseif($hours == 0) $color = 'rgb(90, 102, 134)';
                                elseif ($hours >= 8.0 && $task['leave_time_entries'] == 4) $color = 'cadetblue';
                                elseif ($hours <= 8.0 && $task['leave_time_entries'] == 4) $color = 'cadetblue';
                                elseif ($task['task_status'] == 'Leave' || $task['task_status'] == 'Holiday') $color = 'cornflowerblue';
                                elseif ($hours >= 8.0) $color = '';
                                else  $color = 'orangered';
                            @endphp
                            <td style="background: {{ $color }}; color: #fff;">
                                 @if ($hours >= 8.0)
                                <a href="#" class="clientClickBtn"  data-href="{{ '/userdatafetch/' . $user['user_id'] . '/' . $date }}" data-toggle="modal" data-target="#myModal">{{ $hours }}</a>
                                @elseif($task['task_status'] == 'Leave' || $task['task_status'] == 'Holiday')
                                <a href="#" class="clientClickBtn" style="color: #ffff;" data-href="{{ '/userdatafetch/' . $user['user_id'] . '/' . $date }}" data-toggle="modal" data-target="#myModal">{{ $hours }}</a> 
                                @else
                                <a href="#" class="clientClickBtn" style="color: #ffff;" data-href="{{ '/userdatafetch/' . $user['user_id'] . '/' . $date }}" data-toggle="modal" data-target="#myModal">{{ $hours }}</a>
                                @endif
                            </td>
                            @php $total += $hours; @endphp
                        @endforeach 
                        <td><b>{{ $total }}</b></td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
    
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script>
        $(document).ready( function () {
              //$('.table').DataTable();
              $('#employee_data').DataTable({
                    "ordering":false,
                    "sScrollX": '100%',
                     "pageLength": 25,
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
    function validateForm() {
        let start = document.forms["emp-time-datewise"]["date_start"].value;
        let end = document.forms["emp-time-datewise"]["date_end"].value;
        if (!start) {
            alert("Start date must be filled out");
            return false;
        }
        if (!end) {
            alert("End date must be filled out");
            return false;
        }
        if (start > end) {
            alert("Please enter a valid date range");
            return false;
        }
    }
</script>

@stop
