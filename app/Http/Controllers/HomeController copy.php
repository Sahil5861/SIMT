<?php

namespace App\Http\Controllers;

use App\Mail\AdmissionApplicationMail;
use App\Mail\AdmissionApplicationMailtoAdmin;
use App\Mail\BroucherMail;
use App\Mail\PaymentFailedMail;
use App\Mail\SendApplyOtp;
use App\Mail\SendLoginOtp;
use App\Models\AdmissinApplyOtp;
use Illuminate\Http\Request;

use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\BlogComment;

use App\Models\AdmissionEnquiry;
use App\Models\AdmissionApply;
use App\Models\AdmissioneContact;
use App\Models\City;
use App\Models\Contact;
use App\Models\State;
use App\Models\BrouchersQuery;
use App\Models\Course;
use App\Models\Page;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Session\Session;

use App\Traits\OtpTrait;

use function Symfony\Component\String\s;

class HomeController extends Controller
{
    use OtpTrait;

    public function home()
    {
        $latest_blogs = Blog::with('author')->whereDate('published_at', '<=', Carbon::today())->latest()->take(3)->get(); // Fetch latest 5 blogs



        return view('frontend.home', compact('latest_blogs'));
    }
    public function contact_save(Request $request)
    {
        $request->validate([
            'fname' => 'required',
            'email' => 'required|email',
            'phone' => 'required|digits:10'
        ]);

        $contact = Contact::where('email', $request->email)->first();

        $contact_otp = $contact->otp;
        $reques_otp = $request->otp;

        if ($contact_otp == $reques_otp) {
            $contact->first_name = $request->input('fname');
            $contact->middle_name = $request->input('middle_name') ?? '';
            $contact->last_name = $request->input('l_name') ?? '';
            $contact->email = $request->input('email');
            $contact->otp = '';
            $contact->mobile = $request->input('phone');
            $contact->message = $request->input('message') ?? '';

            if ($contact->save()) {
                return redirect()->back()->with('success', 'Inquiry Request Sent');
            } else {
                return redirect()->back()->with('error', 'Failed to send inquiry. Please try again.');
            }
        } else {
            $contact->delete();
            return redirect()->back()->with('error', 'Failed to send inquiry. Invalid OTP.');
        }
    }


    public function getCities(Request $request)
    {
        $stateId  = State::where('state', $request->state)->first()->id;
        $cities = City::where('state_id', $stateId)->get();

        if (count($cities) > 0) {
            return response()->json([
                'status' => true,
                'cities' => $cities
            ]);
        } else {
            return response()->json([
                'status' => false,
            ]);
        }
    }

