@extends('layouts.app')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-black text-slate-800">Edit Medical Record</h2>
        <p class="text-slate-500 font-medium">Patient: <span class="font-bold text-slate-800">{{ $prescription->patient->name }}</span></p>
    </div>
@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form action="{{ route('prescription.update', $prescription->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-8 space-y-6">
                {{-- Diagnosis Section --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Diagnosis & Notes</label>
                    <textarea name="diagnosis_notes" rows="4" required class="w-full border-slate-200 rounded-xl p-4 bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none">{{ $prescription->diagnosis_notes }}</textarea>
                </div>

                {{-- DOCUMENT GENERATION TOGGLES --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 border rounded-xl flex items-center gap-4 bg-slate-50">
                        <input type="checkbox" id="toggle_mc" name="generate_mc" value="1" {{ $prescription->mc_number ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-blue-600">
                        <div>
                            <p class="font-bold text-sm text-slate-700">Medical Certificate (MC)</p>
                            <p class="text-xs text-slate-500">Tick to show/generate MC details</p>
                        </div>
                    </div>
                    <div class="p-4 border rounded-xl flex items-center gap-4 bg-slate-50">
                        <input type="checkbox" id="toggle_receipt" name="generate_receipt" value="1" {{ $prescription->receipt_number ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-blue-600">
                        <div>
                            <p class="font-bold text-sm text-slate-700">Official Receipt</p>
                            <p class="text-xs text-slate-500">Tick to show/generate Receipt details</p>
                        </div>
                    </div>
                </div>

                {{-- MC DETAILS SECTION (Conditional) --}}
                <div id="mc_details_section" class="p-6 bg-blue-50 rounded-2xl border border-blue-100 space-y-4 {{ $prescription->mc_number ? '' : 'hidden' }}">
                    <h3 class="text-blue-800 font-black text-xs uppercase tracking-widest">Certification Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase">Penyakit (Printed on MC)</label>
                            <input type="text" name="mc_disease" value="{{ $prescription->mc_disease }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase">MC Number</label>
                            <input type="text" name="mc_number" value="{{ $prescription->mc_number }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-white" placeholder="Auto-generated if empty">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase">Rest From</label>
                            <input type="date" name="mc_start_date" value="{{ $prescription->mc_start_date ?? date('Y-m-d') }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase">Until (Inclusive)</label>
                            <input type="date" name="mc_end_date" value="{{ $prescription->mc_end_date ?? date('Y-m-d') }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-white">
                        </div>
                    </div>
                </div>

                {{-- RECEIPT DETAILS SECTION (Conditional) --}}
                <div id="receipt_details_section" class="p-6 bg-emerald-50 rounded-2xl border border-emerald-100 space-y-4 {{ $prescription->receipt_number ? '' : 'hidden' }}">
                    <h3 class="text-emerald-800 font-black text-xs uppercase tracking-widest">Receipt Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase">Receipt Number</label>
                            <input type="text" name="receipt_number" id="receipt_number_input" value="{{ $prescription->receipt_number }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-white" placeholder="Auto-generated if empty">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase">Untuk Bayaran</label>
                            <input type="text" name="payment_for" value="{{ $prescription->payment_for ?? 'RAWATAN + PERUBATAN' }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-white font-bold uppercase">
                        </div>
                    </div>
                </div>

                {{-- Prescription Section --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Prescription Drugs</label>
                    <div id="drug-container" class="space-y-2">
                        @php $drugs = $prescription->drug_name ? explode(', ', $prescription->drug_name) : []; @endphp
                        @foreach($drugs as $drug)
                        <div class="flex gap-2">
                            <input type="text" name="drug_name[]" value="{{ $drug }}" class="flex-1 border-slate-200 rounded-lg p-3 bg-white">
                            <button type="button" onclick="this.parentElement.remove()" class="bg-red-50 text-red-500 px-4 rounded-lg hover:bg-red-100 font-bold">Delete</button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addDrug()" class="mt-3 text-blue-600 font-bold text-sm">+ Add Another Drug</button>
                </div>

                {{-- Clinical Details Section --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t">
                    <div class="space-y-4">
                        <h3 class="font-bold text-slate-700 uppercase text-xs tracking-widest">Clinical Details (Optional)</h3>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Procedure</label>
                            <input type="text" name="procedure" value="{{ $prescription->procedure }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-slate-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Investigation</label>
                            <input type="text" name="investigation" value="{{ $prescription->investigation }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-slate-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Referral</label>
                            <input type="text" name="referral" value="{{ $prescription->referral }}" class="w-full border-slate-200 rounded-lg p-2.5 bg-slate-50">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="font-bold text-slate-700 uppercase text-xs tracking-widest">Attachments</h3>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Attach Photo/Document</label>
                            <input type="file" name="attachment" class="w-full p-2 bg-white border border-slate-200 rounded-lg text-sm">
                            @if($prescription->attachment_path)
                                <div class="mt-2 font-bold text-xs text-blue-600">File attached. Upload new to replace.</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Billing Section --}}
                <div class="pt-4 border-t">
                    <h3 class="font-bold text-slate-700 uppercase text-xs tracking-widest mb-4">Payment & Billing</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Payment 1</label>
                            <select name="payment_type_1" class="w-full border-slate-200 rounded-lg p-2.5 mb-2">
                                <option value="Cash" {{ $prescription->payment_type_1 == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Online Banking" {{ $prescription->payment_type_1 == 'Online Banking' ? 'selected' : '' }}>Online Banking</option>
                                <option value="Panel" {{ $prescription->payment_type_1 == 'Panel' ? 'selected' : '' }}>Panel</option>
                            </select>
                            <input type="number" step="0.01" name="amount_1" value="{{ $prescription->amount_1 }}" class="w-full border-slate-200 rounded-lg p-2.5">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Payment 2</label>
                            <select name="payment_type_2" class="w-full border-slate-200 rounded-lg p-2.5 mb-2">
                                <option value="">None</option>
                                <option value="Cash" {{ $prescription->payment_type_2 == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Online Banking" {{ $prescription->payment_type_2 == 'Online Banking' ? 'selected' : '' }}>Online Banking</option>
                                <option value="Panel" {{ $prescription->payment_type_2 == 'Panel' ? 'selected' : '' }}>Panel</option>
                            </select>
                            <input type="number" step="0.01" name="amount_2" value="{{ $prescription->amount_2 }}" class="w-full border-slate-200 rounded-lg p-2.5">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 p-8 flex justify-end gap-3">
                <a href="{{ route('patient.details', $prescription->patient_id) }}" class="px-6 py-3 font-bold text-slate-500">Cancel</a>
                <button type="submit" class="px-10 py-3 bg-blue-600 text-white rounded-xl font-bold shadow-lg hover:bg-blue-700">Update Patient Medical Record</button>
            </div>
        </div>
    </form>
</div>

<script>
    // Logic for dynamic showing/hiding sections
    const toggleMc = document.getElementById('toggle_mc');
    const mcSection = document.getElementById('mc_details_section');
    const toggleReceipt = document.getElementById('toggle_receipt');
    const receiptSection = document.getElementById('receipt_details_section');

    toggleMc.addEventListener('change', function() {
        mcSection.classList.toggle('hidden', !this.checked);
    });

    toggleReceipt.addEventListener('change', function() {
        receiptSection.classList.toggle('hidden', !this.checked);
    });

    function addDrug() {
        const container = document.getElementById('drug-container');
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `
            <input type="text" name="drug_name[]" class="flex-1 border-slate-200 rounded-lg p-3 bg-white">
            <button type="button" onclick="this.parentElement.remove()" class="bg-red-50 text-red-500 px-4 rounded-lg hover:bg-red-100 font-bold">Delete</button>
        `;
        container.appendChild(div);
    }
</script>
@endsection