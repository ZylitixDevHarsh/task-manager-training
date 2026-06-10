<div class="form-group">
    {!! Form::label('approved',trans('messages.employee').' '.trans('messages.skill').' '.trans('messages.approve'),[])!!}
    <select class="form-control input-xlarge show-tick" name="approved" required>
       @if($skillapprove=='0') 
        <option value="" selected >Pending</option>
       @endif
        <option value="0">Pending</option>
        <option value="1">Approve</option>
    </select>
  </div>
  {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}