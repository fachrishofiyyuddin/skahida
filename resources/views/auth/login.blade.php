<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Auth Center — Tera NEWS</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: url("{{ asset('assets/bg/smk.jpeg') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
        }

        .brand-font {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
        }

        /* Memastikan Ikon dirender sebagai font grafis */
        .material-icons {
            font-family: 'Material Icons';
            font-weight: normal;
            font-style: normal;
            display: inline-block;
            line-height: 1;
            text-transform: none;
            letter-spacing: normal;
            word-wrap: normal;
            white-space: nowrap;
            direction: ltr;
            -webkit-font-smoothing: antialiased;
        }

        @keyframes reveal {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .page-reveal {
            animation: reveal 0.6s ease-out forwards;
        }
    </style>
</head>

<body>
    <div class="absolute inset-0 bg-slate-950/50 z-0"></div>

    <div class="glass-panel w-full max-w-md rounded-[2rem] p-10 relative z-10 page-reveal">

        <div class="text-center mb-10">
            <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo"
                class="w-20 h-20 mx-auto rounded-2xl shadow-xl border-2 border-white mb-6">

            <h1 class="text-3xl font-black text-slate-900 tracking-tighter brand-font uppercase">
                Tera <span class="text-emerald-500">News</span>
            </h1>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">
                Secure Administrative Access
            </p>
        </div>

        <form id="loginForm" action="/login" method="POST" class="space-y-6" x-data="{ show: false }">
            @csrf

            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Identity
                    ID</label>
                <div class="relative group">
                    <span
                        class="material-icons absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">account_circle</span>
                    <input type="text" name="username" required autofocus
                        class="w-full bg-white/50 border border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 py-4 pl-12 pr-4 rounded-2xl text-sm font-semibold text-slate-700 outline-none transition-all placeholder:text-slate-400"
                        placeholder="Username">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Access
                    Key</label>
                <div class="relative group">
                    <span
                        class="material-icons absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">lock</span>
                    <input :type="show ? 'text' : 'password'" name="password" required
                        class="w-full bg-white/50 border border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 py-4 pl-12 pr-12 rounded-2xl text-sm font-semibold text-slate-700 outline-none transition-all placeholder:text-slate-400"
                        placeholder="••••••••">

                    <button type="button" @click="show = !show"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-500 transition-colors">
                        <span class="material-icons" x-text="show ? 'visibility' : 'visibility_off'"></span>
                    </button>
                </div>
            </div>

            <div class="pt-4 space-y-4">
                <button id="loginBtn" type="submit"
                    class="w-full bg-slate-900 hover:bg-emerald-600 text-white py-4 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] shadow-xl flex items-center justify-center gap-3 transition-all duration-300">
                    <span class="material-icons text-lg">verified_user</span>
                    Authorize Login
                </button>

                <a href="/"
                    class="w-full bg-white/50 border border-slate-200 text-slate-500 py-4 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] flex items-center justify-center gap-3 hover:bg-white hover:text-slate-900 transition-all">
                    <span class="material-icons text-lg">arrow_back</span>
                    Public Website
                </a>
            </div>
        </form>

        <div class="mt-10 pt-8 border-t border-slate-200/50 flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none">System
                    Status</span>
                <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-tighter">Operational</span>
            </div>
            <a href="https://wa.me/6287897315639" target="_blank"
                class="flex items-center gap-2 px-4 py-2 bg-emerald-500/10 rounded-full text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all">
                <span class="material-icons text-xs">headset_mic</span>
                <span class="text-[9px] font-black uppercase tracking-widest">Support</span>
            </a>
        </div>
    </div>

    <div class="fixed bottom-6 w-full text-center">
        <p class="text-[10px] font-black text-white/40 uppercase tracking-[0.5em]">
            Tera DEV • Core 2.0
        </p>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');

        form.addEventListener('submit', () => {
            loginBtn.disabled = true;
            loginBtn.innerHTML =
                `<span class="material-icons animate-spin text-lg">sync</span><span>AUTHORIZING...</span>`;
        });
    </script>
</body>

</html>
