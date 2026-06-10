
<div class="form-group">
    {!! Form::label('skill_category',trans('messages.skill').' '.trans('messages.category'),[])!!}*
    {!! Form::input('text','skill_category',isset($skillcategory->skill_cat_name) ? $skillcategory->skill_cat_name : '',['class'=>'form-control','placeholder'=>trans('messages.skill').' '.trans('messages.category'),'required'=>'required'])!!}
  </div>
 
      {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
<!--isset($task->due_date) ? date('d-m-Y',strtotime($task->due_date)) : ''-->