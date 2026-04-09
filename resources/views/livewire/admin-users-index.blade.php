<div x-data="{
    toast: { show: false, message: '', type: 'success' },
    showToast(message, type = 'success') {
        this.toast = { show: true, message, type };
        setTimeout(() => this.toast.show = false, 4000);
    },
    confirmDelete: { show: false, userId: null },
    confirmSuspend: { show: false, userId: null },
    confirmDeleteRole: { show: false, roleId: null }
}"
    x-init="
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('flash-success', (msg) => showToast(msg, 'success'));
        });
    "
>

{{-- ============================================================ Toast ============================================================ --}}
<div x-show="toast.show" x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-y-4"
     class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl text-white text-sm font-bold"
     :class="toast.type === 'success' ? 'bg-gradient-to-r from-emerald-500 to-teal-600' : 'bg-gradient-to-r from-rose-500 to-red-600'"
     style="display: none;">
    <span class="material-symbols-outlined text-lg" x-text="toast.type === 'success' ? 'check_circle' : 'error'"></span>
    <span x-text="toast.message"></span>
</div>

@if(session('success'))
<script>document.addEventListener('DOMContentLoaded', () => { window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: "{{ session('success') }}", type: 'success' } })); });</script>
<div x-data x-init="showToast('{{ session('success') }}', 'success')"></div>
@endif
@if(session('error'))
<div x-data x-init="showToast('{{ session('error') }}', 'error')"></div>
@endif

