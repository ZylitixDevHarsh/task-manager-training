<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\CustomClient;
use App\SubClient;
use Validator;
use File;
use Image;
use Entrust;
use App\Http\Requests\SubClientRequest;

class SubClientController extends Controller
{
    use BasicController;

    protected $form = 'subclient-form';

    public function index(){
        if(!Entrust::can('list-client'))
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
    }    
      public function add_subclient(){
            if(!Entrust::can('list-client'))
                return redirect('/home')->withErrors(trans('messages.permission_denied'));
                $option_clients=getClient();
            $client_id = '';
            return view('subclient.create', compact('option_clients', 'client_id'));
        }
     public function acc_add_subclient(){
            if(!Entrust::can('list-client'))
                return redirect('/home')->withErrors(trans('messages.permission_denied'));
            //$option_clients = $query = \App\CustomClient::get()->pluck('full_name_with_company', 'id')->all();
           /* $option_clients = \App\CustomClient::whereHas('clientprofile',function($qry){
    			$qry->whereHas('manager',function($qry2){
    			    $qry2->whereHas('profile',function($qry3){
    			        $qry3->whereIn('user_access_type',[1,3]);
    			    });
    			});
    		})->get()->pluck('full_name_with_company_manager','id')->all();*/ /***here 1-Account, 3-Account,tax(both) **/
          
                    $option_clients=getClient();
                    $option_clients[9] = 'Unison Globus (Internal - Admin)';
              
            
            $client_id = '';
            return view('subclient.create', compact('option_clients', 'client_id'));
    }      
    public function store(SubClientRequest $request, SubClient $subclient){
        if(!Entrust::can('create-subclient')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
		}
		if($request->has('client_id') && in_array($request->input('client_id'), config('config.unison_client_id'))){
		     if($request->has('ajax_submit')){
		        $response = ['message' => 'You can not create subclient under Unison Globus!', 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
		     }
		     return redirect('/home')->withErrors('You can not create subclient under Unison Globus!');
		}
		if($request->has('name') && $request->has('client_id')){
		    $name = $request->input('name');
		    $client_id = $request->input('client_id');
		    $subclients = \App\SubClient::where('client_id',$client_id)->where('name',$name)->get();
		    if(count($subclients)){
		        if($request->has('ajax_submit')){
    		        $response = ['message' => $name.' - subclient is already exists!', 'status' => 'error']; 
    	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    		     }
    		     return redirect('/home')->withErrors($name.' - subclient is already exists!');
		    }
		}

        $validation = validateCustomField($this->form,$request);
        if($validation->fails()){
            if($request->has('ajax_submit')){
                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }

        $data = $request->all();
	    $subclient->fill($data);
        $subclient->status = 1;
        $subclient->save();
        $this->logActivity(['module' => 'subclient','unique_id' => $subclient->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.subclient').' '.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess(trans('messages.subclient').' '.trans('messages.added'));
    }

    public function lists(Request $request){
        $subclients = SubClient::all();
         $counts = array();
        if($request->has('client_id'))
            $subclients = \App\SubClient::where('client_id',$request->input('client_id'))->get();
         
        foreach($subclients as $sub_client)
        {
            $subclients_task = \App\Task::where('subclient_id',$sub_client->id)->count();
            $subclients_taskCount = $subclients_task +  \App\TaxTask::where('subclient_id',$sub_client->id)->count();
            $counts[$sub_client->id]= $subclients_taskCount;
        }
        return view('subclient.list',compact('subclients','counts'))->render();
    }

    public function fetch($id, Request $request){
        if($request->has('client_id')) $id = $request->input('client_id');
        $subclients = \App\SubClient::where('client_id',$id)->get()->pluck('name', 'id')->all();
        $response = ['message' => $subclients, 'status' => 'success']; 
        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    }

    public function edit($id){
    	$sub_client = SubClient::find($id);
    	if(!$sub_client)
            return view('global.error',['message' => trans('messages.permission_denied')]);

        return view('subclient.edit',compact('sub_client'));
    }

    public function update($id,Request $request){
    	$sub_client = SubClient::find($id);

    	if(!$sub_client){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect()->back()->withErrors(trans('messages.permission_denied'));
		}

        $input = array('client_id' => $sub_client->client_id);
        $request->merge($input);

        
        $sub_client->name = $request->input('name');
        $sub_client->save();

        $this->logActivity(['module' => 'subclient','secondary_module' => 'subclient','unique_id' => $sub_client->client_id,'secondary_id' => $sub_client->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.sub').''.trans('messages.client').' '.trans('messages.updated'), 'status' => 'success','redirect'=>$sub_client->client_id]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess(trans('messages.sub').''.trans('messages.client').' '.trans('messages.updated'));
    }

    public function destroy($id,Request $request){
    	$sub_client = SubClient::find($id);

    	if(!$sub_client){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect()->back()->withErrors(trans('messages.permission_denied'));
		}

        $this->logActivity(['module' => 'subclient','secondary_module' => 'sub_client','unique_id' => $sub_client->client_id,'secondary_id' => $sub_client->id,'activity' => 'activity_deleted']);

		$sub_client->delete();
        
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.sub').' '.trans('messages.client').' '.trans('messages.deleted'), 'status' => 'success' ,'redirect'=>$sub_client->client_id]; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess(trans('messages.sub').''.trans('messages.task').' '.trans('messages.deleted'));
    }
}