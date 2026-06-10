<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{{ $client_name }}</h4>
</div>
<div class="modal-body" >
    <div class="row" >
        {!! Form::open(['route' => 'client.assign-user-update','role' => 'form', 'class'=>'assign-user-form','id' => 'assign-user-form']) !!}
         
            <div class="col-md-6">
                <div class="form-group">
                    {!! Form::label('assign_user','Assign '.trans('messages.user'),[])!!}
                    {!! Form::select('assign_user_id[]', $users,$assigned_user,['class'=>'form-control show-tick','title' => trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true",'required'=>'required'])!!}
                </div>
                   <input type="hidden" name="client_id" value="{{ $client_id }}">
            </div>
            {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-left','style'=>'margin:23px;']) !!}
        {!! Form::close() !!}    
    </div>
    
       
        <table id="subclient-table" class="table table-bordered" style="width: 100%;">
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



