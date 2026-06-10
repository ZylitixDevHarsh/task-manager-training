<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.feedback') !!}</h4>
</div>
<div class="modal-body">
    {!! Form::model($clientescalations,['method' => 'PATCH','route' => ['client-escalations.update',$clientescalations] ,'class' => 'client-escalations-form','id' => 'client-escalations-form-edit']) !!}
        @include('client_escalations._form', ['buttonText' => trans('messages.update')])
    {!! Form::close() !!}
    <div class="clear"></div>
</div>

	
	