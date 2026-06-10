<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
			<div class="row">
				<div class="col-md-4">
					<div class="form-group">
					    <input type="hidden" name="user_department" value="{!!$user_access_type!!}">
						{!! Form::label('title',trans('messages.title'),[])!!}*
				       <select id='title' class='form-control show-tick client' name="title">
							<option value={{isset($task->title) ? $task->title : ''}}>	{{isset($task->title) ? $task->title :  trans('messages.select_one')}}</option>
							@foreach($title as $titles)
							<option value="{{$titles}}" >	{{$titles}}</option>
							@endforeach	
						</select>
					</div>
					
				</div>

				<div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('start_leave_date',trans('messages.leave').' / Holiday Start '.trans('messages.date'),[])!!}*
                        {!! Form::input('text','start_leave_date',isset($task->frequency_end_date) ? date('d-m-Y',strtotime($task->frequency_end_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.leave').' '.trans('messages.date')])!!}
                    </div>
                </div>	
				

				<div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('end_leave_date',trans('messages.leave').' / Holiday End '.trans('messages.date'),[])!!}*
                        {!! Form::input('text','end_leave_date',isset($task->frequency_end_date) ? date('d-m-Y',strtotime($task->frequency_end_date)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.leave').' '.trans('messages.date')])!!}
                    </div>
                </div>	

			</div>
       <div class="row">
                
                <div class="col-md-4">
					<div class="form-group">
						{!! Form::label('user',trans('messages.user'),[])!!}*
			    		{!! Form::select('user_id', $users,isset($selected_user) ? $selected_user : '',['class'=>'form-control show-tick','data-actions-box' => "true"])!!}
					</div>
				</div>
                
                <div class="col-md-4">
					<div class="form-group">
						{!! Form::label('leave_type',trans('messages.leave').' / Holiday '.trans('messages.type'),[])!!}*
				       <select class='form-control ' id="leave" name="leave_type"  title={{trans('messages.select_one')}}>
							<option value={{'full-day'}}>	{{'Full-Day'}}</option>		
						</select>
					</div>
				</div>
                		
		</div>
        <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('description',trans('messages.description'),[])!!}*
                        {!! Form::textarea('description',isset($task->description) ? $task->description : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
                    </div>
                </div>
        </div>

	
	{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

    <script>
        $(document).ready(function(){
            $( "#title" ).change(function() {
        		var title_value=$(this).val();
        	    if(title_value=='Holiday')
        		{
        			$("#leave option[value='half-day']").remove(); 
        		}
        		if(title_value=='Leave')
        		{
        			optionText = 'half-day'; 
                    optionValue = 'half-day'; 
          
                    $('#leave').append(`<option value="${optionValue}"> ${optionText} </option>`); 
        		}
            });
        });	
    </script>