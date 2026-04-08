@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md border mt-10">
    <h2 class="text-2xl font-bold mb-6 text-slate-800">Prescription: {{ $patient->name }}</h2>

    <form action="{{ route('patient.prescription.store', $patient->id) }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <label class="block font-bold mb-1">Diagnosis / Clinical Notes</label>
            <textarea name="diagnosis_notes" rows="3" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
        </div>

        <div class="mb-6">
            <label class="block font-bold mb-1">Drug Name</label>
            <input type="text" name="drug_name" required class="w-full border rounded-lg p-3">
        </div>

        <div class="p-6 bg-slate-50 rounded-xl border border-slate-200">
            <h3 class="font-bold mb-4 text-blue-700 uppercase text-xs tracking-wider">Flexible Billing Section</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-sm font-bold text-slate-600">Payment Method 1</label>
                    <select name="payment_type_1" class="w-full border rounded-lg p-3 bg-white">
                        <option value="Cash">Cash</option>
                        <option value="Online Banking">Online Banking</option>
                        <option value="Panel">Panel</option>
                    </select>
                    <input type="number" step="0.01" name="amount_1" id="amt1" placeholder="Amount (RM)" class="pay-input w-full border rounded-lg p-3 font-mono">
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-bold text-slate-600">Payment Method 2 (Optional)</label>
                    <select name="payment_type_2" class="w-full border rounded-lg p-3 bg-white">
                        <option value="">None</option>
                        <option value="Cash">Cash</option>
                        <option value="Online Banking">Online Banking</option>
                        <option value="Panel">Panel</option>
                    </select>
                    <input type="number" step="0.01" name="amount_2" id="amt2" placeholder="Amount (RM)" class="pay-input w-full border rounded-lg p-3 font-mono">
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-300 flex justify-between items-center">
                <span class="text-xl font-bold text-slate-800">Grand Total:</span>
                <span class="text-3xl font-black text-emerald-600">RM <span id="total_display">0.00</span></span>
            </div>
        </div>

        <button type="submit" class="mt-8 w-full bg-slate-900 text-white font-bold py-4 rounded-xl hover:bg-black transition-all shadow-lg">
            Complete Prescription & Finalize Payment
        </button>
    </form>
</div>

<script>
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
</script>
@endsection