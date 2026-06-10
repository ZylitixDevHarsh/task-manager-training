@if(count($timeentries))
@php
    $total = 0;
    $effective_total = 0;
@endphp
@foreach($timeentries as $t)
    <tr>
        <td>{!! ($t->task) ? $t->task->title:'' !!} </td>
        <td>{!! ($t->task) ? $t->task->taskClient->full_name_with_company:'' !!}</td>
        <td>{!! ($t->task) ? $t->task->TaskSubClient->name:'' !!}</td>
        <td>{!! ($t->task) ? $t->task->description:'' !!}</td>
        <td>{!! ($t->task) ? showDateTime($t->final_submit_date):'' !!}</td>
        <td>{!! ($t->task) ? showDate($t->task->due_date):'' !!}</td>
        <td style="text-align: right">{!! round($t->actual_hour,2) !!}</td>
        <td style="text-align: right">{!! round($t->hour,2) !!}</td>
    </tr>
    @php $total += $t->actual_hour; @endphp
    @php $effective_total += $t->hour; @endphp
@endforeach
<tr>
    <th colspan="6" style="text-align: right"> Total </th>
    <th style="text-align: right"> {!! round($total,2) !!}</th>
    <th style="text-align: right"> {!! round($effective_total,2) !!}</th>
</tr>	
@php $total = $t->actual_hour + $total; @endphp
@else
<tr><td colspan="8" style="text-align: center">{{trans('messages.no_data_found')}}</td></tr>
@endif