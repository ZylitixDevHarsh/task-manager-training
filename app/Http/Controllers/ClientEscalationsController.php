<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\ClientEscalationsRequest;
use Entrust;
use App\ClientEscalations;


class ClientEscalationsController extends Controller
{
    use BasicController;
    protected $form = 'client-escalations-form';

    public function index(){
      
        if(!Entrust::can('list-client-escalations'))
        return redirect('/home')->withErrors(trans('messages.permission_denied'));
            $data = array(
                    trans('Action'),
                   'Territory',
                    'Domain',
                    'Engagement',
                    'POC',
                    'Client',
                    'User',
                    'Recieced Date',
                    'Reason',
                    'Comments',
                    'UG Comments',
                    'Management Comment',
                    'Status',
                    );

            $data = putCustomHeads($this->form, $data);
            $table_data['client-escalations-table'] = array(
                'source' => 'client-escalations',
                'title' => 'Client escalations List',
                'id' => 'client-escalations-table',
                'data' => $data
            );
            $assets = ['datatable'];
            $menu = 'client-escalations';
            
            if(Entrust::can('manage-all-client-escalations')){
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
            
            if(Entrust::can('manage-all-client-escalations')){
                $users = \App\User::where('status','active')->get()->pluck('full_name_with_designation','id')->all();
            }else{
                $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
                $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
                $users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
                array_push($users, \Auth::user()->id);
                $users = \App\User::whereIn('id',$users)->where('status','active')->get()->pluck('full_name_with_designation','id')->all();
            }
          
             $query = \App\User::with('profile')->whereHas('profile',function($qry){
                $qry->whereIn('user_id',config('config.poc_user_id'));
            });
            $managers = $query->get()->pluck('full_name_with_designation','id')->all();
           
      return view('client_escalations.index',compact('table_data','assets','managers','menu','clients','users','selected_user'));
       
    }
     // list client feedback data
    public function lists(Request $request){
		if(!Entrust::can('manage-all-client-escalations'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		if(Entrust::can('manage-all-client-escalations'))
		{
		    $clientescalations = ClientEscalations::all();
		}
		
		
		$col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();
        
        foreach ($clientescalations as $clientescalation)
        {
            if( $clientescalation->poc==0)
            {
               $poc='N/A'; 
            }
            else
            {
                 $poc=$clientescalation->EscalationsPoc->Full_Name;
            }
            
      
            
            if( $clientescalation->date_recieced=='')
            {
                $received_date='N/A'; 
            }
            else
            {
                 $received_date=showDate($clientescalation->date_recieced);
            }
            
            if( $clientescalation->comments=='')
            {
                $comments='N/A'; 
            }
            else
            {
                 $comments=$clientescalation->comments;
            }
            if( $clientescalation->ug_comments=='')
            {
                $ug_comments='N/A'; 
            }
            else
            {
                 $ug_comments=$clientescalation->ug_comments;
            }
            if( $clientescalation->management_comment=='')
            {
                $management_comment='N/A'; 
            }
            else
            {
                 $management_comment=$clientescalation->management_comment;
            }
            
            $user_list_2 = '';
        	foreach($clientescalation->client_esclation as $user){
        		$user_list_2 .= '<li>'.$user->full_name.'</li> ';
			}
			$user_list = '<ol title="<ol>'.$user_list_2.'</ol>" data-toggle="tooltip" data-html="true" >';
			$ij = 0;
        	foreach($clientescalation->client_esclation as $user)
        	{	
				$user_list .= '<li>'.$user->full_name.'</li>';
				$ij++;
				if($ij==2) break;
			}
        	$user_list .= '</ol>';
			$row = array(
                '<div class="btn-group btn-group-xs">'.
				(Entrust::can('edit-client-escalations') ? '<a href="#" data-href="/client-escalations/'.$clientescalation->id.'/edit" class="btn btn-default btn-xs" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-client-escalations') ? delete_form(['client-escalations.destroy',$clientescalation->id]) : '').
				'</div>',
                $clientescalation->territory,
                $clientescalation->domain,
                $clientescalation->engagement,
                $poc,
                $clientescalation->EscalationsClient->full_name_with_company,
                $user_list,
                $received_date,
                $clientescalation->reason,
                $comments,
                $ug_comments,
                $management_comment,
                $clientescalation->	status,
               
			);
			$id = $clientescalation->id;
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
	    	$rows[] = $row;
    	}
        $list['aaData'] = $rows;   
        return json_encode($list);
	}

     // store client feedback data
    public function store(ClientEscalationsRequest $request, ClientEscalations $clientescalations){	
      
		if(!Entrust::can('create-client-escalations')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		
		$data = $request->all();
        $data['date_recieced'] = convertDate($request->input('date_received'));
        if($request->input('poc') =='')
        {
             $data['poc'] = 0;
        }
        else
        {
            $data['poc'] = $request->input('poc');
        }
        
    
        
        $clientescalations->fill($data)->save();
        $clientescalations->client_esclation()->sync(($request->input('user_id')) ? : []);
		$this->logActivity(['module' => 'client-escalations','unique_id' => $clientescalations->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.client').' escalations '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.client').' escalations '.trans('messages.added'));	
	}

       // Edit client feedback data

    public function edit(ClientEscalationsRequest $request, $id){
      
        if( !Entrust::can('edit-client-escalations'))
            return view('global.error',['message' => trans('messages.permission_denied')]);
       
        
           $clientescalations=\App\ClientEscalations::find($id);
            if(Entrust::can('manage-all-client-escalations')){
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
            
            if(Entrust::can('manage-all-client-escalations')){
                $users = \App\User::where('status','active')->get()->pluck('full_name_with_designation','id')->all();
            }else{
                $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
                $users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
                $users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
                array_push($users, \Auth::user()->id);
                $users = \App\User::whereIn('id',$users)->where('status','active')->get()->pluck('full_name_with_designation','id')->all();
            }
        
            $query = \App\User::with('profile')->whereHas('profile',function($qry){
                $qry->whereIn('user_id',config('config.poc_user_id'));
            });
            $managers = $query->get()->pluck('full_name_with_designation','id')->all();
               
            $selected_user = array();
            foreach($clientescalations->client_esclation as $user){ $selected_user[] = $user->id; }
        
        $custom_field_values = getCustomFieldValues($this->form,$clientescalations->id);
      
		return view('client_escalations.edit',compact('clients','managers','users','selected_user','clientescalations','custom_field_values'));
	}

    //update skill category

    public function update(Request $request, $id){

       
        $data = ClientEscalations::find($id);
     

		if(!Entrust::can('edit-client-escalations')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}


         if($request->input('poc') =='')
        {
             $data['poc'] = 0;
        }
        else
        {
          $data->poc =$request->input('poc');
        }
        
      
        $data->client_esclation()->sync(($request->input('user_id')) ? : []);
         
        
        $data->territory =$request->input('territory');
        $data->domain =$request->input('domain');
        $data->engagement =$request->input('engagement');
        
        $data->client_id =$request->input('client_id');
        
        $data->date_recieced = convertDate($request->input('date_received'));
        $data->reason =$request->input('reason');
        $data->status =$request->input('status');
        $data->comments =$request->input('comments');
        $data->ug_comments =$request->input('ug_comments');
        $data->management_comment =$request->input('management_comment');
     
       
        $data->save();
        
       
		updateCustomField($this->form,$id, $data);
        
        $this->logActivity(['module' => 'client-feedback','unique_id' => $id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.client').' Escalations'.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.client').' Escalations '.trans('messages.updated'));
	}
   
    // delete skill category

    public function destroy(Request $request, $id){
		if(!Entrust::can('delete-client-escalations') ){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
    
		$this->logActivity(['module' => 'client-escalations','unique_id' =>$id,'activity' => 'activity_deleted']);
    
		deleteCustomField($this->form, $id);
        $clientescalations=\App\ClientEscalations::where('id',$id)->delete();
      $data = \DB::table('client_esclation_user')->where('client_escalations_id','=',$id)->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.client').' Escalations '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/client-feedback')->withSuccess(trans('messages.client').' Escalations '.trans('messages.deleted'));
	}
	

  
}
