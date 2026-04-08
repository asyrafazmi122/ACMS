@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-6 text-slate-800">Patient Search Information</h2>

    @if(session('success'))
        <div class="mb-6 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white p-6 rounded-xl shadow-sm mb-6 border border-slate-200">
        <form action="{{ route('patient.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Search Name / IC</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or IC..." 
                       class="w-full border rounded-lg p-2 border-slate-300 focus:ring-2 focus:ring-slate-400 outline-none">
            </div>

            <div class="w-40">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Month</label>
                <select name="month" class="w-full border rounded-lg p-2 border-slate-300 focus:ring-2 focus:ring-slate-400 outline-none">
                    <option value="">All Months</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-32">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Year</label>
                <select name="year" class="w-full border rounded-lg p-2 border-slate-300 focus:ring-2 focus:ring-slate-400 outline-none">
                    <option value="">All Years</option>
                    @for($y = date('Y'); $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            
            <button type="submit" class="bg-slate-800 text-white px-6 py-2 rounded-lg hover:bg-slate-700 transition-colors font-bold">Search</button>

            @if(request('search') || request('month') || request('year'))
                <a href="{{ route('patient.index') }}" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg flex items-center hover:bg-slate-300">Clear</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4 text-xs font-bold uppercase text-slate-500">Patient Name</th>
                    <th class="p-4 text-xs font-bold uppercase text-slate-500">IC Number</th>
                    <th class="p-4 text-xs font-bold uppercase text-slate-500">Employee ID</th>
                    <th class="p-4 text-xs font-bold uppercase text-slate-500">Visit Date</th>
                    <th class="p-4 text-xs font-bold uppercase text-slate-500">Payment Method</th>
                    <th class="p-4 text-xs font-bold uppercase text-slate-500 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($patients as $patient)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4 font-medium text-slate-900">{{ $patient->name }}</td>
                    <td class="p-4 font-mono text-sm text-slate-600">{{ $patient->ic_number }}</td>
                    <td class="p-4 text-slate-600">{{ $patient->employee_id ?? 'N/A' }}</td>
                    <td class="p-4 text-slate-600">{{ $patient->visit_date }}</td>
                    <td class="p-4">
                        @php
                            $methods = explode(',', $patient->payment_method ?? '');
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach($methods as $method)
                                @php 
                                    $method = trim($method); 
                                    $badgeStyle = match($method) {
                                        'Cash' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'Online Banking' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'Panel' => 'bg-purple-100 text-purple-700 border-purple-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200'
                                    };
                                @endphp
                                @if($method === 'Panel')
                                    <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase border {{ $badgeStyle }}">
                                        Panel: {{ $patient->panel_name ?? 'Not Specified' }}
                                    </span>
                                @elseif($method !== '')
                                    <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase border {{ $badgeStyle }}">
                                        {{ $method }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </td>
                    <td class="p-4 flex gap-2 justify-center">
                        {{-- UPDATED: Square button with light grey border and dark grey text --}}
                        <a href="{{ route('patient.details', $patient->id) }}" 
                        class="border border-slate-300 text-slate-600 bg-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-slate-50 transition-colors">More Details</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-slate-400 italic">No patient records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $patients->appends(request()->query())->links() }}
    </div>
</div>
@endsection