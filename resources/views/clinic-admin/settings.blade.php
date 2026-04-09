<div class="p-8 space-y-8">
    <div class="max-w-[1200px] mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Clinic Configuration</h1>
                <p class="text-slate-500 font-medium tracking-tight">Manage your clinic details, branding, and scheduling rules.</p>
            </div>
            <button class="bg-[#6320ee] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-2 shadow-lg shadow-[#6320ee]/25 transition-all hover:brightness-110 active:scale-95">
                <span class="material-symbols-outlined text-2xl">save</span>
                Save Changes
            </button>
        </div>

        <!-- Tabbed Navigation -->
        <div class="flex gap-8 border-b border-slate-200 mb-10 px-2">
            <button class="pb-4 text-[10px] font-extrabold text-[#6320ee] border-b-2 border-[#6320ee] uppercase tracking-[0.2em] flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">account_balance</span>
                Clinic Profile
            </button>
            <button class="pb-4 text-[10px] font-extrabold text-slate-400 hover:text-slate-600 uppercase tracking-[0.2em] flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-sm">schedule</span>
                Clinic Hours
            </button>
            <button class="pb-4 text-[10px] font-extrabold text-slate-400 hover:text-slate-600 uppercase tracking-[0.2em] flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-sm">palette</span>
                Branding
            </button>
            <button class="pb-4 text-[10px] font-extrabold text-slate-400 hover:text-slate-600 uppercase tracking-[0.2em] flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-sm">gavel</span>
                Cancellation Policy
            </button>
        </div>

        <div class="space-y-12">
            <!-- General Information -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-10">
                <div class="grid lg:grid-cols-3 gap-10">
                    <div>
                        <h3 class="font-bold text-slate-900 tracking-tight text-lg">General Information</h3>
                        <p class="text-slate-400 text-[11px] font-medium mt-1 leading-relaxed">Essential contact details and identification for your practice.</p>
                    </div>
                    <div class="lg:col-span-2 space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Clinic Name</label>
                            <input class="w-full bg-slate-50 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:border-[#6320ee] transition-all shadow-inner" 
                                value="HealthCare Plus Multi-Center" />
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                                <input class="w-full bg-slate-50 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:border-[#6320ee] transition-all shadow-inner" 
                                    value="contact@healthcareplus.fit" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Phone Number</label>
                                <input class="w-full bg-slate-50 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:border-[#6320ee] transition-all shadow-inner" 
                                    value="+1 (555) 123-4567" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Physical Address</label>
                            <textarea class="w-full bg-slate-50 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:border-[#6320ee] transition-all shadow-inner" 
                                rows="3">723 Wellness Way, Suite 400
