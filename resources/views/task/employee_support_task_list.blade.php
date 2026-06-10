@extends('layouts.app')
@section('content')

<div class="box-info">
    <strong> {!! 'Employee Support Task List' !!}</strong>
</div>   

<div class="box-info full">
    <table  style="width: 100%;" id="client_data" class="table table-bordered" >
        <thead>
            <tr>
               
                <th>{{trans('messages.option')}}</th> 
                <th>{{trans('messages.title')}}</th> 
                <th>{{trans('messages.client')}}</th> 
                <th>{{trans('messages.sub').' '.trans('messages.client')}}</th>
                <th>{{trans('messages.status')}}</th>
                <th>{{trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type')}}</th>
                <th>{{trans('messages.priority')}}</th>
                <th>{{trans('messages.period').' '.trans('messages.end').' '.trans('messages.date')}}</th>
                <th>{{trans('messages.receive').' '.trans('messages.date')}}</th>
                <th>{{trans('messages.due').' '.trans('messages.date')}}</th>
                <th>{{ trans('messages.complete').' '.trans('messages.date') }}</th>
                <th>{{ trans('messages.user')}}</th>
               
            </tr>
        </thead>
        <tbody>
           
           @foreach($tasks as $task)
                @php 
                $user_list_2 = '';
                foreach($task->task->user as $user){
                    $user_list_2 .= $user->full_name;
                }
                $user_list =$user_list_2;
               
                @endphp
            <tr>
                
                <td><div class="btn-group btn-group-xs"><a href="/task/{{ $task->task->id }}" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="{{ trans('messages.view') }}"></i></a></div></td>
                <td>{{ $task->task->title }}</td>
                <td>{{ $task->task->TaskClient->full_name_with_company }}</td>
                <td>{{ $task->task->TaskSubClient->name }}</td>
                <td><span class="label" style="background:{{ $task->task->TaskStatus->color }}">{{ $task->task->TaskStatus->name }}</span></td>
                <td>{{ $task->task->TaskCategory->name }}</td>
                <td><span class="label" style="background:{{ $task->task->TaskPriority->color }}">{{ $task->task->TaskPriority->name }}</span></td>
                <td>{{ showDate($task->task->period_end_date) }}</td>
                <td>{{ showDate($task->task->receive_date) }}</td>
                <td>{{ showDate($task->task->due_date) }}</td>
                <td>{{ showDate($task->task->complete_date) }}</td>
                <td><li>{{  $user_list  }}</td>

            </tr>
           @endforeach  
        </tbody>
    </table>    
</div>    
<script src="http://code.jquery.com/jquery-2.1.3.min.js" data-semver="2.1.3" data-require="jquery@*"></script>

<script src="//cdn.datatables.net/1.10.5/js/jquery.dataTables.min.js"></script>

<script>
   $(document).ready( function () {
                  //$('.table').DataTable();
                  $('#client_data ').DataTable({
                        "ordering":false,
                        "sScrollX": '100%',
                        "pageLength": 10,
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

@stop