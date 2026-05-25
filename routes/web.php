<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AdmissionEnquiryController;
use App\Http\Controllers\BrochureController;
use App\Http\Controllers\CollegeContactController;
use App\Http\Controllers\AdmissionContactController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\SiteSettingsController;
use App\Http\Controllers\SEOController;
use App\Http\Controllers\SocialController;

use App\Http\Controllers\FAQController;


use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


Route::get('/payment-success', [HomeController::class, 'pdfView']);
Route::post('/send-sms', [HomeController::class, 'sendSMS']);


// Frontend routes start
// Route::get('/', function () {    
//     return view('frontend.home');
// })->name('home');

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/about-us', function () {    
    return view('frontend.about');
})->name('about');


Route::get('/SIMT - LOA', function (){
    return redirect('/SIMT-LOA');
});
Route::get('/SIMT-LOA', function () {    
    return view('frontend.loa');
})->name('loa');

Route::get('/mandatory-disclosure', function () {    
    return view('frontend.mandatory_disclosure');
})->name('mandatory-disclosure');

Route::get('/courses/btech', function () {    
    return view('frontend.dynamic_courses');
})->name('courses.btech');

Route::get('/contact', function () {
    // return view('welcome');
    return view('frontend.contact');
})->name('contact');

// Home controller
Route::post('/save-contacts', [HomeController::class, 'contact_save'])->name('save.inquiry');
Route::post('/save-inquiries', [HomeController::class, 'saveInquiry'])->name('save.inquiries');

Route::post('/add-enquiry', [HomeController::class, 'addEnquiry'])->name('add-enquiry');

Route::get('testtPaymentSuccessSMS', [HomeController::class, 'testtPaymentSuccessSMS'])->name('test-payment-success-sms');

Route::post('/send-otp', [OTPController::class, 'sendOTP'])->name('send.otp');


Route::get('get-cities', [HomeController::class, 'getCities'])->name('get-cities');
Route::get('/admin-register', [AuthController::class, 'showRegisterForm'])->name('admin.register');
Route::post('/admin-register-post', [AuthController::class, 'register'])->name('admin.register.post');
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('admin-login-post', [AuthController::class, 'login_save'])->name('admin.login.post');

Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


Route::get('allblogs', function (){
    return redirect('/all-blogs');
});
Route::get('/all-blogs', [HomeController::class, 'blogs'])->name('simt_blogs');
Route::get('blog/{url}', [HomeController::class, 'blogsdetails'])->name('blogs.details');

Route::get('admission', [HomeController::class, 'showAdmissinPage'])->name('admissions');
Route::get('apply-now', [HomeController::class, 'showApplyNowPage'])->name('apply_now');

Route::post('store-comment', [HomeController::class, 'storeComment'])->name('store-comment');
Route::get('courses/{slug}', [HomeController::class, 'viewCourse'])->name('view-courses');
Route::get('training-and-placement', [HomeController::class, 'view_t_p'])->name('view-tp');
Route::get('admission-policy', [HomeController::class, 'admissionpolicy'])->name('admission-policy');
Route::get('download-brochure', [HomeController::class, 'brauchers'])->name('download-broucher');

Route::get('/generate-captcha', [HomeController::class,'generateCaptcha']);
Route::post('/submit-brochure', [HomeController::class,'submitBroucher'])->name('submit-broucher');

Route::get('academics-infrastructure', [HomeController::class, 'academics'])->name('academics');

// Route::get('courses-offered', [HomeController::class, 'coursesoffered'])->name('coursesoffered');
Route::get('courses-offered', function (){
    return redirect('/');
})->name('coursesoffered');

Route::get('rd_cell', function (){
    return redirect('/rd-cell');
});
Route::get('rd-cell', [HomeController::class, 'view_r_d'])->name('view-rd');

Route::get('rules-regulations', function (){
    return redirect('/rules-and-regulations');
});
Route::get('rules-and-regulations', [HomeController::class, 'viewRules'])->name('view-rules');
Route::get('eligibility', [HomeController::class, 'showEligibility'])->name('eligibility');
Route::get('doc-checklist', [HomeController::class, 'viewchecklist'])->name('doc-checklist');
Route::get('anti-ragging', function (){
    return redirect('/anti-ragging-policy');
});
Route::get('anti-ragging-policy', [HomeController::class, 'antiRagging'])->name('anti-ragging');

