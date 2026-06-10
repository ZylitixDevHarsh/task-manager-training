@foreach($activities as $activity)
	<div>{!! getAvatar($activity->user_id,45) !!} <span style="padding-top: 15px; display: inline-block;"><strong>{{$activity->User->full_name}}</strong> 
	@if(isset($activity->secondary_module) && $activity->secondary_module=='status')
		"{!! getStatusTitle($activity->secondary_id) !!}"
	@endif
	@if(isset($activity->activity) && $activity->activity=='activity_duedate_updated')
		{{ $activity->secondary_module }}
	@endif
	
	@if(isset($activity->secondary_module) && $activity->activity != 'activity_duedate_updated')
		{{ trans('messages.'.$activity->secondary_module) }}
	@endif

	{{trans('messages.'.$activity->activity)}}  on <strong>{{showDateTime($activity->created_at)}}</strong> </span></div>
	<div class="clear" style="margin-bottom: 5px;"></div>
@endforeach