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
	                            <tr>
	                                <th>{{trans('messages.owner')}}</th>
	                                <td>{{$task->UserAdded->full_name_with_designation}}</td>
	                            </tr>
	                            <tr>
	                                <th>{{trans('messages.category')}}</th>
	                                <td>{{$task->TaskCategory->name}}</td>
	                            </tr>
	                            <tr>
	                                <th>Year</th>
	                                <td>{{$task->taskYear}}</td>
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
	                                <th>{{trans('messages.category')}}</th>
	                                <td>{{$task->TaskCategory->name}}</td>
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
									<th>Charge</th>
									<td>
										<select class="form-control charge-dropdown" id="charge" name="charge-dropdown" data-source="/tax-task-charged" data-task-id="{{ $task->id }}" style="color:#5b5b5b;">
											@for ($i = 0; $i <= 100; $i++)
											      @if($i==0)
												  <option value="{{ $i }}" {{ $task->charge == $i ? 'selected' : '' }}>{{ 'Trial Job'}}</option>
												  @else
  												  <option value="{{ $i }}" {{ $task->charge == $i ? 'selected' : '' }}>{{ 'Charge ' . $i }}</option>
												  @endif
											@endfor
											
										</select>
									</td>
								</tr>
	                            <tr>
	                            	<th>{{trans('messages.tags')}}</th>
	                            	<td>
	                            		@foreach(explode(',',$task->tags) as $tag)
	                            			<span class="label label-info">{{$tag}}</span> 
	                            		@endforeach
	                            	</td>
	                            </tr>
	                            @foreach($customcols as $customvalue)
	                             <tr>
	                            	<th> {{$customvalue[0]}} </th>
	                            	<td> {{$customvalue[1]}} </td>
	                             </tr>	
	                            @endforeach
	                        </tbody>
	                    </table>
	                    <?php //print_r($customcols); ?>
	                </div>

					<script>
						$(document).ready(function () {
							$('.charge-dropdown').on('change', function () {
								
								const selectedValue = $(this).val();
								const taskId = $(this).data('task-id');
								const source = $(this).data('source');
					
								// Send an AJAX POST request
								$.ajax({
									url: source,
									method: 'POST',
									data: {
										task_id: taskId,
										charge: selectedValue,
										ajax_submit:'ajax_submit=1'
									},
									success: function(e) {
										toastr.success(e.message, "", {
											positionClass: 'toast-bottom-right'
										})		
									},
									error: function(t){  
										console.log(t);
									}
								});
							});
						});
					</script>