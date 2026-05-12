<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppApiController;



Route::get('/test', function(){
    return response()->json([
        'message' => 'Hello !'
    ]);
});


Route::post('/send-sms', [HomeController::class, 'sendSMS']);
Route::post('/send-sms-thanks', [HomeController::class, 'sendSMSThanks']);
Route::post('/admission/apply', [AppApiController::class, 'store']);

Route::post('/sendToEXternal', [AppApiController::class, 'sendToEXternal']);
Route::post('/sendPaymentMail', [AppApiController::class, 'sendPaymentMail']);
Route::post('/sendregisterMail', [AppApiController::class, 'sendregisterMail']);