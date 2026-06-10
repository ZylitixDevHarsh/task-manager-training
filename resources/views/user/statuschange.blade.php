<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{!! $user->full_name_with_designation !!}</h4>
</div>
<div class="modal-body">
        {!! Form::open(['url' => url('change-user-status'),'role' => 'form', 'class'=>'user-status-change-form','id' => 'user-status-change-form']) !!}
                <div class="row">
                    
                        @if($userstatus != 'active')
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('due_date','User Deactive '.trans('messages.date'),[])!!}*
                                {!! Form::input('text','due_date',isset($user->due_date) ? date('m-d-Y',strtotime($user->due_date)) : '',['class'=>'form-control datepicker','placeholder'=>'User Deactive '.trans('messages.date')])!!}
                            </div>
                        @else
                        <div class="col-md-12">
                            <h4 class="text-center">Are your sure active this user? </h4>
                        @endif
                        <input type="hidden" name="user_id" value="{!! $user->id !!}" />
                        <input type="hidden" name="status" value="{!! $userstatus !!}" />
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-success pull-right"><i class="fa fa-lock"></i> Confirm </button>
                    </div>
                </div>
        {!! Form::close() !!}
</div>