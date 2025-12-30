<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\LogoutResponse;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        
        $this->app->singleton(CreatesNewUsers::class, CreateNewUser::class);

        $this->app->singleton(LoginResponse::class, function () {
            return new class implements LoginResponse {
                public function toResponse($request)
                {
                    if (auth()->user()->is_admin) {
                        return redirect()->intended('/admin/attendance/list');
                    }
                    return redirect()->intended('/attendance');
                }
            };
        });
    }

    public function boot(): void
    {
        Fortify::loginView(function (Request $request) {
            if ($request->is('admin/*')) {
                return view('admin.login');
            }
            return view('auth.login');
        });

        Fortify::authenticateUsing(function (Request $request) {

            $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string', 'min:8'],
            ], [
                'email.required' => 'メールアドレスを入力してください',
                'password.required' => 'パスワードを入力してください',
            ]);    


            $user = \App\Models\User::where('email', $request->email)->first();

            if (!$user) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'email' => 'ログイン情報が登録されていません',
                ]);
            }

            if (!$user || !Hash::check($request->password, $user->password)) {
                return null;
            }

            if ($request->admin_login && !$user->is_admin) {
                return null;
            }

            if (!$request->admin_login && $user->is_admin) {
                return null;
            }

            return $user;
        });

        Fortify::registerView(fn() => view('auth.register'));

        $this->app->singleton(LogoutResponse::class, function () {
            return new class implements LogoutResponse {
                public function toResponse($request)
                {
                    return Redirect::to('/login');
                }
            };
        });

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;
            return Limit::perMinute(10)->by($email . $request->ip());
        });

        Fortify::verifyEmailView(function () {
            return view('auth.verify-email');
        });
    }
}
