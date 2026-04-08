@extends('layouts.app')

@section('content')
<div class="p-6 max-w-6xl mx-auto">
    {{-- 1. Patient Header --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-black text-slate-800">{{ $patient->name }}</h2>
            <p class="text-slate-500 font-medium">IC: {{ $patient->ic_number }} | ID: {{ $patient->employee_id ?? 'N/A' }}</p>
        </div>
        <div class="text-right">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Visit Date</p>
            <p class="text-lg font-bold text-slate-700">{{ $patient->visit_date }}</p>
        </div>
    </div>

    {{-- Validation Error Feedback Block --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm">
            <div class="flex items-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span class="font-bold">Missing Information:</span>
            </div>
            <ul class="list-disc ml-10 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('patient.consultation.store', $patient->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            {{-- Left Side: Diagnosis & Clinical Records --}}
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-700">Diagnosis & Notes</h3>
                    </div>
                    <textarea name="diagnosis_notes" rows="8" required
                              placeholder="Enter patient symptoms and clinical diagnosis here..."
                              class="w-full border-none bg-slate-50 rounded-lg p-4 focus:ring-2 focus:ring-blue-500 outline-none text-slate-700">{{ old('diagnosis_notes') }}</textarea>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-700 uppercase text-xs tracking-wider">Clinical Details (Optional)</h3>
                    
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase">Procedure</label>
                        <input type="text" name="procedure" value="{{ old('procedure') }}" placeholder="e.g. Nebulizer / Drip" 
                               class="w-full border rounded-lg p-3 bg-slate-50 border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase">Investigation</label>
                        <input type="text" name="investigation" value="{{ old('investigation') }}" placeholder="e.g. Urine Test / Blood Test" 
                               class="w-full border rounded-lg p-3 bg-slate-50 border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase">Referral</label>
                        <input type="text" name="referral" value="{{ old('referral') }}" placeholder="e.g. Refer Hospital Ampang" 
                               class="w-full border rounded-lg p-3 bg-slate-50 border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase block mb-1">Attach Photo/Document</label>
                        <input type="file" name="attachment" 
                               class="text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                    </div>
                </div>
            </div>

            {{-- Right Side: Prescription & Billing --}}
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.628.314a2 2 0 01-1.708 0l-.628-.314a6 6 0 00-3.86-.517l-2.387.477a2 2 0 00-1.022.547V18a2 2 0 002 2h11a2 2 0 002-2v-2.572z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-700">Drug (Optional)</h3>
                    </div>
                    
                    <div id="drug-container" class="space-y-3">
                        <div class="drug-row flex gap-2">
                            <input type="text" name="drug_name[]" 
                                   placeholder="Drug Name (e.g. Paracetamol 500mg)"
                                   class="flex-1 border rounded-lg p-3 bg-slate-50 border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                    </div>

                    <button type="button" onclick="addDrug()" class="mt-4 text-sm font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Another Drug
                    </button>
                </div>

                {{-- MC & Receipt --}}
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h3 class="font-bold text-slate-700 mb-4 uppercase text-xs tracking-wider">Certificates & Documents</h3>
                    <div class="grid grid-cols-1 gap-3">
                        
                        {{-- MC Section --}}
                        <div class="border rounded-xl border-slate-100 overflow-hidden">
                            <label class="flex items-center gap-3 p-4 cursor-pointer hover:bg-slate-50 transition-colors">
                                <input type="checkbox" name="generate_mc" value="1" id="mc_checkbox" class="w-5 h-5 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                <div>
                                    <span class="text-sm font-bold text-slate-700 block">Generate Medical Certificate (MC)</span>
                                    <span class="text-xs text-slate-400 font-medium">Create a printable MC for this visit</span>
                                </div>
                            </label>
                            
                            <div id="mc_date_section" class="px-4 pb-4 space-y-4 hidden bg-slate-50/50">
                                <div>
                                    <label class="text-[10px] font-black text-slate-400 uppercase">Penyakit (To appear on MC)</label>
                                    <input type="text" name="mc_disease" value="{{ old('mc_disease') }}" placeholder="e.g. Fever & Cough" class="w-full border-slate-200 rounded-lg text-sm p-2.5 focus:ring-blue-500">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase">Rest From</label>
                                        <input type="date" name="mc_start_date" value="{{ date('Y-m-d') }}" class="w-full border-slate-200 rounded-lg text-sm">
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase">Until (Inclusive)</label>
                                        <input type="date" name="mc_end_date" value="{{ date('Y-m-d') }}" class="w-full border-slate-200 rounded-lg text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Receipt Section --}}
                        <div class="border rounded-xl border-slate-100 overflow-hidden">
                            <label class="flex items-center gap-3 p-4 cursor-pointer hover:bg-slate-50 transition-colors">
                                <input type="checkbox" name="generate_receipt" value="1" id="receipt_checkbox" class="w-5 h-5 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                <div>
                                    <span class="text-sm font-bold text-slate-700 block">Generate Official Receipt</span>
                                    <span class="text-xs text-slate-400 font-medium">Create a printable payment receipt</span>
                                </div>
                            </label>

                            <div id="receipt_details_section" class="px-4 pb-4 hidden bg-slate-50/50">
                                <label class="text-[10px] font-black text-slate-400 uppercase">Untuk Bayaran (Printed on Receipt)</label>
                                    <input type="text" name="payment_for" value="{{ old('payment_for', 'RAWATAN + PERUBATAN') }}" 
                                        class="w-full border-slate-200 rounded-lg text-sm p-2.5 focus:ring-blue-500 bg-white font-bold uppercase">                            </div>
                        </div>

                    </div>
                </div>

                {{-- Payment & Billing --}}
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h3 class="font-bold text-slate-700 mb-4 uppercase text-xs tracking-wider">Payment & Billing</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <select name="payment_type_1" class="w-full border rounded-lg p-3 bg-slate-50 border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Cash" {{ old('payment_type_1', $registeredMethods[0] ?? '') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Online Banking" {{ old('payment_type_1', $registeredMethods[0] ?? '') == 'Online Banking' ? 'selected' : '' }}>Online Banking</option>
                                <option value="Panel" {{ old('payment_type_1', $registeredMethods[0] ?? '') == 'Panel' ? 'selected' : '' }}>Panel</option>
                            </select>
                            <input type="number" step="0.01" name="amount_1" id="amt1" value="{{ old('amount_1') }}" placeholder="0.00" 
                                   class="w-full border rounded-lg p-3 font-mono bg-white border-slate-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-2">
                            <select name="payment_type_2" class="w-full border rounded-lg p-3 bg-slate-50 border-slate-200 outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">(Optional)</option>
                                <option value="Cash" {{ old('payment_type_2', $registeredMethods[1] ?? '') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Online Banking" {{ old('payment_type_2', $registeredMethods[1] ?? '') == 'Online Banking' ? 'selected' : '' }}>Online Banking</option>
                                <option value="Panel" {{ old('payment_type_2', $registeredMethods[1] ?? '') == 'Panel' ? 'selected' : '' }}>Panel</option>
                            </select>
                            <input type="number" step="0.01" name="amount_2" id="amt2" value="{{ old('amount_2') }}" placeholder="0.00" 
                                   class="w-full border rounded-lg p-3 font-mono bg-white border-slate-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t flex justify-between items-center">
                        <span class="font-bold text-slate-500">Total Calculation:</span>
                        <span class="text-2xl font-black text-emerald-600">RM <span id="total_display">0.00</span></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-4">
            <a href="{{ route('patient.prescription.index') }}" class="px-8 py-3 text-slate-500 font-bold hover:bg-slate-100 rounded-xl transition-all">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-10 py-3 rounded-xl font-bold hover:bg-blue-700 shadow-lg active:scale-95 transition-all">
                Complete Consultation
            </button>
        </div>
    </form>
</div>

<script>
    // Logic for MC Date Range Visibility
    document.getElementById('mc_checkbox').addEventListener('change', function() {
        const dateSection = document.getElementById('mc_date_section');
        dateSection.classList.toggle('hidden', !this.checked);
    });

    // Logic for Receipt Details Visibility (NEW)
    document.getElementById('receipt_checkbox').addEventListener('change', function() {
        const receiptSection = document.getElementById('receipt_details_section');
        receiptSection.classList.toggle('hidden', !this.checked);
    });

    function addDrug() {
        const container = document.getElementById('drug-container');
        const newRow = document.createElement('div');
        newRow.className = 'drug-row flex gap-2 animate-in fade-in duration-300';
        newRow.innerHTML = `
            <input type="text" name="drug_name[]" 
                   placeholder="Drug Name"
                   class="flex-1 border rounded-lg p-3 bg-slate-50 border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none">
            <button type="button" onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 px-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </button>
        `;
        container.appendChild(newRow);
    }

    const amt1 = document.getElementById('amt1');
    const amt2 = document.getElementById('amt2');
    const totalDisplay = document.getElementById('total_display');

    function updateTotal() {
        const val1 = parseFloat(amt1.value) || 0;
        const val2 = parseFloat(amt2.value) || 0;
        totalDisplay.innerText = (val1 + val2).toFixed(2);
    }

    amt1.addEventListener('input', updateTotal);
    amt2.addEventListener('input', updateTotal);
    window.onload = updateTotal;
</script>
@endsection