<tr>
    <th>{{ trans('messages.user') }}</th>
    <th>Start {{ trans('messages.date') }}</th>
    <th>Submit  {{ trans('messages.date') }}</th>
    <th>Actual {{ trans('messages.hours') }}</th>
    <th>{{ trans('messages.hours') }}</th>
    <th>{{ trans('messages.status') }}</th>
    <th>{{ 'Tax Task Detail' }}</th>
    <th>{{ trans('messages.reason') }}</th>
    <th data-sortable="false">{{ trans('messages.option') }}</th>
</tr>

@php $status = array(); $status_cycle = array(); $totalhr = 0; $support_totalhr=0;  @endphp

@foreach($activities as $at)

    <!---- Timer's Status & Cyclewise sub total code  Start ----->
    @if($at->task_status)
        @if(!array_key_exists($at->status_cycle,$status))
            @php $status[$at->status_cycle] = array(); @endphp
        @endif

        @if(array_key_exists($at->task_status,$status[$at->status_cycle]))
            @php $status[$at->status_cycle][$at->task_status] = $status[$at->status_cycle][$at->task_status] + round($at->hour, 2); @endphp
        @else
            @php $status[$at->status_cycle][$at->task_status] = round($at->hour, 2); @endphp
        @endif
    @endif
    <!---- Timer's Status & Cyclewise sub total code  End ----->
    
     @if (strpos($at->task_status, 'Supporter') !== false) 
       @php $support_totalhr = $support_totalhr + round($at->hour, 2);  @endphp
      
     @else
         @php $totalhr = $totalhr + round($at->hour, 2);  @endphp     
     @endif
    <tr>
        <td>{{ $at->userprofiledetail->first_name }} {{ $at->userprofiledetail->last_name }}</td>
        <td>{{ $at->submit_date }}</td>
        <td>{{ $at->final_submit_date }}</td>
        <td>@if($at->actual_hour) {{ round($at->actual_hour, 2) }} @endif</td>
        <td>{{ round($at->hour, 2) }}</td>
        <td>{{ $at->task_status }}</td>
        
            @if($at->status_cycle==0)
                <td>{{ 'Normal' }}</td>
            @elseif($at->status_cycle==1)
                <td>{{ 'Update 1' }}</td> 
            @elseif($at->status_cycle==2)
                <td>{{ 'Update 2' }}</td>
            @endif
        
        <td>@if($at->reason)
                <span class="d-inline-block" tabindex="0" data-toggle="tooltip" title="{{ $at->reason }}"> <i class="fa fa-info-circle"></i></span>
            @endif
        </td>
        <td style="text-align: left !important;">@if(Entrust::can('edit-time-entry') && !in_array($taskdetaill->client_id,config("config.unison_tax_client_id")) && \Auth::user()->id != $at->user_id ) <a href="#" data-href="/tax-task/timeedit/{{ $at->id }}" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal">Edit</a>  @endif </td>
    </tr>
@endforeach



<!-- Status wise total print in time-entry Activities table -->
@foreach($status as $s_cycle=>$st)
     @foreach($st as $status_name=>$status_count)
                @php $s_title = '';  @endphp
                @if($s_cycle==0)
                    @php $s_title = 'Normal'  @endphp
                @elseif($s_cycle==1)
                    @php $s_title = 'Update 1'  @endphp
                @elseif($s_cycle==2)
                    @php $s_title = 'Update 2'  @endphp
                @endif   
            <tr>
                <td colspan="5" style="text-align: right !important;"><b>{{ $status_name.' '.$s_title }} </b></td>
                <td><b>{{ round($status_count, 2) }}</b></td>
                <td></td>
                <td></td>
                <td style="text-align: left !important;"></td>
            </tr>
      @endforeach
@endforeach
    <tr>
        <td colspan="5" style="text-align: right !important;"><b> Total Time (W/O Supporter) </b></td>
        <td><b>{{ round($totalhr, 2) }}</b></td>
        <td></td>
        <td></td>
        <td style="text-align: left !important;"></td>
    </tr>

    <tr>
        <td colspan="5" style="text-align: right !important;"><b> Total Time (W/ Supporter)  </b></td>
        <td><b>{{ round($support_totalhr + $totalhr, 2) }}</b></td>
        <td></td>
        <td></td>
        <td style="text-align: left !important;"></td>
    </tr>