					<a href="#" data-ajax="1" data-extra="&task_id={{$task->id}}" data-source="/task-starred" style="color:black;position: absolute; top: 45px; right: 15px;" data-refresh="load-task-detail" > 
	                  		@if($task->StarredTask->where('user_id',Auth::user()->id)->count())
	                  			<i class="fa fa-star fa-2x starred" data-toggle="tooltip" title="{{trans('messages.remove').' '.trans('messages.favourite')}}"></i>
	                  		@else
	                  			<i class="fa fa-star-o fa-2x" data-toggle="tooltip" title="{{trans('messages.mark').' '.trans('messages.as').' '.trans('messages.favourite')}}"></i>
	                  		@endif
                  	</a>
					  
                   	<div class="table-responsive">
					   
	                    <table class="table table-stripped table-hover show-table">
	                        <tbody>
	                            		@php 
										$review_user = $task->user_review->first();
									    @endphp
							  @if($review_user && $review_user->pivot && $review_user->pivot->user_id ==Auth::user()->id)
								<tr>
	                                <th>{{ 'Review Required'}}</th>
									<td>
	                               	<div class="btn-group btn-group-xs">{{$task->review_require}}
										No 
										<label class="switch-blue">
											<input type="checkbox" 
												class="toggle-review-switch" 
												data-id="{{ $task->id }}" 
												{{ $review_user->pivot->review_require == 1 ? 'checked' : '' }}>
											<span class="slider-blue"></span>
										</label>
										Yes
										</div>
									</td>
	                            </tr>
							  @endif
							  	<tr>
	                                <th>{{ 'Task Type'}}</th>
	                                <td>{{$task->type == 'Auto' ? 'Auto' : 'Manual'}}</td>
	                            </tr>
	                            <tr>
	                                <th>{{trans('messages.owner')}}</th>
	                                <td>{{$task->UserAdded->full_name_with_designation}}</td>
	                            </tr>
	                            <tr>
	                                <th>{{trans('messages.category')}}</th>
	                                <td>{{$task->TaskCategory->name}}</td>
	                            </tr>
	                             
								<tr>
	                                <th>{{trans('messages.client')}}</th>
	                                <td><a href="/client/{{$task->client_id}}">{{$task->TaskClient->full_name_with_company}}</a></td>
	                            </tr>
								<tr>
	                                <th>{{trans('messages.sub').' '.trans('messages.client')}}</th>
	                                <td>{{$task->TaskSubClient->name}}</td>
	                            </tr>
	                            <tr>
	                                <th>{{trans('messages.period').' '.trans('messages.start').' '.trans('messages.date')}}</th>
	                                <td>{{showDate($task->period_start_date)}}</td>
	                            </tr>
								<tr>
	                                <th>{{trans('messages.period').' '.trans('messages.end').' '.trans('messages.date')}}</th>
	                                <td>{{showDate($task->period_end_date)}}</td>
	                            </tr>
								<tr>
	                                <th>{{trans('messages.category')}}</th>
	                                <td>{{$task->TaskCategory->name}}</td>
	                            </tr>
	                            <tr>
	                                <th>No. of transactions</th>
	                                <td>{{$task->no_transaction}}</td>
	                            </tr>
	                            
	                            <tr>
	                                <th>{{trans('messages.start').' '.trans('messages.date')}}</th>
	                                <td>{{showDate($task->start_date)}}</td>
	                            </tr>
	                           
								<tr>
	                                <th>{{trans('messages.receive').' '.trans('messages.date')}}</th>
	                                <td>{{showDate($task->receive_date)}}</td>
	                            </tr>
	                            <tr>
	                                <th>{{trans('messages.due').' '.trans('messages.date')}}</th>
	                                <td>{{showDate($task->due_date)}}</td>
	                            </tr>
	                            <tr>
	                                <th>{{trans('messages.complete').' '.trans('messages.date')}}</th>
	                                <td>{{showDateTime($task->complete_date)}}</td>
	                            </tr>
	                            <tr>
	                                <th>{{'Job Hrs. '}}</th>
	                                <td>{!! ($task->wrkhours)? $task->wrkhours : '-'; !!}</td>
	                            </tr>
	                            <tr>
	                            	<th>{{trans('messages.tags')}}</th>
	                            	<td>
	                            		@foreach(explode(',',$task->tags) as $tag)
	                            			<span class="label label-info">{{$tag}}</span> 
	                            		@endforeach
	                            	</td>
	                            </tr>
	                           
	                        </tbody>
	                    </table>
	                    <?php //print_r($customcols); ?>
	                </div>

				