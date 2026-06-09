<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Google\Authenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl; // <--- IMPORTACIÓN REQUERIDA PARA EL QR
use Illuminate\Http\Request;

class TwoFactorController extends Controller
{
    public function enable()
    {
        $user = Auth::user();
        $g = new GoogleAuthenticator();

        // 1. Solo genera el secreto si el usuario NO tiene uno ya guardado.
        if (empty($user->secret_2fa)) {
            $secret = $g->generateSecret();
            $user->secret_2fa = $secret;
            $user->save();
        } else {
            $secret = $user->secret_2fa;
        }

        // 2. GENERACIÓN DEL CÓDIGO QR DINÁMICO
        // Estructura obligatoria para Google Authenticator: GoogleQrUrl::generate(cuenta, secreto, nombre_app)
        $qrCodeUrl = GoogleQrUrl::generate($user->email, $secret, 'Proyecto2FA_UTP');

        // Enviamos tanto el código en texto como la URL del código QR a la vista
        return view('auth.enable-2fa', compact('secret', 'qrCodeUrl'));
    }

    public function showVerifyForm()
    {
        return view('auth.verify-2fa');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
        ]);

        $user = Auth::user();
        $g = new GoogleAuthenticator();

        $secret = $user->secret_2fa;
        $codigoIngresado = $request->code;

        // Validación usando el algoritmo TOTP tolerante al tiempo
        $esValido = $g->checkCode($secret, $codigoIngresado);

        if ($esValido) {
            // Guarda en la sesión que este usuario ya verificó su identidad
            $request->session()->put('2fa_verificado', true);

            return redirect()->route('dashboard')->with('success', '¡Autenticación de dos factores verificada con éxito!');
        }

        return back()->withErrors(['code' => 'El código introducido es incorrecto o ha caducado. Sincronice la hora de su dispositivo.']);
    }
}