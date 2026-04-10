<x-app-layout>
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(255, 255, 255, 0.6);
            --primary-grad: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --slate-900: #0f172a;
        }

        .dashboard-container {
            background: radial-gradient(circle at top right, #f8fafc, #eff6ff, #fdf2f8);
            min-height: 100vh;
            color: var(--slate-900);
        }

        /* Glassmorphism Core */
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08); }

        /* Typography & Accents */
        .display-huge { font-size: 4rem; font-weight: 900; line-height: 1; letter-spacing: -2px; }
        .text-gradient { background: var(--primary-grad); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        /* Timeline Medicale Stylisée */
        .timeline-container { position: relative; padding-left: 1.5rem; }
        .timeline-container::before {
            content: ''; position: absolute; left: 0; top: 5px; bottom: 5px;
            width: 3px; background: #e2e8f0; border-radius: 10px;
        }
        .timeline-dot {
            position: absolute; left: -6px; top: 8px;
            width: 15px; height: 15px; border-radius: 50%;
            background: var(--primary-grad); border: 3px solid white;
        }

        /* Hover Tool Buttons */
        .tool-link {
            text-decoration: none !important;
            display: flex; align-items: center;
            padding: 1.25rem; border-radius: 22px;
            background: white; border: 1px solid transparent;
            transition: all 0.3s ease;
        }
        .tool-link:hover { border-color: #6366f1; background: #f8faff; transform: scale(1.02); }

        .icon-box {
            width: 48px; height: 48px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-right: 1rem; flex-shrink: 0;
        }
    </style>

    <div class="dashboard-container py-5 px-3">
        <div class="container-xl">
            
            {{-- 1. TOP BAR --}}
            <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
                <div>
                    <h1 class="h3 fw-bold mb-1">Bienvenue, <span class="text-gradient">{{ Auth::user()->name }}</span> ✨</h1>
                    <p class="text-muted small fw-medium mb-0">{{ now()->translatedFormat('l d F Y') }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pregnancy.edit') }}" class="btn btn-white shadow-sm rounded-pill border px-3"><i class="fas fa-cog text-muted"></i></a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-white shadow-sm rounded-pill border px-4 fw-bold small">Mon Profil</a>
                </div>
            </div>

            @if ($pregnancy && $pregnancy->last_menstruation_date)
                <div class="row g-4">
                    
                    {{-- 2. LEFT COLUMN (Metrics & Journal) --}}
                    <div class="col-lg-8">
                        <div class="row g-4">
                            {{-- Age Card --}}
                            <div class="col-md-6">
                                <div class="glass-card p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-indigo-50 text-indigo-600 rounded-pill px-3 py-2">Âge Gestationnel</span>
                                        <i class="fas fa-calendar-alt text-indigo-200 fs-4"></i>
                                    </div>
                                    <div class="display-huge text-slate-900">{{ $gestationalWeeks ?? '—' }} <span class="fs-2 text-muted fw-bold">SA</span></div>
                                    <p class="text-muted small mt-3 mb-0">DDR : <strong>{{ $pregnancy->last_menstruation_date?->format('d/m/Y') }}</strong></p>
                                </div>
                            </div>

                            {{-- Term Card --}}
                            <div class="col-md-6">
                                <div class="glass-card p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-rose-50 text-rose-600 rounded-pill px-3 py-2">Compte à rebours</span>
                                        <i class="fas fa-hourglass-start text-rose-200 fs-4"></i>
                                    </div>
                                    <div class="display-huge text-slate-900">{{ $daysUntilDue ?? '—' }} <span class="fs-2 text-muted fw-bold">Jours</span></div>
                                    <p class="text-muted small mt-3 mb-0">Terme : <strong>{{ $pregnancy->due_date?->format('d/m/Y') }}</strong></p>
                                </div>
                            </div>

                            {{-- Baby Status (Fruit) --}}
                            @if ($education)
                            <div class="col-12">
                                <div class="glass-card p-4 bg-gradient-to-br from-white to-blue-50 border-0">
                                    <div class="row align-items-center">
                                        <div class="col-md-9">
                                            <h4 class="fw-black mb-2 text-gradient">Cette semaine, votre bébé a la taille d'une {{ $education['fruit'] }} !</h4>
                                            <p class="text-muted mb-0 small">{{ $education['description'] }}</p>
                                        </div>
                                        <div class="col-md-3 text-end d-none d-md-block">
                                            <span class="display-4 opacity-50">👶</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            {{-- Journal Grid --}}
                            <div class="col-12">
                                <div class="glass-card p-4">
                                    <h5 class="fw-bold mb-4">Mon Journal Quotidien</h5>
                                    <div class="row g-3">
                                        @php
                                            $logs = [
                                                ['icon' => 'weight', 'bg' => 'bg-rose-50', 'text' => 'text-rose-500', 'label' => 'Poids'],
                                                ['icon' => 'droplet', 'bg' => 'bg-blue-50', 'text' => 'text-blue-500', 'label' => 'Hydratation'],
                                                ['icon' => 'stethoscope', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-500', 'label' => 'Symptômes'],
                                            ];
                                        @endphp
                                        @foreach($logs as $log)
                                        <div class="col-4 text-center">
                                            <a href="{{ route('journal.edit') }}" class="text-decoration-none">
                                                <div class="icon-box {{ $log['bg'] }} {{ $log['text'] }} mx-auto mb-2 shadow-sm border border-white">
                                                    <i class="fas fa-{{ $log['icon'] }}"></i>
                                                </div>
                                                <span class="small fw-bold text-slate-700">{{ $log['label'] }}</span>
                                            </a>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. RIGHT COLUMN (Timeline & Tools) --}}
                    <div class="col-lg-4">
                        <div class="d-flex flex-column gap-4 h-100">
                            
                            {{-- Medical Timeline --}}
                            <div class="glass-card p-4 flex-grow-1">
                                <h5 class="fw-bold mb-4 d-flex align-items-center">
                                    <i class="fas fa-calendar-check text-indigo-500 me-2"></i> Calendrier
                                </h5>
                                <div class="timeline-container">
                                    @foreach ($medicalCalendar as $event)
                                        <div class="position-relative pb-4">
                                            <div class="timeline-dot"></div>
                                            <div class="ps-3">
                                                <span class="text-muted fw-bold x-small" style="font-size: 0.7rem;">{{ $event['date']->format('d M Y') }}</span>
                                                <h6 class="fw-bold mb-0 text-slate-800 small">{{ $event['label'] }}</h6>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Optimized Tools --}}
                            <div class="glass-card p-4">
                                <h5 class="fw-bold mb-3">Outils de fin de grossesse</h5>
                                <div class="d-flex flex-column gap-2">
                                    <a href="{{ route('kicks.show') }}" class="tool-link shadow-sm">
                                        <div class="icon-box bg-rose-50 text-rose-500"><i class="fas fa-bolt"></i></div>
                                        <div>
                                            <h6 class="fw-bold mb-0 small">Coups de pied</h6>
                                            <p class="text-muted x-small mb-0">Compteur de mouvements</p>
                                        </div>
                                    </a>
                                    <a href="{{ route('contractions.show') }}" class="tool-link shadow-sm">
                                        <div class="icon-box bg-indigo-50 text-indigo-500"><i class="fas fa-stopwatch"></i></div>
                                        <div>
                                            <h6 class="fw-bold mb-0 small">Contractions</h6>
                                            <p class="text-muted x-small mb-0">Règle 5-1-1 & Chrono</p>
                                        </div>
                                    </a>
                                    <a href="{{ route('checklists.index') }}" class="tool-link shadow-sm">
                                        <div class="icon-box bg-emerald-50 text-emerald-500"><i class="fas fa-clipboard-check"></i></div>
                                        <div>
                                            <h6 class="fw-bold mb-0 small">Ma Valise</h6>
                                            <p class="text-muted x-small mb-0">Check-list maternité</p>
                                        </div>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @else
                {{-- Empty State --}}
                <div class="glass-card p-5 text-center mt-5">
                    <div class="display-1 mb-4">👶</div>
                    <h2 class="fw-black mb-3">Prête à commencer ?</h2>
                    <p class="text-muted mb-4">Configurez votre suivi pour voir apparaître votre progression et vos outils.</p>
                    <a href="{{ route('pregnancy.edit') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">Configurer ma grossesse</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>