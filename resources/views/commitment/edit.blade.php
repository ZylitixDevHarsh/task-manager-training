
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' Commitment' !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($commitment,['method' => 'PATCH','route' => ['commitment.update',$commitment->id] ,'class' => 'commitment-edit-form','id' => 'commitment-edit-form','data-table-refresh' => 'commitment-table']) !!}
			<div class="row">
				<div class="col-sm-6">
					<div class="form-group">
						{!! Form::label('year','Year',[])!!}*
						<input type="text" class="form-control text-input text-year" value="{{$commitment->year}}" name="year" placeholder="Year">
					</div>
				</div>
				<div class="col-sm-6">
					<div class="form-group">
						{!! Form::label('commited','Commited Tax',[])!!}*
						<input type="text" class="form-control text-input" value="{{$commitment->commited}}" name="commited" placeholder="Commited Tax">
					</div>
				</div>
			</div>
			
			<div class="form-group">
				{!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right btn-sm']) !!}
			</div>
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>
