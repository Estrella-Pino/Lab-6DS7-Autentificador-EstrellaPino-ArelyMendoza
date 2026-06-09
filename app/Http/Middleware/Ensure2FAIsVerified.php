<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Ensure2FAIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Si está autenticado pero tiene el 2FA configurado y NO lo ha verificado en esta sesión
        if ($user && !empty($user->secret_2fa) && !$request->session()->has('2fa_verificado')) {
            // No lo dejes pasar al dashboard, redirígelo al formulario de verificación
            return redirect()->route('2fa.form');
        }

        return $next($request);
    }
}