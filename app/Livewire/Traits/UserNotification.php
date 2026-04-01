<?php

namespace App\Livewire\Traits;

use App\Models\User;

trait UserNotification
{
    public function sendNotification($id,$title, $msg) {

        $user = User::find($id);
        if($user->device_token)
        {

            // Read service account details
            $path = storage_path() . '/app/public/token/quickcab-e220a-firebase-adminsdk-4fx4q-12dc088c24.json';
            $authConfigString = file_get_contents($path);
            
            // Parse service account details
            $authConfig = json_decode($authConfigString);
            
            // Read private key from service account details
            $secret = openssl_get_privatekey($authConfig->private_key);
            
            // Create the token header
            $header = json_encode([
                'typ' => 'JWT',
                'alg' => 'RS256'
            ]);
            
            // Get seconds since 1 January 1970
            $time = time();
            
            // Allow 1 minute time deviation between client en server (not sure if this is necessary)
            $start = $time - 60;
            $end = $start + 3600;
            
            // Create payload
            $payload = json_encode([
                "iss" => $authConfig->client_email,
                "scope" => "https://www.googleapis.com/auth/firebase.messaging",
                "aud" => "https://oauth2.googleapis.com/token",
                "exp" => $end,
                "iat" => $start
            ]);
            
            // Encode Header
            $base64UrlHeader = $this->base64UrlEncode($header);
            
            // Encode Payload
            $base64UrlPayload = $this->base64UrlEncode($payload);
            
            // Create Signature Hash
            $result = openssl_sign($base64UrlHeader . "." . $base64UrlPayload, $signature, $secret, OPENSSL_ALGO_SHA256);
            
            // Encode Signature to Base64Url String
            $base64UrlSignature = $this->base64UrlEncode($signature);
            
            // Create JWT
            $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
            
            //-----Request token, with an http post request------
            $options = array('http' => array(
                'method'  => 'POST',
                'content' => 'grant_type=urn:ietf:params:oauth:grant-type:jwt-bearer&assertion='.$jwt,
                'header'  => "Content-Type: application/x-www-form-urlencoded"
            ));
            $context  = stream_context_create($options);
            $responseText = file_get_contents("https://oauth2.googleapis.com/token", false, $context);
            
            $response = json_decode($responseText);
            
            $url = 'https://fcm.googleapis.com/v1/projects/quickcab-e220a/messages:send';

            $DeviceToken = $user->device_token;

            $access_token =  $response->access_token;
            
            $priority = "high";

            $myObj = new \stdClass();
            $myObj->message = [];
            $myObj->message['token'] = $DeviceToken;
           // $myObj->message['priority'] = $priority;
            $myObj->message['notification'] = [];
            $myObj->message['notification']['title'] = $title ;
            $myObj->message['notification']['body'] =$msg;
        
            
            $myJSON = json_encode($myObj);
            

            $headers = [
                'Authorization: Bearer ' . $access_token,
                'Content-Type: application/json',
            ];
        
            // CURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);

            $output = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);
           /*  dump($err);
            dd($output); */

            return response()->json([
                "status" => true,
                "message" => "Notification send successfully",
            ]);
            
        }    
    }
    
     // This function is needed, because php doesn't have support for base64UrlEncoded strings
    public function base64UrlEncode($text)
    {
        return str_replace(
            ['+', '/', '='],
            ['-', '_', ''],
            base64_encode($text)
        );
    }
}
