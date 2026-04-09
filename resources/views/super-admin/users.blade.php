<div>
    <div class="flex-1 p-8">
        <div class="max-w-[1400px] mx-auto flex flex-col gap-6">

            <!-- Title -->
            <div class="flex justify-between items-end">
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">User Management</h1>
                    <p class="text-slate-500 font-medium tracking-tight">Manage users, roles and permissions across the platform.</p>
                </div>
                <button class="flex items-center gap-2 bg-[#6320ee] text-white px-6 py-3 rounded-2xl text-sm font-black shadow-lg shadow-[#6320ee]/20 hover:scale-[1.02] active:scale-[0.98] transition-all uppercase tracking-widest">
                    <span class="material-symbols-outlined text-sm">person_add</span>
                    Invite New User
                </button>
            </div>

            <!-- Dashboard Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Total Users -->
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded-2xl bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee]">
                            <span class="material-symbols-outlined text-2xl">group</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Total Users</p>
                            <h3 class="text-2xl font-black text-slate-800">{{ number_format($totalUsers) }}</h3>
                        </div>
                    </div>
                </div>
                <!-- Active Now -->
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500">
                            <span class="material-symbols-outlined text-2xl">bolt</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Active Now</p>
                            <h3 class="text-2xl font-black text-slate-800">{{ number_format($activeNow) }}</h3>
                        </div>
                    </div>
                </div>
                <!-- Roles -->
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">
                            <span class="material-symbols-outlined text-2xl">shield_person</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Total Roles</p>
                            <h3 class="text-2xl font-black text-slate-800">{{ number_format($totalRoles) }}</h3>
                        </div>
                    </div>
                </div>
                <!-- Security -->
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500">
                            <span class="material-symbols-outlined text-2xl">vps</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Security Alerts</p>
                            <h3 class="text-2xl font-black text-slate-800">{{ number_format($securityAlerts) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="flex gap-2 border-b border-slate-100 mb-8">
                <button wire:click="$set('activeTab', 'users')" class="px-6 py-4 {{ $activeTab === 'users' ? 'border-b-2 border-[#6320ee] text-[#6320ee]' : 'text-slate-400 hover:text-slate-600' }} font-black uppercase tracking-widest text-[10px] transition-colors">Users</button>
                <button wire:click="$set('activeTab', 'roles')" class="px-6 py-4 {{ $activeTab === 'roles' ? 'border-b-2 border-[#6320ee] text-[#6320ee]' : 'text-slate-400 hover:text-slate-600' }} font-black uppercase tracking-widest text-[10px] transition-colors">Roles & Permissions</button>
            </div>

            <!-- Users Table Section -->
            @if($activeTab === 'users')
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Name</th>
                                <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Email</th>
                                <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Role</th>
                                <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Status</th>
                                <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Last Login</th>
                                <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($users as $user)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="p-6">
                                    <div class="flex items-center gap-4">
                                        <div class="size-10 rounded-full bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee] font-bold text-xs uppercase">
                                            {{ substr($user->name, 0, 1) }}{{ str_contains($user->name, ' ') ? substr(explode(' ', $user->name)[1], 0, 1) : substr($user->name, 1, 1) }}
                                        </div>
                                        <span class="font-bold text-slate-700">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="p-6 text-slate-500 font-medium">{{ $user->email }}</td>
                                <td class="p-6">
                                    <span class="px-3 py-1 bg-[#6320ee]/5 text-[#6320ee] rounded-full text-[10px] font-black uppercase tracking-wider border border-[#6320ee]/10">{{ str_replace('_', ' ', $user->role) }}</span>
                                </td>
                                <td class="p-6">
                                    <div class="flex items-center gap-2">
                                        <div class="size-1.5 rounded-full {{ $user->status === 'active' ? 'bg-green-500' : 'bg-slate-300' }}"></div>
                                        <span class="text-sm font-bold text-slate-700">{{ ucfirst($user->status) }}</span>
                                    </div>
                                </td>
                                <td class="p-6 text-slate-500 font-medium text-sm">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</td>
                                <td class="p-6 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button class="size-8 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-all flex items-center justify-center">
                                            <span class="material-symbols-outlined text-lg">edit</span>
                                        </button>
                                        <button wire:click="deleteUser({{ $user->id }})" wire:confirm="Are you sure you want to delete this user?" class="size-8 rounded-lg hover:bg-rose-50 text-slate-400 hover:text-rose-500 transition-all flex items-center justify-center">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if($users->isEmpty())
                            <tr>
                                <td colspan="6" class="p-10 text-center text-slate-400 italic font-medium">No users found matching your criteria.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                <div class="p-6 border-t border-slate-50 bg-slate-50/30">
                    {{ $users->links() }}
                </div>
                @endif
            </div>
            @endif

            <!-- Roles & Permissions Matrix -->
            @if($activeTab === 'roles')
            <div>
                <div class="flex justify-between items-end mb-6">
                    <div>
                        <h2 class="text-2xl font-black text-slate-800">Roles & Permissions Matrix</h2>
                        <p class="text-sm font-medium text-slate-500 mt-1">Configure what each role can see and do within the platform.</p>
                    </div>
                    <button class="text-sm font-black text-[#6320ee] hover:underline transition-all uppercase tracking-widest text-[10px]">Create Custom Role</button>
                </div>

                <div class="grid lg:grid-cols-4 gap-8">
                    <!-- Roles List -->
                    <div class="lg:col-span-1 space-y-3">
                        <button class="w-full p-4 rounded-2xl bg-[#6320ee]/5 border-2 border-[#6320ee] text-left transition-all">
                            <p class="font-black text-[#6320ee]">Super Admin</p>
                            <p class="text-[10px] font-bold text-[#6320ee]/70 uppercase tracking-tight mt-1">Full access to all systems</p>
                        </button>
                        <button class="w-full p-4 rounded-2xl bg-white border border-slate-100 text-left hover:border-slate-200 transition-all">
                            <p class="font-black text-slate-700">Support</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight mt-1">Manage users & clinics</p>
                        </button>
                        <button class="w-full p-4 rounded-2xl bg-white border border-slate-100 text-left hover:border-slate-200 transition-all">
                            <p class="font-black text-slate-700">Billing</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight mt-1">View & manage invoices</p>
                        </button>
                        <button class="w-full p-4 rounded-2xl bg-white border border-slate-100 text-left hover:border-slate-200 transition-all">
                            <p class="font-black text-slate-700">Auditor</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight mt-1">Read only log access</p>
                        </button>
                    </div>

                    <!-- Permissions Table -->
                    <div class="lg:col-span-3 bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                        <table class="w-full text-left bg-white">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 font-bold">Module</th>
                                    <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 font-bold text-center">Read</th>
                                    <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 font-bold text-center">Write</th>
                                    <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 font-bold text-center">Delete</th>
                                    <th class="p-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 font-bold text-center">Export</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr class="group">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="size-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                                <span class="material-symbols-outlined text-xl">medical_services</span>
                                            </div>
                                            <span class="font-bold text-slate-700">Clinics</span>
                                        </div>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                </tr>
                                <tr class="group">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="size-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                                <span class="material-symbols-outlined text-xl">subscriptions</span>
                                            </div>
                                            <span class="font-bold text-slate-700">Subscriptions</span>
                                        </div>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                </tr>
                                <tr class="group">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="size-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                                <span class="material-symbols-outlined text-xl">payments</span>
                                            </div>
                                            <span class="font-bold text-slate-700">Payments</span>
                                        </div>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                </tr>
                                <tr class="group">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="size-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                                <span class="material-symbols-outlined text-xl">settings</span>
                                            </div>
                                            <span class="font-bold text-slate-700">System</span>
                                        </div>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                    <td class="p-6 text-center text-[#6320ee]">
                                        <span class="material-symbols-outlined font-black">check_circle</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right italic">Super Admin permissions cannot be modified</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
