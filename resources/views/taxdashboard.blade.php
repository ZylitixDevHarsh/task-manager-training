@extends('layouts.app')

@section('content')
<div class="container">

        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-4 col-xs-2">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-tasks fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ array_sum($tasks['task_category_received']) }}</h3>
                                <p>{{trans('messages.received')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-xs-2">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x success"></i>
                                  <i class="fa  fa-battery-full fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ array_sum($tasks['task_category_completed_task']) }}</h3>
                                <p>{{trans('messages.completed')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    
                    <div class="col-sm-4 col-xs-2">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-battery-half fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ array_sum($tasks['task_category_progress_task']) }}</h3>
                                <p>{{trans('messages.in_progress')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>

                    
                </div>
            </div>

            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-4 col-xs-2">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-spinner fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ array_sum($tasks['task_category_hold_task']) }} </h3>
                                <p>{{trans('messages.on_hold')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-xs-2">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x danger"></i>
                                  <i class="fa fa-bullhorn fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ $tasks['delayed_task'] }}</h3>
                                <p>{{trans('messages.delayed')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                        <div class="col-sm-4 col-xs-2">
                            <div class="box-info">
                                <div> 
                                    <form name="super-dashboard-month" id="super-dashboard-month" method="get" data-submit = "noAjax"  action="{{url('superdashboard')}}" >
                                    <label for="start_date_range">{{trans('messages.select').' '.trans('messages.date')}}</label>
                                    <div class="input-daterange input-group">
                                        <input type="text" class="input-sm form-control" name="start_date" autocomplete='off' value={{$input_start}} />
                                        <span class="input-group-addon">to</span>
                                        <input type="text" class="input-sm form-control" name="end_date" autocomplete='off' value={{$input_end}} />
                                        </div>
                                    <button style="margin-top: 10px; margin-left: 207px;" type="submit" class="btn btn-primary" >Submit</button>
                                    </form>
                                </div>
                                <div class="clear"></div>
                            </div>
                        </div>  
                </div>
            </div>   
        </div>
        <div class="row">    
            <div class="col-md-8">
                <div class="box-info">
                    <h2><strong>Manager wise</strong> Status</h2>
                    <canvas id="statusCanvas"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box-info">
                    <h2><strong>Manager wise</strong> Delayed Status</h2>
                    <canvas id="delayedStatus"></canvas>
                </div>
            </div>
        </div>
        <div class="row">    
            <div class="col-md-3">
                <div class="box-info">
                    <a data-toggle="collapse" href="#collapseTotal"> 
                        <h2><strong>Total</strong> Received <i class="fa fa-sort-desc"></i></h2> 
                    </a>
                    <div id="collapseTotal" class="panel-collapse collapse">
                        <canvas id="total_received"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="box-info">
                    <a data-toggle="collapse" href="#collapseComplete"> 
                        <h2><strong>Complete</strong> Status <i class="fa fa-sort-desc"></i></h2>
                    </a>
                    <div id="collapseComplete" class="panel-collapse collapse">
                        <canvas id="total_complete"></canvas>
                    </div>
                </div>    
            </div>
            <div class="col-md-3">
                <div class="box-info">
                    <a data-toggle="collapse" href="#collapseProgress">
                        <h2><strong>In Progress</strong> Status <i class="fa fa-sort-desc"></i></h2>
                    </a>
                    <div id="collapseProgress" class="panel-collapse collapse">
                        <canvas id="total_progress"></canvas>
                    </div>
                </div>   
            </div>
            <div class="col-md-3">
                <div class="box-info">
                    <a data-toggle="collapse" href="#collapseHold">
                        <h2><strong>On Hold</strong> Status <i class="fa fa-sort-desc"></i></h2>
                    </a>    
                    <div id="collapseHold" class="panel-collapse collapse">
                        <canvas id="total_hold"></canvas>
                    </div>    
                </div> 
            </div>
        </div>

        <!--<div class="row">    
            <div class="col-md-6">
                <div class="box-info">
                        <table data-sortable class="table table-bordered table-hover table-striped" id="task-hours-table" data-source="/dashboard/fetch" data-extra="&type=hours">
                            <thead>
                                <tr>
                                    <th>{!! trans('messages.user') !!}</th>
                                    <th style=width:100px>{!! trans('messages.preparer') !!} Hrs</th>
                                    <th style=width:100px>Prepare Total Tax Returns</th>
                                    <th style=width:100px>{!! trans('messages.reviewer') !!} Hrs</th>
                                    <th style=width:100px>Review Total Tax Returns</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                </div>
            </div>
             <div class="col-md-6">
                <div class="box-info">
                        <table data-sortable class="table table-bordered table-hover table-striped" id="client-task-hours-table" data-source="/dashboard/clientfetch" data-extra="&type=hours">
                            <thead>
                                <tr>
                                    <th>{!! trans('messages.clients') !!}</th>
                                    <th style=width:100px>{!! trans('messages.preparer') !!} Hrs</th>
                                    <th style=width:100px>Prepare Total Tax Returns</th>
                                    <th style=width:100px>{!! trans('messages.reviewer') !!} Hrs</th>
                                    <th style=width:100px>Review Total Tax Returns</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                </div>
            </div>--> 
        <div class="row">    
            <div class="col-md-6">
                <div class="box-info">
                        <table data-sortable class="table table-bordered table-hover table-striped" id="client-task-table" data-source="/dashboard/taskfetch" data-extra="&type=hours">
                            <thead>
                                <tr>
                                    <th style=width:100px>Task Id</th>
                                   
                                    <th style=width:100px>Firm Name</th>
                                    <th style=width:100px>Status</th>
                                    <th style=width:100px>Manager</th>
                                    <th style=width:100px>POC</th>
                                    <th style=width:100px>Subclient</th>
                                    <th style=width:100px>{{'Hours (W/ Supporter)'}}</th>
                                    <th style=width:100px>{{'Hours (W/O Supporter)'}}</th>
                                    <th style=width:100px>Charge</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                 </div>
            </div>

            <div class="col-md-6">
                <div class="box-info">
                        <table data-sortable class="table table-bordered table-hover table-striped" id="task-tat-table" data-source="/dashboard/tatfetch" data-extra="&type=hours">
                            <thead>
                                <tr>
                                    <th style=width:100px>Task Id</th>
                                    <th style=width:100px>Status Cycle</th>
                                    <th style=width:100px>Firm Name</th>
                                    <th style=width:100px>Manager</th>
                                    <th style=width:100px>POC</th>
                                    <th style=width:100px>Subclient</th>
                                    <th style=width:100px>Due Date</th>
                                    <th style=width:100px>TAT</th>
                                    <th style=width:100px>TAT 1</th>
                                    <th style=width:100px>TAT 2</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                 </div>
            </div> 
        </div>
             
        <div class="row">
            <div class="col-md-6">
                <div class="box-info">
                        <table data-sortable class="table table-bordered table-hover table-striped" id="on-hold-task-tat-table" data-source="/dashboard/onholdfetch" data-extra="&type=hours">
                            <thead>
                                <tr>
                                    <th style=width:100px>Task Id</th>
                                    <th style=width:100px>Firm Name</th>
                                    <th style=width:100px>Manager</th>
                                    <th style=width:100px>POC</th>
                                    <th style=width:100px>Subclient</th>
                                    <th style=width:100px>Due Date</th>
                                    <th style=width:100px>Days</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                 </div>
            </div>      
            <div class="col-md-4">
                <div class="box-info">
                    <table class="table table-responsive table-bordered">
                        <tr>
                            <th></th>
                            <th>Total Time Hours</th>
                            <th>Total Tax Return</th>
                            <th>Average</th>
                        </tr>
                        <tr>
                            <th>{!! trans('messages.preparer') !!} </th>
                            <td>{!! ($preparationTotalEntries) ? decimal_to_time($preparationTotalEntries->sum): '0'; !!} </td>
                            <td>{!! ($preparationTotalEntries) ? $preparationTotalEntries->total: '0'; !!}</td>
                            <td>{!! ($preparationTotalEntries) ? round($preparationTotalEntries->sum/$preparationTotalEntries->total, 2) : '0'; !!} </td>
                        </tr>
                        <tr>
                            <th>{!! trans('messages.reviewer') !!} </th>
                            <td>{!! ($reviewTotalEntries) ? decimal_to_time($reviewTotalEntries->sum) : '0'; !!} </td>
                            <td>{!! ($reviewTotalEntries) ? $reviewTotalEntries->total : '0'; !!}</td>
                            <td>{!! ($reviewTotalEntries) ? round($reviewTotalEntries->sum/$reviewTotalEntries->total, 2)  : '0';  !!} </td>
                        </tr>
                        <tr>
                            <th>Total </th>
                            <td>{!! ($reviewTotalEntries && $preparationTotalEntries) ? decimal_to_time($preparationTotalEntries->sum+$reviewTotalEntries->sum) : '0'; !!} </td>
                            <td>{!! ($reviewTotalEntries && $preparationTotalEntries) ? $preparationTotalEntries->total + $reviewTotalEntries->total : '0'; !!}</td>
                            <td>@php
                                    if($reviewTotalEntries && $preparationTotalEntries){
                                        $sum = $preparationTotalEntries->sum + $reviewTotalEntries->sum;
                                        $total = $preparationTotalEntries->total + $reviewTotalEntries->total;
                                        echo round($sum/$total, 2); 
                                    }else{
                                        echo '0'; 
                                    }
                                @endphp </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>           
        <input type="hidden" name="monthstart" id="monthstart" value='{{ $month_start }}'>
        <input type="hidden" name="monthend" id="monthend" value='{{ $month_end }}'>
        <a href="#" data-href="/loaddata/name/value" style="display: none;" id="loaddatabutton" data-toggle="modal" data-target="#myModal"></a>
</div>
@endsection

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
        const ctx = document.getElementById('statusCanvas');
         var month_start= $("input[name=monthstart]").val();
        var month_end= $("input[name=monthend]").val();
        new Chart(ctx, {
            type: 'bar',
            data: {
                    labels: <?php echo json_encode($manager_list); ?>,
                    datasets: [{
                        label: "Completed",
                        type: "bar",
                        stack: "Completed",
                        backgroundColor: "#96d6a3",
                        data: <?php echo json_encode($completed_task); ?>,
                    }, {
                        label: "In Progress",
                        type: "bar",
                        stack: "In Progress",
                        backgroundColor: "#6aacd9",
                        data: <?php echo json_encode($progress_task); ?>,
                    }, {
                        label: "On Hold",
                        type: "bar",
                        stack: "On Hold",
                        backgroundColor: "#d98c84",      
                        data: <?php echo json_encode($hold_task); ?>,
                    }]
            },
            plugins: [ChartDataLabels],
            options: {
                scales: {
                    xAxes: [{
                        //stacked: true,
                        stacked: true,
                        ticks: {
                        beginAtZero: true,
                        maxRotation: 0,
                        minRotation: 0
                        }
                    }],
                    yAxes: [{
                        stacked: true,
                    }]
                },
                onClick: (e) => {
                    var points = e.chart.getElementsAtEventForMode(e, 'nearest', { intersect: true }, true)
                    if (points.length) {
                        const firstPoint = points[0];
                        var label = e.chart.data.labels[firstPoint.index];
                        var value = e.chart.data.datasets[firstPoint.datasetIndex];
                    }
                    if($('.loadtaxdata-task-table1').length > 0){
                        $('#loadtaxdata-task_wrapper').parent().parent().parent().html('');
                    }
                    if($('.loadclienttaskdata').length > 0){
                        $('#loadclienttaskdata_wrapper').parent().parent().parent().html('');
                    }
                   var url = 'loaddata/'+label+'/'+value.label+'/'+month_start+'/'+month_end;
                    $('#loaddatabutton').attr('data-href', url);
                    $('a#loaddatabutton')[0].click();
                    
                    var isd=0;
                    setInterval(function(){ 
                        if($('.loadtaxdata-task-table1').length > 0  && isd==0){
                            
                            $('.loadtaxdata-task-table1').DataTable({
                                dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                                ordering: 0,
                                autoWidth: !0,
                                scrollX: true,
                                pageLength: 5,
                                lengthMenu: [5, 10, 20, 50, 100, 200, 500],
                                buttons: [{
                                    extend: "print",
                                    text: '<i class="fa fa-print"></i>',
                                    title: $(".loadtaxdata-task-table1").attr("data-table-title"),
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
                                    title: $(".loadtaxdata-task-table1").attr("data-table-title"),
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
                            isd++;
                        }
                    }, 1000);
                }

            }
        });
        var chrt = document.getElementById("delayedStatus");
        var chartId = new Chart(chrt, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($manager_list); ?>,
                datasets: [{
                    label: "task",
                    data: <?php echo json_encode($delayed_task); ?>,
                    backgroundColor: ['yellow', 'aqua', 'lightgreen', 'lightblue'],
                }],
            },
            plugins: [ChartDataLabels],
            options: {
                responsive: true,
                onClick: (e) => {
                    var points = e.chart.getElementsAtEventForMode(e, 'nearest', { intersect: true }, true)
                    if (points.length) {
                        const firstPoint = points[0];
                        var label = e.chart.data.labels[firstPoint.index];
                        //var value = e.chart.data.datasets[firstPoint.datasetIndex];
                    }
                    if($('.loadtaxdata-task-table1').length > 0){
                        $('#loadtaxdata-task_wrapper').parent().parent().parent().html('');
                    }
                    if($('.loadclienttaskdata').length > 0){
                        $('#loadclienttaskdata_wrapper').parent().parent().parent().html('');
                    }
                     var url = 'loaddata/'+label+'/Delayed'+'/'+month_start+'/'+month_end;
                    $('#loaddatabutton').attr('data-href', url);
                    $('a#loaddatabutton')[0].click();
                    var isd=0;
                    setInterval(function(){ 
                        if($('.loadtaxdata-task-table1').length > 0  && isd==0){
                            $('.loadtaxdata-task-table1').DataTable({
                                dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                                ordering: 0,
                                autoWidth: !0,
                                scrollX: true,
                                pageLength: 5,
                                lengthMenu: [5, 10, 20, 50, 100, 200, 500],
                                buttons: [{
                                    extend: "print",
                                    text: '<i class="fa fa-print"></i>',
                                    title: $(".loadtaxdata-task-table1").attr("data-table-title"),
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
                                    title: $(".loadtaxdata-task-table1").attr("data-table-title"),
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
                            isd++;
                        }
                    }, 1000);
                    
                }
            },
        });

      
        var total_received = document.getElementById("total_received");
      
        total_received.height = 1500;

        var MeSeData = {
            labels: <?php echo json_encode($task_category); ?>,
            datasets: [
                {
                    label: "Total Received",
                    data: <?php echo json_encode($tasks['task_category_received']); ?> ,
                    backgroundColor: "#dddddd" ,
                    hoverBackgroundColor: "#f2f2f2"
                }]
                
        };
        var total_received_chrt = new Chart(total_received, {
            type: 'bar',
            data: MeSeData,
            plugins: [ChartDataLabels],
            options: {
                indexAxis: 'y',
                
                // Elements options apply to all of the options unless overridden in a dataset
                // In this case, we are setting the border of each horizontal bar to be 2px wide
                elements: {
                    bar: {
                        borderWidth: 0,
                    }
                },
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            },
        });

        var total_complete = document.getElementById("total_complete");
        total_complete.height = 1500;

        var MeSeData = {
            labels: <?php echo json_encode($task_category); ?>,
            datasets: [
                {
                    label: "Total Completed",
                    data: <?php echo json_encode($tasks['task_category_completed_task']); ?> ,
                    backgroundColor: "#dddddd" ,
                    hoverBackgroundColor: "#f2f2f2"
                }]
        };
        var total_complete_chrt = new Chart(total_complete, {
            type: 'bar',
            data: MeSeData,
            plugins: [ChartDataLabels],
            options: {
                indexAxis: 'y',
                
                // Elements options apply to all of the options unless overridden in a dataset
                // In this case, we are setting the border of each horizontal bar to be 2px wide
                elements: {
                    bar: {
                        borderWidth: 0,
                    }
                },
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            },
        });


        var total_progress = document.getElementById("total_progress");
        total_progress.height = 1500;

        var MeSeData = {
            labels: <?php echo json_encode($task_category); ?>,
            datasets: [
                {
                    label: "Total In Progress",
                    data: <?php echo json_encode($tasks['task_category_progress_task']); ?> ,
                    backgroundColor: "#dddddd" ,
                    hoverBackgroundColor: "#f2f2f2"
                }]
        };
        var total_progress_chrt = new Chart(total_progress, {
            type: 'bar',
            data: MeSeData,
            plugins: [ChartDataLabels],
            options: {
                indexAxis: 'y',
                
                // Elements options apply to all of the options unless overridden in a dataset
                // In this case, we are setting the border of each horizontal bar to be 2px wide
                elements: {
                    bar: {
                        borderWidth: 0,
                    }
                },
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            },
        });

        var total_hold = document.getElementById("total_hold");
        total_hold.height = 1500;

        var MeSeData = {
            labels: <?php echo json_encode($task_category); ?>,
            datasets: [
                {
                    label: "Total Hold",
                    data: <?php echo json_encode($tasks['task_category_hold_task']); ?> ,
                    backgroundColor: "#dddddd" ,
                    hoverBackgroundColor: "#f2f2f2"
                }]
        };
        var total_hold_chrt = new Chart(total_hold, {
            type: 'bar',
            data: MeSeData,
            plugins: [ChartDataLabels],
            options: {
                indexAxis: 'y',
                
                // Elements options apply to all of the options unless overridden in a dataset
                // In this case, we are setting the border of each horizontal bar to be 2px wide
                elements: {
                    bar: {
                        borderWidth: 0,
                    }
                },
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            },
        });
        $(document).ready(function () {
                var month_start= $("input[name=monthstart]").val();
                var month_end= $("input[name=monthend]").val();
                var mainurl =  "/dashboard/fetch"+"/"+month_start+"/"+month_end;
                $('#task-hours-table').DataTable({
                    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                    buttons: [{
                        extend: "print",
                        text: '<i class="fa fa-print"></i>',
                        title: $("#task-hours-table").attr("data-table-title"),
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
                        title: $("#task-hours-table").attr("data-table-title"),
                        exportOptions: {
                            columns: ":visible"
                        }
                    }, {
                        extend: "copy",
                        text: '<i class="fa fa-files-o"></i>',
                        exportOptions: {
                            columns: ":visible"
                        }
                    }, {
                        extend: "colvis",
                        text: '<i class="fa fa-columns"></i>'
                    }],
                    "ajax":{
                        url :mainurl, // json
                        type: "post",  
                        error: function(t){  
                            console.log(t);
                        }
                        
                    },
                    ordering: !0,
                    autoWidth: !0,
                }), $("#task-hours-table").on("xhr.dt", function(t, a, r) {
                    if (r.foot) {
                        var i = $("#task-hours-table").find("tfoot");
                        i.length || (i = $("<tfoot>").appendTo("#task-hours-table")), i.html(r.foot)
                    }
                })
                
        });
         $(document).ready(function () {
                 var month_start= $("input[name=monthstart]").val();
                 var month_end= $("input[name=monthend]").val();
                 var mainurl =  "/dashboard/clientfetch"+"/"+month_start+"/"+month_end;
                $('#client-task-hours-table').DataTable({
                    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                    buttons: [{
                        extend: "print",
                        text: '<i class="fa fa-print"></i>',
                        title: $("#client-task-hours-table").attr("data-table-title"),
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
                        title: $("#client-task-hours-table").attr("data-table-title"),
                        exportOptions: {
                            columns: ":visible"
                        }
                    }, {
                        extend: "copy",
                        text: '<i class="fa fa-files-o"></i>',
                        exportOptions: {
                            columns: ":visible"
                        }
                    }, {
                        extend: "colvis",
                        text: '<i class="fa fa-columns"></i>'
                    }],
                    "ajax":{
                        url :mainurl, // json
                        type: "post",  
                        error: function(t){  
                            console.log(t);
                        }
                        
                    },
                    ordering: !0,
                    autoWidth: !0,
                }), $("#client-task-hours-table").on("xhr.dt", function(t, a, r) {
                    if (r.foot) {
                        var i = $("#client-task-hours-table").find("tfoot");
                        i.length || (i = $("<tfoot>").appendTo("#client-task-hours-table")), i.html(r.foot)
                    }
                })
                  var isds=0;
                    $('#myModal').on('hidden.bs.modal', function (e) {
                        if($('.loadtaxdata-task-table1').length > 0){
                            $('#loadtaxdata-task_wrapper').parent().parent().parent().html('');
                        }
                        if($('.loadclienttaskdata').length > 0){
                            $('#loadclienttaskdata_wrapper').parent().parent().parent().html('');
                        }
                    });
                    $('#myModal').on('shown.bs.modal', function (e) {
                        var isds=0;
                        if($('.loadtaxdata-task-table1').length > 0){
                            $('#loadtaxdata-task_wrapper').parent().parent().parent().html('');
                        }
                        if($('.loadclienttaskdata').length > 0){
                            $('#loadclienttaskdata_wrapper').parent().parent().parent().html('');
                        }
                        setInterval(function(){ 
                            if($('.loadclienttaskdata').length > 0  && isds==0){
                                $('.loadclienttaskdata').DataTable({
                                    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                                    ordering: 0,
                                    autoWidth: !0,
                                    scrollX: true,
                                    pageLength: 5,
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


                    $(document).ready(function () {
                            var month_start = $("input[name=monthstart]").val();
                            var month_end = $("input[name=monthend]").val();

                            // Validate month_start and month_end before constructing the URL
                            if (!month_start || !month_end) {
                                console.error("Error: Missing month start or month end values.");
                                return; // Stop execution if values are missing
                            }

                            var mainurl = "/dashboard/taskfetch/" + month_start + "/" + month_end;

                            $('#client-task-table').DataTable({
                                dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-8 pull-right margin-right-10'p>>",
                                ordering: 0,
                                autoWidth: !0,
                                scrollX: true,
                                buttons: [
                                    {
                                        extend: "print",
                                        text: '<i class="fa fa-print"></i>',
                                        title: $("#client-task-table").attr("data-table-title"),
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "excel",
                                        text: '<i class="fa fa-file-excel-o"></i>',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "pdf",
                                        text: '<i class="fa fa-file-pdf-o"></i>',
                                        title: $("#client-task-table").attr("data-table-title"),
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "copy",
                                        text: '<i class="fa fa-files-o"></i>',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "colvis",
                                        text: '<i class="fa fa-columns"></i>'
                                    }
                                ],
                                ajax: {
                                    url: mainurl,
                                    type: "POST",
                                    error: function(xhr, status, error) {
                                        console.error("AJAX Error:", error);
                                        alert("Failed to load data. Please try again.");
                                    }
                                },
                                ordering: true,
                                autoWidth: true
                            });

                            // Handle DataTable response
                            $("#client-task-table").on("xhr.dt", function (e, settings, json) {
                                if (json && json.foot) {
                                    var tfoot = $("#client-task-table").find("tfoot");
                                    if (!tfoot.length) {
                                        tfoot = $("<tfoot>").appendTo("#client-task-table");
                                    }
                                    tfoot.html(json.foot);
                                }
                            });
                        });

                        //tat table

                        $(document).ready(function () {
                            var month_start = $("input[name=monthstart]").val();
                            var month_end = $("input[name=monthend]").val();

                            // Validate month_start and month_end before constructing the URL
                            if (!month_start || !month_end) {
                                console.error("Error: Missing month start or month end values.");
                                return; // Stop execution if values are missing
                            }

                            var mainurl = "/dashboard/tatfetch/" + month_start + "/" + month_end;

                            $('#task-tat-table').DataTable({
                                dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-8 pull-right margin-right-10'p>>",
                                ordering: 0,
                                autoWidth: !0,
                                scrollX: true,
                                buttons: [
                                    {
                                        extend: "print",
                                        text: '<i class="fa fa-print"></i>',
                                        title: 'tat_sheet',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "excel",
                                        text: '<i class="fa fa-file-excel-o"></i>',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "pdf",
                                        text: '<i class="fa fa-file-pdf-o"></i>',
                                        title: 'tat_sheet',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "copy",
                                        text: '<i class="fa fa-files-o"></i>',
                                        title: 'tat_sheet',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "colvis",
                                        title: 'tat_sheet',
                                        text: '<i class="fa fa-columns"></i>'
                                    }
                                ],
                                ajax: {
                                    url: mainurl,
                                    type: "POST",
                                    error: function(xhr, status, error) {
                                        console.error("AJAX Error:", error);
                                        alert("Failed to load data. Please try again.");
                                    }
                                },
                                ordering: true,
                                autoWidth: true
                            });

                            // Handle DataTable response
                            $("#task-tat-table").on("xhr.dt", function (e, settings, json) {
                                if (json && json.foot) {
                                    var tfoot = $("#task-tat-table").find("tfoot");
                                    if (!tfoot.length) {
                                        tfoot = $("<tfoot>").appendTo("#task-tat-table");
                                    }
                                    tfoot.html(json.foot);
                                }
                            });
                        });

                        // onhold task

                        $(document).ready(function () {
                            var month_start = $("input[name=monthstart]").val();
                            var month_end = $("input[name=monthend]").val();

                            // Validate month_start and month_end before constructing the URL
                            if (!month_start || !month_end) {
                                console.error("Error: Missing month start or month end values.");
                                return; // Stop execution if values are missing
                            }

                            var mainurl = "/dashboard/onholdfetch/" + month_start + "/" + month_end;

                            $('#on-hold-task-tat-table').DataTable({
                                dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-8 pull-right margin-right-10'p>>",
                                ordering: 0,
                                autoWidth: !0,
                                scrollX: true,
                                buttons: [
                                    {
                                        extend: "print",
                                        text: '<i class="fa fa-print"></i>',
                                        title: 'tat_sheet',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "excel",
                                        text: '<i class="fa fa-file-excel-o"></i>',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "pdf",
                                        text: '<i class="fa fa-file-pdf-o"></i>',
                                        title: 'tat_sheet',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "copy",
                                        text: '<i class="fa fa-files-o"></i>',
                                        title: 'tat_sheet',
                                        exportOptions: { columns: ":visible" }
                                    },
                                    {
                                        extend: "colvis",
                                        title: 'tat_sheet',
                                        text: '<i class="fa fa-columns"></i>'
                                    }
                                ],
                                ajax: {
                                    url: mainurl,
                                    type: "POST",
                                    error: function(xhr, status, error) {
                                        console.error("AJAX Error:", error);
                                        alert("Failed to load data. Please try again.");
                                    }
                                },
                                ordering: true,
                                autoWidth: true
                            });

                            // Handle DataTable response
                            $("#on-hold-task-tat-table").on("xhr.dt", function (e, settings, json) {
                                if (json && json.foot) {
                                    var tfoot = $("#on-hold-task-tat-table").find("tfoot");
                                    if (!tfoot.length) {
                                        tfoot = $("<tfoot>").appendTo("#on-hold-task-tat-table");
                                    }
                                    tfoot.html(json.foot);
                                }
                            });
                        });
        });
    </script>

@endpush