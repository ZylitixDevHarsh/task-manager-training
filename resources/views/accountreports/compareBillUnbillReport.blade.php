@extends('layouts.app')
@section('content')

<link rel="Stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.15/themes/base/jquery-ui.css" />

<div class="box-info full">
    <h2><strong> {!! trans('messages.bill_unbill_list') !!}</strong>
</div> 
<div class="tab-content"> 
                <div class="box-info">       
                            
                    <div>
                        <form name="compare-bill-unbill-datewise" id="bill-unbill-datewise" method="get" data-submit = "noAjax"  action="{{url('compare-bill-unbill-report')}}" onsubmit="return validateForm();">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('team_leader','Team Leader',[])!!}*
					               	    {!! Form::select('team_leader', $teamleaders,isset($team_leader) ? $team_leader : '',['class'=>'form-control show-tick','title' => trans('messages.select_one'),'data-actions-box' => "true"])!!}
                                    </div>
                                </div>
                                <div class="col-md-3" >
                                    <div class="form-group">
                                        <label for="start_date_range">{{'Current Date Range'}}</label>
                                        <div class="input-daterange input-group">
                                            <input type="text" class="input-sm form-control" name="current_start" autocomplete="off" id='current_start' value="{{ $select_start_date }}" >
                                            <span class="input-group-addon">to</span>
                                            <input type="text" class="input-sm form-control" autocomplete="off" name="current_end" id='current_end' value="{{ $select_end_date }}" >
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="start_date_range">{{'Previous Date Range'}}</label>
                                        <div class="input-daterange input-group">
                                            <input type="text" class="input-sm form-control" name="previous_start" autocomplete="off" id='previous_start' value="{{ $previous_start_date }}" >
                                            <span class="input-group-addon">to</span>
                                            <input type="text" class="input-sm form-control" autocomplete="off" name="previous_end" id='previous_end'  value="{{ $previous_end_date }}" >
                                        </div>
                                    </div>
                                </div>
                               <div class="col-md-2 form-group" style="margin: 17px -142px 0 -15px;">
                                    <input type="submit" value="Compare" class="btn-primary btn" />
                                </div>
                                <div class="col-md-3" style="margin: 17px -300px 0 -15px;">
                                    
                                    <div class="form-group">
                                        <input type="button" value="Weekly" id='weekly' class="btn-primary btn" />
                                    </div>
                                    <div class="form-group">
                                        <input type="button" value="Monthly" id='monthly' class="btn-primary btn" />
                                    </div>
                                    <div class="form-group">
                                        <input type="button" value="Yearly" id='yearly' class="btn-primary btn" />
                                    </div>
                                </div>
                                <div class="col-md-3" style="margin: 17px -300px 0 -15px;">
                                    <div class="form-group">
                                        <input type="button" value="Today" id='daily' class="btn-primary btn" />
                                    </div>
                                    <div class="form-group">
                                        <input type="button" value="Month To Date" id='month_to_date' class="btn-primary btn" />
                                    </div>
                                    <div class="form-group">
                                        <input type="button" value="Year To Date" id='year_to_date' class="btn-primary btn" />
                                    </div>
                                    
                                </div>
                            </div>                             
                        </form>
                    </div>

                    </h2>
                </div>  

                <div class="box-info">
                    <div class="box-info full" style="text-align: center;">
                        <h5><strong> {{ 'Billable - Non-billable Hours' }}</strong></h5>
                    </div>   
                    <table  style="width: 100%; text-align:center;" id="employee_data" class="table" >
                        <thead >
                            <tr>
                                <th style="text-align: center;">Employee Code</th>
                                <th style="text-align: center;">Employee Name</th> 
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Joining Date</th>
                                <th style="text-align: center;">Department</th>
                                <th style="text-align: center;">Location</th>
                                <th style="text-align: center;">Billable (Current)</th>
                                <th style="text-align: center;">Non-billable (Current)</th>  
                                <th style="text-align: center;">Billable (Previous)</th>
                                <th style="text-align: center;">Non-billable (Previous)</th> 
                                
                            </tr>
                        </thead>
                        <tbody>
                             @php 
                                  $billed=0;
                                  $unbilled=0;
                                  $prevoius_billed=0;
                                  $prevoius_unbilled=0;
                              @endphp
                              @foreach($current_user_datas as $current_user_data)
                                <tr>
                                    <td>{{ $current_user_data['employee_code']}}</td>
                                    <td>{{ $current_user_data['emp_name']}}</td>
                                    <td>{{ $current_user_data['user_status']}}</td>
                                    <td>{{ $current_user_data['join_date']}}</td>
                                    <td>{{ $current_user_data['department']}}</td>
                                    <td>{{ $current_user_data['locations']}}</td>
                                    <td>{{ $current_user_data['billed']}}</td>
                                    <td>{{ $current_user_data['unbilled']}}</td>
                                    <td>{{ $current_user_data['prevoius_billed']}}</td>
                                    <td>{{ $current_user_data['prevoius_unbilled']}}</td>
                                    <td></td>
                                </tr>
                                
                               @php 
                                     $billed +=$current_user_data['billed'];
                                     $unbilled +=$current_user_data['unbilled'];
                                     $prevoius_billed +=$current_user_data['prevoius_billed'];
                                     $prevoius_unbilled +=$current_user_data['prevoius_unbilled'];
                                @endphp
                              @endforeach
                               <tr>
                                    <td colspan="5"></td>
                                    <td>Total</td>
                                    <td>{{$billed }}</td>
                                    <td>{{$unbilled }}</td>
                                    <td>{{$prevoius_billed }}</td>
                                    <td>{{$prevoius_unbilled }}</td>
                              </tr> 
                       
                        </tbody>
                    </table> 
                </div>   
               
 <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
 <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
 <script src="//cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>

        <script>

        function validateForm() {
           
            let x = document.forms["compare-bill-unbill-datewise"]["current_start"].value;
            let y = document.forms["compare-bill-unbill-datewise"]["current_end"].value;
            let z = document.forms["compare-bill-unbill-datewise"]["team_leader"].value;
            
           
          
                    if (x == "") {
                        alert("Date Must Be Filled Out");
                        return false;
                    }
                    else if (y == "") {
                        alert("Date Must Be Filled Out");
                        return false;
                    }
                    else if (z == "") {
                        alert("Team Leader Must Be Select");
                        return false;
                    }

            }

            function addDays(date, days) {
                const newDate = new Date(date);
                newDate.setDate(date.getDate() + days);
                return newDate;
            }
            function minusDays(date, days) {
                const newDate = new Date(date);
                newDate.setDate(date.getDate() - days);
                return newDate;
            }

            function startOfWeek(date)
            {
                var diff = date.getDate() - date.getDay() + (date.getDay() === 0 ? -6 : 1);
                return new Date(date.setDate(diff));
            }
            
              function formatDate(date) {
              
              const year = date.getFullYear();
              const month = String(date.getMonth() + 1).padStart(2, '0');
              const day = String(date.getDate()).padStart(2, '0');
              return [month, day,year].join('-');
            }
                $("#weekly").click(function(event) { 
     
                    // Number of days that we want to add to the current date
                    const days = 6;

                    // Get the current date
                    let todayDate = new Date();
                    let current_start=formatDate(startOfWeek(todayDate));
                    $('#current_start').val(current_start); 
                   
                    // Function call to add days
                    let endDate = addDays(startOfWeek(todayDate), days);
                    let current_end=formatDate(endDate);
                    $('#current_end').val(current_end); 

                     // Function call to minus days
                    const lastweekday=7;
                     let previousDate = minusDays(startOfWeek(todayDate), lastweekday);
                      previousDate1=formatDate(previousDate);
                     $('#previous_start').val(previousDate1);
                     
                     let previousendDate = addDays(startOfWeek(previousDate), days);
                     
                     previousendDate=formatDate(previousendDate);
                      
                    $('#previous_end').val(previousendDate);

                }); 

                $("#monthly").click(function(event) { 
      
                        let no_of_months = 1;
                        

                        let date = new Date();
                        let current_start = new Date(date.getFullYear(), date.getMonth(), 1);
                        let current_end = new Date(date.getFullYear(), date.getMonth() + 1, 0);
    
                         current_start=formatDate(current_start);
                         current_end=formatDate(current_end);
                         
                        $('#current_start').val(current_start); 
                        $('#current_end').val(current_end); 

                      
                        let previous_start = new Date(date.getFullYear(), date.getMonth() -1, 1)
                        let previous_end = new Date(date.getFullYear(), date.getMonth(), 0);
                        
                        previous_start=formatDate(previous_start);
                        previous_end=formatDate(previous_end);
                        
                        $('#previous_start').val(previous_start); 
                        $('#previous_end').val(previous_end);
                });

                $("#yearly").click(function(event) { 

                        let no_of_days = 30;
                        let date = new Date();
                   
                        let current_start = new Date(date.getFullYear(), 0);
                        let current_end = new Date(new Date().getFullYear(), 11, 31)
                        
                         current_start=formatDate(current_start);
                         current_end=formatDate(current_end);
                         
                        $('#current_start').val(current_start); 
                        $('#current_end').val(current_end); 
                          
                        let previous_start = new Date(date.getFullYear(), -12);
                        let previous_end = new Date(previous_start.getFullYear(), 11, 31)
                       
                        previous_start=formatDate(previous_start);
                        previous_end=formatDate(previous_end);
                        
                        $('#previous_start').val(previous_start); 
                        $('#previous_end').val(previous_end);
                });
                
                 $("#daily").click(function(event) { 

                    let current_start = new Date();
                    let current_end = new Date()
                     
                    current_start=formatDate(current_start);
                    current_end=formatDate(current_end);
                   
                    $('#current_start').val(current_start); 
                    $('#current_end').val(current_end);
                    
                    let previous_start = new Date()
                    previous_start.setDate(previous_start.getDate() - 1)
                    previous_start=formatDate(previous_start);

                    $('#previous_start').val(previous_start); 
                    $('#previous_end').val(previous_start);
                });

                $("#month_to_date").click(function(event) { 

                    let date = new Date();
                    const previous_day = String(date.getDate()).padStart(2, '0')-1;
                    let current_start = new Date(date.getFullYear(), date.getMonth(), 1);
                   
                    current_start=formatDate(current_start);
                    current_end=formatDate(date);
                    
                    $('#current_start').val(current_start); 
                    $('#current_end').val(current_end); 

                   /* let previous_start = new Date(date.getFullYear(), date.getMonth() -1, 1)
                    previous_start=formatDate(previous_start);
                    $('#previous_start').val(previous_start);

                    let previous_end = new Date(date.getFullYear(), date.getMonth() -1, 1)
                    previous_end.setDate(previous_end.getDate() + previous_day)
                    previous_end=formatDate(previous_end);*/

                    let previous_start = new Date(date.getFullYear(), date.getMonth() -1, 1)
                    let previous_end = new Date(date.getFullYear(), date.getMonth(), 0);
                        
                    previous_start=formatDate(previous_start);
                    previous_end=formatDate(previous_end);
                    $('#previous_start').val(previous_start);   
                    $('#previous_end').val(previous_end);                            
                });

                $("#year_to_date").click(function(event) { 
                    let date = new Date();
                   
                   
                    let current_start = new Date(date.getFullYear(), 0);
                    current_start=formatDate(current_start);
                    current_end=formatDate(date);
                    
                   $('#current_start').val(current_start); 
                   $('#current_end').val(current_end); 
                     
                   /*let previous_start = new Date(date.getFullYear(), -12);
                   const previous_end_year = previous_start.getFullYear();
                   
                   previous_start=formatDate(previous_start);

                    const previous_end_month = String(date.getMonth() + 1).padStart(2, '0');                
                    const previous_end_day = String(date.getDate()).padStart(2, '0');

                    let previous_end=previous_end_month+"-"+previous_end_day+"-"+previous_end_year;*/
                    let previous_start = new Date(date.getFullYear(), -12);
                    let previous_end = new Date(previous_start.getFullYear(), 11, 31)
                       
                    previous_start=formatDate(previous_start);
                    previous_end=formatDate(previous_end);
                        
                    $('#previous_start').val(previous_start); 
                    $('#previous_end').val(previous_end);
                });

             $(document).ready( function () {
                  $('#employee_data').DataTable({
                        "ordering":false,
                        "sScrollX": '100%',
                        "pageLength": 50,
                     
                        //'responsive': true,
                        dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                title: 'Billable_NonBillable_Report',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
                            }
                        ],
                        columnDefs: [
                            {
                                targets:[10],
                                visible: false
                                
                            }
                        ],
                     
                    });
             });

             
           
        </script>    
@stop