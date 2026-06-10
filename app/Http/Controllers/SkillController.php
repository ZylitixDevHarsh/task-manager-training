<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Entrust;
use App\Skill;

class SkillController extends Controller
{
    use BasicController;
    protected $form = 'skill-form';

    public function index(){
        if(!Entrust::can('list-skill'))
        return redirect('/home')->withErrors(trans('messages.permission_denied'));

        $designations = \App\SkillDesignation::all()->pluck('skill_des_name','skill_des_id');
        $skill_category = \App\SkillCategory::all()->pluck('skill_cat_name','skill_cat_id');
        
            $data = array(
                    trans('Action'),
                    trans('messages.skill'),
                    trans('messages.designation'),
                    trans('messages.skill').' '.trans('messages.category')
                    );

            $data = putCustomHeads($this->form, $data);
            $table_data['skill-table'] = array(
                'source' => 'skill',
                'title' => 'Skill List',
                'id' => 'skill-table',
                'data' => $data
            );
            $assets = ['datatable'];
            $menu = 'skill-category';
   
    return view('skill.index',compact('table_data','assets','menu','designations','skill_category'));
       
    }
     // list skill data
    public function lists(Request $request){
		if(!Entrust::can('list-skill'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		
		$skills = Skill::all();
		

		$col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();
        foreach ($skills as $skill)
        {
            $designations = \App\SkillDesignation::first()->where('skill_des_id',$skill->designation_id)->pluck('skill_des_name','skill_des_id');
            $skill_category = \App\SkillCategory::first()->where('skill_cat_id',$skill->skill_cat_id)->pluck('skill_cat_name','skill_cat_id');

            $row = array(
                '<div class="btn-group btn-group-xs">'.
				(Entrust::can('edit-skill') ? '<a href="#" data-href="/skill/'.$skill->skill_id.'/edit" class="btn btn-default btn-xs" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-skill') ? delete_form(['skill.destroy',$skill->skill_id]) : '').
				'</div>',
				$skill->skill_name,
                $designations[$skill->designation_id] ,
                $skill_category[$skill->skill_cat_id],
			);
			$id = $skill->skill_id;
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
	    	$rows[] = $row;
    	}
        $list['aaData'] = $rows;   
        return json_encode($list);
	}

    // store skill data
    public function store(Request $request, Skill $skill){	

		if(!Entrust::can('create-skill')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		$data = $request->all();
        $data['skill_name'] = ($request->input('skill_name')) ? : null;
        $data['designation_id'] = ($request->input('designation_id')) ? : null;
        $data['	skill_cat_id'] = ($request->input('skill_cat_id')) ? : null;
       
        $skill->fill($data)->save();
		
	}

    // Edit skill

    public function edit(Skill $skill){

        if( !Entrust::can('edit-skill'))
            return view('global.error',['message' => trans('messages.permission_denied')]);
        
        $designations = \App\SkillDesignation::all()->pluck('skill_des_name','skill_des_id');
        $skill_category = \App\SkillCategory::all()->pluck('skill_cat_name','skill_cat_id');
        $designation_id=$skill->designation_id;
        $skill_cat_id=$skill->skill_cat_id;
        $custom_field_values = getCustomFieldValues($this->form,$skill->id);
		return view('skill.edit',compact('skill','custom_field_values','designations','skill_category'));
	}

    //update skill 

    public function update(Request $request, Skill $skill){

		if(!Entrust::can('edit-skill')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

        $data = $request->all();
        $data['skill_name'] = ($request->input('skill_name')) ? : null;
        $data['designation_id'] = ($request->input('designation_id')) ? : null;
        $data['	skill_cat_id'] = ($request->input('skill_cat_id')) ? : null;
        $skill->fill($data)->save();

		updateCustomField($this->form,$skill->id, $data);
        
        $this->logActivity(['module' => 'skill-matrix','unique_id' => $skill->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/skill-category')->withSuccess(trans('messages.skill').' '.trans('messages.updated'));
	}
   
    // delete skill 

    public function destroy(Request $request, Skill $skill){
		if(!Entrust::can('delete-skill') ){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$this->logActivity(['module' => 'skill-matrix','unique_id' => $skill->id,'activity' => 'activity_deleted']);

		deleteCustomField($this->form, $skill->id);
		
        $skill->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/skill')->withSuccess(trans('messages.skill').' '.trans('messages.deleted'));
	}
}
