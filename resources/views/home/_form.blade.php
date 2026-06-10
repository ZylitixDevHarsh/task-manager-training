<div class="row">
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label('task_type','Department',[])!!}*
			<select class="form-control show-tick" name='depatment' id='depatment' >
				@if($getAccountAccessType==1)	
				<option value="account">Account /FT Task</option>
				@elseif($getAccountAccessType==2)	
				<option value="tax">Tax (Ad Hoc)</option>
				@elseif($getAccountAccessType==3)	
				<option value="account">Account /FT Task</option>
				<option value="tax">Tax (Ad Hoc)</option>
				@endif
			</select>              
		</div>
		@if($getAccountAccessType==1)	
		<div  class="form-group" id="account">
			<input type="hidden" value="account" name="departmentname" id='departmentname'>
			{!! Form::label('task_id',trans('messages.task'),[])!!}*
			{!! Form::select('task_id', $tasks, $task_id, ['class'=>'form-control show-tick','id'=>'account_option','title' => trans('messages.select_one')])!!}
		</div>
		@elseif($getAccountAccessType==2)
		<div class="form-group" id='tax' id='departmentname'>
			<input type="hidden" value="tax" name="departmentname">
			{!! Form::label('tax_task_id',trans('messages.taxtask'),[])!!}*
			{!! Form::select('tax_task_id', $taxtasks, '', ['class'=>'form-control show-tick','id'=>'tax_option','title' => trans('messages.select_one')])!!}
		</div>
		@elseif($getAccountAccessType==3)	
		<div style="display: none;" class="form-group" id="account">
			<input type="hidden" value="account" name="departmentname" id='departmentname'>
			{!! Form::label('task_id',trans('messages.task'),[])!!}*
			{!! Form::select('task_id', $tasks, $task_id, ['class'=>'form-control show-tick','id'=>'account_option','title' => trans('messages.select_one')])!!}
		</div>
		<div style="display: none;" class="form-group" id='tax' id='departmentname'>
			<input type="hidden" value="tax" name="departmentname">
			{!! Form::label('tax_task_id',trans('messages.taxtask'),[])!!}*
			{!! Form::select('tax_task_id', $taxtasks, '', ['class'=>'form-control show-tick','id'=>'tax_option','title' => trans('messages.select_one')])!!}
		</div>
		@endif
	</div>	
</div>
	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
	
	
	<script>
		$(document).ready(function(){
		  $("#depatment").change(function(){
			var depatmentname = $( "#depatment option:selected" ).val();
			$('#input').attr("value",depatmentname); 
			if(depatmentname =='account')
			{
				$("#account").show();
				$("#account_option").show();
				$("#tax").hide();
				$("#tax_option").hide();
			}
			else if(depatmentname=='tax')
			{
				$("#tax").show();
				$("#tax_option").show();
				$("#account").hide();
				$("#account_option").hide();
			}
		  });
		
		});
		</script>
