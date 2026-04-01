<?php

namespace App\Livewire\Traits;

trait SendMessage
{
    public function SendOtp($phone_no, $template_id, $message)
    {
        $username = 'Quickcabtaxiservice';
        $password = 'Quickcabtaxiservice';
        $sms_type = '3';
        $template_id = $template_id;
        $sender = 'QCTAXI';
        $message = $message;
        $mobile_number = $phone_no;

        $url = "http://api.bulksmsgateway.in/sendmessage.php?user=" . $username . "&password=" . $password . "&mobile=" . $mobile_number . "&message=" . rawurlencode($message) . "&sender=" . $sender
            . "&type=3&template_id=" . $template_id;
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "accept: application/json; charset=utf-8",
                "cache-control: no-cache",
                "content-type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        //dd($response);
        $result = json_decode($response,true);
        if ($err) {
            return false;
            
        } else {
            if($result['status'] == 'success')
            {
                return true;
            }
            return false;
        }
        return $response;
    }
}
