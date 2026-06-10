@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Home</h1>
<link rel="Stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.15/themes/base/jquery-ui.css" />
      <link rel="Stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.15/themes/base/jquery-ui.css" />
  <style>
  .switch-blue {
  position: relative;
  display: inline-block;
  width: 48px;
  height: 22px;
}

.switch-blue input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider-blue {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  transition: 0.4s;
  border-radius: 34px;
}

.slider-blue:before {
  position: absolute;
  content: "";
  height: 17px;
  width: 17px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}

.switch-blue input:checked + .slider-blue {
  background-color: #2196F3; /* blue when active */
}

.switch-blue input:checked + .slider-blue:before {
  transform: translateX(24px);
}

/* Optional subtle shadow for the toggle knob */
.slider-blue:before {
  box-shadow: 0 0 2px rgba(0,0,0,0.3);
}

  </style>  
<ul class="nav nav-tabs">
    @if($getAccountAccessType==1 || $getAccountAccessType==3)<li {!! ($getAccountAccessType==1 || $getAccountAccessType==3 ) ? 'class="active"' : ''; !!}><a href="#task-account" class="btn btn-primary btn-lg" data-toggle="tab"><i class="fa fa-tasks"></i> Account</a></li> @endif
    @if($getAccountAccessType==2 || $getAccountAccessType==3)<li {!! ($getAccountAccessType==2) ? 'class="active"' : ''; !!}  ><a href="#task-tax" class="btn btn-primary btn-lg" data-toggle="tab"><i class="fa fa-tasks"></i> Tax </a></li>@endif
</ul>

