<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! trans('messages.add').' '.trans('messages.sub').' '.trans('messages.client') !!}</h4>
</div>
<div class="modal-body"> 
    {!! Form::open(['route' => 'subclient.store','class'=>'add-subclient-form','id' => 'add-subclient-form']) !!}
        @include('subclient._form', ['buttonText' => trans('messages.create')])
    {!! Form::close() !!}
    <div class="clear"></div>
</div>
