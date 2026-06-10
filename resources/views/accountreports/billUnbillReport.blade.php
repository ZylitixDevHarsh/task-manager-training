@extends('layouts.app')
@section('content')

<link rel="Stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.15/themes/base/jquery-ui.css" />
 
    <ul class="nav nav-tabs">  
        <li {!! ($tab=='monthwise' || $tab=='') ? 'class="active"' : ''; !!}><a href="#monthwise" class="btn btn-primary btn-lg" data-toggle="tab"><i class="fa fa-tasks"></i> Month Wise</a></li>
        <li {!! ($tab=='datewise') ? 'class="active"' : ''; !!}><a href="#datewise" class="btn btn-primary btn-lg" data-toggle="tab"><i class="fa fa-tasks"></i> Date Wise </a></li>
    </ul>

<p></p>
<div class="box-info full">
    <h2><strong> {!! trans('messages.bill_unbill_list') !!}</strong>
</div> 
<div class="tab-content"> 
        <!-- monthwise billable non-billable tab -->
        <div class="tab-pane animated  fadeInRight {!! ($tab=='monthwise' || $tab=='') ? ' active ' : ''; !!}" id="monthwise">
      
            <div class="box-info">
                        <div>
                            <form name="emp-time-datewise" id="emp-time-datewise" method="get" data-submit = "noAjax"  action="{{url('bill-unbill-report')}}" >
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                          <label for="location">{!! trans('messages.location') !!}</label>
                                          {!! Form::select('location_id[]', $locations_select,$selected_location,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
                                      </div>
                                  </div>
                                  <div class="col-md-3">
                                      <div class="form-group">
                                          <label for="departments">{!! trans('messages.department') !!}</label>
                                          {!! Form::select('departments[]', $departments,$selected_departments,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
                                      </div>
                                  </div>
                                    <div class="col-md-4" >
                                        <div class="form-group">
                                            <label for="start_date_range">Select Month</label>
                                            <div class="input-daterange2 input-group" id="datepicker">
                                                <input type="month" class="input-sm form-control" name="month_start" value="{{$month_start}}"/>
                                                <span class="input-group-addon">to</span>
                                                <input type="month" class="input-sm form-control" name="month_end" value="{{$month_end}}"/>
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
                                <div  style="height: 25px;width: 25px; background-color:rgb(90, 102, 134); color: #140f0f; margin:0 5px;"></div><div>Billable</div>
                            </div>  
                            <div class="col-md-2">            
                                <div  style="height: 25px;width: 25px; background-color:gray; color: #140f0f; margin:0 15px;"></div><div>Non-billable</div>
                            </div> 
                        </div> 
                </h2>
            </div>
            @if(count($all_Months)>0) 
            <div class="box-info full">
                    <table  style="width: 100%;" id="employee_data" class="table" >
                        <thead >
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                 <th></th>
                                <th></th>
                                @foreach($all_Months as $all_month)
                                    <th style="text-align: center;">{{$all_month}}</th>
                                    <th style="text-align: center;"> {{$all_month}}</th>
                                @endforeach
                                    <th style="text-align: center;">Total Billed</th>
                                    <th style="text-align: center;">Total Unbilled</th>    
                            </tr>
                        
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: center;">Employee Code</td>
                                <td style="text-align: center;">Employee Name</td> 
                                <td style="text-align: center;">Status</td>
                                <td style="text-align: center;">Joining Date</td>
                                <td style="text-align: center;">Department</td>
                                <td style="text-align: center;">Location</td>
                                <td></td>
                                @foreach($all_Months as $all_month)
                                <td style="text-align: center;">{{'Billable'}}</td>
                                <td style="text-align: center;">{{'Non-billable'}}</td>
                                @endforeach  
                                <td style="text-align: center;">Total Billable</td>
                                <td style="text-align: center;">Total Non-billable</td>
                            </tr>
                       
                            @foreach($user_datas as $user_data)  
                                @if($user_data['user_status'] !='banned' || $user_data['block_user_unbilled']>0 || $user_data['block_user_billed']>0)
                                    <tr style="text-align: center;">
                                        <td> <h5><b>{{$user_data['employee_code']}}</b></h5></td>
                                        <td> <h5><b>{{$user_data['emp_name']}}</b></h5></td>
                                         <td> {!! ($user_data['user_status']=='banned') ? 'Deactive' : 'Active'; !!}</td>
                                        <td style="text-align:center;">{{$user_data['join_date']}}</td>
                                         <td style="text-align:center;">{{$user_data['department']}}</td>
                                        <td style="text-align:center;">{{$user_data['location']}}</td>
                                        <th></th>
                                        @php $total_billed=0;$total_unbilled=0;@endphp
                                        @foreach($task_time as $task_tim)
                                            @if($user_data['user_id'] == $task_tim['user_id'])
                                                <td style="background: rgb(90, 102, 134);color: #ffff;">
                                                    @if($task_tim['billed']>0)
                                                        <a href=# style="background: rgb(90, 102, 134);color: #ffff;" class="clientClickBtn" data-href={{'/user-month-billed-data-fetch/'.'billed/'.$user_data['user_id'].'/'.$task_tim['all_Month']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['billed']}}</a>
                                                    @else
                                                        {{$task_tim['billed']}}
                                                    @endif
                                                    
                                                </td>                             
                                                <td style="background: gray;color: #ffff;">
                                                    @if($task_tim['unbilled']>0)
                                                    <a href=# style="background: gray;color: #ffff;" class="clientClickBtn" data-href={{'/user-month-billed-data-fetch/'.'unbilled/'.$user_data['user_id'].'/'.$task_tim['all_Month']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_tim['unbilled']}}</a>
                                                    @else
                                                        {{$task_tim['unbilled']}}
                                                    @endif    
                                                </td>
                                                @php  $total_billed+=$task_tim['billed'];@endphp 
                                                @php  $total_unbilled+=$task_tim['unbilled'];@endphp 
                                            @endif     
                                        @endforeach 
                                        <td><h5><b>
                                            @if($total_billed>0)
                                            <a href=# style="color: black;" class="clientClickBtn" data-href={{'/total-month-billed-data-fetch/'.'billed/'.$user_data['user_id'].'/'.$month_start.'/'.$month_end}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$total_billed}}</a>
                                            @else
                                                {{$total_billed}}
                                            @endif 
                                            </b></h5></td>
                                        <td><h5><b>
                                            @if($total_unbilled>0)
                                            <a href=# style="color: black;" class="clientClickBtn" data-href={{'/total-month-billed-data-fetch/'.'unbilled/'.$user_data['user_id'].'/'.$month_start.'/'.$month_end}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$total_unbilled}}</a>
                                            @else
                                                {{$total_unbilled}}
                                            @endif 
                                            </b></h5></td>                
                                    </tr>
                                @endif       
                            @endforeach
                            {{-- <tr style="text-align: center;font-size:15px;font-weight:bold">
                                <th>Total</th> 
                                <td></td>
                                    @php $total_month_billed=0;$total_month_unbilled=0;@endphp
                                    @foreach($total_months_times as $total_months_time)
                                        <td  style="text-align: center;">{{$total_months_time['billed']}}</td>
                                        <td style="text-align: center;">{{$total_months_time['unbilled']}}</td>
                                        @php  $total_month_billed+=$total_months_time['billed'];@endphp 
                                        @php  $total_month_unbilled+=$total_months_time['unbilled'];@endphp 
                                    @endforeach    
                                <td style="text-align: center;">{{$total_month_billed}}</td>
                                <td style="text-align: center;">{{$total_month_unbilled}}</td>
                            </tr> --}}
                        </tbody>
                    </table> 
            </div> 
           @endif 
        </div>  
        <!-- End monthwise billable non-billable tab -->  

        <!-- Datewise billable non-billable tab -->

            <div class="tab-pane animated  fadeInRight {!! ($tab=='datewise' ) ? ' active ' : ''; !!}" id="datewise">
            <div class="box-info">
                
                 
                    <div>
                        <form name="bill-unbill-datewise" id="bill-unbill-datewise" method="get" data-submit = "noAjax"  action="{{url('bill-unbill-report')}}" onsubmit="return validateForm();">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label for="location">{!! trans('messages.location') !!}</label>
                                      
                                      {!! Form::select('location_id[]', $locations_select,$selected_location,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
                                  </div>
                              </div>
                              <div class="col-md-3">
                                  <div class="form-group">
                                      <label for="departments">{!! trans('messages.department') !!}</label>
                                      {!! Form::select('departments[]', $departments,$selected_departments,['class'=>'form-control show-tick','title'=>trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
                                  </div>
                              </div>
                                <div class="col-md-4" >
                                    <div class="form-group">
                                      
                                        <label for="start_date_range">{{'Select Date'}}</label>
                                        <div class="input-daterange input-group">
                                            <input type="text" class="input-sm form-control" name="date_start" autocomplete="off"  value="{{$date_start}}" >
                                            <span class="input-group-addon">to</span>
                                            <input type="text" class="input-sm form-control" autocomplete="off" name="date_end" value="{{$date_end}}" >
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
                            <div  style="height: 25px;width: 25px; background-color:rgb(90, 102, 134); color: #140f0f; margin:0 5px;"></div><div>Billable</div>
                        </div>  
                        <div class="col-md-2">            
                            <div  style="height: 25px;width: 25px; background-color:gray; color: #140f0f; margin:0 15px;"></div><div>Non-billable</div>
                        </div> 

                    </div> 
                    </h2>
            </div>
            @if(count($all_dates)>0)   
                    <div class="box-info full">
                        <table style="width: 100%;" id="employee_data1" class="table" >
                            <thead >
                                <tr>
                                    <th></th> 
                                    <th ></th> 
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    @foreach($all_dates as $all_date)
                                        <th style="text-align: center;">{{date('d-m',strtotime($all_date))}}<p></p></th>
                                        <th style="text-align: center;"> {{date('d-m',strtotime($all_date))}}<p></p></th>
                                    @endforeach
                                        <th style="text-align: center;">Total Billed</th>
                                        <th style="text-align: center;">Total Unbilled</th>    
                                        <th style="text-align: center;">Total </th>    
                                </tr>
                          
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align: center;">Employee Code</td> 
                                    <td style="text-align: center;">Employee Name</td> 
                                    <td style="text-align: center;">Status</td>
                                    <td style="text-align: center;">Joining Date</td>
                                    <td style="text-align: center;">Department</td>
                                    <td style="text-align: center;">Location</td>
                                    <td></td>
                                    @foreach($all_dates as $all_date)
                                    <th style="text-align: center;">{{'Billable'}}</th>
                                    <th style="text-align: center;">{{'Non-Billable'}}</th>
                                    @endforeach  
                                    <th style="text-align: center;"></th>
                                    <th style="text-align: center;"></th>
                                    <th style="text-align: center;"></th>
                                </tr>
                                
                                @foreach($user_datas_date as $user_datas_dat)
                                @if($user_datas_dat['user_status'] !='banned' || $user_datas_dat['block_user_unbilled']>0 || $user_datas_dat['block_user_billed']>0)
                                <tr>
                                    
                                    <td> <h5><b>{{$user_datas_dat['employee_code']}}</b></h5></td>
                                    <td> <h5><b>{{$user_datas_dat['emp_name']}}</b></h5></td>
                                   
                                    <td> {!! ($user_datas_dat['user_status']=='banned') ? 'Deactive' : 'Active'; !!}</td>
                                    <td style="text-align:center;">{{$user_datas_dat['join_date']}}</td>
                                    <td style="text-align:center;">{{$user_datas_dat['department']}}</td>
                                    <td style="text-align:center;">{{$user_datas_dat['location']}}</td>
                                    <td></td>
                                     
                                    @php $total_billed_date=0;$total_unbilled_date=0; $total_time=0;@endphp
                                        @foreach($task_time_date as $task_time_dat)
                                      
                                            @if($user_datas_dat['user_id'] == $task_time_dat['user_id'])

                                                <td style="background: rgb(90, 102, 134);color: #ffff;text-align:center;">
                                                    @if($task_time_dat['billed']>0)
                                                    <a href=# style="background: rgb(90, 102, 134);color: #ffff;" class="clientClickBtn" data-href={{'/userbilleddatafetch/'.$user_datas_dat['user_id'].'/'.$task_time_dat['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">
                                                        {{$task_time_dat['billed']}}
                                                    </a>
                                                    @else
                                                    {{$task_time_dat['billed']}}
                                                    @endif
                                                </td>                             
                                                <td style="background: gray;color: #ffff;text-align:center;">
                                                    @if($task_time_dat['unbilled']>0)
                                                    <a href=# style="background: gray;color: #ffff;" class="clientClickBtn" data-href={{'/userUnbilleddatafetch/'.$user_datas_dat['user_id'].'/'.$task_time_dat['submit_date']}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$task_time_dat['unbilled']}}</a>
                                                    @else
                                                        {{$task_time_dat['unbilled']}}
                                                    @endif
                                                </td>
                                                @php  $total_billed_date+=$task_time_dat['billed'];@endphp 
                                                @php  $total_unbilled_date+=$task_time_dat['unbilled'];@endphp 
                                                  @php  $total_time+=$total_billed_date+$total_unbilled_date;@endphp 
                                            @endif     
                                        @endforeach   
                                        <td style="text-align:center;">
                                            @if($total_billed_date>0)
                                            <h5><b><a href=# style="color: black;" class="clientClickBtn" data-href={{'/total-date-billed-data-fetch/'.'billed/'.$user_datas_dat['user_id'].'/'.$date_start.'/'.$date_end}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$total_billed_date}}</a></b></h5>
                                            @else
                                                {{$total_billed_date}}
                                            @endif    
                                        </td>
                                        <td style="text-align:center;">
                                            @if($total_unbilled_date>0)
                                            <h5><b><a href=# style="color: black;" class="clientClickBtn" data-href={{'/total-date-billed-data-fetch/'.'unbilled/'.$user_datas_dat['user_id'].'/'.$date_start.'/'.$date_end}} data-toggle="modal" data-target="#myModal"><span style="text-transform:capitalize;">{{$total_unbilled_date}}</a></b></h5></td>       
                                            @else
                                                {{$total_unbilled_date}}
                                            @endif 
                                        <td>{{$total_time}}</td>    
                                            
                                </tr>
                                @endif
                               @endforeach 
                            </tbody>
                        </table> 
                    </div>
            @endif        
        </div> 
        <!-- End datewise billable non-billable tab --> 
 </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
        <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
        <script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
       
        <script>
          
            function validateForm() {
            let x = document.forms["bill-unbill-datewise"]["date_start"].value;
            let y = document.forms["bill-unbill-datewise"]["date_end"].value;
            var date1, date2;
        
            date1 = new Date(x);
            date2 = new Date(y);
             //calculate time difference
             var time_difference = date2.getTime() - date1.getTime();

            //calculate days difference by dividing total milliseconds in a day
            var days_difference = time_difference / (1000 * 60 * 60 * 24);

                    if (x == "") {
                        alert("Start Date Must Be Filled Out");
                        return false;
                    }
                    else if (y == "") {
                        alert("End Date Must Be Filled Out");
                        return false;
                    }
                    else if (days_difference >7) {
                        alert("Enter Date Between 7 Days");
                        return false;
                    }
            }
            $(document).ready( function () {
                  //$('.table').DataTable();
                  $('#employee_data').DataTable({
                        "ordering":false,
                        "sScrollX": '100%',
                        "pageLength": 50,
                        "fixedColumns": {
                            left: 1,
                            },
                        //'responsive': true,
                        dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
                            }
                        ],
                        columnDefs: [
                            {
                                targets:[6],
                                visible: false
                                
                            }
                        ],
                     
                    });
             });
      
    
             $(document).ready( function () {
                  //$('.table').DataTable();
                  $('#employee_data1').DataTable({
                        "ordering":false,
                        "pageLength": 50,
                        'responsive': true,
                        dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                title:     'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                title:     'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                title:      'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                title:     'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
                            }
                        ],
                        columnDefs: [
                            {
                                targets:[6],
                                visible: false
                                
                            }
                        ],
                    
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
    @push('push_scripts')
    <script type="text/javascript">
      $(function (){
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
  </script>    
  @endpush  
   
@stop