<div class="tab-content">
    <div class="tab-pane animated  fadeInRight {!! ($getAccountAccessType==1 || $getAccountAccessType==3 ) ? ' active ' : ''; !!}" id="task-account">
        @if($getAccountAccessType==1 || $getAccountAccessType==3)
        <div class="row">
            <div class="col-md-12">
                 
             <div class="row">
                <div class="col-sm-12 col-xs-12">
                <div class="row">
                @if(defaultRole()) 
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-tasks fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="total_task_count">{!! ( count($taskcounts)) ? $taskcounts['total_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.total').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x warning"></i>
                                  <i class="fa fa-battery-half fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="pending_task_count">{!! ( count($taskcounts)) ? $taskcounts['pending_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.pending').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x danger"></i>
                                  <i class="fa fa-fire fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="overdue_task_count">{!! ( count($taskcounts)) ? $taskcounts['overdue_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.overdue').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x success"></i>
                                  <i class="fa fa-battery-full fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="complete_task_count">{!! ( count($taskcounts)) ? $taskcounts['complete_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.complete').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x warning"></i>
                                  <i class="fa fa-user-plus fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="unassigned_task_count"> {!! ( count($taskcounts)) ? $taskcounts['unassigned_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.unassigned').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-user fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="owned_task_count"> {!! ( count($taskcounts)) ? $taskcounts['owned_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.owned').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
            @else 
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x info"></i>
                                  <i class="fa fa-tasks fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="total_task_count"> {!! ( count($taskcounts)) ? $taskcounts['total_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.total').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x warning"></i>
                                  <i class="fa fa-battery-half fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="pending_task_count"> {!! ( count($taskcounts)) ? $taskcounts['pending_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.pending').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x danger"></i>
                                  <i class="fa fa-fire fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="overdue_task_count"> {!! ( count($taskcounts)) ? $taskcounts['overdue_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.overdue').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-6">
                        <div class="box-info">
                            <div class="icon-box">
                                <span class="fa-stack">
                                  <i class="fa fa-circle fa-stack-2x success"></i>
                                  <i class="fa fa-battery-full fa-stack-1x fa-inverse"></i>
                                </span>
                            </div>
                            <div class="text-box">
                                <h3 id="complete_task_count"> {!! ( count($taskcounts)) ? $taskcounts['complete_task_count'] : 0; !!}</h3>
                                <p>{{trans('messages.complete').' '.trans('messages.task')}}</p>
                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>
                @endif 
                </div>
            </div>
           
            </div>    
                
            </div>
           
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="box-info full ajax-tab-div">
                    <ul class="nav nav-tabs nav-justified">
                         <li ><a href="#reviewer-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-star"></i> {!! 'Reviewer Task' !!}</a></li>
                      <li ><a href="#starred-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-star"></i> {!! trans('messages.today').' '.trans('messages.delivery') !!}</a></li>
                      <li class="active"><a href="#pending-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-battery-half"></i> {!! 'Progress '.trans('messages.task') !!}</a></li>
                      <li><a href="#overdue-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-fire"></i> {!! trans('messages.overdue').' '.trans('messages.task') !!}</a></li>
                      <li><a href="#owned-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-user"></i> {!! trans('messages.owned').' '.trans('messages.task') !!}</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane animated  fadeInRight" id="reviewer-task-tab">
                            <div class="user-profile-content custom-scrollbar">
                                <div class="table-responsive">
                                    <table data-sortable class="table table-bordered table-hover table-striped " id="task-reviewer-table" data-source="/task/fetch" data-extra="&type=reviewer">
                                        <thead>
                                            <tr>
                                                <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                                <th>{!! 'Review Required' !!}</th>
                                                <th>{!! trans('messages.title') !!}</th>
                                                <th>{!! trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.status') !!}</th>
                                                <th>{!! trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                                <th>{!! trans('messages.priority') !!}</th>
                                                <th>{!! trans('messages.period').' '.trans('messages.end').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                                <th>Spending Hrs</th>
                                                <th>Job Hrs</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr><td colspan="12" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane animated  fadeInRight" id="starred-task-tab">
                            <div class="user-profile-content custom-scrollbar">
                                <div class="table-responsive">
                                    <table data-sortable class="table table-bordered table-hover table-striped " id="task-starred-table" data-source="/task/fetch" data-extra="&type=starred">
                                        <thead>
                                            <tr>
                                                <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                                <th>{!! trans('messages.title') !!}</th>
                                                <th>{!! trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.status') !!}</th>
                                                <th>{!! trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                                <th>{!! trans('messages.priority') !!}</th>
                                                <th>{!! trans('messages.period').' '.trans('messages.end').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                                <th>Spending Hrs</th>
                                                <th>Job Hrs</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr><td colspan="12" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane animated active fadeInRight" id="pending-task-tab">
                            <div class="user-profile-content custom-scrollbar">
                                <div class="table-responsive">
                                    <table data-sortable class="table table-bordered table-hover table-striped " id="task-pending-table" data-source="/task/fetch" data-extra="&type=pending">
                                        <thead>
                                            <tr>
                                                <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                                <th>{!! trans('messages.title') !!}</th>
                                                <th>{!! trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.status') !!}</th>
                                                <th>{!! trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                                <th>{!! trans('messages.priority') !!}</th>
                                                <th>{!! trans('messages.period').' '.trans('messages.end').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                                <th>Spending Hrs</th>
                                                <th>Job Hrs</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <tr><td colspan="12" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane animated fadeInRight" id="overdue-task-tab">
                            <div class="user-profile-content custom-scrollbar">
                                <div class="table-responsive">
                                    <table data-sortable class="table table-bordered table-hover table-striped " id="task-overdue-table" data-source="/task/fetch" data-extra="&type=overdue">
                                        <thead>
                                            <tr>
                                                <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                                <th>{!! trans('messages.title') !!}</th>
                                                <th>{!! trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.status') !!}</th>
                                                <th>{!! trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                                <th>{!! trans('messages.priority') !!}</th>
                                                <th>{!! trans('messages.period').' '.trans('messages.end').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                                <th>Spending Hrs</th>
                                                <th>Job Hrs</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <tr><td colspan="12" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane animated fadeInRight" id="owned-task-tab">
                            <div class="user-profile-content custom-scrollbar">
                                <div class="table-responsive">
                                    <table data-sortable class="table table-bordered table-hover table-striped " id="task-owned-table" data-source="/task/fetch" data-extra="&type=owned">
                                        <thead>
                                            <tr>
                                                <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                                <th>{!! trans('messages.title') !!}</th>
                                                <th>{!! trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                                <th>{!! trans('messages.status') !!}</th>
                                                <th>{!! trans('messages.task').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                                <th>{!! trans('messages.priority') !!}</th>
                                                <th>{!! trans('messages.period').' '.trans('messages.end').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                                <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                                <th>Spending Hrs</th>
                                                <th>Job Hrs</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <tr><td colspan="12" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
         @endif
    </div>

    <div class="tab-pane animated  fadeInRight {!! ($getAccountAccessType==2) ? ' active ' : ''; !!}" id="task-tax">
           <!-- tax task count -->
   @if($getAccountAccessType==2 || $getAccountAccessType==3)
   <div class="row">
    <div class="col-md-12">
        
        <div class="row">
        @if(defaultRole()) 
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x info"></i>
                          <i class="fa fa-tasks fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_total_task_count"> {!! ( count($taxtaskcounts)) ? $taxtaskcounts['total_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.total').' '.trans('messages.taxtask')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x warning"></i>
                          <i class="fa fa-battery-half fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_pending_task_count">{!! ( count($taxtaskcounts)) ? $taxtaskcounts['pending_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.pending').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x danger"></i>
                          <i class="fa fa-fire fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_overdue_task_count">{!! ( count($taxtaskcounts)) ? $taxtaskcounts['overdue_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.overdue').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x success"></i>
                          <i class="fa fa-battery-full fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_complete_task_count"> {!! ( count($taxtaskcounts)) ? $taxtaskcounts['complete_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.complete').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x warning"></i>
                          <i class="fa fa-user-plus fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_unassigned_task_count">{!! ( count($taxtaskcounts)) ? $taxtaskcounts['unassigned_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.unassigned').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x info"></i>
                          <i class="fa fa-user fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_owned_task_count"> {!! ( count($taxtaskcounts)) ? $taxtaskcounts['owned_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.owned').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
    @else 
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x info"></i>
                          <i class="fa fa-tasks fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_total_task_count"> {!! ( count($taxtaskcounts)) ? $taxtaskcounts['total_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.total').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x warning"></i>
                          <i class="fa fa-battery-half fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_pending_task_count"> {!! ( count($taxtaskcounts)) ? $taxtaskcounts['pending_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.pending').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x danger"></i>
                          <i class="fa fa-fire fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_overdue_task_count">{!! ( count($taxtaskcounts)) ? $taxtaskcounts['overdue_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.overdue').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
            <div class="col-sm-4 col-xs-6">
                <div class="box-info">
                    <div class="icon-box">
                        <span class="fa-stack">
                          <i class="fa fa-circle fa-stack-2x success"></i>
                          <i class="fa fa-battery-full fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
                    <div class="text-box">
                        <h3 id="tax_complete_task_count">{!! ( count($taxtaskcounts)) ? $taxtaskcounts['complete_task_count'] : 0; !!}</h3>
                        <p>{{trans('messages.complete').' '.trans('messages.task')}}</p>
                    </div>
                    <div class="clear"></div>
                </div>
            </div>
        @endif 
        </div>
    </div>
    
    </div>
       
    <div class="row">
        <div class="col-md-12">
            <div class="box-info full ajax-tab-div">
                <ul class="nav nav-tabs nav-justified">
                <li class="active"><a href="#tax-starred-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-star"></i> {!! trans('messages.today').' '.trans('messages.delivery') !!}</a></li>
                <li ><a href="#tax-pending-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-battery-half"></i> {!! trans('messages.pending').' '.trans('messages.taxtask') !!}</a></li>
                <li><a href="#tax-overdue-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-fire"></i> {!! trans('messages.overdue').' '.trans('messages.taxtask') !!}</a></li>
                <li><a href="#tax-owned-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-user"></i> {!! trans('messages.owned').' '.trans('messages.taxtask') !!}</a></li>
                <li><a href="#tax-unassigned-task-tab" class="ajax-tab-link" data-toggle="tab"><i class="fa fa-user-plus"></i> {!! trans('messages.unassigned').' '.trans('messages.taxtask') !!}</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane animated active fadeInRight" id="tax-starred-task-tab">
                        <div class="user-profile-content custom-scrollbar">
                            <div class="table-responsive">
                                <table data-sortable class="table table-bordered table-hover table-striped " id="tax-task-starred-table" data-source="/tax-task/fetch" data-extra="&type=starred">
                                    <thead>
                                        <tr>
                                            <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                            <th>{!! trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.status') !!}</th>
                                            <th>{!! trans('messages.status_cycle') !!}</th>
                                            <th>{!! trans('messages.taxtask').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                            <th>{!! trans('messages.priority') !!}</th>
                                            <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.preparer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.reviewer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.year') !!}</th>
                                            <th>Spending Hrs</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane animated  fadeInRight" id="tax-pending-task-tab">
                        <div class="user-profile-content custom-scrollbar">
                            <div class="table-responsive">
                                <table data-sortable class="table table-bordered table-hover table-striped " id="tax-task-pending-table" data-source="/tax-task/fetch" data-extra="&type=pending">
                                    <thead>
                                        <tr>
                                            <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                            <th>{!! trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.status') !!}</th>
                                            <th>{!! trans('messages.status_cycle') !!}</th>
                                            <th>{!! trans('messages.taxtask').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                            <th>{!! trans('messages.priority') !!}</th>
                                            <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.preparer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.reviewer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.year') !!}</th>
                                            <th>Spending Hrs</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr><td colspan="13" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane animated fadeInRight" id="tax-overdue-task-tab">
                        <div class="user-profile-content custom-scrollbar">
                            <div class="table-responsive">
                                <table data-sortable class="table table-bordered table-hover table-striped " id="tax-task-overdue-table" data-source="/tax-task/fetch" data-extra="&type=overdue">
                                    <thead>
                                        <tr>
                                            <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                            <th>{!! trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.status') !!}</th>
                                            <th>{!! trans('messages.status_cycle') !!}</th>
                                            <th>{!! trans('messages.taxtask').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                            <th>{!! trans('messages.priority') !!}</th>
                                            <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.preparer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.reviewer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.year') !!}</th>
                                            <th>Spending Hrs</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr><td colspan="13" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane animated fadeInRight" id="tax-owned-task-tab">
                        <div class="user-profile-content custom-scrollbar">
                            <div class="table-responsive">
                                <table data-sortable class="table table-bordered table-hover table-striped " id="tax-task-owned-table" data-source="/tax-task/fetch" data-extra="&type=owned">
                                    <thead>
                                        <tr>
                                            <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                            <th>{!! trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.status') !!}</th>
                                            <th>{!! trans('messages.status_cycle') !!}</th>
                                            <th>{!! trans('messages.taxtask').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                            <th>{!! trans('messages.priority') !!}</th>
                                            <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.preparer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.reviewer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.year') !!}</th>
                                            <th>Spending Hrs</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr><td colspan="13" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane animated fadeInRight" id="tax-unassigned-task-tab">
                        <div class="user-profile-content custom-scrollbar">
                            <div class="table-responsive">
                                <table data-sortable class="table table-bordered table-hover table-striped " id="tax-task-unassigned-table" data-source="/tax-task/fetch" data-extra="&type=unassigned">
                                    <thead>
                                        <tr>
                                            <th data-sortable="false">{!! trans('messages.option') !!}</th>
                                            <th>{!! trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.sub').' '.trans('messages.client') !!}</th>
                                            <th>{!! trans('messages.status') !!}</th>
                                            <th>{!! trans('messages.status_cycle') !!}</th>
                                            <th>{!! trans('messages.taxtask').'/'.trans('messages.service').' '.trans('messages.type') !!}</th>
                                            <th>{!! trans('messages.priority') !!}</th>
                                            <th>{!! trans('messages.receive').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.due').' '.trans('messages.date') !!}</th>
                                            <th>{!! trans('messages.preparer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.reviewer').' '.trans('messages.user') !!}</th>
                                            <th>{!! trans('messages.year') !!}</th>
                                            <th>Spending Hrs</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr><td colspan="13" class="text-center" style="text-align: center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endif
</div>
</div>
<!-- End tax task count -->
        <div class="row">
            <div class="col-sm-6">
                <div class="box-info">
                    <h2><strong>{!! trans('messages.announcement') !!}</strong> </h2>
                    <div class="custom-scrollbar">
                    @if(count($announcements))
                        @foreach($announcements as $announcement)
                            <div class="the-notes info">
                                <h4><a href="#" data-href="/announcement/{{$announcement->id}}" data-toggle="modal" data-target="#myModal">{!! $announcement->title !!}</a></h4>
                                <span style="color:green;"><i class="fa fa-clock-o"></i> {!! showDateTime($announcement->created_at) !!}</span>
                                <p class="time pull-right" style="text-align:right;">{!! trans('messages.by').' '.$announcement->User->full_name.'<br />'.$announcement->User->full_designation !!}</p>
                            </div>
                        @endforeach
                    @else
                        @include('global.notification',['type' => 'danger','message' => trans('messages.no_data_found')])
                    @endif
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="box-info">
                    <h2><strong>{!! trans('messages.company').' '.trans('messages.hierarchy') !!}</strong></h2>
                    <div class="custom-scrollbar" >
                     
                        <h4><strong>{!! trans('messages.you').' : '.Auth::user()->Profile->Designation->full_designation !!}
                        </strong></h4>
                        {!! createLineTreeView($tree,Auth::user()->Profile->designation_id) !!}
                    </div>
                </div>
            </div>
        </div>
    <div class="row">
      
        <div class="col-md-4">
            @if(config('config.enable_group_chat'))
            <div class="box-info">
                <h2>
                    <strong>{{trans('messages.group')}}</strong> {{trans('messages.chat')}}
                </h2>
                <div id="chat-box" class="chat-widget custom-scrollbar">
                    <div id="chat-messages" data-chat-refresh="{{config('config.enable_chat_refresh')}}" data-chat-refresh-duration="{{ config('config.chat_refresh_duration') }}"></div>
                </div>
                {!! Form::open(['route' => 'chat.store','role' => 'form', 'class'=>'chat-form input-chat','id' => 'chat-form','data-refresh' => 'chat-messages']) !!}
                {!! Form::input('text','message','',['class'=>'form-control','data-autoresize' => 1,'placeholder' => 'Type your message here..'])!!}
                {!! Form::close() !!}
            </div>
            @endif

           
        </div>
    </div>
</div>
@endsection

@push('push_scripts')
      <script type="text/javascript">
        function m(t) {
            var table = $(document).find(t).find("table"); // Find the table inside the target div
            
            if (table.attr("data-extra")) var a = "table=table" + table.attr("data-extra");
            else var a = "table=table";

            $.ajax({
                url: table.attr("data-source"),
                data: a,
                error: function(t) {},
                dataType: "html",
                success: function(a) {
                    $(document).find(t).find("table > tbody").html(a); 
                    $(document).find(t).find("table  td:last-child").addClass("text-right");
                },
                type: "POST"
            })
        }
        $(function (){
            var loadedArray = [];
            $('a.ajax-tab-link').on('click', function (e) {
                e.preventDefault();
                var d = $(this).attr("href");
                if($.inArray(d, loadedArray) === -1){ m(d); loadedArray.push(d);}
            });   
            $('.ajax-tab-div > ul > li.active > a.ajax-tab-link').each(function(t, a) {
                var e = $(a).attr("href");
                if($.inArray(e, loadedArray) === -1){ m(e); loadedArray.push(e);}
            });
        }); 
       </script> 
   
@endpush          
