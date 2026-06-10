	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.timer_start') !!}</h4>
	</div>
	<div class="modal-body">
		{!! Form::open(['url' => '/start','class' => 'timer-form','id' => 'timer-form-edit','data-no-form-clear' => 1]) !!}
			@include('home._form', ['buttonText' => trans('messages.timer_start')])
		{!! Form::close() !!}
		<div class="clear"></div>
		<p>*PED = Period End Date</p>
	</div>

	<script type="text/javascript">
		$(function(){
			$("#timer-form-edit input[type='submit']").click(function(){
				var selected_option = $('#account_option option').filter(':selected').val();
				var selected_txt = $('#account_option option').filter(':selected').text();		
				var department_type = 'account';
			
				if(selected_option ==0 && selected_option=='' && selected_txt=='Select One')
				{
					var selected_option = $('#tax_option option').filter(':selected').val();
				    var selected_txt = $('#tax_option option').filter(':selected').text();	
					var department_type = 'tax';	
				}
				
				var redirect =$(location).attr('href');
				$("#tname").text('');
				if(selected_option){
					s = 0;
					$("#t").timer({
						action: 'start', 
						seconds:s
					});
					$("#tname").text(selected_txt);
					$(".timerbtn").hide();
					$("#tax-task-stop").show();
					$("#tax-task-stop").attr('data-href','/taxtask-note-home/'+selected_option+'/'+department_type);
					$("#t").addClass("badge-important");
					$('#myModal').modal('toggle');
				}
			});
		});
	</script>