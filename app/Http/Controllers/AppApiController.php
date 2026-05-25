<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdmissionApply;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentSuccessMail;
use App\Models\City;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Traits\OtpTrait;

class AppApiController extends Controller
{

    use OtpTrait;


    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'required|email|max:255',
            'course'        => 'required|string|max:100',
            'city'          => 'required|string|max:100',
            'qualification' => 'required|string|max:100',
            'message'       => 'nullable|string|max:1000',
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }
 
        $apply = AdmissionApply::create([
            'username'          => $request->name,
            'mobile_number'         => $request->phone,
            'email'         => $request->email,
            'discipline'        => $request->course,
            'city'          => $request->city,
            'qualification' => $request->qualification,
            'message'       => $request->message ?? null,
            'type'          => 'Landing Page',
            'consent'       => 1,
        ]);


        // send to external API

        $externalData = [
            'email'               => $request->email,
            'mobile'              => $request->phone, // ❗ phone nahi, mobile use karo
            'contact_person'      => $request->name ?? 'Student',
            'company_name'        => 'Admission Form',
            'country'             => 'India',

            'city'                => $request->city ?? 'Unknown',

            'product_service'     => $request->course ?? 'General Inquiry',
            'describe_requirement'=> 'New Enquiry Application',

            'source'              => 'https://admissions.simt.net.in',
            'description[]'       => '',
            'description[]'       => '',
        ];

        $apiResponse = $this->sendToExternalAPI($externalData);



        // send SMS on number
        
        $name = $apply->username;
        $phone = $apply->mobile_number;


        $message = "Dear {$name}, thanks for your interest in PGDM at SITASRM Institute of Management And Technology. Click here to complete your application now to secure your seat: https://simt.net.in/apply-now. Our team will contact you shortly.";
        $msg = urlencode($message);
        
        $template_id = 1707177692301931237;
        
        $url = $this->createSMSUrl($phone, $msg, $template_id);

        $response    = $this->sendSMScUrl($url);
        
        // dd('stop !!', $response);exit;
        
        $res = json_decode($response);

        return response()->json([
            'success' => true,
            'message' => 'Your enquiry has been submitted successfully. Our admissions team will contact you shortly.',
            'data'    => [
                'id' => $apply->id,
            ],
            'apiResponse' => $apiResponse
        ], 201);
    }



    public function sendToEXternal(Request $request)
    {
        $externalData = [
            'email'               => $request->email,
            'mobile'              => $request->mobile, // ❗ phone nahi, mobile use karo
            'contact_person'      => $request->name ?? 'Student',
            'company_name'        => 'Admission Form',
            'country'             => 'India',

            'city' => City::where('id', $request->city)->value('city') ?? 'Unknown',

            'product_service'     => $request->discipline ?? 'General Inquiry',
            'describe_requirement'=> 'New Admission Application',

            'source'              => 'www.simt.net.in',
            'description[]'       => '',
            'description[]'       => '',
        ];

        $apiResponse = $this->sendToExternalAPI($externalData);

        if (!$apiResponse['status']) {
            return response()->json([
                'status' => false,
                'message' => 'External API failed',
                'error'   => $apiResponse['message']
            ]);
        }

        return response()->json([
            'status'   => true,
            'message'  => 'API call success',
            'data'     => $externalData,
            'api_raw'  => $apiResponse['response']
        ]);
    }



    public function sendPaymentMail(Request $request)
    {
        $email = $request->email;


        $rec_no = 'REC-' . time() . '-' . rand(1000, 9999);
        // Application Object
        $application = (object) [
            "email" => $request->email,
            "id" => 123456,
            "discipline" => 'PGDM',
            "fees_amount" => 1000,
            "username" => "Sahil",
            "receipt_no" => $rec_no
        ];

        // PDF Data Object
        $data = (object) [
            'application_id' => 'APP-' . date('Y') . '-' . str_pad($application->id, 4, '0', STR_PAD_LEFT),
            'receipt_no' => $rec_no,
            'receipt_date' => now()->format('d-m-Y h:i A'),
            'name' => 'Sahil',
            'transaction_date' => now()->format('d-m-Y h:i A'),
            'course' => 'PGDM',
            'session' => '2026-2027',
            'amount' => 1000,
            'amount_words' => 'One Thoudsand',
            'transaction_id' => 'OM2604301328261201697025V',
            'tx_status' => 'Payment Successfull',
            'tx_mode' => 'PhonePay',
        ];


        // return response()->json([
        //     'data' => $data
        // ]);

        // Ensure folder exists
        $filePath = storage_path('app/public/receipts/'.$data->receipt_no.'.pdf');
        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0777, true);
        }

        // Generate PDF
        $pdf = Pdf::loadView('pdf.receipt', compact('data'));
        $pdf->save($filePath);

        // Send Mail
        Mail::to($email)->send(
            new PaymentSuccessMail($filePath, $application)
        );

        return response()->json([
            'status' => true,
            'message' => 'Mail Sent Successfully'
        ]);
    }

    public function sendregisterMail(Request $request)
    {
        $email = $request->email;
        $name = $request->name;
        $phone = $request->phone;

        Mail::to($email)->send(
            new \App\Mail\AdmissionApplicationMail($name, $email, $phone)
        );

        return response()->json([
            'status' => true,
            'message' => 'Registration Mail Sent Successfully'
        ]);
    }
}
