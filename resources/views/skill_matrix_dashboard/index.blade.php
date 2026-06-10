@extends('layouts.app')

	@section('breadcrumb')
		<ul class="breadcrumb">
		    <li><a href="/home">{!! trans('messages.home') !!}</a></li>
		    <li class="active">{!! trans('messages.skill').' '.trans('messages.matrix').' '.trans('messages.dashboard') !!}</li>
		</ul>
	@stop
	
	@section('content')
         <div class="row">
            <div class="col-sm-12">
                <div class="box-info full">
                    <table  style="width: 100%;" id="employee_data" class="table table-bordered" >
                        <thead >
                            <tr style="background-color: rgb(90, 102, 134);color: #ffff">
                                     <!-- skill category -->
                                   
                                   <th colspan="2" style="text-align: center;">Category</th>
                                    @foreach ($skill_categorys as $skill_category)      
                                        @if($skill_category->skill_cat_name=='Bookkeeper')  
                                          <th colspan="13"  style="text-align: center;">{{$skill_category->skill_cat_name}}</th> 
                                        @elseif($skill_category->skill_cat_name=='Bookkeeper + Accountant')
                                          <th colspan="18" style="text-align: center;">{{$skill_category->skill_cat_name}}</th>
                                        @elseif($skill_category->skill_cat_name=='Accountant + Sr. Accountant')
                                          <th colspan="13" style="text-align: center;">{{$skill_category->skill_cat_name}}</th>
                                        @elseif($skill_category->skill_cat_name=='Sr. Accountant + Reviewer')
                                          <th colspan="2" style="text-align: center;">{{$skill_category->skill_cat_name}}</th>  
                                        @elseif($skill_category->skill_cat_name =='Reviewer + Controller')
                                         <th colspan="13" style="text-align: center;">{{$skill_category->skill_cat_name}}</th>    
                                        @elseif($skill_category->skill_cat_name =='Software Categories')
                                        <th colspan="22" style="text-align: center;">{{$skill_category->skill_cat_name}}</th>
                                        @endif            
                                    @endforeach 
                                      <!-- end skill category -->  
                            </tr>
                            <tr style="background-color: gray;color: #ffff">
                                 <!-- skill Roll -->
                               
                                <th colspan="2" style="text-align: center;">Role</th>
                                @foreach ($designations as $designation)            
                                    @if($designation->skill_des_name=='Account Staff')
                                    <th colspan="13" style="text-align: center;">{{$designation->skill_des_name}}</th> 
                                    @elseif($designation->skill_des_name=='Account Associate') 
                                    <th colspan="12" style="text-align: center;">{{$designation->skill_des_name}}</th> 
                                    @elseif($designation->skill_des_name=='Sr. Account Associate')  
                                    <th colspan="6" style="text-align: center;">{{$designation->skill_des_name}}</th> 
                                    @elseif($designation->skill_des_name=='Accounts Supervisor')  
                                    <th colspan="13" style="text-align: center;">{{$designation->skill_des_name}}</th>
                                    @elseif($designation->skill_des_name=='Asst. Account Manager')  
                                    <th colspan="2" style="text-align: center;">{{$designation->skill_des_name}}</th>
                                    @elseif($designation->skill_des_name=='Manager')  
                                    <th colspan="8" style="text-align: center;">{{$designation->skill_des_name}}</th>
                                    @elseif($designation->skill_des_name=='Sr. Account Manager')  
                                    <th colspan="5" style="text-align: center;">{{$designation->skill_des_name}}</th>
                                    @elseif($designation->skill_des_name=='Software Knowledge')  
                                    <th colspan="22" style="text-align: center;">{{$designation->skill_des_name}}</th>
                                    @endif                    
                                @endforeach 
                                 <!-- skill Roll -->
                            </tr> 
                            <tr style="background-color: lightslategray;color: #ffff;">
                                <!-- skill  -->
                               
                               <th style="text-align: center;height: 331px ;white-space: nowrap;"><div style="transform: translate(0px, 59px)rotate(270deg);width: 10px;margin: 182px  0 0 0;">Employee</div></th>
                               <th style="text-align: center;height: 331px ;white-space: nowrap;"><div style="transform: translate(0px, 59px)rotate(270deg);width: 10px;margin: 182px  0 0 0;">Employee Code</div></th>
                               @foreach($skills as $skill)
                               @foreach ($designations as $designation)
                                    @if($designation->skill_des_id==$skill->designation_id)
                                     <th style="text-align: center;height: 331px ;white-space: nowrap;"> <div style="transform: translate(0px, 59px)rotate(270deg);width: 10px;margin: 182px  0 0 0;"><span>{{$skill->skill_name}}</span></div></th>
                                    @endif         
                                 @endforeach
                               @endforeach    
                                <!-- skill  -->
                           </tr> 
                        </thead>
                        <tbody>            
                            
                            @php $i=0;@endphp
                            @foreach($users as $user)
                            <tr>
                                
                                <td style="text-align: center;"><div>{{$user['user_name']}}</div></td>
                                    <td style="text-align: center;"><div>{{$user['employee_code']}}</div></td> 
                               
                                        @foreach($skills as $skill)
                                                   @if($emp_skills[$i]['emp_id'] !='' &&$emp_skills[$i]['approved']==1)
                                                    <td style=" text-align: center;background:#dca0d3; color: #ffff; font-weight:bold;">
                                                      Y
                                                    </td>
                                                   @elseif($emp_skills[$i]['emp_id'] !='' &&$emp_skills[$i]['approved']==0)
                                                   <td style="text-align: center;background: #659bb6;color: #ffff;font-weight:bold;">
                                                     P   
                                                   </td>
                                                   @else
                                                   <td style="text-align: center;background: #cdcba5;color: #ffff;font-weight:bold;">
                                                     N
                                                   </td>
                                                   @endif
                                             @php $i++;@endphp
                                        @endforeach
                           </tr> 
                             @endforeach
                        </tbody> 
                    </table>   
                </div>
            </div>        
         </div>  
         <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
         <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
         <script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
         <script>
            $(document).ready( function () {
                  $('#employee_data').DataTable({
                        "ordering":false,
                        "sScrollX": '100%',
                        "fixedColumns": {
                            left:2,
                            },
                        dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
                            }
                        ],
                        columnDefs: [
                            {
                              targets: [1],visible: false                   
                            }
                        ],
                    });
             });
 
        </script>  
	@stop    