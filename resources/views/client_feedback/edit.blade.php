<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.feedback') !!}</h4>
</div>
<div class="modal-body">
    {!! Form::model($clientfeedback,['method' => 'PATCH','route' => ['client-feedback.update',$clientfeedback] ,'class' => 'client-feedback-form','id' => 'client-feedback-form-edit']) !!}
        @include('client_feedback._form', ['buttonText' => trans('messages.update')])
    {!! Form::close() !!}
    <div class="clear"></div>
</div>
<script type="text/javascript">
    $(function(){
        $("#client-feedback-form-edit input[name='client_response']").on("change", function(t) {
            $('#client-feedback-form-edit .div_feedback').hide();
            var  classId = $(this).attr('id');
            $('#client-feedback-form-edit .div_'+classId).show();
        }); 
    });	
</script>		