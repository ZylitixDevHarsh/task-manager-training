<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;

class TwoFactorController extends Controller
{

    public function verifySecurity(){
        return view('customclient.verify_security');
    }

    public function postVerifySecurity(Request $request){

        $two_factor_auth = $request->input('two_factor_auth');

        if($two_factor_auth == '' || $two_factor_auth != session('two_factor_auth'))
            return redirect('/verify-security')->withErrors(trans('messages.invalid_two_factor_auth_code'));

        if($two_factor_auth == session('two_factor_auth')){
            session()->forget('two_factor_auth');
            return redirect('/dashboard');
        }
    }
}