Route::post('send-apply-otp', [HomeController::class, 'sendApplyOTP'])->name('send-apply-otp');
Route::post('send-apply-otp-new', [HomeController::class, 'sendApplyOTPNew'])->name('send-apply-otp-new');
Route::post('verify-apply-otp-new', [HomeController::class, 'verifyApplyOTPNew'])->name('verify-apply-otp-new');
Route::post('/submit-admission', [HomeController::class,'submitAdmission'])->name('submit-admission');


Route::post('admission-apply', [HomeController::class, 'AdmissoinApply'])->name('admission-apply');
Route::post('admission-cancel', [HomeController::class, 'AdmissoinCancel'])->name('application-cancel');

Route::post('submit-contact', [HomeController::class, 'submitContact'])->name('submit-contact');

Route::post('/auto-login-applicant', [HomeController::class, 'autoLoginApplicant'])->name('auto-login-applicant');
// Route::get('simtadmissions', [HomeController::class, 'AdmissoinBrand'])->name('admission-brand');

Route::get('privacy-policy', function (){
    return view('frontend.privacy');
})->name('privacy-policy');

Route::get('terms-conditions', function (){
    return view('frontend.t_and_c');
})->name('terms-conditions');

Route::get('fees', [HomeController::class, 'fees'])->name('fees');
Route::get('scholarships', [HomeController::class, 'scholarships'])->name('scholarships');


Route::get('refund', function (){
    return view('frontend.refund');
})->name('refund');
// Frontend routes end



Route::post('/check-duplicate-user', [HomeController::class, 'checkDuplicateUser'])
    ->name('check-duplicate-user');

// ── FEATURE 3: Step tracker (server-side) ─────────────────────────────────
Route::post('/update-current-step', [HomeController::class, 'updateCurrentStep'])
    ->name('update-current-step');

// ── FEATURE 5: Document upload after login ────────────────────────────────
Route::post('/upload-documents-after-login', [HomeController::class, 'uploadDocumentsAfterLogin'])
    ->name('upload-documents-after-login');


Route::post('/reset-apply-session', [HomeController::class, 'resetApplySession'])
    ->name('reset-apply-session');

