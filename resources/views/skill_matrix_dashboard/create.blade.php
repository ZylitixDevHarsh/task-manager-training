@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/skill-matrix-dashboard/create">{!! trans('messages.skill') !!}</a></li>
		</ul>
	@stop
	
	@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="box-info full">
                <div >
                <h2><strong>{!! trans('messages.add_new')!!}</strong> {!!' '.trans('messages.skill')!!}</h2>
               </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="box-info ">
                {!! Form::open(['route' => 'skill-matrix-dashboard.store','role' => 'form', 'class'=>'skill-employee-form','id' =>'skill-employee-form']) !!}
                <input type="hidden"   name="user_id" value="{{$user->user_id}}">
                <input type="hidden" name="employee_code" value="{{$user->employee_code}}">
                <div class="form-group">
                    {!! Form::label('skill_cat_id',trans('messages.skill').' '.trans('messages.category'),[])!!}
                    {!! Form::select('skill_cat_id', $skill_categorys,'',['class'=>'form-control show-tick','id'=>'skill_cat_id','title' => trans('messages.select_one')])!!}
                </div>
                <div class="form-group">
                    {!! Form::label('skill_designation',trans('messages.skill').' '.trans('messages.designation'),[])!!}
                    <select class="form-control show-tick skill_designation" title="Select One" data-actions-box="true" required="required" name="skill_designation"  id="skill_designation">
                    </select>	
                </div>
                <div class="form-group">
                    {!! Form::label('skill',trans('messages.skill'),[])!!}
                
                    <select class="form-control show-tick skill" title="Select One" data-actions-box="true" required="required" name="skill[]"  id="skill" multiple='multiple'>
                    </select>
                </div>
                {!! Form::submit(trans('messages.send'),['class' => 'btn btn-primary pull-right']) !!}
                {!! Form::close() !!} 
            </div> 
        </div>    
    </div>
     
    <div class="row">
        <div class="col-sm-12">
            <div class="box-info full">
                <div >
                <h2><strong>{!! trans('messages.edit')!!}</strong> {!!' '.trans('messages.skill')!!}</h2>
               </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="box-info ">
                {!! Form::open(['url' => 'skill-matrix-dashboard/deleteEmployeeSkill','role' => 'form', 'class'=>'skill-edit-employee-form','id' =>'skill-edit-employee-form']) !!}
                <input type="hidden"   name="user_id" value="{{$user->user_id}}">
                <input type="hidden" name="employee_code" value="{{$user->employee_code}}">
                <div class="form-group">
                    {!! Form::label('skill_cat_id',trans('messages.skill').' '.trans('messages.category'),[])!!}
                    {!! Form::select('skill_cat_id', $skill_categorys,'',['class'=>'form-control show-tick','id'=>'edit_skill_cat_id','title' => trans('messages.select_one')])!!}
                </div>
                <div class="form-group">
                    {!! Form::label('skill_designation',trans('messages.skill').' '.trans('messages.designation'),[])!!}
                    <select class="form-control show-tick skill_designation" title="Select One" data-actions-box="true" required="required" name="skill_designation"  id="edit_skill_designation">
                    </select>	
                </div>
                <div class="form-group">
                    {!! Form::label('skill',trans('messages.skill'),[])!!}
                    <select class="form-control show-tick skill" title="Select One" data-actions-box="true" required="required" name="skill[]"  id="edit_skill" multiple='multiple'>
                    </select>
                </div>
                {!! Form::submit(trans('messages.send'),['class' => 'btn btn-primary pull-right']) !!}
                {!! Form::close() !!} 
            </div> 
        </div>    
    </div>
       
  
    @push('push_scripts')
      <script>
          $(document).ready(function () {
              $('#skill_cat_id').on('change', function () {
              
                  var skill_cat_id = this.value;
                  $("#skill_designation").html('');
                  $.ajax({
                      url: "{{url('/fetch-skill_designation')}}",
                      type: "POST",
                      data: {
                        skill_cat_id: skill_cat_id,
                          _token: '{{csrf_token()}}'
                      },
                      dataType: 'json',
                      success: function (result) {
							$.each(result.skill_designations, function(i, v){
								$('#skill_designation').append('<option value="'+v
                                  .skill_des_id+'">'+v.skill_des_name+'</option>');
							});
                            $('#skill_designation').selectpicker('refresh');
                      }
                  });
              });
 
              $('#skill_designation').on('change', function () {
                  var skill_designation = this.value;
                  var skill_cat_id = $('#skill_cat_id').find(":selected").val();
                  var employee_ids=$("input[name=user_id]").val();
               
                  $("#skill").html('');
                  $.ajax({
                      url: "{{url('/fetch-skill')}}",
                      type: "POST",
                      data: {
                        skill_designation: skill_designation,
                        skill_cat_id: skill_cat_id,
                        employee_ids: employee_ids,
                          _token: '{{csrf_token()}}'
                      },
                      dataType: 'json',
                      success: function (res) {
                      
                          $.each(res.skills, function (key, value) {
                              $("#skill").append('<option value="' + value
                                  .skill_id + '">' + value.skill_name + '</option>');
                          });
                          $('#skill').selectpicker('refresh');
                      }
                  });
              });
                
                $('#edit_skill_cat_id').on('change', function () {
                var skill_cat_id = this.value;
                $("#edit_skill_designation").html('');
                $.ajax({
                    url: "{{url('/fetch-skill_designation')}}",
                    type: "POST",
                    data: {
                        skill_cat_id: skill_cat_id,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (result) {
                            $.each(result.skill_designations, function(i, v){
                                $('#edit_skill_designation').append('<option value="'+v
                                .skill_des_id+'">'+v.skill_des_name+'</option>');
                            });
                            $('#edit_skill_designation').selectpicker('refresh');
                    }
                  });
               });

               $('#edit_skill_designation').on('change', function () {
                  var skill_designation = this.value;
                  var skill_cat_id = $('#edit_skill_cat_id').find(":selected").val();
                  var employee_ids=$("input[name=user_id]").val();
               
                  $("#edit_skill").html('');
                  $.ajax({
                      url: "{{url('/fetch-employee-skill')}}",
                      type: "POST",
                      data: {
                        skill_designation: skill_designation,
                        skill_cat_id: skill_cat_id,
                        employee_ids: employee_ids,
                          _token: '{{csrf_token()}}'
                      },
                      dataType: 'json',
                      success: function (res) {
                        
                          $.each(res.skills, function (key, value) {
                            
                              $("#edit_skill").append('<option value="' + value
                                  .emp_skill_id + '">' + value.skill_name + '</option>');
                          });
                          $('#edit_skill').selectpicker('refresh');
                      }
                  });
              });

          });
      </script>
    @endpush
    @stop
	
	