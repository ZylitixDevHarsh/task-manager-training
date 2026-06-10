
<div class="row">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('client_name',trans('messages.client'),[])!!}*
                    {!! Form::select('client_id', $clients,isset($clientfeedback->client_id) ? $clientfeedback->client_id : '',['class'=>'form-control show-tick client','title' => trans('messages.select_one'),'data-actions-box' => "true",'required'=>'required']) !!}
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('user',trans('messages.user'),[])!!}*
                    {!! Form::select('user_id', $users,isset($clientfeedback->user_id) ? $clientfeedback->user_id : '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('feedback_taken_by','Feedback Taken By ',[])!!}*
                    {!! Form::select('feedback_taken_by', $users,isset($clientfeedback->feedback_taken_by) ? $clientfeedback->feedback_taken_by :\Auth::user()->id,['class'=>'form-control show-tick','data-actions-box' => "true"])!!}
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
                    {!! Form::label('feed_back_period_start',trans('messages.feedback').' '.trans('messages.start').' '.trans('messages.date'),[])!!}*
                    {!! Form::input('text','feed_back_period_start',isset($clientfeedback->feed_back_period_start) ? date('m-d-Y',strtotime($clientfeedback->feed_back_period_start)) : '',['class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>trans('messages.period').' '.trans('messages.start').' '.trans('messages.date')])!!}
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('feed_back_period_end',trans('messages.feedback').' '.trans('messages.end').' '.trans('messages.date'),[])!!}*
                    {!! Form::input('text','feed_back_period_end',isset($clientfeedback->feed_back_period_end) ? date('m-d-Y',strtotime($clientfeedback->feed_back_period_end)) : '',['class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>trans('messages.period').' '.trans('messages.end').' '.trans('messages.date')])!!}
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('feedback_date',trans('messages.feedback').' '.trans('messages.date'),[])!!}*
                    {!! Form::input('text','feedback_date',isset($clientfeedback->feedback_date) ? date('m-d-Y',strtotime($clientfeedback->feedback_date)) : '',['id'=>'feedback_date','class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>trans('messages.date'),'data-date-end-date'=>'0d'])!!}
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
                    {!! Form::label('feedback_mode',trans('messages.feedback').' Mode',[])!!}*
                    {!! Form::select('feedback_mode', [ 'Email' => 'Email','Call'=>'Call','Communication Tool'=>'Communication Tool','One on One'=>'One on One','Other'=>'Other'], null, ['class' => 'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('feedback_department',trans('messages.feedback').' Department',[])!!}*
                    {!! Form::select('feedback_department', ['F&A'=>'F&A','Ft' => 'Ft','Ht'=>'Ht','Ad Hoc'=>'Ad Hoc'], null, ['class' => 'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"]) !!}
                </div>                  
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('client_response','Client`s response received ? ',[])!!} *
                    </br>
                    <input type="radio" name="client_response" id='feedback_yes' {{ isset($clientfeedback->client_response) ? $clientfeedback->client_response == 1 ? 'checked' : '' : '' }}  value="1"> <label for='feedback_yes'  style="margin: 0 5px 0 0;">Yes</label>
                    <input type="radio" name="client_response" id='feedback_no' {{ isset($clientfeedback->client_response) ? $clientfeedback->client_response == 0 ? 'checked' : '' : '' }} value="0"> <label for='feedback_no'  style="margin: 0 5px 0 5px;">No</label>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row div_feedback div_feedback_yes" @if(isset($clientfeedback->client_response) && $clientfeedback->client_response ==1 ) style="display:block;" @else  style="display:none;" @endif >
    <div class="col-md-5">
        <div class="form-group">
            {!! Form::label('feedback',trans('messages.feedback'),[])!!}*
            </br>
            <input type="radio" name="feedback" id='feedback_excellent' value="Excellent"  {{ isset($clientfeedback->feedback) ? $clientfeedback->feedback === 'Excellent' ? 'checked' : '' : '' }}   > <label for='feedback_excellent'  style="margin: 0 5px 0 0;">Excellent</label>
            <input type="radio" name="feedback" id='feedback_good' value="Good"  {{ isset($clientfeedback->feedback) ? $clientfeedback->feedback === 'Good' ? 'checked' : '' : '' }}> <label for='feedback_good'  style="margin: 0 5px 0 5px;">Good</label>
            <input type="radio" name="feedback" id='feedback_average' value="Average" {{ isset($clientfeedback->feedback) ? $clientfeedback->feedback === 'Average' ? 'checked' : '' : '' }}> <label style="margin: 0 5px" for='feedback_average'>Average</label> 
            <input type="radio" name="feedback" id='feedback_poor' value="Poor" {{ isset($clientfeedback->feedback) ? $clientfeedback->feedback === 'Poor' ? 'checked' : '' : '' }}> <label style="margin: 0 5px 0 5px;" for='feedback_poor'>Poor</label>  

        </div>

        <div class="form-group">
            {!! Form::label('feed_back_type',trans('messages.feedback').' Type',[])!!}
            </br>
            <input type="radio" id='feedback_type_account' name="feed_back_type" style="margin: 0 2px 0 0;" value="1" {{ isset($clientfeedback->feed_back_type) ? $clientfeedback->feed_back_type == 1 ? 'checked' : '' : '' }}> <label for='feedback_type_account'>Account Feedback</label>
            <input type="radio" id='feedback_type_tax' name="feed_back_type" style="margin: 0 10px 0 5px;" value="2"  {{ isset($clientfeedback->feed_back_type) ? $clientfeedback->feed_back_type == 2 ? 'checked' : '' : '' }}>  <label for='feedback_type_tax'>Tax Feedback</label>
            <input type="radio" id='feedback_type_both' name="feed_back_type" style="margin: 0 5px"value="3"  {{ isset($clientfeedback->feed_back_type) ? $clientfeedback->feed_back_type == 3 ? 'checked' : '' : '' }}>  <label for='feedback_type_both'>Both Feedback </label>
        </div>
    </div>    
    <div class="col-sm-7">
        <div class="form-group">
            {!! Form::label('feedback_description',trans('messages.client').' '.trans('messages.feedback'),[])!!}*
            {!! Form::textarea('feedback_description',isset($clientfeedback->feedback_description) ? $clientfeedback->feedback_description : '',['size' => '30x15', 'class' => 'form-control summernote', 'placeholder' => trans('messages.description'),'data-height' => 100])!!}
        </div>
    </div>
</div>
<div class="row div_feedback div_feedback_no" @if(isset($clientfeedback->client_response) && $clientfeedback->client_response ==0 ) style="display:block;" @else  style="display:none;" @endif>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('followup_date01','Follow Up '.trans('messages.date').' 01',[])!!}
            {!! Form::input('text','followup_date01',isset($clientfeedback->followup_date01) ? date('m-d-Y',strtotime($clientfeedback->followup_date01)) : '',['id'=>'followup_date01','class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>trans('messages.date'),'data-date-end-date'=>'0d'])!!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('followup_date02','Follow Up '.trans('messages.date').' 02',[])!!}
            {!! Form::input('text','followup_date02',isset($clientfeedback->followup_date02) ? date('m-d-Y',strtotime($clientfeedback->followup_date02)) : '',['id'=>'followup_date02','class'=>'form-control datepicker','autocomplete'=>'off','placeholder'=>trans('messages.date'),'data-date-end-date'=>'0d'])!!}
        </div>
    </div>
</div>        
{!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-right']) !!}
