<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Doctor Dashboard' }} - MedCenter</title>
    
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
                        "sidebar-active-bg": "#f0e7ff",
                        "sidebar-text": "#6b7280",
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
        .sidebar-active { background-color: #f0e7ff; color: #6320ee; border-right: 3px solid #6320ee; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#f7f5f8] text-slate-900 font-sans antialiased overflow-hidden">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <x-sidebar.doctor-sidebar />

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 ml-64 overflow-hidden">
            <!-- Header -->
            <header class="h-16 border-b border-slate-200 bg-white px-8 flex items-center justify-between z-10 shrink-0">
                <div class="flex items-center gap-6 flex-1 max-w-xl">
                    <!-- Simple Logo -->
                    <div class="flex items-center gap-2">
                        <div class="bg-[#6320ee] p-1.5 rounded-lg text-white">
                            <span class="material-symbols-outlined block text-xl" style="font-variation-settings: 'FILL' 1">medical_services</span>
                        </div>
                        <h2 class="text-base font-bold leading-tight text-slate-800">MedCenter</h2>
                    </div>
                    <div class="relative w-full">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">search</span>
                        <input class="w-full bg-slate-50 border-none rounded-lg py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-[#6320ee]/20 transition-all" placeholder="Search appointments, patients, or tasks..." type="text"/>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center bg-green-50 px-3 py-1.5 rounded-full border border-green-100">
                        <span class="material-symbols-outlined text-green-600 text-sm mr-1.5" style="font-variation-settings: 'FILL' 1">check_circle</span>
                        <span class="text-[10px] font-bold text-green-700 uppercase tracking-wider">G-Calendar Connected</span>
                    </div>
                    <button class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">
                        <span class="material-symbols-outlined">apps</span>
                    </button>
                    <div class="size-8 rounded-full bg-[#6320ee]/10 flex items-center justify-center border border-[#6320ee]/20 cursor-pointer">
                        <span class="material-symbols-outlined text-[#6320ee] text-xl">person</span>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
    
    @livewireScripts
</body>
</html>
