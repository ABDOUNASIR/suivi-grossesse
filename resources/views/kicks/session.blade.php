<x-app-layout>
    <style>
        :root {
            --bg-soft: #f8fafc;
            --glass: rgba(255, 255, 255, 0.98);
            --glass-border: #e2e8f0;
            --slate-900: #0f172a; 
            --slate-700: #334155; 
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }

        .kicks-container {
            background: var(--bg-soft);
            min-height: 100vh;
            color: var(--slate-900); 
        }

        .glass-panel {
            background: var(--glass);
            border: 2px solid var(--glass-border);
            border-radius: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            margin-bottom: 1.5rem;
        }

        .text-gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }

        .text-main { color: var(--slate-900) !important; }
        .text-description { color: var(--slate-700) !important; line-height: 1.6; }

        .badge-status {
            font-size: 0.8rem; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.05em; padding: 8px 16px; border-radius: 12px;
            display: inline-block;
        }
        .badge-indigo { background: #eef2ff; color: #4338ca; border: 1.5px solid #c7d2fe; }
        .badge-emerald { background: #ecfdf5; color: #047857; border: 1.5px solid #a7f3d0; }

        .btn-kick-main {
            background: var(--slate-900) !important;
            color: #ffffff !important;
            border: none; border-radius: 20px;
            padding: 1.5rem 2rem; font-size: 1.3rem; font-weight: 800;
            width: 100%; transition: all 0.2s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            display: flex; align-items: center; justify-content: center;
        }
        .btn-kick-main:active { transform: scale(0.97); }

        .counter-display {
            font-size: 6.5rem; font-weight: 900; line-height: 1;
            color: var(--slate-900); letter-spacing: -3px;
            margin: 0.5rem 0;
        }

        .alert-urgent {
            background: #fff1f2; border: 2px solid #fecdd3;
            border-radius: 20px; color: #9f1239; padding: 1.25rem;
        }
    </style>

    <div class="kicks-container py-4 px-3">
        <div class="container-xl">
            
            {{-- HEADER --}}
            <header class="glass-panel p-3 d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center">
                    <div class="bg-dark text-white rounded-3 p-2 me-3">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h1 class="h4 fw-black mb-0 text-gradient">{{ __('Mouvements de bébé') }}</h1>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-dark rounded-pill fw-bold">
                    <i class="fas fa-times me-1"></i> Retour vers le dashboard
                </a>
            </header>

            <div class="row g-4">
                {{-- ZONE PRINCIPALE --}}
                <div class="col-lg-8">
                    <div class="glass-panel p-4 p-md-5 text-center">
                        
                        @if (! $session)
                            <div class="py-2">
                                <span class="badge-status badge-indigo mb-3">{{ __('Instructions') }}</span>
                                <h2 class="display-6 fw-black text-main mb-4">Prête pour votre session ?</h2>
                                <p class="fs-5 text-description mb-5">
                                    Allongez-vous confortablement et comptez <strong>10 mouvements</strong> sur une heure. 
                                    C'est un moment privilégié pour se connecter à bébé.
                                </p>
                                <div class="row justify-content-center">
                                    <div class="col-md-7">
                                        <form method="POST" action="{{ route('kicks.start') }}">
                                            @csrf
                                            <button type="submit" class="btn-kick-main">
                                                <i class="fas fa-play me-2"></i> {{ __('Démarrer le comptage') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <span class="badge-status badge-emerald mb-2">
                                <i class="fas fa-circle me-2"></i> {{ __('Session active') }}
                            </span>
                            
                            <div class="counter-display text-main">{{ $session->kick_count }}</div>
                            <p class="h5 fw-bold text-description mb-5 text-uppercase">Mouvements détectés</p>

                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <form method="POST" action="{{ route('kicks.increment') }}">
                                        @csrf
                                        <button type="submit" class="btn-kick-main py-4 mb-4">
                                            J'AI SENTI BÉBÉ !
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- CORRECTION ICI : Utilisation de optional() et vérification de la collection --}}
                            @if($session->kicks && $session->kicks->count() > 0)
                                <div class="border-top pt-4 mt-2">
                                    <div class="d-flex overflow-x-auto gap-2 pb-2" style="scrollbar-width: none;">
                                        @foreach($session->kicks->sortByDesc('created_at') as $kick)
                                            <span class="badge bg-white text-dark border-2 border py-2 px-3 rounded-pill fw-bold">
                                                {{ $kick->created_at->format('H:i') }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- ZONE LATERALE --}}
                <div class="col-lg-4">
                    <div class="alert-urgent shadow-sm mb-4">
                        <h6 class="fw-black text-uppercase mb-2"><i class="fas fa-heartbeat me-2"></i> Sécurité</h6>
                        <p class="small fw-bold mb-0">
                            Si vous sentez moins de 10 mouvements en 1h, contactez immédiatement votre maternité.
                        </p>
                    </div>

                    @if($session)
                        <div class="glass-panel p-3 d-flex justify-content-between align-items-center mb-4">
                            <div class="text-start">
                                <small class="text-muted d-block fw-bold">DURÉE</small>
                                <span class="fw-black text-main">{{ $session->created_at->diffForHumans(null, true) }}</span>
                            </div>
                            <form method="POST" action="{{ route('kicks.end') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold">Terminer</button>
                            </form>
                        </div>
                    @endif

                    @if(isset($previousSessions) && $previousSessions->count() > 0)
                        <div class="glass-panel p-4">
                            <h6 class="fw-black text-main text-uppercase mb-3">Sessions passées</h6>
                            @foreach($previousSessions->take(3) as $prev)
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="text-start">
                                        <small class="text-muted d-block fw-bold">{{ $prev->created_at->format('d/m') }}</small>
                                        <span class="fw-black text-main">{{ $prev->kick_count }} mouv.</span>
                                    </div>
                                    <i class="fas fa-check-circle text-emerald-500"></i>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>