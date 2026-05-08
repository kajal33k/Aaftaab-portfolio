<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#080808] text-white antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.1fr_0.9fr]">
        <section class="hidden border-r border-white/10 bg-[#0c0c0d] p-10 lg:flex lg:flex-col lg:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-red-600 text-lg font-black shadow-lg shadow-red-600/25">YT</div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-300">Secure Admin</p>
                        <h1 class="text-2xl font-black">YouTube OS</h1>
                    </div>
                </div>

                <div class="mt-24 max-w-xl">
                    <p class="rounded-full border border-yellow-400/30 bg-yellow-400/10 px-4 py-2 text-xs font-black uppercase tracking-wider text-yellow-300 w-fit">Official Google APIs</p>
                    <h2 class="mt-6 text-5xl font-black tracking-tight">Analytics, metadata, and sync control.</h2>
                    <p class="mt-5 text-base leading-8 text-gray-400">Professional dashboard access for managing connected YouTube accounts, encrypted OAuth tokens, channel records, videos, analytics, and queue-driven sync jobs.</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-xs text-gray-500">OAuth</p>
                    <p class="mt-1 font-black">Secure</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-xs text-gray-500">Tokens</p>
                    <p class="mt-1 font-black">Encrypted</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-xs text-gray-500">Jobs</p>
                    <p class="mt-1 font-black">Queued</p>
                </div>
            </div>
        </section>

        <section class="grid place-items-center px-5 py-10">
            <form method="POST" action="{{ route('login.store') }}" class="w-full max-w-md rounded-2xl border border-white/10 bg-[#111113] p-6 shadow-2xl shadow-red-950/20 sm:p-8">
                @csrf
                <p class="text-xs font-black uppercase tracking-[0.28em] text-red-300">Admin Login</p>
                <h1 class="mt-3 text-3xl font-black tracking-tight">Welcome Back</h1>
                <p class="mt-2 text-sm leading-6 text-gray-400">Sign in to manage your YouTube analytics database and sync dashboard.</p>

                @if($errors->any())
                    <div class="mt-6 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-sm font-semibold text-red-100">{{ $errors->first() }}</div>
                @endif

                <div class="mt-8 space-y-5">
                    <div>
                        <label class="text-xs font-black uppercase tracking-wider text-gray-500">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-xl border border-white/10 bg-black px-4 py-3 text-sm outline-none transition focus:border-red-500" required>
                    </div>
                    <div>
                        <label class="text-xs font-black uppercase tracking-wider text-gray-500">Password</label>
                        <input name="password" type="password" class="mt-2 w-full rounded-xl border border-white/10 bg-black px-4 py-3 text-sm outline-none transition focus:border-red-500" required>
                    </div>
                    <label class="flex items-center gap-3 text-sm text-gray-400">
                        <input type="checkbox" name="remember" class="rounded border-white/10 bg-black text-red-600">
                        Remember this device
                    </label>
                    <button class="w-full rounded-xl bg-red-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700">Sign In</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
