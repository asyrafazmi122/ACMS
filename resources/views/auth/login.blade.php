<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ACMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
</head>
<body class="font-['Inter'] antialiased bg-white">

    <div class="min-h-screen flex">
        <div class="hidden lg:flex w-1/2 bg-slate-900 justify-center items-center p-12 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 translate-x-1/2 translate-y-1/2"></div>
            
            <div class="relative z-10 text-center">
                <div class="inline-block p-4 rounded-3xl bg-white/5 backdrop-blur-lg border border-white/10 mb-6">
                    <h1 class="text-7xl font-black text-white tracking-tighter">ACMS</h1>
                </div>
                <p class="text-blue-200 text-xl font-medium uppercase tracking-[0.3em]">Clinic Management</p>
                <div class="mt-10 flex justify-center gap-3">
                    <span class="h-1.5 w-16 bg-blue-500 rounded-full"></span>
                    <span class="h-1.5 w-4 bg-slate-700 rounded-full"></span>
                    <span class="h-1.5 w-4 bg-slate-700 rounded-full"></span>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 sm:p-16">
            <div class="max-w-md w-full">
                <div class="mb-10 lg:hidden">
                     <h1 class="text-4xl font-black text-slate-900 tracking-tighter">ACMS</h1>
                </div>

                <div class="mb-10">
                    <h2 class="text-4xl font-black text-slate-800 leading-tight">Staff Portal</h2>
                    <p class="text-slate-500 mt-3 text-lg">Enter your credentials to access the clinical dashboard.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Staff ID</label>
                        <input type="text" name="login_id" value="{{ old('login_id') }}" required autofocus
                               class="w-full bg-slate-50 border-slate-200 rounded-2xl p-4 border-2 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all font-semibold placeholder:text-slate-300" 
                               placeholder="e.g. ADM001">
                        @error('login_id')
                            <p class="text-red-500 text-xs font-bold mt-2 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Password</label>
                        </div>
                        <input type="password" name="password" required 
                               class="w-full bg-slate-50 border-slate-200 rounded-2xl p-4 border-2 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all font-semibold placeholder:text-slate-300"
                               placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold text-lg hover:bg-blue-600 hover:shadow-2xl hover:shadow-blue-500/30 -translate-y-0 active:translate-y-1 transition-all">
                        Sign In to ACMS
                    </button>
                </form>

                <div class="mt-16 pt-8 border-t border-slate-100 text-center lg:text-left">
                    <p class="text-xs text-slate-400 font-medium">
                        &copy; 2026 ACMS Clinic System. <br class="sm:hidden"> Authorized Personnel Only.
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>