// Admin Routes:
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('dashboard',[HomeController::class, 'dashboard'])->name('admin.dashboard');


    Route::prefix('admin')->name('admin.')->group(function () {

        Route::post('/upload-image', function (Request $request) {
            if ($request->hasFile('file')) {
                $image = $request->file('file');
        
                // Define the path where the image will be stored
                $destinationPath = public_path('blog_uploads');
        
                // Generate a unique filename
                $imageName = time() . '_' . $image->getClientOriginalName();
        
                // Move the image to the public/blog_uploads directory
                $image->move($destinationPath, $imageName);
        
                // Return the image URL for TinyMCE
                // return response()->json(['location' => asset('blog_uploads/' . $imageName)]);
                return response()->json(['location' => url('blog_uploads/' . $imageName)]);
            }
            return response()->json(['error' => 'Upload failed'], 400);
        })->name('upload.image');
        
        
        // Manage Blogs
        Route::prefix('blog')->name('blogs.')->group(function () {
            Route::get('/', [BlogController::class, 'index'])->name('index');
            Route::get('/create', [BlogController::class, 'create'])->name('create');
            Route::post('/store', [BlogController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [BlogController::class, 'show'])->name('show');
            Route::put('/{id}', [BlogController::class, 'update'])->name('update');
            Route::delete('/{id}', [BlogController::class, 'destroy'])->name('destroy');
        });
    
        // Manage Blogs category
        Route::prefix('blog-category')->name('blogs.category.')->group(function () {
            Route::get('/', [BlogCategoryController::class, 'index'])->name('index');
            Route::get('/create', [BlogCategoryController::class, 'create'])->name('create');
            Route::post('/store', [BlogCategoryController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [BlogCategoryController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [BlogCategoryController::class, 'show'])->name('show');
            Route::put('/{id}', [BlogCategoryController::class, 'update'])->name('update');
            Route::delete('/{id}', [BlogCategoryController::class, 'destroy'])->name('destroy');
        });
    
        // Manage Authors
        Route::prefix('author')->name('authors.')->group(function () {
            Route::get('/', [AuthorController::class, 'index'])->name('index');
            Route::get('/create', [AuthorController::class, 'create'])->name('create');
            Route::post('/store', [AuthorController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [AuthorController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [AuthorController::class, 'show'])->name('show');
            Route::put('/{id}', [AuthorController::class, 'update'])->name('update');
            Route::delete('/{id}', [AuthorController::class, 'destroy'])->name('destroy');
        });


        // Manage Admissin enquries
        Route::prefix('admission-enquiry')->name('admission-enquiry.')->group(function () {
            Route::get('/', [AdmissionEnquiryController::class, 'index'])->name('index');            
            Route::delete('/{id}', [AdmissionEnquiryController::class, 'destroy'])->name('destroy');
        });


        Route::prefix('brochures')->name('brochures.')->group(function () {
            Route::get('/', [BrochureController::class, 'index'])->name('index');            
            Route::get('/create', [BrochureController::class, 'create'])->name('create'); 
            Route::post('/store', [BrochureController::class, 'store'])->name('store');  
            Route::get('/edit/{id}', [BrochureController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [BrochureController::class, 'show'])->name('show');         
            Route::delete('/{id}', [BrochureController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('courses')->name('courses.')->group(function () {
            Route::get('/', [CoursesController::class, 'index'])->name('index');            
            Route::get('/create', [CoursesController::class, 'create'])->name('create'); 
            Route::post('/store', [CoursesController::class, 'store'])->name('store');  
            Route::get('/edit/{id}', [CoursesController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [CoursesController::class, 'show'])->name('show');         
            Route::delete('/{id}', [CoursesController::class, 'destroy'])->name('destroy');
        });


        Route::prefix('college-contacts')->name('college-contacts.')->group(function () {
            Route::get('/', [CollegeContactController::class, 'index'])->name('index');            
            Route::get('/create', [CollegeContactController::class, 'create'])->name('create'); 
            Route::post('/store', [CollegeContactController::class, 'store'])->name('store');  
            Route::get('/edit/{id}', [CollegeContactController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [CollegeContactController::class, 'show'])->name('show');         
            Route::delete('/{id}', [CollegeContactController::class, 'destroy'])->name('destroy');
        });


        Route::prefix('admission-contacts')->name('admission-contacts.')->group(function () {
            Route::get('/', [AdmissionContactController::class, 'index'])->name('index');            
            Route::get('/create', [AdmissionContactController::class, 'create'])->name('create'); 
            Route::post('/store', [AdmissionContactController::class, 'store'])->name('store');  
            Route::get('/edit/{id}', [AdmissionContactController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [AdmissionContactController::class, 'show'])->name('show');         
            Route::delete('/{id}', [AdmissionContactController::class, 'destroy'])->name('destroy');
        });

        // Manage Admissin enquries
        Route::prefix('contacts')->name('contacts.')->group(function () {
            Route::get('/', [AdmissionEnquiryController::class, 'index_contact'])->name('index');            
            Route::delete('/{id}', [AdmissionEnquiryController::class, 'destroy_contact'])->name('destroy');
        });

        // Manage Admissin enquries
        Route::prefix('admission-apply')->name('apply-inquiries.')->group(function () {
            Route::get('/', [AdmissionEnquiryController::class, 'index_apply'])->name('index');            
            Route::delete('/{id}', [AdmissionEnquiryController::class, 'destroy_apply'])->name('destroy');
            Route::get('/show/{id}', [AdmissionEnquiryController::class, 'view_enquiry'])->name('view');
        });

        Route::prefix('site-settings')->name('site-settings.')->group(function (){
            Route::get('/', [SiteSettingsController::class, 'index'])->name('index');
            Route::post('/store', [SiteSettingsController::class, 'store'])->name('store');
        });



        Route::prefix('pages')->name('pages.')->group(function () {
            Route::get('/home', [PagesController::class, 'index_home'])->name('home');                        
            Route::post('/home-save', [PagesController::class, 'homesave'])->name('home-save'); 


            Route::get('/fee-structure', [PagesController::class, 'index_fee'])->name('feestructure');                        
            Route::post('/fee-save', [PagesController::class, 'feesave'])->name('fee-save');    
            
            Route::get('/scholar-ship', [PagesController::class, 'index_scholar'])->name('scholarship');                        
            Route::post('/scholar-save', [PagesController::class, 'scholarsave'])->name('scholar-save');  
            
            Route::get('/apply-now', [PagesController::class, 'index_apply'])->name('applynow');                        
            Route::post('/apply-now-save', [PagesController::class, 'applynowsave'])->name('applynow-save');  

            Route::get('/terms-and-conditions', [PagesController::class, 'index_terms'])->name('terms');                        
            Route::post('/terms-and-conditions-save', [PagesController::class, 'termssave'])->name('terms-save'); 

            Route::get('/privacy-policy', [PagesController::class, 'index_privacy'])->name('privacy');                        
            Route::post('/privacy-policy-save', [PagesController::class, 'privacysave'])->name('privacy-save'); 

            Route::get('/checkboxes', [PagesController::class, 'index_checkbox'])->name('checkboxes');                        
            Route::post('/checkboxes-save', [PagesController::class, 'checkboxsave'])->name('checkboxes-save'); 

            Route::get('/refund-policy', [PagesController::class, 'index_refund'])->name('refund');                        
            Route::post('/refund-policy-save', [PagesController::class, 'refundsave'])->name('refund-save'); 
        });

        Route::prefix('apply-brochures')->name('apply-brochures.')->group(function () {
            Route::get('/', [AdmissionEnquiryController::class, 'index_brochures'])->name('index');            
            Route::delete('/{id}', [AdmissionEnquiryController::class, 'destroy_brochures'])->name('destroy');
        });


        Route::prefix('seo-pages')->name('seo.pages.')->group(function () {
            Route::get('/', [SEOController::class, 'index'])->name('index');
            Route::get('/create', [SEOController::class, 'create'])->name('create');
            Route::post('/store', [SEOController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [SEOController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [SEOController::class, 'show'])->name('show');
            Route::put('/{id}', [SEOController::class, 'update'])->name('update');
            Route::delete('/{id}', [SEOController::class, 'destroy'])->name('destroy');
        });


        Route::prefix('social')->name('social.')->group(function () {
            Route::get('/', [SocialController::class, 'index'])->name('index');
            Route::get('/create', [SocialController::class, 'create'])->name('create');
            Route::post('/store', [SocialController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [SocialController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [SocialController::class, 'show'])->name('show');
            Route::put('/{id}', [SocialController::class, 'update'])->name('update');
            Route::delete('/{id}', [SocialController::class, 'destroy'])->name('destroy');
        });

         Route::prefix('faq')->name('faq.')->group(function () {
            Route::get('/', [FAQController::class, 'index'])->name('index');
            Route::get('/create', [FAQController::class, 'create'])->name('create');
            Route::post('/store', [FAQController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [FAQController::class, 'edit'])->name('edit');
            Route::get('/show/{id}', [FAQController::class, 'show'])->name('show');
            Route::put('/{id}', [FAQController::class, 'update'])->name('update');
            Route::delete('/{id}', [FAQController::class, 'destroy'])->name('destroy');
        });
    });
});



Route::get('get-fee-for-course', [HomeController::class, 'get_fee_for_course'])->name('get-fee-for-course');

// Route::post('/payment/initiate',[HomeController::class,'initiatePayment'])->name('phonepe.payment');
// Route::post('/payment/callback',[HomeController::class,'paymentCallback'])->name('phonepe.callback');

// Route::get('/payment-success', function (){
//     return view('frontend.paymentsuccess');
// })->name('payment.success');


Route::get('download-invoice', [HomeController::class, 'downloadInvoice'])->name('download.invoice');

Route::post('/payment/initiate',[HomeController::class,'initiatePayment'])->name('phonepe.payment');

Route::post('/payment/callback',[HomeController::class,'paymentCallback'])->name('phonepe.callback');

Route::get('/payment/success',[HomeController::class,'paymentSuccess'])->name('payment.success');
Route::get('/get-application-for-retry', [HomeController::class, 'getApplicationForRetry'])->name('get-application-for-retry');
Route::post('/clear-retry-session', [HomeController::class, 'clearRetrySession'])->name('clear-retry-session');


Route::post('/send-login-otp', [HomeController::class, 'sendloginotp'])->name('send-login-otp');
Route::post('/verify-login-otp', [HomeController::class, 'verifyloginotp'])->name('verify-login-otp');
Route::get('/applicant-logout', [HomeController::class, 'applicantLogout'])->name('applicant.logout');


Route::get('/update-payment-status/{transction_id}', [HomeController::class, 'updatePaymentStatus'])->name('update-payment-status');




require __DIR__.'/auth.php';
