<div>
    <div class="mb-8 flex flex-col gap-2">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Global System Settings</h1>
        <p class="text-slate-500 font-medium tracking-tight">Configure core communication protocols, financial integrations, and regional preferences for your clinic.</p>
    </div>
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Vertical Tabs Navigation -->
        <div class="w-full lg:w-1/4">
            <nav class="flex lg:flex-col overflow-x-auto lg:overflow-x-visible pb-2 lg:pb-0 gap-2 border-b lg:border-b-0 border-slate-200">
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#6320ee]/5 border border-[#6320ee]/20 text-[#6320ee] font-black shadow-sm whitespace-nowrap uppercase text-[10px] tracking-widest" href="#system">
                    <span class="material-symbols-outlined text-lg">computer</span>
                    <span>System Config</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl border border-transparent hover:bg-white text-slate-600 font-bold whitespace-nowrap transition-all uppercase text-[10px] tracking-widest" href="#email">
                    <span class="material-symbols-outlined text-lg">mail</span>
                    <span>Email (SMTP)</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl border border-transparent hover:bg-white text-slate-600 font-bold whitespace-nowrap transition-all uppercase text-[10px] tracking-widest" href="#sms">
                    <span class="material-symbols-outlined text-lg">sms</span>
                    <span>SMS Integration</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl border border-transparent hover:bg-white text-slate-600 font-bold whitespace-nowrap transition-all uppercase text-[10px] tracking-widest" href="#payment">
                    <span class="material-symbols-outlined text-lg">payments</span>
                    <span>Payment Gateway</span>
                </a>
            </nav>
        </div>
        <!-- Settings Forms Container -->
        <div class="flex-1 space-y-8">
            <!-- System Configuration Section -->
            <section class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm" id="system">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-black text-slate-900 uppercase text-xs tracking-widest">System Configuration</h3>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col gap-3">
                        <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest">Platform Display Name</label>
                        <input class="rounded-2xl border-slate-200 bg-white text-slate-900 focus:ring-[#6320ee]/10 focus:border-[#6320ee] font-bold py-3.5" type="text" wire:model="appName" />
                    </div>
                    <div class="flex flex-col gap-3">
                        <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest">Default Timezone</label>
                        <select class="rounded-2xl border-slate-200 bg-white text-slate-900 focus:ring-[#6320ee]/10 focus:border-[#6320ee] font-bold py-3.5" wire:model="timezone">
                            <option value="UTC (Coordinated Universal Time)">UTC (Coordinated Universal Time)</option>
                            <option value="America/New_York (EST)">America/New_York (EST)</option>
                            <option value="Europe/London (GMT)">Europe/London (GMT)</option>
                            <option value="Asia/Singapore (SGT)">Asia/Singapore (SGT)</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 md:col-span-2">
                        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl border border-slate-100">
                            <div>
                                <p class="font-black text-slate-900 text-sm uppercase tracking-tight">Maintenance Mode</p>
                                <p class="text-xs text-slate-500 font-medium">Only administrators can access the portal when active.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input class="sr-only peer" type="checkbox" wire:model="maintenanceMode" />
                                <div class="w-12 h-7 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#6320ee]"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Email Settings (SMTP) Section -->
            <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm" id="email">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-900">Email SMTP Configuration</h3>
                    <span class="flex items-center gap-1 text-emerald-600 text-[10px] font-black uppercase tracking-widest">
                        <span class="material-symbols-outlined text-sm">check_circle</span> Connected
                    </span>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest">SMTP Host</label>
                        <input class="rounded-xl border-slate-200 bg-white text-slate-900 focus:ring-[#6320ee] focus:border-[#6320ee] font-mono text-sm" placeholder="smtp.provider.com" type="text" wire:model="smtpHost" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest">SMTP Port</label>
                        <input class="rounded-xl border-slate-200 bg-white text-slate-900 focus:ring-[#6320ee] focus:border-[#6320ee] font-mono text-sm" type="text" wire:model="smtpPort" />
                    </div>
                </div>
            </section>

            <!-- SMS Integration Section -->
            <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm" id="sms">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-900">SMS Integration (Twilio API)</h3>
                </div>
                <div class="p-6 space-y-6">
                    <div class="flex items-center gap-4 p-4 border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                        <div class="size-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-slate-400 shadow-sm">
                            <span class="material-symbols-outlined text-2xl">chat_bubble</span>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-slate-900 text-sm">Twilio Account Active</p>
                            <p class="text-xs text-slate-500 font-medium">Balance: ${{ number_format($twilioBalance, 2) }} USD</p>
                        </div>
                        <button class="text-[#6320ee] text-[11px] font-black uppercase tracking-widest hover:underline">Refresh Credits</button>
                    </div>
                </div>
            </section>
            <!-- Payment Gateway Section -->
            <section class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm" id="payment">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/80">
                    <h3 class="font-bold text-slate-900 dark:text-slate-100">Payment Gateway Configuration</h3>
                </div>
                <div class="p-6">
                    <div class="flex gap-4 mb-6">
                        <button class="flex-1 flex items-center justify-center gap-2 p-3 rounded-lg border-2 border-[#6320ee] bg-[#6320ee]/5 text-[#6320ee] font-bold">
                            <span class="material-symbols-outlined">credit_card</span> Stripe
                        </button>
                        <button class="flex-1 flex items-center justify-center gap-2 p-3 rounded-lg border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 font-medium transition-all">
                            <span class="material-symbols-outlined">account_balance_wallet</span> PayPal
                        </button>
                    </div>
                    <div class="space-y-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Stripe Secret Key (Live)</label>
                            <input class="rounded-lg border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 focus:ring-[#6320ee] focus:border-[#6320ee] font-mono" type="password" wire:model="stripeSecret" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Webhook Secret</label>
                            <input class="rounded-lg border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-100 focus:ring-[#6320ee] focus:border-[#6320ee] font-mono" type="text" wire:model="webhookSecret" />
                        </div>
                        <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/40 rounded-lg">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-slate-100">Live Mode</p>
                                <p class="text-xs text-slate-500">Enable real credit card processing.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input class="sr-only peer" type="checkbox" wire:model="liveMode" />
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#6320ee]"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Final Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Last updated: {{ $lastUpdated }}</p>
                <div class="flex gap-4">
                    <button class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-500 font-bold hover:bg-slate-50 transition-all" wire:click="$refresh">Discard</button>
                    <button class="px-10 py-2.5 rounded-xl bg-[#6320ee] text-white font-bold shadow-lg shadow-[#6320ee]/20 hover:brightness-110 transition-all active:scale-95" wire:click="save">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
</div>
