<?php
namespace App\Http\Controllers\Client;

use App\CustomClient;
use Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Auth\Events\Registered;
use App\Notifications\ActivationToken;
use Illuminate\Support\Facades\App;

class RegisterController extends Controller
{
    
    use \App\Http\Controllers\BasicController;
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['guest','feature_available:enable_user_registration'])->only('showRegistrationForm');
    }

    public function showRegistrationForm()
    {
        return view('customclient.register');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $validation_messages = [
            'user.regex' => trans('messages.username_rules'),
            'password.regex' => trans('messages.password_rules'),
        ];

        $rules = [
            'email' => 'required|email|max:255|unique:users',
            'title' => 'required|max:255',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'username' => 'required|max:255|unique:users|regex:/^[a-zA-Z0-9_\.\-]*$/',
            'password' => 'required|min:6|confirmed|regex:/^.*(?=.{2,})(?=.*[a-zA-Z])(?=.*[0-9]).*$/',
            'password_confirmation' => 'required'
        ];

        $niceNames = array();

        if(config('config.enable_tnc') && !\Auth::check()){
            $rules['tnc'] = 'accepted';
            $niceNames = [
                'tnc' => 'terms and conditions'
            ];
        }

        $validator = Validator::make($data, $rules,$validation_messages);
        $validator->setAttributeNames($niceNames); 

        return $validator;
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        $client = CustomClient::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        if(config('config.enable_email_verification') && !\Auth::check()){
            $activation_token = randomString(30);
            $client->activation_token = $activation_token;
            $client->status = 'pending_activation';
            $client->save();
        } elseif(config('config.enable_account_approval') && !\Auth::check()) {
            $client->status = 'pending_approval';
            $client->save();
        } else {
            $client->status = 'active';
            $client->save();
        }

        return $client;
    }

    public function register(Request $request)
    {
        
        if(!\App\Role::whereIsDefault(1)->count() && !\Auth::check()){
            if($request->has('ajax_submit')){
                $response = ['message' => trans('messages.no_default_role_for_user'), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors(trans('messages.no_default_role_for_user'));
        }

        if(!\App\Designation::whereIsDefault(1)->count() && !\Auth::check()){
            if($request->has('ajax_submit')){
                $response = ['message' => trans('messages.no_default_designation_for_user'), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors(trans('messages.no_default_designation_for_user'));
        }


        $this->validator($request->all())->validate();

        if($request->has('g-recaptcha-response')){
            $url = "https://www.google.com/recaptcha/api/siteverify";
            $postData = array(
                'secret' => config('config.recaptcha_secret'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->getClientIp()
            );
            $gresponse = postCurl($url,$postData);

            if(!$gresponse['success']){
                if($request->has('ajax_submit')){
                    $response = ['message' => 'Please verify the captcha again!', 'status' => 'error']; 
                    return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
                }
                return redirect()->back()->withInput()->withErrors('Please verify the captcha again!');
            }
        }

        $validation = validateCustomField('client-registration-form',$request);

        if($validation->fails()){
            if($request->has('ajax_submit')){
                $response = ['message' => $validation->messages()->first(), 'status' => 'error']; 
                return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
            }
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }

        event(new Registered($client = $this->create($request->all())));
        
         $client->clientAssignUser()->sync(($request->input('assign_user_id')) ? : []);
         
        //$role = \App\Role::whereIsDefault(1)->first();
        //$client->roles()->sync(($request->input('role_id')) ? explode(',',$request->input('role_id')) : (isset($role) ? [$role->id] : []));

        //$designation = \App\Designation::whereIsDefault(1)->first();
        $query = \App\User::with('profile')->whereHas('profile',function($qry){
            $qry->where('designation_id','3');
        });
        $managers = $query->first();

        $profile = new \App\ClientProfile;
        $profile->title = $request->input('title');
        $profile->first_name = $request->input('first_name');
        $profile->last_name = $request->input('last_name');
        $profile->mobile = $request->input('work_phone');
        $profile->service_type_id = $request->input('task_category_id');
        $profile->territory_head_id = ($request->has('territory_head_id') ? $request->input('territory_head_id') : null);
        $profile->added_by = \Auth::user()->id;
        $profile->service_type_id = $request->input('task_category_id');
        $profile->sla_hours = 0;
        if($request->has('sla_hours') && $request->input('sla_hours') != ''){
            $profile->sla_hours = $request->input('sla_hours');
        }
        
        $profile->manager_id = ($request->input('manager_id') ? : (isset($managers) ? $managers->id : null));
        $client->clientprofile()->save($profile);
      //  $client->notify(new ActivationToken($client));

        /* if($request->has('send_welcome_email')){
            $template = \App\Template::whereCategory('welcome_email')->first();
            $body = isset($template->body) ? $template->body : 'Hello [NAME], Welcome to '.config('config.application_name');
            $body = str_replace('[NAME]',$client->full_name,$body); 
            $body = str_replace('[PASSWORD]',$request->input('password'),$body);
            if(!config('config.login'))
            $body = str_replace('[USERNAME]',$client->username,$body);
            $body = str_replace('[EMAIL]',$client->email,$body);

            $mail['email'] = $client->email;
            $mail['subject'] = isset($template->subject) ? $template->subject : 'Welcome to '.config('config.application_name');

           \Mail::send('emails.email', compact('body'), function($message) use ($mail){
                $message->to($mail['email'])->subject($mail['subject']);
            }); 
            $this->logEmail(array('to' => $mail['email'],'subject' => $mail['subject'],'body' => $body));
        }*/

        $data = $request->all();
        storeCustomField('client-registration-form',$client->id, $data);

        $response_msg = ['message' => trans('messages.user_registered'), 'status' => 'success']; 
        return response()->json($response_msg, 200, array('Access-Controll-Allow-Origin' => '*'));
    }
}
