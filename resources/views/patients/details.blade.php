@extends('layouts.app')

@section('content')
<div class="p-6 max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-800">{{ $patient->name }}</h2>
            <p class="text-slate-500 font-medium">Patient ID: #{{ $patient->id }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('patient.index') }}" class="px-4 py-2 text-slate-600 font-bold hover:bg-slate-100 rounded-lg transition-colors">Back</a>
            
            {{-- Strategic Check for Nurse Role to hide Edit/Delete --}}
            @if(auth()->user()->role && strtolower(trim(auth()->user()->role->name)) !== 'nurse')
                <a href="{{ route('patient.edit', $patient->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 shadow-sm transition-all">
                    Edit Profile
                </a>

                <form action="{{ route('patient.destroy', $patient->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this patient record?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg font-bold hover:bg-red-100 transition-colors">
                        Delete Patient
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Profile Information --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
            <h3 class="font-bold text-slate-700 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Profile Information
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Full Name</label>
                    <p class="font-bold text-slate-700 text-lg">{{ $patient->name }}</p>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider block">IC Number</label>
                    <p class="font-bold text-slate-700 text-lg">{{ $patient->ic_number }}</p>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Employee ID</label>
                    <p class="font-bold text-slate-700 text-lg">{{ $patient->employee_id ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider block">No Tel</label>
                    <p class="font-bold text-slate-700 text-lg">{{ $patient->phone_number ?? 'Not Provided' }}</p>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Registered Payment Method</label>
                    <div class="flex flex-wrap gap-2 mt-2">
                        @if($patient->payment_method)
                            @foreach(explode(',', $patient->payment_method) as $method)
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
                                    <span class="px-4 py-1 rounded-full text-sm font-black border {{ $badgeStyle }}">
                                        Panel: {{ $patient->panel_name ?? 'Panel' }}
                                    </span>
                                @elseif($method !== '')
                                    <span class="px-4 py-1 rounded-full text-sm font-black border {{ $badgeStyle }}">
                                        {{ $method }}
                                    </span>
                                @endif
                            @endforeach
                        @else
                            <span class="text-slate-400 italic text-sm">No method registered</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Medical History --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-700 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Medical & Prescription History
            </h3>
            
            @if($patient->prescriptions->isEmpty())
                <div class="text-center py-16 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    <p class="text-slate-400 italic">No prescription records found for this patient.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($patient->prescriptions as $p)
                        <div class="p-6 border border-slate-200 rounded-xl bg-white hover:shadow-md transition-all">
                            {{-- Record Header --}}
                            <div class="flex justify-between items-start mb-4">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">
                                    {{ $p->created_at->format('d M Y | h:i A') }}
                                </span>
                                <span class="text-emerald-600 font-black text-xl">
                                    RM {{ number_format($p->total_price, 2) }}
                                </span>
                            </div>

                            {{-- Main Details Grid --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div>
                                    <span class="text-xs font-bold text-slate-500 uppercase block mb-1">Diagnosis & Notes</span>
                                    <p class="text-sm text-slate-700 leading-relaxed bg-slate-50 p-3 rounded-lg border border-slate-100 italic">
                                        {{ $p->diagnosis_notes ?? 'No notes recorded' }}
                                    </p>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-500 uppercase block mb-1">Prescribed Drugs</span>
                                    <p class="text-sm text-slate-700 font-bold bg-emerald-50 p-3 rounded-lg border border-emerald-100">
                                        {{ $p->drug_name ?? 'No drugs prescribed' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Clinical Details (Optional Badges) --}}
                            @if($p->procedure || $p->investigation || $p->referral)
                            <div class="flex flex-wrap gap-2 mb-4">
                                @if($p->procedure)
                                    <span class="text-[10px] font-black uppercase bg-blue-100 text-blue-700 px-2 py-1 rounded border border-blue-200">Proc: {{ $p->procedure }}</span>
                                @endif
                                @if($p->investigation)
                                    <span class="text-[10px] font-black uppercase bg-purple-100 text-purple-700 px-2 py-1 rounded border border-purple-200">Inv: {{ $p->investigation }}</span>
                                @endif
                                @if($p->referral)
                                    <span class="text-[10px] font-black uppercase bg-amber-100 text-amber-700 px-2 py-1 rounded border border-amber-200">Ref: {{ $p->referral }}</span>
                                @endif
                            </div>
                            @endif

                            {{-- Action Bar (Attachment & Printing) --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100">
                                <div class="flex gap-2">
                                    @if($p->attachment_path)
                                        <a href="{{ asset('storage/' . $p->attachment_path) }}" target="_blank" 
                                           class="flex items-center gap-1 text-xs font-bold bg-slate-800 text-white px-3 py-2 rounded-lg hover:bg-black transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                            </svg>
                                            View Photo
                                        </a>
                                    @endif
                                </div>

                                <div class="flex gap-2">
                                    @if($p->mc_number)
                                        <a href="{{ route('prescription.print_mc', $p->id) }}" target="_blank" 
                                           class="text-[10px] font-black uppercase text-red-600 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-50 transition-colors">
                                            Print MC ({{ $p->mc_number }})
                                        </a>
                                    @endif
                                    @if($p->receipt_number)
                                        <a href="{{ route('prescription.print_receipt', $p->id) }}" target="_blank" 
                                           class="text-[10px] font-black uppercase text-blue-600 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-50 transition-colors">
                                            Print Receipt ({{ $p->receipt_number }})
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

@endsection