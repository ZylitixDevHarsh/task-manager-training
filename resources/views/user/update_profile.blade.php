<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h4 class="modal-title">{!! trans('messages.edit').' '.trans('messages.profile') !!}</h4>
</div>

<div class="modal-body">
  <div class="row">    	
    <div class="col-md-12">
						    	{!! Form::model($user,['method' => 'POST','route' => ['user.basic-profile-update',$user->id] ,'class' => 'user-profile-form','id' => 'user-profile-form','data-no-form-clear' => 1]) !!}
                                    <div class="row">
                                        <div class="col-md-6">
                                       
                                          <div class="form-group">
                                            {!! Form::label('name',trans('messages.name'),[])!!}
                                            <div class="row">
                                                <div class="col-md-6">
                                                {!! Form::input('text','first_name',$user->Profile->first_name,['class'=>'form-control','placeholder'=>trans('messages.first').' '.trans('messages.name')])!!}
                                                </div>
                                                <div class="col-md-6">
                                                {!! Form::input('text','last_name',$user->Profile->last_name,['class'=>'form-control','placeholder'=>trans('messages.last').' '.trans('messages.name')])!!}
                                                </div>
                                            </div>
                                          </div>
                                            <div class="form-group">
                                            {!! Form::label('work_phone',trans('messages.phone'))!!}
                                            <div class="row">
                                                <div class="col-xs-8">
                                                {!! Form::input('text','work_phone',$user->Profile->work_phone,['class'=>'form-control','placeholder'=>trans('messages.work')])!!}
                                                </div>
                                                <div class="col-xs-4">
                                                {!! Form::input('text','work_phone_extension',$user->Profile->work_phone_extension,['class'=>'form-control','placeholder'=>trans('messages.ext')])!!}
                                                </div>
                                            </div>
                                            <br />
                                            {!! Form::input('text','mobile',$user->Profile->mobile,['class'=>'form-control','placeholder'=>trans('messages.mobile')])!!}
                                            <div class="help-block">This will be used to send two factor auth code.</div>
                                            <br />
                                            {!! Form::input('text','home',$user->Profile->home,['class'=>'form-control','placeholder'=>trans('messages.home')])!!}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        	
                                          <div class="form-group">
                                            {!! Form::label('date_of_birth',trans('messages.date_of_birth'),[])!!}
                                            {!! Form::input('text','date_of_birth',($user->Profile->date_of_birth) ? date('d-m-Y',strtotime($user->Profile->date_of_birth)) : '',['class'=>'form-control datepicker','placeholder'=>trans('messages.date_of_birth')])!!}
                                          </div>
                                            <div class="form-group">
                                                {!! Form::label('address',trans('messages.address'),[])!!}
                                                {!! Form::input('text','address_1',$user->Profile->address_line_1,['class'=>'form-control','placeholder'=>trans('messages.address_line_1')])!!}
                                                <br />
                                                {!! Form::input('text','address_2',$user->Profile->address_line_2,['class'=>'form-control','placeholder'=>trans('messages.address_line_2')])!!}
                                                <br />
                                                <div class="row">
                                                    <div class="col-xs-5">
                                                    {!! Form::input('text','city',$user->Profile->city,['class'=>'form-control','placeholder'=>trans('messages.city')])!!}
                                                    </div>
                                                    <div class="col-xs-4">
                                                    {!! Form::input('text','state',$user->Profile->state,['class'=>'form-control','placeholder'=>trans('messages.state')])!!}
                                                    </div>
                                                    <div class="col-xs-3">
                                                    {!! Form::input('text','zipcode',$user->Profile->zipcode,['class'=>'form-control','placeholder'=>trans('messages.zipcode')])!!}
                                                    </div>
                                                </div>
                                                <br />
                                                {!! Form::select('country_id', [null => trans('messages.select_one')] + config('country'),$user->Profile->country_id,['class'=>'form-control show-tick','title'=>trans('messages.country')])!!}
                                            </div>
                                            {!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
                                        </div>
                                    </div>                                        
                                {!! Form::close() !!}
    </div>                        
  </div>
</div>                                
