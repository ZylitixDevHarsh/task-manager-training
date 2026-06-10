
<div class="modal-header" style="padding-bottom:0">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
      <h4 class="modal-title" style="padding-bottom:15px">User Time Entry</h4>
    
</div>
<div class="modal-body">
        <div class="">
             <table id="loadclienttaskdata" data-table-title="{!! ' Tasks' !!}" class="table table-hover loadclienttaskdata" name='loadclienttaskdata' >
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
                 @if(count($task_datas))
                
        		@foreach($task_datas as $t)
        			<tr>
        			    <td>{!!  $t['action'] !!} </td>
        				<td>{!!  $t['title'] !!} </td>
        				<td>{!!  $t['taskclient'] !!}</td>
        	        	<td>{!!  $t['tasksubclient']  !!}</td>
        				<td>{!!  $t['description']  !!}</td>
        				<td>{{   $t['task_status']  }}</td>
        				<td>{!!  $t['final_submit_date'] !!}</td>
        				<td>{!!  $t['due_date'] !!}</td>
        				<td style="text-align: right">{!! $t['actual_hour']  !!}</td>
        				<td style="text-align: right">{!! $t['hour'] !!}</td>
        			</tr>
        		@endforeach
        		@endif
                </tbody>
            </table>
        </div>
    <div class="clear"></div>
</div>
