@foreach($activities as $activity)
	<div>{!! getAvatar($activity->user_id,45) !!} <span style="padding-top: 15px;    display: inline-block;"><strong>{{$activity->User->full_name}}</strong> {{ isset($activity->secondary_module) ? trans('messages.'.$activity->secondary_module) : '' }} {{trans('messages.'.$activity->activity)}}  on <strong>{{showDateTime($activity->created_at)}}</strong> </span></div>
	<div class="clear" style="margin-bottom: 5px;"></div>
@endforeach