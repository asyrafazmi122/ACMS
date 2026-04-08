@extends('layouts.app')

@section('content')
<div class="p-6 max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-black text-slate-800">Edit Patient: {{ $patient->name }}</h2>
        <a href="{{ route('patient.details', $patient->id) }}" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-lg font-bold">Back to File</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Section 1: Update Profile Info --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
            <h3 class="text-sm font-bold text-slate-400 uppercase mb-4">Patient Profile</h3>
            <form action="{{ route('patient.update', $patient->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase">Full Name</label>
                        <input type="text" name="name" value="{{ $patient->name }}" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase">IC Number</label>
                        <input type="text" name="ic_number" value="{{ $patient->ic_number }}" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase">Employee ID</label>
                        <input type="text" name="employee_id" value="{{ $patient->employee_id }}" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    {{-- NEW NO TEL FIELD ADDED HERE --}}
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase">No Tel (Optional)</label>
                        <input type="text" name="phone_number" value="{{ $patient->phone_number }}" placeholder="e.g. 012-3456789" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700 transition-all">
                        Update Basic Info
                    </button>
                </div>
            </form>
        </div>

        {{-- Section 2: Medical & Prescription History --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-sm font-bold text-slate-400 uppercase mb-4">Edit Medical & Prescription Records</h3>
            
            @if($patient->prescriptions->isEmpty())
                <p class="text-slate-400 italic">No medical records to edit.</p>
            @else
                <div class="space-y-4">
                    @foreach($patient->prescriptions as $p)
                        <div class="p-4 border border-slate-100 rounded-lg bg-slate-50 flex justify-between items-center">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">{{ $p->created_at->format('d M Y') }}</p>
                                <p class="text-sm font-bold text-slate-700">{{ Str::limit($p->diagnosis_notes, 50) }}</p>
                                <p class="text-xs text-slate-500">{{ $p->drug_name }} — <span class="text-emerald-600 font-bold">RM {{ number_format($p->total_price, 2) }}</span></p>
                            </div>
                            
                            {{-- This link goes to the specific prescription editor --}}
                            <a href="{{ route('prescription.edit', $p->id) }}" class="bg-white border border-blue-200 text-blue-600 px-3 py-1 rounded-md text-xs font-bold hover:bg-blue-50">
                                Edit Record
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection