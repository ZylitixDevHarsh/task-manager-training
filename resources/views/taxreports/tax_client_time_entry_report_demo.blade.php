@extends('layouts.app')
@section('content')

<div class="box-info full">

    <h2><strong> {!! trans('messages.tax_client_time_entry_list') !!}</strong>
</div>   
<div class="box-info">
    <div>
        <form name="client-time-datewise" id="client-time-datewise" method="get" action="{{url('tax-client-time-entry-report-demo')}}" data-submit = "noAjax" onsubmit="return validateForm();">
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
                            <input type="text" class="input-sm form-control" name="date_start" autocomplete="off" value="{{$startDate}}"   />
                            <span class="input-group-addon">to</span>
                            <input type="text" class="input-sm form-control" name="date_end" autocomplete="off" value="{{$endDate}}" />
                        </div>
                      
                    </div>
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
                <th>Client Name</th> 
                <th>Employee Code</th>
                <th>Employee Name</th>
                <th>Sub Client Name</th>
                <th>Sub Project Name</th>
                <th>Submit Date</th>
                <th>Task Status</th>
                <th>Billable</th>
                <th>Hour</th>
                <th>Actual Hour</th>
                <th>Memo</th> 
            </tr>
        </thead>
        <tbody>
           
             @foreach ($rows as $row)
             <tr >
                <td colspan="11" style="font-size: 14px;font-weight:bold;">{{$row['client']}}</td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                <td style="display: none;"></td>
                
             </tr>
             @php $total_hours=0;@endphp
             @php $actual_hour=0;@endphp
                @foreach($tasksa as $task)
                     @if($row['client_id'] == $task['client_id'])
                        <tr>
                            <td>{{$row['client']}}</td>
                            <td>{{$task['employee_code']}}</td>
                            <td style="font-weight:bold;">{{$task['employee_name']}}</td>
                            <td>{{$task['sub_client_name']}}</td>
                           
                            <td>{{$task['task_category']}}</td>
                            <td style="font-size: 14px;font-weight:bold;">{{$task['final_submit_date']  }}</td>
                            <td style="font-size: 14px;font-weight:bold;">{{$task['task_status'] }}</td>
                            <td style="font-size: 14px;font-weight:bold;">{{$task['billed']}}</td>
                            <td style="font-size: 14px;font-weight:bold;">{{$task['hour']}}</td>
                            <td style="font-size: 14px;font-weight:bold;">{{$task['actual_hour']}}</td>
                            <td>{{$task['memo']}}</td>
                        </tr>
                        @php  $total_hours+=$task['hour'];@endphp 
                        @php  $actual_hour+=$task['hour'];@endphp 
                     @endif
                @endforeach 
                   <!-- Date wise total 
                   <tr >
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="text-align: right;" colspan="7">{{$task['final_submit_date'].' '}} Total</td>
                    <td></td>
                    <td></td>
                </tr>-->
                  <!-- Date wise total -->
             <!-- Client wise total -->
                 <tr >
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="display: none;"></td>
                    <td style="text-align: right;font-size: 14px;font-weight:bold;" colspan="8">{{$row['client'].' '}}  Total</td>
                    <td style="font-size: 14px;font-weight:bold;" colspan="1">{{$total_hours}}</td>
                    <td style="font-size: 14px;font-weight:bold;" colspan="1">{{$actual_hour}}</td>
                    <td ></td>
                 </tr>
             <!-- Client wise total -->
            @endforeach
           
        </tbody>
    </table>    
</div>    
<script src="http://code.jquery.com/jquery-2.1.3.min.js" data-semver="2.1.3" data-require="jquery@*"></script>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
 <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
 <script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>

<script>
   $(document).ready( function () {
                  //$('.table').DataTable();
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