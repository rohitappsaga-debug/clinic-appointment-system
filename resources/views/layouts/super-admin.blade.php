<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - {{ config('app.name', 'ClinicFlow') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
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
        <!-- Sidebar Navigation -->
        <x-sidebar.super-admin-sidebar />

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navigation -->
            <header class="sticky top-0 h-20 border-b border-slate-200/60 bg-white/80 backdrop-blur-md px-8 flex items-center gap-6 z-50 shrink-0 transition-all">

                <!-- Brand / Logo -->
                <div class="flex items-center gap-3 shrink-0">
                    <div class="bg-[#6320ee] p-2.5 rounded-2xl text-white shadow-xl shadow-[#6320ee]/30">
                        <span class="material-symbols-outlined block text-2xl" style="font-variation-settings: 'FILL' 1">shield_person</span>
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-[15px] font-black leading-none text-slate-900 tracking-tight uppercase">SuperAdmin</h2>
                        <p class="text-[10px] font-black text-[#6320ee] tracking-[0.15em] uppercase mt-1">Control Center</p>
                    </div>
                </div>

                <!-- Search Bar — centered, takes remaining space -->
                <div class="relative flex-1 group">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl group-focus-within:text-[#6320ee] transition-colors pointer-events-none">search</span>
                    <input
                        type="text"
                        placeholder="Search across the system..."
                        class="w-full h-11 bg-slate-50 border border-slate-100 rounded-2xl pl-12 pr-16 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:bg-white focus:ring-4 focus:ring-[#6320ee]/10 focus:border-[#6320ee]/30 transition-all outline-none"
                        x-data
                        @input.debounce.300ms="$dispatch('global-search', { query: $el.value })"
                    />
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-1 opacity-0 group-focus-within:opacity-100 transition-opacity pointer-events-none">
                        <span class="px-1.5 py-0.5 rounded border border-slate-200 bg-white text-[10px] font-bold text-slate-400 shadow-sm">ESC</span>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-4 shrink-0">
                    <div class="flex items-center bg-blue-50 px-3 py-1.5 rounded-full border border-blue-100">
                        <span class="material-symbols-outlined text-blue-600 text-sm mr-1.5" style="font-variation-settings: 'FILL' 1">verified</span>
                        <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider">System Verified</span>
                    </div>
                    <button class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-1.5 right-1.5 size-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">
                        <span class="material-symbols-outlined">settings</span>
                    </button>
                    <div class="size-9 rounded-full bg-[#6320ee]/10 flex items-center justify-center border border-[#6320ee]/20 cursor-pointer hover:bg-[#6320ee]/20 transition-colors">
                        <span class="material-symbols-outlined text-[#6320ee] text-xl">person</span>
                    </div>
                </div>

            </header>
            
            <!-- Content -->
            <div class="flex-1 overflow-y-auto px-10 pb-10">
                <div class="max-w-[1500px] mx-auto">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>
    @livewireScripts
</body>
</html>
