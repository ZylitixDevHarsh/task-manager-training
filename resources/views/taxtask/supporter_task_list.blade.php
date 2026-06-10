
@foreach($task as $supporter_task)
<tr>
   
    <td>{{$supporter_task->billed == 2 ? "Billable" : "Non-billable"}}</td>
    <td>{{$supporter_task->SupporterUser->full_name}}</td>
    <td>{{showDate($supporter_task->created_at)}}</td>
    <td>
        <div class="btn-group btn-group-xs">
            {!! delete_form(['tax-supporter-task.destroy',$supporter_task->id],['table-refresh' => 'tax-supporter-task-table'])!!}
        </div>
    </td>
</tr>
@endforeach