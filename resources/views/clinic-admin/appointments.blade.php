<div class="flex-1 overflow-y-auto p-8">
    <div class="max-w-[1600px] mx-auto flex flex-col gap-8">
        <!-- Title & Header -->
        <div class="flex justify-between items-center mb-10">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Appointment Management</h1>
                <p class="text-slate-500 font-medium tracking-tight">Schedule, monitor, and manage upcoming clinic visits.</p>
            </div>
        </div>
        <div class="grid xl:grid-cols-4 gap-8">
            <!-- Weekly Overview Grid -->
            <div class="xl:col-span-3 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
                    <div>
                        <h3 class="font-bold text-slate-900">Weekly Overview</h3>
                        <div class="flex gap-2 mt-2">
                            <button class="px-4 py-1.5 bg-[#6320ee] text-white text-[10px] font-black uppercase rounded-full shadow-sm">Week</button>
                            <button class="px-4 py-1.5 text-slate-400 text-[10px] font-black uppercase hover:bg-white rounded-full transition-all">Day</button>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2 border border-slate-200 rounded-lg px-3 py-1.5 shadow-sm">
                            <button class="material-symbols-outlined text-slate-400 text-xl hover:text-slate-600">chevron_left</button>
                            <span class="text-sm font-bold text-slate-700">Oct 23 - Oct 29, 2023</span>
                            <button class="material-symbols-outlined text-slate-400 text-xl hover:text-slate-600">chevron_right</button>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <div class="min-w-[800px]">
                        <!-- Calendar Header -->
                        <div class="grid grid-cols-8 border-b border-slate-100">
                            <div class="p-4 border-r border-slate-100"></div>
                            @foreach(['MON 23', 'TUE 24', 'WED 25', 'THU 26', 'FRI 27', 'SAT 28', 'SUN 29'] as $day)
                                <div class="p-4 text-center border-r border-slate-100 last:border-r-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $day }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Calendar Body -->
                        <div class="grid grid-cols-8 relative h-[450px]">
                            <!-- Time Column -->
                            <div class="border-r border-slate-100 flex flex-col">
                                @foreach(['09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '01:00 PM'] as $time)
                                    <div class="h-24 p-2 text-right">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $time }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Day Columns -->
                            @for($i = 0; $i < 7; $i++)
                                <div class="border-r border-slate-100 last:border-r-0 relative group hover:bg-slate-50/30 transition-colors">
                                    <!-- Placeholder Appointment Blocks (Matching the image) -->
                                    @if($i == 1) <!-- Tuesday -->
                                        <div class="absolute top-20 left-1 right-1 bg-blue-50 border-l-4 border-blue-500 p-2 rounded shadow-sm z-10 cursor-pointer hover:scale-[1.02] transition-transform">
                                            <p class="text-[10px] font-bold text-blue-700 leading-tight">John Doe</p>
                                            <p class="text-[9px] text-blue-500 font-medium">Checkup</p>
                                        </div>
                                    @elseif($i == 2) <!-- Wednesday -->
                                        <div class="absolute top-10 left-1 right-1 bg-emerald-50 border-l-4 border-emerald-500 p-2 rounded shadow-sm z-10 cursor-pointer hover:scale-[1.02] transition-transform">
                                            <p class="text-[10px] font-bold text-emerald-700 leading-tight">A. Smith</p>
                                            <p class="text-[9px] text-emerald-500 font-medium">Consultation</p>
                                        </div>
                                        <div class="absolute top-44 left-1 right-1 bg-amber-50 border-l-4 border-amber-500 p-2 rounded shadow-sm z-10 cursor-pointer hover:scale-[1.02] transition-transform">
                                            <p class="text-[10px] font-bold text-amber-700 leading-tight">Robert P.</p>
                                            <p class="text-[9px] text-amber-500 font-medium">X-Ray</p>
                                        </div>
                                    @elseif($i == 4) <!-- Friday -->
                                        <div class="absolute top-24 left-1 right-1 bg-indigo-50 border-l-4 border-indigo-500 p-2 rounded shadow-sm z-10 cursor-pointer hover:scale-[1.02] transition-transform">
                                            <p class="text-[10px] font-bold text-indigo-700 leading-tight">Marie L.</p>
                                            <p class="text-[9px] text-indigo-500 font-medium">Follow-up</p>
                                        </div>
                                    @endif
                                    
                                    <!-- Grid Lines -->
                                    <div class="absolute inset-0 flex flex-col">
                                        @for($j = 0; $j < 5; $j++)
                                            <div class="h-24 border-b border-slate-50 last:border-b-0"></div>
                                        @endfor
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <!-- New Appointment Form -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 flex flex-col h-fit">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-[#6320ee]/20 p-2 rounded-lg">
                        <span class="material-symbols-outlined text-[#6320ee] text-xl">add_circle</span>
                    </div>
                    <h3 class="font-bold text-slate-900">New Appointment</h3>
                </div>

                <form class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 px-1">Patient Name</label>
                        <input class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#6320ee]/50 transition-all" placeholder="Search patients..." type="text"/>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 px-1">Select Doctor</label>
                        <select class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#6320ee]/50 transition-all appearance-none">
                            <option>Dr. Michael Chen</option>
                            <option>Dr. Sarah Williams</option>
                            <option>Dr. James Wilson</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 px-1">Date</label>
                            <input class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-xs focus:ring-2 focus:ring-[#6320ee]/50 transition-all" type="date"/>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 px-1">Time</label>
                            <input class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-xs focus:ring-2 focus:ring-[#6320ee]/50 transition-all" type="time"/>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 px-1">Notes</label>
                        <textarea class="w-full bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#6320ee]/50 transition-all min-h-[100px]" placeholder="Symptoms or special requirements..."></textarea>
                    </div>

                    <button class="w-full bg-[#6320ee] text-white py-4 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-[#6320ee]/25 hover:brightness-110 transition-all active:scale-95" type="submit">
                        Schedule Appointment
                    </button>
                </form>
            </div>
        </div>

        <!-- Appointment Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-8 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
                <div class="flex items-center gap-6">
                    <h3 class="font-bold text-slate-900">Appointment List</h3>
                    <div class="flex gap-2">
                        <select class="bg-white border border-slate-200 rounded-full text-[10px] font-bold py-1 px-3 text-slate-500 uppercase tracking-wider">
                            <option>All Doctors</option>
                        </select>
                        <select class="bg-white border border-slate-200 rounded-full text-[10px] font-bold py-1 px-3 text-slate-500 uppercase tracking-wider">
                            <option>All Statuses</option>
                        </select>
                    </div>
                </div>
                <button class="flex items-center gap-2 text-[10px] font-bold text-slate-500 hover:text-slate-900 border border-slate-200 px-3 py-1.5 rounded-lg bg-white shadow-sm transition-all uppercase whitespace-nowrap">
                    <span class="material-symbols-outlined text-base">file_download</span>
                    Export Data
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.1em] border-b border-slate-50">
                            <th class="p-5 text-left pl-8">Patient</th>
                            <th class="p-5 text-left">Doctor</th>
                            <th class="p-5 text-left">Date & Time</th>
                            <th class="p-5 text-left">Type</th>
                            <th class="p-5 text-left">Status</th>
                            <th class="p-5 text-right pr-8">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @php
                            $appointments = [
                                ['name' => 'John Doe', 'doctor' => 'Dr. Michael Chen', 'date' => 'Oct 24, 2023', 'time' => '10:00 AM', 'type' => 'Initial Consultation', 'status' => 'Confirmed', 'color' => 'blue'],
                                ['name' => 'Robert P.', 'doctor' => 'Dr. Sarah Williams', 'date' => 'Oct 25, 2023', 'time' => '09:00 AM', 'type' => 'X-Ray Analysis', 'status' => 'Pending', 'color' => 'amber'],
                                ['name' => 'Marie L.', 'doctor' => 'Dr. James Wilson', 'date' => 'Oct 22, 2023', 'time' => '11:15 AM', 'type' => 'Routine Follow-up', 'status' => 'Completed', 'color' => 'emerald'],
                                ['name' => 'Alice Cooper', 'doctor' => 'Dr. Michael Chen', 'date' => 'Oct 23, 2023', 'time' => '02:45 PM', 'type' => 'General Checkup', 'status' => 'Cancelled', 'color' => 'rose'],
                                ['name' => 'Sam Smith', 'doctor' => 'Dr. Sarah Williams', 'date' => 'Oct 21, 2023', 'time' => '11:15 AM', 'type' => 'Dermatology Consultation', 'status' => 'No-Show', 'color' => 'slate'],
                            ];
                        @endphp
                        @foreach($appointments as $app)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="p-5 pl-8">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-full bg-slate-100 border border-slate-200 overflow-hidden">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($app['name']) }}&background=f1f5f9&color=64748b" class="w-full h-full object-cover">
                                        </div>
                                        <span class="font-bold text-slate-900 font-display">{{ $app['name'] }}</span>
                                    </div>
                                </td>
                                <td class="p-5 text-slate-600 font-medium">
                                    <span class="text-[#6320ee] font-bold">{{ $app['doctor'] }}</span>
                                </td>
                                <td class="p-5">
                                    <p class="font-bold text-slate-900 text-xs">{{ $app['date'] }}</p>
                                    <p class="text-[10px] text-slate-500 font-medium mt-0.5">{{ $app['time'] }}</p>
                                </td>
                                <td class="p-5 text-slate-500 font-medium text-xs">{{ $app['type'] }}</td>
                                <td class="p-5">
                                    @php
                                        $statusClass = match($app['status']) {
                                            'Confirmed' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'Pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'Completed' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            'Cancelled' => 'bg-rose-50 text-rose-600 border-rose-100',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <span class="text-[10px] font-bold px-3 py-1 rounded-full border {{ $statusClass }} uppercase tracking-wider">
                                        {{ $app['status'] }}
                                    </span>
                                </td>
                                <td class="p-5 text-right pr-8">
                                    <button class="material-symbols-outlined text-slate-400 hover:text-slate-600 transition-colors">more_vert</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
