@extends('layouts.app')
@section('content')

<div class="box-info">
    <strong> {!! 'Employee Support Task List' !!}</strong>
</div>   

<div class="box-info full">
    <table  style="width: 100%;" id="client_data" class="table table-bordered" >
        <thead>
            <tr>
                <th></th>
                <th>{{trans('messages.client')}}</th> 
                <th>{{trans('messages.sub').' '.trans('messages.client')}}</th>
                <th>{{ 'Charge' }}</th>
                <th>{{trans('messages.status')}}</th>
                <th>{{trans('messages.status_cycle')}}</th>
                <th>{{trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type')}}</th>
                <th>{{trans('messages.priority')}}</th>
                <th>{{trans('messages.receive').' '.trans('messages.date')}}</th>
                <th>{{trans('messages.due').' '.trans('messages.date')}}</th>
                <th>{{ trans('messages.complete').' '.trans('messages.date') }}</th>
                <th>{{trans('messages.preparer').' '.trans('messages.user')}}</th>
                <th>{{trans('messages.reviewer').' '.trans('messages.user')}}</th>
                <th>{{'Second '.trans('messages.reviewer').' '.trans('messages.user')}}</th>
                <th>{{trans('messages.year')}}</th>
                <th>{{'Description /Memo'}}</th>
            </tr>
        </thead>
        <tbody>
           @foreach($tasks as $task)
                @php
                $user_list_re = '';
                    $user_list = '';
                    $user_list_second_re='';
                    foreach($task->task->taxuser as $user){
                        $user_list .= $user->full_name;
                        
                    }	
                    foreach($task->task->user_review as $user){
                        if($user->pivot->type ==0)
                        {
                            $user_list_re .= $user->full_name;
                        }
                    }
                    foreach($task->task->user_review as $user){
                        if($user->pivot->type ==1)
                        {
                            $user_list_second_re .= $user->full_name;
                        }
                    }
            @endphp		
          <tr>
            <td>
            <a href="{{ url('/taxtask/'.$task->task->id) }}" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="{{ trans('messages.view') }}"></i></a>
            </td>
            <td>{{$task->task->TaskClient->full_name_with_company}}</td>
            <td>{{$task->task->TaskSubClient->name}}</td>
            <td><span class="label" style="background:{{$task->task->charge == 1    ?  '#8a8a8a' : '#383838'}}">{{$task->task->charge == 1 ?  'Single' : 'Multiple'}}</span></td>
            <td><span class="label" style="background:{{$task->task->TaskStatus->color}}">{{$task->task->TaskStatus->name }}</span></td>
             @if($task->task->status_cycle ==0)   
              <td><span class="label" style="background:#ddd" >{{'Normal'}}</span></td>
             @elseif($task->task->status_cycle ==1)   
              <td><span class="label" style="background:#8a8a8a" >{{'Update 1'}}</span></td>
             @elseif($task->task->status_cycle ==2)   
             <td><span class="label" style="background:#383838" >{{'Update 2'}}</span></td>
             @endif
            <td>{{$task->task->TaskCategory->name}}</td>
            <td>{{$task->task->TaskPriority->name}}</td>
            <td>{{showDate($task->task->receive_date) }}</td>
            <td>{{showDate($task->task->due_date) }}</td>
            <td>{{showDate($task->task->complete_date) }}</td>
            <td>{{$user_list}}</td>
            <td>{{$user_list_re}}</td>
            <td>{{$user_list_second_re}}</td>
            <td>{{$task->task->taskYear}}</td>
            <td>{{strip_tags($task->task->description)}}</td>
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