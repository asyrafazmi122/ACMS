@extends('layouts.app')

@section('header', 'Financial Overview')

@section('content')
<div class="space-y-6">
    {{-- Top Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Monthly Revenue</p>
            <p class="text-2xl font-bold text-slate-900">RM {{ number_format($monthlyRevenue, 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Yearly Revenue</p>
            <p class="text-2xl font-bold text-slate-900">RM {{ number_format($yearlyRevenue, 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Total Patients Registered</p>
            <p class="text-2xl font-bold text-slate-900">{{ $totalPatients }}</p>
        </div>
    </div>

    {{-- Earnings Breakdown --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-800">Earnings Breakdown</h3>
            <form action="{{ route('admin.profit') }}" method="GET">
                <select name="filter" onchange="this.form.submit()" class="text-sm border rounded-lg p-1 bg-slate-50">
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All Time</option>
                    <option value="today" {{ request('filter') == 'today' ? 'selected' : '' }}>Today</option>
                    <option value="this_month" {{ request('filter') == 'this_month' ? 'selected' : '' }}>This Month</option>
                </select>
            </form>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($totals as $method => $amount)
                @php
                    $cardStyle = match($method) {
                        'Cash' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                        'Online Banking' => 'border-blue-200 bg-blue-50 text-blue-700',
                        'Panel' => 'border-purple-200 bg-purple-50 text-purple-700',
                        default => 'border-slate-100 bg-slate-50 text-slate-700'
                    };
                @endphp
                <div class="p-4 rounded-xl border {{ $cardStyle }}">
                    <p class="text-[10px] font-bold opacity-70 uppercase">{{ $method }}</p>
                    <p class="text-xl font-black">RM {{ number_format($amount, 2) }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Transactions Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 font-bold text-slate-800">Recent Transactions</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] uppercase text-slate-400 tracking-wider bg-slate-50">
                        <th class="px-6 py-4">Date & Time</th>
                        <th class="px-6 py-4">Patient Name</th>
                        <th class="px-6 py-4">Payment Breakdown</th>
                        <th class="px-6 py-4 text-right">Total (RM)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentTransactions as $trx)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-500">
                            <span class="font-bold text-slate-700">{{ $trx->created_at->format('Y-m-d') }}</span>
                            <span class="block text-[10px] text-slate-400">{{ $trx->created_at->format('h:i A') }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $trx->patient->name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-2">
                                @foreach(['1', '2'] as $i)
                                    @php 
                                        $type = $trx->{"payment_type_$i"};
                                        $amount = $trx->{"amount_$i"};
                                    @endphp
                                    @if($type && $amount > 0)
                                        <div class="flex items-center gap-2">
                                            @php
                                                $badgeClass = match($type) {
                                                    'Cash' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                                    'Online Banking' => 'bg-blue-100 text-blue-700 border-blue-200',
                                                    'Panel' => 'bg-purple-100 text-purple-700 border-purple-200',
                                                    default => 'bg-slate-100 text-slate-700 border-slate-200'
                                                };
                                            @endphp
                                            {{-- CHANGED: rounded-full for Oval shape --}}
                                            <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase border {{ $badgeClass }}">
                                                {{ $type }}
                                            </span>
                                            <span class="text-sm font-bold text-slate-700">
                                                RM {{ number_format($amount, 2) }}
                                            </span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 text-base font-black text-slate-900 text-right">
                            {{ number_format($trx->total_price, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-slate-400 italic">No transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection