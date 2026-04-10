<x-app-layout>
    <style>
        :root {
            --bg-main: #f1f5f9; 
            --glass-pure: rgba(255, 255, 255, 1); 
            --glass-border: #cbd5e1; 
            --slate-900: #0f172a;
            --slate-600: #475569;
            --indigo-700: #4338ca;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }

        .checklist-container { background-color: var(--bg-main); min-height: 100vh; color: var(--slate-900); font-family: 'Inter', sans-serif; }
        .glass-panel { background: var(--glass-pure); border: 2px solid var(--glass-border); border-radius: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .text-gradient { background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; letter-spacing: -1px; }
        .section-icon { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); font-size: 1.5rem; }
        
        .stat-card-v2 { background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 20px; padding: 1.5rem; text-align: center; height: 100%; }
        .stat-label-v2 { font-size: 0.8rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase; margin-bottom: 0.5rem; display: block; }
        .stat-value-v2 { font-size: 2.5rem; font-weight: 900; color: var(--slate-900); line-height: 1; }
        
        .btn-action-black { background-color: var(--slate-900) !important; color: #ffffff !important; border: none; border-radius: 20px; padding: 1.2rem 2rem; font-size: 1.1rem; font-weight: 800; transition: all 0.2s ease; box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2); display: inline-flex; align-items: center; justify-content: center; min-width: 280px; }
        .btn-action-black:hover { transform: translateY(-2px); background-color: #000 !important; }

        .custom-check-v2 { width: 26px; height: 26px; border-radius: 8px; border: 2px solid var(--glass-border); cursor: pointer; accent-color: var(--slate-900); margin-top: 2px; }
        .category-header { border-bottom: 2px solid #f1f5f9; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .item-row { padding: 0.75rem; border-radius: 16px; transition: all 0.2s; border: 1px solid transparent; }
        .item-row:hover { background: #f8fafc; border-color: var(--glass-border); }
        .strikethrough { text-decoration: line-through; opacity: 0.5; font-weight: 500 !important; }
    </style>

    <div class="checklist-container py-5 px-3">
        <div class="container-xl">
            
            <header class="glass-panel p-4 d-flex align-items-center justify-content-between mb-5">
                <div class="d-flex align-items-center">
                    <div class="section-icon bg-dark text-white me-4">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div>
                        <h1 class="h2 fw-black mb-1 text-gradient text-uppercase tracking-tighter">{{ __('Ma Valise') }}</h1>
                        <p class="text-muted small fw-bold mb-0 text-uppercase tracking-widest">{{ __('Check-list Maternité') }}</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-dark fw-bold rounded-pill px-4 border-2">
                    <i class="fas fa-arrow-left me-2"></i> {{ __('Retour') }}
                </a>
            </header>

            @php
                $allItems = collect();
                foreach ($items as $group) { $allItems = $allItems->merge($group); }
                $total = $allItems->count();
                $done = $allItems->where('is_checked', true)->count(); 
                $percent = $total ? (int)round(($done / $total) * 100) : 0;
            @endphp

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stat-card-v2">
                        <span class="stat-label-v2">{{ __('Articles total') }}</span>
                        <span class="stat-value-v2">{{ $total }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-v2">
                        <span class="stat-label-v2 text-success">{{ __('Déjà prêts') }}</span>
                        <span class="stat-value-v2 text-success">{{ $done }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-v2">
                        <span class="stat-label-v2">{{ __('Complété') }}</span>
                        <span class="stat-value-v2 text-gradient">{{ $percent }}%</span>
                    </div>
                </div>
            </div>

            {{-- DÉBUT DU FORMULAIRE : STRICTEMENT POST --}}
            <form method="POST" action="{{ route('checklists.update') }}">
                @csrf
                {{-- AUCUNE MÉTHODE PUT ICI --}}

                <div class="row g-4">
                    @foreach($categories as $key => $cat)
                        <div class="col-lg-6">
                            <div class="glass-panel p-4 h-100">
                                <div class="category-header d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-3 p-2 me-3 shadow-sm">
                                        <i class="fas {{ $cat['icon'] }} fa-fw"></i>
                                    </div>
                                    <h5 class="fw-black mb-0 text-uppercase small tracking-tighter">{{ $cat['title'] }}</h5>
                                </div>

                                <div class="checklist-items">
                                    @foreach($items->where('category', $key) as $item)
                                        <div class="item-row d-flex align-items-start mb-2">
                                            <div class="pt-1">
                                                <input type="checkbox" 
                                                       name="items[{{ $item->id }}]" 
                                                       value="1" 
                                                       {{ $item->is_checked ? 'checked' : '' }}
                                                       class="custom-check-v2 shadow-sm">
                                            </div>
                                            <div class="ms-3">
                                                <span class="fw-bold d-block {{ $item->is_checked ? 'strikethrough text-muted' : 'text-dark' }}">
                                                    {{ $item->name }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-5 mb-5 pb-5">
                    <button type="submit" class="btn-action-black">
                        <i class="fas fa-save me-3"></i> {{ __('ENREGISTRER MA LISTE') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>