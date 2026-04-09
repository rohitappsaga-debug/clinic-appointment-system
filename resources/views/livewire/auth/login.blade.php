<div class="min-h-screen w-full flex items-center justify-center font-['Inter'] selection:bg-indigo-500/30 relative overflow-hidden bg-slate-50 p-6">
    <!-- Complex Premium Mesh Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-purple-700 to-blue-900"></div>
    <div class="absolute -top-[20%] -left-[10%] w-3/4 h-3/4 rounded-full mix-blend-screen blur-3xl bg-indigo-400 opacity-60 animate-pulse" style="animation-duration: 4s;"></div>
    <div class="absolute bottom-[0%] right-[-10%] w-2/3 h-2/3 rounded-full mix-blend-screen blur-3xl bg-purple-400 opacity-60 animate-pulse" style="animation-duration: 6s;"></div>
    <div class="absolute top-[20%] right-[10%] w-1/2 h-1/2 rounded-full mix-blend-screen blur-3xl bg-blue-400 opacity-40 animate-pulse" style="animation-duration: 5s;"></div>

    <!-- Centered Container -->
    <div class="w-full max-w-md z-10 relative">
        
        <!-- Logo Header -->
        <div class="flex flex-col items-center justify-center gap-3 mb-8">
            <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20 border border-white/20">
                <span class="material-symbols-outlined text-white text-2xl" style="font-variation-settings: 'FILL' 1;">medical_services</span>
            </div>
            <span class="text-2xl font-extrabold tracking-tight text-white drop-shadow-sm">ClinicFlow</span>
        </div>

        <!-- Soft Glassmorphism Card -->
        <div class="bg-white/95 backdrop-blur-2xl rounded-2xl shadow-2xl border border-white/40 p-8 sm:p-10 relative overflow-hidden">
            <!-- Subtle card top highlight -->
            <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></div>

            <div class="mb-8 text-center">
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Welcome back</h2>
                <p class="text-sm text-slate-500 mt-2 font-medium">Sign in to continue to your dashboard.</p>
            </div>

            <form wire:submit.prevent="authenticate" class="space-y-5">
                <!-- Email Field -->
                <div class="space-y-1.5">
                    <label for="username" class="text-sm font-semibold text-slate-700">Email address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <span class="material-symbols-outlined text-lg">mail</span>
                        </div>
                        <input wire:model="username" type="text" id="username" 
                            class="block w-full pl-10 pr-3 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl text-sm text-slate-900 font-medium placeholder:text-slate-400 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 focus:border-indigo-600 hover:border-slate-300 transition-all outline-none shadow-sm" 
                            placeholder="name@clinic.com" required>
                    </div>
                    @error('username') <span class="text-rose-500 text-xs font-bold uppercase tracking-wide">{{ $message }}</span> @enderror
                </div>

                <!-- Password Field (with AlpineJS toggle) -->
                <div class="space-y-1.5" x-data="{ show: false }">
                    <label for="password" class="text-sm font-semibold text-slate-700">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <span class="material-symbols-outlined text-lg">lock</span>
                        </div>
                        <input wire:model="password" :type="show ? 'text' : 'password'" id="password" 
                            class="block w-full pl-10 pr-10 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl text-sm text-slate-900 font-medium placeholder:text-slate-400 focus:bg-white focus:ring-4 focus:ring-indigo-600/10 focus:border-indigo-600 hover:border-slate-300 transition-all outline-none shadow-sm" 
                            placeholder="••••••••" required>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer text-slate-400 hover:text-slate-600 transition-colors" @click="show = !show">
                            <span class="material-symbols-outlined text-lg" x-text="show ? 'visibility_off' : 'visibility'"></span>
                        </div>
                    </div>
                    @error('password') <span class="text-rose-500 text-xs font-bold uppercase tracking-wide">{{ $message }}</span> @enderror
                </div>

                <!-- Row: Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center cursor-pointer group">
                        <div class="relative flex items-center justify-center">
                            <input wire:model="remember" type="checkbox" class="peer sr-only">
                            <div class="w-4 h-4 border border-slate-300 rounded bg-white peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all"></div>
                            <span class="material-symbols-outlined absolute text-white text-xs opacity-0 peer-checked:opacity-100 pointer-events-none font-bold">check</span>
                        </div>
                        <span class="ml-2 text-sm font-medium text-slate-600 group-hover:text-slate-900 transition-colors">Remember me</span>
                    </label>
                    
                    <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 hover:underline transition-all">
                        Forgot password?
                    </a>
                </div>

                <!-- CTA Button -->
                <button type="submit" 
                    class="w-full relative overflow-hidden bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold text-sm py-2.5 flex items-center justify-center gap-2 rounded-xl mt-2 shadow-lg hover:shadow-xl hover:-translate-y-px active:translate-y-0 transition-all duration-200 group">
                    <span class="relative z-10">Sign in</span>
                    <!-- Hover shimmer -->
                    <div class="absolute inset-0 h-full w-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                </button>
            </form>

        </div>
        
    </div>

    <style>
        @keyframes shimmer {
            100% { transform: translateX(100%); }
        }
    </style>
</div>


