<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\CustomClient;
use App\ClientCommitment;
use Validator;
use File;
use Image;
use Entrust;
use App\Http\Requests\CommitmentRequest;

class CommitmentController extends Controller
{
    use BasicController;

    protected $form = 'commitment-form';

    public function index(){
        if(!Entrust::can('list-client'))
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
    }
    
    public function add_commitment(){
        if(!Entrust::can('list-client'))
            return redirect('/home')->withErrors(trans('messages.permission_denied'));
        $option_clients = $query = CustomClient::get()->pluck('full_name_with_company', 'id')->all();
        $client_id = '';
        return view('commitment.create', compact('option_clients', 'client_id'));
    }

    public function store(CommitmentRequest $request, ClientCommitment $commitment){
        if(!Entrust::can('create-client')){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect('/home')->withErrors(trans('messages.permission_denied'));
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
	    $commitment->fill($data);
        $commitment->save();
        $this->logActivity(['module' => 'clientcommitment','unique_id' => $commitment->id,'activity' => 'activity_added']);

        if($request->has('ajax_submit')){
            $response = ['message' =>'Commitment Tax Record'.trans('messages.added'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
		return redirect()->back()->withSuccess('Commitment Tax Record '.trans('messages.added'));
    }

    public function lists(Request $request){
        $commitments = ClientCommitment::all();
        if($request->has('client_id'))
            $commitments = ClientCommitment::where('client_id',$request->input('client_id'))->get();
        
        return view('commitment.list',compact('commitments'))->render();
    }

    public function fetch($id, Request $request){
        if($request->has('client_id')) $id = $request->input('client_id');
        $commitments = \App\ClientCommitment::where('client_id',$id)->get()->pluck('year', 'id')->all();
        $response = ['message' => $commitments, 'status' => 'success']; 
        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    }

    public function edit($id){
    	$commitment = ClientCommitment::find($id);
    	if(!$commitment)
            return view('global.error',['message' => trans('messages.permission_denied')]);

        return view('commitment.edit',compact('commitment'));
    }

    public function update($id,Request $request){
    	$commitment = ClientCommitment::find($id);

    	if(!$commitment){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect()->back()->withErrors(trans('messages.permission_denied'));
		}

        $input = array('client_id' => $commitment->client_id);
        $request->merge($input);

        
        $commitment->year = $request->input('year');
        $commitment->commited = $request->input('commited');
        $commitment->save();

        $this->logActivity(['module' => 'clientcommitment','secondary_module' => 'clientcommitment','unique_id' => $commitment->client_id,'secondary_id' => $commitment->id,'activity' => 'activity_updated']);

        if($request->has('ajax_submit')){
            $response = ['message' => 'Commitment Tax Record '.trans('messages.updated'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess('Commitment Tax Record '.trans('messages.updated'));
    }

    public function destroy($id,Request $request){
    	$commitment = ClientCommitment::find($id);

    	if(!$commitment){
	        if($request->has('ajax_submit')){
	            $response = ['message' => trans('messages.permission_denied'), 'status' => 'error']; 
	            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
	        }
			return redirect()->back()->withErrors(trans('messages.permission_denied'));
		}

        $this->logActivity(['module' => 'clientcommitment','secondary_module' => 'sub_client','unique_id' => $commitment->client_id,'secondary_id' => $commitment->id,'activity' => 'activity_deleted']);

		$commitment->delete();
        
        if($request->has('ajax_submit')){
            $response = ['message' => ' Commitment Tax Record '.trans('messages.deleted'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        return redirect()->back()->withSuccess('Commitment Tax Record '.trans('messages.deleted'));
    }
}