    public function addEnquiry(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required|numeric|digits:10',
            'program' => 'required',
            'state' => 'required'
        ]);

        // AdmissionEnquiry::create([
        //     'name' => $request->input('name'),
        //     'email' => $request->input('email'),
        //     'phone' => $request->input('phone'),
        //     'program' => $request->input('program'),
        //     'specialization' => $request->input('specialization') ?? '',
        //     'state' => $request->input('state'),
        //     'city' => $request->input('city'),
        //     'is_checked' => ($request->input('checked') == 'on') ? 1 : 0,
        // ]);


        AdmissionApply::create([
            'username' => $request->input('name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('phone'),
            'discipline' => $request->input('program'),
            'state' => $request->input('state'),
            'city' => $request->input('city'),
            'approve_for_contact' => ($request->input('checked') == 'on') ? 1 : 0,
            'type' => 'Enquiry'
        ]);

        // Prepare payload
        $payload = [
            [
                "instituteId" => 36,
                "name" => $request->input('name'),
                "emailId" => $request->input('email'),
                "mobile" => $request->input('phone'),
                "programName" => $request->input('program'),
                "specializationName" => $request->input('specialization') ?? '', // Optional: make this dynamic
                "sourceCategory" => "8",
                "sourceId" => "1",
                "sessionId" => "1",
                "campusId" => "45",
                "state" => $request->input('state'),
                "city" => $request->input('city')
            ]
        ];

        $jsonData = json_encode($payload);
        $ch = curl_init('https://clientcrmservice.targetx.in/lead/update/enquiry');

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true); // POST request
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return response()->json(['success' => false, 'message' => 'CRM connection error', 'error' => $error_msg]);
        }
        curl_close($ch);
        $crmResponse = json_decode($response, true);


        // return response()->json(['success' => true, 'message' => 'Enquiry submitted']);

        if ($httpcode == 200 && isset($crmResponse['status']) && $crmResponse['status'] === true) {
            return response()->json(['success' => true, 'message' => 'Enquiry submitted & synced to CRM']);
        } else {
            return response()->json(['success' => false, 'message' => 'Saved locally, but CRM failed', 'crm_response' => $crmResponse]);
        }

        // return response()->json(['success' => true, 'message' => 'Enquiry submitted']);      
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'program' => 'required',
            'city' => 'required',
            'state' => 'required'
        ]);

        // Contact::create([
        //     'name' => $request->input('name'),
        //     'email' => $request->input('email'),
        //     'phone' => $request->input('phone'),
        //     'program' => $request->input('program'),
        //     'specialization' => $request->input('specialization') ?? '',
        //     'state' => $request->input('state'),
        //     'city' => $request->input('city'),
        // ]);


        AdmissionApply::create([
            'username' => $request->input('name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('phone'),
            'discipline' => $request->input('program'),
            'state' => $request->input('state'),
            'city' => $request->input('city'),
            'type' => 'Contact'
        ]);

        // Prepare payload
        $payload = [
            [
                "instituteId" => 36,
                "name" => $request->input('name'),
                "emailId" => $request->input('email'),
                "mobile" => $request->input('phone'),
                "programName" => $request->input('program'),
                "specializationName" => $request->input('specialization') ?? '', // Optional: make this dynamic
                "sourceCategory" => "8",
                "sourceId" => "1",
                "sessionId" => "1",
                "campusId" => "46",
                "state" => $request->input('state'),
                "city" => $request->input('city')
            ]
        ];

        $jsonData = json_encode($payload);
        $ch = curl_init('https://clientcrmservice.targetx.in/lead/update/enquiry');

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true); // POST request
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return response()->json(['success' => false, 'message' => 'CRM connection error', 'error' => $error_msg]);
        }
        curl_close($ch);
        $crmResponse = json_decode($response, true);


        // return response()->json(['success' => true, 'message' => 'Enquiry submitted']);

        if ($httpcode == 200 && isset($crmResponse['status']) && $crmResponse['status'] === true) {
            return response()->json(['success' => true, 'message' => 'Enquiry submitted & synced to CRM']);
        } else {
            return response()->json(['success' => false, 'message' => 'Saved locally, but CRM failed', 'crm_response' => $crmResponse]);
        }
    }

    public function blogs()
    {
        $blogs = Blog::with('author')->whereDate('published_at', '<=', Carbon::today())->latest()->paginate(9); // Show 5 blogs per page
        $recent_blogs = Blog::with('author')->whereDate('published_at', '<=', Carbon::today())->latest()->take(5)->get(); // Fetch latest 5 blogs

        return view('frontend.blogs', compact('blogs', 'recent_blogs'));
    }


    public function blogsdetails($url)
    {
        $blog = Blog::where('seo_url', $url)->first();
        if (!$blog) {
            abort(404);
        }

        $current_blog = Blog::with('author')->where('id', $blog->id)->first();
        $blog_image = $blog->image;
        $blogs = Blog::with('author')->get();

        return view('frontend.blogsdetail', compact('blog', 'blogs', 'blog_image', 'current_blog'));
    }

    public function view_r_d()
    {
        return view('frontend.view_r_d');
    }


    public function saveInquiry(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'branch' => 'required',
            'city' => 'required',
            'state' => 'required'
        ]);





        $inquiry = new Enquiry();
        $inquiry->name = $request->input('name');
        $inquiry->email = $request->input('email');
        $inquiry->phone = $request->input('phone');
        $inquiry->branch = $request->input('branch');
        $inquiry->city = $request->input('city');
        $inquiry->state = $request->input('state');
        $inquiry->checked = $request->input('checked') ?? null;



        return redirect()->back()->with('success', 'Inquiry Request Sent');
        // if ($inquiry->save()) {
        //     return redirect()->back()->with('success', 'Inquiry Request Sent');
        // }
        // else{
        //     return redirect()->back()->with('error', 'Inquiry Request Not Sent');
        // }
    }


    public function dashboard()
    {
        return view('admin.index', [
            'blogs_count' => \App\Models\Blog::count(),
            'enquiries_count' => \App\Models\AdmissionApply::where('type', 'Enquiry')->count(),
            'applications_count' => \App\Models\AdmissionApply::where('type', 'Admission Apply')->count(),
            'contacts_count' => \App\Models\AdmissionApply::where('type', 'Contact')->count(),
            'brochures_count' => \App\Models\AdmissionApply::where('type', 'Brochures')->count(),
        ]);
    }


    public function storeComment(Request $request)
    {
        $secret_key = "6LcnawArAAAAANdc-DmBoxHaMeNx89f7Rc4GZsQ2";
        $request->validate([
            'comment' => 'required'
        ], [
            'comment.required' => 'Please enter a comment.'
        ]);


        $recaptcha_response = $request->input('g-recaptcha-response');

        $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';

        $response = file_get_contents($verifyUrl . '?secret=' . $secret_key . '&response=' . $recaptcha_response);

        $responseKeys = json_decode($response, true);

        if ($responseKeys['success']) {
            BlogComment::create([
                'blog_id' => $request->blog_id,
                'comment' => $request->comment,
            ]);

            return response()->json(['message' => 'Comment added successfully!']);
        } else {
            return response()->json(['error', 'Recaptha Failed, comment not added']);
        }


        // BlogComment::create([
        //     'blog_id' =>$request->blog_id,
        //     'comment' =>$request->comment,
        // ]);

        // return response()->json(['message' => 'Comment added successfully!']);
    }

    public function showAdmissinPage()
    {
        return view('frontend.admission');
    }

    public function showApplyNowPage()
    {

        return view('frontend.apply_now');
    }

    public function viewCourse($slug)
    {
        if ($slug == 'bba') {
            return view('frontend.courses.bba');
        } elseif ($slug == 'mba') {
            return view('frontend.courses.mba');
        } elseif ($slug == 'bca') {
            return view('frontend.courses.bca');
        } elseif ($slug == 'mca') {
            return view('frontend.courses.mca');
        } elseif ($slug == 'pgdm') {
            return view('frontend.courses.pgdm');
        } else {
            abort(404); // This will show the default 404 error page
        }
    }

    public function view_t_p()
    {
        return view('frontend.t_p');
    }


    public function fees(){
        $page = Page::where('type', 'fee_structure')->first();
        return view('frontend.fees', compact('page'));        
    }

    public function scholarships(){
        $page = Page::where('type', 'scholar_ship')->first();
        return view('frontend.scholarship', compact('page'));        
    }

    

    public function viewRules()
    {
        return view('frontend.rules');
    }

    public function coursesoffered()
    {
        return view('frontend.dynamic_courses');
    }

    public function viewchecklist()
    {
        return view('frontend.doc_checklist');
    }

    public function showEligibility()
    {
        return view('frontend.eligibility');
    }

    public function admissionpolicy()
    {
        return view('frontend.admission_policy');
    }


    public function generateCaptcha()
    {

        $captcha = strtoupper(Str::random(6));


        session(['captcha' => $captcha, 'captcha_expire' => now()->addMinutes(10)]);

        return response()->json([
            'captcha' => $captcha
        ]);
    }


    public function verifyCaptcha($captcha)
    {
        $sessionCaptcha = session('captcha');
        $expire = session('captcha_expire');

        if (!$sessionCaptcha || now()->gt($expire)) {
            return response()->json([
                'status' => false,
                'message' => 'Captcha expired'
            ]);
        }

        if (strtoupper($captcha) != $sessionCaptcha) {

            return response()->json([
                'status' => false,
                'message' => 'Invalid captcha'
            ]);
        }

        session()->forget(['captcha', 'captcha_expire']);
    }





    public function brauchers()
    {
        return view('frontend.brauchers');
    }


    public function submitBroucher(Request $request)
    {

        $this->verifyCaptcha($request->captcha);

        // store data to db

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'course' => 'required',
        ]);


        // $broucher_data = BrouchersQuery::create($request->only([
        //     'name',
        //     'email',
        //     'phone',
        //     'course'
        // ]));


        $broucher_data = AdmissionApply::create([
            'username' => $request->input('name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('phone'),
            'discipline' => $request->input('course'),
            'approve_for_contact' => ($request->input('checked') == 'on') ? 1 : 0,
            'type' => 'Brochures'
        ]);


        $email = 'mdahil5861@gmail.com';
        // $email = $request->email;


        if ($broucher_data) {

            Mail::to($email)->send(new BroucherMail($request->all()));

            return response()->json([
                'status' => true,
                'message' => 'Brochure sent to your email',
                'download' => asset('brochure/simt_brochure.pdf')
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong'
        ]);
    }




    public function antiRagging()
    {
        return view('frontend.anti_ragging');
    }

    public function academics()
    {
        return view('frontend.academics');
    }

    public function sendApplyOTP(Request $request)
    {
        $request->validate([
            'phone' => 'required',
        ]);
        // dd($request->all()); exit;

        $otp = rand(100000, 999999); // 6-digit OTP

        // Store the OTP temporarily (e.g. in session or DB)
        session(['otp' => $otp, 'phone' => $request->phone]);


        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent successfully.' . $otp,
            // 'response' => $response->json()
        ]);
    }


    function sendSmsOtp($phone, $otp)
    {
        

        return $response->json();
    }


    public function checkAndAddUser($name, $email, $phone)
    {
        $entry = AdmissionApply::where('email', $email)->where('mobile_number', $phone)->first();

        if ($entry) {
            return $entry->id;
        } else {
            $entry = new AdmissionApply();
            $entry->username = $name;
            $entry->email = $email;
            $entry->mobile_number = $phone;
            $entry->type = 'Admission Apply';

            $entry->status = 0;

            $entry->save();

            return $entry->id;
        }
    }


    public function sendApplyOTPNew(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'phone' => 'required',
        ]);
        // dd($request->all()); exit;

        session()->forget([
            'otp_verified',
            'verified_email',
            'verified_name',
            'verified_phone',
            'verified_entry_id',
            'retry',
            'email',
            'order'

        ]);


        $otp = rand(100000, 999999); // 6-digit OTP

        // session(['otp' => $otp, 'email' => $request->email, 'otp_expires_at' => now()->addMinutes(10)]);
        // implement mail

        $email = $request->email;
        // $email = 'mdahil5861@gmail.com';



        // add otp in table
        $entry_id = $this->checkAndAddUser($request->name, $request->email, $request->phone);

        AdmissinApplyOtp::create([
            'entry_id' => $entry_id,
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        Mail::to($email)->send(new SendApplyOtp($otp, $request->name));

        // also send the otp to the sms..

        // $phone = '91' . $request->phone;

        $phone = $request->phone;

        $message = $this->getOTPMessage($otp);
        $sms_resposne = $this->sendSMSnew($phone, $otp, 'otp', $message);

        return response()->json([
            'status' => true,
        ]);
    }


    public function verifyApplyOTPNew(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'otp' => 'required'
        ]);

        $entry_id = $this->checkAndAddUser($request->name, $request->email, $request->phone);

        // 👉 Get latest OTP
        $latestOtp = AdmissinApplyOtp::where('entry_id', $entry_id)
            ->latest()
            ->first();

        if (!$latestOtp) {
            return response()->json([
                'status' => false,
                'message' => 'OTP not found'
            ]);
        }

        // ❌ Expired check
        if (now()->greaterThan($latestOtp->otp_expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'OTP expired'
            ]);
        }

        // ❌ Invalid OTP
        if ($latestOtp->otp != $request->otp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP'
            ]);
        }

        // ✅ OTP verified → delete all OTPs of this entry
        AdmissinApplyOtp::where('entry_id', $entry_id)->delete();

        session([
            'otp_verified'       => true,
            'verified_email'     => $request->email,
            'verified_name'      => $request->name,
            'verified_phone'     => $request->phone,
            'verified_entry_id'  => $entry_id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully'
        ]);
    }




    public function get_fee_for_course(Request $request)
    {
        $course_name = $request->course_id;

        $course = Course::where('short_name', $course_name)->first();

        if ($course) {
            return response()->json([
                'status' => true,
                'fees_amount' => $course->fees_amount
            ]);
        } else {
            return response()->json([
                'status' => false,
                'fees_amount' => 0
            ]);
        }
    }



    public function AdmissoinApply(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'required|digits_between:10,15',
            'state'           => 'required|string|max:100',
            'city'            => 'required|string|max:100',
            'discipline'      => 'required|string|max:100',
            'academic_docs.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'exam_score'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'id_proof'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Existing record dhundo ya naya banao
        $application = AdmissionApply::where('email', $request->email)
            ->where('mobile_number', $request->phone)
            ->first();

        if (!$application) {
            $application = new AdmissionApply();
        }

        // fees_amount
        $course      = Course::where('short_name', $request->discipline)->first();
        $fees_amount = $course ? $course->fees_amount : 0;

        // Common fields
        $application->username      = $request->name;
        $application->email         = $request->email;
        $application->mobile_number = $request->phone;
        $application->state         = $request->state;
        $application->city          = $request->city;
        $application->discipline    = $request->discipline;
        $application->fees_amount   = $fees_amount;
        $application->consent       = 1;
        $application->type          = 'Admission Apply';

        /*
    |----------------------------------------------------------
    | Helper: file ko public/uploads/admission/{folder}/ mein
    |         save karo aur relative path return karo
    |
    | DB mein save hoga:  uploads/admission/id_proof/abc.pdf
    | Browser URL hogi:   asset('uploads/admission/id_proof/abc.pdf')
    |                  →  https://simt.net.in/uploads/admission/id_proof/abc.pdf
    |----------------------------------------------------------
    */
        $saveFile = function ($file, $folder) {
            // Unique filename: timestamp + random + original extension
            $filename  = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Public folder ka full path
            $directory = public_path('uploads/admission/' . $folder);

            // Folder exist nahi hai toh bana lo
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // File move karo public folder mein
            $file->move($directory, $filename);

            // DB ke liye relative path return karo
            return 'uploads/admission/' . $folder . '/' . $filename;
        };

        /*
    |--------------------------------
    | Academic Documents (multiple)
    |--------------------------------
    */
        if ($request->hasFile('academic_docs')) {
            $paths = [];
            foreach ($request->file('academic_docs') as $file) {
                $paths[] = $saveFile($file, 'academic_docs');
            }
            $application->academic_docs = json_encode($paths);
        }

        /*
    |--------------------------------
    | Exam Score
    |--------------------------------
    */
        if ($request->hasFile('exam_score')) {
            $application->exam_score = $saveFile($request->file('exam_score'), 'exam_score');
        }

        /*
    |--------------------------------
    | ID Proof
    |--------------------------------
    */
        if ($request->hasFile('id_proof')) {
            $application->id_proof = $saveFile($request->file('id_proof'), 'id_proof');
        }

        /*
    |--------------------------------
    | Photo
    |--------------------------------
    */
        if ($request->hasFile('photo')) {
            $application->photo = $saveFile($request->file('photo'), 'photo');
        }

        /*
    |--------------------------------
    | Signature
    |--------------------------------
    */
        if ($request->hasFile('signature')) {
            $application->signature = $saveFile($request->file('signature'), 'signature');
        }

        $application->save();
        

        session()->forget([
            'otp_verified'
        ]);

        // dd($request->all());exit;

        return response()->json([
            'status'  => true,
            'message' => 'Application submitted successfully',
            'id'      => $application->id,
        ]);
    }

    public function AdmissoinBrand()
    {
        return view('frontend.courses.admission_brand');
    }



    // payment functions


    // public function initiatePayment(Request $request)
    // {

    //     $application = AdmissionApply::find($request->id);

    //     $merchantId = env('PHONEPE_MERCHANT_ID');
    //     $saltKey = env('PHONEPE_SALT_KEY');
    //     $saltIndex = env('PHONEPE_SALT_INDEX');


    //     // $merchantId = 'SU2506121618194158332007';
    //     // $saltKey = '4a3471cc-6c2f-426a-849c-d69814ee3acb';
    //     // $saltIndex = 1;

    //     $amount = $application->fees_amount * 100; // paise

    //     $transactionId = 'TXN'.time().rand(1000,9999);

    //     $payload = [ 
    //         "merchantId" => $merchantId,           
    //         "merchantTransactionId" => $transactionId,
    //         "merchantUserId" => "USER".$application->id,
    //         "amount" => 100,
    //         "redirectUrl" => route('payment.success'),
    //         "redirectMode" => "POST",
    //         "callbackUrl" => route('phonepe.callback'),
    //         "paymentInstrument" => [
    //             "type" => "PAY_PAGE"
    //         ]
    //     ];


    //     // dd($payload);exit;

    //     $encodedPayload = base64_encode(json_encode($payload));

    //     $string = $encodedPayload."/pg/v1/pay".$saltKey;

    //     $sha256 = hash('sha256',$string);

    //     $checksum = $sha256."###".$saltIndex;

    //     $response = Http::withHeaders([
    //         'Content-Type' => 'application/json',
    //         'X-VERIFY' => $checksum,
    //         'X-MERCHANT-ID' => $merchantId
    //     ])->post('https://api.phonepe.com/apis/hermes/pg/v1/pay',[
    //     // ])->post('https://api.phonepe.com/apis/pg/v1/pay',[
    //         "request"=>$encodedPayload
    //     ]);

    //     $res = $response->json();

    //     $application->transaction_id = $transactionId;
    //     $application->save();

    //     dd($res, $response->body(), $payload);exit;

    //     return response()->json([
    //         "payment_url"=>$res['data']['instrumentResponse']['redirectInfo']['url'],
    //         "transaction_id"=>$transactionId
    //     ]);
    // }


    // =========================================================================
    //  PhonePe PG Checkout v2  —  Pure cURL, No SDK, OAuth 2.0
    // =========================================================================

    /**
     * Step 1 — OAuth token lo (Laravel Cache mein store hoga)
     * Production:  PHONEPE_ENV=production
     * Sandbox:     PHONEPE_ENV=sandbox
     */
    private function getPhonePeToken(): string
    {
        return \Cache::remember('phonepe_access_token', now()->addMinutes(115), function () {

            $env      = config('phonepe.env', 'production');
            $oauthUrl = config("phonepe.urls.{$env}.oauth");

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $oauthUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
                CURLOPT_POSTFIELDS     => http_build_query([
                    'client_id'      => config('phonepe.client_id'),
                    'client_version' => config('phonepe.client_version', 1),
                    'client_secret'  => config('phonepe.client_secret'),
                    'grant_type'     => 'client_credentials',
                ]),
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_TIMEOUT        => 30,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $data = json_decode($response, true);

            if ($httpCode !== 200 || empty($data['access_token'])) {
                throw new \RuntimeException('PhonePe Token Error (HTTP ' . $httpCode . '): ' . $response);
            }

            return $data['access_token'];
        });
    }

    /**
     * Step 2 — Payment initiate karo
     * Blade se AJAX call: POST /payment/initiate  { id: applicationId }
     * Returns JSON: { payment_url: "https://..." }
     */
    public function initiatePayment(Request $request)
    {
        try {
            $application = AdmissionApply::findOrFail($request->id);

            $env            = config('phonepe.env', 'production');
            $pgUrl          = config("phonepe.urls.{$env}.pg");
            $merchantOrderId = 'ORDER_' . strtoupper(uniqid()) . rand(10, 99);

            // $fees_amount = $application->fees_amount;
            $fees_amount = 0.1;

            // fees_amount column se amount lo; fallback 100 paise (₹1) test ke liye
            $amountPaise = isset($fees_amount) && $fees_amount > 0
                ? (int)($application->fees_amount * 100)
                : 10;

            $redirectUrl = route('payment.success') . '?orderId=' . $merchantOrderId;

            $token = $this->getPhonePeToken();

            $payload = json_encode([
                'merchantOrderId' => $merchantOrderId,
                'amount'          => $amountPaise,
                'expireAfter'     => 1200,
                'paymentFlow'     => [
                    'type'         => 'PG_CHECKOUT',
                    'message'      => 'Admission Fee for ' . ($application->username ?? $application->name ?? 'Student'),
                    'merchantUrls' => [
                        'redirectUrl' => $redirectUrl,
                    ],
                ],
            ]);

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $pgUrl . '/checkout/v2/pay',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: O-Bearer ' . $token,
                ],
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_TIMEOUT        => 30,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            

            $data = json_decode($response, true);

            if ($httpCode !== 200 || empty($data['redirectUrl'])) {
                throw new \RuntimeException('PhonePe Payment Error (HTTP ' . $httpCode . '): ' . $response);
            }

            // transaction_id save karo application mein
            $application->transaction_id = $merchantOrderId;
            $application->status = 1;
            $application->save();

            // Blade ka fetch().then(data => window.location.href = data.payment_url) yahi expect karta hai
            return response()->json([
                'payment_url' => $data['redirectUrl'],
            ]);
        } catch (\Exception $e) {

            $application->delete();
            \Log::error('PhonePe initiatePayment Error: ' . $e->getMessage());
            return response()->json([
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Step 3 — PhonePe ka server-to-server webhook
     * POST /payment/callback
     */
    public function paymentCallback(Request $request)
    {
        $data = $request->all();
        \Log::info('PhonePe Webhook Callback:', $data);

        // TODO: Webhook signature verify karo (PhonePe docs ke anusaar)
        // $authorization = $request->header('Authorization');

        return response()->json(['status' => 'success']);
    }

    /**
     * Step 4 — User payment ke baad yahan redirect hota hai
     * GET /payment/success?orderId=ORDER_XXX
     */
    public function paymentSuccess(Request $request)
    {
        $merchantOrderId = $request->query('orderId', '');
        $status          = 'UNKNOWN';
        $statusData      = [];

        if ($merchantOrderId) {
            try {
                $env    = config('phonepe.env', 'production');
                $pgUrl  = config("phonepe.urls.{$env}.pg");
                $token  = $this->getPhonePeToken();

                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL            => $pgUrl . '/checkout/v2/order/' . $merchantOrderId . '/status',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER     => [
                        'Content-Type: application/json',
                        'Authorization: O-Bearer ' . $token,
                    ],
                    CURLOPT_SSL_VERIFYPEER => true,
                    CURLOPT_TIMEOUT        => 30,
                ]);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                $statusData = json_decode($response, true) ?? [];
                $status     = $statusData['state'] ?? 'UNKNOWN';




                // Fetch application
                $application = AdmissionApply::where('transaction_id', $merchantOrderId)->first();

                $application->payment_response = $response;

                if ($application) {

                    // ================= SUCCESS =================
                    if ($status === 'COMPLETED') {

                        $application->update(['payment_status' => 'COMPLETED']);

                        // Mail to user
                        Mail::to($application->email)
                            ->send(new AdmissionApplicationMail($application->username));

                        // Mail to admin
                        Mail::to('admissions@simt.net.in')
                            ->send(new AdmissionApplicationMailtoAdmin(
                                $application->username,
                                $application->email,
                                $application->phone,
                                $application->city
                            ));
                    }

                    // ================= FAILED =================
                    elseif ($status === 'FAILED') {

                        $applcant_name = $application->username;
                        // Mail to user (failure)
                        Mail::to($application->email)->send(new PaymentFailedMail($applcant_name));

                        $application->update(['payment_status' => 'FAILED']);
                        $applicationEmail = $application->email ?? '';

                        session([
                            'retry' => 1,
                            'email' => $applicationEmail,
                            'order' => $merchantOrderId,
                            'otp_verified' => false,  // ← otp session bhi reset karo           
                        ]);
                    }

                    // ================= PENDING =================
                    elseif ($status === 'PENDING') {
                        $application->update(['payment_status' => 'PENDING']);
                    }
                }
            } catch (\Exception $e) {
                \Log::error('PhonePe Status Check Error: ' . $e->getMessage());
                $status = 'ERROR';
            }
        }

        return view('frontend.paymentsuccess', compact('status', 'statusData', 'merchantOrderId'));
    }


    public function getApplicationForRetry(Request $request)
    {
        $email = $request->query('email');
        $application = AdmissionApply::where('email', $email)
            ->where('payment_status', 'FAILED')
            ->latest()
            ->first();

        if ($application) {
            return response()->json([
                'status'      => true,
                'application' => $application,
            ]);
        }

        return response()->json(['status' => false]);
    }



    public function sendloginotp(Request $request)
    {
        $mobile = $request->phone;
        $entry = AdmissionApply::where('mobile_number', $mobile)->first();



        if ($entry) {
            $otp = rand(100000, 999999); // 6-digit OTP

            $entry->otp = $otp;

            if ($entry->save()) {
                // mail applicant about the otp sent

                $email = $entry->email;

                Mail::to($email)->send(new SendLoginOtp($otp, $entry->username));


                $phone = $entry->mobile_number;

                $message = $this->getOTPMessage($otp);


                $sms_resposne = $this->sendSMSnew($phone, $otp, 'otp', $message);

                return response()->json([
                    'status' => true,
                    'message' => 'OTP Sent to your Email and Mobile Number'
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to send OTP. Please try again.'
                ]);
            }
        }
    }


    public function verifyLoginOtp(Request $request)
    {
        $phone = $request->email;
        $entry = AdmissionApply::where('mobile_number', $phone)->first();

        if (!$entry) {
            return response()->json([
                'status'  => false,
                'message' => 'No account found with this email.',
            ]);
        }

        $otp = $request->otp;



        if ($entry->otp == $otp) {

            // OTP verified — session 24 hours ke liye set karo
            session([
                'applicant_logged_in' => true,
                'applicant_email'     => $entry->email,
                'applicant_name'      => $entry->username,
                'applicant_id'        => $entry->id,
                'applicant_entry'     => $entry->toArray(),  // dashboard ke liye poora data
            ]);

            // Session lifetime config mein 1440 minutes (24h) set karo
            // (config/session.php → 'lifetime' => 1440)
            // YA runtime pe set karo:
            config(['session.lifetime' => 1440]);

            // OTP clear karo use ke baad
            $entry->update(['otp' => null]);

            return response()->json([
                'status'  => true,
                'message' => 'OTP Verified successfully.',
                'name'    => $entry->username,
                'entry'   => $entry,
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to verify OTP. Please try again.',
            ]);
        }
    }


    public function applicantLogout(Request $request)
    {
        // Sirf applicant session keys clear karo (baaki site ka session safe rahe)
        $request->session()->forget([
            'applicant_logged_in',
            'applicant_email',
            'applicant_name',
            'applicant_id',
            'applicant_entry',
        ]);

        // Wapas apply-now page pe redirect karo
        return redirect()->route('apply_now');  // apna actual route name use karo
    }


    public function updatePaymentStatus($transactionId)
    {
        $application = AdmissionApply::where('transaction_id', $transactionId)->first();

        if ($application) {
            $application->payment_status = 'COMPLETED';

            $application->save();

            return response()->json([
                'status' => true,
                'application' => $application
            ]);
        } else {
            return response()->json([
                'status' => false,
            ]);
        }
    }


    public function clearRetrySession(Request $request)
    {
        $request->session()->forget(['retry', 'retry_email', 'retry_order']);
        return response()->json(['status' => true]);
    }


    public function sendSMSnew($mob, $otp, $template_type, $message){
     

        $msg = urlencode($message);

        $template_id = $this->getTemplateId($template_type);


        $url = $this->createSMSUrl($mob, $msg, $template_id);

        $response = $this->sendSMScUrl($url);

        $res = json_decode($response);

        // return response()->json([
        //     'otp' => $otp,
        //     'response' => $res
        // ]);

        return $res;
    }



    public function sendSMS(Request $request)
    {
        
        $mob = $request->mobile;

        $otp = rand(100000,999999);

        $message = $this->getOTPMessage($otp);

        $msg = urlencode($message);

        $template_id = $this->getTemplateId('otp');


        $url = $this->createSMSUrl($mob, $msg, $template_id);

        $response = $this->sendSMScUrl($url);

        $res = json_decode($response);

        return response()->json([
            'otp' => $otp,
            'response' => $res
        ]);
    }


    public function checkDuplicateUser(Request $request)
    {
        $request->validate([
            'name'  => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $name  = $request->name;
        $email = $request->email ?? '';
        $phone = $request->phone ?? '';

        // Sirf tab check karo jab email ya phone dono me se koi ho
        if (empty($email) && empty($phone)) {
            return response()->json([
                'status'       => true,
                'is_duplicate' => false,
                'id'           => null,
                'message'      => 'Waiting for email/phone'
            ]);
        }

        $result = $this->checkAndAddUser($name, $email, $phone);

        return response()->json([
            'status'       => true,
            'id'           => $result['id'],
            'is_duplicate' => $result['is_duplicate'],
            'message'      => $result['is_duplicate']
                ? 'An application with this email and phone already exists.'
                : 'User registered successfully.',
        ]);
    }

    public function updateCurrentStep(Request $request)
    {
        $request->validate([
            'entry_id'     => 'required|integer',
            'current_step' => 'required|integer',
        ]);

        $entry = AdmissionApply::find($request->entry_id);

        if (!$entry) {
            return response()->json(['status' => false, 'message' => 'Entry not found']);
        }

        $entry->current_step = $request->current_step;
        $entry->save();

        return response()->json(['status' => true]);
    }

    public function uploadDocumentsAfterLogin(Request $request)
    {
        // Login check
        if (!session('applicant_logged_in')) {
            return response()->json(['status' => false, 'message' => 'Please login first.'], 401);
        }

        $request->validate([
            'academic_docs.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'exam_score'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'id_proof'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $applicantId  = session('applicant_id');
        $application  = AdmissionApply::find($applicantId);

        if (!$application) {
            return response()->json(['status' => false, 'message' => 'Application not found.']);
        }

        $saveFile = function ($file, $folder) {
            $filename  = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $directory = public_path('uploads/admission/' . $folder);
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            $file->move($directory, $filename);
            return 'uploads/admission/' . $folder . '/' . $filename;
        };

        if ($request->hasFile('academic_docs')) {
            $paths = [];
            foreach ($request->file('academic_docs') as $file) {
                $paths[] = $saveFile($file, 'academic_docs');
            }
            $application->academic_docs = json_encode($paths);
        }

        if ($request->hasFile('exam_score')) {
            $application->exam_score = $saveFile($request->file('exam_score'), 'exam_score');
        }

        if ($request->hasFile('id_proof')) {
            $application->id_proof = $saveFile($request->file('id_proof'), 'id_proof');
        }

        if ($request->hasFile('photo')) {
            $application->photo = $saveFile($request->file('photo'), 'photo');
        }

        if ($request->hasFile('signature')) {
            $application->signature = $saveFile($request->file('signature'), 'signature');
        }

        $application->save();

        // Session mein updated entry refresh karo
        session(['applicant_entry' => $application->fresh()->toArray()]);

        return response()->json([
            'status'      => true,
            'message'     => 'Documents uploaded successfully.',
            'application' => $application->fresh(),
        ]);
    }
}
