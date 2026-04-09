<div class="max-w-7xl mx-auto space-y-8">
    <!-- Page Title & Stats -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black tracking-tight">Patient Records</h2>
            <p class="text-slate-500 mt-1">Manage 1,248 registered patients in your clinic database.</p>
        </div>
        <div class="flex gap-3">
            <button class="bg-[#2dd4bf] text-white px-5 py-2 rounded-lg text-sm font-bold flex items-center gap-2 hover:opacity-90 transition-all shadow-lg shadow-[#2dd4bf]/20 mr-2">
                <span class="material-symbols-outlined text-[20px]">person_add</span>
                New Patient
            </button>
            <div class="flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-sm font-medium ml-2">
                <span class="material-symbols-outlined text-[#6320ee]">filter_list</span>
                Gender: All
                <span class="material-symbols-outlined text-slate-400">expand_more</span>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-sm font-medium">
                <span class="material-symbols-outlined text-[#6320ee]">calendar_month</span>
                Age: 18-35
                <span class="material-symbols-outlined text-slate-400">expand_more</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Main Patient Table Section -->
        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold">Recent Patients</h3>
                    <button class="text-[#6320ee] text-sm font-bold hover:underline">View All</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50">
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Patient Name</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Patient ID</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Last Visit</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Diagnosis</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <!-- Sarah Jenkins -->
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200  overflow-hidden">
                                            <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQXfez8ZR99WRs9yBbYYOiyY7nbgnR1WD_HqMr-dhOGIe-wfLOLi8UCP25_QuEVpg76cPP8eCt9HuG0V4dDMeVisA9ISy0Fp-5qPX5_znZt8FpR5o9MRcnPnH8Z6oIXejG2a7KhmfWBePcBErgnpA6kA4lwb4jzYN1OG6tPVEVQvGB92YYJYkEkZPYQpj0tQBaa37YeFk0PoA5m5VA9abBiVQI6xa_Inp2zKqTSOsXK1HPkJsHe-JCBBGQecUHdLQ3Wf7xK25HvQ"/>
                                        </div>
                                        <span class="font-semibold">Sarah Jenkins</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-500">#PT-8291</td>
                                <td class="px-6 py-4 text-sm text-slate-600">Oct 12, 2023</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium">Hypertension</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="View History">
                                            <span class="material-symbols-outlined">history</span>
                                        </button>
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="Edit Record">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Michael Chen -->
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200  overflow-hidden">
                                            <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBCoAXpsoRp9Q0m2NgB31Oc8p_HGGeduAqC_9HiUOKzI6zG-DGa7RwISKBpUuYpDfzF-a4aAkDSAEOKPalvksq1G6L9jtuXBPgirfKl8xnF0DOqD7DIgdut6XiG1df9yHSWqetMFpHVt5GlQCPKEZiqUoR8G8Tcm2sx7S0QXVyyBWa4heaofQui8WONm2v8SjkoVuhPZuTEwyngI1lk4xhLxB8Hl_e89QuS2m13_TmF-a6oKrAj3MhYsI6FeWknAxc5BUxsWG-yRQ"/>
                                        </div>
                                        <span class="font-semibold">Michael Chen</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-500">#PT-7442</td>
                                <td class="px-6 py-4 text-sm text-slate-600">Oct 10, 2023</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">Regular Checkup</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="View History">
                                            <span class="material-symbols-outlined">history</span>
                                        </button>
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="Edit Record">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Robert Wilson -->
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200  overflow-hidden">
                                            <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfKU313NhIhe-IDYIC1JTfcSK6QpUF86Ol8GVLBb_I0OwfAqqb3NrZUfFNrSs3dqqUhdH4h7h92OYccech4_ds3JqSHRhUrc-j7Leb-7uU6dMT3brrdVkYKbwcLXUwWqLyr2aaVzaKT3Tj_VwbUW2T44mjmkKJwHrdmhtD6gMxNrM9YdGmqFEyESvo27qJ0f6VWMGs5dLqEIL0Vx423hqmAPbjPtjtnYsi1EKp7J55SShBh_qExgub6vYk2B5E903ZIZUijNrV2A"/>
                                        </div>
                                        <span class="font-semibold">Robert Wilson</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-500">#PT-1029</td>
                                <td class="px-6 py-4 text-sm text-slate-600">Oct 08, 2023</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded text-xs font-medium">Diabetes Type 2</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="View History">
                                            <span class="material-symbols-outlined">history</span>
                                        </button>
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="Edit Record">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Emily Davis -->
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200  overflow-hidden">
                                            <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBcSMJ1mFeF4Fh5tfqd_9bOXxY-O7EvJ3MYXs7I_facThMTfPlIi04F8eN6z83K252bWQAt4zvWLbueI9cUutr3QJsPxXYJnIpDCNEf22WUQGOnxCcqqUb8SFbtUtCLeSXECt7q2mI8wndA7OKf3VSac07c8UMhOSz_C9Ak6vH5aZ19bCDeS5yHCxTIPBw8MMFrrNE8NIw6GCWukT65qPxRVEQjH9AJQDiLGepTiniUxk7tpV-QFftQsv472LMZWt3XJKMcQlKQg"/>
                                        </div>
                                        <span class="font-semibold">Emily Davis</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-500">#PT-5561</td>
                                <td class="px-6 py-4 text-sm text-slate-600">Sep 28, 2023</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs font-medium">Arthritis</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="View History">
                                            <span class="material-symbols-outlined">history</span>
                                        </button>
                                        <button class="p-1 text-slate-400 hover:text-[#6320ee] transition-colors" title="Edit Record">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-slate-50 flex items-center justify-between">
                    <p class="text-sm text-slate-500">Showing 4 of 1,248 patients</p>
                    <div class="flex gap-2">
                        <button class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-sm disabled:opacity-50" disabled="">Previous</button>
                        <button class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-sm">Next</button>
                    </div>
                </div>
            </div>
            
            <!-- Patient Medical History Section -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#6320ee]">history</span>
                        Recent Visit Timeline
                    </h3>
                    <div class="text-xs text-slate-500 uppercase font-bold tracking-wider">Historical Overview</div>
                </div>
                <div class="relative space-y-6 before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-[2px] before:bg-slate-100">
                    <div class="relative pl-10">
                        <div class="absolute left-0 top-1.5 w-[24px] h-[24px] bg-[#6320ee] rounded-full border-4 border-white"></div>
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-1">
                            <h4 class="font-bold">Annual General Checkup</h4>
                            <span class="text-xs font-bold text-[#6320ee] px-2 py-0.5 bg-[#6320ee]/10 rounded">OCT 12, 2023</span>
                        </div>
                        <p class="text-sm text-slate-600 mb-2">Patient: Sarah Jenkins. Dr. Richardson conducted a full metabolic panel and reviewed stress levels. Prescribed Vitamin D supplements.</p>
                        <div class="flex gap-4">
                            <span class="flex items-center gap-1 text-xs text-slate-500"><span class="material-symbols-outlined text-[14px]">attachment</span> Laboratory Results.pdf</span>
                            <span class="flex items-center gap-1 text-xs text-slate-500"><span class="material-symbols-outlined text-[14px]">prescriptions</span> Prescription_RX92.pdf</span>
                        </div>
                    </div>
                    <div class="relative pl-10">
                        <div class="absolute left-0 top-1.5 w-[24px] h-[24px] bg-slate-300  rounded-full border-4 border-white"></div>
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-1">
                            <h4 class="font-bold">Dermatology Consultation</h4>
                            <span class="text-xs font-bold text-slate-500 px-2 py-0.5 bg-slate-100 rounded">SEP 20, 2023</span>
                        </div>
                        <p class="text-sm text-slate-600">Patient: Michael Chen. Consultation for skin rash on forearm. Referred to Specialist Dr. Aris.</p>
                    </div>
                    <div class="relative pl-10">
                        <div class="absolute left-0 top-1.5 w-[24px] h-[24px] bg-slate-300  rounded-full border-4 border-white"></div>
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-1">
                            <h4 class="font-bold">Follow-up: Diabetes Management</h4>
                            <span class="text-xs font-bold text-slate-500 px-2 py-0.5 bg-slate-100 rounded">AUG 15, 2023</span>
                        </div>
                        <p class="text-sm text-slate-600">Patient: Robert Wilson. Glucose monitoring update. Adjustments made to insulin dosage.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Uploaded Reports Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#6320ee]">folder_open</span>
                        Recent Reports
                    </h3>
                    <button class="p-1 hover:bg-slate-100 rounded transition-colors">
                        <span class="material-symbols-outlined text-slate-400">upload_file</span>
                    </button>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-slate-100 hover:border-[#6320ee]/30 hover:bg-[#6320ee]/5 transition-all group cursor-pointer">
                        <div class="w-10 h-10 rounded bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">description</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">Blood_Analysis_PT829.pdf</p>
                            <p class="text-xs text-slate-500">2.4 MB • Today, 10:45 AM</p>
                        </div>
                        <button class="text-slate-400 group-hover:text-[#6320ee] transition-colors">
                            <span class="material-symbols-outlined">download</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-slate-100 hover:border-[#6320ee]/30 hover:bg-[#6320ee]/5 transition-all group cursor-pointer">
                        <div class="w-10 h-10 rounded bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">image</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">Chest_XRay_Sarah_J.jpg</p>
                            <p class="text-xs text-slate-500">12.1 MB • Oct 11, 2023</p>
                        </div>
                        <button class="text-slate-400 group-hover:text-[#6320ee] transition-colors">
                            <span class="material-symbols-outlined">download</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-slate-100 hover:border-[#6320ee]/30 hover:bg-[#6320ee]/5 transition-all group cursor-pointer">
                        <div class="w-10 h-10 rounded bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">analytics</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">MRI_Brain_Scan.zip</p>
                            <p class="text-xs text-slate-500">45.8 MB • Oct 05, 2023</p>
                        </div>
                        <button class="text-slate-400 group-hover:text-[#6320ee] transition-colors">
                            <span class="material-symbols-outlined">download</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-slate-100  hover:border-[#6320ee]/30 hover:bg-[#6320ee]/5 transition-all group cursor-pointer">
                        <div class="w-10 h-10 rounded bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">lab_profile</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">Cardiology_Report_Q4.pdf</p>
                            <p class="text-xs text-slate-500">1.8 MB • Sep 22, 2023</p>
                        </div>
                        <button class="text-slate-400 group-hover:text-primary transition-colors">
                            <span class="material-symbols-outlined">download</span>
                        </button>
                    </div>
                </div>
                <button class="w-full mt-6 py-2 border border-slate-200 rounded-lg text-sm font-bold hover:bg-slate-50 transition-colors">
                    View Repository
                </button>
            </div>
            
            <!-- Security Summary Card -->
            <div class="bg-primary rounded-xl p-6 text-white overflow-hidden relative shadow-lg shadow-[#6320ee]/20">
                <div class="relative z-10">
                    <h3 class="font-bold text-lg mb-2">Patient Records Security</h3>
                    <p class="text-primary/30 text-[10px] font-bold uppercase tracking-widest mb-4">HIPAA COMPLIANT</p>
                    <p class="text-sm text-white/80 leading-relaxed mb-6">All records are encrypted end-to-end. Your access is logged and monitored for compliance.</p>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">verified_user</span>
                        <span class="text-xs font-medium">Standard Security Active</span>
                    </div>
                </div>
                <div class="absolute -right-8 -bottom-8 opacity-10">
                    <span class="material-symbols-outlined text-[120px]">security</span>
                </div>
            </div>
        </div>
    </div>
</div>