<div class="flex-1 p-8">
    <div class="max-w-[1400px] mx-auto flex flex-col gap-6">

        {{-- ============================================================ HEADER ============================================================ --}}
        <div class="flex justify-between items-end">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">User Management</h1>
                <p class="text-slate-500 font-medium tracking-tight">Manage users, roles and permissions across the platform.</p>
            </div>
            <button wire:click="openCreateModal"
                class="flex items-center gap-2 bg-[#6320ee] text-white px-6 py-3 rounded-2xl text-sm font-black shadow-lg shadow-[#6320ee]/25 hover:scale-[1.02] active:scale-[0.98] transition-all uppercase tracking-widest">
                <span class="material-symbols-outlined text-base">person_add</span>
                Create User
            </button>
        </div>

        {{-- ============================================================ STAT CARDS ============================================================ --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            {{-- Total Users --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute inset-0 bg-gradient-to-br from-[#6320ee]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl"></div>
                <div class="flex items-center gap-4 relative">
                    <div class="size-12 rounded-2xl bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee]">
                        <span class="material-symbols-outlined text-2xl">group</span>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Total Users</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ number_format($totalUsers) }}</h3>
                    </div>
                </div>
            </div>
            {{-- Active Now --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl"></div>
                <div class="flex items-center gap-4 relative">
                    <div class="size-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500">
                        <span class="material-symbols-outlined text-2xl">bolt</span>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Active Now</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ number_format($activeNow) }}</h3>
                    </div>
                </div>
            </div>
            {{-- Total Roles --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl"></div>
                <div class="flex items-center gap-4 relative">
                    <div class="size-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">
                        <span class="material-symbols-outlined text-2xl">shield_person</span>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Total Roles</p>
                        <h3 class="text-2xl font-black text-slate-800">{{ number_format($totalRoles) }}</h3>
                    </div>
                </div>
            </div>
            {{-- Security Alerts --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl"></div>
                <div class="flex items-center gap-4 relative">
                    <div class="size-12 rounded-2xl bg-rose-50 flex items-center justify-center {{ $securityAlerts > 0 ? 'text-rose-500' : 'text-slate-400' }}">
                        <span class="material-symbols-outlined text-2xl">security</span>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Security Alerts</p>
                        <h3 class="text-2xl font-black {{ $securityAlerts > 0 ? 'text-rose-600' : 'text-slate-800' }}">{{ number_format($securityAlerts) }}</h3>
                    </div>
                </div>
                @if($securityAlerts > 0)
                <div class="absolute top-4 right-4 size-2.5 rounded-full bg-rose-500 animate-ping"></div>
                @endif
            </div>
        </div>

        {{-- ============================================================ TABS ============================================================ --}}
        <div class="flex gap-0 border-b border-slate-100">
            <button wire:click="$set('activeTab', 'users')"
                class="px-6 py-4 border-b-2 font-black uppercase tracking-widest text-[10px] transition-colors
                    {{ $activeTab === 'users' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                <span class="material-symbols-outlined text-sm align-middle mr-1">person</span> Users
            </button>
            <button wire:click="$set('activeTab', 'roles')"
                class="px-6 py-4 border-b-2 font-black uppercase tracking-widest text-[10px] transition-colors
                    {{ $activeTab === 'roles' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                <span class="material-symbols-outlined text-sm align-middle mr-1">shield_person</span> Roles & Permissions
            </button>
            <button wire:click="$set('activeTab', 'logs')"
                class="px-6 py-4 border-b-2 font-black uppercase tracking-widest text-[10px] transition-colors
                    {{ $activeTab === 'logs' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                <span class="material-symbols-outlined text-sm align-middle mr-1">history</span> Audit Logs
            </button>
        </div>

        {{-- =============================================================== TAB: USERS =============================================================== --}}
        @if($activeTab === 'users')
        <div class="flex flex-col gap-4">

            {{-- Filters --}}
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex-1 min-w-[220px] relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">search</span>
                    <input wire:model.live.debounce.300ms="search"
                        type="text" placeholder="Search by name or email…"
                        class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 bg-white text-sm font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                </div>
                <select wire:model.live="filterRole"
                    class="px-4 py-3 rounded-2xl border border-slate-200 bg-white text-sm font-bold text-slate-600 focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                    <option value="">All Roles</option>
                    @foreach($roles as $r)
                    <option value="{{ $r->name }}">{{ ucwords(str_replace('_', ' ', $r->name)) }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterStatus"
                    class="px-4 py-3 rounded-2xl border border-slate-200 bg-white text-sm font-bold text-slate-600 focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                </select>
                @if($search || $filterRole || $filterStatus)
                <button wire:click="$set('search', ''); $set('filterRole', ''); $set('filterStatus', '')"
                    class="px-4 py-3 rounded-2xl border border-slate-200 bg-white text-sm font-bold text-slate-500 hover:bg-slate-50 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">close</span> Clear
                </button>
                @endif
            </div>

            {{-- Users Table --}}
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-100">
                                <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">
                                    <button wire:click="sortBy('name')" class="flex items-center gap-1 hover:text-slate-600 transition-colors">
                                        Name
                                        @if($sortBy === 'name')
                                            <span class="material-symbols-outlined text-xs">{{ $sortDir === 'asc' ? 'arrow_upward' : 'arrow_downward' }}</span>
                                        @endif
                                    </button>
                                </th>
                                <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Email</th>
                                <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Role</th>
                                <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Status</th>
                                <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">
                                    <button wire:click="sortBy('last_login_at')" class="flex items-center gap-1 hover:text-slate-600 transition-colors">
                                        Last Login
                                        @if($sortBy === 'last_login_at')
                                            <span class="material-symbols-outlined text-xs">{{ $sortDir === 'asc' ? 'arrow_upward' : 'arrow_downward' }}</span>
                                        @endif
                                    </button>
                                </th>
                                <th class="p-5 text-right text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody wire:loading.class.remove="hidden" class="hidden divide-y divide-slate-50">
                            {{-- Loading skeleton --}}
                            @for($i = 0; $i < 5; $i++)
                            <tr class="animate-pulse">
                                <td class="p-5"><div class="flex items-center gap-3"><div class="size-10 rounded-full bg-slate-200"></div><div class="h-4 bg-slate-200 rounded-full w-32"></div></div></td>
                                <td class="p-5"><div class="h-4 bg-slate-200 rounded-full w-44"></div></td>
                                <td class="p-5"><div class="h-6 bg-slate-200 rounded-full w-24"></div></td>
                                <td class="p-5"><div class="h-6 bg-slate-200 rounded-full w-20"></div></td>
                                <td class="p-5"><div class="h-4 bg-slate-200 rounded-full w-24"></div></td>
                                <td class="p-5"><div class="h-8 bg-slate-200 rounded-full w-20 ml-auto"></div></td>
                            </tr>
                            @endfor
                        </tbody>

                        <tbody wire:loading.class="hidden" class="divide-y divide-slate-50">
                            {{-- Actual rows --}}
                            @forelse($users as $user)
                            <tr class="hover:bg-slate-50/60 transition-colors group">
                                <td class="p-5">
                                    <div class="flex items-center gap-3">
                                        <div class="size-10 rounded-full flex items-center justify-center text-white text-xs font-black uppercase shrink-0
                                            {{ $user->status === 'active' ? 'bg-gradient-to-br from-[#6320ee] to-violet-600' : 'bg-gradient-to-br from-slate-400 to-slate-500' }}">
                                            {{ $user->initials }}
                                        </div>
                                        <span class="font-bold text-slate-700 text-sm">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="p-5 text-slate-500 font-medium text-sm">{{ $user->email }}</td>
                                <td class="p-5">
                                    <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider
                                        {{ $user->role === 'super_admin' ? 'bg-[#6320ee]/10 text-[#6320ee] border border-[#6320ee]/20' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                        {{ str_replace('_', ' ', $user->role) }}
                                    </span>
                                </td>
                                <td class="p-5">
                                    @if($user->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black uppercase tracking-wider">
                                            <span class="size-1.5 rounded-full bg-emerald-500"></span> Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black uppercase tracking-wider">
                                            <span class="size-1.5 rounded-full bg-rose-500"></span> Suspended
                                        </span>
                                    @endif
                                </td>
                                <td class="p-5 text-slate-500 font-medium text-sm">
                                    {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : '—' }}
                                </td>
                                <td class="p-5">
                                    <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        {{-- Edit --}}
                                        <button wire:click="openEditModal({{ $user->id }})"
                                            class="size-8 rounded-lg hover:bg-[#6320ee]/10 text-slate-400 hover:text-[#6320ee] transition-all flex items-center justify-center"
                                            title="Edit">
                                            <span class="material-symbols-outlined text-lg">edit</span>
                                        </button>

                                        {{-- Suspend / Activate toggle --}}
                                        @if($user->status !== 'suspended')
                                        <button
                                            x-on:click="confirmSuspend = { show: true, userId: {{ $user->id }}, name: '{{ addslashes($user->name) }}' }"
                                            class="size-8 rounded-lg hover:bg-amber-50 text-slate-400 hover:text-amber-600 transition-all flex items-center justify-center"
                                            title="Suspend">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                        @else
                                        <button wire:click="activateUser({{ $user->id }})"
                                            class="size-8 rounded-lg hover:bg-emerald-50 text-slate-400 hover:text-emerald-600 transition-all flex items-center justify-center"
                                            title="Activate">
                                            <span class="material-symbols-outlined text-lg">check_circle</span>
                                        </button>
                                        @endif


                                        {{-- Delete --}}
                                        @if($user->id !== auth()->id())
                                        <button
                                            x-on:click="confirmDelete = { show: true, userId: {{ $user->id }}, name: '{{ addslashes($user->name) }}' }"
                                            class="size-8 rounded-lg hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-all flex items-center justify-center"
                                            title="Delete">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-20 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="size-16 rounded-3xl bg-slate-100 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-3xl text-slate-400">person_off</span>
                                        </div>
                                        <p class="font-black text-slate-500">No users found</p>
                                        <p class="text-sm text-slate-400">Try adjusting your filters or create a new user.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                <div class="p-5 border-t border-slate-50 bg-slate-50/30">
                    {{ $users->links() }}
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- =============================================================== TAB: ROLES & PERMISSIONS =============================================================== --}}
        @if($activeTab === 'roles')
        <div class="flex flex-col gap-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-black text-slate-800">Roles & Permissions Matrix</h2>
                    <p class="text-sm font-medium text-slate-500 mt-0.5">Configure what each role can see and do within the platform.</p>
                </div>
                <div class="flex gap-2">
                    @if($selectedRoleId)
                    <button
                        x-on:click="$wire.call('openCreateRoleModal', {{ $selectedRoleId }})"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-black text-slate-600 hover:bg-slate-50 transition-all">
                        <span class="material-symbols-outlined text-sm">content_copy</span> Clone Role
                    </button>
                    @endif
                    <button wire:click="openCreateRoleModal"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#6320ee] to-violet-600 text-white text-sm font-black shadow-sm hover:shadow-md hover:scale-[1.02] transition-all">
                        <span class="material-symbols-outlined text-sm">add</span> New Role
                    </button>
                </div>
            </div>

            <div class="grid lg:grid-cols-4 gap-6">
                {{-- Roles list --}}
                <div class="lg:col-span-1 space-y-2">
                    @forelse($roles as $r)
                    <div class="group relative">
                        <button wire:click="selectRole({{ $r->id }})"
                            class="w-full p-4 rounded-2xl text-left transition-all
                                {{ $selectedRoleId === $r->id
                                    ? 'bg-[#6320ee]/5 border-2 border-[#6320ee] shadow-sm'
                                    : 'bg-white border-2 border-slate-100 hover:border-slate-200' }}">
                            <p class="font-black {{ $selectedRoleId === $r->id ? 'text-[#6320ee]' : 'text-slate-700' }}">
                                {{ ucwords(str_replace('_', ' ', $r->name)) }}
                            </p>
                            <p class="text-[10px] font-bold {{ $selectedRoleId === $r->id ? 'text-[#6320ee]/70' : 'text-slate-400' }} uppercase tracking-tight mt-0.5">
                                {{ $r->permissions_count }} permissions
                            </p>
                        </button>
                        @if($r->name !== 'super_admin')
                        <button
                            x-on:click="confirmDeleteRole = { show: true, roleId: {{ $r->id }}, name: '{{ addslashes(ucwords(str_replace('_', ' ', $r->name))) }}' }"
                            class="absolute top-3 right-3 size-7 rounded-lg opacity-0 group-hover:opacity-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-all flex items-center justify-center">
                            <span class="material-symbols-outlined text-sm">delete</span>
                        </button>
                        @endif
                    </div>
                    @empty
                    <div class="p-6 rounded-2xl bg-white border-2 border-dashed border-slate-200 text-center">
                        <p class="text-sm font-bold text-slate-400">No roles yet</p>
                        <p class="text-xs text-slate-400 mt-0.5">Create your first role above</p>
                    </div>
                    @endforelse
                </div>

                {{-- Permissions table --}}
                <div class="lg:col-span-3">
                    @if($selectedRoleId)
                    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50/60 border-b border-slate-100">
                                    <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Module / Permission</th>
                                    <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Enabled</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($permissions as $module => $perms)
                                <tr class="bg-slate-50/40">
                                    <td colspan="2" class="px-5 py-2">
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ ucfirst($module) }}</span>
                                    </td>
                                </tr>
                                @foreach($perms as $perm)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="size-7 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                                <span class="material-symbols-outlined text-sm">key</span>
                                            </div>
                                            <span class="font-semibold text-slate-700 text-sm">{{ $perm->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        @php $checked = $rolePermissions[$perm->id] ?? false; @endphp
                                        <button wire:click="togglePermission({{ $perm->id }})"
                                            class="size-6 rounded-md border-2 flex items-center justify-center mx-auto transition-all
                                                {{ $checked
                                                    ? 'bg-[#6320ee] border-[#6320ee]'
                                                    : 'bg-white border-slate-200 hover:border-[#6320ee]' }}">
                                            @if($checked)
                                            <span class="material-symbols-outlined text-xs text-white" style="font-size: 14px;">check</span>
                                            @endif
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                                @empty
                                <tr>
                                    <td colspan="2" class="py-10 text-center text-slate-400 text-sm font-medium">
                                        No permissions defined yet. Add permissions via the seeder.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="p-5 bg-slate-50/50 border-t border-slate-100 flex justify-between items-center">
                            @php $role = $roles->firstWhere('id', $selectedRoleId); @endphp
                            @if($role && $role->name === 'super_admin')
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Super Admin permissions cannot be modified</p>
                            @else
                            <p class="text-xs text-slate-500 font-medium">Changes are not saved until you click <strong>Save</strong>.</p>
                            <button wire:click="savePermissions"
                                class="px-5 py-2.5 bg-gradient-to-r from-[#6320ee] to-violet-600 text-white text-sm font-black rounded-xl hover:scale-[1.02] transition-all shadow-sm flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">save</span> Save Permissions
                            </button>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="bg-white rounded-[2rem] border-2 border-dashed border-slate-200 p-20 flex flex-col items-center gap-3">
                        <span class="material-symbols-outlined text-4xl text-slate-300">shield_person</span>
                        <p class="font-black text-slate-400">Select a role to view its permissions</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- =============================================================== TAB: AUDIT LOGS =============================================================== --}}
        @if($activeTab === 'logs')
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-black text-slate-800">Audit Logs</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Track every action taken across the platform.</p>
                </div>
                <span class="material-symbols-outlined text-3xl text-slate-200">history</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/60 border-b border-slate-100">
                            <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Event</th>
                            <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Actor</th>
                            <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Description</th>
                            <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">IP</th>
                            <th class="p-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">When</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentLogs as $log)
                        @php
                            $eventColor = match(true) {
                                str_contains($log->event, 'delete') => 'rose',
                                str_contains($log->event, 'suspend') => 'amber',
                                str_contains($log->event, 'creat') || str_contains($log->event, 'invite') => 'emerald',
                                str_contains($log->event, 'login') => 'blue',
                                default => 'slate'
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="p-5">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider
                                    bg-{{ $eventColor }}-50 text-{{ $eventColor }}-700 border border-{{ $eventColor }}-200">
                                    {{ str_replace('_', ' ', $log->event) }}
                                </span>
                            </td>
                            <td class="p-5 text-sm font-medium text-slate-600">
                                {{ $log->user?->name ?? 'System' }}
                            </td>
                            <td class="p-5 text-sm text-slate-500 max-w-xs truncate">{{ $log->description }}</td>
                            <td class="p-5 text-xs font-mono text-slate-400">{{ $log->ip_address ?? '—' }}</td>
                            <td class="p-5 text-xs text-slate-400 font-medium">{{ $log->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <span class="material-symbols-outlined text-4xl text-slate-300">history</span>
                                    <p class="font-black text-slate-400">No audit logs yet</p>
                                    <p class="text-sm text-slate-400">Actions will appear here as users interact with the system.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>{{-- end max-w --}}
</div>{{-- end flex-1 --}}

{{-- ============================================================ MODAL: CREATE USER ============================================================ --}}
<div x-show="$wire.showCreateModal"
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 flex items-center justify-center p-4"
    style="display: none;">
    <div @click.outside="$wire.set('showCreateModal', false)"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md p-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="text-xl font-black text-slate-800">Create New User</h3>
                <p class="text-sm text-slate-500 mt-0.5">They'll be granted immediate access based on their role.</p>
            </div>
            <button wire:click="$set('showCreateModal', false)" class="size-8 rounded-xl hover:bg-slate-100 flex items-center justify-center text-slate-400 transition-all">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form wire:submit="createUser" class="flex flex-col gap-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Name <span class="text-rose-400">*</span></label>
                <input wire:model="createName" type="text" placeholder="Jane Doe" required
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                @error('createName') <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Email <span class="text-rose-400">*</span></label>
                <input wire:model="createEmail" type="email" placeholder="jane@clinic.com" required
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                @error('createEmail') <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Password <span class="text-rose-400">*</span></label>
                <input wire:model="createPassword" type="password" placeholder="Strong password" required
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                @error('createPassword') <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Confirm Password <span class="text-rose-400">*</span></label>
                <input wire:model="createPasswordConfirmation" type="password" placeholder="Confirm password" required
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                @error('createPasswordConfirmation') <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Role <span class="text-rose-400">*</span></label>
                <select wire:model="createRole" required
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all bg-white">
                    @foreach($roles as $r)
                    <option value="{{ $r->name }}">{{ ucwords(str_replace('_', ' ', $r->name)) }}</option>
                    @endforeach
                </select>
                @error('createRole') <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" wire:click="$set('showCreateModal', false)"
                    class="flex-1 px-4 py-3 rounded-2xl border border-slate-200 text-sm font-black text-slate-600 hover:bg-slate-50 transition-all">
                    Cancel
                </button>
                <button type="submit" wire:loading.attr="disabled"
                    class="flex-1 px-4 py-3 rounded-2xl bg-gradient-to-r from-[#6320ee] to-violet-600 text-white text-sm font-black shadow-sm disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <span wire:loading wire:target="createUser" class="material-symbols-outlined text-sm animate-spin">progress_activity</span>
                    <span wire:loading.remove wire:target="createUser" class="material-symbols-outlined text-sm">person_add</span>
                    Create User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ MODAL: EDIT USER ============================================================ --}}
<div x-show="$wire.showEditModal"
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 flex items-center justify-center p-4"
    style="display: none;">
    <div @click.outside="$wire.set('showEditModal', false)"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md p-8">
        <div class="flex justify-between items-start mb-6">
            <h3 class="text-xl font-black text-slate-800">Edit User</h3>
            <button wire:click="$set('showEditModal', false)" class="size-8 rounded-xl hover:bg-slate-100 flex items-center justify-center text-slate-400 transition-all">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form wire:submit="updateUser" class="flex flex-col gap-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Name</label>
                <input wire:model="editName" type="text" class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                @error('editName') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Email</label>
                <input wire:model="editEmail" type="email" class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                @error('editEmail') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Role</label>
                    <select wire:model="editRole" class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] bg-white transition-all">
                        @foreach($roles as $r)
                        <option value="{{ $r->name }}">{{ ucwords(str_replace('_', ' ', $r->name)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Status</label>
                    <select wire:model="editStatus" class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] bg-white transition-all">
                        <option value="active">Active</option>
                        <option value="invited">Invited</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" wire:click="$set('showEditModal', false)"
                    class="flex-1 px-4 py-3 rounded-2xl border border-slate-200 text-sm font-black text-slate-600 hover:bg-slate-50 transition-all">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-3 rounded-2xl bg-gradient-to-r from-[#6320ee] to-violet-600 text-white text-sm font-black shadow-sm hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                    <span wire:loading wire:target="updateUser" class="material-symbols-outlined text-sm animate-spin">progress_activity</span>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ MODAL: CREATE/CLONE ROLE ============================================================ --}}
<div x-show="$wire.showRoleModal"
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 flex items-center justify-center p-4"
    style="display: none;">
    <div @click.outside="$wire.set('showRoleModal', false)"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-sm p-8">
        <h3 class="text-xl font-black text-slate-800 mb-1">
            {{ $cloneFromRoleId ? 'Clone Role' : 'Create New Role' }}
        </h3>
        <p class="text-sm text-slate-500 mb-6">
            {{ $cloneFromRoleId ? 'A copy of the selected role will be created with all its permissions.' : 'Enter a name for the new role.' }}
        </p>
        <form wire:submit="saveRole" class="flex flex-col gap-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1.5">Role Name</label>
                <input wire:model="newRoleName" type="text" placeholder="e.g. clinic_admin"
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#6320ee]/30 focus:border-[#6320ee] transition-all">
                @error('newRoleName') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3">
                <button type="button" wire:click="$set('showRoleModal', false)"
                    class="flex-1 px-4 py-3 rounded-2xl border border-slate-200 text-sm font-black text-slate-600 hover:bg-slate-50 transition-all">Cancel</button>
                <button type="submit"
                    class="flex-1 px-4 py-3 rounded-2xl bg-gradient-to-r from-[#6320ee] to-violet-600 text-white text-sm font-black shadow-sm hover:scale-[1.02] transition-all">
                    {{ $cloneFromRoleId ? 'Clone' : 'Create' }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ CONFIRMATION: DELETE USER ============================================================ --}}
<div x-show="confirmDelete.show"
    x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-in duration-100" x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
    style="display: none;">
    <div x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-sm p-8 text-center">
        <div class="size-14 rounded-3xl bg-rose-50 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-3xl text-rose-500">delete</span>
        </div>
        <h3 class="text-lg font-black text-slate-800 mb-1">Delete User?</h3>
        <p class="text-sm text-slate-500 mb-6">Are you sure you want to delete <strong x-text="confirmDelete.name"></strong>? This action cannot be undone.</p>
        <div class="flex gap-3">
            <button @click="confirmDelete.show = false" class="flex-1 px-4 py-3 rounded-2xl border border-slate-200 text-sm font-black text-slate-600 hover:bg-slate-50 transition-all">Cancel</button>
            <button @click="$wire.call('deleteUser', confirmDelete.userId); confirmDelete.show = false;"
                class="flex-1 px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-black shadow-lg shadow-red-600/20 hover:scale-[1.02] transition-all">Delete</button>
        </div>
    </div>
</div>

{{-- ============================================================ CONFIRMATION: SUSPEND USER ============================================================ --}}
<div x-show="confirmSuspend.show"
    x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-in duration-100" x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
    style="display: none;">
    <div x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-sm p-8 text-center">
        <div class="size-14 rounded-3xl bg-amber-50 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-3xl text-amber-500">block</span>
        </div>
        <h3 class="text-lg font-black text-slate-800 mb-1">Suspend User?</h3>
        <p class="text-sm text-slate-500 mb-6"><strong x-text="confirmSuspend.name"></strong> will lose access immediately and be marked as Suspended.</p>
        <div class="flex gap-3">
            <button @click="confirmSuspend.show = false" class="flex-1 px-4 py-3 rounded-2xl border border-slate-200 text-sm font-black text-slate-600 hover:bg-slate-50 transition-all">Cancel</button>
            <button @click="$wire.call('suspendUser', confirmSuspend.userId); confirmSuspend.show = false;"
                class="flex-1 px-4 py-3 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 text-white text-sm font-black shadow-sm hover:scale-[1.02] transition-all">Suspend</button>
        </div>
    </div>
</div>

{{-- ============================================================ CONFIRMATION: DELETE ROLE ============================================================ --}}
<div x-show="confirmDeleteRole.show"
    x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0"
    x-transition:leave="transition ease-in duration-100" x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
    style="display: none;">
    <div x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-sm p-8 text-center">
        <div class="size-14 rounded-3xl bg-rose-50 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-3xl text-rose-500">shield_person</span>
        </div>
        <h3 class="text-lg font-black text-slate-800 mb-1">Delete Role?</h3>
        <p class="text-sm text-slate-500 mb-6">Delete role <strong x-text="confirmDeleteRole.name"></strong>? Users assigned to this role will not be deleted.</p>
        <div class="flex gap-3">
            <button @click="confirmDeleteRole.show = false" class="flex-1 px-4 py-3 rounded-2xl border border-slate-200 text-sm font-black text-slate-600 hover:bg-slate-50 transition-all">Cancel</button>
            <button @click="$wire.call('deleteRole', confirmDeleteRole.roleId); confirmDeleteRole.show = false;"
                class="flex-1 px-4 py-3 rounded-2xl bg-gradient-to-r from-rose-500 to-red-600 text-white text-sm font-black shadow-sm hover:scale-[1.02] transition-all">Delete Role</button>
        </div>
    </div>
</div>

</div>{{-- end x-data --}}
