<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ejecutivo | Portal Personalizado</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Panel Ejecutivo</h1>
        <form action="{{ route('executive.logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Cerrar Sesión</button>
        </form>
    </nav>

    <main class="p-8">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 text-center">
                <h2 class="text-2xl font-bold text-gray-900">Bienvenido al Portal Ejecutivo</h2>
                <p class="text-gray-500 mt-2 text-lg">Este es un portal manual, diseñado a medida y fuera de Filament.</p>
                <div class="mt-8 p-6 bg-amber-50 rounded-xl border border-amber-100 text-amber-800 inline-block text-left">
                    <p class="font-bold mb-2">Características de esta Rama:</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        <li>Control Total sobre el HTML/CSS (Blade + Tailwind).</li>
                        <li>Aislamiento de Seguridad (Middleware dedicado).</li>
                        <li>Cero dependencia de paquetes de terceros para la UI.</li>
                        <li>Reutilización de Servicios Core (Fingerprinting).</li>
                    </ul>
                </div>

                <!-- Ejemplo de Skeletons -->
                <div class="mt-12 text-left">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Ejemplo de Carga (Skeletons):</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-100 p-4 rounded-2xl">
                             <x-premium-skeleton type="circle" class="mb-4" />
                             <x-premium-skeleton type="text" count="3" />
                        </div>
                        <div class="bg-gray-100 p-4 rounded-2xl col-span-2">
                             <x-premium-skeleton type="block" class="mb-4" />
                             <x-premium-skeleton type="text" count="2" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
