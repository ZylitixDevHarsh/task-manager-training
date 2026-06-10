<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! trans('messages.add').' Commitment Tax ' !!}</h4>
</div>
<div class="modal-body"> 
    {!! Form::open(['route' => 'commitment.store','class'=>'add-commitment-form','id' => 'add-commitment-form']) !!}
        @include('commitment._form', ['buttonText' => trans('messages.create')])
    {!! Form::close() !!}
    <div class="clear"></div>
</div>
