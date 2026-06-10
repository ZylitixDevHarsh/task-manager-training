<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
			<div class="row">
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label('title',trans('messages.title'),[])!!}*
				        <select class='form-control show-tick client' name="title" required='required'>
							<option value={{isset($task->title) ? $task->title : ''}}>	{{isset($task->title) ? $task->title :  trans('messages.select_one')}}</option>		
							@foreach($title as $titles)
							<option value="{{$titles}}">{{$titles}}</option>
							@endforeach	
						</select>
					</div>
				</div>
	
			</div>
         	<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						{!! Form::label('description',trans('messages.description').'/ Memo',[])!!}*
						{!! Form::textarea('description',isset($task->description) ? $task->description : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
					</div>	
				</div>
			</div>	
			@if(empty($task->title))		
			<div class="row">
				<div class="col-md-6" style="min-width: 250px;">
					<label for="time" style="color:red;">Time in Minutes*</label>
					<input placeholder="Manual Time Entry in Minutes" name="manualtime" type="number" class="form-control" id="manualtime" min="1" max="480" autocomplete="off">
				</div>    
			</div>
		 @endif			
	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
