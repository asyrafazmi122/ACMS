@extends('layouts.app')

@section('header', 'Register New Patient')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    
    {{-- Success Alert: Shows only when a patient is successfully saved --}}
    @if(session('success'))
        <div class="mb-6 flex items-center bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded shadow-sm">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-bold text-emerald-800">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('patient.store') }}" method="POST">
            @csrf 
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="col-span-2 border-b pb-2 mb-2">
                    <h3 class="text-lg font-medium text-gray-700">Personal Information</h3>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           placeholder="e.g. Ahmad Faisal"
                           class="w-full mt-1 p-2 border rounded-md focus:ring-blue-500 @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold">IC Number / Passport</label>
                    <input type="text" name="ic_number" value="{{ old('ic_number') }}" required 
                           placeholder="e.g. 900101-10-5566 or A1234567"
                           class="w-full mt-1 p-2 border rounded-md focus:ring-blue-500 @error('ic_number') border-red-500 @enderror">
                    @error('ic_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold">Employee No. (Optional)</label>
                    <input type="text" name="employee_no" value="{{ old('employee_no') }}" 
                           class="w-full mt-1 p-2 border rounded-md">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">No Tel (Optional)</label>
                    <input type="text" name="phone_number" class="w-full border rounded-lg p-2 border-slate-300 outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g. 012-3456789">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold">Visit Date</label>
                    <input type="date" name="visit_date" value="{{ old('visit_date', date('Y-m-d')) }}" 
                           class="w-full mt-1 p-2 border rounded-md">
                </div>

                <div class="col-span-2 border-b pb-2 mt-4 mb-2">
                    <h3 class="text-lg font-medium text-gray-700">Payment Information</h3>
                </div>

                <div class="col-span-2">
                    <label class="block text-gray-700 mb-2 font-semibold">Payment Method (Tick all that apply)</label>
                    <div class="flex space-x-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="payment_method[]" value="Cash" class="mr-2"> Cash
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="payment_method[]" value="Online Banking" class="mr-2"> Online Banking
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="payment_method[]" value="Panel" class="mr-2" onchange="document.getElementById('panel_name_div').classList.toggle('hidden')"> Panel
                        </label>
                    </div>
                </div>

                <div id="panel_name_div" class="col-span-2 hidden">
                    <label class="block text-gray-700 font-semibold">Panel Name (e.g., AIA, PMCare)</label>
                    <input type="text" name="panel_name" class="w-full mt-1 p-2 border rounded-md bg-gray-50">
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-10 py-3 rounded-md font-bold hover:bg-blue-700 shadow-lg transition-all active:scale-95">
                    Register Patient
                </button>
            </div>
        </form>
    </div>
</div>
@endsection