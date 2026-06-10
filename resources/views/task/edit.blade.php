
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.task') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::model($task,['method' => 'PATCH','route' => ['task.update',$task] ,'class' => 'task-form','id' => 'task-form-edit','data-refresh' => 'load-task-detail,load-task-description,load-task-activity']) !!}
			@include('task._form', ['buttonText' => trans('messages.update')])
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>

	<script>
		$(function(){
				$("#task-form-edit select[name='client_id']").on("change", function(t) {
					let sel_t = this.value;
					var a = "ajax_submit=1";
					$.ajax({
						url: '/subclient/fetch/'+sel_t,
						type: "post",
						dataType: "json",
						data:  {
							client_id: sel_t
						},
						success: function(e) {
							$('#task-form-edit select[name="subclient_id"]').html('');
							$.each(e.message, function(i, v){
								$('#task-form-edit  select[name="subclient_id"]').append('<option value="'+i+'">'+v+'</option>');
							});
							$('#task-form-edit .subclient').selectpicker('refresh');
							console.log(e.message);
						},
						error: function(a) {
							
						},
						complete: function(a) {
							
						}	
					});						
				});
			});	
	</script>
