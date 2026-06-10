<div class="modal-header">
    <h4 class="modal-title">CheckLists</h4>
</div>
<ul class="nav nav-tabs ">
    <li class="active"><a href="#preparer-tab" data-toggle="tab"><i class="fa fa-check-square"></i> For Preparer  </a></li>
    @if(getReviewerInTask($task->id)&&getReviewerRequiredInTask($task->id))
    <li ><a href="#reviewer-tab" data-toggle="tab"><i class="fa fa-check-square"></i> For Reviewer</a></li>
    @endif
</ul>
    {!! Form::model($task,['method' => 'PATCH','route' => ['acc-task.editchecklists',$task->id] ,'class' => 'task-form','id' => 'task-acc-checklist-add','data-refresh' => 'load-acc-task-checklists']) !!}
    <div class="tab-content">
        <div class="tab-pane animated active fadeInRight" id="preparer-tab">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>Checklists </th>
                        <th>Yes</th>
                        <th>No</th>
                        <th>N.A.</th>
                    </tr>
                </thead>
                <tbody> 
                    @php $disable_pre = 'disabled'; $readonly_pre = ['size' => '30x3', 'class' => 'form-control', 'placeholder' => 'Enter detail here',"data-show-counter" => 1, 'data-autoresize' => 1, 'readonly'=>'readonly']; @endphp
                    @if($task->TaskStatus->name == 'Under Process' && getUserChecklistsAccessInAccountTask($task->id, 'Under Process'))
                     
                        @php 
                            $disable_pre = '';
                            $readonly_pre = ['size' => '30x3', 'class' => 'form-control', 'placeholder' => 'Enter detail here',"data-show-counter" => 1, 'data-autoresize' => 1]; 
                        @endphp
                    @endif
                    
                    @foreach($taskchecklists as $checklist)
                        @if($checklist->stage_type == 1)
                        @php $yes = $no = $na = ''; @endphp
                        @if(array_key_exists($checklist->id, $taskchecklists_ans))
                            @if($taskchecklists_ans[$checklist->id] == 1)
                                @php  $yes = 'checked=checked'; @endphp
                            @endif
                            @if($taskchecklists_ans[$checklist->id] == 2)
                                @php  $no = 'checked=checked'; @endphp
                            @endif
                            @if($taskchecklists_ans[$checklist->id] == 3)
                                @php  $na = 'checked=checked'; @endphp
                            @endif
                        @endif
                            <tr>
                                <td>{!! toWord($checklist->title) !!}</td>
                                <th><input class="icheck" type="radio" {{ $yes }} {{ $disable_pre }} name="answer_1[{!!$checklist->id!!}]" value = '1'></th>
                                <th><input class="icheck" type="radio" {{ $no }} {{ $disable_pre }} name="answer_1[{!!$checklist->id!!}]" value = '2'></th>
                                <th><input class="icheck" type="radio" {{ $na }} {{ $disable_pre }} name="answer_1[{!!$checklist->id!!}]" value = '3'></th>
                            </tr>
                        @endif
                    @endforeach
                    <tr>
                        <td colspan="4"> 
                            <div class="form-group">
                                    {!! Form::label('extra_notes_preparer','Extra Notes',[])!!}
                                    {!! Form::textarea('extra_notes_preparer', ($preparer_notes) ? $preparer_notes : '',$readonly_pre)!!}
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @if(getReviewerInTask($task->id) && getReviewerRequiredInTask($task->id))
        <div class="tab-pane animated  fadeInRight" id="reviewer-tab">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>Checklists </th>
                        <th>Yes</th>
                        <th>No</th>
                        <th>N.A.</th>
                    </tr>
                </thead>
                <tbody>
                @php $disable_rev = 'disabled'; $readonly_rev = ['size' => '30x3', 'class' => 'form-control', 'placeholder' => 'Enter detail here',"data-show-counter" => 1, 'data-autoresize' => 1, 'readonly'=>'readonly']; @endphp
                    @if($task->TaskStatus->name == 'Under Review' && getUserChecklistsAccessInAccountTask($task->id, 'Under Review') )
                        @php $disable_rev = ''; 
                                $readonly_rev = ['size' => '30x3', 'class' => 'form-control', 'placeholder' => 'Enter detail here',"data-show-counter" => 1, 'data-autoresize' => 1]@endphp
                    @endif
                    @foreach($taskchecklists as $checklist)
                        @if($checklist->stage_type == 2)
                        @php $yes = $no = $na = ''; @endphp
                        @if(array_key_exists($checklist->id, $taskchecklists_ans))
                            @if($taskchecklists_ans[$checklist->id] == 1)
                                @php  $yes = 'checked=checked'; @endphp
                            @endif
                            @if($taskchecklists_ans[$checklist->id] == 2)
                                @php  $no = 'checked=checked'; @endphp
                            @endif
                           
                        @endif
                            <tr>
                                <td>{!! toWord($checklist->title) !!}</td>
                                <th><input class="icheck" type="radio" {{ $yes }} {{ $disable_rev }}  name="answer_2[{!!$checklist->id!!}]" value = '1'></th>
                                <th><input class="icheck" type="radio" {{ $no }} {{ $disable_rev }} name="answer_2[{!!$checklist->id!!}]" value = '2'></th>
                                <th><input class="icheck" type="radio" {{ $na }} {{ $disable_pre }} name="answer_1[{!!$checklist->id!!}]" value = '3'></th>
                            </tr>
                        @endif
                    @endforeach
                    <tr>
                        <td colspan="4"> 
                            <div class="form-group">
                                    {!! Form::label('extra_notes_reviewer','Extra Notes',[])!!} 
                                    {!! Form::textarea('extra_notes_reviewer', ($reviewer_notes) ? $reviewer_notes : '',$readonly_rev)!!}
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif
    </div>     
         
    <button type="submit" class="btn btn-primary pull-right" value="Save" >Save</button>
    {!! Form::close() !!}
    <div class="clear"></div>
    <style>.icheckbox_flat-blue.checked.disabled { background-position: -22px 0; }</style>
