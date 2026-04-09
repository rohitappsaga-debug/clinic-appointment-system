<div class="max-w-4xl mx-auto space-y-8">
    <!-- Title Section -->
    <div class="flex flex-col gap-1">
        <h1 class="text-3xl font-black tracking-tight text-slate-900">Profile Settings</h1>
        <p class="text-slate-500">Manage your professional information, medical credentials, and account settings.</p>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex gap-8 border-b border-slate-200 overflow-x-auto whitespace-nowrap scrollbar-hide">
        <button class="pb-4 text-sm font-bold text-[#6320ee] border-b-2 border-[#6320ee]">Personal Info</button>
        <button class="pb-4 text-sm font-medium text-slate-500 hover:text-slate-900 border-b-2 border-transparent transition-all">Qualifications</button>
        <button class="pb-4 text-sm font-medium text-slate-500 hover:text-slate-900 border-b-2 border-transparent transition-all">Consultation Fees</button>
        <button class="pb-4 text-sm font-medium text-slate-500 hover:text-slate-900 border-b-2 border-transparent transition-all">Account Settings</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Area -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Details -->
            <section class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#6320ee]">person_outline</span>
                    Professional Details
                </h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase">Full Name</label>
                            <input class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#6320ee] focus:border-[#6320ee]" type="text" value="Dr. James Smith"/>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase">Specialization</label>
                            <input class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#6320ee] focus:border-[#6320ee]" type="text" value="Medical Specialist - Cardiology"/>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase">Contact Email</label>
                            <input class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#6320ee] focus:border-[#6320ee]" type="email" value="j.smith@medicalportal.com"/>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-500 uppercase">Phone Number</label>
                            <input class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#6320ee] focus:border-[#6320ee]" type="tel" value="+1 (555) 000-1234"/>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-500 uppercase">Professional Bio</label>
                        <textarea class="w-full bg-slate-50 border-slate-200 rounded-lg text-sm focus:ring-[#6320ee] focus:border-[#6320ee]" rows="4">Dr. James Smith is a board-certified cardiologist with over 15 years of experience in managing complex cardiovascular conditions. He specializes in interventional cardiology and structural heart disease.</textarea>
                    </div>
                </div>
            </section>

            <!-- Consultation Fee -->
            <section class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#6320ee]">payments</span>
                    Billing & Fees
                </h2>
                <div class="max-w-xs space-y-1">
                    <label class="text-xs font-bold text-slate-500 uppercase">Standard Consultation Fee ($)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-medium">$</span>
                        <input class="w-full bg-slate-50 border-slate-200 rounded-lg pl-8 text-sm focus:ring-[#6320ee] focus:border-[#6320ee]" type="number" value="150"/>
                    </div>
                    <p class="text-xs text-slate-400 mt-2">This fee will be displayed to patients during appointment booking.</p>
                </div>
            </section>

            <div class="flex justify-end gap-4 pt-4">
                <button class="px-6 py-2 rounded-lg text-sm font-bold text-slate-600 hover:bg-slate-100 transition-colors">Discard Changes</button>
                <button class="px-6 py-2 rounded-lg text-sm font-bold bg-[#6320ee] text-white shadow-lg shadow-[#6320ee]/20 hover:bg-[#6320ee]/90 transition-all">Save Changes</button>
            </div>
        </div>

        <!-- Side Content -->
        <div class="space-y-6">
            <!-- Profile Picture -->
            <section class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm text-center">
                <div class="relative inline-block mx-auto mb-4">
                    <img alt="Large Avatar" class="w-32 h-32 rounded-full object-cover border-4 border-slate-50" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyUyX-DPB70WDf9Vz7gM3YLk3iiw7W0yNW8CJX42ABENIkZpESY5fme99GCFdTOcn5PP3o1cYeuX8NdYY5RzVsqmD-aDMzMjQXCuc8ucaJAVoSNsPqZntBItegFUhlyXO2bchZP2a7ZXeLndqwt5kC7MGEy-8_EV77f_gRD20IurSRMTcZYRH63W4KRGM5BQvEy5GNqegjgvvRKGZBQB4XD5CE8PZGp0jZuaDY-st7nv9VstPGN4EzNpiiPc40r4eKn8-B101Spg"/>
                    <button class="absolute bottom-1 right-1 w-10 h-10 bg-[#6320ee] text-white rounded-full flex items-center justify-center border-4 border-white">
                        <span class="material-symbols-outlined text-sm">photo_camera</span>
                    </button>
                </div>
                <h3 class="font-bold text-slate-900">Profile Picture</h3>
                <p class="text-xs text-slate-500 mt-1">PNG, JPG up to 5MB</p>
            </section>

            <!-- Qualifications -->
            <section class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold uppercase text-slate-500 tracking-wider">Qualifications</h2>
                    <button class="text-[#6320ee] text-xs font-bold hover:underline">Add New</button>
                </div>
                <ul class="space-y-4">
                    <li class="flex items-start justify-between group">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded bg-[#6320ee]/5 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[#6320ee] text-sm">school</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold">MD, Cardiology</p>
                                <p class="text-xs text-slate-500">Harvard Medical School</p>
                            </div>
                        </div>
                        <button class="text-slate-400 hover:text-[#6320ee] transition-colors opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined text-sm">edit</span>
                        </button>
                    </li>
                    <li class="flex items-start justify-between group">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded bg-[#6320ee]/5 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[#6320ee] text-sm">verified</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold">Board Certified</p>
                                <p class="text-xs text-slate-500">American Board of Internal Medicine</p>
                            </div>
                        </div>
                        <button class="text-slate-400 hover:text-[#6320ee] transition-colors opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined text-sm">edit</span>
                        </button>
                    </li>
                    <li class="flex items-start justify-between group">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded bg-[#6320ee]/5 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[#6320ee] text-sm">history_edu</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold">Fellowship Training</p>
                                <p class="text-xs text-slate-500">Mayo Clinic, Interventional Cardiology</p>
                            </div>
                        </div>
                        <button class="text-slate-400 hover:text-[#6320ee] transition-colors opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined text-sm">edit</span>
                        </button>
                    </li>
                </ul>
            </section>

            <!-- Account Stats/Settings Preview -->
            <section class="bg-[#6320ee]/5 p-6 rounded-xl border border-[#6320ee]/10">
                <h3 class="text-xs font-bold text-[#6320ee] uppercase mb-4 tracking-widest">Account Security</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Two-Factor Auth</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">Enabled</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Password strength</span>
                        <span class="text-sm font-bold text-slate-900">Strong</span>
                    </div>
                    <button class="w-full mt-2 py-2 text-xs font-bold text-[#6320ee] bg-white border border-[#6320ee]/20 hover:bg-[#6320ee]/5 transition-colors">
                        Change Password
                    </button>
                </div>
            </section>
        </div>
    </div>
</div>
