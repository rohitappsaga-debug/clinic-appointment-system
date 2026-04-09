<div x-data="{ openRegistration: @entangle('showRegistrationModal') }">
    @if(session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
             class="fixed top-24 right-8 z-[100] flex items-center gap-3 px-6 py-4 bg-emerald-500 text-white rounded-2xl shadow-xl shadow-emerald-500/20 animate-in slide-in-from-right duration-300">
            <span class="material-symbols-outlined">check_circle</span>
            <div class="flex flex-col gap-1">
                <span class="font-bold text-sm tracking-tight">{{ session('success') }}</span>
                @if(session('last_registered_clinic_id'))
                    <button wire:click="loginAsClinic({{ session('last_registered_clinic_id') }})" 
                            class="bg-white/20 hover:bg-white/30 transition-colors px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider w-fit mt-1">
                        Log In Now
                    </button>
                @endif
            </div>
            <button @click="show = false" class="ml-2 opacity-70 hover:opacity-100 transition-opacity">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    @endif

    <div class="flex flex-col gap-6">
        <!-- Title & Main Actions -->
        <div class="flex items-end justify-between gap-4">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Clinics Management</h1>
                <p class="text-slate-500 font-medium tracking-tight">Manage all registered clinics, their staff capacity and subscription statuses.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="flex items-center gap-2 px-5 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                    <span class="material-symbols-outlined text-lg">file_download</span>
                    Export
                </button>
                <button type="button" 
                        wire:click="openRegistrationModal" 
                        wire:loading.attr="disabled"
                        class="flex items-center gap-2 px-6 py-3 bg-[#6320ee] hover:brightness-110 text-white rounded-2xl text-sm font-black shadow-lg shadow-[#6320ee]/20 transition-all uppercase tracking-widest active:scale-95 disabled:opacity-50">
                    <span wire:loading.remove wire:target="openRegistrationModal" class="material-symbols-outlined text-xl">add</span>
                    <span wire:loading wire:target="openRegistrationModal" class="size-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                    Register Clinic
                </button>
            </div>
        </div>

        <!-- Filters & Selection Actions -->
        <div class="flex flex-wrap items-center justify-between gap-4 bg-slate-50 dark:bg-[#6320ee]/5 p-3 rounded-xl border border-slate-200 dark:border-[#6320ee]/10">
            <div class="flex items-center gap-3">
                <div class="relative group">
                    <select wire:model.live="status" class="appearance-none bg-white dark:bg-background-dark border border-slate-200 dark:border-[#6320ee]/20 rounded-lg py-1.5 pl-3 pr-10 text-sm font-medium focus:ring-2 focus:ring-[#6320ee]/20 outline-none transition-all cursor-pointer">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="suspended">Suspended</option>
                        <option value="pending">Pending</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-lg text-slate-400 pointer-events-none">expand_more</span>
                </div>
                
                <button class="p-2 text-slate-500 hover:text-[#6320ee] transition-colors">
                    <span class="material-symbols-outlined text-xl">filter_list</span>
                </button>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-4 w-10">
                                <input class="rounded border-slate-300 text-[#6320ee] focus:ring-[#6320ee] bg-transparent" type="checkbox" />
                            </th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Clinic Details</th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Owner</th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Doctors</th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Patients</th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Plan</th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Created</th>
                            <th class="px-4 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($clinics as $clinic)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-4 py-4">
                                <input class="rounded border-slate-300 text-[#6320ee] focus:ring-[#6320ee] bg-transparent" type="checkbox" />
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-lg bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee] font-bold text-sm">
                                        {{ substr($clinic->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $clinic->name }}</div>
                                        <div class="text-xs text-slate-500">ID: #CLN-{{ str_pad($clinic->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm font-medium text-slate-600">{{ $clinic->owner_name ?? 'Clinic Admin' }}</td>
                            <td class="px-4 py-4 text-center text-sm font-medium text-slate-700">{{ number_format($clinic->doctors_count ?? 0) }}</td>
                            <td class="px-4 py-4 text-center text-sm font-medium text-slate-700">{{ number_format($clinic->patients_count ?? 0) }}</td>
                            <td class="px-4 py-4">
                                @if($clinic->activeSubscription)
                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[11px] font-bold bg-purple-100 text-purple-700 uppercase tracking-tighter">
                                    {{ $clinic->activeSubscription->plan->name }}
                                </span>
                                @else
                                <a class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#6320ee]/5 border border-[#6320ee]/20 text-[#6320ee] font-black shadow-sm whitespace-nowrap uppercase text-[10px] tracking-widest" href="#system">
No Plan</a>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @php
                                    $statusConfig = [
                                        'active' => ['bg' => 'bg-emerald-100 text-emerald-600', 'dot' => 'bg-emerald-500'],
                                        'suspended' => ['bg' => 'bg-red-100 text-red-700', 'dot' => 'bg-red-500'],
                                        'pending' => ['bg' => 'bg-amber-100 text-amber-700', 'dot' => 'bg-amber-500'],
                                    ];
                                    $currentStatus = $clinic->status ?? 'active';
                                    $conf = $statusConfig[$currentStatus] ?? $statusConfig['active'];
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $conf['bg'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $conf['dot'] }}"></span> 
                                    {{ ucfirst($currentStatus) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-500">{{ $clinic->created_at ? $clinic->created_at->format('M d, Y') : '—' }}</td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="loginAsClinic({{ $clinic->id }})" title="Login as Clinic Admin" 
                                            class="p-1.5 hover:bg-[#6320ee]/10 rounded text-[#6320ee] transition-colors">
                                        <span class="material-symbols-outlined text-lg">login</span>
                                    </button>
                                    <button class="p-1.5 hover:bg-slate-200 rounded text-slate-500"><span class="material-symbols-outlined text-lg">edit</span></button>
                                    <button wire:click="deleteClinic({{ $clinic->id }})" wire:confirm="Are you sure you want to delete this clinic?" class="p-1.5 hover:bg-red-50 rounded text-slate-500"><span class="material-symbols-outlined text-lg">delete</span></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="px-4 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="size-11 rounded-full bg-[#6320ee]/10 text-[#6320ee] flex items-center justify-center transition-transform group-hover:scale-110">
                            <span class="material-symbols-outlined !text-xl">medical_services</span>
                        </div>
                                    <p class="text-slate-800 font-bold text-lg">No clinics found</p>
                                    <p class="text-slate-400 font-medium text-sm mt-1">Try adjusting your search or filters.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(isset($clinics) && method_exists($clinics, 'hasPages') && $clinics->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $clinics->links() }}
            </div>
            @endif
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Clinics -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div class="px-3 py-1.5 rounded-xl bg-[#6320ee]/5 border border-[#6320ee]/10 text-[#6320ee] flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">calendar_today</span>
                        <span class="text-[10px] font-black uppercase tracking-widest">{{ now()->startOfQuarter()->format('M Y') }}</span>
                    </div>
                    <div class="h-10 w-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400">
                        <span class="material-symbols-outlined text-xl">domain</span>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Clinics</p>
                    <p class="text-2xl font-black text-slate-900">{{ number_format($stats['totalClinics']) }}</p>
                </div>
            </div>

            <!-- Active Patients -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div class="h-10 w-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500">
                        <span class="material-symbols-outlined text-xl">trending_up</span>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Active Monthly Patients</p>
                    <p class="text-2xl font-black text-slate-900">{{ number_format($stats['activePatients']) }}</p>
                </div>
            </div>

            <!-- Premium Conversion -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div class="h-10 w-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-500">
                        <span class="material-symbols-outlined text-xl">verified</span>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Premium Conversion</p>
                    <p class="text-2xl font-black text-slate-900">{{ number_format($stats['premiumConversion']) }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Modal -->
    <div x-show="openRegistration" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto"
         style="display: none;">
        <div x-show="openRegistration"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.away="openRegistration = false"
             class="bg-white rounded-[32px] w-full max-w-2xl overflow-hidden shadow-2xl border border-slate-100 flex flex-col my-8">
            <!-- Modal Header -->
            <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-4">
                    <div class="size-12 rounded-2xl bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee]">
                        <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1">add_business</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 leading-none">Launch New Clinic</h3>
                        <p class="text-xs text-slate-500 font-medium mt-2 tracking-tight">Configure the workspace and owner credentials.</p>
                    </div>
                </div>
                <button type="button" @click="openRegistration = false" class="size-10 rounded-xl hover:bg-slate-100 flex items-center justify-center text-slate-400 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- Modal Body -->
            <form wire:submit.prevent="registerClinic" class="flex-1 overflow-y-auto">
                <div class="p-8 space-y-8">
                    <!-- Clinic Identity Section -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                            <span class="material-symbols-outlined text-lg text-[#6320ee]">domain</span>
                            <span class="text-xs font-black uppercase text-slate-400 tracking-widest">Clinic Identity</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Clinic Brand Name</label>
                                <input wire:model="name" type="text" placeholder="City Dental Care" 
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5 @error('name') border-red-500 @enderror" />
                                @error('name') <span class="text-[10px] text-red-500 font-bold uppercase tracking-tight ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Subdomain (Optional)</label>
                                <div class="relative group">
                                    <input wire:model="subdomain" type="text" placeholder="Enter subdomain (Optional)" 
                                           class="w-full rounded-2xl border-slate-200 font-mono text-sm focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 pl-5 pr-32 @error('subdomain') border-red-500 @enderror" />
                                    <div class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs pointer-events-none lowercase">.clinic.com</div>
                                </div>
                                @error('subdomain') <span class="text-[10px] text-red-500 font-bold uppercase tracking-tight ml-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Owner Credentials Section -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                            <span class="material-symbols-outlined text-lg text-[#6320ee]">person</span>
                            <span class="text-xs font-black uppercase text-slate-400 tracking-widest">Owner Credentials</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Owner Full Name</label>
                                <input wire:model="owner_name" type="text" placeholder="Dr. Sarah Johnson" 
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5 @error('owner_name') border-red-500 @enderror" />
                                @error('owner_name') <span class="text-[10px] text-red-500 font-bold uppercase tracking-tight ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Owner Login Email</label>
                                <input wire:model="owner_email" type="email" placeholder="sarah@example.com" 
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5 @error('owner_email') border-red-500 @enderror" />
                                @error('owner_email') <span class="text-[10px] text-red-500 font-bold uppercase tracking-tight ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Owner Login Password</label>
                                <input wire:model="owner_password" type="password" placeholder="Enter secure password (min. 8 characters)" 
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5 @error('owner_password') border-red-500 @enderror" />
                                @error('owner_password') <span class="text-[10px] text-red-500 font-bold uppercase tracking-tight ml-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact & Location Section -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                            <span class="material-symbols-outlined text-lg text-[#6320ee]">location_on</span>
                            <span class="text-xs font-black uppercase text-slate-400 tracking-widest">Contact & Location</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Clinic Email (Optional)</label>
                                <input wire:model="email" type="email" placeholder="contact@citydental.com" 
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Phone Number (10 Digits)</label>
                                <input wire:model="phone" type="tel" maxlength="10" placeholder="1234567890" 
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5 @error('phone') border-red-500 @enderror" />
                                @error('phone') <span class="text-[10px] text-red-500 font-bold uppercase tracking-tight ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">Street Address</label>
                                <input wire:model="address" type="text" placeholder="123 Health Ave, Suite 400" 
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-[11px] font-black uppercase text-slate-500 tracking-widest ml-1">City</label>
                                <input wire:model="city" type="text" placeholder="New York" 
                                       class="rounded-2xl border-slate-200 font-bold focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all py-3.5 px-5" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex items-center justify-end gap-3 sticky bottom-0">
                    <button type="button" @click="openRegistration = false" 
                            class="px-8 py-3.5 rounded-2xl border border-slate-200 font-bold text-slate-500 hover:bg-white hover:border-slate-300 transition-all text-sm">
                        Keep Browsing
                    </button>
                    <button type="submit" 
                            wire:loading.attr="disabled"
                            class="px-10 py-3.5 rounded-2xl bg-[#6320ee] text-white font-black shadow-xl shadow-[#6320ee]/20 hover:brightness-110 active:scale-95 transition-all uppercase tracking-widest text-xs disabled:opacity-50">
                        <span wire:loading.remove wire:target="registerClinic">Provision Clinic</span>
                        <span wire:loading wire:target="registerClinic" class="flex items-center gap-2">
                            <span class="size-3 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                            Launching...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

