<?php

use App\Http\Controllers\Auth\OtpController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect(route('member.dashboard.index'));
})->middleware('guest');

// Auth::routes([
//     'login'    => true,
//     'logout'   => true,
//     'register' => true,
//     'reset'    => true,   // for resetting passwords
//     'confirm'  => false,  // for additional password confirmations
//     'verify'   => true,  // for email verification
// ]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/otp', [OtpController::class, 'index'])->name('otp');
Route::post('/otp', [OtpController::class, 'check'])->name('otp.check');
Route::get('/otp/send', [OtpController::class, 'send'])->name('otp.send');
Route::get('/coba', 'App\Http\Controllers\CobaController@index');

Route::get('clear_cache', function () {
    Artisan::call('cache:clear');
    dd("Cache is cleared");
});

include __DIR__ . '/web/member.php';
include __DIR__ . '/web/admin.php';
