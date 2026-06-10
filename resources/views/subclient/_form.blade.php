                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            {!! Form::label('client_id',trans('messages.client'),[])!!}*
                            {!! Form::select('client_id', $option_clients,$client_id,['class'=>'form-control show-tick','title' => trans('messages.select_one')])!!}
                        </div>    
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            {!! Form::label('name',trans('messages.subclient').' '.trans('messages.name'),[])!!}*
                            <input type="text" class="form-control text-input" name="name" placeholder="{{trans('messages.subclient').' '.trans('messages.name')}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-success pull-right"><i class="fa fa-user"></i> {{trans('messages.create')}}</button>
                    </div>
                </div>