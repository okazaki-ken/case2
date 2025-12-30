<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CorrectionRequestController;
use App\Http\Controllers\AdminAttendanceController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\CreatesNewUsers;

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

//メール認証の遷移先の指定
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register');

//ユーザーログインの表示
Route::get('/login',function(){return view('auth.login');})->name('login');
//管理者ログインの表示
Route::get('/admin/login', function(){return view('admin.login');})->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])
    ->name('admin.login.post');

Route::middleware('auth')->group(function(){
    
    //ログイン後の画面(一般社員)
    Route::get('/attendance',[AuthController::class,'attendance'])->name('attendance.index');

    //Emailによる認証関連
    Route::get('/email/verify', function () {return view('auth.verify-email');})
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/attendance');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', '認証メールを再送しました！');
    })->middleware(['throttle:6,1'])->name('verification.send');

    //勤怠画面でのボタン押下処理各種
    Route::post('/attendance',[AttendanceController::class,'handle'])->name('attendance.action');

    //勤怠一覧の表示
    Route::get('/attendance/list', [AttendanceController::class, 'list'])->name('attendance.list');

    //詳細画面（日ごとの勤怠画面）
    Route::get('/attendance/detail/{id}',[AttendanceController::class,'show'])->name('attendance.detail');

    //詳細から修正を押したときの挙動
    Route::put('/attendance/detail/{id}',[AttendanceController::class,'update'])->name('attendance.update');

    //申請一覧(ユーザー・管理者共通)
    Route::get('/stamp_correction_request/list',[CorrectionRequestController::class,'index'])->name('correction_request.list');

    //管理者
    //勤怠一覧_ログイン後の画面
    Route::get('/admin/attendance/list',[AdminAttendanceController::class,'index'])->name('admin.index');

    //勤怠詳細
    Route::get('/admin/attendance/{id}',[AdminAttendanceController::class,'show'])->name('admin.detail');

    //スタッフ一覧画面
    Route::get('/admin/staff/list',[AdminAttendanceController::class,'staff'])->name('admin.staff');

    //スタッフ別勤怠一覧
    Route::get('/admin/attendance/staff/{id}',[AdminAttendanceController::class,'list'])->name('admin.monthly');

    //CSV出力
    Route::get('/attendance/export', [AdminAttendanceController::class, 'exportCsv'])
    ->name('attendance.export');

    //承認画面
    Route::get('/stamp_correction_request/approve/{attendance_correct_request_id}',[AdminAttendanceController::class,'approve'])->name('admin.approve');

    //承認実施
    Route::post('/stamp_correction_request/approve/{attendance_correct_request_id}', 
    [CorrectionRequestController::class, 'approveUpdate'])
    ->name('correction.approve');


});
