<x-app-layout>
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.95); /* Plus opaque pour la lecture */
            --glass-border: #e2e8f0;
            --primary-grad: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); /* Couleurs plus sombres pour contraste */
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --slate-600: #475569;
        }

        .journal-container {
            background: #f1f5f9; /* Fond plus neutre pour faire ressortir les cartes */
            min-height: 100vh;
        }

        .glass-panel {
            background: var(--glass);
            border: 2px solid var(--glass-border); /* Bordure plus épaisse */
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        /* Badges Haute Visibilité */
        .badge-status {
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 8px 16px;
            border-radius: 12px;
            border: 2px solid transparent;
        }

        .badge-indigo { background: #eef2ff; color: #4338ca; border-color: #c7d2fe; }
        .badge-rose { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
        .badge-emerald { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }

        /* Typographie Renforcée */
        h1, h2, h3, h5 { color: var(--slate-900); letter-spacing: -0.02em; }
        .text-muted { color: var(--slate-600) !important; font-weight: 500; }
        
        /* Formulaire Ultra-Lisible */
        .form-label-custom {
            font-weight: 700;
            color: var(--slate-800);
            margin-bottom: 0.75rem;
            display: block;
            font-size: 1.1rem;
        }

        .form-control {
            border: 2px solid #cbd5e1;
            border-radius: 16px;
            padding: 1.25rem;
            font-size: 1.1rem;
            color: var(--slate-900);
            font-weight: 500;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .section-icon {
            width: 56px; height: 56px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        .btn-save {
            background: var(--slate-900); /* Noir pour un contraste maximal sur le bouton d'action */
            color: white;
            border-radius: 18px;
            padding: 1.25rem 4rem;
            font-size: 1.2rem;
            font-weight: 800;
            transition: all 0.2s;
            border: none;
        }

        .btn-save:hover { background: #000; transform: scale(1.02); color: white; }
    </style>

    <div class="journal-container py-5">
        <div class="container-xl">
            
            {{-- Header --}}
            <div class="glass-panel p-4 mb-5">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center">
                        <div class="section-icon bg-dark text-white me-4">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div>
                            <h1 class="h2 fw-black mb-0">{{ __("Journal de bord") }}</h1>
                            <span class="badge-status badge-indigo d-inline-block mt-2">
                                <i class="fas fa-calendar-day me-2"></i> {{ $day->translatedFormat('l d F Y') }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-dark fw-bold rounded-pill px-4">
                        <i class="fas fa-chevron-left me-2"></i> {{ __('Retour au Dashboard') }}
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('journal.update', $day->format('Y-m-d')) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    {{-- Colonne Principale --}}
                    <div class="col-lg-8">
                        <div class="glass-panel p-4 p-md-5">
                            
                            {{-- Poids --}}
                            <div class="mb-5">
                                <label for="weight" class="form-label-custom">
                                    <span class="badge-status badge-rose me-2"><i class="fas fa-weight"></i></span> 
                                    {{ __('Votre poids aujourd\'hui') }}
                                </label>
                                <div class="input-group input-group-lg">
                                    <input type="number" step="0.1" class="form-control" id="weight" name="weight" placeholder="Ex: 65.5" value="{{ old('weight', $journal->weight ?? '') }}">
                                    <span class="input-group-text bg-white border-2 border-start-0 fw-bold text-slate-800" style="border-radius: 0 16px 16px 0;">KG</span>
                                </div>
                            </div>

                            {{-- Symptômes --}}
                            <div class="mb-4">
                                <label for="symptoms" class="form-label-custom">
                                    <span class="badge-status badge-indigo me-2"><i class="fas fa-heartbeat"></i></span> 
                                    {{ __('Symptômes et ressentis physiques') }}
                                </label>
                                <textarea class="form-control shadow-sm" id="symptoms" name="symptoms" rows="6" placeholder="{{ __('Comment vous sentez-vous physiquement ?') }}">{{ old('symptoms', $journal->symptoms ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Colonne Secondaire --}}
                    <div class="col-lg-4">
                        <div class="d-flex flex-column gap-4">
                            
                            {{-- Hydratation --}}
                            <div class="glass-panel p-4">
                                <label for="hydration" class="form-label-custom">
                                    <span class="badge-status badge-indigo me-2"><i class="fas fa-tint"></i></span> 
                                    {{ __('Hydratation') }}
                                </label>
                                <textarea class="form-control" id="hydration" name="hydration" rows="3" placeholder="{{ __('Eau, thé, jus...') }}">{{ old('hydration', $journal->hydration ?? '') }}</textarea>
                            </div>

                            {{-- Notes --}}
                            <div class="glass-panel p-4 flex-grow-1">
                                <label for="notes" class="form-label-custom">
                                    <span class="badge-status badge-emerald me-2"><i class="fas fa-sticky-note"></i></span> 
                                    {{ __('Notes personnelles') }}
                                </label>
                                <textarea class="form-control" id="notes" name="notes" rows="8" placeholder="{{ __('Pensées, émotions, moments clés...') }}">{{ old('notes', $journal->notes ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Bouton Fixe ou Centré --}}
                    <div class="col-12 text-center mt-5 mb-5">
                        <button type="submit" class="btn btn-save shadow-lg">
                            <i class="fas fa-check-circle me-2"></i> {{ __('Enregistrer les modifications') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>