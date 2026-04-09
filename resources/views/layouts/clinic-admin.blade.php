<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Clinic Admin' }} - {{ config('app.name', 'HealthCore') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        window.tailwindConfig = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#6320ee",
                        "background-light": "#f7f5f8",
                        "background-dark": "#170f23",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #6320ee33; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #6320ee66; }
    </style>
</head>
<body class="bg-[#f7f5f8] text-slate-900 font-sans antialiased overflow-hidden">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <x-sidebar.clinic-admin-sidebar />

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 ml-64 overflow-hidden">
            <!-- Header -->
            <header class="h-16 border-b border-slate-200 bg-white px-8 flex items-center justify-between z-10 shrink-0">
                <div class="flex items-center gap-6 flex-1 max-w-xl">
                    <div class="flex items-center gap-2">
                        <div class="bg-[#6320ee] p-1.5 rounded-lg text-white">
                            <span class="material-symbols-outlined block text-xl" style="font-variation-settings: 'FILL' 1">apartment</span>
                        </div>
                        <h2 class="text-base font-bold leading-tight text-slate-800">ClinicAdmin</h2>
                    </div>
                    <div class="relative w-full">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">search</span>
                        <input class="w-full bg-slate-50 border-none rounded-lg py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-[#6320ee]/20 transition-all" placeholder="Search appointments, patients, or staff..." type="text"/>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex flex-col items-end mr-2">
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Active Session</p>
                        <p class="text-xs font-bold text-slate-700">Dr. Sarah Smith</p>
                    </div>
                    <button class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">
                        <span class="material-symbols-outlined">contact_support</span>
                    </button>
                    <div class="size-8 rounded-full bg-[#6320ee]/10 flex items-center justify-center border border-[#6320ee]/20 cursor-pointer">
                        <span class="material-symbols-outlined text-[#6320ee] text-xl">account_circle</span>
                    </div>
                </div>
            </header>

            <div class="flex-1">
                {{ $slot }}
            </div>
        </main>
    </div>
    
    @livewireScripts
</body>
</html>
