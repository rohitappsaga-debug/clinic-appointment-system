<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Title & Action -->
        <div class="flex justify-between items-end mb-10">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Doctors Directory</h1>
                <p class="text-slate-500 font-medium tracking-tight">Manage clinic staff, specialties, and duty schedules.</p>
            </div>
            <button class="bg-[#6320ee] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-2 shadow-lg shadow-[#6320ee]/25 transition-all hover:brightness-110 active:scale-95">
                <span class="material-symbols-outlined text-2xl">person_add</span>
                Add New Doctor
            </button>
        </div>

        <!-- Filters & Tabs -->
        <div class="flex items-center gap-8 mb-8 border-b border-slate-100">
            <button class="px-1 py-5 text-xs font-black uppercase tracking-widest text-[#6320ee] border-b-2 border-[#6320ee] -mb-px flex items-center gap-2 transition-all">
                All Staff <span class="bg-[#6320ee]/10 px-2 py-0.5 rounded-full text-[9px]">24</span>
            </button>
            <button class="px-1 py-5 text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 border-b-2 border-transparent -mb-px flex items-center gap-2 transition-all">
                On Duty <span class="bg-slate-100 px-2 py-0.5 rounded-full text-[9px] text-slate-500">12</span>
            </button>
            <button class="px-1 py-5 text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 border-b-2 border-transparent -mb-px flex items-center gap-2 transition-all">
                Emergency <span class="bg-slate-100 px-2 py-0.5 rounded-full text-[9px] text-slate-500">4</span>
            </button>
            <button class="px-1 py-5 text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 border-b-2 border-transparent -mb-px flex items-center gap-2 transition-all">
                On Leave <span class="bg-slate-100 px-2 py-0.5 rounded-full text-[9px] text-slate-500">8</span>
            </button>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            <!-- Doctor List -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Doctor Cards Grid -->
                <div class="grid md:grid-cols-2 gap-6">
                    @php
                        $doctors = [
                            [
                                'name' => 'Dr. Sarah Smith',
                                'specialty' => 'CARDIOLOGIST',
                                'shift' => '08:00 - 16:00',
                                'status' => 'On Duty',
                                'avatar' => 'https://ui-avatars.com/api/?name=Sarah+Smith&background=0fbda6&color=fff',
                                'color' => 'emerald'
                            ],
                            [
                                'name' => 'Dr. James Chen',
                                'specialty' => 'PEDIATRICIAN',
                                'shift' => '10:00 - 18:00',
                                'status' => 'On Duty',
                                'avatar' => 'https://ui-avatars.com/api/?name=James+Chen&background=0fbda6&color=fff',
                                'color' => 'emerald'
                            ],
                            [
                                'name' => 'Dr. Elena Rodriguez',
                                'specialty' => 'NEUROLOGIST',
                                'shift' => '09:00 - 17:00',
                                'status' => 'On Duty',
                                'avatar' => 'https://ui-avatars.com/api/?name=Elena+Rodriguez&background=0fbda6&color=fff',
                                'color' => 'emerald'
                            ],
                            [
                                'name' => 'Dr. Michael Bond',
                                'specialty' => 'SURGEON',
                                'shift' => 'On Leave (until Friday)',
                                'status' => 'Away',
                                'avatar' => 'https://ui-avatars.com/api/?name=Michael+Bond&background=f1f5f9&color=64748b',
                                'color' => 'slate'
                            ]
                        ];
                    @endphp

                    @foreach($doctors as $doc)
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-6 flex flex-col relative group hover:border-[#6320ee]/30 transition-all cursor-pointer">
                        <div class="flex justify-between items-start mb-6">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <img src="{{ $doc['avatar'] }}" class="h-14 w-14 rounded-2xl object-cover ring-4 ring-slate-50 shadow-sm transition-transform group-hover:scale-105">
                                    <div class="absolute -bottom-1 -right-1 h-4 w-4 rounded-full border-2 border-white {{ $doc['status'] == 'On Duty' ? 'bg-emerald-500' : 'bg-slate-300' }} shadow-sm"></div>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 font-display group-hover:text-[#6320ee] transition-colors text-lg">{{ $doc['name'] }}</h3>
                                    <p class="text-[10px] font-extrabold text-[#6320ee] uppercase tracking-[0.15em] mt-0.5">{{ $doc['specialty'] }}</p>
                                </div>
                            </div>
                            <button class="material-symbols-outlined text-slate-300 hover:text-slate-600 transition-colors">more_vert</button>
                        </div>

                        <div class="flex items-center gap-2 mb-6 px-1">
                            <span class="material-symbols-outlined text-base text-slate-400">schedule</span>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ $doc['shift'] }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <button class="py-2.5 px-4 rounded-xl bg-slate-50 text-[10px] font-bold text-slate-600 hover:bg-[#6320ee]/5 hover:text-[#6320ee] border border-slate-100 transition-all uppercase tracking-wider">View Profile</button>
                            <button class="py-2.5 px-4 rounded-xl bg-[#6320ee]/5 text-[10px] font-bold text-[#6320ee] hover:bg-[#6320ee] hover:text-white border border-[#6320ee]/10 transition-all uppercase tracking-wider">Edit Schedule</button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination Placeholder -->
                <div class="flex items-center justify-between pt-8 border-t border-slate-100 px-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Showing <span class="text-slate-900">4 of 24</span> doctors</p>
                    <div class="flex items-center gap-2">
                        <button class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 cursor-not-allowed">
                            <span class="material-symbols-outlined text-lg">chevron_left</span>
                        </button>
                        <button class="w-8 h-8 rounded-lg bg-[#6320ee] text-white text-[10px] font-bold flex items-center justify-center shadow-lg shadow-[#6320ee]/20">1</button>
                        <button class="w-8 h-8 rounded-lg bg-white border border-slate-100 text-[10px] font-bold text-slate-600 flex items-center justify-center hover:bg-slate-50">2</button>
                        <button class="w-8 h-8 rounded-lg bg-white border border-slate-100 text-[10px] font-bold text-slate-600 flex items-center justify-center hover:bg-slate-50">3</button>
                        <button class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-50">
                            <span class="material-symbols-outlined text-lg">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Schedule Preview -->
            <div class="lg:col-span-4 space-y-8 flex flex-col">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8 flex flex-col">
                    <div class="flex justify-between items-center mb-8">
                        <h4 class="font-bold text-slate-900">Schedule Preview</h4>
                        <div class="flex gap-2">
                            <button class="material-symbols-outlined text-slate-400 hover:text-slate-600 text-lg">chevron_left</button>
                            <button class="material-symbols-outlined text-slate-400 hover:text-slate-600 text-lg">chevron_right</button>
                        </div>
                    </div>

                    <!-- Mini Calendar -->
                    <div class="mb-8 overflow-hidden rounded-2xl border border-slate-50">
                        <div class="bg-slate-50/50 p-4 border-b border-slate-50 flex justify-between items-center">
                            <span class="text-xs font-extrabold text-slate-500 uppercase tracking-widest">October 2023</span>
                            <span class="text-[9px] font-bold text-[#6320ee] uppercase bg-white px-2 py-0.5 rounded-full border border-[#6320ee]/20">Today</span>
                        </div>
                        <div class="grid grid-cols-7 p-4 gap-y-4">
                            @foreach(['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $day)
                                <div class="text-center text-[10px] font-bold text-slate-400 pb-2">{{ $day }}</div>
                            @endforeach
                            @for($i = 25; $i <= 31; $i++)
                                <div class="text-center text-[11px] font-bold text-slate-300">{{ $i }}</div>
                            @endfor
                            @for($i = 1; $i <= 15; $i++)
                                <div class="relative flex items-center justify-center">
                                    @if($i == 9)
                                        <div class="h-9 w-9 rounded-xl bg-[#6320ee] text-white flex items-center justify-center text-[11px] font-black shadow-lg shadow-[#6320ee]/30 z-10">{{ $i }}</div>
                                    @else
                                        <div class="h-9 w-9 text-slate-600 hover:bg-slate-50 border border-transparent hover:border-slate-100 rounded-xl flex items-center justify-center text-[11px] font-bold transition-all cursor-pointer">{{ $i }}</div>
                                    @endif
                                    @if(in_array($i, [3, 7, 12]))
                                        <div class="absolute bottom-1 w-1 h-1 rounded-full bg-[#6320ee]/50"></div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Today's Shifts -->
                    <div class="space-y-4">
                        <h5 class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-4">Today's Shifts</h5>
                        <div class="space-y-3">
                            <div class="p-3 bg-emerald-50 rounded-2xl border-l-4 border-emerald-500 shadow-sm flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-bold text-emerald-800 leading-tight">Dr. Sarah Smith</p>
                                    <p class="text-[10px] text-emerald-600 font-medium">Morning Shift • 08:00 - 16:00</p>
                                </div>
                                <span class="bg-white px-2 py-0.5 rounded-full text-[9px] font-bold text-emerald-500 border border-emerald-100 uppercase tracking-tighter">On</span>
                            </div>
                            <div class="p-3 bg-amber-50 rounded-2xl border-l-4 border-amber-500 shadow-sm flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-bold text-amber-800 leading-tight">Dr. James Chen</p>
                                    <p class="text-[10px] text-amber-600 font-medium">Daily Shift • 10:00 - 18:00</p>
                                </div>
                                <span class="bg-white px-2 py-0.5 rounded-full text-[9px] font-bold text-amber-500 border border-amber-100 uppercase tracking-tighter">On</span>
                            </div>
                            <div class="p-3 bg-blue-50 rounded-2xl border-l-4 border-blue-500 shadow-sm flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-bold text-blue-800 leading-tight">Dr. Elena Rodriguez</p>
                                    <p class="text-[10px] text-blue-600 font-medium">Full Shift • 09:00 - 17:00</p>
                                </div>
                                <span class="bg-white px-2 py-0.5 rounded-full text-[9px] font-bold text-blue-500 border border-blue-100 uppercase tracking-tighter">On</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Call to Action Banner -->
                <div class="bg-[#6320ee] rounded-3xl p-8 shadow-2xl shadow-[#6320ee]/40 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
                    <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full -ml-8 -mb-8 transition-transform group-hover:scale-110"></div>
                    
                    <h4 class="text-lg font-bold text-white relative z-10 mb-2">Need a substitute?</h4>
                    <p class="text-[#6320ee]-foreground/80 text-xs font-medium relative z-10 mb-6 leading-relaxed">Request emergency staffing for unplanned leaves or high-volume periods.</p>
                    
                    <button class="w-full bg-white text-[#6320ee] py-3.5 rounded-2xl font-bold text-[10px] uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all relative z-10">Request Staff</button>
                </div>
            </div>
        </div>
    </div>
</div>
