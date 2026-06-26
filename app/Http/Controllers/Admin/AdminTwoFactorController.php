<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;

class AdminTwoFactorController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $qrSvg = null;

        if ($user->two_factor_secret && !$user->two_factor_enabled) {
            $google2fa = new Google2FA();

            $otpauth = $google2fa->getQRCodeUrl(
                config('app.name'),
                $user->email,
                $user->two_factor_secret
            );

            $renderer = new ImageRenderer(
                new RendererStyle(220),
                new SvgImageBackEnd()
            );

            $writer = new Writer($renderer);
            $qrSvg = $writer->writeString($otpauth);
        }

        return view('admin.security', [
            'user' => $request->user(),
            'qrSvg' => $qrSvg,
        ]);
    }

    public function enable(Request $request)
    {
        $user = $request->user();

        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        
        $user->two_factor_secret = $secret;
        $user->two_factor_enabled = false;

        
        $codes = collect(range(1, 10))->map(function () {
            return Str::upper(Str::random(10) . '-' . Str::random(10));
        })->all();

        $user->two_factor_recovery_codes = $codes;
        $user->save();

        return redirect()->route('admin.security')
            ->with('success', 'Scanează codul QR și confirmă codul pentru a activa 2FA.');
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user();

        if (!$user->two_factor_secret) {
            return redirect()->route('admin.security')
                ->withErrors(['code' => '2FA nu este inițializată. Apasă „Activează” mai întâi.']);
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $user->two_factor_secret,
            preg_replace('/\s+/', '', $request->code)
        );

        if (!$valid) {
            return back()->withErrors(['code' => 'Cod 2FA invalid.']);
        }

        $user->two_factor_enabled = true;
        $user->save();

        return redirect()->route('admin.security')
            ->with('success', 'Autentificarea în doi pași a fost activată pentru contul de admin.');
    }

    public function disable(Request $request)
    {
        $user = $request->user();

        $user->two_factor_enabled = false;
        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = [];
        $user->save();

        return redirect()->route('admin.security')
            ->with('success', '2FA a fost dezactivată.');
    }
}
