<?php
namespace App\Http\Controllers;
use Response;
use Illuminate\Http\Request;
use Entrust;
use App\SkillEmployee;

class SkillEmployeeController extends Controller
{
    use BasicController;
    protected $form = 'skill-employee-form';
    public function index(){
        
    }
    public function list(){

    }

    // store skill data
    public function store(Request $request,SkillEmployee $skillemployee){	
        print_r($request) ;
		
        return response()->json(['success'=>'Laravel ajax example is being processed.']);
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.skill').' '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		//return redirect()->back()->withSuccess(trans('messages.skill').' '.trans('messages.added'));	
	}
}
