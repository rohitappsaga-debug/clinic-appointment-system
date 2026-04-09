<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Title & Action -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Staff Management</h1>
                <p class="text-slate-500 font-medium mt-1">Manage clinic personnel, assign roles, and control access permissions.</p>
            </div>
            <button class="bg-[#6320ee] hover:bg-[#6320ee]/90 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 shadow-lg shadow-[#6320ee]/25 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <span class="material-symbols-outlined text-xl">add</span>
                Add Staff
            </button>
        </div>

        <!-- Role Filters -->
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <button class="px-5 py-2.5 bg-[#6320ee] text-white text-xs font-bold rounded-xl shadow-lg shadow-[#6320ee]/20 transition-all">All Staff</button>
                <button class="px-5 py-2.5 bg-white text-slate-500 hover:text-slate-700 text-xs font-bold rounded-xl border border-slate-200 hover:border-slate-300 transition-all shadow-sm">Doctors</button>
                <button class="px-5 py-2.5 bg-white text-slate-500 hover:text-slate-700 text-xs font-bold rounded-xl border border-slate-200 hover:border-slate-300 transition-all shadow-sm">Nurses</button>
                <button class="px-5 py-2.5 bg-white text-slate-500 hover:text-slate-700 text-xs font-bold rounded-xl border border-slate-200 hover:border-slate-300 transition-all shadow-sm">Receptionists</button>
                <button class="px-5 py-2.5 bg-white text-slate-500 hover:text-slate-700 text-xs font-bold rounded-xl border border-slate-200 hover:border-slate-300 transition-all shadow-sm">Admin</button>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-2">Sort by:</span>
                <select class="bg-transparent border-none text-sm font-bold text-slate-900 focus:ring-0 cursor-pointer appearance-none pr-6">
                    <option>Joining Date</option>
                    <option>Name</option>
                    <option>Role</option>
                </select>
                <span class="material-symbols-outlined text-slate-400 text-base -ml-6">expand_more</span>
            </div>
        </div>

        <!-- Table Container -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.15em] border-b border-slate-50">
                            <th class="py-5 px-8 text-left">Name</th>
                            <th class="py-5 px-6 text-left">Role</th>
                            <th class="py-5 px-6 text-left">Contact</th>
                            <th class="py-5 px-6 text-left">Joining Date</th>
                            <th class="py-5 px-6 text-left">Status</th>
                            <th class="py-5 px-8 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @php
                            $staff = [
                                [
                                    'name' => 'Dr. Emily Chen',
                                    'title' => 'Cardiologist',
                                    'role' => 'DOCTOR',
                                    'contact' => '+1 (555) 012-3456',
                                    'email' => 'emily.chen@clinic.com',
                                    'joined' => 'Oct 12, 2022',
                                    'status' => 'Active',
                                    'avatar' => 'https://ui-avatars.com/api/?name=Emily+Chen&background=f1f5f9&color=64748b',
                                    'role_color' => 'bg-blue-50 text-blue-600 border-blue-100'
                                ],
                                [
                                    'name' => 'Marcus Thorne',
                                    'title' => 'Front Desk',
                                    'role' => 'RECEPTIONIST',
                                    'contact' => '+1 (555) 098-7654',
                                    'email' => 'm.thorne@clinic.com',
                                    'joined' => 'Jan 05, 2023',
                                    'status' => 'Active',
                                    'avatar' => 'https://ui-avatars.com/api/?name=Marcus+Thorne&background=f1f5f9&color=64748b',
                                    'role_color' => 'bg-amber-50 text-amber-600 border-amber-100'
                                ],
                                [
                                    'name' => 'Jason Miller',
                                    'title' => 'Ops Manager',
                                    'role' => 'ADMIN',
                                    'contact' => '+1 (555) 456-7890',
                                    'email' => 'j.miller@clinic.com',
                                    'joined' => 'Mar 18, 2021',
                                    'status' => 'On Leave',
                                    'avatar' => 'https://ui-avatars.com/api/?name=Jason+Miller&background=f1f5f9&color=64748b',
                                    'role_color' => 'bg-purple-50 text-purple-600 border-purple-100'
                                ],
                                [
                                    'name' => 'Sarah Jenkins',
                                    'title' => 'Head Nurse',
                                    'role' => 'STAFF',
                                    'contact' => '+1 (555) 234-5678',
                                    'email' => 's.jenkins@clinic.com',
                                    'joined' => 'Feb 22, 2023',
                                    'status' => 'Active',
                                    'avatar' => 'https://ui-avatars.com/api/?name=Sarah+Jenkins&background=f1f5f9&color=64748b',
                                    'role_color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'
                                ]
                            ];
                        @endphp

                        @foreach($staff as $member)
                        <tr class="hover:bg-slate-50/50 transition-colors group cursor-pointer">
                            <td class="py-5 px-8">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 rounded-full border border-slate-200 overflow-hidden shadow-sm">
                                        <img src="{{ $member['avatar'] }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 group-hover:text-[#6320ee] transition-colors">{{ $member['name'] }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">{{ $member['title'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 px-6">
                                <span class="px-3 py-1 rounded-lg border {{ $member['role_color'] }} text-[9px] font-extrabold tracking-widest uppercase shadow-sm">
                                    {{ $member['role'] }}
                                </span>
                            </td>
                            <td class="py-5 px-6">
                                <p class="text-xs font-bold text-slate-700 tracking-tight">{{ $member['contact'] }}</p>
                                <p class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $member['email'] }}</p>
                            </td>
                            <td class="py-5 px-6 text-slate-600 font-bold text-xs uppercase tracking-tight">
                                {{ $member['joined'] }}
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-1.5 rounded-full {{ $member['status'] == 'Active' ? 'bg-emerald-500' : 'bg-slate-300' }} ring-4 {{ $member['status'] == 'Active' ? 'ring-emerald-500/10' : 'ring-slate-500/10' }}"></div>
                                    <span class="text-xs font-bold text-slate-600">{{ $member['status'] }}</span>
                                </div>
                            </td>
                            <td class="py-5 px-8 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button class="material-symbols-outlined text-slate-400 hover:text-[#6320ee] transition-colors text-lg">edit_note</button>
                                    <button class="material-symbols-outlined text-slate-400 hover:text-rose-500 transition-colors text-lg">delete_sweep</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="bg-slate-50/50 border-t border-slate-100 px-8 py-5 flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                    Showing <span class="text-slate-900">4 of 24</span> staff members
                </p>
                <div class="flex items-center gap-3">
                    <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center hover:bg-slate-50 transition-all shadow-sm">
                        <span class="material-symbols-outlined text-lg">chevron_left</span>
                    </button>
                    <div class="flex items-center gap-1.5">
                        <button class="w-8 h-8 rounded-lg bg-[#6320ee] text-white text-[10px] font-bold flex items-center justify-center shadow-lg shadow-[#6320ee]/20">1</button>
                        <button class="w-8 h-8 rounded-lg bg-white text-slate-600 text-[10px] font-bold flex items-center justify-center border border-slate-100 hover:bg-slate-50 shadow-sm">2</button>
                        <button class="w-8 h-8 rounded-lg bg-white text-slate-600 text-[10px] font-bold flex items-center justify-center border border-slate-100 hover:bg-slate-50 shadow-sm">3</button>
                    </div>
                    <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 flex items-center justify-center hover:bg-slate-50 transition-all shadow-sm">
                        <span class="material-symbols-outlined text-lg">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
