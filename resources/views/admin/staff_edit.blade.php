@extends('layouts.app')

@section('header', 'Edit Staff Member')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Validation Error Alerts --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
            <p class="font-bold mb-1">Please fix the following errors:</p>
            <ul class="text-sm list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Full Name</label>
                    <input type="text" name="name" value="{{ $staff->name }}" required class="w-full border-slate-300 rounded-lg p-2.5 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Staff ID (Login ID)</label>
                    <input type="text" value="{{ $staff->login_id }}" disabled class="w-full bg-slate-50 border-slate-200 rounded-lg p-2.5 border text-slate-500 cursor-not-allowed">
                    <p class="text-xs text-slate-400 mt-1">Login ID cannot be changed.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Role</label>
                    <select name="role_id" class="w-full border-slate-300 rounded-lg p-2.5 border bg-white">
                        <option value="1" {{ $staff->role_id == 1 ? 'selected' : '' }}>Admin</option>
                        <option value="2" {{ $staff->role_id == 2 ? 'selected' : '' }}>Doctor</option>
                        <option value="3" {{ $staff->role_id == 3 ? 'selected' : '' }}>Nurse</option>
                    </select>
                </div>

                <div class="col-span-2 border-t border-slate-100 pt-4">
                    <h3 class="text-sm font-bold text-slate-800 mb-2">Reset Password</h3>
                    <p class="text-xs text-slate-500 mb-4">Leave these blank if you do not want to change the password.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">New Password</label>
                            <input type="password" name="password" class="w-full border-slate-300 rounded-lg p-2.5 border" placeholder="Min 6 characters">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="w-full border-slate-300 rounded-lg p-2.5 border">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-between items-center border-t border-slate-100">
                <a href="{{ route('admin.staff.index') }}" class="text-slate-500 font-medium">Cancel</a>
                <button type="submit" class="bg-blue-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-blue-700 transition-all">
                    Update Staff Info
                </button>
            </div>
        </form>
    </div>
</div>
@endsection