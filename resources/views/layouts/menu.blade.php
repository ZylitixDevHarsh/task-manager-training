
<!--Manual Time Entry-->
@if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==5)
	@if(checkManualAccess() || checkManualAccessForAll())
		<li {!! (in_array('manualentries',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'manualentries') !!}><a href="/manualentries"><i class="fa fa-clock-o icon"></i> Manual Time Entries (Accounting / FT)</a></li>
	@endif
@endif
@if($getAccountAccessType==2 || $getAccountAccessType==3 || $getAccountAccessType==5)
	@if(checkManualAccess() || checkManualAccessForAll())
		<li {!! (in_array('taxmanualentries',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'taxmanualentries') !!}><a href="/taxmanualentries"><i class="fa fa-clock-o icon"></i> Manual Time Entries (Tax / Adhoc)</a></li>
	@endif
@endif
<!-- Setting -->
		<li {!! (in_array('Settings',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'Settings') !!}><a href=""><i class="fa fa-gear"></i><i class="fa fa-angle-double-down i-right"></i> {!! 'Settings '!!}</a>
			<ul> 
				@if(Entrust::can('list-department'))
					<li class="no-sort {!! (in_array('department',$menu)) ? 'active' : '' !!}"><a href="/department"><i class="fa fa-angle-right"></i> {!! trans('messages.department')!!} </a></li>	
				@endif
				@if($getAccountAccessType==1||$getAccountAccessType==3 || $getAccountAccessType==2 || $getAccountAccessType==5)
					@if(Entrust::can('list-designation'))
						<li class="no-sort {!! (in_array('designation',$menu)) ? 'active' : '' !!}"><a href="/designation"><i class="fa fa-angle-right"></i> {!! trans('messages.designation')!!} </a></li>	
					@endif
				@endif
				@if(Entrust::can('list-location'))
					<li class="no-sort {!! (in_array('location',$menu)) ? 'active' : '' !!}"><a href="/location"><i class="fa fa-angle-right"></i> {!! trans('messages.location')!!} </a></li>	
				@endif
				@if(Entrust::can('list-announcement'))
					<li class="no-sort {!! (in_array('announcement',$menu)) ? 'active' : '' !!}"><a href="/announcement"><i class="fa fa-angle-right"></i> {!! trans('messages.announcement')!!} </a></li>	
				@endif
				@if(Entrust::can('manage-configuration'))
					<li class="no-sort {!! (in_array('configuration',$menu)) ? 'active' : '' !!}"><a href="/configuration"><i class="fa fa-angle-right"></i> {!! trans('messages.configuration')!!} </a></li>	
				@endif
				@if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==5)
					@if(Entrust::can('list-task-checklist'))
						<li class="no-sort {!! (in_array('acc-task-checklist',$menu)) ? 'active' : '' !!}"><a href="/acc-task-checklist"><i class="fa fa-angle-right"></i> {!! trans('messages.task').' '.trans('messages.checklist')!!} </a></li>	
					@endif
				@endif
				@if($getAccountAccessType==3 || $getAccountAccessType==2 || $getAccountAccessType==5)
					@if(Entrust::can('list-task-checklist'))
						<li class="no-sort {!! (in_array('task-checklist',$menu)) ? 'active' : '' !!}"><a href="/task-checklist"><i class="fa fa-angle-right"></i> {!! trans('messages.taxtask').' '.trans('messages.checklist')!!} </a></li>	
					@endif
				@endif
               @if(Entrust::can('manage-message'))
				@if(config('config.enable_message'))	
					<li class="no-sort {!! (in_array('message',$menu)) ? 'active' : '' !!}"><a href="/message"><i class="fa fa-angle-right"></i> {!! trans('messages.message') !!} </a></li>	
				@endif
              @endif
			</ul>
		</li>
<!-- Skill Matrix -->
@if(Entrust::can('skill-matrix'))
	@if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==2 || $getAccountAccessType==5)
		<li {!! (in_array('skill-matrix',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'skill-matrix') !!}><a href=""><i class="fa fa-book"></i><i class="fa fa-angle-double-down i-right"></i> {!! trans('messages.skill-matrix') !!}</a>
			<ul>
				@if(Entrust::can('skill-category'))
				<li class="no-sort {!! (in_array('skill-category',$menu)) ? 'active' : '' !!}"><a href="/skill-category"><i class="fa fa-angle-right"></i> {!! trans('messages.skill').' '.trans('messages.category') !!} </a></li>
				@endif
				@if(Entrust::can('skill'))
				<li class="no-sort {!! (in_array('skill',$menu)) ? 'active' : '' !!}"><a href="/skill"><i class="fa fa-angle-right"></i> {!! trans('messages.skill') !!} </a></li>
				@endif
				@if(Entrust::can('skill-matrix-dashboard'))
				<li class="no-sort {!! (in_array('skill',$menu)) ? 'active' : '' !!}"><a href="/skill-matrix-dashboard"><i class="fa fa-angle-right"></i> {!! trans('messages.skill').' '.trans('messages.matrix').' '.trans('messages.dashboard') !!} </a></li>
				@endif
				@if(Entrust::can('skill-approve'))
				<li class="no-sort {!! (in_array('skill',$menu)) ? 'active' : '' !!}"><a href="/skill-approve"><i class="fa fa-angle-right"></i> {!! trans('messages.skill').' '.trans('messages.pending_approval') !!} </a></li>
				@endif
				<li class="no-sort {!! (in_array('skill',$menu)) ? 'active' : '' !!}"><a href="/skill-matrix-dashboard/create"><i class="fa fa-angle-right"></i> {!! 'Add Your Skill' !!} </a></li>
			</ul>
		</li>
	@endif
@endif
<!-- Support Report -->
@if($getAccountAccessType==4 || $getAccountAccessType==5 || $getAccountAccessType==3)
	@if(Entrust::can('access-report'))
		<li {!! (in_array('report',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'report') !!}><a href=""><i class="fa fa-bar-chart icon"></i><i class="fa fa-angle-double-down i-right"></i> {!! 'Support '.trans('messages.report') !!}</a>
			<ul> 
				<li class="no-sort {!! (in_array('emp_daily_log',$menu)) ? 'active' : '' !!}"><a href="/emp-time-datewise"><i class="fa fa-angle-right"></i> {!! trans('messages.emp_daily_log')!!} </a></li>	
             
			</ul>
		</li>
	@endif
   
@endif
<!-- Tax Report -->
@if($getAccountAccessType==3 || $getAccountAccessType==2 || $getAccountAccessType==5 )
<li {!! (in_array('taxreport',$menu)) ? 'class="active"' : '' !!} {!! (in_array('all_taxtask_summary',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'report') !!}><a href=""><i class="fa fa-area-chart icon"></i><i class="fa fa-angle-double-down i-right"></i> {!!'Tax '.trans('messages.report') !!}</a>

	<ul {!! (
				in_array('user_tax_task_rating',$menu) ||
				in_array('user_task',$menu)
	) ? 'class="visible"' : '' !!}>
	@if(Entrust::can('access-report'))
		
			<li class="no-sort {!! (in_array('task_delay_summary',$menu)) ? 'active' : '' !!}"><a href="/tax-user-task-delay-summary"><i class="fa fa-angle-right"></i> {!! 'Delay '.trans('messages.task').' '.trans('messages.summary') !!} </a></li>
			<li class="no-sort {!! (in_array('monthly_task_summary',$menu)) ? 'active' : '' !!}"><a href="/tax-task-summary"><i class="fa fa-angle-right"></i> {!! 'Monthly '.trans('messages.task').' '.trans('messages.summary') !!} </a></li>
			<li class="no-sort {!! (in_array('client_task_summary',$menu)) ? 'active' : '' !!}"><a href="/tax-client-task-summary"><i class="fa fa-angle-right"></i> {!! trans('messages.client').' '.trans('messages.task').' '.trans('messages.summary') !!} </a></li>
			<li class="no-sort {!! (in_array('user_task_summary',$menu)) ? 'active' : '' !!}"><a href="/tax-user-task-summary"><i class="fa fa-angle-right"></i> {!! trans('messages.user').' '.trans('messages.task').' '.trans('messages.summary') !!} </a></li>
			<li class="no-sort {!! (in_array('user_tax_task_rating',$menu)) ? 'active' : '' !!}"><a href="/tax-user-task-rating"><i class="fa fa-angle-right"></i> {!! trans('messages.user').' '.trans('messages.task').' '.trans('messages.rating') !!} </a></li>
			<li class="no-sort {!! (in_array('emp_daily_log',$menu)) ? 'active' : '' !!}"><a href="/emp-time-datewise"><i class="fa fa-angle-right"></i> {!! trans('messages.emp_daily_log')!!} </a></li>
			<li class="no-sort {!! (in_array('territory_head_task_summary',$menu)) ? 'active' : '' !!}"><a href="/tax-task-territory-head-summary"><i class="fa fa-angle-right"></i> {!! trans('messages.territory_head_task_summary')!!} </a></li>
			<li class="no-sort {!! (in_array('bill_unbill_log',$menu)) ? 'active' : '' !!}"><a href="/bill-unbill-report"><i class="fa fa-angle-right"></i> {!! trans('messages.bill_unbill_log')!!} </a></li>
			<li class="no-sort {!! (in_array('client_time_entry_report',$menu)) ? 'active' : '' !!}"><a href="/tax-client-time-entry-report"><i class="fa fa-angle-right"></i> {!! 'Client Time Entry'!!} </a></li>
			<li class="no-sort {!! (in_array('all_taxtask_summary',$menu)) ? 'active' : '' !!}"><a href="/all-taxtask-summary"><i class="fa fa-angle-right"></i> {!! 'All Tax Task Summary'!!} </a></li>
			<li class="no-sort {!! (in_array('task_rating',$menu)) ? 'active' : '' !!}"><a href="/tax-task-rating-report"><i class="fa fa-angle-right"></i> {!! 'Tax Task Rating'!!} </a></li>
			<li class="no-sort {!! (in_array('tax-current_running_task',$menu)) ? 'active' : '' !!}"><a href="/tax-current-running-task"><i class="fa fa-angle-right"></i> {!! 'Current Running Task'!!} </a></li>
			<li class="no-sort {!! (in_array('compare-bill-unbill-report',$menu)) ? 'active' : '' !!}"><a href="/compare-bill-unbill-report"><i class="fa fa-angle-right"></i> {!! 'Compare Hours'!!} </a></li>
			
			
	@endif
	        <li class="no-sort {!! (in_array('control-sheet',$menu)) ? 'active' : '' !!}"><a href="/control-sheet"><i class="fa fa-angle-right"></i> {!! 'Control Sheet'!!} </a></li>
			<li class="no-sort {!! (in_array('work-flow',$menu)) ? 'active' : '' !!}"><a href="/workflow"><i class="fa fa-angle-right"></i> {!! 'Work Flow'!!} </a></li>	
	</ul>
	</li>
@endif
<!-- Account Report -->
@if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==5)
	@if(Entrust::can('access-report'))
		<li {!! (in_array('report',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'report') !!}><a href=""><i class="fa fa-bar-chart icon"></i><i class="fa fa-angle-double-down i-right"></i> {!! 'Account '.trans('messages.report') !!}</a>
			<ul {!! (
						in_array('user_task_rating',$menu) ||
						in_array('user_task',$menu)
			) ? 'class="visible"' : '' !!}>
				<li class="no-sort {!! (in_array('task_delay_summary',$menu)) ? 'active' : '' !!}"><a href="/user-task-delay-summary"><i class="fa fa-angle-right"></i> {!! 'Delay '.trans('messages.task').' '.trans('messages.summary') !!} </a></li>
				<li class="no-sort {!! (in_array('monthly_task_summary',$menu)) ? 'active' : '' !!}"><a href="/task-summary"><i class="fa fa-angle-right"></i> {!! 'Monthly '.trans('messages.task').' '.trans('messages.summary') !!} </a></li>
				<!--<li class="no-sort {!! (in_array('client_task_summary',$menu)) ? 'active' : '' !!}"><a href="/client-task-summary"><i class="fa fa-angle-right"></i> {!! trans('messages.client').' '.trans('messages.task').' '.trans('messages.summary') !!} </a></li> -->
				<li class="no-sort {!! (in_array('client_summary',$menu)) ? 'active' : '' !!}"><a href="/client-summary"><i class="fa fa-angle-right"></i> {!! trans('messages.client').' '.trans('messages.summary') !!} </a></li>
				<li class="no-sort {!! (in_array('user_task_summary',$menu)) ? 'active' : '' !!}"><a href="/user-task-summary"><i class="fa fa-angle-right"></i> {!! trans('messages.user').' '.trans('messages.task').' '.trans('messages.summary') !!} </a></li>
				<li class="no-sort {!! (in_array('user_task_rating',$menu)) ? 'active' : '' !!}"><a href="/user-task-rating"><i class="fa fa-angle-right"></i> {!! trans('messages.user').' '.trans('messages.task').' '.trans('messages.rating') !!} </a></li>
				<li class="no-sort {!! (in_array('emp_daily_log',$menu)) ? 'active' : '' !!}"><a href="/emp-time-datewise"><i class="fa fa-angle-right"></i> {!! trans('messages.emp_daily_log')!!} </a></li>
				<li class="no-sort {!! (in_array('bill_unbill_log',$menu)) ? 'active' : '' !!}"><a href="/bill-unbill-report"><i class="fa fa-angle-right"></i> {!! trans('messages.bill_unbill_log')!!} </a></li>
				<li class="no-sort {!! (in_array('client_time_entry_report',$menu)) ? 'active' : '' !!}"><a href="/client-time-entry-report"><i class="fa fa-angle-right"></i> {!! 'Client Time Entry'!!} </a></li>
				<li class="no-sort {!! (in_array('user-training-task-summary',$menu)) ? 'active' : '' !!}"><a href="/user-training-task-summary"><i class="fa fa-angle-right"></i> {!! 'Training Task'!!} </a></li>
				<li class="no-sort {!! (in_array('acc-current_running_task',$menu)) ? 'active' : '' !!}"><a href="/acc-current-running-task"><i class="fa fa-angle-right"></i> {!! 'Current Running Task'!!} </a></li>
				<li class="no-sort {!! (in_array('acc-reviewer-status-task',$menu)) ? 'active' : '' !!}"><a href="/acc-reviewer-status-task"><i class="fa fa-angle-right"></i> {!! 'Reviewer-Preparer Task'!!} </a></li>
				<li class="no-sort {!! (in_array('compare-bill-unbill-report',$menu)) ? 'active' : '' !!}"><a href="/compare-bill-unbill-report"><i class="fa fa-angle-right"></i> {!! 'Compare Hours'!!} </a></li>
				<li class="no-sort {!! (in_array('client-time-entry-report-by-task',$menu)) ? 'active' : '' !!}"><a href="/client-time-entry-report-by-task"><i class="fa fa-angle-right"></i> {!! 'Client Time Entry Report By Task'!!} </a></li>
			</ul>
		</li>
	@endif    
@endif
<!-- client -->
    @if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==2 || $getAccountAccessType==5) 
		<li {!! (in_array('client',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'client') !!}><a href=""><i class="fa fa-users icon"></i><i class="fa fa-angle-double-down i-right"></i> {!! trans('messages.client') !!}</a>
			<ul> 
				@if(Entrust::can('list-client'))
					<li class="no-sort {!! (in_array('client',$menu)) ? 'active' : '' !!}"><a href="/client"><i class="fa fa-angle-right"></i> {!! trans('messages.client')!!} </a></li>	
				@endif
				@if(Entrust::can('list-client-feedback'))
					<li class="no-sort {!! (in_array('client-feedback',$menu)) ? 'active' : '' !!}"><a href="/client-feedback"><i class="fa fa-angle-right"></i> Client Feedback</a></li>
				@endif
				@if(Entrust::can('manage-all-client-escalations'))
					<li class="no-sort {!! (in_array('client-escalations',$menu)) ? 'active' : '' !!}"><a href="/client-escalations"><i class="fa fa-angle-right"></i> {!! 'Client Escalations' !!} </a></li>	
			    @endif
			</ul>
		    	
		</li>
	@endif
<!-- User-->
@if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==2 || $getAccountAccessType==5)
    <li {!! (in_array('user',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'user') !!}><a href="/user"><i class="fa fa-user-circle icon"></i> {!! trans('messages.user') !!}</a></li>
@endif
<!-- Leave & Holiday-->
<li {!! (in_array('leave',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'leave') !!}><a href="/leave"><i class="fa fa-plane icon"></i> {!! trans('messages.leave').' & Holiday' !!}</a></li>
<!-- Support Task -->
@if($getAccountAccessType==4 || $getAccountAccessType==5)
<li {!! (in_array('support-task',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'support-task') !!}><a href=""><i class="fa fa-tasks icon"></i><i class="fa fa-angle-double-down i-right"></i> {{'Support'}}</a>	
	<ul>
		<li class="no-sort {!! (in_array('support-task',$menu)) ? 'active' : '' !!}">  {!! menuAttr($menus,'support-task') !!}<a href="/support-task"><i  class="fa fa-angle-right"></i> {!! 'Support Task'  !!}</a></li>
	</ul>
</li>	
@endif
<!-- Tax-->
@if($getAccountAccessType==3 || $getAccountAccessType==2 || $getAccountAccessType==5)
	
		<li {!! (in_array('task',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'task') !!}><a href=""><i class="fa fa-tasks icon"></i><i class="fa fa-angle-double-down i-right"></i> {{'Tax'}}</a>	
			<ul>
				@if(Entrust::can('list-task'))
        		<li class="no-sort {!! (in_array('taxtask',$menu)) ? 'active' : '' !!}"><a href="/taxtask"><i class="fa fa-angle-right"></i>{{'Tax (Ad Hoc) Task'}}</a></li>				
				
				
				@endif		
				<li class="no-sort {!! (in_array('taxtask',$menu)) ? 'active' : '' !!}"><a href="/tax-task/training"><i class="fa fa-angle-right"></i>{{'Tax (L&D) Task'}}</a></li>				
				<li class="no-sort {!! (in_array('employee-support-task-list',$menu)) ? 'active' : '' !!}"> <a href="/employee-support-task-list"><i  class="fa fa-angle-right"></i> {!! 'Tax Supporter Task' !!}</a></li>
				<li class="no-sort {!! (in_array('tax_employee_task_summary',$menu)) ? 'active' : '' !!}">  {!! menuAttr($menus,'emptaskhistory') !!}<a href="/tax-employee-task-summary"><i  class="fa fa-angle-right"></i> {!! 'My'.' '.trans('messages.taxtask').' (Ad Hoc) '.trans('messages.summary')  !!}</a></li>
				
			</ul>
		</li>	
@endif
<!-- Account  -->
@if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==5)
	@if(Entrust::can('list-task'))
		<li {!! (in_array('task',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'task') !!}><a href=""><i class="fa fa-tasks icon"></i><i class="fa fa-angle-double-down i-right"></i> {{'Account'}}</a>	
			<ul>		
				<li class="no-sort {!! (in_array('task',$menu)) ? 'active' : '' !!}"><a href="/task"><i class="fa fa-angle-right"></i>{{'Accounting /FT Task'}}</a></li>				
				<li class="no-sort {!! (in_array('acc-employee-support-task-list',$menu)) ? 'active' : '' !!}"> <a href="/acc-employee-support-task-list"><i  class="fa fa-angle-right"></i> {!! 'Account Supporter Task' !!}</a></li>
				<li class="no-sort {!! (in_array('employee_task_summary',$menu)) ? 'active' : '' !!}"><a href="/employee-task-summary"><i class="fa fa-angle-right"></i>{!! 'My'.' Account /FT '.trans('messages.task').' '.trans('messages.summary')  !!}</a></li>							
				<li class="no-sort {!! (in_array('task-completed',$menu)) ? 'active' : '' !!}"><a href="/task/completed"><i class="fa fa-angle-right"></i>{!! trans('messages.completed').' '.trans('messages.task') !!}</a></li>							
			</ul>
		</li>
	@endif
@endif		
<!-- Recurring Task-->
@if($getAccountAccessType==3 || $getAccountAccessType==1 || $getAccountAccessType==5)
	@if(Entrust::can('list-recurring-task'))
			<li {!! (in_array('task-recurring',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'task-recurring') !!}><a href="/task-recurring"><i class="fa fa-tasks icon"></i> {!! trans('messages.task') !!} Recurring</a></li>
	@endif
@endif

<!-- today time entry-->
<li  {!! (in_array('employee-today-time-entry',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'employee-today-time-entry') !!}><a href="/employee-today-time-entry"><i  class="fa fa-clock-o"></i> {!! 'Today Time Entry' !!}</a></li>

<!-- dashboard-->
@if($getAccountAccessType==3 || $getAccountAccessType==2 || $getAccountAccessType==5)
	@if(Entrust::can('dashboard'))
		<li {!! (in_array('dashboard',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'dashboard') !!}><a href="/superdashboard"><i class="fa fa-line-chart icon"></i> {!! trans('messages.dashboard') !!}</a></li>
	@endif
@endif
<li {!! (in_array('home',$menu)) ? 'class="active"' : '' !!} {!! menuAttr($menus,'home') !!}><a href="/home"><i class="fa fa-home icon"></i> {!! trans('messages.home') !!}</a></li>