@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.skill').' '.trans('messages.pending').' '.trans('messages.approve') !!}</li>
		</ul>
	@stop
	
	@section('content')
    <div class="row">
       

        <div class="col-sm-12">
            <div class="box-info full">
                <div style="text-align: end;padding: 0 11px 0 0;margin: 0 0 -42px;">
                    <span style="margin: 17px;font-weight:bold;"> <input class="form-check-input" type="checkbox" id="master">&nbsp;&nbsp;Check All Skills</span><button style="margin-bottom: 10px;margin-top: 7px;margin-right:4px;" class="btn btn-primary approve_all" data-url="{{ url('skill-approve/ApproveAll') }}">Approve All Selected</button><button style="margin-bottom: 10px;margin-top: 7px;" class="btn btn-primary reject_all" data-url="{{ url('skill-approve/rejectAll') }}">Reject All Selected</button>    
                </div>
                <div >
                <h2><strong>{!! trans('messages.list_all') !!}</strong> {!! trans('messages.skill').' '.trans('messages.pending').' '.trans('messages.approve')!!}</h2>
               </div>
                @include('global.datatable',['table' => $table_data['skill-approve-table']])
            </div>
        </div>
    </div>    
	@stop
	 @push('push_scripts')
    <script type="text/javascript">  
        $(document).ready(function () {  
      
            $('#master').on('click', function(e) {  
             if($(this).is(':checked',true))    
             {  
                $(".sub_chk").prop('checked', true);    
             } else {    
                $(".sub_chk").prop('checked',false);    
             }    
            });  
      
            $('.approve_all').on('click', function(e) {  
      
                var allVals = [];    
                $(".sub_chk:checked").each(function() {    
                    allVals.push($(this).attr('data-id'));  
                });    
      
                if(allVals.length <=0)    
                {    
                    alert("Please select employee skill.");    
                }  else {    
      
                    var check = confirm("Are you sure you want to approve this skill?");    
                    if(check == true){    
      
                        var join_selected_values = allVals.join(",");   
                     
                        $.ajax({  
                            url: $(this).data('url'),  
                            type: 'post',  
                            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},  
                            data: 'ids='+join_selected_values,  
                            success: function (data) {  
                                if (data['success']) {  
                                    $(".sub_chk:checked").each(function() {    
                                        $(this).parents("tr").remove();  
                                    });  
                                    alert(data['success']);  
                                    location.reload(true); 
                                } else if (data['error']) {  
                                    alert(data['error']);  
                                } else {  
                                    alert('Whoops Something went wrong!!');  
                                }  
                            },  
                            error: function (data) {  
                                alert(data.responseText); 
                            }  
                        });  
      
                      $.each(allVals, function( index, value ) {  
                          $('table tr').filter("[data-row-id='" + value + "']").remove();  
                      });  
                    }    
                }    
            });  
             //reject all skill

            $('.reject_all').on('click', function(e) {  
      
                    var allVals = [];    
                    $(".sub_chk:checked").each(function() {    
                        allVals.push($(this).attr('data-id'));  
                    });    

                    if(allVals.length <=0)    
                    {    
                        alert("Please select employee skill.");    
                    }  else {    

                        var check = confirm("Are you sure you want to reject this skill?");    
                        if(check == true){    

                            var join_selected_values = allVals.join(",");   
                        
                            $.ajax({  
                                url: $(this).data('url'),  
                                type: 'post',  
                                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},  
                                data: 'ids='+join_selected_values,  
                                success: function (data) {  
                                    if (data['success']) {  
                                        $(".sub_chk:checked").each(function() {    
                                            $(this).parents("tr").remove();  
                                        });  
                                        alert(data['success']);  
                                        location.reload(true); 
                                    } else if (data['error']) {  
                                        alert(data['error']);  
                                    } else {  
                                        alert('Whoops Something went wrong!!');  
                                    }  
                                },  
                                error: function (data) {  
                                    alert(data.responseText); 
                                }  
                            });  

                            $.each(allVals, function( index, value ) {  
                                $('table tr').filter("[data-row-id='" + value + "']").remove();  
                            });  
                        }    
                    }    
                });  
     
        });  
    </script>  
    	@endpush