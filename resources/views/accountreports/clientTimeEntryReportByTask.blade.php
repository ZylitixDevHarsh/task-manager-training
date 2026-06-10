@extends('layouts.app')
@section('content')

<div class="box-info full">

    <h2><strong> {!! trans('messages.client_time_entry_list') !!}</strong>
</div>   
<div class="box-info">
    <div>
        <form name="client-time-datewise" id="client-time-datewise" method="get" action="{{url('client-time-entry-report-by-task')}}" data-submit = "noAjax" onsubmit="return validateForm();">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                      <label for="to_date">{!! trans('messages.client') !!}</label>
                      {!! Form::select('client_id[]', $clients_select,$client_id,['class'=>'form-control show-tick','multiple' => 'multiple','title'=>trans('messages.select_one'), 'data-actions-box' => "true"])!!}
                    </div>
                </div>
                  
                <div class="col-md-6" >
                    <div class="form-group">
                        <label for="start_date_range">{{'Select Date'}}</label>
                        <div class="input-daterange input-group">
                            <input type="text" class="input-sm form-control" name="date_start" onchange="datesDifferentForm();" autocomplete="off" value="{{$startDate}}"   />
                            <span class="input-group-addon">to</span>
                            <input type="text" class="input-sm form-control" name="date_end" onchange="datesDifferentForm();" autocomplete="off" value="{{$endDate}}" />
                        </div>
                        
                    </div>
                    <p><small>*Data for the 31 days will be displayed below. For data beyond 31 days, please download the CSV file.</small></p>
                </div>
                <div class="col-md-2 form-group" style="margin: 21px 0 0 -15px;">
                    <input type="submit" value="Filter" class="btn-primary btn" />
                </div>
            </div>                        
        </form>
    </div>

</h2>
</div>
<div class="box-info full">
    <table  style="width: 100%;" id="client_data" class="table table-bordered" >
        <thead>
            <tr>
                <!--  8 column -->
                <th>Id</th>
                <th>Client Name</th> 
                <th>Employee Code</th>
                <th>Employee Name</th>
                <th>Sub Client Name</th>
                <th> Project Name</th>
                <th>Sub Project Name</th>
                <th>No. Of Transactions</th>
                <th>Submit Date</th>
                <th>Task Status</th>
                <th>Hour</th>
                <th>Actual Hour</th>
                <th>Billable/Nonbillable</th>
                <th>Memo</th> 
            </tr>
        </thead>
        
    @if(isset($tasksa))
        <tbody>
            @foreach($tasksa as $task)
                <tr>
                    <td>{{$task->task_id}}</td>
                    <td>{{$task->client_full_name}}</td>
                    <td>{{$task->employee_code}}</td>
                    <td style="font-weight:bold;">{{$task->employee_name}}</td>
                    <td>{{$task->sub_client_name}}</td>
                    <td>{{$task->task_title}}</td>
                    <td>{{$task->task_category}}</td>
                    <td>{{$task->no_transaction}}</td>
                    <td style="font-size: 14px; font-weight:bold;">{!! showDate($task->final_submit_date) !!}</td>
                    <td style="font-size: 14px; font-weight:bold;">{{$task->task_status}}</td>
                    <td style="font-size: 14px; font-weight:bold;">{{round($task->total_hour,2)}}</td>
                    <td style="font-size: 14px; font-weight:bold;">{{round($task->total_actual_hour,2)}}</td>
                    <td style="font-size: 14px; font-weight:bold;">{{$task->billing_status}}</td>
                    <td>{!! $task->memo !!}</td>
                </tr>
            @endforeach 
        </tbody>

        @else
             <tbody>
                    <tr>
                        <td colspan="10" style="font-size: 14px;font-weight:bold;">No Data Found</td>   
                        
                    </tr>
            </tbody
        @endif    
    </table>    
</div>    
<script src="http://code.jquery.com/jquery-2.1.3.min.js" data-semver="2.1.3" data-require="jquery@*"></script>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
 <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
 <script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>

<script>
       function validateForm() {
            let x = document.forms["client-time-datewise"]["date_start"].value;
            let y = document.forms["client-time-datewise"]["date_end"].value;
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

            }
            function datesDifferentForm() {
                let x = document.forms["client-time-datewise"]["date_start"].value;
                let y = document.forms["client-time-datewise"]["date_end"].value;
                var date1, date2;
            
                date1 = new Date(x);
                date2 = new Date(y);
                //calculate time difference
                var time_difference = date2.getTime() - date1.getTime();

                //calculate days difference by dividing total milliseconds in a day
                var days_difference = time_difference / (1000 * 60 * 60 * 24);

                if(days_difference>30){
                    $('#client-time-datewise').find('input[type="submit"]').prop('value', 'Download CSV'); 
                }else{
                    $('#client-time-datewise').find('input[type="submit"]').prop('value', 'Filter'); 
                }
            }    
        $(document).ready( function () {
                  $('#client_data ').DataTable({
                        "ordering":false,
                        "sScrollX": '100%',
                        "pageLength": 50,
                        //'responsive': true,
                        dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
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
</script>  

@endpush
@stop