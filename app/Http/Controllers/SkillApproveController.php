<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Entrust;
use App\SkillEmployee;
use Carbon\Carbon;
class SkillApproveController extends Controller
{
    use BasicController;
    protected $form = 'skill-approve-form';

    public function index()
    {
        if(!Entrust::can('skill-approve'))
        return redirect('/home')->withErrors(trans('messages.permission_denied'));

        $data = array(
             '',
            trans('Action'),
            trans('messages.employee').' '.trans('messages.name'),
            trans('messages.employee').' Code',
            trans('messages.skill'),
            trans('messages.designation').' '.trans('messages.skill'),
            );

        $data = putCustomHeads($this->form, $data);
        $table_data['skill-approve-table'] = array(
            'source' => 'skill-approve',
            'title' => 'Skill Approve List',
            'id' => 'skill-approve-table',
            'data' => $data
        );
        $assets = ['datatable'];
        $menu = 'skill-approve';

       return view('skillapprove.index',compact('table_data','assets','menu'));
        
    } 

     // list skill approve pending data
     public function lists(Request $request){
		if(!Entrust::can('skill-approve'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));

        $userProfiles = \DB::table('skill_employee as se')
        ->leftjoin('profiles as p', 'se.emp_id', '=', 'p.user_id')
        ->leftjoin('skill as s', 'se.skill_id', '=', 's.skill_id')
        ->leftjoin('team_user as a', 'p.user_id', '=', 'a.user_id')
        ->leftjoin('skill_designation as sd', 'se.designation_id', '=', 'sd.skill_des_id')
        ->select('p.first_name','p.last_name','p.employee_code','s.skill_name', 'sd.skill_des_name','se.*')
        ->where('se.approved','=','0')
        ->where('a.team_leader_id','=',\Auth::user()->id)		    
        ->get();
		
		$col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();
        foreach ($userProfiles as $userProfile)
        {
            $row = array(
                 '<div class="btn-group btn-group-xs">'.
                '<input class="sub_chk" type="checkbox" name="skillids" data-id='.$userProfile->emp_skill_id.' value='.$userProfile->emp_skill_id.'>'.
                '</div>',
                '<div class="btn-group btn-group-xs">'.
				(Entrust::can('skill-approve') ? '<a href="#" data-href="/skill-approve/'.$userProfile->emp_skill_id.'/edit" class="btn btn-default btn-xs" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="Approve"></i></a> ' : '').
				(Entrust::can('skill-approve') ? delete_form(['skill-approve.destroy',$userProfile->emp_skill_id]) : '').
				'</div>',
		    	$userProfile->first_name.' '.$userProfile->last_name,
                $userProfile->employee_code,
                $userProfile->skill_name,
                $userProfile->skill_des_name,
			);
			$id = $userProfile->emp_skill_id;
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
	    	$rows[] = $row;
    	}
        $list['aaData'] = $rows;   
        return json_encode($list);
	}

     // Edit skill
     public function edit(SkillEmployee $skillemployee){
        if( !Entrust::can('skill-approve'))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        $skillapprove = \App\SkillEmployee::all()->where('emp_skill_id','=',$skillemployee->emp_skill_id)->pluck('approved');
        $custom_field_values = getCustomFieldValues($this->form,$skillemployee->emp_skill_id);
		return view('skillapprove.edit',compact('skillemployee','skillapprove','custom_field_values'));
	}

    //update skill 

    public function update(Request $request, SkillEmployee $skillemployee){

		if(!Entrust::can('skill-approve')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

        $data = $request->all();
        
        $data['approved'] = ($request->input('approved')) ? : null;
        $data['approved_by']= \Auth::user()->id;
        $data['approved_date']= Carbon::now();
        $skillemployee->fill($data)->save();

		updateCustomField($this->form,$skillemployee->emp_skill_id, $data);
        
        $this->logActivity(['module' => 'skill-matrix','unique_id' =>$skillemployee->emp_skill_id,'activity' => 'skill approved']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.approve'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/skill-approve')->withSuccess(trans('messages.skill').' '.trans('messages.approve'));
	}
	
	// Approve skill all

    public function ApproveAll(Request $request){
       
        if(!Entrust::can('skill-approve')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

        $ids = $request->ids;  
        $skillapproved = \App\SkillEmployee::all()->whereIn('emp_skill_id',explode(",",$ids));
       
         foreach($skillapproved as $skillapprove)
         {
            $emp_skills = \App\SkillEmployee::find($skillapprove->emp_skill_id);
            $emp_skills->approved ='1';
            $emp_skills->approved_by= \Auth::user()->id;
            $emp_skills->approved_date= Carbon::now();
            $emp_skills->update();
         }
        return response()->json(['success'=>"Employee skills updated successfully."]);  
    }
    
   
    // delete skill 

    public function destroy(Request $request, SkillEmployee $skillemployee){
		if(!Entrust::can('skill-approve') ){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$this->logActivity(['module' => 'skill-matrix','unique_id' => $skillemployee->emp_skill_id,'activity' => 'employee skill rejected']);

		deleteCustomField($this->form, $skillemployee->emp_skill_id);
		
        $skillemployee->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/skill')->withSuccess(trans('messages.skill').' '.trans('messages.deleted'));
	}
	
	
     //Reject Multiple Skill

    public function rejectAllSkill(Request $request)  
    {  
     
        if(!Entrust::can('skill-approve')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

        $ids = $request->ids;
        
        \DB::table("skill_employee")->whereIn('emp_skill_id',explode(",",$ids))->delete();  
        return response()->json(['success'=>"Skill Rejected successfully."]);  
    }  


}
