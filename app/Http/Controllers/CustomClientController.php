<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CustomClientController extends Controller
{


    public function loginForm () {
      return view('auth/login');
    }

    public function loginCheck (Request $request) {

      $credentials=array([
        'email'=> $request->email,
        'password'=>$request->password
      ]);
     if (Auth::guard('customclient')->attempt($credentials)){
       echo "1";
     }else {
       echo "0";
     }

    }


}
