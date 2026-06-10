<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Entrust;
use App\SkillCategory;

class SkillCategoryController extends Controller
{
    use BasicController;
    protected $form = 'skill-category-form';

    public function index(){
        if(!Entrust::can('list-skill-category'))
        return redirect('/home')->withErrors(trans('messages.permission_denied'));

            $data = array(
                    trans('Action'),
                    trans('messages.skill').' '.trans('messages.category'),
                    );

            $data = putCustomHeads($this->form, $data);
            $table_data['skill-category-table'] = array(
                'source' => 'skill-category',
                'title' => 'Skill Category List',
                'id' => 'skill-category-table',
                'data' => $data
            );
            $assets = ['datatable'];
            $menu = 'skill-category';

    return view('skill_category.index',compact('table_data','assets','menu'));
       
    }
     // list skill category data
    public function lists(Request $request){
		if(!Entrust::can('list-skill-category'))
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		
		$skillcategorys = SkillCategory::all();
		$col_ids = getCustomColId($this->form);
        $values = fetchCustomValues($this->form);
        $rows = array();
      
        foreach ($skillcategorys as $skillcategory)
        {
			$row = array(
                '<div class="btn-group btn-group-xs">'.
				(Entrust::can('edit-skill-category') ? '<a href="#" data-href="/skill-category/'.$skillcategory->skill_cat_id.'/edit" class="btn btn-default btn-xs" data-toggle="modal" data-target="#myModal"> <i class="fa fa-edit" data-toggle="tooltip" title="'.trans('messages.edit').'"></i></a> ' : '').
				(Entrust::can('delete-skill-category') ? delete_form(['skill-category.destroy',$skillcategory->skill_cat_id]) : '').
				'</div>',
				$skillcategory->skill_cat_name,
			);
			$id = $skillcategory->skill_cat_id;
			foreach($col_ids as $col_id)
				array_push($row,isset($values[$id][$col_id]) ? $values[$id][$col_id] : '');
	    	$rows[] = $row;
    	}
        $list['aaData'] = $rows;   
        return json_encode($list);
	}

    // store skill category data
    public function store(Request $request, SkillCategory $skillcategory){	

		if(!Entrust::can('create-skill-category')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		$data = $request->all();
        $data['skill_cat_name'] = ($request->input('skill_category')) ? : null;
       
        $skillcategory->fill($data)->save();
		$this->logActivity(['module' => 'skill-matrix','unique_id' => $skillcategory->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.skill').' '.trans('messages.added'));	
	}

    // Edit skill category

    public function edit(SkillCategory $skillcategory){

        if( !Entrust::can('edit-skill-category'))
            return view('global.error',['message' => trans('messages.permission_denied')]);

        $custom_field_values = getCustomFieldValues($this->form,$skillcategory->id);
		return view('skill_category.edit',compact('skillcategory','custom_field_values'));
	}

    //update skill category

    public function update(Request $request, SkillCategory $skillcategory){

		if(!Entrust::can('edit-skill-category')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

        $data = $request->all();
        $data['skill_cat_name'] = ($request->input('skill_category')) ? : null;
        $skillcategory->fill($data)->save();

		updateCustomField($this->form,$skillcategory->id, $data);
        
        $this->logActivity(['module' => 'skill-matrix','unique_id' => $skillcategory->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.category').' '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect('/skill-category')->withSuccess(trans('messages.skill').' '.trans('messages.category').' '.trans('messages.updated'));
	}
   
    // delete skill category

    public function destroy(Request $request, SkillCategory $skillcategory){
		if(!Entrust::can('delete-skill-category') ){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}

		$this->logActivity(['module' => 'skill-matrix','unique_id' => $skillcategory->id,'activity' => 'activity_deleted']);

		deleteCustomField($this->form, $skillcategory->id);
		
        $skillcategory->delete();
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.category').' '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect('/skill-category')->withSuccess(trans('messages.skill').' '.trans('messages.category').' '.trans('messages.deleted'));
	}
	
	public function fetchSkillDesignation(Request $request)
    {
        $data['skill_designations'] = \App\SkillDesignation::where("skill_cat_id", $request->skill_cat_id)->get(["skill_des_name", "skill_des_id"]);
        return response()->json($data);
    }
    public function fetchSkill(Request $request)
    {
       
        $all_skills = \App\Skill::where("skill_cat_id", $request->skill_cat_id)->where("designation_id", $request->skill_designation)->get(["skill_name", "skill_id","designation_id"]);
        foreach($all_skills as $skill)
         {
            $skillemployee=\App\SkillEmployee::where("skill_id", $skill->skill_id)->where("designation_id", $skill->designation_id)->where("emp_id", $request->employee_ids)->pluck('skill_id')->first();
           
            if( $skill->skill_id != $skillemployee){
                $row = array(
                   'skill_name'=> $skill->skill_name,
                   'skill_id'=> $skill->skill_id
                );
                $rows[] = $row;
                $data['skills'] = $rows;
             }
         }
        
         if(!empty($data))
         {
            return response()->json($data);
         }
        
    }
    
    public function  fetchEmployeeSkill(Request $request)
    {
       
        $all_skills = \App\Skill::where("skill_cat_id", $request->skill_cat_id)->where("designation_id", $request->skill_designation)->get(["skill_name", "skill_id","designation_id"]);
        foreach($all_skills as $skill)
         {
            $skillemployee=\App\SkillEmployee::where("skill_id", $skill->skill_id)->where("designation_id", $skill->designation_id)->where("emp_id", $request->employee_ids)->first();
       
            if( $skill->skill_id == $skillemployee['skill_id']){
             
                $row = array(
                   'skill_name'=> $skill->skill_name,
                   'skill_id'=> $skill->skill_id,
                   'emp_skill_id'=> $skillemployee['emp_skill_id']
                );
                $rows[] = $row;
                $data['skills'] = $rows;
             }
         }
        
         if(!empty($data))
         {
            return response()->json($data);
         }
        
    }
}
