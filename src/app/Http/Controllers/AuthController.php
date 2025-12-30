<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use App\Http\Requests\AdminLoginRequest;



class AuthController extends Controller
{
    public function register(Request $request, CreatesNewUsers $creator)
    {
        $user = $creator->create($request->all());

        \Auth::login($user);
     
        return redirect('/email/verify');
    }

    public function attendance(){

        $user = Auth::user();

        $attendanceToday = \App\Models\Attendance::where('user_id', $user->id)	
        ->whereDate('work_date', now()->toDateString())	
        ->first();

        $latestBreak = $attendanceToday
            ? $attendanceToday -> breaks()->latest()->first()
            :null ;

        return view('attendance',compact('user','attendanceToday','latestBreak'));
    }

    //管理者ログイン
    public function adminLogin(AdminLoginRequest $request){
    
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {

            if (auth()->user()->is_admin == 1) {
                return redirect()->route('admin.index');
            }

            Auth::logout();
            return back()->withErrors([
                'email' => '管理者権限がありません'
            ]);
        }

        return back()->withErrors([
            'email' => 'ログイン情報が登録されていません'
        ]);
    }   
}