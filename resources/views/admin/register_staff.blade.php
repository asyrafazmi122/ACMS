@extends('layouts.app')

@section('header', 'Register Staff')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message Block (Crucial for debugging) --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.staff.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full border-slate-300 rounded-lg p-2.5 border focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Staff ID (Login ID)</label>
                    <input type="text" name="login_id" value="{{ old('login_id') }}" required class="w-full border-slate-300 rounded-lg p-2.5 border font-mono" placeholder="DOC001">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Role</label>
                    <select name="role_id" class="w-full border-slate-300 rounded-lg p-2.5 border bg-white">
                        <option value="2">Doctor</option>
                        <option value="3">Nurse</option>
                        <option value="1">Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Temporary Password (Min 6 characters)</label>
                    <input type="password" name="password" required class="w-full border-slate-300 rounded-lg p-2.5 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full border-slate-300 rounded-lg p-2.5 border">
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-slate-900 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-black transition-all">
                    Register Staff
                </button>
            </div>
        </form>
    </div>
</div>
@endsection