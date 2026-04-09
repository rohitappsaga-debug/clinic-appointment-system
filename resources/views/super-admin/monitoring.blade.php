<div class="p-8 space-y-8">
    <div class="flex flex-col gap-2 mb-8">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">System Monitoring</h1>
        <p class="text-slate-500 font-medium tracking-tight">Real-time health status, activity logs, and system exceptions.</p>
    </div>

    <!-- Tabs -->
    <div class="mb-8">
        <div class="flex border-b border-slate-200 gap-8 overflow-x-auto">
            <button wire:click="setTab('activity')" class="flex flex-col items-center justify-center border-b-2 {{ $activeTab === 'activity' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-500 hover:text-[#6320ee]' }} pb-4 pt-2 px-1 whitespace-nowrap transition-all">
                <p class="text-sm font-black uppercase tracking-widest leading-normal">Activity Logs</p>
            </button>
            <button wire:click="setTab('api')" class="flex flex-col items-center justify-center border-b-2 {{ $activeTab === 'api' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-500 hover:text-[#6320ee]' }} pb-4 pt-2 px-1 whitespace-nowrap transition-all">
                <p class="text-sm font-black uppercase tracking-widest leading-normal">API Logs</p>
            </button>
            <button wire:click="setTab('error')" class="flex flex-col items-center justify-center border-b-2 {{ $activeTab === 'error' ? 'border-[#6320ee] text-[#6320ee]' : 'border-transparent text-slate-500 hover:text-[#6320ee]' }} pb-4 pt-2 px-1 whitespace-nowrap transition-all">
                <p class="text-sm font-black uppercase tracking-widest leading-normal">Error Logs</p>
            </button>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="flex flex-col lg:flex-row gap-4 mb-6">
        <div class="flex-1">
            <label class="flex flex-col min-w-40 h-12 w-full">
                <div class="flex items-center overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="text-slate-400 flex items-center justify-center pl-4">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input wire:model.live.debounce.300ms="search" class="w-full min-w-0 flex-1 border-none bg-transparent focus:ring-0 text-slate-900 placeholder:text-slate-400 px-3 text-base" placeholder="Search logs by keyword, user or description..."/>
                </div>
            </label>
        </div>
        <div class="flex gap-3 overflow-x-auto pb-2 lg:pb-0">
            <button wire:click="$set('severity', '')" class="flex h-12 shrink-0 items-center justify-center gap-x-2 rounded-xl border {{ $severity === '' ? 'border-[#6320ee] bg-[#6320ee]/5 text-[#6320ee]' : 'border-slate-200 bg-white text-slate-700' }} px-4 hover:bg-slate-50 transition-colors shadow-sm">
                <span class="text-sm font-black uppercase tracking-widest">All Severities</span>
            </button>
            <button wire:click="$set('severity', 'critical')" class="flex h-12 shrink-0 items-center justify-center gap-x-2 rounded-xl border {{ $severity === 'critical' ? 'border-red-500 bg-red-50 text-red-500' : 'border-slate-200 bg-white text-slate-700' }} px-4 hover:bg-slate-50 transition-colors shadow-sm">
                <div class="w-2 h-2 rounded-full bg-red-500"></div>
                <span class="text-sm font-black uppercase tracking-widest">Critical</span>
            </button>
            <button wire:click="$set('severity', 'warning')" class="flex h-12 shrink-0 items-center justify-center gap-x-2 rounded-xl border {{ $severity === 'warning' ? 'border-amber-500 bg-amber-50 text-amber-500' : 'border-slate-200 bg-white text-slate-700' }} px-4 hover:bg-slate-50 transition-colors shadow-sm">
                <div class="w-2 h-2 rounded-full bg-amber-500"></div>
                <span class="text-sm font-black uppercase tracking-widest">Warning</span>
            </button>
            <button wire:click="$set('severity', 'info')" class="flex h-12 shrink-0 items-center justify-center gap-x-2 rounded-xl border {{ $severity === 'info' ? 'border-[#6320ee] bg-[#6320ee]/5 text-[#6320ee]' : 'border-slate-200 bg-white text-slate-700' }} px-4 hover:bg-slate-50 transition-colors shadow-sm">
                <div class="w-2 h-2 rounded-full bg-[#6320ee]"></div>
                <span class="text-sm font-black uppercase tracking-widest">Info</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="p-6 rounded-2xl border border-slate-100 bg-white shadow-sm flex flex-col justify-between">
            <p class="text-slate-500 text-[11px] font-bold uppercase tracking-widest mb-1">Total Logs (24h)</p>
            <p class="text-2xl font-black text-slate-900 leading-none">{{ number_format($stats['totalLogs']) }}</p>
        </div>
        <div class="p-6 rounded-2xl border border-slate-100 bg-white shadow-sm flex flex-col justify-between">
            <p class="text-slate-500 text-[11px] font-bold uppercase tracking-widest mb-1">Critical Issues</p>
            <p class="text-2xl font-black text-red-500 leading-none">{{ number_format($stats['criticalIssues']) }}</p>
        </div>
        <div class="p-6 rounded-2xl border border-slate-100 bg-white shadow-sm flex flex-col justify-between">
            <p class="text-slate-500 text-[11px] font-bold uppercase tracking-widest mb-1">System Status</p>
            <div class="flex items-center gap-2 leading-none">
                <div class="w-2.5 h-2.5 rounded-full {{ $stats['systemStatus'] === 'Healthy' ? 'bg-emerald-500 ring-4 ring-emerald-50' : 'bg-amber-500 ring-4 ring-amber-50' }}"></div>
                <p class="text-2xl font-black {{ $stats['systemStatus'] === 'Healthy' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $stats['systemStatus'] }}</p>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="@container">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-slate-500 text-[11px] font-black uppercase tracking-widest whitespace-nowrap">Timestamp</th>
                        <th class="px-6 py-4 text-slate-500 text-[11px] font-black uppercase tracking-widest whitespace-nowrap">User</th>
                        <th class="px-6 py-4 text-slate-500 text-[11px] font-black uppercase tracking-widest whitespace-nowrap">Event</th>
                        <th class="px-6 py-4 text-slate-500 text-[11px] font-black uppercase tracking-widest whitespace-nowrap">Severity</th>
                        <th class="px-6 py-4 text-slate-500 text-[11px] font-black uppercase tracking-widest whitespace-nowrap text-right pr-10">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($logs as $log)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500 text-xs font-mono whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="px-6 py-4">
                            @if($activeTab === 'api')
                                <span class="text-slate-900 text-sm font-bold">{{ $log->method }} {{ $log->endpoint }}</span>
                            @elseif($activeTab === 'error')
                                <span class="text-slate-900 text-sm font-bold">{{ class_basename($log->exception_class) }}</span>
                            @else
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee] font-black text-[10px] uppercase">
                                        {{ $log->user ? substr($log->user->name, 0, 1) : 'S' }}
                                    </div>
                                    <span class="text-slate-900 text-sm font-black tracking-tight uppercase">{{ $log->user->name ?? 'System' }}</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-700 text-sm font-medium">
                            {{ $activeTab === 'error' ? $log->message : ($activeTab === 'api' ? $log->status_code : $log->event) }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $severity = $log->severity ?? 'info';
                                $colorClass = match($severity) {
                                    'critical', 'error' => 'bg-red-50 text-red-600 border-red-100',
                                    'warning' => 'bg-amber-50 text-amber-600 border-amber-100',
                                    default => 'bg-[#6320ee]/5 text-[#6320ee] border-[#6320ee]/10',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $colorClass }}">
                                {{ ucfirst($severity) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-slate-400 hover:text-[#6320ee] transition-colors pr-4">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                    @if(count($logs) === 0)
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center justify-center opacity-40">
                                <span class="material-symbols-outlined !text-4xl mb-4">analytics</span>
                                <p class="text-sm font-bold">No activity logs found</p>
                            </div>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        @if(!is_array($logs) && method_exists($logs, 'links') && $logs->hasPages())
        <div class="mt-6 px-2">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
