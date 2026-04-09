<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-end mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Billing Management</h1>
                <p class="text-slate-500 font-medium tracking-tight">Track clinic finances and manage patient invoices.</p>
            </div>
            <button class="bg-[#6320ee] text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-2 shadow-lg shadow-[#6320ee]/25 transition-all hover:brightness-110 active:scale-95">
                <span class="material-symbols-outlined text-2xl">add_card</span>
                Create Invoice
            </button>
        </div>

        <!-- Financial Stats Cards -->
        <div class="grid md:grid-cols-3 gap-8 mb-8">
            <!-- Revenue -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8 flex flex-col relative overflow-hidden group hover:border-[#6320ee]/20 transition-all cursor-pointer">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center transition-transform group-hover:scale-110">
                        <span class="material-symbols-outlined text-2xl">payments</span>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 text-[10px] font-extrabold px-2 py-1 rounded-lg border border-emerald-100 uppercase tracking-tighter transition-all group-hover:bg-emerald-500 group-hover:text-white">+12.4%</span>
                </div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1 px-1">Total Revenue</p>
                <h3 class="text-3xl font-black text-slate-800 tracking-tight">$128,450.00</h3>
                <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-emerald-50/50 rounded-full blur-2xl"></div>
            </div>

            <!-- Outstanding -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8 flex flex-col relative overflow-hidden group hover:border-amber-200/20 transition-all cursor-pointer">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center transition-transform group-hover:scale-110">
                        <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
                    </div>
                    <span class="bg-amber-50 text-amber-600 text-[10px] font-extrabold px-2 py-1 rounded-lg border border-amber-100 uppercase tracking-tighter transition-all group-hover:bg-amber-500 group-hover:text-white">+3.2%</span>
                </div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1 px-1">Outstanding Balance</p>
                <h3 class="text-3xl font-black text-slate-800 tracking-tight">$12,320.50</h3>
                <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-amber-50/50 rounded-full blur-2xl"></div>
            </div>

            <!-- Recent Payments -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8 flex flex-col relative overflow-hidden group hover:border-blue-200/20 transition-all cursor-pointer">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center transition-transform group-hover:scale-110">
                        <span class="material-symbols-outlined text-2xl">history</span>
                    </div>
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-tighter">This Week</span>
                </div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1 px-1">Recent Payments</p>
                <h3 class="text-3xl font-black text-slate-800 tracking-tight">$4,200.00</h3>
                <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-blue-50/50 rounded-full blur-2xl"></div>
            </div>
        </div>

        <!-- Recent Invoices Table -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    Recent Invoices
                </h3>
                <div class="flex items-center gap-2">
                    <button class="p-2 border border-slate-100 rounded-xl text-slate-400 hover:text-[#6320ee] transition-all shadow-sm">
                        <span class="material-symbols-outlined text-lg">filter_alt</span>
                    </button>
                    <button class="p-2 border border-slate-100 rounded-xl text-slate-400 hover:text-[#6320ee] transition-all shadow-sm">
                        <span class="material-symbols-outlined text-lg">sort</span>
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.15em] border-b border-slate-50">
                            <th class="py-5 px-8 text-left">Invoice ID</th>
                            <th class="py-5 px-6 text-left">Patient</th>
                            <th class="py-5 px-6 text-left">Date</th>
                            <th class="py-5 px-6 text-left">Amount</th>
                            <th class="py-5 px-6 text-left">Status</th>
                            <th class="py-5 px-8 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @php
                            $invoices = [
                                ['id' => '#INV-001', 'name' => 'John Doe', 'date' => 'Oct 24, 2023', 'amt' => '$250.00', 'status' => 'Paid', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                                ['id' => '#INV-002', 'name' => 'Jane Smith', 'date' => 'Oct 25, 2023', 'amt' => '$120.00', 'status' => 'Pending', 'color' => 'bg-amber-50 text-amber-600 border-amber-100'],
                                ['id' => '#INV-003', 'name' => 'Robert Brown', 'date' => 'Oct 22, 2023', 'amt' => '$450.00', 'status' => 'Overdue', 'color' => 'bg-rose-50 text-rose-600 border-rose-100'],
                                ['id' => '#INV-004', 'name' => 'Emily White', 'date' => 'Oct 26, 2023', 'amt' => '$330.00', 'status' => 'Paid', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                            ];
                        @endphp

                        @foreach($invoices as $inv)
                        <tr class="hover:bg-slate-50/50 transition-colors group cursor-pointer">
                            <td class="py-5 px-8">
                                <p class="font-bold text-slate-700 group-hover:text-[#6320ee] transition-colors tracking-tight">{{ $inv['id'] }}</p>
                            </td>
                            <td class="py-5 px-6">
                                <p class="font-bold text-slate-600 uppercase text-[10px] tracking-tight">{{ $inv['name'] }}</p>
                            </td>
                            <td class="py-5 px-6 italic text-slate-400 text-xs">
                                {{ $inv['date'] }}
                            </td>
                            <td class="py-5 px-6 font-bold text-slate-700 text-xs">
                                {{ $inv['amt'] }}
                            </td>
                            <td class="py-5 px-6">
                                <span class="px-3 py-1 rounded-lg border {{ $inv['color'] }} text-[9px] font-extrabold tracking-widest uppercase shadow-sm">
                                    {{ $inv['status'] }}
                                </span>
                            </td>
                            <td class="py-5 px-8 text-right">
                                <button class="material-symbols-outlined text-slate-300 hover:text-[#6320ee] transition-colors text-lg">more_horiz</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Widgets -->
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Payment History -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-bold text-slate-900 flex items-center gap-3">
                        <span class="material-symbols-outlined text-[#6320ee] text-xl">account_balance</span>
                        Payment History
                    </h4>
                    <button class="text-[9px] font-bold text-[#6320ee] hover:underline uppercase tracking-widest">View All</button>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl group cursor-pointer hover:bg-slate-100/50 transition-all border border-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center">
                                <span class="material-symbols-outlined text-slate-400">credit_card</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-700">Mastercard **** 4242</p>
                                <p class="text-[10px] text-slate-400 font-medium">Oct 26, 2:45 PM</p>
                            </div>
                        </div>
                        <p class="font-bold text-emerald-500 text-sm tracking-tight">+$120.00</p>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl group cursor-pointer hover:bg-slate-100/50 transition-all border border-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center">
                                <span class="material-symbols-outlined text-slate-400">account_balance</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-700">Bank Transfer #5872</p>
                                <p class="text-[10px] text-slate-400 font-medium">Oct 25, 11:20 AM</p>
                            </div>
                        </div>
                        <p class="font-bold text-emerald-500 text-sm tracking-tight">+$3,450.00</p>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl group cursor-pointer hover:bg-slate-100/50 transition-all border border-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center">
                                <span class="material-symbols-outlined text-slate-400">receipt_long</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-700">Insurance Payout - Aetna</p>
                                <p class="text-[10px] text-slate-400 font-medium">Oct 24, 09:15 AM</p>
                            </div>
                        </div>
                        <p class="font-bold text-emerald-500 text-sm tracking-tight">+$630.00</p>
                    </div>
                </div>
            </div>

            <!-- Recent Refunds & Disputes -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-bold text-slate-900 flex items-center gap-3">
                        <span class="material-symbols-outlined text-rose-500 text-xl">undo</span>
                        Recent Refunds
                    </h4>
                    <button class="text-[9px] font-bold text-slate-400 hover:text-[#6320ee] uppercase tracking-widest transition-colors">Manage</button>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-rose-50/30 rounded-2xl border border-rose-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-rose-100 flex items-center justify-center">
                                <span class="material-symbols-outlined text-rose-300">person_off</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-rose-900 leading-tight">Patient Refund: Alice Cooper</p>
                                <p class="text-[10px] text-rose-600/70 font-medium mt-0.5">Oct 23 • Consultation Cancelled</p>
                            </div>
                        </div>
                        <p class="font-bold text-rose-500 text-sm tracking-tight">-$85.00</p>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl group cursor-pointer hover:bg-slate-100/50 transition-all border border-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center">
                                <span class="material-symbols-outlined text-slate-300">account_balance_wallet</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-700">Partial Refund: Tom Hardy</p>
                                <p class="text-[10px] text-slate-400 font-medium mt-0.5">Oct 21 • Lab Discount Applied</p>
                            </div>
                        </div>
                        <p class="font-bold text-slate-700 text-sm tracking-tight">-$42.00</p>
                    </div>
                    
                    <!-- Alert: Pending Dispute -->
                    <div class="mt-4 p-4 bg-amber-50 rounded-2xl border border-amber-100 flex items-start gap-3">
                        <span class="material-symbols-outlined text-amber-500 text-lg mt-0.5">warning</span>
                        <div>
                            <p class="text-[10px] font-extrabold text-amber-800 uppercase tracking-widest leading-none mb-1">Pending Dispute</p>
                            <p class="text-[10px] text-amber-600 font-medium leading-relaxed">Invoice #INV-002 is under review by BlueCross insurance provider.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Info -->
        <div class="pt-8 flex justify-center border-t border-slate-100">
            <p class="text-[10px] font-bold text-slate-300 uppercase tracking-[0.2em]">© 2026 Clinic Management Admin Portal. All rights reserved. • Privacy Policy • Support</p>
        </div>
    </div>
</div>
