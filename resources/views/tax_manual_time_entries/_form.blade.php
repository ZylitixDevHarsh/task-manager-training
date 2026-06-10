<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
	<div class="row">
		<div class="col-md-4">
			<div class="form-group">
				{!! Form::label(trans('messages.task'))!!}*
				 <select name="task_id" id="task_id" class="form-control show-tick" required>
                    @foreach($tasks as $id => $task)
                        <option value="{{ $id }}">{{ $task }}
                        </option>
                    @endforeach
                </select>
			</div>
			<div class="form-group">
				{!! Form::label('entry_date',trans('messages.date'),[])!!}*
				{!! Form::input('text','entry_date', '' ,['class'=>'form-control datepicker-past','placeholder'=>trans('messages.date'),'readonly' => 'true', 'required'=>'required'])!!}
			</div>
				<div class="form-group">
				{!! Form::label('timeMinutes',"Time in Minutes",[])!!}*
				{!! Form::input('number','timeMinutes','',['class'=>'form-control','placeholder'=>"Time in Minutes", 'required'=>'required'])!!}
			</div>
			<div class="form-group">
				{!! Form::label('Task Status')!!}*
				{!! Form::select('task_status', array('In preparation Manual'=>'In preparation', 'In Review Manual'=>'In Review'),'',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
			</div>
		</div>
		
		<div class="col-md-4">
			<div class="form-group">
		        {!! Form::label('description',trans('messages.description'),[])!!}
				{!! Form::textarea('description','',['id'=>'task_desc', 'class' => 'form-control summernote','style'=>'height: 180px;', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
			</div>
		</div>
	</div>	

	
			
{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}


    <script type="text/javascript">
        $("#task_id").change(function(){
            $.ajax({
                url: "{{ route('task.taxgettaskdescription') }}?task_id=" + $(this).val(),
                method: 'GET',
                success: function(data) {
               // $('#task_desc').val(data);
               
                $(".summernote").summernote("code", data);
                }
            });
        });
    </script>
