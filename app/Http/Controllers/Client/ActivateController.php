<?php

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\ActivationToken;

class ActivateController extends Controller
{
    public function __construct()
    {
        $this->middleware('feature_available:enable_email_verification');
    }

    public function resendActivation(){
    	return view('customclient.resend_activation');
    }

    public function postResendActivation(Request $request){

        $client = \App\CustomClient::whereEmail($request->input('email'))->first();

        if(!$client){
            $response = ['message' => trans('messages.no_client_with_email'), 'status' => 'error']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        } elseif($client->status != 'pending_activation'){
            $response = ['message' => trans('messages.account_already_activated'), 'status' => 'error']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
        $client->notify(new ActivationToken($client));
        $response = ['message' => trans('messages.activation_email_sent'), 'status' => 'success']; 
        return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
    }

    public function activateAccount($token){

        if($token == null)
            return redirect('/login');

        $client = \App\CustomClient::whereActivationToken($token)->first();

        if(!$client)
            return redirect('/login')->withErrors(trans('messages.invalid_link'));

        if($client->status != 'pending_activation')
            return redirect('/login')->withErrors(trans('messages.invalid_link'));

        $client->status = (config('config.enable_account_approval')) ? 'pending_approval' : 'active';
        $client->save();
        return redirect('/login')->withSuccess(trans('messages.account_activated'));
    }
}