	@foreach($manualaccesslists as $manualaccesslist)
	<tr>
		<td>{{showDateTime($manualaccesslist->start_time)}}</td>
		<td>{{showDateTime($manualaccesslist->end_time)}}</td>
		<td>{!! ($manualaccesslist->entries_start_date != '0000-00-00') ? showDate($manualaccesslist->entries_start_date) : '' !!} - {!! ($manualaccesslist->entries_end_date != '0000-00-00') ? showDate($manualaccesslist->entries_end_date) : '' !!} </td>
		<td>{{$manualaccesslist->useradded->full_name}}</td>
		<td>{{showDate($manualaccesslist->created_at)}}</td>
	</tr>
	@endforeach