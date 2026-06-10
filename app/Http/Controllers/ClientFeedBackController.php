<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ClientFeedbackRequest;
use Entrust;
use App\ClientFeedBack;


class ClientFeedBackController extends Controller
{
    use BasicController;
    protected $form = 'client-feedback-form';

    public function index(){
        if(!Entrust::can('list-client-feedback'))
        return redirect('/home')->withErrors(trans('messages.permission_denied'));
            $data = array(
                    trans('Action'),
                    trans('messages.client'),
                    'Territory Head',
                    'Territory',
                    trans('messages.user'),
                    'Feedback Taken By',
                    trans('messages.feedback').' On ',
                    trans('messages.feedback').' DateRange',
                    trans('messages.feedback').' Mode',
                    'FeedBack Department',
                    'Client`s Response ',
                    'FollowUp 1',
                    'FollowUp 2',
                    trans('messages.feedback'),
                    trans('messages.description'),
                    );

            $data = putCustomHeads($this->form, $data);
            $table_data['client-feedback-table'] = array(
                'source' => 'client-feedback',
                'title' => 'Client Feedback List',
                'id' => 'client-feedback-table',
                'data' => $data
            );
            $assets = ['datatable'];
            $menu = 'client-feedback';
            
             if(!Entrust::can('list-all-clients'))
              	{
              	    $clients = \App\CustomClient::whereHas('clientprofile')->get()->pluck('full_name_with_company','id')->all();
              	}
             else
                {
                    $clients = \App\CustomClient::whereHas('clientprofile',function($qry){
                    $manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
                    $manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
                    $manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
                    array_push($manager_ids, \Auth::user()->id);
                    $qry->whereIn('manager_id',$manager_ids);
                    })->get()->pluck('full_name_with_company','id')->all();
                    
                     $clients[9] = 'Unison Globus (Internal - Admin)';
                }
            $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
            $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
            $users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
            array_push($users, \Auth::user()->id);
            $users = \App\User::whereIn('id',$users)->get()->pluck('full_name_with_designation','id')->all();
          
            $selected_user = [];
            $clientfeedback=null;
      return view('client_feedback.index',compact('table_data','assets','menu','clients','users','selected_user','clientfeedback'));
       
    }
     // list client feedback data
    public function lists(Request $request){
		if(!Entrust::can('list-client-feedback'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		if(Entrust::can('client-feedback-global'))
		{
		    $clientfeedbacks = ClientFeedBack::all();
		}elseif(Entrust::can('assigned-client-feedback')){
		    
		      if(!Entrust::can('list-all-clients'))
              	{
              	    $clients = \App\CustomClient::whereHas('clientprofile')->get()->pluck('id')->all();
              	}
             else
                {
        		    $clients = \App\CustomClient::whereHas('clientprofile',function($qry){
                        $manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
                        $manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
                        $manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
                        array_push($manager_ids, \Auth::user()->id);
                        $qry->whereIn('manager_id',$manager_ids);
                    })->get()->pluck('id')->all();
                }
    		$clientfeedbacks = ClientFeedBack::whereIn('client_id',$clients)->orWhere('feedback_taken_by',\Auth::user()->id)->orWhere('user_id',\Auth::user()->id)->get();
		}else{
            $user_ids = \App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
            $user_ids_2 = \App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$user_ids)->pluck('user_id','id')->all();
            $user_ids = array_unique(array_merge($user_ids, $user_ids_2), SORT_REGULAR);
            array_push($user_ids, \Auth::user()->id);
		    $clientfeedbacks = ClientFeedBack::where('feedback_taken_by',\Auth::user()->id)->orWhereIn('user_id',$user_ids)->get();
		}
		
		
		$col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();
        
        foreach ($clientfeedbacks as $clientfeedback)
        {
            $clients = \App\CustomClient::where('id',$clientfeedback->client_id)->get()->first();
          
            $territoryHeadUsers = \App\User::whereHas('profile',function($qry1){$qry1->whereIn('user_access_type',[1,2,3,4,5]); });
            $territoryHeadUsers->where('id',$clients->ClientProfile->territory_head_id);
            
            $territoryLocation = $territoryHeadUsers->get()->pluck('profile.location_id')->all();
            $territoryHeadUsers= $territoryHeadUsers->get()->pluck('full_name_with_designation')->all();
            
            if(!empty($territoryLocation))
            {
                $locations =  \App\Location::where('id',  $territoryLocation)->first();
                $locations = $locations['name'];
            }else
            {
                $locations='';
            }
            
			$row = array(
                '<div class="btn-group btn-group-xs">'.
				(Entrust::can('edit-client-feedback') ? '<a href="#" data-href="/client-feedback/'.$clientfeedback->id.'/edit" class="btn btn-default btn-xs" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-client-feedback') ? delete_form(['client-feedback.destroy',$clientfeedback->id]) : '').
				'</div>',
				$clientfeedback->FeedbackClient->full_name_with_company,
                $territoryHeadUsers,
                $locations,
                $clientfeedback->FeedbackUser->Full_Name,
                $clientfeedback->FeedbackTakenBy->Full_Name,
                showDate($clientfeedback->feedback_date),
                showDate($clientfeedback->feed_back_period_start).' - '.showDate($clientfeedback->feed_back_period_end),
                $clientfeedback->feedback_mode,
                $clientfeedback->feedback_department,
                ($clientfeedback->client_response == 1) ? 'Yes':'No',
                ($clientfeedback->followup_date01) ? showDate($clientfeedback->followup_date01):'-',
                ($clientfeedback->followup_date02) ? showDate($clientfeedback->followup_date02):'-',
                $clientfeedback->feedback,
                $clientfeedback->feedback_description
			);
			$id = $clientfeedback->id;
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
	    	$rows[] = $row;
    	}
        $list['aaData'] = $rows;   
        return json_encode($list);
	}

