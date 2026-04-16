<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Ejecutivo | Portal Personalizado</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: 
                linear-gradient(135deg, rgba(7,18,34,0.9) 0%, rgba(16,37,66,0.8) 48%, rgba(7,18,34,0.9) 100%),
                url("/images/architecture/login-bg.png");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
        }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md glass p-8 rounded-3xl">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-white uppercase tracking-widest">Portal Ejecutivo</h1>
            <p class="text-sm text-gray-400 mt-2">Bienvenido de nuevo</p>
        </div>

        <form action="{{ route('executive.authenticate') }}" method="POST" class="space-y-6">
            @csrf
            
            @if($errors->any())
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 p-3 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Campos de Señales Ocultos (Fingerprinting) -->
            <input type="hidden" name="browser_platform" id="signal_browser_platform">
            <input type="hidden" name="browser_timezone" id="signal_browser_timezone">
            <input type="hidden" name="browser_language" id="signal_browser_language">
            <input type="hidden" name="screen_resolution" id="signal_screen_resolution">

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-tighter mb-2">Email</label>
                <input type="email" name="email" required class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-amber-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-tighter mb-2">Contraseña</label>
                <input type="password" name="password" required class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-amber-500 transition-colors">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white font-bold py-3 rounded-xl uppercase tracking-widest transition-all shadow-lg active:scale-95">
                Ingresar al Portal
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-white/10 text-center">
            <span class="text-[0.6rem] font-bold text-gray-500 uppercase tracking-widest block">Powered by</span>
            <span class="text-xs font-bold text-amber-500 mt-1 block">Antigravity Premium Architecture</span>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("signal_browser_platform").value = navigator.platform;
            document.getElementById("signal_browser_timezone").value = Intl.DateTimeFormat().resolvedOptions().timeZone;
            document.getElementById("signal_browser_language").value = navigator.language;
            document.getElementById("signal_screen_resolution").value = window.screen.width + "x" + window.screen.height;
        });
    </script>
</body>
</html>
