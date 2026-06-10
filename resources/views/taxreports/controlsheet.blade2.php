@extends('layouts.app')
@section('content')

<div class="box-info full">

    <h2><strong> {!! 'Controll Sheet'!!}</strong>
</div>   

<div class="box-info full">
    <table  style="width: 100%;" id="client_data" class="table table-bordered" >
        <thead>
           <tr>
              <!-- 43 column-->
                <td ><input type="text" class="form-control" id="FirmNameFilter" placeholder="Filter Firm Name"></td>
                <td ><input type="text" class="form-control" id="CPANameFilter" placeholder="Filter CPA Name"></td>
                <td ><input type="text" class="form-control" id="ManagerFilter" placeholder="Filter Manager"> </td>
                <td ><input type="text" class="form-control" id="PointofContactFilter" placeholder="Filter Point of Contact "></td>
                <td ><input type="text" class="form-control" id="SRNoFilter" placeholder="Filter SR No."></td>
                <td ><input type="text" class="form-control" id="SubClientNameFilter" placeholder="Filter Sub Client Name"></td>
                <td ><input type="text" class="form-control" id="CommentsFilter" placeholder="Filter Comments"></td>
                <td ><input type="text" class="form-control" id="ReturnTypeFilter" placeholder="Filter Return Type"></td>
                <td ><input type="text" class="form-control" id="TaxYearFilter" placeholder="Filter Tax Year"></td>
                <td ><input type="text" class="form-control" id="ReceivedDateFilter" placeholder="Filter Received Date"></td>
                 <td ><input type="text" class="form-control" id="DueDateFilter" placeholder="Filter Due Date"></td>
               <!-- <td ><input type="text" class="form-control" id="RevisedDateFilter" placeholder="Filter Revised Date"></td>-->
                <td ><input type="text" class="form-control" id="StatusFilter" placeholder="Filter Status"></td>
                <td ><input type="text" class="form-control" id="Preparer1Filter" placeholder="Filter Documenter"></td>
                <td ><input type="text" class="form-control" id="Preparer1DateFilter" placeholder="Filter Documentation Date"></td>
                <td ><input type="text" class="form-control" id="Preparer1TimeFilter" placeholder="Filter Documentation Time"></td>
                <td ><input type="text" class="form-control" id="PreparerFilter" placeholder="Filter Preparer"></td>
                <td ><input type="text" class="form-control" id="PreparationDateFilter" placeholder="Filter Preparation Date"></td>
                <td ><input type="text" class="form-control" id="PreparationTimeFilter" placeholder="Filter Preparation Time"></td>
                <td ><input type="text" class="form-control" id="ReviewerFilter" placeholder="Filter Reviewer"></td>
                <td ><input type="text" class="form-control" id="ReviewDateFilter" placeholder="Filter Review Date"></td>
                <td ><input type="text" class="form-control" id="ReviewTimeFilter" placeholder="Filter Review Time"></td>
               
                <td ><input type="text" class="form-control" id="SenttoclientFilter" placeholder="Filter Sent to client"></td>
                <td ><input type="text" class="form-control" id="Sentto1stUpdateReceivedDateFilter" placeholder="Filter 1st Update Received Date"></td>
                <td ><input type="text" class="form-control" id="Sentto1stUpdatePreparationDateFilter" placeholder="Filter 1st Update Preparation Date"></td>
                <td ><input type="text" class="form-control" id="Sentto1stUpdatePreparationTimeFilter" placeholder="Filter 1st Update Preparation Time"></td>
                
                <td ><input type="text" class="form-control" id="1stUpdateReviewDateFilter" placeholder="Filter 1st Update Review Date"></td>
                <td ><input type="text" class="form-control" id="1stUpdateReviewTimeFilter" placeholder="Filter 1st Update Review Time"></td>
                <td ><input type="text" class="form-control" id="1stUpdateSenttoClientDateFilter" placeholder="Filter 1st Update Sent to Client Date"></td>
                <td ><input type="text" class="form-control" id="2ndUpdateReceivedDateFilter" placeholder="Filter 2nd Update Received Date"></td>
                <td ><input type="text" class="form-control" id="2ndUpdatePreparationDateFilter" placeholder="Filter 2nd Update Preparation Date"></td>
                <td ><input type="text" class="form-control" id="2ndUpdatePreparationTimeFilter" placeholder="Filter 2nd Update Preparation Time"></td>
                <td ><input type="text" class="form-control" id="2ndUpdateReviewDateFilter" placeholder="Filter 2nd Update Review Date"></td>
                <td ><input type="text" class="form-control" id="2ndUpdateReviewTimeFilter" placeholder="Filter 2nd Update Review Time"></td>
                <td ><input type="text" class="form-control" id="2ndUpdateSenttoClientDateFilter" placeholder="Filter 2nd Update Sent to Client Date"></td>
                <td ><input type="text" class="form-control" id="TATFilter" placeholder="Filter TAT"></td>
                <td ><input type="text" class="form-control" id="TAT-1Filter" placeholder="Filter TAT-1"></td>
                <td ><input type="text" class="form-control" id="TAT-2Filter" placeholder="Filter TAT-2"></td>
                <td ><input type="text" class="form-control" id="LastfollowupdateforONHOLDreturnsFilter" placeholder="Filter Last follow up date for ON HOLD returns"></td>
               <!-- <td ><input type="text" class="form-control" id="PreparationTimeFilter" placeholder="Filter Preparation Time"></td>
                <td ><input type="text" class="form-control" id="ReviewTimeFilter" placeholder="Filter Review Time"></td>-->
                <td ><input type="text" class="form-control" id="TotalTimeFilter" placeholder="Filter Total Time"></td>
        
            </tr>
            <tr>
                <th>Firm Name</th>
                <th>CPA Name</th>
                <th>Manager </th>
                <th>Point of Contact </th>
                <th>SR No.</th>
                <th>Sub Client Name</th>
                <th>Comments</th>
                <th>Return Type</th>
                <th>Tax Year</th>
                <th>Received Date</th>
                 <th>Due Date</th>
                <!--<th>Revised Date</th>-->
                <th>Status</th>
                <th>Documenter </th>
                <th>Documentation Date</th>
                <th>Documentation Time</th>
                <th>Preparer</th>
                <th>Preparation Date</th>
                <th>Preparation Time</th>
                <th>Reviewer</th>
                <th>Review Date</th>
                <th>Review Time</th>
               
               <th>Sent to client</th>
                <th>1st Update Received Date</th>
                <th>1st Update Preparation Date</th>
                <th>1st Update Preparation Time</th>
               
                <th>1st Update Review Date</th>
                <th>1st Update Review Time</th>
                <th>1st Update Sent to Client Date</th>
                <th>2nd Update Received Date</th>
                <th>2nd Update Preparation Date</th>
                <th>2nd Update Preparation Time</th>
                <th>2nd Update Review Date</th>
                <th>2nd Update Review Time</th>
                <th>2nd Update Sent to Client Date</th>
                <th>TAT</th>
                <th>TAT-1</th>
                <th>TAT-2</th>
                <th>Last follow up date for ON HOLD returns</th> 
                <!--<th>Preparation Time</th>
                <th>Review Time</th> -->
                <th>Total Time</th>
            </tr>
         
        </thead>
        <tbody>
        @foreach($rows as $row)
            <tr>
                <td>{{$row['firm_name']}}</td>
                <td>{{$row['cpa_name']}}</td>
                <td>{{$row['territoryHead']}} </td>
                <td>{{$row['manager']}} </td>
                <td>{{$row['task_id']}}</td>
                <td>{{$row['sub_client']}}</td>
                <td>{{strip_tags($row['comment'])}}</td>
                <td>{{$row['return_type']}}</td>
                <td>{{$row['tax_year']}}</td>
                <td>{{$row['receive_date']}}</td>
                <td>{{$row['due_date']}}</td>
                <!--<td>Revised Date</td>-->
                <td>{{$row['status']}}</td>
                <td>{{$row['user_documenter']}}</td>
                <td>{{$row['documenter_date']}}</td>
                <td>{{$row['document_time']}}</td>
                <td>{{$row['user_preparer']}}</td>
                <td>{{$row['preparer_date']}}</td>
                <td>{{$row['preparer_time']}}</td>
                <td>{{$row['review_user']}}</td>
                <td>{{$row['reviewer_date']}}</td>
                <td>{{$row['reviewer_time']}}</td>
                <td>{{$row['sent_to_client']}}</td>
                <td>{{$row['1st_update_received_date']}}</td>
                <td>{{$row['1st_update_preparation_date']}}</td>
                <td>{{$row['1st_update_preparation_time']}}</td>
                <td>{{$row['1st_update_review_date']}}</td>
                <td>{{$row['1st_update_review_time']}}</td>
                <td>{{$row['1st_updatesent_to_client_date']}}</td>
                <td>{{$row['2st_update_received_date']}}</td>
               <td>{{$row['2st_update_preparation_date']}}</td>
                <td>{{$row['2st_update_preparation_time']}}</td>
                <td>{{$row['2st_update_review_date']}}</td>
                <td>{{$row['2st_update_review_time']}}</td>
                <td>{{$row['2st_updatesent_to_client_date']}}</td>
                <td>{{$row['tat']}}</td>
                <td>{{$row['tat1']}}</td>
                <td>{{$row['tat2']}}</td>
                <td></td> 
         <!--  <td>preparation_time</td>
                <td>Review Time</td>-->
                <td>{{$row['total_time']}}</td>
            </tr>
        @endforeach
            
        </tbody>
    </table>    
