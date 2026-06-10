
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.sub').' '.trans('messages.client') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($sub_client,['method' => 'PATCH','route' => ['subclient.update',$sub_client->id] ,'class' => 'subclient-edit-form','id' => 'subclient-edit-form','data-table-refresh' => 'subclient-table']) !!}
			<div class="form-group">
				{!! Form::label('name',trans('messages.subclient').' '.trans('messages.name'),[])!!}*
				<input type="text" class="form-control text-input" value="{{$sub_client->name}}" name="name" placeholder="{{trans('messages.subclient').' '.trans('messages.name')}}">
			</div>
          <div class="form-group">
		  	{!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right btn-sm']) !!}
		  </div>
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>