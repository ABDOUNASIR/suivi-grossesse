<x-guest-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Instrument+Serif:italic@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top right, #fdf2f8, #ffffff, #f0f9ff);
            min-height: 100vh;
        }
        .serif-italic { font-family: 'Instrument Serif', serif; }
        .glass-effect { 
            background: rgba(255, 255, 255, 0.8); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.4); 
        }
        .input-pill:focus {
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.1);
        }
    </style>

    <div class="relative min-h-screen flex items-center justify-center p-6 overflow-hidden">
        
        <div class="absolute top-[-10%] left-[-5%] w-96 h-96 bg-pink-200 rounded-full blur-[120px] opacity-40 animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[30rem] h-[30rem] bg-indigo-100 rounded-full blur-[150px] opacity-50"></div>

        <div class="w-full max-w-lg relative z-10 group">
            
            <div class="flex justify-center mb-10 transform group-hover:scale-105 transition-transform duration-500">
                <div class="relative">
                    <div class="w-20 h-20 bg-pink-500 rounded-[2.2rem] rotate-6 flex items-center justify-center shadow-[0_20px_40px_rgba(236,72,153,0.3)]">
                        <i class="fas fa-heart text-white text-3xl"></i>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-shield-alt text-pink-500 text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-[4rem] p-10 md:p-16 shadow-[0_40px_100px_-20px_rgba(0,0,0,0.05)]">
                
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-extrabold tracking-tighter text-slate-900 uppercase">Bienvenue <br> <span class="serif-italic text-pink-500 normal-case italic">à la maison.</span></h1>
                    <div class="h-1 w-12 bg-pink-200 mx-auto mt-4 rounded-full"></div>
                </div>

                <x-auth-session-status class="mb-8 p-4 bg-white/50 border border-pink-100 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] text-pink-600 text-center shadow-sm" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-8">
                    @csrf

                    <div class="space-y-3">
                        <div class="flex justify-between items-center ml-4">
                            <label for="email" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Identifiant Unique</label>
                            <i class="fas fa-at text-slate-200 text-xs"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="input-pill w-full px-8 py-5 bg-white border border-slate-100 rounded-full focus:ring-0 focus:border-pink-300 transition-all text-slate-900 font-semibold placeholder:text-slate-300 shadow-inner" 
                            placeholder="votre@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 ml-4 text-[10px] font-bold text-rose-500 uppercase tracking-widest" />
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center ml-4 mr-2">
                            <label for="password" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Clé d'accès</label>
                            @if (Route::has('password.request'))
                                <a class="text-[9px] font-black uppercase tracking-widest text-slate-300 hover:text-pink-500 transition" href="{{ route('password.request') }}">Oublié ?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required
                            class="input-pill w-full px-8 py-5 bg-white border border-slate-100 rounded-full focus:ring-0 focus:border-pink-300 transition-all text-slate-900 font-semibold placeholder:text-slate-300 shadow-inner" 
                            placeholder="••••••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 ml-4 text-[10px] font-bold text-rose-500 uppercase tracking-widest" />
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="group relative w-full py-6 bg-slate-950 text-white rounded-full font-black uppercase tracking-[0.3em] text-xs shadow-2xl shadow-slate-200 hover:bg-pink-500 transition-all duration-500 hover:scale-[1.02] active:scale-95">
                            <span class="flex items-center justify-center gap-3 italic">
                                Accéder au suivi <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-2 transition-transform"></i>
                            </span>
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center border-t border-slate-50 pt-8">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-300">
                        Première visite ? 
                        <a href="{{ route('register') }}" class="text-pink-500 hover:text-slate-900 transition-colors ml-2 border-b border-pink-200 pb-1">
                            Ouvrir un compte
                        </a>
                    </p>
                </div>
            </div>
            
            <p class="mt-10 text-center text-[9px] font-black uppercase tracking-[0.5em] text-slate-300 opacity-50">
                MamanSuivi Ecosystem © 2026 — Sécurisé par SSL
            </p>
        </div>
    </div>
</x-guest-layout>