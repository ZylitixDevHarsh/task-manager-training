	@if(count($timeentries))
		@php
			$total = 0;
			$effective_total = 0;
		@endphp
		@foreach($timeentries as $t)
		    @if(!is_numeric($t['actual_hour'])) 
		        @php $t['actual_hour'] = 0; @endphp
		    @endif
		    @if(!is_numeric($t['hour'])) 
		        @php $t['hour'] = 0; @endphp
		    @endif
			<tr>
				<td>{!! ($t['title']) ? $t['title']:'' !!} </td>
				<td>{!! ($t['taskclient']) ? $t['taskclient']:'' !!}</td>
	        	<td>{!! ($t['tasksubclient']) ? $t['tasksubclient']:'' !!}</td>
				<td>{!! ($t['description']) ? $t['description']:'' !!}</td>
				<td>{!! ($t['final_submit_date']) ? $t['final_submit_date']:'' !!}</td>
				<td>{!! ($t['due_date']) ? $t['due_date']:'' !!}</td>
				<td style="text-align: right">	{!! round($t['actual_hour'],2) !!}</td>
				<td style="text-align: right">{!! round($t['hour'],2) !!}</td>
				<td>{!! ($t['billed']) ? $t['billed']:'' !!}</td>
			</tr>
			@if(is_numeric($t['actual_hour']))
			    @php $total += $t['actual_hour']; @endphp
			@endif
			@if(is_numeric($t['hour']))
			    @php $effective_total += $t['hour']; @endphp
			@endif
		@endforeach
		<tr>
			<th colspan="6" style="text-align: right"> Total </th>
			<th style="text-align: right"> {!! round($total,2) !!}</th>
			<th style="text-align: right"> <div id="effective">{!! round($effective_total,2) !!}</div></th>
		</tr>	
		@if(is_numeric($t['actual_hour']))
		    @php $total =  $t['actual_hour'] + $total; @endphp
		@endif
	@else
		<tr><td colspan="9" style="text-align: center">{{trans('messages.no_data_found')}}</td></tr>
	@endif