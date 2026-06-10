            <tr>
                <th>{{ trans('messages.user') }}</th>
                <th> {{ trans('messages.date') }}</th>
                <th>{{ trans('messages.hours') }}</th>
                <th data-sortable="false">{{ trans('messages.option') }}</th>
            </tr>
            @php $hour = 0; @endphp
            @foreach($activities as $at)
                <tr>
                    <td>{{ $at->userprofiledetail->first_name }} {{ $at->userprofiledetail->last_name }}</td>
                    <td>{{  $at->submit_date }}</td>
                    <td>{{ round($at->hour, 2) }}</td>
                    <td style="text-align: left !important;">@if(Entrust::can('edit-time-entry') && \Auth::user()->id != $at->user_id ) <a href="#" data-href="/support-task/timeedit/{{ $at->id }}" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal">Edit</a>  @endif </td>
                </tr>
                @php 
                   $hour=round($hour+= $at->hour,2); 
                @endphp
            @endforeach
            <tr>
                <td >Total Hrs</td>
                <td></td>
                <td>{{$hour}}</td>
                <td></td>
            </tr>