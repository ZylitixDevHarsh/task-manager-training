<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
    <h4 class="modal-title">{{ $user_name }}</h4>
</div>
<div class="modal-body" >
    <div class="row" >
        {!! Form::open(['route' => 'user.assign-client-update','role' => 'form', 'class'=>'assign-client-form','id' => 'assign-client-form']) !!}
         
            <div class="col-md-6">
                <div class="form-group">
                    {!! Form::label('assign_client','Assign '.trans('messages.client'),[])!!}
                    {!! Form::select('assign_client_id[]', $clients,$assigned_client,['class'=>'form-control show-tick','title' => trans('messages.select_one'),'multiple' => 'multiple','data-actions-box' => "true",'required'=>'required'])!!}
                </div>
                   <input type="hidden" name="user_id" value="{{ $user_id }}">
            </div>
            {!! Form::submit(isset($buttonText) ? $buttonText : trans('messages.save'),['class' => 'btn btn-primary pull-left','style'=>'margin:23px;']) !!}
        {!! Form::close() !!}    
    </div>
    
       
        <table id="subclient-table" class="table table-bordered" style="width: 100%;">
            <thead>
                <tr>
                    <th>{!! 'Assigned '.trans('messages.client')!!}</th>
                </tr>
            </thead>
            <tbody>
                @for($i=0;$i<count($assigned_client_name);$i++)
                <tr>
                    <td>{{ $assigned_client_name[$i] }}</td>			        
                </tr>   
            @endfor
            </tbody>
        </table>

    
</div>