</div>    

<script src="http://code.jquery.com/jquery-2.1.3.min.js" data-semver="2.1.3" data-require="jquery@*"></script>

<script src="//cdn.datatables.net/1.10.5/js/jquery.dataTables.min.js"></script>
<script>
   $(document).ready(function() {
    var table = $('#client_data').DataTable({
        scrollY: '800px',
        scrollX: true,
        scrollCollapse: true,
         dom: "<'row'<'col-sm-5 margin-left-10'li><'col-sm-5 pull-right margin-right-10'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-4 margin-left-10'B><'col-sm-6 pull-right margin-right-10'p>>",
                        buttons: [
                            {
                                extend:    'copyHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-files-o"></i>',
                                titleAttr: 'Copy'
                            },
                            {
                                extend:    'excelHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-file-excel-o"></i>',
                                titleAttr: 'Excel'
                            },
                            {
                                extend:    'csvHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-file-text-o"></i>',
                                titleAttr: 'CSV'
                            },
                            {
                                extend:    'pdfHtml5',
                                title: 'Client_Time_Entry',
                                text:      '<i class="fa fa-file-pdf-o"></i>',
                                titleAttr: 'PDF'
                            }
                        ],
        initComplete: function () {
            // Apply the column filters
            this.api().columns().every(function () {
                var column = this.th;
                var input = $('<input type="text" placeholder="Search...">')
                    
                    .on('keyup change', function () {
                        column.search($(this).val(), false, false).draw();
                    });
            });
        }
    });

    // You can also add specific filter behavior for each column if needed
    $('#FirmNameFilter').on('keyup', function () {
        table.columns(0).search(this.value).draw();
    });
    $('#CPANameFilter').on('keyup', function () {
        table.columns(1).search(this.value).draw();
    });
    $('#ManagerFilter').on('keyup', function () {
        table.columns(2).search(this.value).draw();
    });
    $('#PointofContactFilter').on('keyup', function () {
        table.columns(3).search(this.value).draw();
    });
    $('#SRNoFilter').on('keyup', function () {
        table.columns(4).search(this.value).draw();
    });
    $('#SubClientNameFilter').on('keyup', function () {
        table.columns(5).search(this.value).draw();
    });
    $('#CommentsFilter').on('keyup', function () {
        table.columns(6).search(this.value).draw();
    });
    $('#ReturnTypeFilter').on('keyup', function () {
        table.columns(7).search(this.value).draw();
    });
    $('#TaxYearFilter').on('keyup', function () {
        table.columns(8).search(this.value).draw();
    });
    $('#ReceivedDateFilter').on('keyup', function () {
        table.columns(9).search(this.value).draw();
    });
    $('#RevisedDateFilter').on('keyup', function () {
        table.columns(10).search(this.value).draw();
    });
    $('#StatusFilter').on('keyup', function () {
        table.columns(11).search(this.value).draw();
    });
    $('#Preparer1Filter').on('keyup', function () {
        table.columns(12).search(this.value).draw();
    });
    $('#Preparer1DateFilter').on('keyup', function () {
        table.columns(13).search(this.value).draw();
    });
    $('#Preparer1TimeFilter').on('keyup', function () {
        table.columns(14).search(this.value).draw();
    });
    $('#PreparerFilter').on('keyup', function () {
        table.columns(15).search(this.value).draw();
    });
    $('#PreparationDateFilter').on('keyup', function () {
        table.columns(16).search(this.value).draw();
    });
    $('#PreparationTimeFilter').on('keyup', function () {
        table.columns(17).search(this.value).draw();
    });
    $('#ReviewerFilter').on('keyup', function () {
        table.columns(18).search(this.value).draw();
    });
    $('#ReviewDateFilter').on('keyup', function () {
        table.columns(19).search(this.value).draw();
    });
    $('#ReviewTimeFilter').on('keyup', function () {
        table.columns(20).search(this.value).draw();
    });
    $('#DueDateFilter').on('keyup', function () {
        table.columns(21).search(this.value).draw();
    });
    $('#SenttoclientFilter').on('keyup', function () {
        table.columns(22).search(this.value).draw();
    });
    $('#Sentto1stUpdateReceivedDateFilter').on('keyup', function () {
        table.columns(23).search(this.value).draw();
    });
    $('#Sentto1stUpdatePreparationDateFilter').on('keyup', function () {
        table.columns(24).search(this.value).draw();
    });
    $('#Sentto1stUpdatePreparationTimeFilter').on('keyup', function () {
        table.columns(25).search(this.value).draw();
    });
    $('#1stUpdateReviewDateFilter').on('keyup', function () {
        table.columns(26).search(this.value).draw();
    });
    $('#1stUpdateReviewTimeFilter').on('keyup', function () {
        table.columns(27).search(this.value).draw();
    });
    $('#1stUpdateSenttoClientDateFilter').on('keyup', function () {
        table.columns(28).search(this.value).draw();
    });
    $('#2ndUpdateReceivedDateFilter').on('keyup', function () {
        table.columns(29).search(this.value).draw();
    });
    $('#2ndUpdatePreparationDateFilter').on('keyup', function () {
        table.columns(30).search(this.value).draw();
    });
    $('#2ndUpdatePreparationTimeFilter').on('keyup', function () {
        table.columns(31).search(this.value).draw();
    });
    $('#2ndUpdateReviewDateFilter').on('keyup', function () {
        table.columns(32).search(this.value).draw();
    });
    $('#2ndUpdateReviewTimeFilter').on('keyup', function () {
        table.columns(33).search(this.value).draw();
    });
    $('#2ndUpdateSenttoClientDateFilter').on('keyup', function () {
        table.columns(34).search(this.value).draw();
    });
    $('#TATFilter').on('keyup', function () {
        table.columns(35).search(this.value).draw();
    });
    $('#TAT-1Filter').on('keyup', function () {
        table.columns(36).search(this.value).draw();
    });
    $('#TAT-2Filter').on('keyup', function () {
        table.columns(37).search(this.value).draw();
    });
    $('#LastfollowupdateforONHOLDreturnsFilter').on('keyup', function () {
        table.columns(38).search(this.value).draw();
    });
    $('#PreparationTimeFilter').on('keyup', function () {
        table.columns(39).search(this.value).draw();
    });
    $('#ReviewTimeFilter').on('keyup', function () {
        table.columns(40).search(this.value).draw();
    });
    $('#ReviewTimeFilter').on('keyup', function () {
        table.columns(41).search(this.value).draw();
    });
    $('#TotalTimeFilter').on('keyup', function () {
        table.columns(42).search(this.value).draw();
    });
    
});

</script>  


@stop