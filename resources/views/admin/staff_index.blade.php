@extends('layouts.app')

@section('header', 'STAFF MANAGEMENT')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    {{-- Staff Information Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-6">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Staff Information</h2>
        
        <form action="{{ route('admin.staff.index') }}" method="GET" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Search Name / Staff ID</label>
                <div class="flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search by name or login ID..." 
                           class="flex-1 border-slate-200 rounded-lg p-2.5 border focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="bg-slate-800 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-black transition-all">
                        Search
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Staff Table Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase">Staff Name</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase">Login ID</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase">Role</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($staffMembers as $staff)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4 font-medium text-slate-700">{{ $staff->name }}</td>
                    <td class="p-4 font-mono text-sm text-slate-600">{{ $staff->login_id }}</td>
                    <td class="p-4">
                        @php
                            $roleClass = match($staff->role_id) {
                                1 => 'bg-purple-100 text-purple-700',
                                2 => 'bg-blue-100 text-blue-700',
                                3 => 'bg-emerald-100 text-emerald-700',
                                default => 'bg-slate-100 text-slate-700'
                            };
                            $roleName = match($staff->role_id) {
                                1 => 'Admin',
                                2 => 'Doctor',
                                3 => 'Nurse',
                                default => 'Staff'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $roleClass }}">
                            {{ $roleName }}
                        </span>
                    </td>
                    
                    <td class="p-4 text-right space-x-4">
                        <a href="{{ route('admin.staff.edit', $staff->id) }}" 
                           class="text-blue-600 hover:text-blue-800 font-bold text-sm">
                            Edit
                        </a>
                        
                        <form action="{{ route('admin.staff.destroy', $staff->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-800 font-bold text-sm"
                                    onclick="return confirm('Are you sure you want to remove this staff member? This cannot be undone.')">
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">
                        No staff members found matching your search.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        {{-- Pagination Links --}}
        @if($staffMembers->hasPages())
            <div class="p-4 bg-slate-50 border-t border-slate-200">
                {{ $staffMembers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection