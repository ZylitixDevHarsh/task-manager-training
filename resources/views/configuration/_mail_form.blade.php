			<div class="col-sm-6">
			  <div class="form-group">
			    {!! Form::label('driver','Driver',[])!!}
				{!! Form::select('driver', [
					null=>'Please Select',
					'mail' => 'mail',
					'microsoftgraphapi' =>'microsoftgraphapi',
					'sendmail' => 'sendmail',
					'smtp' => 'smtp',
					'mailgun' => 'mailgun',
					'mandrill' => 'mandrill',
					'log' => 'log',
					],(config('mail.driver')) ? : '',['id' => 'mail_driver', 'class'=>'form-control input-xlarge show-tick','title'=>trans('messages.select_one')])!!}
			  </div>
			  <div class="form-group">
			    {!! Form::label('from_address','From Address',[])!!}
				{!! Form::input('email','from_address',config('mail.from.address') ? : '',['class'=>'form-control','placeholder'=>'From Address'])!!}
			  </div>
			  <div class="form-group">
			    {!! Form::label('from_name','From Name',[])!!}
				{!! Form::input('text','from_name',config('mail.from.name') ? : '',['class'=>'form-control','placeholder'=>'From Name'])!!}
			  </div>
			
			  {!! Form::hidden('config_type','mail')!!}
			{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary']) !!}
			</div>
			<div class="col-sm-6">
			    <div id="microsoftgraphapi_configuration" class="mail_config">
					<div class="form-group">
						{!! Form::label('access_token_url','Access Token Url',[])!!}
						{!! Form::input('text','access_token_url',(config('mail.access_token_url')) ? : '',['class'=>'form-control','placeholder'=>'Access Token Url'])!!}
						</div>
						<div class="form-group">
						{!! Form::label('client_id','Client Id',[])!!}
						{!! Form::input('text','client_id',(config('mail.client_id')) ? : '',['class'=>'form-control','placeholder'=>'Client Id'])!!}
						</div>
						<div class="form-group">
						{!! Form::label('client_secret','Client Secret',[])!!}
						{!! Form::input('text','client_secret',(config('mail.client_secret')) ? : '',['class'=>'form-control','placeholder'=>'Client Secret'])!!}
						</div>
						<div class="form-group">
						{!! Form::label('scope','Scope',[])!!}
						{!! Form::input('text','scope',(config('mail.scope')) ? : '',['class'=>'form-control','placeholder'=>'Scope'])!!}
						</div>
						<div class="form-group">
						{!! Form::label('grant_type','Grant Type',[])!!}
						{!! Form::input('text','grant_type',(config('mail.grant_type')) ? : '',['class'=>'form-control','placeholder'=>'Grant Type'])!!}
						</div>
						<div class="form-group">
						{!! Form::label('access_token','Access Token',[])!!}
						{!! Form::input('text','access_token',(config('mail.access_token')) ? : '',['class'=>'form-control','placeholder'=>'Access Token'])!!}
						</div>
						<div class="form-group">
						{!! Form::label('refresh_token','Refresh Token',[])!!}
						{!! Form::input('text','refresh_token',(config('mail.refresh_token')) ? : '',['class'=>'form-control','placeholder'=>'Refresh Token'])!!}
						</div>
					
				</div>	
				<div id="smtp_configuration" class="mail_config">
				  <div class="form-group">
				    {!! Form::label('host','SMTP Host',[])!!}
					{!! Form::input('text','host',(config('mail.host')) ? : '',['class'=>'form-control','placeholder'=>'SMTP Host'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('port','SMTP Port',[])!!}
					{!! Form::input('text','port',(config('mail.port')) ? : '',['class'=>'form-control','placeholder'=>'SMTP Port'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('username','SMTP Username',[])!!}
					{!! Form::input('text','username',(config('mail.username')) ? : '',['class'=>'form-control','placeholder'=>'SMTP Username'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('password','SMTP Password',[])!!}
					{!! Form::input('password','password',(config('mail.password')) ? config('config.hidden_value') : '',['class'=>'form-control','placeholder'=>'SMTP Password'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('encryption','Encryption',[])!!}
					{!! Form::select('encryption', ['ssl'=>'SSL',
					'tls' => 'TLS'],(config('config.encryption')) ? : 'tls',['class'=>'form-control show-tick','title'=>trans('messages.select_one')])!!}
				  </div>
				</div>
				<div id="mandrill_configuration" class="mail_config">
				  <div class="form-group">
				    {!! Form::label('mandrill_secret','Secret Key',[])!!}
					{!! Form::input('text','mandrill_secret',(config('services.mandrill.secret')) ? : '',['class'=>'form-control','placeholder'=>'Secret Key'])!!}
				  </div>
				</div>
				<div id="mailgun_configuration" class="mail_config">
				  <div class="form-group">
				    {!! Form::label('mailgun_domain','Domain',[])!!}
					{!! Form::input('text','mailgun_domain',(config('services.mailgun.domain')) ? : '',['class'=>'form-control','placeholder'=>'Domain'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('mailgun_secret','Secret Key',[])!!}
					{!! Form::input('text','mailgun_secret',(config('services.mailgun.secret')) ? : '',['class'=>'form-control','placeholder'=>'Secret Key'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('mailgun_host','SMTP Host',[])!!}
					{!! Form::input('text','mailgun_host',(config('mail.host')) ? : '',['class'=>'form-control','placeholder'=>'SMTP Host'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('mailgun_port','SMTP Port',[])!!}
					{!! Form::input('text','mailgun_port',(config('mail.port')) ? : '',['class'=>'form-control','placeholder'=>'SMTP Port'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('mailgun_username','STMP Username',[])!!}
					{!! Form::input('text','mailgun_username',(config('mail.username')) ? : '',['class'=>'form-control','placeholder'=>'STMP Username'])!!}
				  </div>
				  <div class="form-group">
				    {!! Form::label('mailgun_password','STMP Password',[])!!}
					{!! Form::input('text','mailgun_password',(config('mail.password')) ? : '',['class'=>'form-control','placeholder'=>'STMP Password'])!!}
				  </div>
				</div>

			 
			</div>
		
			<div class="clear"></div>
