<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACMS - Clinic Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white flex flex-col shadow-2xl">
            <div class="h-16 flex items-center justify-center border-b border-slate-800 bg-slate-950">
                <span class="text-xl font-bold tracking-wider text-blue-400">ACMS</span>
            </div>

            <div class="flex-1 overflow-y-auto">
                @auth
                    @if(Auth::user()->role->name == 'admin')
                        @include('layouts.partials.sidebar-admin')
                    @elseif(Auth::user()->role->name == 'doctor')
                        @include('layouts.partials.sidebar-doctor')
                    @elseif(Auth::user()->role->name == 'nurse')
                        @include('layouts.partials.sidebar-nurse')
                    @endif
                @endauth
            </div>
            
            <div class="border-t border-slate-800 p-4 bg-slate-950">
                <div class="flex items-center justify-between">
                    <div class="flex items-center overflow-hidden">
                        <div class="w-8 h-8 rounded bg-blue-600 flex-shrink-0 flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 1)) }}
                        </div>
                        <div class="ml-3 overflow-hidden">
                            <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Guest' }}</p>
                            <p class="text-[10px] font-bold text-slate-500 uppercase">{{ Auth::user()->role->name ?? 'Staff' }}</p>
                        </div>
                    </div>
                    @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-slate-500 hover:text-red-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                    @endauth
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 shadow-sm">
                <h1 class="text-lg font-bold text-slate-800 uppercase">@yield('header', 'Dashboard')</h1>
                <div class="flex items-center gap-6">
                    <div class="hidden md:flex flex-col text-right border-r border-slate-200 pr-6">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Today</span>
                        <span class="text-sm font-semibold text-slate-700">{{ date('l, d M Y') }}</span>
                    </div>
                    @auth
                    <div class="bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200">
                        <p class="text-[9px] font-bold text-slate-400 uppercase">Staff ID</p>
                        <p class="text-xs font-mono font-bold text-slate-700">{{ Auth::user()->login_id ?? '---' }}</p>
                    </div>
                    @endauth
                </div>
            </header>
            <main class="flex-1 overflow-auto bg-slate-50 p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>