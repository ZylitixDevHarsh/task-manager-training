@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li><a href="/client">{!! trans('messages.client') !!}</a></li>
		    <li class="active">{!! $client->full_name_with_designation !!}</li>
		</ul>
	@stop
	
	@section('content')
		<div class="row">
			<div class="col-sm-8">
				<div class="box-info full">
					<div class="tabs-left">	
						<ul class="nav nav-tabs col-md-2" style="padding-right:0;">
						  <li class="active"><a href="#basic-tab" data-toggle="tab"> {{ trans('messages.basic') }} </a></li>
						  <li><a href="#commitment-tab" data-toggle="tab">Commitment</a></li>
						  <li><a href="#avatar-tab" data-toggle="tab"> {{ trans('messages.avatar') }} </a></li>
						  <li><a href="#social-tab" data-toggle="tab"> {{ trans('messages.social') }} </a></li>
						  <li><a href="#custom-field-tab" data-toggle="tab"> {{ trans('messages.custom').' '.trans('messages.field') }} </a></li>
                          @if(Auth::user()->is_hidden || (Auth::guard('customclient')->check() && $client->id != Auth::guard('customclient')->user()->id))
						  	<li><a href="#reset-password-tab" data-toggle="tab"> {{ trans('messages.reset').' '.trans('messages.password') }} </a></li>
						  @endif
						  @if(config('config.enable_email_template'))
						    <li><a href="#email-tab" data-toggle="tab">{{trans('messages.email')}}</a>
                            </li>
						  @endif
						</ul>
				        <div id="myTabContent" class="tab-content col-md-10 col-xs-10" style="padding:0px 25px 10px 25px;">
						  <div class="tab-pane active animated fadeInRight" id="basic-tab">
						    <div class="user-profile-content-wm">
						    	<h2><strong>{{ trans('messages.basic') }} </strong></h2>
						    	{!! Form::model($client,['method' => 'POST','route' => ['client.profile-update',$client->id] ,'class' => 'client-profile-form','id' => 'client-profile-form','data-no-form-clear' => 1]) !!}
                                    <div class="row">
                                        <div class="col-md-6">
                                          <div class="form-group">
                                                {!! Form::label('companyname',trans('messages.company').' '.trans('messages.name'),[])!!}
                                                {!! Form::input('text','companyname',$client->ClientProfile->title,['class'=>'form-control','placeholder'=>trans('messages.company').' '.trans('messages.name')])!!}
                                          </div>
                                          <div class="form-group">
                                            {!! Form::label('name',trans('messages.name'),[])!!}
                                            <div class="row">
                                                <div class="col-md-6">
                                                {!! Form::input('text','first_name',$client->ClientProfile->first_name,['class'=>'form-control','placeholder'=>trans('messages.first').' '.trans('messages.name')])!!}
                                                </div>
                                                <div class="col-md-6">
                                                {!! Form::input('text','last_name',$client->ClientProfile->last_name,['class'=>'form-control','placeholder'=>trans('messages.last').' '.trans('messages.name')])!!}
                                                </div>
                                            </div>
                                          </div>
                                            <div class="form-group">
                                                {!! Form::label('work_phone',trans('messages.phone'))!!}
                                                <div class="row">
                                                    <div class="col-xs-8">
                                                    {!! Form::input('text','work_phone',$client->ClientProfile->work_phone,['class'=>'form-control','placeholder'=>trans('messages.work')])!!}
                                                    </div>
                                                    <div class="col-xs-4">
                                                    {!! Form::input('text','work_phone_extension',$client->ClientProfile->work_phone_extension,['class'=>'form-control','placeholder'=>trans('messages.ext')])!!}
                                                    </div>
                                                </div>
                                                <br />
                                                {!! Form::input('text','mobile',$client->ClientProfile->mobile,['class'=>'form-control','placeholder'=>trans('messages.mobile')])!!}
                                                <div class="help-block">This will be used to send two factor auth code.</div>
                                            </div>
                                            <div class="form-group">
                                            {!! Form::label('service_type',trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type'))!!}
                                              <div class="col-xs-12">
                                                   
						                            {!! Form::select('task_category_id', $task_categories,isset($client->ClientProfile->service_type_id) ? $client->ClientProfile->service_type_id : '',['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
                                             </div>
                                            </div> 
                                        </div>
                                        <div class="col-md-6">
                                        	<div class="form-group">
                                                {!! Form::label('manager_id',trans('messages.manager'),[])!!}
                                                {!! Form::select('manager_id',$managers,$client->ClientProfile->manager_id,['class'=>'form-control show-tick'])!!}
                                            </div>
                                            <div class="form-group">
                                                {!! Form::label('territory_head_id','Territory Head',[])!!}
                                                {!! Form::select('territory_head_id', $territoryHeadUsers, $client->ClientProfile->territory_head_id, ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                                            </div>
                                            <div class="form-group">
                                                {!! Form::label('sla_hours','SLA hours',[])!!}
                                              @if(!Entrust::can('edit-sla'))
                                                {!! Form::input('text','sla_hours',$client->ClientProfile->sla_hours,['class'=>'form-control','placeholder'=>'SLA hours','readonly'])!!}
                                              @else
                                                {!! Form::input('text','sla_hours',$client->ClientProfile->sla_hours,['class'=>'form-control','placeholder'=>'SLA hours'])!!}
                                              @endif  
                                            </div>
                                            <div class="form-group">
                                                {!! Form::label('address',trans('messages.address'),[])!!}
                                                {!! Form::input('text','address_1',$client->ClientProfile->address_line_1,['class'=>'form-control','placeholder'=>trans('messages.address_line_1')])!!}
                                                <br />
                                                {!! Form::input('text','address_2',$client->ClientProfile->address_line_2,['class'=>'form-control','placeholder'=>trans('messages.address_line_2')])!!}
                                                <br />
                                                <div class="row">
                                                    <div class="col-xs-5">
                                                    {!! Form::input('text','city',$client->ClientProfile->city,['class'=>'form-control','placeholder'=>trans('messages.city')])!!}
                                                    </div>
                                                    <div class="col-xs-4">
                                                    {!! Form::input('text','state',$client->ClientProfile->state,['class'=>'form-control','placeholder'=>trans('messages.state')])!!}
                                                    </div>
                                                    <div class="col-xs-3">
                                                    {!! Form::input('text','zipcode',$client->ClientProfile->zipcode,['class'=>'form-control','placeholder'=>trans('messages.zipcode')])!!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>    
                                             <div class="col-md-12">
                                                <div class="form-group">
                                                    {!! Form::label('assign_user','Assign User',[])!!}
                                                    {!! Form::select('assign_user_id[]', $users, $assigned_user, ['class'=>'form-control show-tick','title' => trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true"])!!}
                                                </div>
                                             </div>

                                            <div class="box-info" style="position: static;">
                                               <!-- <h2><strong>Assign User </strong> List </h2>-->
                                                <table  class="table table-bordered" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>{!! 'Assigned '.trans('messages.user')!!}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                            @for($i=0;$i<count($assigned_user_name);$i++)
                                                                <tr>        
                                                                    <td>{{ $assigned_user_name[$i] }}</td>			
                                                                </tr>   
                                                            @endfor
                                                    </tbody>
                                                </table>
                                            </div>  
                                            {!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
                                        
                                    </div>                                        
                                {!! Form::close() !!}
						    </div>
						  </div>
						  <div class="tab-pane animated fadeInRight" id="avatar-tab">
						    <div class="user-profile-content-wm">
						    	<h2><strong>{{ trans('messages.avatar') }} </strong></h2>
						    	{!! Form::model($client,['files' => true, 'method' => 'POST','route' => ['client.avatar',$client->id] ,'class' => 'client-avatar-form','id' => 'client-avatar-form','data-submit' => 'noAjax']) !!}
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <input type="file" name="avatar" id="avatar" title="{!! trans('messages.select').' '.trans('messages.avatar') !!}" class="btn btn-default" data-buttonText="{!! trans('messages.select').' '.trans('messages.avatar') !!}">
                                            </div>
                                        </div>
                                    </div>
                                    @if($client->ClientProfile->avatar && File::exists(config('constant.upload_path.client_avatar').$client->ClientProfile->avatar))
                                    <div class="form-group">
                                        <img src="{!! URL::to(config('constant.upload_path.client_avatar').$client->ClientProfile->avatar) !!}" width="150px" style="margin-left:20px;">
                                        <div class="checkbox">
                                            <label>
                                              <input name="remove_avatar" type="checkbox" class="switch-input" data-size="mini" data-on-text="Yes" data-off-text="No" value="1" data-off-value="0"> {!! trans('messages.remove').' '.trans('messages.avatar') !!}
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                    {!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary']) !!}
                                {!! Form::close() !!}
						    </div>
						  </div>
						  <div class="tab-pane animated fadeInRight" id="social-tab">
						    <div class="user-profile-content-wm">
						    	<h2><strong>{{ trans('messages.social') }} </strong></h2>
						    	{!! Form::model($client,['method' => 'POST','route' => ['client.social-update',$client->id] ,'class' => 'client-social-form','id' => 'client-social-form','data-no-form-clear' => 1]) !!}
                                  <div class="form-group">
                                    {!! Form::label('linkedin','Linkedin',[])!!}
                                    {!! Form::input('text','linkedin',$client->ClientProfile->linkedin,['class'=>'form-control','placeholder'=>'Linkedin'])!!}
                                  </div>
                                  <div class="form-group">
                                    {!! Form::label('facebook','Facebook',[])!!}
                                    {!! Form::input('text','facebook',$client->ClientProfile->facebook,['class'=>'form-control','placeholder'=>'Facebook'])!!}
                                  </div>
                                  <div class="form-group">
                                    {!! Form::label('twitter','Twitter',[])!!}
                                    {!! Form::input('text','twitter',$client->ClientProfile->twitter,['class'=>'form-control','placeholder'=>'Twitter'])!!}
                                  </div>
                                {{ getCustomFields('client-social-form',$custom_social_field_values) }}
                                {!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
                                {!! Form::close() !!}
						    </div>
						  </div>
						  <div class="tab-pane animated fadeInRight" id="custom-field-tab">
						    <div class="user-profile-content-wm">
						    	<h2><strong>{{ trans('messages.custom').' '.trans('messages.field') }} </strong></h2>
						    	 {!! Form::model($client,['method' => 'POST','route' => ['client.custom-field-update',$client->id] ,'class' => 'client-custom-field-form','id' => 'client-custom-field-form','data-no-form-clear' => 1]) !!}
                                    {{ getCustomFields('client-registration-form',$custom_register_field_values) }}
                                    {!! Form::submit(trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
                                {!! Form::close() !!}
						    </div>
						  </div>
						  <div class="tab-pane animated fadeInRight" id="location-tab">
						    
						  </div>
						  @if(Auth::user()->is_hidden || (Auth::guard('customclient')->check() && $client->id != Auth::guard('customclient')->user()->id))
						  <div class="tab-pane animated fadeInRight" id="reset-password-tab">
						    <div class="user-profile-content-wm">
						    	<h2><strong>{{ trans('messages.reset').' '.trans('messages.password') }} </strong></h2>
						    	{!! Form::model($client,['method' => 'POST','route' => ['client.force-change-password',$client->id] ,'class' => 'client-force-change-password-form','id' => 'client-force-change-password-form']) !!}
									<div class="form-group">
									    {!! Form::label('new_password',trans('messages.new').' '.trans('messages.password'),[])!!}
										{!! Form::input('password','new_password','',['class'=>'form-control '.(config('config.enable_password_strength_meter') ? 'password-strength' : ''),'placeholder'=>trans('messages.new').' '.trans('messages.password')])!!}
									</div>
									<div class="form-group">
									    {!! Form::label('new_password_confirmation',trans('messages.confirm').' '.trans('messages.password'),[])!!}
										{!! Form::input('password','new_password_confirmation','',['class'=>'form-control','placeholder'=>trans('messages.confirm').' '.trans('messages.password')])!!}
									</div>
									<div class="form-group">
										{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.update'),['class' => 'btn btn-primary pull-right']) !!}
									</div>
								{!! Form::close() !!}
						    </div>
						  </div>
						  @endif
						  @if(config('config.enable_email_template'))
						  	<div class="tab-pane animated fadeInRight" id="email-tab">
							    <div class="user-profile-content-wm">
							    	<h2><strong>{{ trans('messages.email').' '.trans('messages.user') }} </strong></h2>
							    	{!! Form::model($client,['method' => 'POST','route' => ['client.email',$client->id] ,'class' => 'client-email-form','id' => 'client-email-form','data-user-id' => $client->id,'data-url' => '/template/content']) !!}
                                    <div class="form-group">
                                        {!! Form::select('template_id', $templates,'',['class'=>'form-control show-tick','id'=>'template_id','title' => trans('messages.select_one')])!!}
                                    </div>
                                    <div class="form-group">
                                        {!! Form::input('text','subject','',['class'=>'form-control','placeholder'=>trans('messages.subject'),'id' => 'mail_subject']) !!}
                                    </div>
                                    <div class="form-group">
                                        {!! Form::textarea('body','',['size' => '30x3', 'class' => 'form-control summernote', 'id' => 'mail_body', 'placeholder' => trans('messages.body')])!!}
                                    </div>
                                    {!! Form::submit(trans('messages.send'),['class' => 'btn btn-primary pull-right']) !!}
                                    {!! Form::close() !!}
							    </div>
						   	</div>
						  @endif
						    <div class="tab-pane animated fadeInRight" id="commitment-tab">
							    <div class="user-profile-content-wm">
							    	<h2><strong> Commitment </strong>
                                        <div class="additional-btn">
                                            <a href="#" data-toggle="collapse" data-target="#commitment-create"><button class="btn btn-sm btn-primary"><i class="fa fa-plus icon"></i>Add New</button></a>
                                        </div>
                                    </h2>
							    	<div class="collapse" id="commitment-create" style="padding-bottom: 20px;">
                                        <h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.commitment') !!}
                                            <div class="additional-btn">
                                                <button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#commitment-create"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
                                            </div>
                                        </h2>
                                        {!! Form::open(['route' => 'commitment.store','role' => 'form', 'class'=>'commitment-form row','id' => 'commitment-form', 'data-table-refresh' => 'commitment-table']) !!}
                                        <div class="col-sm-12">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    {!! Form::label('year',trans('messages.commitment').' '.trans('messages.year'),[])!!}*
                                                    <input type="text" class="form-control text-input text-year" name="year" placeholder="{{trans('messages.commitment').' '.trans('messages.year')}}">
                                                </div>
                                                <input type="hidden" name="client_id" value="{{$client->id}}"/>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    {!! Form::label('commited','Commited Tax',[])!!}*
                                                    <input type="text" class="form-control text-input" name="commited" placeholder="Commited Tax">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"><i class="fa fa-user"></i> {{trans('messages.create')}}</button>
                                            </div>
                                        </div>
                                        {!! Form::close() !!}
                                    </div>
                                    <table data-sortable class="table table-hover table-striped table-bordered ajax-table show-table"  id="commitment-table" data-source="/commitment/lists" data-extra="&client_id={{$client->id}}">
                                        <thead>
                                            <tr>
                                                <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                                <th>{!! trans('messages.year') !!}</th>
                                                <th>Commited Tax</th>
                                                <th>{!! trans('messages.create').' '.trans('messages.date') !!}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
							    </div>
						   	</div>
						</div>
					</div>
				</div>
                <div class="row">
                    <div class="col-sm-12 collapse" id="subclient-create">
                        <div class="box-info">
                            <h2><strong>{!! trans('messages.add_new') !!}</strong> {!! trans('messages.subclient') !!}
                            <div class="additional-btn">
                                <button class="btn btn-sm btn-primary" data-toggle="collapse" data-target="#subclient-create"><i class="fa fa-minus icon"></i> {!! trans('messages.hide') !!}</button>
                            </div>
                            </h2>
                            {!! Form::open(['route' => 'subclient.store','role' => 'form', 'class'=>'subclient-form','id' => 'subclient-form', 'data-redirect' => url('client/'.$client->id)]) !!}
                            <div class="col-sm-6">
                                <div class="form-group">
                                    {!! Form::label('name',trans('messages.subclient').' '.trans('messages.name'),[])!!}*
                                    <input type="text" class="form-control text-input" name="name" placeholder="{{trans('messages.subclient').' '.trans('messages.name')}}">
                                </div>
                                <input type="hidden" name="client_id" value="{{$client->id}}"/>
                            </div>
                            <div class="col-sm-6"><br>
                                <button type="submit" class="btn btn-success pull-left"><i class="fa fa-user"></i> {{trans('messages.create')}}</button>
                            </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
                <div class="box-info">
                    
					<h2><strong>SubClient</strong> List  
                        <div class="additional-btn">
						    <a href="#" data-toggle="collapse" data-target="#subclient-create"><button class="btn btn-sm btn-primary"><i class="fa fa-plus icon"></i>Add New</button></a>
                        </div>
                    </h2>
                    <table id="subclient-table" class="table table-bordered" style="width: 100%;">
                        <thead>
                            <tr>
                                <th >{!! trans('messages.option') !!}</th>
                                <th >{!! trans('messages.subclient') !!}</th>
                                <th>{!! trans('messages.create').' '.trans('messages.date') !!}</th>
                            </tr>
                        </thead>
                        <tbody>
                                @php $i=0;@endphp
                                @foreach($subclients as $subclient)
                                    <tr>
                                        <td>
                                            <div class="btn-group btn-group-xs">
                                                <a href="#" data-href="/subclient/{{$subclient->id}}/edit" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="{{trans('messages.edit')}}"></i></a>
                                                {!! ($counts[$i]==0) ? delete_form(['subclient.destroy',$subclient->id],['table-refresh' => 'subclient-table']) : '';!!}
                                            </div>
                                        </td>
                                        <td>{{$subclient->name}} 
                                            <span class="d-inline-block" tabindex="0" data-toggle="tooltip" title={{"Task=" . $counts[$i]}} data-original-title=''> <i class="fa fa-info-circle"></i></span></td>			
                                        <td>{{showDate($subclient->created_at)}}</td>
                                    </tr>   
                                @php $i++; @endphp
                                @endforeach
                        </tbody>
                    </table>

                </div>    
			</div>
            <div class="col-sm-4">
                <div class="box-info full">
                    <h2>
                        <strong>{!!trans('messages.client').'</strong> '.trans('messages.profile')!!}
                    </h2>
                    <div class="row">
                        <div class="col-md-4  col-md-offset-3" style="margin-top:20px;margin-bottom:20px;">{!! getClientAvatar($client->id,150) !!}</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-stripped table-hover show-table">
                            <tbody>
                                <tr>
                                    <th>{{trans('messages.company').' '.trans('messages.name')}}</th>
                                    <td>{{$client->ClientProfile->title}}</td>
                                </tr>
                                <tr>
                                    <th>{{trans('messages.name')}}</th>
                                    <td>{{$client->full_name}}</td>
                                </tr>
                                <tr>
                                    <th>{{trans('messages.status')}}</th>
                                    <td>{{toWord($client->status)}}</td>
                                </tr>
                                <tr>
                                    <th>{{trans('messages.manager')}}</th>
                                    <td>{!! getAvatar($client->ClientProfile->Manager->id,30) !!}</td>
                                </tr>
                               
                                <tr>
                                    <th>{{trans('messages.email')}}</th>
                                    <td>{{$client->email}}</td>
                                </tr>
                                @if(!config('config.login'))
                                <tr>
                                    <th>{{trans('messages.username')}}</th>
                                    <td>{{$client->username}}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>{{trans('messages.signup').' '.trans('messages.date')}}</th>
                                    <td>{{showDate($client->created_at)}}</td>
                                </tr>
                                <tr>
                                    <th>{{trans('messages.last').' '.trans('messages.login')}}</th>
                                    <td>{{showDateTime($client->last_login)}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @if(Auth::guard('customclient')->check() && $client->id == Auth::guard('customclient')->user()->id)

                        <div class="row" style="padding:10px;">
                            <div class="col-md-6">
                                <a href="#" data-href="/client-change-password" class="btn btn-block btn-primary">{{trans('messages.change').' '.trans('messages.password')}}</a>
                            </div>
                            <div class="col-md-6">
                                <a href="#" onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();" class="btn btn-block btn-danger">{{trans('messages.logout')}}</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
		</div>
		<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
      
        <script>
            $(document).ready( function () {
                
                  $('#subclient-table').DataTable({
                        "ordering":false,
                        "sScrollX": '100%',
                        "pageLength": 50,
                     
                    });
             });
        </script>  
	@stop
	
	@push('push_scripts')
    <script type="text/javascript">
        $(function (){
            $(".text-year").attr("readonly", "readonly");
            $(".text-year").daterangepicker({
                single: true,
                periods: ['year'],
                forceUpdate: true,
                daterangepickerFormat: 'YYYY',
                maxDate: moment().add(10,'y'),
                startDate: moment().format('YYYY'),
                callback: function(startDate, endDate, period){
                    var title = startDate.format('YYYY');
                    $(this).val(title)
                }
            });
        });    
    </script>    
    @endpush
