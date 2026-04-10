<x-app-layout>
    <style>
        :root {
            --bg-main: #f1f5f9; 
            --glass-pure: rgba(255, 255, 255, 1); 
            --glass-border: #cbd5e1; 
            --slate-900: #0f172a;
            --slate-600: #475569;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }

        .settings-container { background-color: var(--bg-main); min-height: 100vh; color: var(--slate-900); font-family: 'Inter', sans-serif; }
        .glass-panel { background: var(--glass-pure); border: 2px solid var(--glass-border); border-radius: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .text-gradient { background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; letter-spacing: -1px; }
        .section-icon { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); font-size: 1.5rem; }
        
        .input-group-custom { background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 20px; padding: 1.5rem; transition: all 0.2s ease; }
        .input-group-custom:focus-within { border-color: var(--slate-900); background: #ffffff; }
        
        .btn-save-black { background-color: var(--slate-900) !important; color: #ffffff !important; border: none; border-radius: 20px; padding: 1rem 2.5rem; font-size: 1.1rem; font-weight: 800; transition: all 0.2s ease; box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2); }
        .btn-save-black:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.3); }
        
        /* Override des styles Breeze pour matcher le design */
        input[type="date"], input[type="text"], input[type="number"] {
            border: 2px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 0.75rem !important;
            margin-top: 0.5rem !important;
        }
        input:focus {
            border-color: var(--slate-900) !important;
            ring-color: var(--slate-900) !important;
        }
    </style>

    <div class="settings-container py-5 px-3">
        <div class="container-xl" style="max-width: 800px;">
            
            {{-- HEADER --}}
            <header class="glass-panel p-4 d-flex align-items-center justify-content-between mb-5 animate__animated animate__fadeIn">
                <div class="d-flex align-items-center">
                    <div class="section-icon bg-dark text-white me-4">
                        <i class="fas fa-cog"></i>
                    </div>
                    <div>
                        <h1 class="h2 fw-black mb-1 text-gradient text-uppercase tracking-tighter">{{ __('Paramètres') }}</h1>
                        <p class="text-muted small fw-bold mb-0 text-uppercase tracking-widest">{{ __('Suivi de Grossesse') }}</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-dark fw-bold rounded-pill px-4 border-2">
                    <i class="fas fa-times me-2"></i> {{ __('Dashboard') }}
                </a>
            </header>

            {{-- FORM CARD --}}
            <div class="glass-panel p-4 p-md-5 animate__animated animate__fadeInUp">
                <form method="POST" action="{{ route('pregnancy.update') }}" class="row g-4">
                    @csrf

                    <div class="col-12">
                        <h5 class="fw-black text-uppercase small tracking-widest mb-4 text-muted border-bottom pb-2">
                            <i class="fas fa-calendar-alt me-2"></i> {{ __('Dates Clés') }}
                        </h5>
                    </div>

                    <div class="col-md-6">
                        <div class="input-group-custom">
                            <x-input-label for="last_menstruation_date" class="fw-bold text-dark mb-0" :value="__('Date des dernières règles (DDR)')" />
                            <x-text-input id="last_menstruation_date" type="date" name="last_menstruation_date"
                                          class="block w-full border-0 bg-transparent"
                                          :value="old('last_menstruation_date', optional($pregnancy->last_menstruation_date)->toDateString())" />
                            <x-input-error :messages="$errors->get('last_menstruation_date')" class="mt-2" />
                            <p class="mt-2 text-xs text-muted mb-0 italic">
                                <i class="fas fa-info-circle me-1"></i> {{ __('La DPA sera calculée automatiquement (+280 jours).') }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="input-group-custom h-100">
                            <x-input-label for="due_date" class="fw-bold text-dark mb-0" :value="__('Date prévue d\'accouchement (DPA)')" />
                            <x-text-input id="due_date" type="date" name="due_date"
                                          class="block w-full border-0 bg-transparent"
                                          :value="old('due_date', optional($pregnancy->due_date)->toDateString())" />
                            <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                        </div>
                    </div>

                    <div class="col-12 mt-5">
                        <h5 class="fw-black text-uppercase small tracking-widest mb-4 text-muted border-bottom pb-2">
                            <i class="fas fa-baby me-2"></i> {{ __('Le Bébé') }}
                        </h5>
                    </div>

                    <div class="col-12">
                        <div class="input-group-custom">
                            <x-input-label for="baby_name" class="fw-bold text-dark mb-0" :value="__('Prénom du bébé (optionnel)')" />
                            <x-text-input id="baby_name" type="text" name="baby_name" placeholder="Ex: Liam, Chloé..."
                                          class="block w-full border-0 bg-transparent"
                                          :value="old('baby_name', $pregnancy->baby_name)" />
                            <x-input-error :messages="$errors->get('baby_name')" class="mt-2" />
                        </div>
                    </div>

                    <div class="col-12 mt-5">
                        <h5 class="fw-black text-uppercase small tracking-widest mb-4 text-muted border-bottom pb-2">
                            <i class="fas fa-weight me-2"></i> {{ __('Morphologie & Santé') }}
                        </h5>
                    </div>

                    <div class="col-md-6">
                        <div class="input-group-custom">
                            <x-input-label for="pre_pregnancy_weight" class="fw-bold text-dark mb-0" :value="__('Poids initial (kg)')" />
                            <x-text-input id="pre_pregnancy_weight" type="number" step="0.1" name="pre_pregnancy_weight"
                                          class="block w-full border-0 bg-transparent font-monospace"
                                          :value="old('pre_pregnancy_weight', $pregnancy->pre_pregnancy_weight)" />
                            <x-input-error :messages="$errors->get('pre_pregnancy_weight')" class="mt-2" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="input-group-custom">
                            <x-input-label for="pre_pregnancy_height" class="fw-bold text-dark mb-0" :value="__('Taille initiale (cm)')" />
                            <x-text-input id="pre_pregnancy_height" type="number" step="0.5" name="pre_pregnancy_height"
                                          class="block w-full border-0 bg-transparent font-monospace"
                                          :value="old('pre_pregnancy_height', $pregnancy->pre_pregnancy_height)" />
                            <x-input-error :messages="$errors->get('pre_pregnancy_height')" class="mt-2" />
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="input-group-custom border-danger bg-light-danger">
                            <x-input-label for="emergency_phone" class="fw-bold text-danger mb-0" :value="__('Numéro des urgences / maternité')" />
                            <x-text-input id="emergency_phone" type="text" name="emergency_phone"
                                          placeholder="+237 ..."
                                          class="block w-full border-0 bg-transparent fw-bold"
                                          :value="old('emergency_phone', $pregnancy->emergency_phone)" />
                            <x-input-error :messages="$errors->get('emergency_phone')" class="mt-2" />
                            <p class="mt-2 text-xs text-muted mb-0">
                                <i class="fas fa-phone-alt me-1"></i> {{ __('Sera affiché lors d\'une alerte de contractions (règle 5-1-1).') }}
                            </p>
                        </div>
                    </div>

                    {{-- SUBMIT --}}
                    <div class="col-12 text-center mt-5">
                        <button type="submit" class="btn-save-black">
                            <i class="fas fa-check-circle me-2"></i> {{ __('Enregistrer les paramètres') }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>