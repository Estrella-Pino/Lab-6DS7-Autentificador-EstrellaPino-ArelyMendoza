<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activar 2FA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gradient-to-br from-black via-zinc-950 to-red-950 text-white min-h-screen flex items-center justify-center">

    <div class="w-full max-w-lg">

        <div class="bg-zinc-900/90 backdrop-blur-sm border border-red-700 rounded-3xl p-8 shadow-2xl text-center">

            <div class="mb-6">

                <div class="mb-4">
                    <span class="px-4 py-1 bg-red-600 text-white rounded-full text-xs font-bold tracking-wider">
                        SEGURIDAD 2FA
                    </span>
                </div>

                <div class="text-5xl mb-4 text-red-500">
                    📱
                </div>

                <h1 class="text-3xl font-bold text-white">
                    Activar Google Authenticator
                </h1>

                <p class="text-zinc-400 mt-3">
                    Escanee el código QR con Google Authenticator para vincular su cuenta.
                </p>

            </div>

            <!-- QR -->
            <div class="bg-white inline-block p-5 rounded-2xl border-2 border-red-600 shadow-lg shadow-red-900/30 mb-6">
                <img src="{{ $qrCodeUrl }}" alt="QR 2FA" class="mx-auto">
            </div>

            <!-- Clave manual -->
            <div class="bg-zinc-800 border border-red-800 rounded-2xl p-5 mb-6">

                <p class="text-sm text-zinc-400 mb-3">
                    ¿No puede escanear el código QR?
                </p>

                <p class="text-xs text-zinc-500 mb-3">
                    Ingrese esta clave manualmente en Google Authenticator:
                </p>

                <div class="font-mono text-red-400 text-lg font-bold tracking-[4px] break-all">
                    {{ $secret }}
                </div>

            </div>

            <!-- Botón -->
            <a href="{{ route('2fa.form') }}"
                class="inline-block w-full bg-red-600 hover:bg-red-700 transition duration-300 py-4 rounded-xl font-semibold text-white shadow-lg shadow-red-900/50">

                Continuar a Verificación

            </a>

            <div class="border-t border-zinc-800 mt-8 pt-5">
                <p class="text-center text-xs text-zinc-500">
                    Proyecto Login + Google Authenticator
                </p>
            </div>

        </div>

    </div>

</body>

</html>