<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Entrust;
use App\Email;

Class EmailController extends Controller{
    use BasicController;

	public function index(){

		$table_data['email-table'] = array(
			'source' => 'email',
			'title' => 'Email Log',
			'id' => 'email_table',
			'data' => array(
        		trans('messages.option'),
        		trans('messages.from'),
        		trans('messages.to'),
        		trans('messages.subject'),
        		trans('messages.date')
        		),
			'form' => 'email-log-filter-form'
			);

		$assets = ['datatable'];

		return view('email_log.index',compact('table_data','assets'));
	}

	public function lists(Request $request){
		$query = Email::whereNotNull('id');

        if($request->has('start_date') && $request->has('end_date'))
            $query->whereBetween('created_at',[$request->input('start_date').' 00:00:00',$request->input('end_date').' 23:59:59']);

        $emails = $query->get();
        
        $rows = array();

        foreach($emails as $email){

			$rows[] = array(
				'<div class="btn-group btn-group-xs">'.
				'<a href="#" data-href="/email/'.$email->id.'" class="btn btn-xs btn-default" data-toggle="modal" data-target="#myModal"> <i class="fa fa-arrow-circle-right" data-toggle="tooltip" title="'.trans('messages.view').'"></i></a></div>',
				$email->from_address,
				$email->to_address,
				$email->subject,
				showDateTime($email->created_at)
				);
        }
        $list['aaData'] = $rows;
        return json_encode($list);
	}
	

	public static function send_email_graph($subject,$message,$status=null)
	{
		  $access_token_url = config('mail.access_token_url');
		  $refresh_token = config('mail.refresh_token');
		  $grant_type = config('mail.grant_type');
		  $scope = config('mail.scope');
		  $client_id = config('mail.client_id');
		  if($status == null)
		  {
			$access_token = config('config.noreply_access_token');
		  }
		  else
		  {
			$access_token = config('config.no-reply_access_token');
		  }
		 
		  $client_secret = config('mail.client_secret');
			
		
		    // Send Email 
			$header=array(
				'Content-Type: application/json',
				'Authorization: Bearer'.$access_token
			);	  
			$curl = curl_init();
			curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://graph.microsoft.com/v1.0/me/sendMail',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => $message,
			CURLOPT_HTTPHEADER => $header,
			));
			$response = curl_exec($curl);
			$response=json_decode($response, true);
            
		
			if(isset($response['error']['code']) || $response['error']['code']=='InvalidAuthenticationToken')
			{
				   // Refresh Token  
						$curl = curl_init();        
						curl_setopt_array($curl, array(
						CURLOPT_URL => $access_token_url,
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST',
						CURLOPT_POSTFIELDS => 'client_id='.$client_id.'&scope='.$scope.'&refresh_token='.$refresh_token.'&grant_type='.$grant_type.'&client_secret='.$client_secret,
						CURLOPT_HTTPHEADER => array(
							'Content-Type: application/x-www-form-urlencoded',
							'Cookie: buid=0.AVYAiJgCUFJ-CUmAHzNnLVy10boUhwJP5GZPneMoeVvURCKfALI.AgABBAIAAADnfolhJpSnRYB1SVj-Hgd8AgDs_wUA9P8VvM5l_UX9Q7N7Vyuk5RoZQCJDHSNqRjxPEqbAcsMx6U_VQEtykQGX3gMj0YcYs4wcpTiF-KOQ4cYwbp9wuo6y6GgXqHmjM9ONcv1xYQmPzo3LBjA-fZlkeI5pBOkWi4YhBsmmhclugcZK2puHkNNUvcHhHpyZTLmwNiIU0VDk-D08lg3mqJG13SS4bnkEybo4x0yDrwEFHlJk0U0Wog1uzAaxwesrQAqstfaFbgJRim5pCaLWL34SuSu7X0_xPdZ8pwGAsVWYzfYv5zjFt-D3X9lfBI5u_1fbHN_5REiYWAA0i9TY3ZoIEP4nr8WIUI9cXf4XrlwjtfDNqFOAyY4Y97vTyq3hCPDavo7z9y0ZWJm6qXBg4gzlP5fzFgVOb4TpnQ_Bjv_FWo6uoxQOorZYl6TIbSO43Sx8DQxdnWb2cDO-zqGC4m-Jh6ohhOyJAis97HB2NJNTvA1Tf16Z5A1b1UqodjiPcnvN0d-0LgRc9RHmBBxkewhU4B574HpqCvu6Jh3_8eokcb3uiA2-Q8_JFP0Fn3mDS-bSUn4l0ctt3jLeHnrarTuOExeM2KJ9ili5H9-hXGyO4EI4It_Iza7eJV7QT78; fpc=AvOhtO3u3nVPpGqPU7ogXpgyZeRoAQAAAAzG5twOAAAA; stsservicecookie=estsfd; x-ms-gateway-slice=estsfd'
						  ),
						));
						$response = curl_exec($curl);
						curl_close($curl);
						$response1=json_decode($response, true);
						if (!array_key_exists("access_token", $response1)){
                            $response = ['message' => trans('messages.task').' '.trans('messages.added').'! but, Email not sent..', 'status' => 'error',]; 
						    return $response;	
						}
						$accesstoken_new=$response1['access_token'] ;

						$header=array(
							'Content-Type: application/json',
							'Authorization: Bearer '.$accesstoken_new
						);
						
						$config = \App\Config::firstOrNew(['name' => 'access_token']);
						$config->value = $accesstoken_new;
						$config->save();
						
						// send email
						$curl = curl_init();
						curl_setopt_array($curl, array(
						CURLOPT_URL => 'https://graph.microsoft.com/v1.0/me/sendMail',
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST',
						CURLOPT_POSTFIELDS => $message,
						CURLOPT_HTTPHEADER => $header,
						));
						$response = curl_exec($curl);
						$response=json_decode($response, true);	
						
					
			}
		 
		
	}
	public function show(Email $email){
		return view('email_log.show',compact('email'));
	}
}
?>