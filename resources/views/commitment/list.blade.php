	@foreach($commitments as $commitment)
	<tr>
		<td>
			<div class="btn-group btn-group-xs">
				<a href="#" data-href="/commitment/{{$commitment->id}}/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
				{!! delete_form(['commitment.destroy',$commitment->id],['table-refresh' => 'commitment-table'])!!}
			</div>
		</td>
		<td>{{$commitment->year}}</td>
		<td>{{$commitment->commited}}</td>
		<td>{{showDate($commitment->created_at)}}</td>
	</tr>
	@endforeach