<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient App - {{ config('app.name', 'ClinicFlow') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
</head>
<body class="bg-slate-50 font-[Inter]">
    <div class="max-w-md mx-auto h-screen bg-white flex flex-col shadow-xl">
        <header class="p-6 pb-2">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <div class="bg-indigo-600 p-1.5 rounded-lg text-white">
                        <span class="material-symbols-outlined text-sm text-white">person</span>
                    </div>
                    <span class="text-lg font-bold">ClinicFlow</span>
                </div>
                <button class="p-2 text-slate-400"><span class="material-symbols-outlined">notifications</span></button>
            </div>
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-slate-100 border flex items-center justify-center font-bold text-slate-400">P</div>
                <div>
                    <h2 class="font-bold text-lg">Hello, Patient!</h2>
                    <p class="text-xs text-slate-400">Welcome back to your healthportal</p>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 pt-2">
            {{ $slot }}
        </main>

        <!-- Patient Bottom Navigation -->
        <x-sidebar.patient-sidebar />

    </div>
    @livewireScripts
</body>
</html>
