
<div class="modal-header" style="padding-bottom:0">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
      <h4 class="modal-title" style="padding-bottom:15px">Client Name:- {!! $clients->full_name_with_company.' Tasks'!!}</h4>
      <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-2 col-xs-2" style="width:32.666667%">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-tasks fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ $received_task }}</h3>
                                <p>{{trans('messages.received')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-2 col-xs-2" style="width:32.666667%">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x success"></i>
                                  <i class="fa  fa-battery-full fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ $completed_task}}</h3>
                                <p>{{trans('messages.completed')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    
                    <div class="col-sm-2 col-xs-2" style="width:32.666667%">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-battery-half fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ $progress_task }}</h3>
                                <p>{{trans('messages.in_progress')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-2 col-xs-2" style="width:32.666667%">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-spinner fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{$hold_task }} </h3>
                                <p>{{trans('messages.on_hold')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-2 col-xs-2" style="width:32.666667%">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x danger"></i>
                                  <i class="fa fa-bullhorn fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3>{{ $delayed_task}}</h3>
                                <p>{{trans('messages.delayed')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>

                   <div class="col-sm-2 col-xs-2" style="width:32.666667%">
                        <div class="box-info" style="padding: 4px;">
                            <div class="icon-box">
                                <span class="fa-stack">
                             <i class="fa fa-circle fa-stack-2x danger"></i>
                                  <i class="fa fa-user fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <p>{{ $territory_head_name }} / {{ $clients->ClientProfile->Manager->full_name }}</p>
                                <p>Territory Head / Manager </p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div> 
                    
                </div>
            </div>
        </div>
</div>
<div class="modal-body">
        <div class="">
             <table id="loadclienttaskdata" data-table-title="{!! $clients[0].' Tasks' !!}" class="table table-hover loadclienttaskdata" name='loadclienttaskdata' >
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
                <tbody> 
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
                        
                    </tr>
                    @endforeach
                @else
                    <tr><td colspan="13" style="text-align: center;">{{trans('messages.no_data_found')}}</td></tr>
                @endif
                  
                </tbody>
            </table>
        </div>
    <div class="clear"></div>
</div>
