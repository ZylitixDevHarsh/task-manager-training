
<div class="modal-header" style="padding-bottom:0">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
      <h4 class="modal-title" style="padding-bottom:15px">Tax Tasks </h4>
     
</div>
<div class="modal-body">
        <div class="">
             <table id="loadusertaskdata" class="table table-hover loadusertaskdata" name='loadusertaskdata' >
                <thead>
                     <tr>  
                      <td>{{trans('messages.option')}}</td>
                      <td>{{trans('messages.client')}}</td>
                      <td>{{trans('messages.sub').' '.trans('messages.client')}}</td>
                      <td>{{ 'Charge'}}</td> 
                      <td>{{trans('messages.status')}}</td>
                      <td>{{trans('messages.status_cycle')}}</td>
                      <td>{{trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type')}}</td> 
                      <td>{{trans('messages.priority')}}</td> 
                      <td>{{trans('messages.receive').' '.trans('messages.date')}}</td> 
                      <td>{{trans('messages.due').' '.trans('messages.date')}}</td> 
                      <td>{{trans('messages.complete').' '.trans('messages.date')}}</td> 
                      <td>{{'Documenter '.trans('messages.user')}}</td> 
                      <td>{{trans('messages.preparer').' '.trans('messages.user')}}</td> 
                      <td>{{trans('messages.reviewer').' '.trans('messages.user')}}</td> 
                      <td>{{'Second '.trans('messages.reviewer').' '.trans('messages.user')}}</td> 
                      <td>{{trans('messages.year')}}</td> 
                      
                    </tr>

                </thead>
                <tbody> 
                   
                    @foreach($rows as $row)
                         <tr>
                            <td><a href="taxtask/{{$row['id']}}"class="btn btn-xs btn-default"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="{{trans('messages.view')}}"></i></a></td>
                           <td>{{$row['client']}}</td>
                           <td>{{$row['sub_client']}}</td>
                           <td><span class="label" style="background:#8a8a8a" >{{$row['task_charge']}}</span></td>
                           <td><span class="label" style="background:{{$row['TaskStatuscolor']}}">{{$row['status']}} </span></td>
                           <td><span class="label" style="background:#8a8a8a" >{{$row['status_cycle']}}</span></td>
                           <td>{{$row['TaskCategory']}}</td>
                           <td>{{$row['TaskPriority']}}</td>
                           <td>{{$row['receive_date']}}</td>
                           <td>{{$row['due_date']}}</td>
                           <td>{{$row['complete_date']}}</td>
                           <td>{{$row['user_documenter']}}</td>
                           <td>{{$row['user_list']}}</td>
                           <td>{{$row['user_list_re']}}</td>
                           <td>{{$row['user_list_second_re']}}</td>
                           <td>{{$row['taskYear']}}</td>
                         </tr>
                    @endforeach


                    
                </tbody>
            </table>
        </div>
    <div class="clear"></div>
</div>

<script>

 $(document).ready(function () {
              
                $('#loadusertaskdata').DataTable({
                    dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                    ordering: 0,
                    autoWidth: !0,
                    scrollX: true,
                    pageLength: 5,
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
                    }]
                    
             });    
        });
</script>