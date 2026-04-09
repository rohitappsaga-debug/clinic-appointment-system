<div class="flex-1 overflow-y-auto p-8">
    <div class="max-w-[1400px] mx-auto flex flex-col gap-6">

        <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Payments & Transactions</h1>
                <p class="text-slate-500 font-medium tracking-tight">Financial overview and history for all clinic services.</p>
            </div>

            <div class="flex items-center gap-3">
                <button class="px-5 py-3 bg-white border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-lg">download</span>
                    Export CSV
                </button>

                <button class="px-6 py-3 bg-[#6320ee] text-white rounded-2xl text-sm font-black uppercase tracking-widest shadow-lg shadow-[#6320ee]/20 hover:brightness-110 transition-all flex items-center gap-2 active:scale-95">
                    <span class="material-symbols-outlined text-xl">add</span>
                    Manual Entry
                </button>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid md:grid-cols-4 gap-6">
            <div class="bg-white p-5 rounded-xl border">
                <p class="text-xs text-slate-500 uppercase">Total Volume</p>
                <div class="flex items-center gap-2">
                    <p class="text-2xl font-bold">${{ number_format($stats['totalVolume'], 2) }}</p>
                    <span class="text-xs {{ $stats['volumeGrowth'] >= 0 ? 'text-green-500' : 'text-rose-500' }} flex items-center">
                        <span class="material-symbols-outlined text-xs">{{ $stats['volumeGrowth'] >= 0 ? 'trending_up' : 'trending_down' }}</span>
                        {{ number_format(abs($stats['volumeGrowth']), 1) }}%
                    </span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border">
                <p class="text-xs text-slate-500 uppercase">Transactions</p>
                <div class="flex items-center gap-2">
                    <p class="text-2xl font-bold">{{ number_format($stats['transactions']) }}</p>
                    <span class="text-xs {{ $stats['txGrowth'] >= 0 ? 'text-green-500' : 'text-rose-500' }} flex items-center">
                        <span class="material-symbols-outlined text-xs">{{ $stats['txGrowth'] >= 0 ? 'trending_up' : 'trending_down' }}</span>
                        {{ number_format(abs($stats['txGrowth']), 1) }}%
                    </span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border">
                <p class="text-xs text-slate-500 uppercase">Failed Rate</p>
                <div class="flex items-center gap-2">
                    <p class="text-2xl font-bold">{{ number_format($stats['failedRate'], 1) }}%</p>
                    <span class="text-xs text-slate-400 flex items-center">
                        —
                    </span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border">
                <p class="text-xs text-slate-500 uppercase">Pending</p>
                <div class="flex items-center gap-2">
                    <p class="text-2xl font-bold">${{ number_format($stats['pendingAmount'], 2) }}</p>
                    <span class="text-xs text-slate-400">{{ $stats['pendingCount'] }} items</span>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex gap-2">
                <button wire:click="setStatus('')" class="px-5 py-2.5 {{ $status === '' ? 'bg-[#6320ee] text-white shadow-lg shadow-[#6320ee]/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl text-sm font-black transition-all uppercase tracking-widest leading-none">All</button>
                <button wire:click="setStatus('completed')" class="px-5 py-2.5 {{ $status === 'completed' ? 'bg-[#6320ee] text-white shadow-lg shadow-[#6320ee]/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl text-sm font-black transition-all uppercase tracking-widest leading-none">Success</button>
                <button wire:click="setStatus('pending')" class="px-5 py-2.5 {{ $status === 'pending' ? 'bg-[#6320ee] text-white shadow-lg shadow-[#6320ee]/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl text-sm font-black transition-all uppercase tracking-widest leading-none">Pending</button>
                <button wire:click="setStatus('failed')" class="px-5 py-2.5 {{ $status === 'failed' ? 'bg-[#6320ee] text-white shadow-lg shadow-[#6320ee]/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} rounded-xl text-sm font-black transition-all uppercase tracking-widest leading-none">Failed</button>
            </div>
            
            <div class="relative w-full md:w-96 group">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl group-focus-within:text-[#6320ee] transition-colors">search</span>
                <input wire:model.live.debounce.300ms="search" class="w-full pl-12 pr-4 py-3 bg-slate-50 border-none rounded-2xl text-sm font-medium outline-none focus:ring-4 focus:ring-[#6320ee]/10 transition-all"
                       placeholder="Search Transaction ID, Clinic or Plan..." />
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="p-4 text-left">Transaction ID</th>
                        <th class="p-4 text-left">Clinic</th>
                        <th class="p-4 text-left">Plan</th>
                        <th class="p-4 text-left">Amount</th>
                        <th class="p-4 text-left">Gateway</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Date</th>
                        <th class="p-4"></th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-50">
                            <td class="p-4 font-mono font-semibold">{{ $payment->gateway_transaction_id }}</td>
                            <td class="p-4">{{ $payment->clinic->name ?? 'N/A' }}</td>
                            <td class="p-4">
                                <span class="px-2 py-1 bg-slate-100 rounded uppercase text-[10px] font-bold text-slate-600">
                                    {{ $payment->subscription->plan->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="p-4 font-bold text-slate-900">${{ number_format($payment->amount, 2) }}</td>
                            <td class="p-4">
                                <span class="px-2 py-1 border rounded text-[10px] font-medium text-slate-500">{{ ucfirst($payment->gateway) }}</span>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    @if($payment->status === 'completed')
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        <span class="text-[10px] font-bold text-green-600 uppercase">Success</span>
                                    @elseif($payment->status === 'pending')
                                        <span class="h-1.5 w-1.5 rounded-full bg-yellow-500"></span>
                                        <span class="text-[10px] font-bold text-yellow-600 uppercase">Pending</span>
                                    @else
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        <span class="text-[10px] font-bold text-red-600 uppercase">Failed</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 text-slate-500">{{ $payment->created_at->format('M d, Y') }}</td>
                            <td class="p-4 text-right">
                                <button class="text-slate-400 hover:text-slate-600">
                                    <span class="material-symbols-outlined">more_horiz</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-500">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($payments->hasPages())
                <div class="px-4 py-3 border-t bg-slate-50">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
