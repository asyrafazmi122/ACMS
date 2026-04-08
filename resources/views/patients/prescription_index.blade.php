@extends('layouts.app')

@section('header', 'Pending Treatment')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 font-bold text-slate-700">Patients Awaiting Consultation</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] uppercase text-slate-400 tracking-wider">
                    <th class="px-6 py-4">Patient Name</th>
                    <th class="px-6 py-4">IC / ID Number</th>
                    <th class="px-6 py-4">Registered Date</th>
                    <th class="px-6 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pendingPatients as $patient)
                <tr>
                    <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $patient->name }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $patient->ic_number }}</td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $patient->created_at->format('d M Y, h:i A') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('patient.consultation', $patient->id) }}" 
                           class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition-colors">
                            Write Treatment
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">No pending patients found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection