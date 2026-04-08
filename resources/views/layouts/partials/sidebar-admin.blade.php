<nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
    {{-- Admin Panel Section --}}
    <p class="px-3 text-xs font-bold text-blue-500 uppercase mb-2">Admin Panel</p>
    <a href="{{ route('dashboard') }}" 
       class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300' }} hover:bg-blue-600 hover:text-white transition-colors">
        Dashboard
    </a>
    
    {{-- Management Section --}}
    <div class="pt-4 pb-1">
        <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Management</p>
    </div>
    
    <a href="{{ route('patient.index') }}" 
       class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('patient.*') ? 'bg-blue-600 text-white' : 'text-slate-300' }} hover:bg-blue-600 hover:text-white transition-colors">
        Patient Records (Edit/Del)
    </a>

    <a href="{{ route('admin.register-staff') }}" 
       class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('admin.register-staff') ? 'bg-blue-600 text-white' : 'text-slate-300' }} hover:bg-blue-600 hover:text-white transition-colors">
        Register Staff
    </a>

    {{-- NEW: Staff Management Link --}}
    <a href="{{ route('admin.staff.index') }}" 
       class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('admin.staff.index') ? 'bg-blue-600 text-white' : 'text-slate-300' }} hover:bg-blue-600 hover:text-white transition-colors">
        Staff Records (Edit/Del)
    </a>
    
    {{-- Reports Section --}}
    <div class="pt-4 pb-1 border-t border-slate-800 mt-2">
        <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Reports</p>
    </div>
    <a href="{{ route('admin.profit') }}" 
       class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('admin.profit') ? 'bg-blue-600 text-white' : 'text-slate-300' }} hover:bg-blue-600 hover:text-white transition-colors">
        Financial Reports
    </a>
</nav>