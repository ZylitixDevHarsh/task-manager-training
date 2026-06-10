  <div class="form-group">
    {!! Form::label('skill_name',trans('messages.skill').' Name',[])!!}*
    {!! Form::input('text','skill_name',isset($skill->skill_name) ? $skill->skill_name : '',['class'=>'form-control','placeholder'=>trans('messages.skill').' Name','required'=>'required'])!!}
  </div>
  <div class="form-group">
    {!! Form::label('designation_id',trans('messages.designation'),[])!!}
    {!! Form::select('designation_id', $designations,(isset($skill->designation_id)) ? $skill->designation_id : '',['class'=>'form-control input-xlarge show-tick','title' => trans('messages.select_one'),'id' => 'designation_id','required'=>'required'])!!}
  </div>
  <div class="form-group">
    {!! Form::label('skill_cat_id',trans('messages.skill').' '.trans('messages.category'),[])!!}
    {!! Form::select('skill_cat_id', $skill_category,(isset($skill->skill_cat_id)) ? $skill->skill_cat_id : '',['class'=>'form-control input-xlarge show-tick','title' => trans('messages.select_one'),'id' => 'skill_cat_id','required'=>'required'])!!}
  </div>
 
      {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}