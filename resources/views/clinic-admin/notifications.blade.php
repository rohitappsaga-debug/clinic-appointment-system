<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#6320ee]/10 text-[#6320ee] flex items-center justify-center shadow-lg shadow-[#6320ee]/10">
                    <span class="material-symbols-outlined text-3xl">campaign</span>
                </div>
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Communication Control</h1>
                    <p class="text-slate-500 font-medium tracking-tight">Configure automated messages across all channels.</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative w-80 group">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#6320ee] transition-colors">search</span>
                    <input class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-4 py-3.5 text-sm font-medium focus:ring-4 focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all shadow-sm"
                        placeholder="Search templates..." />
                </div>
                <button class="p-3.5 bg-white border border-slate-200 rounded-2xl text-slate-500 hover:text-[#6320ee] transition-all shadow-sm hover:shadow-md">
                    <span class="material-symbols-outlined">settings_suggest</span>
                </button>
            </div>
        </div>

        <!-- Tabbed Navigation -->
        <div class="flex gap-8 border-b border-slate-200 mb-8 px-2">
            <button class="pb-4 text-[10px] font-black text-[#6320ee] border-b-2 border-[#6320ee] uppercase tracking-[0.2em] flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">sticky_note_2</span>
                Templates
            </button>
            <button class="pb-4 text-[10px] font-extrabold text-slate-400 hover:text-slate-600 uppercase tracking-[0.2em] flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-sm">bolt</span>
                Triggers
            </button>
            <button class="pb-4 text-[10px] font-extrabold text-slate-400 hover:text-slate-600 uppercase tracking-[0.2em] flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-sm">analytics</span>
                Delivery Logs
            </button>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            <!-- Left: Templates and Triggers -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Message Templates -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-900 tracking-tight flex items-center gap-2">
                            Message Templates
                        </h3>
                        <button class="bg-[#6320ee] hover:brightness-110 text-white px-6 py-3 rounded-2xl font-black text-sm transition-all shadow-lg shadow-[#6320ee]/20 flex items-center gap-2 uppercase tracking-widest leading-none">
                            <span class="material-symbols-outlined text-xl">add_alert</span>
                            New Notification
                        </button>
                    </div>
                    <div class="p-8 grid md:grid-cols-3 gap-6">
                        <!-- SMS -->
                        <div class="bg-slate-50/50 rounded-2xl border border-slate-100 p-6 space-y-4 hover:border-[#6320ee]/30 transition-all group cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 text-[#6320ee] flex items-center justify-center shadow-sm">
                                    <span class="material-symbols-outlined text-xl">sms</span>
                                </div>
                                <span class="text-xs font-black text-slate-700 uppercase tracking-tight">SMS</span>
                            </div>
                            <p class="text-[10px] text-slate-500 font-medium leading-relaxed italic">
                                "Hello @{{name}}, your appointment at Health Plus is confirmed for @{{date}} at @{{time}}."
                            </p>
                            <div class="pt-2 flex justify-between items-center">
                                <span class="text-[8px] font-black text-slate-300 uppercase tracking-widest">3 Templates</span>
                                <span class="text-[9px] font-black text-[#6320ee] opacity-0 group-hover:opacity-100 transition-opacity">Manage</span>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="bg-slate-50/50 rounded-2xl border border-slate-100 p-6 space-y-4 hover:border-blue-300 transition-all group cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 text-blue-500 flex items-center justify-center shadow-sm">
                                    <span class="material-symbols-outlined text-xl">alternate_email</span>
                                </div>
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-tight">Email</span>
                            </div>
                            <p class="text-[10px] text-slate-500 font-medium leading-relaxed italic">
                                "Dear @{{name}}, please find your medical report attached..."
                            </p>
                            <div class="pt-2 flex justify-between items-center">
                                <span class="text-[8px] font-bold text-slate-300 uppercase tracking-widest">8 Templates</span>
                                <span class="text-[9px] font-bold text-blue-500 opacity-0 group-hover:opacity-100 transition-opacity">Manage</span>
                            </div>
                        </div>

                        <!-- WhatsApp -->
                        <div class="bg-slate-50/50 rounded-2xl border border-slate-100 p-6 space-y-4 hover:border-emerald-300 transition-all group cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 text-emerald-500 flex items-center justify-center shadow-sm">
                                    <span class="material-symbols-outlined text-xl">forum</span>
                                </div>
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-tight">WhatsApp</span>
                            </div>
                            <p class="text-[10px] text-slate-500 font-medium leading-relaxed italic">
                                "Hi @{{name}}! 📱 Just a reminder about your session tomorrow..."
                            </p>
                            <div class="pt-2 flex justify-between items-center">
                                <span class="text-[8px] font-bold text-slate-300 uppercase tracking-widest">5 Templates</span>
                                <span class="text-[9px] font-bold text-emerald-500 opacity-0 group-hover:opacity-100 transition-opacity">Manage</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Automation Triggers -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 tracking-tight">Automation Triggers</h3>
                        <span class="material-symbols-outlined text-slate-300 text-lg cursor-help" title="Configure automatic events">info</span>
                    </div>
                    <div class="p-8 space-y-4">
                        <!-- Trigger Item -->
                        <div class="flex items-center justify-between p-6 bg-slate-50/30 rounded-3xl border border-slate-50 transition-all hover:bg-white hover:shadow-lg hover:shadow-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-xl">check_circle</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Appointment Confirmed</p>
                                    <p class="text-[10px] text-slate-400 font-medium">Sent immediately after booking</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="flex -space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-500 border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">E</div>
                                    <div class="w-6 h-6 rounded-full bg-emerald-500 border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">W</div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#6320ee]"></div>
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-6 bg-slate-50/30 rounded-3xl border border-slate-50 transition-all hover:bg-white hover:shadow-lg hover:shadow-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-xl">notifications_active</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">24h Reminder</p>
                                    <p class="text-[10px] text-slate-400 font-medium">Sent 24 hours before appointment</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="flex -space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-[#6320ee] border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">S</div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#6320ee]"></div>
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-6 bg-slate-50/30 rounded-3xl border border-slate-50 transition-all hover:bg-white hover:shadow-lg hover:shadow-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-xl">rate_review</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Post-Visit Follow-up</p>
                                    <p class="text-[10px] text-slate-400 font-medium">Sent 2 hours after checkout</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="flex -space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-500 border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">E</div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#6320ee]"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Logs and Stats -->
            <div class="lg:col-span-4 space-y-8">
                <!-- Recent Logs -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8">
                    <div class="flex justify-between items-center mb-8">
                        <h4 class="font-bold text-slate-900 tracking-tight">Recent Logs</h4>
                        <button class="text-[9px] font-black text-[#6320ee] hover:underline uppercase tracking-widest">View All</button>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center mt-1">
                                <span class="material-symbols-outlined text-lg">sms</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <p class="text-xs font-bold text-slate-800">SMS Sent</p>
                                    <span class="text-[8px] text-slate-400 font-medium tracking-tight">2m ago</span>
                                </div>
                                <p class="text-[9px] text-slate-400 mt-0.5">Recipient: John Connor (+1 234 567 890)</p>
                                <span class="text-[8px] font-bold text-emerald-500 uppercase tracking-widest mt-1 inline-block">Delivered</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center mt-1">
                                <span class="material-symbols-outlined text-lg">alternate_email</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <p class="text-xs font-bold text-slate-800">Email Sent</p>
                                    <span class="text-[8px] text-slate-400 font-medium tracking-tight">15m ago</span>
                                </div>
                                <p class="text-[9px] text-slate-400 mt-0.5">Recipient: Sarah Connor (sara@example.com)</p>
                                <span class="text-[8px] font-bold text-blue-500 uppercase tracking-widest mt-1 inline-block">Opened</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center mt-1">
                                <span class="material-symbols-outlined text-lg">forum</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <p class="text-xs font-bold text-slate-800">WhatsApp Sent</p>
                                    <span class="text-[8px] text-slate-400 font-medium tracking-tight">45m ago</span>
                                </div>
                                <p class="text-[9px] text-slate-400 mt-0.5">Recipient: Michael Kyle (+1 987 654 321)</p>
                                <span class="text-[8px] font-bold text-amber-500 uppercase tracking-widest mt-1 inline-block">Pending</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center mt-1">
                                <span class="material-symbols-outlined text-lg">sms</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <p class="text-xs font-bold text-slate-800">SMS Failed</p>
                                    <span class="text-[8px] text-slate-400 font-medium tracking-tight">1h ago</span>
                                </div>
                                <p class="text-[9px] text-slate-400 mt-0.5">Recipient: Peter Parker (+1 555 233 445)</p>
                                <span class="text-[8px] font-bold text-rose-500 uppercase tracking-widest mt-1 inline-block">Invalid Number</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Stats Mini Widget -->
                <div class="bg-slate-50 border border-slate-100 rounded-3xl p-6">
                    <p class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest mb-4">Delivery Stats (24h)</p>
                    <div class="flex items-end gap-1.5 h-16">
                        <div class="w-full bg-[#6320ee]/20 rounded-md" style="height: 40%"></div>
                        <div class="w-full bg-[#6320ee]/30 rounded-md" style="height: 60%"></div>
                        <div class="w-full bg-[#6320ee]/20 rounded-md" style="height: 30%"></div>
                        <div class="w-full bg-[#6320ee]/50 rounded-md" style="height: 80%"></div>
                        <div class="w-full bg-[#6320ee] rounded-md" style="height: 100%"></div>
                        <div class="w-full bg-[#6320ee]/70 rounded-md" style="height: 85%"></div>
                        <div class="w-full bg-[#6320ee]/40 rounded-md" style="height: 50%"></div>
                    </div>
                    <div class="flex justify-between mt-2">
                        <span class="text-[7px] font-bold text-slate-300 uppercase">08:00 AM</span>
                        <span class="text-[7px] font-bold text-slate-300 uppercase">Now</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
