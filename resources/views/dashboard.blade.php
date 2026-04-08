@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Clinic Dashboard</h1>
        </div>
        <div class="text-right">
            <span class="block text-xs font-bold text-slate-400 uppercase">Today</span>
            <span class="text-slate-700 font-medium">{{ date('l, d F Y') }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- 1. Today's Patient Count Card --}}
        <div class="bg-blue-600 rounded-2xl p-8 shadow-blue-200 shadow-xl flex flex-col justify-center items-center text-white">
            <h3 class="text-xs font-bold uppercase tracking-widest opacity-80 mb-2">Today's Patients</h3>
            {{-- This variable comes from the PatientController@dashboard --}}
            <p class="text-8xl font-black">{{ $todaysCount }}</p>
        </div>

        {{-- 2. Recently Registered List Card --}}
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-slate-800 text-lg">Recently Registered</h3>
                <a href="{{ route('patient.index') }}" class="text-blue-600 text-sm font-bold hover:underline">View All Records</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase font-bold tracking-wider border-b border-slate-50">
                            <th class="pb-3 px-2">Time</th>
                            <th class="pb-3 px-2">Patient Name</th>
                            <th class="pb-3 px-2">IC / ID</th>
                            <th class="pb-3 px-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        {{-- Loops through patients registered for TODAY --}}
                        @forelse($todaysPatients as $p)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="py-4 px-2 text-sm text-slate-500">
                                {{ $p->created_at->format('h:i A') }}
                            </td>
                            <td class="py-4 px-2">
                                <span class="font-bold text-slate-800 group-hover:text-blue-600">{{ $p->name }}</span>
                            </td>
                            <td class="py-4 px-2 text-sm font-mono text-slate-500">
                                {{ $p->ic_number }}
                            </td>
                            <td class="py-4 px-2 text-right">
                                <a href="{{ route('patient.edit', $p->id) }}" class="inline-flex items-center justify-center bg-slate-100 text-slate-600 text-[10px] font-bold uppercase px-3 py-1 rounded hover:bg-blue-600 hover:text-white transition">
                                    Profile
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-slate-300 italic mb-2">No patients registered yet today.</span>
                                    <a href="{{ route('patient.create') }}" class="text-blue-600 text-xs font-bold hover:underline">
                                        + Register First Patient
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection