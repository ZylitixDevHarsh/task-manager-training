<div class="modal-header" style="padding-bottom:0">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
      <h4 class="modal-title" style="padding-bottom:15px">Users Ratting Task  </h4>
    </div>

<div class="modal-body">
        <div class="">
             <table style="width: 100%;"  id="loadclienttaskdata"  class="table table-bordered loadclienttaskdata" name='loadclienttaskdata' >
                <thead>
                    <tr>
                       @foreach($datatable_heads as $col_head)
                               <th>{{ $col_head }}</th>
                       @endforeach
                   </tr>
               </thead>
                <tbody> 
                 
                    @foreach($rows as $row)
                    <tr>
                          <td>{{ $row['client'] }}</td>
                          <td>{{ $row['sub_client'] }}</td>
                          <td>
                              @if($row['task_charge'] == 1)
                                <span class="label" style="background:#8a8a8a" >{{'Single'}}</span>
                              @else
                                <span class="label" style="background:#383838" >{{'Multiple'}}</span>
                              @endif
                          </td>
                          <td>
                            <span class="label" style="background:{{  $row['status_colour'] }}">{{ $row['status']  }}</span>
                          </td>
                          <td>
                            @if($row['status_cycle'] == 0)
                              <span class="label" style="background:#ddd" >{{'Normal'}}</span>
                            @elseif($row['status_cycle'] == 1)
                              <span class="label" style="background:#8a8a8a" >{{'Update 1'}}</span>
                            @elseif($row['status_cycle'] == 1)
                              <span class="label" style="background:#383838" >{{'Update 2'}}</span>
                            @endif
                        </td>
                        <td>{{ $row['task_category'] }}</td>
                        <td>{{ $row['priority'] }}</td>
                        <td>{!! getTaxRatingStar($row['rating']) !!}   </td>
                        <td>{!! $row['comment'] !!}   </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

</div>
