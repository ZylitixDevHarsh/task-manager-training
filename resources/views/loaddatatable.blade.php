
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! $manager_name.' - '.$status_value.' Tasks' !!}</h4>
</div>
<div class="modal-body">
        <div class="">
            <table id="loadtaxdata-task" data-table-title="{!! $manager_name.' - '.$status_value.' Tasks' !!}" class="table table-hover loadtaxdata-task-table1" name='loadtaxdata-task-table1' >
                <thead>
                    <tr>
                        @foreach($datatable_heads as $col_head)
                            @if($col_head == 'Option')
                                <th style="min-width:20px;">{!! $col_head !!}</th>
                            @else
                                <th>{{ $col_head }}</th>
                            @endif
                        @endforeach
                    </tr>
                </thead>
                @if(count($tasks))
                    @foreach($tasks as $task)
                    <tr>
                        <td>
                            <div class="btn-group btn-group-xs">
                              
                                <a href="/taxtask/{{$task->id}}" target="_blank" class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="{{trans('messages.view')}}"></i></a>
                            </div>
                        </td>
                        <td>{{$task->TaskClient->full_name_with_company}}</td>
                        <td>{{$task->TaskSubClient->name}}</td>
                        <td>
                            @if($task->charge=='1') <span class="label" style="background:#8a8a8a" >Single</span> @endif 
                            @if($task->charge=='2') <span class="label" style="background:#383838" >Multiple</span> @endif 
                        </td>
                        <td><span class="label" style="background:{{$task->TaskStatus['color']}}">{{$task->TaskStatus['name']}} </span></td>
                        
                        <td>{{$task->TaskCategory->name}}</td>
                        <td>{{$task->TaskPriority->name}}</td>
                        <td>{{showDate($task->receive_date)}}</td>
                        <td>{{showDate($task->due_date)}}</td>
                        <td>{!! isset($task->complete_date) ? showDate($task->complete_date) : ''; !!}</td>
                        <td> 
                            @foreach($task->taxuser as $user)
                                @if($user->pivot->type==0)
                                    {{ $user->full_name }} 
                                @endif 
                            @endforeach
                        </td>
                        <td> 
                            @foreach($task->user_review as $user)
                                {{ $user->full_name }} 
                            @endforeach
                        </td>
                        <td>{{$task->taskYear}}</td>
                        <td>
                            @foreach($spendrecord as $spend)
                                @if($spend->task_id == $task->id)
                                    {!! isset($spend->hours) ? round($spend->hours, 2) : 0 !!}
                                @endif
                            @endforeach
                        </td>
                        @if($status_value == 'Delayed')
                            @if($task->complete_date && $task->complete_date == NULL)
                                @php 
                                    $datetime1 = \Carbon\Carbon::parse($task->due_date);
                                    $datetime2 = \Carbon\Carbon::now();
                                    $dayCount = $datetime2->diffInDays($datetime1);
                                @endphp
                                <td>{{$dayCount}}</td>
                            @else
                                @php 
                                    $datetime1 = \Carbon\Carbon::parse($task->due_date);
                                    $datetime2 = \Carbon\Carbon::parse($task->complete_date);
                                    $dayCount = $datetime1->diffInDays($datetime2);
                                @endphp
                                <td>{{$dayCount}}</td>
                            @endif
                        @endif
                    </tr>
                    @endforeach
                @else
                    <tr><td colspan="13" style="text-align: center;">{{trans('messages.no_data_found')}}</td></tr>
                @endif
            </table>
        </div>
    <div class="clear"></div>
</div>