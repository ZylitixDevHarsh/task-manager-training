            <tr>
                <th>{{ trans('messages.user') }}</th>
                <th>Start {{ trans('messages.date') }}</th>
                <th>Submit  {{ trans('messages.date') }}</th>
                <th>Actual {{ trans('messages.hours') }}</th>
                <th>{{ trans('messages.hours') }}</th>
                <th>Reason</th>
                <th>Work Note</th>
                <th data-sortable="false">{{ trans('messages.option') }}</th>
            </tr>
            @php $hour = 0; $actual_hour=0; @endphp
            @foreach($activities as $at)
                <tr>
                    <td>{{ $at->userprofiledetail->first_name }} {{ $at->userprofiledetail->last_name }}</td>
                    <td>{{ $at->submit_date }}</td>
                    <td>{{ $at->final_submit_date }}</td>
                    <td>@if($at->actual_hour) {{ round($at->actual_hour, 2) }} @endif</td>
                    <td>{{ round($at->hour, 2) }}</td>
                    <td>@if($at->reason)
                            <span class="d-inline-block" tabindex="0" data-toggle="tooltip" title="{{ $at->reason }}"> <i class="fa fa-info-circle"></i></span>
                        @endif
                    </td>
                    <td>{{ $at->worknote }}</td>
                    <td style="text-align: left !important;">@if(Entrust::can('edit-time-entry') && \Auth::user()->id != $at->user_id ) <a href="#" data-href="/task/timeedit/{{ $at->id }}" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal">Edit</a>  @endif </td>
                </tr>
                @php 
                   $hour=round($hour+= $at->hour,2); 
                   $actual_hour=round($actual_hour+= $at->actual_hour,2);
                @endphp
            @endforeach
            <tr>
                <td colspan="3">Total Hrs</td>
                <td>{{$actual_hour}}</td>
                <td>{{$hour}}</td>
                <td></td>
                <td></td>
            </tr>