<x-app-layout>
    <style>
        :root {
            --bg-main: #f1f5f9; 
            --glass-pure: rgba(255, 255, 255, 1); 
            --glass-border: #cbd5e1; 
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --slate-600: #475569;
            --indigo-700: #4338ca;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }

        .contractions-container { background-color: var(--bg-main); min-height: 100vh; color: var(--slate-900); font-family: 'Inter', sans-serif; }
        .glass-panel { background: var(--glass-pure); border: 2px solid var(--glass-border); border-radius: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; }
        .text-gradient { background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; letter-spacing: -1px; }
        .section-icon { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); font-size: 1.5rem; }
        .badge-v2 { font-size: 0.85rem; font-weight: 800; text-transform: uppercase; padding: 10px 20px; border-radius: 12px; display: inline-flex; align-items: center; border: 2px solid transparent; }
        .badge-v2-emerald { background-color: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        .badge-v2-red { background-color: #fff1f2; color: #9f1239; border-color: #fecdd3; }
        .timer-display { font-size: 6rem; font-weight: 900; line-height: 1; color: var(--slate-900); letter-spacing: -4px; margin: 1.5rem 0; }
        .stat-card-v2 { background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 20px; padding: 1.5rem; text-align: center; }
        .stat-label-v2 { font-size: 0.8rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase; margin-bottom: 0.5rem; display: block; }
        .stat-value-v2 { font-size: 2.5rem; font-weight: 900; color: var(--slate-900); line-height: 1; }
        .btn-action-black { background-color: var(--slate-900) !important; color: #ffffff !important; border: none; border-radius: 20px; padding: 1.5rem 2rem; font-size: 1.3rem; font-weight: 800; width: 100%; transition: all 0.2s ease; box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2); display: flex; align-items: center; justify-content: center; }
        .btn-action-black:hover { background-color: #000 !important; transform: translateY(-2px); }
        .btn-secondary-outline { background: transparent; color: var(--slate-700); border: 2px solid var(--glass-border); border-radius: 16px; padding: 1rem; font-weight: 700; width: 100%; margin-top: 10px; }
        .log-row-v2 { padding: 1.25rem; border-bottom: 2px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
        .log-time { font-weight: 800; color: var(--slate-900); font-size: 1.1rem; }
        .log-duration { font-weight: 900; color: var(--indigo-700); font-size: 1.4rem; }
    </style>

    <div class="contractions-container py-5 px-3">
        <div class="container-xl">
            {{-- HEADER --}}
            <header class="glass-panel p-4 d-flex align-items-center justify-content-between mb-5">
                <div class="d-flex align-items-center">
                    <div class="section-icon bg-dark text-white me-4">
                        <i class="fas fa-stopwatch"></i>
                    </div>
                    <div>
                        <h1 class="h2 fw-black mb-1 text-gradient">{{ __('Contractions') }}</h1>
                        <p class="text-muted small fw-bold mb-0 text-uppercase">{{ __('Suivi du travail — Règle 5-1-1') }}</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-dark fw-bold rounded-pill px-4 border-2">
                    <i class="fas fa-arrow-left me-2"></i> {{ __('Retour') }}
                </a>
            </header>

            {{-- ALERTE 5-1-1 --}}
            @if ($alert511)
                <div class="glass-panel p-4 mb-5 border-2 border-danger animate__animated animate__headShake" style="background-color: #fff1f2;">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-4 shadow" style="width: 48px; height: 48px;">
                            <i class="fas fa-exclamation-triangle fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-black text-danger mb-1">{{ __('TRAVAIL ACTIF PROBABLE (5-1-1)') }}</h5>
                            <p class="small mb-0 fw-bold text-danger">
                                {{ __('Appelez votre maternité : ') }} <strong>{{ $pregnancy->emergency_phone ?? 'Urgence' }}</strong>
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="glass-panel p-4 p-md-5 text-center h-100">
                        @if (! $isSessionActive)
                            <div class="py-5">
                                <i class="fas fa-clock text-muted opacity-20 mb-4" style="font-size: 5rem;"></i>
                                <h2 class="display-6 fw-black mb-4">{{ __("Prête à chronométrer ?") }}</h2>
                                <form method="POST" action="{{ route('contractions.record') }}">
                                    @csrf
                                    <button type="submit" class="btn-action-black shadow-lg">
                                        <i class="fas fa-play me-3"></i> {{ __('Démarrer une session') }}
                                    </button>
                                </form>
                            </div>
                        @else
                            {{-- Stats --}}
                            <div class="row g-3 mb-5">
                                <div class="col-4">
                                    <div class="stat-card-v2">
                                        <span class="stat-label-v2">{{ __('Total') }}</span>
                                        <span class="stat-value-v2">{{ $session->contractions()->whereNotNull('ended_at')->count() }}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-card-v2">
                                        <span class="stat-label-v2">{{ __('Intervalle') }}</span>
                                        <span class="stat-value-v2 text-primary">{{ $averageInterval ?? '—' }}<small class="fs-6">m</small></span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-card-v2">
                                        <span class="stat-label-v2">{{ __('Durée moy.') }}</span>
                                        <span class="stat-value-v2 text-primary">{{ $averageDuration ?? '—' }}<small class="fs-6">s</small></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Timer display --}}
                            @if($currentContraction)
                                <div class="py-3 animate__animated animate__pulse animate__infinite">
                                    <span class="badge-v2 badge-v2-red mb-3">
                                        <i class="fas fa-tint me-2"></i> {{ __('Contraction en cours') }}
                                    </span>
                                    <div class="timer-display" id="current-timer">00:00</div>
                                    <p class="text-muted fw-bold">Débutée à {{ $currentContraction->started_at->format('H:i') }}</p>
                                </div>
                            @else
                                <div class="py-3 mt-3">
                                    <span class="badge-v2 badge-v2-emerald mb-3">
                                        <i class="fas fa-check-circle me-2"></i> {{ __('En attente') }}
                                    </span>
                                    <div class="timer-display text-muted opacity-50">--:--</div>
                                </div>
                            @endif

                            <div class="row justify-content-center mt-4">
                                <div class="col-md-9">
                                    <form method="POST" action="{{ route('contractions.record') }}">
                                        @csrf
                                        <button type="submit" class="btn-action-black py-4 mb-4 {{ $currentContraction ? 'bg-danger' : '' }}">
                                            @if($currentContraction)
                                                <i class="fas fa-stop-circle me-3"></i> {{ __('ARRÊTER') }}
                                            @else
                                                <i class="fas fa-plus-circle me-3"></i> {{ __('NOUVELLE CONTRACTION') }}
                                            @endif
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="{{ route('contractions.end') }}" onsubmit="return confirm('Terminer définitivement cette session ?')">
                                        @csrf
                                        <button type="submit" class="btn-secondary-outline">
                                            {{ __('Terminer la session') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Historique --}}
                <div class="col-lg-4">
                    <div class="glass-panel p-4 h-100">
                        <h5 class="fw-black mb-4"><i class="fas fa-list-ul me-2"></i> {{ __('Historique') }}</h5>
                        <div class="log-container-v2">
                            @php 
                                $history = $session ? $session->contractions()->whereNotNull('ended_at')->orderBy('started_at', 'desc')->take(10)->get() : collect(); 
                            @endphp

                            @forelse($history as $c)
                                <div class="log-row-v2 animate__animated animate__fadeIn">
                                    <div>
                                        <div class="log-time">{{ $c->started_at->format('H:i:s') }}</div>
                                        <div class="log-meta text-muted small">{{ $c->started_at->diffForHumans() }}</div>
                                    </div>
                                    <div class="text-end">
                                        <span class="log-duration">{{ $c->duration_seconds }}s</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 opacity-40">
                                    <p class="small fw-bold">{{ __('Aucune contraction enregistrée') }}</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        @if(isset($currentContraction) && $currentContraction)
            const startTime = new Date('{{ $currentContraction->started_at->toISOString() }}');
            function updateTimer() {
                const now = new Date();
                const diff = Math.floor((now - startTime) / 1000);
                const mins = String(Math.floor(diff / 60)).padStart(2, '0');
                const secs = String(diff % 60).padStart(2, '0');
                const timerEl = document.getElementById('current-timer');
                if(timerEl) timerEl.textContent = `${mins}:${secs}`;
            }
            setInterval(updateTimer, 1000);
            updateTimer();
        @endif
    </script>
</x-app-layout>