<?php

namespace App\Http\Controllers;

use App\Mail\AdmissionApplicationMail;
use App\Mail\AdmissionApplicationMailtoAdmin;
use App\Mail\BroucherMail;
use App\Mail\PaymentFailedMail;
use App\Mail\SendApplyOtp;
use App\Mail\SendLoginOtp;
use App\Mail\PaymentSuccessMail;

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
use App\Models\FAQ;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Session\Session;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Student;

use App\Traits\OtpTrait;

use function Symfony\Component\String\s;

class HomeController extends Controller
{
    use OtpTrait;

    public function pdfView(){
         $data = (object) [
            'application_id' => 123456,
            'receipt_no' => rand(100000,999999),
            'name' => 'Sahil',
            'date' => now()->format('d M Y'),
            'course' => 'PGDM',
            'session' => '2026-2027',
            'amount' => 1000,
            'amount_words' => 'One Thoudsand',
        ];

        return view('pdf.receipt', compact('data'));
    }

    public function home()
    {
        $latest_blogs = Blog::with('author')->whereDate('published_at', '<=', Carbon::today())->latest()->take(3)->get();

        $faqs = FAQ::where('page_name', 'home')->where('status', 1)->get();
        return view('frontend.home', compact('latest_blogs', 'faqs'));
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
            'program' => 'nullable',
            'state' => 'nullable'
        ]);

        AdmissionApply::create([
            'username' => $request->input('name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('phone'),
            'discipline' => $request->input('program'),
            'state' => $request->input('state') ?? null,
            'city' => $request->input('city') ?? null,
            'approve_for_contact' => ($request->input('checked') == 'on') ? 1 : 0,
            'type' => 'Enquiry'
        ]);

        $payload = [
            [
                "instituteId" => 36,
                "name" => $request->input('name'),
                "emailId" => $request->input('email'),
                "mobile" => $request->input('phone'),
                "programName" => $request->input('program'),
                "specializationName" => $request->input('specialization') ?? '',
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
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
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

        if ($httpcode == 200 && isset($crmResponse['status']) && $crmResponse['status'] === true) {
            return response()->json(['success' => true, 'message' => 'Enquiry submitted & synced to CRM']);
        } else {
            return response()->json(['success' => false, 'message' => 'Saved locally, but CRM failed', 'crm_response' => $crmResponse]);
        }
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'program' => 'required',
            'city' => 'nullable',
            'state' => 'nullable'
        ]);

        AdmissionApply::create([
            'username' => $request->input('name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('phone'),
            'discipline' => $request->input('program'),
            'state' => $request->input('state') ?? null,
            'city' => $request->input('city') ?? null,
            'type' => 'Contact'
        ]);

        $payload = [
            [
                "instituteId" => 36,
                "name" => $request->input('name'),
                "emailId" => $request->input('email'),
                "mobile" => $request->input('phone'),
                "programName" => $request->input('program'),
                "specializationName" => $request->input('specialization') ?? '',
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
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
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

        if ($httpcode == 200 && isset($crmResponse['status']) && $crmResponse['status'] === true) {
            return response()->json(['success' => true, 'message' => 'Contact submitted & synced to CRM']);
        } else {
            return response()->json(['success' => false, 'message' => 'Saved locally, but CRM failed', 'crm_response' => $crmResponse]);
        }
    }

    public function blogs()
    {
        $blogs = Blog::with('author')->whereDate('published_at', '<=', Carbon::today())->latest()->paginate(8);
        $recent_blogs = Blog::with('author')->whereDate('published_at', '<=', Carbon::today())->latest()->take(5)->get();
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
    }

    public function showAdmissinPage()
    {
        return view('frontend.admission');
    }

    public function showApplyNowPage()
    {

        $applicantId  = session('applicant_id');
        
        if ($applicantId) {
            $application  = AdmissionApply::find($applicantId);

            return view('frontend.apply_now', compact('application'));
        }
        return view('frontend.apply_now');
    }

    public function viewCourse($slug)
    {
        if ($slug == 'pgdm') {
            return view('frontend.courses.pgdm');
        } else {
            abort(404);
        }
    }

    public function view_t_p()
    {
        return view('frontend.t_p');
    }

    public function fees()
    {
        $page = Page::where('type', 'fee_structure')->first();
        return view('frontend.fees', compact('page'));
    }

    public function scholarships()
    {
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
        return response()->json(['captcha' => $captcha]);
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

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'course' => 'required',
        ]);

        $broucher_data = AdmissionApply::create([
            'username' => $request->input('name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('phone'),
            'discipline' => $request->input('course'),
            'approve_for_contact' => ($request->input('checked') == 'on') ? 1 : 0,
            'type' => 'Brochures'
        ]);

        $email = $request->input('email');

        if ($broucher_data) {
            // Mail::to($email)->send(new BroucherMail($request->all()));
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

        $otp = rand(100000, 999999);
        session(['otp' => $otp, 'phone' => $request->phone]);

        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent successfully.' . $otp,
        ]);
    }

    function sendSmsOtp($phone, $otp)
    {
        return $response->json();
    }


    // =========================================================================
    // FEATURE 4: Duplicate check — same name + email + phone se duplicate nahi
    // =========================================================================

    /**
     * Check karo ki same name+email+phone se koi existing "Admission Apply" entry hai ya nahi.
     * Agar hai → uska id return karo (existing user resume kare).
     * Nahi hai → naya banao aur uska id return karo.
     *
     * @return array ['id' => int, 'is_duplicate' => bool]
     */
    public function checkAndAddUser($name, $email, $phone)
    {
        // Pehle email + phone se dhundho (existing logic)
        // Check duplicates once properly
        $emailExists = AdmissionApply::where('email', $email)->exists();
        $phoneExists = AdmissionApply::where('mobile_number', $phone)->exists();

        if ($emailExists || $phoneExists) {
            // Duplicate milа — same entry reuse karo, is_duplicate flag true

            if ($emailExists && $phoneExists) {
                $message = 'Email and Mobile number already exists';
            } elseif ($phoneExists) {
                $message = 'Mobile Number already exists';
            } else {
                $message = 'Email already exists';
            }
            $entry = AdmissionApply::where('email', $email)->where('mobile_number', $phone)->first();
            return [
                'id' => $entry->id ?? null,
                'is_duplicate' => true,
                'message' => $message
            ];
        } else {

            // Naya user banao
            $entry = new AdmissionApply;
            $entry->username = $name;
            $entry->email = $email;
            $entry->mobile_number = $phone;
            $entry->type = 'Admission Apply';
            $entry->status = 1;
            $entry->save();

            $currentYear = date('Y');
            $currentMonth = date('m');

            $prefix = $currentYear.$currentMonth;

            $lastStudent = Student::where('enrollment_number', 'LIKE', $prefix.'%')
                ->orderBy('id', 'desc')
                ->first();

            if ($lastStudent) {

                $lastNumber = substr($lastStudent->enrollment_number, -4);

                $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

            } else {

                $nextNumber = '0001';
            }

            $enrollment_number = $prefix.$nextNumber;

            $student = new Student;

            $student->name = $name;
            $student->email = $email;
            $student->phone = $phone;
            $student->enrollment_number = $enrollment_number;
            $student->application_id = $entry->id;
            $student->save();

            return ['id' => $entry->id, 'is_duplicate' => false];
        }
    }


    // =========================================================================
    // FEATURE 1 & 4: Name blur pe AJAX call — duplicate check + early save
    // =========================================================================

    /**
     * Step 1 ke name input ke blur pe call hoga.
     * Name, email, phone se duplicate check + entry ensure.
     * Response mein id aur is_duplicate milega — JS localStorage mein save karega.
     */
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

        $email = $request->email;

        
        
        
        $resend = $request->resend === 'true' || $request->resend === true;
        // dd($request->all(), $resend);exit;
        if ($resend == true) {
            $application = AdmissionApply::where('email', $request->email)
                ->where('mobile_number', $request->phone)
                ->first();

            if (!$application) {

                return response()->json([
                    'status'  => false,
                    'message' => 'Application not found for resend OTP.'
                ]);
            }

            $entry_id = $application->id;
            $is_duplicate = false;
        }
        else{
            $result = $this->checkAndAddUser(
                $request->name,
                $request->email,
                $request->phone
            );

            $is_duplicate = $result['is_duplicate'];

            if ($is_duplicate == true) {

                return response()->json([
                    'status'       => true,
                    'entry_id'     => $result['id'],
                    'is_duplicate' => true,
                    'message'      => $result['message']
                ]);
            }

            $entry_id = $result['id'];
        }
             

        AdmissinApplyOtp::create([
            'entry_id' => $entry_id,
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        // Mail::to($email)->send(new SendApplyOtp($otp, $request->name));

        $phone   = $request->phone;


        $message = $this->getOTPMessage($otp);

        // dd($message); exit;
        $this->sendSMSnew($phone, $otp, 'otp', $message);
        
        return response()->json([
            'status' => true,
            'entry_id'     => $entry_id,
            'is_duplicate' => $is_duplicate,
        ]);
    }


    public function verifyApplyOTPNew(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'name'  => 'required',
            'phone' => 'required',
            'otp'   => 'required'
        ]);

        // FEATURE 4: duplicate-safe
        $result   = $this->checkAndAddUser($request->name, $request->email, $request->phone);
        $entry_id = $result['id'];

        $latestOtp = AdmissinApplyOtp::where('entry_id', $entry_id)->latest()->first();

        if (!$latestOtp) {
            return response()->json(['status' => false, 'message' => 'OTP not found']);
        }

        if (now()->greaterThan($latestOtp->otp_expires_at)) {
            return response()->json(['status' => false, 'message' => 'OTP expired']);
        }

        if ($latestOtp->otp != $request->otp) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP']);
        }

        AdmissinApplyOtp::where('entry_id', $entry_id)->delete();

        session([
            'otp_verified'      => true,
            'verified_email'    => $request->email,
            'verified_name'     => $request->name,
            'verified_phone'    => $request->phone,
            'verified_entry_id' => $entry_id,
        ]);

        return response()->json([
            'status'   => true,
            'message'  => 'OTP verified successfully',
            'entry_id' => $entry_id,
        ]);
    }


    public function get_fee_for_course(Request $request)
    {
        $course_name = $request->course_id;
        $course = Course::where('short_name', $course_name)->first();

        if ($course) {
            return response()->json([
                'status'      => true,
                'fees_amount' => $course->fees_amount
            ]);
        } else {
            return response()->json([
                'status'      => false,
                'fees_amount' => 0
            ]);
        }
    }


    // =========================================================================
    // FEATURE 3 (server): Current step update karo
    // =========================================================================

    /**
     * JS se call hoga jab bhi user step change kare.
     * LocalStorage ke saath DB mein bhi current_step save karo.
     */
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


    public function AdmissoinCancel(Request $request){
        $applicationId = $request->id;

        $application = AdmissionApply::where('id', $applicationId)->first();

        if ($application) {
            
            $student = Student::where('application_id', $applicationId)->first();

            if ($student) {
                Student::where('application_id', $applicationId)->delete();
            }

            AdmissionApply::where('id', $applicationId)->delete();

            return response()->json([
                'status' => true,
                'message' => 'Application Deleted successfully !',
            ]);
        }
    }


    public function AdmissoinApply(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'required|digits_between:10,15',
            'state'           => 'nullable|string|max:100',
            'city'            => 'nullable|string|max:100',
            'discipline'      => 'required|string|max:100',
            'academic_docs.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'exam_score'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'id_proof'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // FEATURE 4: Existing record dhundo ya naya banao (email + phone match)
        $application = AdmissionApply::where('email', $request->email)
            ->where('mobile_number', $request->phone)
            ->first();

        if (!$application) {
            $application = new AdmissionApply();
        }

        $course      = Course::where('short_name', $request->discipline)->first();
        $fees_amount = $course ? $course->fees_amount : 0;

        $application->username      = $request->name;
        $application->email         = $request->email;
        $application->mobile_number = $request->phone;
        $application->state         = $request->state ?? null;
        $application->city          = $request->city ?? null;
        $application->discipline    = $request->discipline;
        $application->fees_amount   = $fees_amount;
        $application->consent       = 1;
        $application->type          = 'Admission Apply';
        $application->status        = 1;
        // FEATURE 3: Step 3 complete hua, step 3 save karo
        $application->current_step  = 3;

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


        
        
        $externalData = [
            'email'               => $request->email,
            'mobile'              => $request->phone,
            'contact_person'      => $request->name ?? 'Student',
            'company_name'        => 'Admission Form',
            'country'             => 'India',

            // agar city ID hai to name nikaalo
            'city'                => 'Unknown',

            'product_service'     => $request->discipline,
            'describe_requirement'=> 'New Admission Application',

            'source'              => 'www.simt.net.in',
            'description[]'       => '',
            'description[]'       => '',
        ];


        $apiResponse = $this->sendToExternalAPI($externalData);


        if (!$apiResponse['status']) {
            return response()->json([
                'status' => false,
                'message' => 'External API failed: ' . $apiResponse['message']
            ]);
        }
       



        session()->forget(['otp_verified']);

        $application->save();


        $token = $this->getPhonePeToken();
        
        if (empty($token)) {
            return response()->json([
                'status' => false,
                'payment_status' => false,
                'message' => 'Payment initialtion failed',
                'application' => $application,
                'token' => $token,
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Application submitted successfully',
            'id'      => $application->id,

        ]);
    }


    // =========================================================================
    // FEATURE 5 & 6: Login ke baad documents upload + payment (POST-LOGIN FLOW)
    // =========================================================================

    /**
     * Login ke baad document upload karo.
     * Session se logged-in check karo, phir files save karo.
     */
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


    public function AdmissoinBrand()
    {
        return view('frontend.courses.admission_brand');
    }


    // =========================================================================
    // Payment functions
    // =========================================================================

    private function getPhonePeToken(): string
    {
        $cacheKey = 'phonepe_access_token';

        if ($cached = \Cache::get($cacheKey)) {
            return $cached;
        }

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

        if ($httpCode !== 200) {
            throw new \Exception('PhonePe OAuth failed: ' . $response);
        }

        $data = json_decode($response, true);

        $token = $data['access_token'] 
            ?? throw new \Exception('access_token not found in PhonePe response');

        // ✅ PhonePe ka actual expires_in use karo, 60 sec buffer ke saath
        $expiresIn = isset($data['expires_in']) ? (int)$data['expires_in'] - 60 : 3540;

        \Cache::put($cacheKey, $token, now()->addSeconds($expiresIn));

        return $token;
    }

    // public function initiatePayment(Request $request)
    // {
    //     // FEATURE 5 & 6: Login ke baad payment bhi allow karo
    //     $applicationId = $request->application_id;


    //     // Agar logged-in user hai toh session se bhi id le sakte hain
    //     if (!$applicationId && session('applicant_logged_in')) {
    //         $applicationId = session('applicant_id');
    //     }

    //     $application = AdmissionApply::where('id', $applicationId)->where('status', 1)->first();


        
    //     if (!$application) {
    //         return response()->json(['status' => false, 'message' => 'Application not found']);
    //     }

    //     // dd($request->all(), $application);exit;

    //     try {
    //         $token = $this->getPhonePeToken();

    //         if (empty($token)) {
    //             return response()->json([
    //                 'status' => false,
    //                 'payment_status' => false,
    //                 'message' => 'Payment initialtion failed',
    //                 'application' => $application,
    //                 'token' => $token,
    //             ]);
    //         }

    //         // dd($token);exit;

    //         $env        = config('phonepe.env', 'production');
    //         $paymentUrl = config("phonepe.urls.{$env}.pg");

    //         $merchantOrderId = 'ORDER_' . strtoupper(uniqid()) . rand(10, 99);
    //         $amount          = $application->fees_amount * 100; // paise
    //         // $amount          = 1 * 100; // paise

    //         $payload = [
    //             "merchantOrderId"  => $merchantOrderId,
    //             "amount"           => $amount,
    //             "expireAfter"      => 1200,
    //             "metaInfo"         => [
    //                 "udf1" => (string) $application->id,
    //             ],
    //             "paymentFlow"      => [
    //                 "type"        => "PG_CHECKOUT",
    //                 "message"     => 'Admission Fee for ' . ($application->username ?? $application->name ?? 'Student'),
    //                 "merchantUrls" => [
    //                     "redirectUrl" => route('payment.success') . '?merchantOrderId=' . $merchantOrderId,
    //                     // "redirectUrl" => route('apply_now') . '?merchantOrderId=' . $merchantOrderId,
    //                 ],
    //             ],
    //         ];

    //         // dd($request->all(), $payload);exit;

    //         $ch = curl_init();
    //         curl_setopt_array($ch, [
    //             CURLOPT_URL            => $paymentUrl . '/checkout/v2/pay',
    //             CURLOPT_RETURNTRANSFER => true,
    //             CURLOPT_POST           => true,
    //             CURLOPT_HTTPHEADER     => [
    //                 'Content-Type: application/json',
    //                 'Authorization: O-Bearer ' . $token,
    //             ],
    //             CURLOPT_POSTFIELDS     => json_encode($payload),
    //             CURLOPT_SSL_VERIFYPEER => true,
    //             CURLOPT_TIMEOUT        => 30,
    //         ]);

    //         $response = curl_exec($ch);
    //         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    //         curl_close($ch);
            
    //         $res = json_decode($response, true);
            
    //         if ($httpCode === 200 && isset($res['redirectUrl'])) {
    //             $application->transaction_id   = $merchantOrderId;
    //             // $application->payment_status   = 'COMPLETED';
    //             $application->save();

    //             return response()->json([
    //                 'status'      => true,
    //                 'payment_url' => $res['redirectUrl'],
    //                 'order_id'    => $merchantOrderId,
    //                 'res' => $res,
    //             ]);
    //         }

    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Failed to initiate payment',
    //             'debug'   => $res,
    //             'token' => $token,
    //             'application' => $application,
    //             'paymentUrl' => $paymentUrl,
    //         ]);
    //     } catch (\Exception $e) {
    //         \Log::error('Payment initiation error: ' . $e->getMessage());
    //         return response()->json(['status' => false, 'message' => $e->getMessage()]);
    //     }
    // }

    public function initiatePayment(Request $request)
    {
        $applicationId = $request->application_id;

        if (!$applicationId && session('applicant_logged_in')) {
            $applicationId = session('applicant_id');
        }

        $application = AdmissionApply::where('id', $applicationId)->where('status', 1)->first();

        if (!$application) {
            return response()->json(['status' => false, 'message' => 'Application not found']);
        }

        try {
            $token = $this->getPhonePeToken();

            if (empty($token)) {
                return response()->json(['status' => false, 'message' => 'Token fetch failed']);
            }

            // ✅ Pehle payload aur paymentUrl define karo
            $env             = config('phonepe.env', 'production');
            $paymentUrl      = config("phonepe.urls.{$env}.pg");
            $merchantOrderId = 'ORDER_' . strtoupper(uniqid()) . rand(10, 99);
            $amount          = $application->fees_amount * 100;

            $payload = [
                "merchantOrderId" => $merchantOrderId,
                "amount"          => $amount,
                "expireAfter"     => 1200,
                "metaInfo"        => [
                    "udf1" => (string) $application->id,
                ],
                "paymentFlow"     => [
                    "type"         => "PG_CHECKOUT",
                    "message"      => 'Admission Fee for ' . ($application->username ?? $application->name ?? 'Student'),
                    "merchantUrls" => [
                        "redirectUrl" => route('payment.success') . '?merchantOrderId=' . $merchantOrderId,
                    ],
                ],
            ];

            // ✅ Ab call karo
            $res = $this->callPhonePeCheckout($token, $payload, $paymentUrl);

            // ✅ AUTHORIZATION_FAILED pe retry with fresh token
            if (isset($res['code']) && $res['code'] === 'AUTHORIZATION_FAILED') {
                \Cache::forget('phonepe_access_token');
                $token = $this->getPhonePeToken();
                $res   = $this->callPhonePeCheckout($token, $payload, $paymentUrl);
            }

            // ✅ httpCode ab response se check karo, curl se nahi
            if (isset($res['redirectUrl'])) {
                $application->transaction_id = $merchantOrderId;
                $application->save();

                return response()->json([
                    'status'      => true,
                    'payment_url' => $res['redirectUrl'],
                    'order_id'    => $merchantOrderId,
                    'res'         => $res,
                ]);
            }

            return response()->json([
                'status'     => false,
                'message'    => 'Failed to initiate payment',
                'debug'      => $res,
                'paymentUrl' => $paymentUrl,
            ]);

        } catch (\Exception $e) {
            \Log::error('Payment initiation error: ' . $e->getMessage());
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    // ✅ HTTP code bhi return karo agar chahiye
    private function callPhonePeCheckout(string $token, array $payload, string $paymentUrl): array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $paymentUrl . '/checkout/v2/pay',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: O-Bearer ' . $token,
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }


    public function downloadInvoice(Request $request)
    {
        $applicationId = $request->application_id;

        if (!$applicationId && session('applicant_logged_in')) {
            $applicationId = session('applicant_id');
        }

        $application = AdmissionApply::find($applicationId);

        if (!$application) {
            return response()->json([
                'status' => false,
                'message' => 'Application not found'
            ]);
        }

        // ✅ SAME FILE PATH jo paymentSuccess me save hua tha
        $filePath = storage_path('app/public/receipts/' . $application->receipt_no . '.pdf');

        // ❌ Agar file exist nahi hai
        if (!file_exists($filePath)) {
            return response()->json([
                'status' => false,
                'message' => 'Invoice file not found'
            ]);
        }

        // ✅ Download existing file
        return response()->download($filePath, $application->receipt_no . '.pdf');
    }

    public function paymentSuccess(Request $request)
    {
        $merchantOrderId = $request->query('merchantOrderId') ?? $request->input('merchantOrderId');
        $status          = 'UNKNOWN';
        $statusData      = null;

        if ($merchantOrderId) {
            try {
                $token  = $this->getPhonePeToken();
                $env    = config('phonepe.env', 'production');
                $pgUrl  = config("phonepe.urls.{$env}.pg");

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

                $statusData  = json_decode($response, true);
                $status      = $statusData['state'] ?? 'UNKNOWN';

                $application = AdmissionApply::where('transaction_id', $merchantOrderId)->first();

                if ($application) {
                       

                    if ($status === 'COMPLETED') {

                        // update Application

                        $paymentDetails = $statusData['paymentDetails'][0] ?? [];

                        $phonepeTxnId = $paymentDetails['transactionId'] ?? null;
                        $amount       = $paymentDetails['amount'] ?? 0;
                        $utr          = $paymentDetails['rail']['utr'] ?? null;
                        $paymentMode  = $paymentDetails['paymentMode'] ?? null;

                        $application->transaction_id = $phonepeTxnId;     
                        $application->transaction_date = now();

                        $application->receipt_no = 'REC-' . time() . '-' . rand(1000, 9999);

                        $application->receipt_date = now();

                        $application->application_no = 'REG-' . date('Y') . '-' . str_pad($application->id, 4, '0', STR_PAD_LEFT);
                 
                        $application->payment_status = 'COMPLETED';
                        // $application->payment_status = 'pending';

                        $application->save();


                        // send sms about register
        
                        $phone = $application->mobile_number;
                        $name = $application->username;
                        $template_id = $this->getTemplateId('thanks');
                        $msg = $this->getThanksMessage($name, $phone);

                        $message = urlencode($msg);

                        $url = $this->createSMSUrl($phone, $message, $template_id);
                        
                        $response    = $this->sendSMScUrl($url);
                        
                        // dd('stop !!', $response);exit;
                        
                        $res = json_decode($response);
                                                
                        Mail::to($application->email)->send(new AdmissionApplicationMail($application->username, $application->email, $application->mobile_number));
                                            
                        if (session('applicant_logged_in')) {
                          
                            // Session already hai — sirf entry update karo (id match zaruri nahi)
                            session(['applicant_entry' => $application->toArray()]);
                        } else {
                            // ✅ FIX: User logged in nahi tha payment ke waqt — ab login karwa do automatically                            
                            session([
                                'applicant_logged_in' => true,
                                'applicant_email'     => $application->email,
                                'applicant_name'      => $application->username,
                                'applicant_id'        => $application->id,
                                'applicant_entry'     => $application->toArray(),
                            ]);
                        }
                        // send Payment success mail

                        $course = Course::where('short_name', $application->discipline)->first();


                        $session_start = date('Y');
                        $session_end = date('Y') + 2;

                        $session = $session_start.'-'.$session_end;

                        $data = (object) [
                            'application_id' => $application->application_no,
                            'receipt_no' => $application->receipt_no,
                            'receipt_date' => $application->receipt_date->format('d-m-Y h:i A'),
                            'name' => $application->username,
                            'transaction_date' => $application->transaction_date->format('d-m-Y h:i A'),
                            'course' => $application->discipline,
                            'session' => $session,
                            'amount' => $application->fees_amount,
                            'amount_words' => $course->amount_in_words,
                            'transaction_id' => $application->transaction_id,
                            'tx_status' => 'Payment Successfull',
                            'tx_mode' => 'Online Payment',
                        ];

                        // dd($data);exit;

                        $pdf = Pdf::loadView('pdf.receipt', compact('data'));
                        $filePath = storage_path('app/public/receipts/'.$application->receipt_no.'.pdf');
                        $pdf->save($filePath);

                        $mail_response = Mail::to($application->email)->send(
                            new PaymentSuccessMail($filePath, $application)
                        );

                        // dd($mail_response);exit;


                        // send sms about payment success
                        $phone = $application->mobile_number;
                        $name = $application->username;
                        $course = $application->discipline;
                        $txn_id = $application->transaction_id;

                        $template_id = $this->getTemplateId('payment_success');
                        $msg = $this->getPaymentSuccessMessage($name, $course, $txn_id);
                        $message = urlencode($msg);
                        $sms_url = $this->createSMSUrl($phone, $message, $template_id);
                        $this->sendSMScUrl($sms_url);
                        

                    } elseif ($status === 'FAILED') {
                        $application->update(['payment_status' => 'FAILED']);
                        Mail::to($application->email)->send(new PaymentFailedMail($application->username));

                        // ✅ FIX: 'email' ki jagah 'retry_email' — blade mein yahi read hota hai
                        session([
                            'retry'        => 1,
                            'retry_email'  => $application->email,   // <-- 'email' tha, 'retry_email' hona chahiye
                            'retry_order'  => $merchantOrderId,       // <-- 'order' tha, 'retry_order' hona chahiye
                            'otp_verified' => false,

                            'applicant_logged_in' => true,
                            'applicant_email'     => $application->email,
                            'applicant_name'      => $application->username,
                            'applicant_id'        => $application->id,
                            'applicant_entry'     => $application->toArray(),
                        ]);

                    } elseif ($status === 'PENDING') {
                        $application->update(['payment_status' => 'PENDING']);
                    }
                }
            } catch (\Exception $e) {
                \Log::error('PhonePe Status Check Error: ' . $e->getMessage());
                $status = 'ERROR';
            }
        }

        // return view('frontend.paymentsuccess', compact('status', 'statusData', 'merchantOrderId'));

        if ($status === 'COMPLETED') {
            // mail to student about payment success

            // sms to student about paymnet success

            return redirect()->route('apply_now')
                ->with('payment_success', true)
                ->with('payment_order_id', $merchantOrderId);
        } elseif ($status === 'FAILED') {
            return redirect()->route('apply_now')
                ->with('payment_failed', true);
        }


        

        return redirect()->route('apply_now');
    }


    public function testtPaymentSuccessSMS(Request $request){
        $phone = '9315907212';
        $name = 'John Doe';
        $course = 'Computer Science';
        $txn_id = 'TXN123456';
        $otp = '654321';

        $type = $request->type;



        $template_id = $this->getTemplateId($type);

        if($type == 'payment_success'){
            $msg = $this->getPaymentSuccessMessage($name, $course, $txn_id);
        }
        else if($type == 'thanks'){
            $msg = $this->getThanksMessage($name, $phone);
        }
        else if($type == 'otp'){
            $msg = $this->getOTPMessage($otp); // here txn_id is otp
        }
        else{
            return response()->json([
                'status' => false,
                'message' => 'Invalid template type'
            ]);
        }

        // echo $msg; exit; // Debug: message content
        $message = urlencode($msg);
        $sms_url = $this->createSMSUrl($phone, $message, $template_id);
        $response = $this->sendSMScUrl($sms_url);

        return response()->json([
            'status' => true,
            'message' => 'Test SMS sent',
            'response' => $response
        ]);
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


    // public function sendloginotp(Request $request)
    // {
    //     $mobile = $request->phone;
    //     $entry = AdmissionApply::where('mobile_number', $mobile)->where('status', 1)->first();

    //     if ($entry) {
    //         $otp = rand(100000, 999999); // 6-digit OTP

    //         $entry->otp = $otp;

    //         if ($entry->save()) {
    //             // mail applicant about the otp sent

    //             $email = $entry->email;

    //             Mail::to($email)->send(new SendLoginOtp($otp, $entry->username));

    //             $phone = $entry->mobile_number;

    //             $message = $this->getOTPMessage($otp);

    //             $sms_resposne = $this->sendSMSnew($phone, $otp, 'otp', $message);

    //             return response()->json([
    //                 'status' => true,
    //                 'message' => 'OTP Sent to your Email and Mobile Number'
    //             ]);
    //         } else {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'Failed to send OTP. Please try again.'
    //             ]);
    //         }
    //     }
    // }


    // public function verifyLoginOtp(Request $request)
    // {
    //     $phone = $request->email;
    //     $entry = AdmissionApply::where('mobile_number', $phone)->where('status', 1)->first();

    //     if (!$entry) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'No account found with this email.',
    //         ]);
    //     }

    //     $otp = $request->otp;



    //     if ($entry->otp == $otp) {

    //         // OTP verified — session 24 hours ke liye set karo
    //         session([
    //             'applicant_logged_in' => true,
    //             'applicant_email'     => $entry->email,
    //             'applicant_name'      => $entry->username,
    //             'applicant_id'        => $entry->id,
    //             'applicant_entry'     => $entry->toArray(),  // dashboard ke liye poora data
    //         ]);

    //         // Session lifetime config mein 1440 minutes (24h) set karo
    //         // (config/session.php → 'lifetime' => 1440)
    //         // YA runtime pe set karo:
    //         config(['session.lifetime' => 1440]);

    //         // OTP clear karo use ke baad
    //         $entry->update(['otp' => null]);

    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'OTP Verified successfully.',
    //             'name'    => $entry->username,
    //             'entry'   => $entry,
    //         ]);
    //     } else {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Failed to verify OTP. Please try again.',
    //         ]);
    //     }
    // }

    public function sendloginotp(Request $request)
    {
        $type = $request->type;
        $identity = trim($request->identity);

        if($type == 'phone')
        {
            $entry = AdmissionApply::where('mobile_number', $identity)
                ->where('status',1)
                ->first();
        }
        else
        {
            $entry = AdmissionApply::where('email', $identity)
                ->where('status',1)
                ->first();
        }

        if(!$entry)
        {
            return response()->json([
                'status' => false,
                'message' => 'Account not found.'
            ]);
        }

        $otp = rand(100000,999999);

        $entry->otp = $otp;

        $entry->save();

        // SEND EMAIL
        if(!empty($entry->email))
        {
            Mail::to($entry->email)
                ->send(new SendLoginOtp($otp, $entry->username));
        }

        // SEND SMS
        if(!empty($entry->mobile_number))
        {
            $message = $this->getOTPMessage($otp);

            $this->sendSMSnew(
                $entry->mobile_number,
                $otp,
                'otp',
                $message
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP sent successfully.'
        ]);
    }

    public function verifyLoginOtp(Request $request)
    {
        $type = $request->type;
        $identity = $request->identity;

        if($type == 'phone')
        {
            $entry = AdmissionApply::where('mobile_number', $identity)
                ->where('status',1)
                ->first();
        }
        else
        {
            $entry = AdmissionApply::where('email', $identity)
                ->where('status',1)
                ->first();
        }

        if (!$entry) {
            return response()->json([
                'status'  => false,
                'message' => 'No account found.',
                'phone' => $identity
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

    public function autoLoginApplicant(Request $request)
    {
        $id = $request->id;

        $entry = AdmissionApply::find($id);

        if (!$entry) {
            return response()->json([
                'status' => false,
                'message' => 'Applicant not found.'
            ]);
        }

        session([
            'applicant_logged_in' => true,
            'applicant_email'     => $entry->email,
            'applicant_name'      => $entry->username,
            'applicant_id'        => $entry->id,
            'applicant_entry'     => $entry->toArray(),
        ]);

        config(['session.lifetime' => 1440]);

        return response()->json([
            'status' => true,
            'message' => 'Login successful.'
        ]);
    }


    public function applicantLogout(Request $request)
    {
        $request->session()->forget([
            'applicant_logged_in',
            'applicant_email',
            'applicant_name',
            'applicant_id',
            'applicant_entry',
        ]);

        return redirect()->route('apply_now');
    }


    public function updatePaymentStatus($transactionId)
    {
        $application = AdmissionApply::where('transaction_id', $transactionId)->first();

        if ($application) {
            $application->payment_status = 'COMPLETED';
            $application->save();

            return response()->json([
                'status'      => true,
                'application' => $application
            ]);
        } else {
            return response()->json(['status' => false]);
        }
    }



    // =========================================================================
    // Reset Apply Session — Step 3 Reset button pe call hoga
    // OTP + verified session keys clear karo
    // =========================================================================
    public function resetApplySession(Request $request)
    {
        $request->session()->forget([
            'otp_verified',
            'verified_email',
            'verified_name',
            'verified_phone',
            'verified_entry_id',
        ]);

        return response()->json(['status' => true]);
    }

    public function clearRetrySession(Request $request)
    {
        $request->session()->forget(['retry', 'retry_email', 'retry_order']);
        return response()->json(['status' => true]);
    }


    public function sendSMSnew($mob, $otp, $template_type, $message)
    {
        $msg         = urlencode($message);
        $template_id = $this->getTemplateId($template_type);
        $url         = $this->createSMSUrl($mob, $msg, $template_id);
        $response    = $this->sendSMScUrl($url);
        $res         = json_decode($response);
        return $res;
    }


    public function sendSMS(Request $request)
    {
        $mob     = $request->mobile;
        $otp     = rand(100000, 999999);
        $message = $this->getOTPMessage($otp);
        $msg     = urlencode($message);

        $template_id = $this->getTemplateId('otp');
        $url         = $this->createSMSUrl($mob, $msg, $template_id);
        $response    = $this->sendSMScUrl($url);
        $res         = json_decode($response);

        return response()->json([
            'otp'      => $otp,
            'response' => $res
        ]);
    }


    public function sendSMSThanks(Request $request)
    {
        $mob     = $request->mobile;
        $name = "sahil";
        $message = $this->getThanksMessage($name, $mob);
        $msg     = urlencode($message);

        $template_id = $this->getTemplateId('thanks');
        $url         = $this->createSMSUrl($mob, $msg, $template_id);
        $response    = $this->sendSMScUrl($url);
        $res         = json_decode($response);

        return response()->json([
            'response' => $res
        ]);
    }
}