<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist - {{ config('app.name', 'ClinicFlow') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
</head>
<body class="bg-amber-50 font-[Inter]">
    <div class="flex h-screen overflow-hidden">
        <!-- Receptionist Sidebar -->
        <x-sidebar.receptionist-sidebar />


        <!-- Content -->
        <main class="flex-1 flex flex-col overflow-hidden bg-white">
            <header class="h-16 border-b flex items-center justify-between px-8 bg-white">
                <h1 class="text-lg font-bold text-slate-800">Front Desk</h1>
                <div class="flex items-center gap-4">
                    <button class="p-2 text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined">notifications</span></button>
                    <div class="w-8 h-8 rounded-full bg-slate-100 border"></div>
                </div>
            </header>
            <div class="flex-1 overflow-y-auto p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
    @livewireScripts
</body>
</html>
