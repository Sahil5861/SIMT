<?php

namespace App\Traits;

trait OtpTrait
{

    protected $template_ids = [
        // 'otp' => 1707177624530597083,
        'otp'    =>   1707177685418983197,
        'thanks' =>   1707177692298778268,
        'payment_success' => 1707177763802374672,
    ];

    public function getOTPMessage($otp)
    {
     
        // return "Hello, {$otp} is your One Time Password(OTP) for SITASRM. This OTP is valid for 10 minutes. - SITASRM Institute of Management And Technology";

        return "Hello, {$otp} is your One Time Password (OTP) for SITASRM Institute of Management And Technology. This OTP is valid only for 10 minutes.";
    }


    public function getThanksMessage($name, $phone){
        // return "Dear {$name}, Thank you for registering! Registered Mobile No: {$phone} Log in now https://www.simt.net.in/apply-now and complete your application to secure your admission. Regards, SITASRM Institute of Management And Technology";

        return "Dear {$name}, Thank you for registering! Registered Mobile No: {$phone} Log in now https://simt.net.in/apply-now and complete your application to secure your admission. Regards, SITASRM Institute of Management And Technology";
    }


    public function getPaymentSuccessMessage($name, $course, $txnid){
        return "Dear {$name}, your registration fee for {$course} has been successfully received. Txn ID: {$txnid} Please log in at https://www.simt.net.in/apply-now to download fee receipt. Regards, SITASRM Institute of Management And Technology";
    }

    public function getTemplateId($key)
    {
        return $this->template_ids[$key] ?? null;
    }

    public function createSMSUrl($mob, $msg, $template_id){
        $auth   = env('SMS_AUTH_KEY');
        $sender = env('SMS_SENDER_ID');

        return "https://api.datagenit.com/sms?auth={$auth}&msisdn={$mob}&senderid={$sender}&message={$msg}&template_id={$template_id}&type=0";
    }


    public function sendSMScUrl($url){
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_POST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            return curl_error($ch);
        }

        curl_close($ch);

        return $result;
    }


    private function sendToExternalAPI($data)
    {
        $url = "https://crm.groweon.com/capture/website/5e1b18c4c6a6d31695acbae3fd70ecc6";

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return ['status' => false, 'message' => $error];
        }

        curl_close($ch);

        return ['status' => true, 'response' => $response];
    }
}