Metroville, NY 10001</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clinic Hours -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-10">
                <div class="grid lg:grid-cols-3 gap-10">
                    <div>
                        <h3 class="font-bold text-slate-900 tracking-tight text-lg">Clinic Hours</h3>
                        <p class="text-slate-400 text-[11px] font-medium mt-1 leading-relaxed">Set your weekly availability for patient appointments.</p>
                    </div>
                    <div class="lg:col-span-2 space-y-4">
                        @php
                            $days = [
                                ['day' => 'Monday', 'from' => '09:00 AM', 'to' => '05:30 PM', 'status' => 'Open', 'color' => 'bg-emerald-50 text-emerald-600'],
                                ['day' => 'Tuesday', 'from' => '09:00 AM', 'to' => '05:30 PM', 'status' => 'Open', 'color' => 'bg-emerald-50 text-emerald-600'],
                                ['day' => 'Wednesday', 'from' => '09:00 AM', 'to' => '08:00 PM', 'status' => 'Open', 'color' => 'bg-emerald-50 text-emerald-600'],
                            ];
                        @endphp
                        @foreach($days as $d)
                        <div class="flex items-center justify-between p-5 bg-slate-50/50 rounded-2xl border border-slate-50 group hover:bg-white hover:shadow-lg hover:shadow-slate-100 transition-all">
                            <span class="text-xs font-black text-slate-700 uppercase tracking-tight w-24">{{ $d['day'] }}</span>
                            <div class="flex items-center gap-4">
                                <span class="bg-white border border-slate-100 px-4 py-2 rounded-xl text-[10px] font-black text-slate-600 shadow-sm flex items-center gap-2">
                                    {{ $d['from'] }}
                                    <span class="material-symbols-outlined text-xs text-slate-300">sync_alt</span>
                                    {{ $d['to'] }}
                                </span>
                            </div>
                            <span class="px-4 py-1.5 rounded-full {{ $d['color'] }} text-[9px] font-extrabold uppercase tracking-widest shadow-sm">
                                ● {{ $d['status'] }}
                            </span>
                        </div>
                        @endforeach
                        <button class="w-full py-4 border-2 border-dashed border-slate-100 rounded-2xl text-[9px] font-extrabold text-slate-400 uppercase tracking-[0.25em] hover:bg-slate-50 hover:border-[#6320ee]/20 hover:text-[#6320ee] transition-all">
                            Add Custom Hours
                        </button>
                    </div>
                </div>
            </div>

            <!-- Branding -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-10">
                <div class="grid lg:grid-cols-3 gap-10">
                    <div>
                        <h3 class="font-bold text-slate-900 tracking-tight text-lg">Branding</h3>
                        <p class="text-slate-400 text-[11px] font-medium mt-1 leading-relaxed">Customize the look and feel of your patient portal and invoices.</p>
                    </div>
                    <div class="lg:col-span-2 space-y-8">
                        <div class="space-y-4">
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Clinic Logo</label>
                            <div class="flex items-center gap-8">
                                <div class="w-24 h-24 rounded-3xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-300 shadow-inner group">
                                    <span class="material-symbols-outlined text-4xl group-hover:scale-110 transition-transform">add_photo_alternate</span>
                                </div>
                                <div class="space-y-3">
                                    <button class="bg-[#6320ee]/10 hover:bg-[#6320ee]/20 text-[#6320ee] px-6 py-2.5 rounded-xl font-bold text-[10px] uppercase tracking-widest transition-all">
                                        Upload New Logo
                                    </button>
                                    <p class="text-[9px] text-slate-400 font-medium tracking-tight">PNG or JPG, max size 2MB. Recommended 512x512px.</p>
                                </div>
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-8">
                            <div class="space-y-4">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Primary Color</label>
                                <div class="flex items-center gap-4 bg-slate-50 border border-slate-100 p-3 rounded-2xl shadow-inner">
                                    <div class="w-10 h-10 rounded-xl bg-[#6320ee] shadow-lg shadow-[#6320ee]/25"></div>
                                    <span class="text-[10px] font-black text-slate-700 uppercase tracking-widest">#0FBDA6</span>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Accent Color</label>
                                <div class="flex items-center gap-4 bg-slate-50 border border-slate-100 p-3 rounded-2xl shadow-inner">
                                    <div class="w-10 h-10 rounded-xl bg-slate-800 shadow-lg shadow-slate-800/25"></div>
                                    <span class="text-[10px] font-black text-slate-700 uppercase tracking-widest">#1E293B</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cancellation Policy -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-10">
                <div class="grid lg:grid-cols-3 gap-10">
                    <div>
                        <h3 class="font-bold text-slate-900 tracking-tight text-lg">Cancellation Policy</h3>
                        <p class="text-slate-400 text-[11px] font-medium mt-1 leading-relaxed">Configure your rules for late cancellations and no-shows.</p>
                    </div>
                    <div class="lg:col-span-2 space-y-8">
                        <div class="flex items-center justify-between p-6 bg-slate-50/50 rounded-2xl border border-slate-50">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Enable Cancellation Fees</p>
                                <p class="text-[10px] text-slate-400 font-medium">Automatically charge for late cancellations.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#6320ee]"></div>
                            </label>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Notice Period (Hours)</label>
                                <input class="w-full bg-slate-50 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 shadow-inner" 
                                    value="24" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Fee Amount ($)</label>
                                <input class="w-full bg-slate-50 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 shadow-inner" 
                                    value="50" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Policy Description</label>
                            <textarea class="w-full bg-slate-50 border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 shadow-inner italic" 
                                rows="4">Cancellations made less than 24 hours before the scheduled appointment will be subject to a fee of $50. No-shows will be charged the full consultation fee.</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
