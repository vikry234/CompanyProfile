<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | PT ANDA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, #f8fafc, #f1f5f9);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 p-10 relative overflow-hidden">

            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-32 h-32 bg-indigo-50 rounded-full blur-3xl"></div>

            <div class="relative">
                <div class="text-center mb-8">
                    <a href="{{ route('home') }}" class="text-2xl font-black tracking-tighter text-indigo-600 hover:opacity-80 transition-opacity">
                        LOGO
                    </a>
                    <h2 class="mt-4 text-xl font-semibold text-slate-800">Selamat Datang</h2>
                    <p class="text-slate-400 text-sm mt-1">Silahkan login untuk masuk ke dashboard.</p>
                </div>

                @if(session('loginError'))
                <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-sm flex items-center justify-between animate-pulse">
                    <span>{{ session('loginError') }}</span>
                    <button type="button" onclick="this.parentElement.style.display='none'" class="text-red-400 hover:text-red-600">&times;</button>
                </div>
                @endif

                <form action="/login" method="POST" class="space-y-5">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                        <div class="relative group">
                            <input type="email" name="email" required
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none text-slate-600 placeholder:text-slate-300"
                                placeholder="name@company.com">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center ml-1">
                            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Password</label>
                        </div>
                        <input type="password" name="password" required
                            class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none text-slate-600 placeholder:text-slate-300"
                            placeholder="••••••••">
                    </div>

                    <button type="submit"
                        class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-200 transition-all transform active:scale-[0.98] flex items-center justify-center gap-2 mt-8">
                        Masuk Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>

                <div class="mt-10 text-center">
                    <p class="text-xs text-slate-400">© 2026 Admin Dashboard System</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>

</html>