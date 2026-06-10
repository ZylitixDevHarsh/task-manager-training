
<div class="row">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('territory','Territory',[])!!}*
                    {!! Form::select('territory', [ 'Ahmedabad' => 'Ahmedabad','Surat'=>'Surat','Hyderabad'=>'Hyderabad'],isset($clientescalations->territory) ? $clientescalations->territory : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('domain','Domain',[])!!}*
                    {!! Form::select('domain', [ 'Tax' => 'Tax','Account'=>'Account'],isset($clientescalations->domain) ? $clientescalations->domain : '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('engagement','Engagement',[])!!}*
                    {!! Form::select('engagement', [ 'HT' => 'HT','FT'=>'FT','AdHoc'=>'AdHoc'],isset($clientescalations->engagement) ? $clientescalations->engagement : '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('poc','POC',[])!!}
                        {!! Form::select('poc', $managers,isset($clientescalations->poc) ? $clientescalations->poc : '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('client_name',trans('messages.client'),[])!!}*
                    {!! Form::select('client_id',$clients,isset($clientescalations->client_id) ? $clientescalations->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('user_name',trans('messages.user'),[])!!}
                    {!! Form::select('user_id[]',$users,isset($selected_user) ? $selected_user : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'multiple'=>'multiple']) !!}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="row">
     
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('date_received','Received '.trans('messages.date'),[])!!}
                    {!! Form::input('text','date_received',isset($clientescalations->date_recieced) ? date('m-d-Y',strtotime($clientescalations->date_recieced)) : '',['class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>'Received '.trans('messages.date')])!!}
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('reason',' Reason',[])!!}*
                    {!! Form::input('text','reason',isset($clientescalations->reason) ? $clientescalations->reason : '',['class'=>'form-control ','autocomplete'=>'off','placeholder'=>'Reason '])!!}
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('status',' Status',[])!!}*
                    {!! Form::select('status', [ 'Open' => 'Open','Close'=>'Close','No Response'=>'No Response'],isset($clientescalations->status) ? $clientescalations->status : '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="row">
           
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('comments',' Comments',[])!!}*
                    {!! Form::textarea('comments',isset($clientescalations->comments) ? $clientescalations->comments : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => 'comments','data-height' => 100])!!}
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('ug_comments','UG Comments',[])!!}*
                    {!! Form::textarea('ug_comments',isset($clientescalations->ug_comments) ? $clientescalations->ug_comments : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => 'comments','data-height' => 100])!!}
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('management_comment',' Management Comment',[])!!}*
                    {!! Form::textarea('management_comment',isset($clientescalations->management_comment) ? $clientescalations->management_comment : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => 'comments','data-height' => 100])!!}
                </div>
            </div>
        </div>
    </div>
</div>

     
{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
