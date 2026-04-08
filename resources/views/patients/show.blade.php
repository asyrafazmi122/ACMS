@extends('layouts.app')

@section('header', 'Patient Visit Record')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded shadow lg:col-span-1 h-fit">
        <h3 class="font-bold text-lg mb-4 text-blue-800">Patient Details</h3>
        <p class="text-gray-600"><strong>Name:</strong> Ali Bin Abu</p>
        <p class="text-gray-600"><strong>IC:</strong> 901010-10-5555</p>
        <p class="text-gray-600"><strong>Emp No:</strong> 12345</p>
        <hr class="my-4">
        
        <div class="flex space-x-2">
            <button class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit Details</button>
            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm">Delete</button>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow lg:col-span-2">
        <h3 class="font-bold text-lg mb-4 text-blue-800">Consultation Notes</h3>
        
        <form>
            <div class="mb-4">
                <label class="block font-medium">Injection / Nebulizer / Procedures</label>
                <textarea class="w-full border p-2 rounded" rows="2" placeholder="e.g., Nebulizer given at 10:00 AM"></textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Medication / Prescription</label>
                <textarea class="w-full border p-2 rounded" rows="3" placeholder="e.g., Paracetamol 500mg (2 tabs x 3)"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">MC Number (if applicable)</label>
                    <input type="text" class="w-full border p-2 rounded">
                </div>
                <div>
                    <label class="block font-medium text-red-600">Total Payment (RM)</label>
                    <input type="number" step="0.01" class="w-full border border-red-300 p-2 rounded" placeholder="0.00">
                </div>
            </div>

            <div class="text-right">
                <button class="bg-green-600 text-white px-6 py-2 rounded shadow hover:bg-green-700">Save Consultation</button>
            </div>
        </form>
    </div>
</div>
@endsection