<div class="max-w-7xl mx-auto space-y-8">
    <div class="flex flex-col gap-2">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Prescriptions</h2>
        <p class="text-slate-500">Issue new medication orders and track patient prescription history.</p>
    </div>

    <!-- SECTION: WRITE PRESCRIPTION -->
    <section class="bg-white rounded-xl border border-[#6320ee]/10 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#6320ee]/10">
            <h3 class="text-lg font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-[#6320ee]">edit_note</span>
                Write New Prescription
            </h3>
        </div>
        <div class="p-6">
            <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-slate-700">Medication Name</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">medication</span>
                            <input class="w-full pl-10 pr-4 py-3 bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-[#6320ee]" placeholder="Search drug database (e.g. Amoxicillin)..." type="text"/>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-slate-700">Dosage</label>
                            <input class="w-full px-4 py-3 bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-[#6320ee]" placeholder="e.g. 500mg" type="text"/>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-slate-700">Frequency</label>
                            <select class="w-full px-4 py-3 bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-[#6320ee]">
                                <option>Once daily (QD)</option>
                                <option>Twice daily (BID)</option>
                                <option>Three times daily (TID)</option>
                                <option>Four times daily (QID)</option>
                                <option>Every 8 hours</option>
                                <option>As needed (PRN)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-slate-700">Duration</label>
                        <input class="w-full px-4 py-3 bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-[#6320ee]" placeholder="e.g. 7 days / 1 month" type="text"/>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-slate-700">Patient Name</label>
                        <input class="w-full px-4 py-3 bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-[#6320ee]" placeholder="Search patient..." type="text"/>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-slate-700">Special Instructions</label>
                        <textarea class="w-full px-4 py-3 bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-[#6320ee] resize-none" placeholder="Notes for the pharmacist or patient..." rows="4"></textarea>
                    </div>
                    <button class="w-full py-3 bg-[#6320ee] text-white font-bold rounded-lg shadow-lg shadow-[#6320ee]/20 hover:bg-[#6320ee]/90 transition-all flex items-center justify-center gap-2" type="button">
                        <span class="material-symbols-outlined">send</span>
                        Issue Prescription
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- SECTION: PRESCRIPTION HISTORY -->
    <section class="bg-white rounded-xl border border-[#6320ee]/10 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#6320ee]/10 flex items-center justify-between">
            <h3 class="text-lg font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-[#6320ee]">history</span>
                Prescription History
            </h3>
            <div class="flex items-center gap-2">
                <button class="text-sm font-medium text-[#6320ee] px-3 py-1 rounded-lg hover:bg-[#6320ee]/5">View All</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-[#6320ee]/5">Patient Name</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-[#6320ee]/5">Date Issued</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-[#6320ee]/5">Medication List</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-[#6320ee]/5">Status</th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-[#6320ee]/5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/5">
                    <tr class="hover:bg-[#6320ee]/5 transition-colors">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee] font-bold text-xs">JS</div>
                                <span class="font-medium">Jane Smith</span>
                            </div>
                        </td>
                        <td class="p-4 text-sm text-slate-600">Oct 24, 2023</td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-1">
                                <span class="px-2 py-1 bg-[#6320ee]/10 text-[#6320ee] text-[10px] font-bold rounded uppercase">Amoxicillin 500mg</span>
                                <span class="px-2 py-1 bg-[#6320ee]/10 text-[#6320ee] text-[10px] font-bold rounded uppercase">Ibuprofen 400mg</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700">DISPENSED</span>
                        </td>
                        <td class="p-4 text-right">
                            <button class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-50 text-slate-700 rounded-lg text-xs font-bold hover:bg-[#6320ee]/10 transition-colors">
                                <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                                Download PDF
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-[#6320ee]/5 transition-colors">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee] font-bold text-xs">RJ</div>
                                <span class="font-medium">Robert Johnson</span>
                            </div>
                        </td>
                        <td class="p-4 text-sm text-slate-600">Oct 22, 2023</td>
                        <td class="p-4">
                            <span class="px-2 py-1 bg-[#6320ee]/10 text-[#6320ee] text-[10px] font-bold rounded uppercase">Lisinopril 10mg</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">PENDING</span>
                        </td>
                        <td class="p-4 text-right">
                            <button class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-50 text-slate-700 rounded-lg text-xs font-bold hover:bg-[#6320ee]/10 transition-colors">
                                <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                                Download PDF
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#6320ee]/5 flex items-center justify-between">
            <p class="text-xs text-slate-500">Showing 1-2 of 128 prescriptions</p>
            <div class="flex gap-2">
                <button class="px-3 py-1 bg-slate-50 rounded border border-[#6320ee]/10 text-xs font-bold disabled:opacity-50" disabled>Prev</button>
                <button class="px-3 py-1 bg-[#6320ee] text-white rounded text-xs font-bold">Next</button>
            </div>
        </div>
    </section>
</div>
