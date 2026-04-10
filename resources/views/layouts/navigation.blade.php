<style>
    /* Style spécifique pour la Navbar Premium */
    .navbar-custom {
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(15px);
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 0;
        transition: all 0.3s ease;
    }

    .navbar-brand span {
        font-weight: 900 !important;
        letter-spacing: -1px;
        text-transform: uppercase;
        font-size: 1.25rem !important;
        color: #0f172a !important;
    }

    /* Animation du logo */
    .brand-icon-box {
        background: #0f172a;
        width: 42px; height: 42px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        transition: transform 0.3s ease;
    }
    .navbar-brand:hover .brand-icon-box { transform: rotate(-10deg) scale(1.1); }

    /* Liens de navigation */
    .nav-link-flo {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 0.5rem 1rem !important;
        border-radius: 15px;
        transition: all 0.2s ease;
        color: #64748b !important; /* Gris ardoise */
        position: relative;
    }

    .nav-link-flo i {
        font-size: 1.1rem;
        margin-bottom: 4px;
        transition: transform 0.2s ease;
    }

    .nav-link-flo span {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* État Actif & Hover */
    .nav-link-flo:hover, .nav-link-flo.active {
        color: #0f172a !important;
        background: #f1f5f9;
    }
    
    .nav-link-flo.active i { transform: translateY(-2px); color: #4f46e5; }

    /* Dropdown Profile */
    .user-avatar-box {
        background: #0f172a;
        width: 35px; height: 35px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 800;
    }

    .dropdown-menu {
        border: 1px solid #e2e8f0 !important;
        border-radius: 20px !important;
        padding: 1rem !important;
        margin-top: 15px !important;
    }
    
    .dropdown-item {
        border-radius: 10px;
        padding: 0.6rem 1rem;
        font-weight: 600;
        font-size: 0.9rem;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container-xl px-4">
        {{-- LOGO --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <div class="brand-icon-box me-3 shadow-sm">
                <i class="fas fa-heart text-white"></i>
            </div>
            <span>MamanSuivi</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            {{-- MENU CENTRAL --}}
            <ul class="navbar-nav mx-auto">
                <li class="nav-item mx-1">
                    <a href="{{ route('dashboard') }}" class="nav-link-flo {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-th-large"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a href="{{ route('journal.edit') }}" class="nav-link-flo {{ request()->routeIs('journal.*') ? 'active' : '' }}">
                        <i class="fas fa-pen-nib"></i>
                        <span>Journal</span>
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a href="{{ route('kicks.show') }}" class="nav-link-flo {{ request()->routeIs('kicks.*') ? 'active' : '' }}">
                        <i class="fas fa-child"></i>
                        <span>Coups</span>
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a href="{{ route('contractions.show') }}" class="nav-link-flo {{ request()->routeIs('contractions.*') ? 'active' : '' }}">
                        <i class="fas fa-wave-square"></i>
                        <span>Contractions</span>
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a href="{{ route('checklists.index') }}" class="nav-link-flo {{ request()->routeIs('checklists.*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Valise</span>
                    </a>
                </li>
            </ul>

            {{-- PROFIL --}}
            <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-dark fw-bold px-0" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="user-avatar-box me-2 shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="d-none d-xl-inline">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-circle me-2 text-muted"></i> Mon Profil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('pregnancy.edit') }}">
                                <i class="fas fa-cog me-2 text-muted"></i> Paramètres
                            </a>
                        </li>
                        <li><hr class="dropdown-divider opacity-50"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-bold">
                                    <i class="fas fa-power-off me-2"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>