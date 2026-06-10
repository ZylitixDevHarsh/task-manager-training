
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">Please Enter Work-Note... </h4>
	</div>
	<div class="modal-body">
	 
			{!! Form::open(['url' => '/stop', 'method' => 'POST', 'class' => 'task-note-form','id' => 'task-note-form-edit']) !!}
	
			
			<input name="department_type" type="hidden" value="{{$department}}">
			<input name="task_id" type="hidden" value="{{$id}}">
			<div class="form-group"> 
				{!! Form::label('worknote','Work Note',[])!!}
				{!! Form::textarea('worknote', '',['size' => '30x5', 'class' => 'form-control','required' => 'required', 'placeholder' => "Please Enter Work-Note..","data-show-counter" => 1,"data-limit" => config('config.textarea_limit'),'data-autoresize' => 1])!!}
				<span class="countdown"></span>
		  	</div>
			  {!! Form::submit( 'Stop Clock',['class' => 'btn btn-danger pull-right']) !!}
		{!! Form::close() !!}
		<div class="clear"></div>
	</div>

