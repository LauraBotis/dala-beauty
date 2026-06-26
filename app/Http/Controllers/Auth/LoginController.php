<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen.
    */

    use AuthenticatesUsers;

    /**
     * Fallback redirect (dacă nu se aplică altceva).
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Override login to support 2FA challenge step.
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            $user = Auth::user();

            $intended = ($user->role === 'admin') ? '/admin/dashboard' : '/';

            
            if (!empty($user->two_factor_enabled)) {
                $request->session()->put('2fa:intended', $intended);
                // logout temporar, pana ce userul confirma codul 2fa
                Auth::logout();

                $request->session()->put('2fa:user:id', $user->id);
                $request->session()->put('2fa:remember', $request->boolean('remember'));

                $request->session()->regenerate();

                return redirect()->route('2fa.challenge');
            }

            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    protected function redirectTo()
    {
        $user = Auth::user();

        if ($user && $user->role === 'admin') {
            return '/admin/dashboard';
        }

        return '/';
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/');
    }

    protected function loggedOut(Request $request)
    {
        return redirect('/');
    }
}
