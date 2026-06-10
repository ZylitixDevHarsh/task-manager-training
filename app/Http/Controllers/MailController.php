<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;

use Illuminate\Support\Facades\Http;
use Jumbojett\OpenIDConnectClient;
use GuzzleHttp\Client;
use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use App\Services\GraphMailService;
class MailController extends Controller
{
    public $accesstoken;

    public function __construct()
    {
     
    }
    public function sendEmail(){
        $subject = 'First Message from MS Graph API';
        $message = '{
                        "message": {
                            "subject": "First Message from MS Graph API",
                            "body": {
                             "contentType": "HTML",
                            "content": "<p> Hello</p> <b>World</b>"
                            },
                            "toRecipients": [
                            {
                                "emailAddress": {
                                "address": "jatin.dhorajiya@unisonglobus.com"
                                }
                            }
                            ],
                            "ccRecipients": [
                            {
                                "emailAddress": {
                                "address": "jatin.dhorajiya@unisonglobus.com"
                                }
                            }
                            ]
                        },
                        "saveToSentItems": "false"
                        }';

       // EmailController::send_email_graph($subject,$message);
      //  return GraphMailService::sendEmailGraph($subject, $message);
        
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
                    CURLOPT_POSTFIELDS =>'{
                    "message": {
                        "subject": "First Message from MS Graph API",
                        "body": {
                        "contentType": "HTML",
                        "content": "<p> Hello</p> <b>World</b>"
                        },
                        "toRecipients": [
                        {
                            "emailAddress": {
                            "address": "jatin.dhorajiya@unisonglobus.com"
                            }
                        }
                        ],
                        "ccRecipients": [
                        {
                            "emailAddress": {
                            "address": "jatin.dhorajiya@unisonglobus.com"
                            }
                        }
                        ]
                    },
                    "saveToSentItems": "false"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$access_token
                    ),
                    ));

                    $response = curl_exec($curl);

                    curl_close($curl);
                    echo $response;
    
    }
}