     // store client feedback data
    public function store(ClientFeedbackRequest $request, ClientFeedback $clientfeedback){	

		if(!Entrust::can('create-client-feedback')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		if($request->input('client_response') ==1)
        {
            if(!$request->input('feedback')){
                if($request->has('ajax_submit')){
                    $response = ['message' => 'Please Select Feedback', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect('/home')->withErrors('Please Select Feedback');
            }
            if(!$request->input('feed_back_type')){
                if($request->has('ajax_submit')){
                    $response = ['message' => 'Please select feedback type', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect('/home')->withErrors('Please select feedback type');
            }
            if(!$request->input('feedback_description') ){
                if($request->has('ajax_submit')){
                    $response = ['message' => 'Please select feedback description', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect('/home')->withErrors('Please select feedback description');
            }
        }
		$data = $request->all();
        $data['feed_back_period_start'] = convertDate($request->input('feed_back_period_start'));
        $data['feed_back_period_end'] = convertDate($request->input('feed_back_period_end')) ;
        $data['feedback_date'] = convertDate($request->input('feedback_date')) ;

        if($request->has('followup_date01') && $request->input('followup_date01') != NULL && $request->input('followup_date01') != '' ){
            $data['followup_date01'] = convertDate($request->input('followup_date01')) ;
        }else{
            unset($data['followup_date01']);
        }
        if($request->has('followup_date02') && $request->input('followup_date02') != NULL && $request->input('followup_date02') != '' ){
            $data['followup_date02'] = convertDate($request->input('followup_date02')) ;
            
        }else{
            unset($data['followup_date02']);
        }
       
        $clientfeedback->fill($data)->save();
		$this->logActivity(['module' => 'client-feedback','unique_id' => $clientfeedback->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.client').' '.trans('messages.feedback').' '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.client').' '.trans('messages.feedback').' '.trans('messages.added'));	
	}

       // Edit client feedback data

    public function edit(ClientFeedbackRequest $request, ClientFeedback $clientfeedback){

        if( !Entrust::can('edit-client-feedback'))
            return view('global.error',['message' => trans('messages.permission_denied')]);
       
        if($request->input('client_response') ==1)
        {
            if(!$request->input('feedback')){
                if($request->has('ajax_submit')){
                    $response = ['message' => 'Please Select Feedback', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect('/home')->withErrors('Please Select Feedback');
            }
            if(!$request->input('feed_back_type')){
                if($request->has('ajax_submit')){
                    $response = ['message' => 'Please select feedback type', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect('/home')->withErrors('Please select feedback type');
            }
            if(!$request->input('feedback_description') ){
                if($request->has('ajax_submit')){
                    $response = ['message' => 'Please select feedback description', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect('/home')->withErrors('Please select feedback description');
            }
        }
        
            if(Entrust::can('client-feedback-global')){
                $clients = \App\CustomClient::where('status','active')->get()->pluck('full_name_with_company','id')->all();
            }else{
                $clients = \App\CustomClient::whereHas('clientprofile',function($qry){
                    $manager_ids = \App\TeamUser::groupBy('team_leader_id')->where('user_id',\Auth::user()->id)->pluck('team_leader_id','id')->all();
                    $manager_ids_2 = \App\TeamUser::groupBy('team_leader_id')->whereIn('user_id',$manager_ids)->pluck('team_leader_id','id')->all();
                    $manager_ids = array_unique(array_merge($manager_ids, $manager_ids_2), SORT_REGULAR);
                    array_push($manager_ids, \Auth::user()->id);
                    $qry->whereIn('manager_id',$manager_ids);
                })->get()->pluck('full_name_with_company','id')->all();
            }
            
            if(Entrust::can('client-feedback-global')){
                $users = \App\User::where('status','active')->get()->pluck('full_name_with_designation','id')->all();
            }else{
                $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
                $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
                $users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
                array_push($users, \Auth::user()->id);
                $users = \App\User::whereIn('id',$users)->where('status','active')->get()->pluck('full_name_with_designation','id')->all();
            }

        $custom_field_values = getCustomFieldValues($this->form,$clientfeedback->id);
       
		return view('client_feedback.edit',compact('clients','users','clientfeedback','custom_field_values'));
	}

    //update skill category

    public function update(Request $request, ClientFeedback $clientfeedback){

		if(!Entrust::can('edit-client-feedback')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

        $data = $request->all();
        $data['feed_back_period_start'] = convertDate($request->input('feed_back_period_start'));
        $data['feed_back_period_end'] = convertDate($request->input('feed_back_period_end')) ;
        $data['feedback_date'] = convertDate($request->input('feedback_date')) ;

        if($request->has('followup_date01') && $request->input('followup_date01') != NULL && $request->input('followup_date01') != '' ){
            $data['followup_date01'] = convertDate($request->input('followup_date01')) ;
        }else{
            unset($data['followup_date01']);
        }
        if($request->has('followup_date02') && $request->input('followup_date02') != NULL && $request->input('followup_date02') != '' ){
            $data['followup_date02'] = convertDate($request->input('followup_date02')) ;
        }else{
            unset($data['followup_date02']);
        }
        $clientfeedback->fill($data)->save();

		updateCustomField($this->form,$clientfeedback->id, $data);
        
        $this->logActivity(['module' => 'client-feedback','unique_id' => $clientfeedback->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.client').' '.trans('messages.feedback').' '.trans('messages.updated'), 'status' => 'success', 'redirect' => '/client-feedback']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/client-feedback')->withSuccess(trans('messages.client').' '.trans('messages.feedback').' '.trans('messages.updated'));
	}
   
    // delete skill category

    public function destroy(Request $request, ClientFeedback $clientfeedback){
		if(!Entrust::can('delete-client-feedback') ){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$this->logActivity(['module' => 'client-feedback','unique_id' => $clientfeedback->id,'activity' => 'activity_deleted']);

		deleteCustomField($this->form, $clientfeedback->id);
		
        $clientfeedback->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.client').' '.trans('messages.feedback').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/client-feedback')->withSuccess(trans('messages.client').' '.trans('messages.feedback').' '.trans('messages.deleted'));
	}
	

  
}
