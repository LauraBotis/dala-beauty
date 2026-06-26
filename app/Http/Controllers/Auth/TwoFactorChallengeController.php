<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use App\Models\User;

class TwoFactorChallengeController extends Controller
{
    public function show(Request $request)
    {
        if (!$request->session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'          => 'nullable|string',
            'recovery_code' => 'nullable|string',
        ]);

        $userId = $request->session()->get('2fa:user:id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);

        //Recovery code
        $recovery = trim((string) $request->recovery_code);
        if ($recovery !== '') {
            $codes = $user->two_factor_recovery_codes ?? [];

            if (in_array($recovery, $codes, true)) {
                $user->two_factor_recovery_codes = array_values(array_diff($codes, [$recovery]));
                $user->save();

                $remember = (bool) $request->session()->pull('2fa:remember', false);

                $request->session()->forget('2fa:user:id');

                Auth::login($user, $remember);
                $request->session()->regenerate();

                $intended = $request->session()->pull('2fa:intended', null);
                if ($intended) {
                    return redirect($intended);
                }

                return redirect($user->role === 'admin' ? '/admin/dashboard' : '/');
            }

            return back()->withErrors(['recovery_code' => 'Recovery code invalid.']);
        }

        // Cod TOTP
        $code = preg_replace('/\s+/', '', (string) $request->code);
        if ($code === '') {
            return back()->withErrors(['code' => 'Introdu codul 2FA sau un recovery code.']);
        }

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($user->two_factor_secret, $code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Cod 2FA invalid.']);
        }

        $remember = (bool) $request->session()->pull('2fa:remember', false);

        $request->session()->forget('2fa:user:id');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        $intended = $request->session()->pull('2fa:intended', null);
        if ($intended) {
            return redirect($intended);
        }

        return redirect($user->role === 'admin' ? '/admin/dashboard' : '/');
    }
}
