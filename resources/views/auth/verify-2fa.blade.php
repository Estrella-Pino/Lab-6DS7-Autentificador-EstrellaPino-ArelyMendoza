<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación 2FA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-zinc-950 min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl shadow-2xl overflow-hidden">

            <div class="h-2 bg-red-600"></div>

            <div class="p-8">

                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-red-600 flex items-center justify-center text-3xl">
                        🔐
                    </div>
                </div>

                <h1 class="text-center text-white text-3xl font-bold">
                    Verificación 2FA
                </h1>

                <p class="text-center text-zinc-400 mt-3 mb-8">
                    Introduzca el código generado por Google Authenticator.
                </p>

                @if ($errors->any())
                <div class="mb-5 bg-red-500/10 border border-red-500 rounded-xl p-4 text-red-400 text-sm">
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('2fa.verify') }}">
                    @csrf

                    <label class="block text-zinc-300 text-sm mb-2">
                        Código de autenticación
                    </label>

                    <input type="text" name="code" maxlength="6" placeholder="123456"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-4 text-center text-white text-2xl tracking-[10px] focus:border-red-500 focus:ring-red-500"
                        required>

                    <button type="submit"
                        class="w-full mt-6 bg-red-600 hover:bg-red-700 text-white py-4 rounded-xl font-semibold transition">
                        Verificar Código
                    </button>
                </form>

            </div>

        </div>

    </div>

</body>

</html>