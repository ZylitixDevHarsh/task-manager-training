<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Entrust;
use App\Skill;
use App\SkillEmployee;
class SkillMatrixController extends Controller
{
    use BasicController;
    protected $form = 'skill-matrix-form';

    public function index(){
        if(!Entrust::can('skill-matrix-dashboard'))
        return redirect('/home')->withErrors(trans('messages.permission_denied'));

        $skill_categorys = \App\SkillCategory::all();
        $designations = \App\SkillDesignation::all();
        $skills=\App\Skill::all();
	  
		    $users=\App\TeamUser::groupBy('user_id')->where('team_leader_id',\Auth::user()->id)->pluck('user_id','id')->all();
    		$users_2=\App\TeamUser::groupBy('user_id')->whereIn('team_leader_id',$users)->pluck('user_id','id')->all();
    		$users = array_unique(array_merge($users, $users_2), SORT_REGULAR);
            array_push($users, \Auth::user()->id);
          
	   if(Entrust::can('manage-all-skill')){
            $userProfiles = \DB::table('profiles')
            ->join('users', 'profiles.user_id', '=', 'users.id')
            ->join('designations', 'profiles.designation_id', '=', 'designations.id')
            ->where('users.status','=','active')
            ->select('users.*', 'profiles.*','designations.name as designations_name')
            ->get();
        }
        else
        {
            
            $userProfiles = \DB::table('profiles')
            ->join('users', 'profiles.user_id', '=', 'users.id')
            ->join('designations', 'profiles.designation_id', '=', 'designations.id')
            ->whereIn('users.id',$users)
            ->where('users.status','=','active')
            ->select('users.*', 'profiles.*','designations.name as designations_name')
            ->get();
           
           // $userProfiles = \App\Profile::whereIn('user_id',$users)->where('status','=','active')->get();
        }  
		   
       $row=array();
	   $row1=array();
	   foreach($userProfiles as $userProfile)
		   {       
               foreach($skills as $skill)
               {
                   $emp_skills_querys = \App\SkillEmployee::where('skill_id','=',$skill->skill_id)->where('emp_id','=',$userProfile->user_id)->first();   
              
                   $row[] = array(
                        'emp_id'=> $emp_skills_querys['emp_id'],
                        'emp_skill_id'=>$emp_skills_querys['skill_id'],
                        'designation_id'=>$emp_skills_querys['designation_id'],
                        'approved'=>$emp_skills_querys['approved']
                    );
               }       
			   $row1[] = array(
				   'user_name'=>$userProfile->first_name.' '.$userProfile->last_name,
				   'user_id'=>$userProfile->user_id,
				   'designations_name'=>$userProfile->designations_name,
				   'departments_name'=>$userProfile->department_name,
                   'employee_code'=>$userProfile->employee_code,
			   );
		   }
        $emp_skills=$row;
        $users=$row1;	
        return view('skill_matrix_dashboard.index',compact('skill_categorys','designations','skills','users','emp_skills'));
    }
    public function store(Request $request,SkillEmployee $skillemployee)
    {       
        $data = $request->all();
        $skill_ids=$request->get('skill');
        //save data
       
        foreach($skill_ids as $skill)
        {
           
            $data['emp_id'] = ($request->input('user_id')) ? : null;
            $data['emp_code'] = ($request->input('employee_code')) ? : null;
            $data['designation_id'] = ($request->input('skill_designation')) ? : null;
            $data['skill_id'] = $skill;
           // $skillcrate=$skillemployee->fill($data); 
            $skillemployee->create($data);
        }
      
        $employee_name=\App\Profile::where('user_id',$request->input('emp_id'))->first();
        $employee_email=\App\User::where('id',$request->input('emp_id'))->first();
        $team_leader_ids=\App\TeamUser::where('user_id',$request->input('emp_id'))->get();
        $skill_names=\App\Skill::where('skill_id',$request->input('skill_id'))->first();
        foreach($team_leader_ids as $team_leader_id)
        {
            $team_leaders_name=\App\User::where('id',$team_leader_id->team_leader_id)->first(); 
            //$team_leaders_name->email;
            
            $template = \App\Template::whereSlug('employee-skill-email')->first();
            $body = ($template) ? $template->body : '';
            $subject = ($template) ? $template->subject : '';
            $body = str_replace('[NAME]',$team_leaders_name->username,$body);
            $body = str_replace('[SKILL_NAME]',$skill_names->skill_name,$body);
            $body = str_replace('[EMPOYEE_NAME]',$employee_name->first_name.' '.$employee_name->last_name,$body);
            $body = str_replace('[EMPOYEE_EMAIL]',$employee_email->email,$body);
            $body = str_replace('[CURRENT_DATE_TIME]',showDateTime(date('Y-m-d H:i:s')),$body);
            $mail['subject'] = $subject;
            $mail['email'] = $team_leaders_name->email;
            //sent email to teamleader
            $Body_Message = [
                                "message" => [
                                    "subject" => $subject,
                                    "body" => [
                                        "contentType" => "HTML",
                                        "content" => $body,
                                    ],
                                    "toRecipients" => [
                                        ["emailAddress" => ["address" => $team_leaders_name->email]],
                                    ],
                                    "ccRecipients" => [
                                        ["emailAddress" => ["address" => $employee_email->email]],
                                    ],
                                ],
                                "saveToSentItems" => "true",
                            ];		
            $message=json_encode($Body_Message, true);  
            EmailController::send_email_graph($subject,$message);
            $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));
        }
        $this->logActivity(['module' => 'skill-matrix','unique_id' => $skillemployee->emp_skill_id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.added'), 'status' => 'success' ,'redirect'=>'/skill-matrix-dashboard']; 
           
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.skill').' '.trans('messages.added'));	
    }
    public function create(){

        $skill_categorys = \App\SkillCategory::pluck('skill_cat_name','skill_cat_id')->all();
        $user = \App\Profile::where('user_id',\Auth::user()->id)->first();
       

        return view('skill_matrix_dashboard.create',compact('skill_categorys','users','user'));
    }
     //Reject Multiple Skill

     public function deleteEmployeeSkill(Request $request)  
     {  
         $ids=implode($request->skill, ',');
         
         \DB::table("skill_employee")->where('emp_id',$request->input('user_id'))->whereIn('emp_skill_id', explode(",",$ids))->delete();  
         
        
         //$this->logActivity(['module' => 'skill-matrix','unique_id' => $skillemployee->emp_skill_id,'activity' => 'activity_added']);

         if($request->has('ajax_submit')){
             $response = ['message' => trans('messages.skill').' '.trans('messages.deleted'), 'status' => 'success' ]; 
            
             return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
         }
         return redirect()->back()->withSuccess(trans('messages.skill').' '.trans('messages.deleted'));
     } 
}
