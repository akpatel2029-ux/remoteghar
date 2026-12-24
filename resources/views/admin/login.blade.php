<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Test Web (RemoteGhar AI)</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        h1, h2 { font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <img src="{{ route('media.show', ['filename' => 'l.jfif']) }}" alt="Logo" class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900">Admin Control Panel</h1>
                <p class="text-xs text-slate-500 truncate">Test Web • RemoteGhar AI Testing</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Admin Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@gmail.com"
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
            </div>
            <button type="submit" class="w-full py-3 min-h-[44px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition-colors">
                Sign In to Admin Panel
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <a href="{{ route('home') }}" class="font-semibold text-emerald-700 hover:underline">← Back to Website</a>
            <span>Testing Website 2026</span>
        </div>
    </div>
</body>
</html>
