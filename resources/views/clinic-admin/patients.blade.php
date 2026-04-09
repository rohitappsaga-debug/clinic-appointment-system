<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Title & Action -->
        <div class="flex justify-between items-end mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Patients Database</h1>
                <p class="text-slate-500 font-medium tracking-tight">Manage and monitor clinical records for all registered patients.</p>
            </div>
            <button class="flex items-center gap-2 px-6 py-3 bg-[#6320ee] text-white rounded-2xl text-sm font-black shadow-lg shadow-[#6320ee]/20 hover:scale-[1.02] active:scale-[0.98] transition-all uppercase tracking-widest leading-none">
                <span class="material-symbols-outlined text-xl">person_add</span>
                Register Patient
            </button>
        </div>

        <!-- Filters & Search -->
        <div class="flex items-center gap-4 mb-8">
            <div class="flex-1 relative group">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#6320ee] transition-colors">search</span>
                <input class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-sm font-medium focus:ring-4 focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all shadow-sm"
                    placeholder="Search by name, ID or contact..."/>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-2">Status</span>
                    <select class="bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 min-w-[160px] cursor-pointer hover:border-slate-300 transition-colors shadow-sm appearance-none">
                        <option>All Patients</option>
                        <option>Active</option>
                        <option>Recovering</option>
                        <option>Inactive</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-2">Sort</span>
                    <select class="bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 min-w-[160px] cursor-pointer hover:border-slate-300 transition-colors shadow-sm appearance-none">
                        <option>Most Recent</option>
                        <option>Name (A-Z)</option>
                        <option>Patient ID</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.15em] border-b border-slate-100 bg-slate-50/50">
                            <th class="py-5 px-8 text-left">Patient Name</th>
                            <th class="py-5 px-6 text-left">Patient ID</th>
                            <th class="py-5 px-6 text-left">Last Visit</th>
                            <th class="py-5 px-6 text-left">Next Appointment</th>
                            <th class="py-5 px-6 text-left">Contact</th>
                            <th class="py-5 px-6 text-left">Status</th>
                            <th class="py-5 px-8 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @php
                            $patients = [
                                [
                                    'name' => 'James Wilson',
                                    'id' => '#PT-8291',
                                    'last_visit' => 'Oct 12, 2023',
                                    'next_apt' => 'Nov 05, 2023',
                                    'contact' => '+1 (555) 012-3456',
                                    'status' => 'Active',
                                    'initials' => 'JW',
                                    'color' => 'bg-emerald-100 text-emerald-600',
                                    'sub' => 'Male, 34 years'
                                ],
                                [
                                    'name' => 'Emma Davis',
                                    'id' => '#PT-7712',
                                    'last_visit' => 'Oct 28, 2023',
                                    'next_apt' => null,
                                    'contact' => '+1 (555) 987-6543',
                                    'status' => 'Recovering',
                                    'initials' => 'ED',
                                    'color' => 'bg-amber-100 text-amber-600',
                                    'sub' => 'Female, 28 years'
                                ],
                                [
                                    'name' => 'Robert Brown',
                                    'id' => '#PT-9044',
                                    'last_visit' => 'Sep 15, 2023',
                                    'next_apt' => 'Dec 12, 2023',
                                    'contact' => '+1 (555) 444-3322',
                                    'status' => 'Active',
                                    'initials' => 'RB',
                                    'color' => 'bg-blue-100 text-blue-600',
                                    'sub' => 'Male, 52 years'
                                ]
                            ];
                        @endphp

                        @foreach($patients as $patient)
                        <tr class="hover:bg-slate-50 transition-colors group cursor-pointer">
                            <td class="py-5 px-8">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 {{ $patient['color'] }} rounded-xl flex items-center justify-center font-bold text-xs ring-4 ring-white shadow-sm">
                                        {{ $patient['initials'] }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 font-display transition-colors group-hover:text-[#6320ee] text-base">{{ $patient['name'] }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">{{ $patient['sub'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 px-6">
                                <span class="font-mono text-xs font-bold text-slate-600">{{ $patient['id'] }}</span>
                            </td>
                            <td class="py-5 px-6 text-slate-600 font-medium">
                                {{ $patient['last_visit'] }}
                            </td>
                            <td class="py-5 px-6">
                                @if($patient['next_apt'])
                                    <span class="text-[#6320ee] font-bold">{{ $patient['next_apt'] }}</span>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="py-5 px-6 text-slate-600 font-medium">
                                {{ $patient['contact'] }}
                            </td>
                            <td class="py-5 px-6">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $patient['status'] == 'Active' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ $patient['status'] }}
                                </span>
                            </td>
                            <td class="py-5 px-8 text-right">
                                <button class="material-symbols-outlined text-slate-400 hover:text-slate-900 transition-colors">more_vert</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-slate-50/50 border-t border-slate-100 px-8 py-5 flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                    Showing <span class="text-slate-900">1 to 10</span> of <span class="text-slate-900">1,245</span> patients
                </p>
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1.5 text-[10px] font-bold text-slate-500 hover:text-slate-900 bg-white border border-slate-200 rounded-lg shadow-sm transition-all grayscale opacity-50 cursor-not-allowed uppercase">Previous</button>
                    <div class="flex items-center gap-1">
                        <button class="w-8 h-8 rounded-lg bg-[#6320ee] text-white text-[10px] font-bold flex items-center justify-center shadow-lg shadow-[#6320ee]/20">1</button>
                        <button class="w-8 h-8 rounded-lg bg-white text-slate-600 text-[10px] font-bold flex items-center justify-center border border-slate-100 hover:bg-slate-50 transition-all">2</button>
                        <button class="w-8 h-8 rounded-lg bg-white text-slate-600 text-[10px] font-bold flex items-center justify-center border border-slate-100 hover:bg-slate-50 transition-all">3</button>
                    </div>
                    <button class="px-3 py-1.5 text-[10px] font-bold text-slate-500 hover:text-slate-900 bg-white border border-slate-200 rounded-lg shadow-sm transition-all uppercase">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>
