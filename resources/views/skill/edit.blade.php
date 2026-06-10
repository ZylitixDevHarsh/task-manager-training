<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.skill').' '.trans('messages.category') !!}</h4>
</div>
<div class="modal-body">
    {!! Form::model($skill,['method' => 'PATCH','route' => ['skill.update',$skill] ,'class' => 'skill-form','id' => 'skill-form-edit']) !!}
        @include('skill._form', ['buttonText' => trans('messages.update')])
    {!! Form::close() !!}
    <div class="clear"></div>
</div>