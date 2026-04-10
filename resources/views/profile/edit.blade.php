<x-app-layout>
    <style>
        :root {
            --bg-main: #f1f5f9; 
            --glass-pure: #ffffff; 
            --slate-900: #0f172a; /* Noir profond pour le texte principal */
            --slate-600: #475569; /* Gris foncé pour les descriptions */
            --indigo-600: #4f46e5;
            --danger-red: #dc2626;
        }

        .profile-container { background-color: var(--bg-main); min-height: 100vh; font-family: 'Inter', sans-serif; }
        
        /* Titre et Header */
        .page-header { padding: 3rem 0; background: white; border-bottom: 1px solid #e2e8f0; margin-bottom: 3rem; }
        .text-black-bold { color: var(--slate-900); font-weight: 900; letter-spacing: -1px; }

        /* Cartes de section */
        .card-profile { 
            background: var(--glass-pure); 
            border-radius: 30px; 
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 2.5rem;
            padding: 2.5rem;
        }

        /* TYPOGRAPHIE ET VISIBILITÉ */
        .section-title { 
            font-size: 1.25rem; 
            font-weight: 900; 
            color: var(--slate-900); 
            text-transform: uppercase; 
            display: flex; 
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }
        .section-subtitle { color: var(--slate-600); font-size: 0.95rem; font-weight: 500; margin-bottom: 2rem; }

        /* FORMULAIRE ET ZONES DE TEXTE */
        label { 
            display: block;
            font-size: 0.85rem !important; 
            font-weight: 800 !important; 
            color: var(--slate-900) !important; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem !important;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100% !important;
            background: #f8fafc !important;
            border: 2px solid #e2e8f0 !important;
            border-radius: 16px !important;
            padding: 1rem 1.25rem !important;
            font-size: 1rem !important;
            font-weight: 600 !important;
            color: var(--slate-900) !important;
            transition: all 0.2s ease !important;
        }

        input:focus {
            background: #ffffff !important;
            border-color: var(--slate-900) !important;
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05) !important;
            outline: none !important;
        }

        /* Bouton de sauvegarde style "Apple" */
        .btn-save-custom {
            background: var(--slate-900) !important;
            color: white !important;
            padding: 1rem 2.5rem !important;
            border-radius: 16px !important;
            font-weight: 800 !important;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none !important;
            transition: all 0.2s !important;
            cursor: pointer;
            margin-top: 1rem;
        }
        .btn-save-custom:hover { transform: scale(1.02); background: #000 !important; }

        /* Status messages */
        .status-message { 
            background: #f0fdf4; 
            color: #166534; 
            padding: 1rem; 
            border-radius: 12px; 
            font-weight: 700; 
            margin-bottom: 1rem;
            border: 1px solid #bbf7d0;
        }

        .icon-accent { color: var(--indigo-600); font-size: 1.2rem; }
    </style>

    <div class="profile-container">
        
        {{-- HEADER ÉPURÉ --}}
        <div class="page-header">
            <div class="container-xl d-flex justify-content-between align-items-center px-4">
                <div>
                    <h1 class="text-black-bold h2 mb-0 text-uppercase">{{ __('Mon Compte') }}</h1>
                    <p class="text-muted fw-bold mb-0">{{ Auth::user()->name }} — {{ Auth::user()->email }}</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i> {{ __('Tableau de bord') }}
                </a>
            </div>
        </div>

        <div class="container-xl">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    {{-- SECTION 1 : INFOS --}}
                    <div class="card-profile animate__animated animate__fadeInUp">
                        <div class="section-title">
                            <i class="fas fa-user-circle icon-accent"></i>
                            {{ __('Informations Personnelles') }}
                        </div>
                        <p class="section-subtitle">{{ __('Mettez à jour le nom et l\'adresse email de votre compte.') }}</p>
                        
                        <div class="form-wrapper">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    {{-- SECTION 2 : MOT DE PASSE --}}
                    <div class="card-profile animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                        <div class="section-title">
                            <i class="fas fa-shield-alt icon-accent"></i>
                            {{ __('Sécurité du Compte') }}
                        </div>
                        <p class="section-subtitle">{{ __('Assurez-vous d\'utiliser un mot de passe long et aléatoire.') }}</p>
                        
                        <div class="form-wrapper">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    {{-- SECTION 3 : DANGER --}}
                    <div class="card-profile animate__animated animate__fadeInUp" style="animation-delay: 0.2s; border-left: 6px solid var(--danger-red);">
                        <div class="section-title text-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ __('Zone Critique') }}
                        </div>
                        <p class="section-subtitle">{{ __('Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées.') }}</p>
                        
                        <div class="form-wrapper">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Script pour forcer le style des boutons Breeze par défaut --}}
    <script>
        document.querySelectorAll('button[type="submit"]').forEach(btn => {
            if(!btn.classList.contains('btn-save-custom')) {
                btn.className = "btn-save-custom";
            }
        });
    </script>
</x-app-layout>