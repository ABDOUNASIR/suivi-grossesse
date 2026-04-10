<x-guest-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Instrument+Serif:italic@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #ffffff;
            min-height: 100vh;
        }
        .serif-italic { font-family: 'Instrument Serif', serif; }
        .input-premium {
            background-color: #f8fafc;
            border: 2px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .input-premium:focus {
            background-color: #ffffff;
            border-color: #ec4899;
            box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.1);
            transform: translateY(-2px);
        }
        .floating-blob {
            filter: blur(100px);
            z-index: -1;
        }
    </style>

    <div class="relative min-h-screen flex items-center justify-center p-6 overflow-hidden">
        
        <div class="floating-blob absolute top-[-10%] left-[-10%] w-[40rem] h-[40rem] bg-pink-100/50 rounded-full"></div>
        <div class="floating-blob absolute bottom-[-10%] right-[-10%] w-[35rem] h-[35rem] bg-indigo-50/50 rounded-full"></div>

        <div class="w-full max-w-2xl relative z-10">
            
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-4 group">
                    <div class="w-14 h-14 bg-pink-500 rounded-3xl rotate-3 flex items-center justify-center shadow-2xl shadow-pink-200 group-hover:rotate-0 transition-all duration-500">
                        <i class="fas fa-heart text-white text-xl"></i>
                    </div>
                    <span class="text-3xl font-extrabold tracking-tighter italic text-slate-900">MamanSuivi<span class="text-pink-500">.</span></span>
                </div>
            </div>

            <div class="bg-white rounded-[4rem] p-10 md:p-20 shadow-[0_50px_100px_-20px_rgba(15,23,42,0.08)] border border-slate-50 relative">
                
                <div class="mb-14">
                    <h1 class="text-5xl font-black tracking-tighter text-slate-950 uppercase leading-[0.9] mb-4">
                        Créer votre <br> <span class="serif-italic text-pink-500 normal-case lowercase tracking-normal italic">sanctuaire.</span>
                    </h1>
                    <p class="text-slate-400 font-medium text-lg leading-relaxed italic serif-italic">Rejoignez une expérience de maternité sans stress.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-10">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                        <div class="space-y-3">
                            <label for="name" class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-300 ml-1">Nom Complet</label>
                            <input id="name" type="text" name="name" :value="old('name')" required autofocus
                                class="input-premium w-full px-8 py-5 rounded-[2rem] outline-none text-slate-900 font-bold placeholder:text-slate-200" 
                                placeholder="Maman Active" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2 ml-4 text-[9px] font-bold text-rose-500 uppercase tracking-widest" />
                        </div>

                        <div class="space-y-3">
                            <label for="email" class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-300 ml-1">Email</label>
                            <input id="email" type="email" name="email" :value="old('email')" required
                                class="input-premium w-full px-8 py-5 rounded-[2rem] outline-none text-slate-900 font-bold placeholder:text-slate-200" 
                                placeholder="hello@maman.com" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2 ml-4 text-[9px] font-bold text-rose-500 uppercase tracking-widest" />
                        </div>

                        <div class="space-y-3">
                            <label for="password" class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-300 ml-1">Clé d'accès</label>
                            <input id="password" type="password" name="password" required
                                class="input-premium w-full px-8 py-5 rounded-[2rem] outline-none text-slate-900 font-bold placeholder:text-slate-200" 
                                placeholder="••••••••••••" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2 ml-4 text-[9px] font-bold text-rose-500 uppercase tracking-widest" />
                        </div>

                        <div class="space-y-3">
                            <label for="password_confirmation" class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-300 ml-1">Confirmation</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="input-premium w-full px-8 py-5 rounded-[2rem] outline-none text-slate-900 font-bold placeholder:text-slate-200" 
                                placeholder="••••••••••••" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 ml-4 text-[9px] font-bold text-rose-500 uppercase tracking-widest" />
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full py-7 bg-slate-950 text-white rounded-[2.5rem] font-black uppercase tracking-[0.4em] text-xs hover:bg-pink-500 transition-all duration-700 hover:shadow-2xl hover:shadow-pink-200 active:scale-95 shadow-xl shadow-slate-100 flex items-center justify-center gap-4 overflow-hidden group/btn">
                            <span>Ouvrir mon compte</span>
                            <i class="fas fa-chevron-right text-[10px] group-hover/btn:translate-x-2 transition-transform"></i>
                        </button>
                    </div>
                </form>

                <div class="mt-16 text-center">
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-200 leading-loose">
                        Déjà une habituée ? 
                        <a href="{{ route('login') }}" class="text-pink-500 hover:text-slate-950 transition-colors ml-2 border-b-2 border-pink-100 hover:border-slate-950 pb-1">Me connecter</a>
                    </p>
                </div>
            </div>

            <p class="mt-12 text-center text-[10px] font-black uppercase tracking-[0.6em] text-slate-300 opacity-50">MamanSuivi Dashboard Protocol © 2026</p>
        </div>
    </div>
</x-guest-layout>