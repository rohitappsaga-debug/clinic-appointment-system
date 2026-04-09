<div class="max-w-7xl mx-auto space-y-8">
    <!-- Tabs Navigation -->
    <div class="flex items-center justify-between mb-2">
        <div class="flex border-b border-slate-100 w-full max-w-md">
            <button wire:click="setTab('today')" 
                class="px-6 py-3 text-sm font-bold border-b-2 {{ $activeTab === 'today' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-400 hover:text-slate-600' }} transition-colors">
                Today
            </button>
            <button wire:click="setTab('upcoming')" 
                class="px-6 py-3 text-sm font-bold border-b-2 {{ $activeTab === 'upcoming' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-400 hover:text-slate-600' }} transition-colors">
                Upcoming
            </button>
            <button wire:click="setTab('past')" 
                class="px-6 py-3 text-sm font-bold border-b-2 {{ $activeTab === 'past' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-400 hover:text-slate-600' }} transition-colors">
                Past Appointments
            </button>
        </div>
        <button class="flex items-center gap-2 bg-[#6320ee] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-[#6320ee]/20 hover:opacity-90 transition-opacity">
            <span class="material-symbols-outlined text-[20px]">add</span>
            New Appointment
        </button>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 items-start">
        <!-- Appointment List Section -->
        <div class="xl:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Patient Info</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Time & Status</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Visit Notes Preview</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @if($activeTab === 'today')
                        <!-- Row 1 -->
                        <tr class="hover:bg-slate-50/50 transition-colors cursor-pointer border-l-4 border-l-[#6320ee]/0 hover:border-l-[#6320ee]">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full border-2 border-slate-100 p-0.5">
                                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDPBeb_Lzz34ted__VW_qIKq2Fuu_H2pnpy2r5brh1XASzcVE3DVEzApcncgQTGAc4TrIOtQWm2SfX0Wvz6OqPLeMlK4_I1StIZNUJBXoHoJMcRV839apgu1g5aozzjCAwArjgiAO1f_1UWrdxn54ppUNdTAOfyTxM1fhtgQy8J1Pu2-qSVhiZrBbtuD9rYSkoE6AgS4mw6VU-TqyOkjxwZkj8KkJAX8X4R7zz_XwsfNeL21w5zixL52FWCrHSvcBgq9oL_kRO2cg" alt="James Wilson" class="w-full h-full object-cover rounded-full">
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 leading-none">James Wilson</p>
                                        <p class="text-[11px] text-slate-400 font-medium mt-1">45 years • Male</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-[#6320ee]">09:30 AM</span>
                                    <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 w-fit">In Queue</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 max-w-[240px]">
                                <p class="text-xs text-slate-500 font-medium truncate">Follow-up for hypertension, check blood pressure logs and adjust dosage...</p>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <button class="text-xs font-bold text-[#6320ee] hover:underline flex items-center gap-1 justify-end ml-auto">
                                    <span class="material-symbols-outlined text-[16px]">upload_file</span>
                                    Reports
                                </button>
                            </td>
                        </tr>
                        <!-- Repeat for other rows with same styling -->
                        <tr class="hover:bg-slate-50/50 transition-colors cursor-pointer border-l-4 border-l-[#6320ee]/0 hover:border-l-[#6320ee]">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full border-2 border-slate-100 p-0.5">
                                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7XEvoeOm8RqdIc1p-6UfQhTEJpBDQ0FYkSSYokglIvCaZg6pXsqMUh4lBXJIOM3RQSLC2DOGPeDlm11e_r_XE2dtSbXnLJKsOJuIWBVJeMKA-S1KC_5nOWZxtuwqS-qW97PnN7UJlW9IpihQfXm1CD9-NltW3duzUZrHmlENQiea_QmRJqyKVMjggnUN5344mr_Vjv--qQE1XpbC1jfH4PWurGu9_4UuGcioP1gHigYAdKPBRgcTLaOs_Nu3ZQkjBWc-m5nivwA" alt="Marcus Thorne" class="w-full h-full object-cover rounded-full">
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 leading-none">Marcus Thorne</p>
                                        <p class="text-[11px] text-slate-400 font-medium mt-1">32 years • Male</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-500">10:45 AM</span>
                                    <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 w-fit">Scheduled</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 max-w-[240px]">
                                <p class="text-xs text-slate-500 font-medium truncate">Routine annual physical and review of recent lab results from cardiology.</p>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <button class="text-xs font-bold text-[#6320ee] hover:underline flex items-center gap-1 justify-end ml-auto">
                                    <span class="material-symbols-outlined text-[16px]">upload_file</span>
                                    Reports
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50/50 transition-colors cursor-pointer border-l-4 border-l-[#6320ee]/0 hover:border-l-[#6320ee]">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full border-2 border-slate-100 p-0.5">
                                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBsxsvovZPnd7LH77Iw-JPrYF4nTA2cbRLtmWqO6OMG7bKuOW4EpSRJtgE_z0sS3LgfnFH23yoPgTfOvSzqICxseufLFm0FEeo_EyewDt6FpsHMLFfXdPSVUt0HnvSw6X52Ht_MMu4_GUOq5ITAUpFj3qmIZ-Vsz0i3tWYadxGdqF3m5zKnNM5VG7JHr3TSAk8hXAjeHzRn4gHX0UulAzkP0d9ye-CkzrluwC0tOCeT5rM5GSE5-fVhKjim99TaQP99I0KowL78pQ" alt="Elena Rodriguez" class="w-full h-full object-cover rounded-full">
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 leading-none">Elena Rodriguez</p>
                                        <p class="text-[11px] text-slate-400 font-medium mt-1">28 years • Female</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-500">11:15 AM</span>
                                    <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 w-fit">Scheduled</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 max-w-[240px]">
                                <p class="text-xs text-slate-500 font-medium truncate">Post-surgical consultation. Wound check and discussion about PT schedule.</p>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <button class="text-xs font-bold text-[#6320ee] hover:underline flex items-center gap-1 justify-end ml-auto">
                                    <span class="material-symbols-outlined text-[16px]">upload_file</span>
                                    Reports
                                </button>
                            </td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="4" class="px-8 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="p-4 bg-slate-50 rounded-full mb-3">
                                        <span class="material-symbols-outlined text-slate-300 text-3xl">event_busy</span>
                                    </div>
                                    <p class="text-sm font-bold text-slate-400">No appointments found</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sidebar Detail Panel: Patient Medical Summary -->
        <aside class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-bold text-slate-900">Medical Summary</h3>
                    <button class="p-2 hover:bg-slate-50 rounded-xl transition-colors">
                        <span class="material-symbols-outlined text-slate-400">edit_note</span>
                    </button>
                </div>
                
                <div class="flex flex-col items-center mb-8 text-center">
                    <div class="w-24 h-24 rounded-full border-4 border-slate-50 p-1 mb-4 shadow-inner relative overflow-hidden">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGN544EUf18G2_tS773cssoXn1I_5AuBi2StzYOvruK-IQbV1PvJqTkTE48UwIIIkRV4D5701KjYCcStw3S_elq_7VzYcD_V5pWxAoaAUqqNOToYTfrdLQl3xuBk67Vo-Aa6oAv1DPc9EDZUNv4n-Xsfa1zKU0nOXsT3YRizyTiW5JXmpX0DqqA0QxoIpKy-h4VWIotAU0KeNO0agPP65kiwN37mhlSl8rsW1h7IIBDJUmyKIncTVMnC7CEh48iLbAC5skMlLHbw" alt="James Wilson" class="w-full h-full object-cover rounded-full" style="max-width: 96px; max-height: 96px;">
                    </div>
                    <h4 class="text-base font-bold text-slate-900">James Wilson</h4>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-1">ID: #PX-88291</p>
                </div>

                <div class="space-y-8">
                    <section>
                        <h5 class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-4 border-b border-slate-50 pb-2">Chronic Conditions</h5>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1.5 rounded-full bg-rose-50 text-rose-600 text-[10px] font-bold border border-rose-100">Hypertension</span>
                            <span class="px-3 py-1.5 rounded-full bg-blue-50 text-blue-600 text-[10px] font-bold border border-blue-100">Type 2 Diabetes</span>
                        </div>
                    </section>

                    <section>
                        <h5 class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-4 border-b border-slate-50 pb-2">Current Medications</h5>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between group">
                                <div>
                                    <p class="text-sm font-bold text-slate-900 group-hover:text-[#6320ee] transition-colors">Lisinopril</p>
                                    <p class="text-[10px] text-slate-400 font-medium">10mg • Daily morning</p>
                                </div>
                                <span class="material-symbols-outlined text-emerald-500 text-sm font-bold">check_circle</span>
                            </div>
                            <div class="flex items-center justify-between group">
                                <div>
                                    <p class="text-sm font-bold text-slate-900 group-hover:text-[#6320ee] transition-colors">Metformin</p>
                                    <p class="text-[10px] text-slate-400 font-medium">500mg • Twice Daily</p>
                                </div>
                                <span class="material-symbols-outlined text-emerald-500 text-sm font-bold">check_circle</span>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h5 class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400 mb-4 border-b border-slate-50 pb-2">Recent Vitals</h5>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-slate-50/50 p-4 rounded-2xl border border-slate-50 transition-all hover:border-[#6320ee]/20 hover:bg-white group">
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1 group-hover:text-[#6320ee] transition-colors">BP</p>
                                <p class="text-xl font-black text-slate-900">138/88</p>
                            </div>
                            <div class="bg-slate-50/50 p-4 rounded-2xl border border-slate-50 transition-all hover:border-[#6320ee]/20 hover:bg-white group">
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1 group-hover:text-[#6320ee] transition-colors">BMI</p>
                                <p class="text-xl font-black text-slate-900">26.4</p>
                            </div>
                        </div>
                    </section>
                </div>

                <button class="w-full mt-10 py-3 text-sm font-bold text-slate-600 bg-slate-50 border border-slate-100 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-all duration-300">
                    View Full Patient Profile
                </button>
            </div>
            
            <div class="bg-[#6320ee]/5 rounded-2xl p-6 border border-[#6320ee]/10 relative overflow-hidden group">
                <div class="relative z-10">
                    <div class="flex gap-3 mb-3">
                        <span class="material-symbols-outlined text-[#6320ee] font-bold">notification_important</span>
                        <p class="text-[11px] font-bold text-slate-900 leading-relaxed uppercase">Clinical Alert</p>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">Review patient's drug allergy documentation before prescribing new medication.</p>
                    <button class="text-xs font-bold text-[#6320ee] flex items-center gap-1 hover:gap-2 transition-all underline decoration-2 underline-offset-4">
                        View Allergy Registry
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </button>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <span class="material-symbols-outlined text-[80px]">warning</span>
                </div>
            </div>
        </aside>
    </div>
</div>
