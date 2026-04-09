<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-end mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Manage Prescriptions</h1>
                <p class="text-slate-500 font-medium tracking-tight">Create, issue, and manage patient medications digitally.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative w-80 group">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#6320ee] transition-colors">search</span>
                    <input class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-4 py-3.5 text-sm font-medium focus:ring-4 focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all shadow-sm"
                        placeholder="Search prescriptions or patients..." />
                </div>
                <div class="flex items-center gap-2">
                    <button class="flex items-center gap-2 px-6 py-3 bg-[#6320ee] text-white rounded-2xl text-sm font-black shadow-lg shadow-[#6320ee]/20 hover:scale-[1.02] active:scale-[0.98] transition-all uppercase tracking-widest leading-none">
                        <span class="material-symbols-outlined text-xl">add_notes</span>
                        New Prescription
                    </button>
                    <button class="p-2.5 bg-white border border-slate-200 rounded-xl text-slate-500 hover:text-[#6320ee] transition-all shadow-sm">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
                    <button class="p-2.5 bg-white border border-slate-200 rounded-xl text-slate-500 hover:text-[#6320ee] transition-all shadow-sm">
                        <span class="material-symbols-outlined">help</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            <!-- Left: New Prescription Form -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex items-center gap-3">
                        <span class="material-symbols-outlined text-[#6320ee]">edit_square</span>
                        <h3 class="font-bold text-slate-900">Create New Prescription</h3>
                    </div>
                    <div class="p-8 space-y-8">
                        <form class="space-y-6">
                            <!-- Patient Selection -->
                            <div class="space-y-2">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1">Select Patient</label>
                                <select class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all appearance-none shadow-inner">
                                    <option>Select a patient...</option>
                                    <option>John Doe (PID-2023-001)</option>
                                    <option>Jane Smith (PID-2023-002)</option>
                                    <option>Robert Johnson (PID-2023-003)</option>
                                </select>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Medication -->
                                <div class="space-y-2">
                                    <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1">Medication Name</label>
                                    <input type="text" placeholder="e.g. Amoxicillin" 
                                        class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-4 text-sm font-medium focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all shadow-inner">
                                </div>
                                <!-- Dosage -->
                                <div class="space-y-2">
                                    <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1">Dosage</label>
                                    <input type="text" placeholder="e.g. 500mg" 
                                        class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-4 text-sm font-medium focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all shadow-inner">
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Frequency -->
                                <div class="space-y-2">
                                    <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1">Frequency</label>
                                    <select class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all appearance-none shadow-inner">
                                        <option>Once a day</option>
                                        <option>Twice a day (BID)</option>
                                        <option>Three times a day (TID)</option>
                                        <option>Before meals</option>
                                        <option>At bedtime</option>
                                    </select>
                                </div>
                                <!-- Duration -->
                                <div class="space-y-2">
                                    <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1">Duration</label>
                                    <div class="flex items-center gap-3">
                                        <input type="number" value="7" 
                                            class="w-20 bg-slate-50 border-transparent rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all shadow-inner text-center">
                                        <select class="flex-1 bg-slate-50 border-transparent rounded-2xl px-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all appearance-none shadow-inner">
                                            <option>Days</option>
                                            <option>Weeks</option>
                                            <option>Months</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Instructions -->
                            <div class="space-y-2">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1">Additional Instructions</label>
                                <textarea placeholder="Take after meals..." rows="3"
                                    class="w-full bg-slate-50 border-transparent rounded-3xl px-6 py-4 text-sm font-medium focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all shadow-inner"></textarea>
                            </div>

                            <!-- Digital Signature Area -->
                            <div class="space-y-4 pt-4">
                                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1 block mb-2">Doctor's Digital Signature</label>
                                <div class="relative bg-slate-50/50 border-2 border-dashed border-slate-200 rounded-3xl p-8 flex flex-col items-center justify-center group overflow-hidden">
                                    <div class="font-display text-4xl text-slate-300 italic select-none">S. Mitchell</div>
                                    <div class="absolute inset-0 bg-[#6320ee]/5 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-[2px]">
                                        <button type="button" class="bg-white px-4 py-2 rounded-xl border border-[#6320ee]/20 text-[10px] font-extrabold text-[#6320ee] uppercase shadow-lg">Edit Signature</button>
                                    </div>
                                    <div class="mt-4 flex flex-col items-center">
                                        <p class="text-[9px] font-black text-[#6320ee] uppercase tracking-tighter">Clear & Re-sign</p>
                                        <p class="text-[9px] font-bold text-[#6320ee] uppercase tracking-tighter">Clear & Re-sign</p>
                                        <p class="text-[8px] text-slate-400 mt-0.5">Verified by Medical Council ID: #MC-002314</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end gap-3 pt-4">
                                <button class="px-8 py-4 rounded-2xl bg-slate-100 text-[10px] font-bold text-slate-600 hover:bg-slate-200 transition-all uppercase tracking-widest">Save Draft</button>
                                <button class="bg-[#6320ee] hover:bg-[#6320ee]/90 text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-[#6320ee]/30 transition-all hover:brightness-110 active:scale-95 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-2xl">print</span>
                                    Issue Prescription
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right: Recent Issuance -->
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8 flex flex-col overflow-hidden relative">
                    <div class="flex justify-between items-center mb-8 relative z-10">
                        <h4 class="font-bold text-slate-900">Recent Issuance</h4>
                        <span class="text-[9px] font-black text-[#6320ee] uppercase bg-[#6320ee]/10 px-2 py-0.5 rounded-full">Today</span>
                    </div>

                    <div class="space-y-4 relative z-10">
                        <!-- Recent Prescription Item -->
                        @php
                            $recent = [
                                [
                                    'name' => 'John Doe',
                                    'time' => '10:45 AM',
                                    'med' => 'Amoxicillin 500mg',
                                    'freq' => 'BID for 7 Days',
                                    'avatar' => 'https://ui-avatars.com/api/?name=John+Doe&background=f1f5f9&color=64748b'
                                ],
                                [
                                    'name' => 'Jane Smith',
                                    'time' => '09:30 AM',
                                    'med' => 'Metformin 1000mg',
                                    'freq' => 'QD for 30 Days',
                                    'avatar' => 'https://ui-avatars.com/api/?name=Jane+Smith&background=f1f5f9&color=64748b'
                                ],
                                [
                                    'name' => 'Robert Johnson',
                                    'time' => 'Yesterday',
                                    'med' => 'Lisinopril 10mg',
                                    'freq' => 'QD for 60 Days',
                                    'avatar' => 'https://ui-avatars.com/api/?name=Robert+Johnson&background=f1f5f9&color=64748b'
                                ]
                            ];
                        @endphp

                        @foreach($recent as $item)
                        <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100 hover:border-[#6320ee]/20 transition-all group cursor-pointer">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full border border-slate-200 overflow-hidden shadow-sm">
                                        <img src="{{ $item['avatar'] }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800 leading-tight">{{ $item['name'] }}</p>
                                        <p class="text-[10px] text-slate-400 font-medium">{{ $item['time'] }}</p>
                                    </div>
                                </div>
                                <button class="p-1.5 bg-white border border-slate-100 rounded-lg text-[9px] font-black text-[#6320ee] hover:bg-[#6320ee] hover:text-white transition-all flex items-center gap-1 uppercase tracking-tighter shadow-sm">
                                    <span class="material-symbols-outlined text-xs">picture_as_pdf</span>
                                    PDF
                                </button>
                            </div>
                            <div class="px-1">
                                <p class="text-[11px] font-bold text-slate-600 leading-relaxed">{{ $item['med'] }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tight mt-0.5">{{ $item['freq'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <button class="w-full mt-8 py-3.5 border-t border-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] hover:text-[#6320ee] transition-all">View All History</button>
                    
                    <!-- Decoration -->
                    <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-[#6320ee]/5 rounded-full blur-3xl"></div>
                </div>

                <!-- Prescription Insight (Micro) -->
                <div class="p-6 bg-slate-900 rounded-3xl shadow-xl relative overflow-hidden group">
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-extrabold text-slate-500 uppercase tracking-widest mb-1">Weekly Volume</p>
                            <h4 class="text-xl font-black text-white">+12.4%</h4>
                            <p class="text-[9px] text-slate-400 font-medium mt-1">vs. last week</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center transition-transform group-hover:scale-110">
                            <span class="material-symbols-outlined text-xl text-[#6320ee]">analytics</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
