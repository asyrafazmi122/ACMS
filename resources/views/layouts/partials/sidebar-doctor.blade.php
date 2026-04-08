<nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
    <p class="px-3 text-xs font-bold text-emerald-500 uppercase mb-2">Doctor Panel</p>
    <a href="{{ url('/dashboard') }}" class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md text-slate-300 hover:bg-emerald-600 hover:text-white transition-colors">Dashboard</a>
    
    <div class="pt-4 pb-1"><p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Clinical</p></div>
    <a href="{{ url('/patient/search') }}" class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md text-slate-300 hover:bg-emerald-600">Search & Edit Patient</a>
    <a href="{{ url('/patient/create') }}" class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md text-slate-300 hover:bg-emerald-600">Register New Patient</a>
    
<a href="{{ route('patient.prescription.index') }}" class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-md text-slate-300 hover:bg-emerald-600">
    Treatment Tools
</a>
</a></nav>