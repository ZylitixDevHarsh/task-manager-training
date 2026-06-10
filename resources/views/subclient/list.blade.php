    @php $i=0; @endphp
	@foreach($subclients as $subclient)
	<tr>
		<td>
			<div class="btn-group btn-group-xs">
				<a href="#" data-href="/subclient/{{$subclient->id}}/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>{{ $counts[$i]; }}
				{!! ($counts[$i]==0) ? delete_form(['subclient.destroy',$subclient->id],['table-refresh' => 'subclient-table']): ''; !!}  
			</div>
		</td>
		<td>{{$subclient->name}}<span class="d-inline-block" tabindex="0" data-toggle="tooltip" title={{"Task=".$counts[$sub_client->id]}} data-original-title=''> <i class="fa fa-info-circle"></i></span></td>			
		<td>{{showDate($subclient->created_at)}}</span></td>
	</tr>
	@php $i++; @endphp
	@endforeach