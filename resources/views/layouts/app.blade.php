<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MamanSuivi') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

        <!-- Custom Styles -->
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #831843 0%, #be185d 25%, #db2777 50%, #ec4899 75%, #f472b6 100%);
                background-attachment: fixed;
                min-height: 100vh;
                color: white;
            }

            .navbar-custom {
                background: rgba(255, 255, 255, 0.95) !important;
                backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(236, 72, 153, 0.2);
                box-shadow: 0 8px 32px rgba(236, 72, 153, 0.1);
            }

            .nav-link-flo {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 0.75rem !important;
                border-radius: 1rem;
                color: #6b7280 !important;
                transition: all 0.3s ease;
                text-decoration: none;
                position: relative;
                overflow: hidden;
            }

            .nav-link-flo::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(236, 72, 153, 0.1), transparent);
                transition: left 0.5s;
            }

            .nav-link-flo:hover::before {
                left: 100%;
            }

            .nav-link-flo.active {
                color: #ec4899 !important;
                background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(168, 85, 247, 0.1));
                box-shadow: 0 4px 15px rgba(236, 72, 153, 0.2);
            }

            .nav-link-flo.active svg {
                color: #ec4899;
                transform: scale(1.1);
            }

            .nav-link-flo:hover svg {
                transform: scale(1.1);
                transition: transform 0.3s ease;
            }

            .card-magic {
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                border: 2px solid rgba(236, 72, 153, 0.15);
                border-radius: 1.5rem;
                box-shadow: 0 20px 40px rgba(236, 72, 153, 0.08), 0 8px 16px rgba(0, 0, 0, 0.04);
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
            }

            .card-magic::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #ec4899, #f472b6, #a855f7);
                border-radius: 1.5rem 1.5rem 0 0;
            }

            .card-magic:hover {
                transform: translateY(-8px);
                box-shadow: 0 32px 64px rgba(236, 72, 153, 0.12), 0 16px 32px rgba(0, 0, 0, 0.06);
                border-color: rgba(236, 72, 153, 0.25);
            }

            /* Amélioration des contrastes de texte */
            .text-dark {
                color: #1a1a1a !important;
            }

            .text-muted {
                color: #374151 !important;
                font-weight: 500;
            }

            .text-primary {
                color: #dc2626 !important;
                font-weight: 600;
            }

            .text-success {
                color: #059669 !important;
                font-weight: 600;
            }

            .text-danger {
                color: #dc2626 !important;
                font-weight: 600;
            }

            /* Amélioration des badges */
            .badge {
                font-weight: 600;
                padding: 0.5rem 1rem;
                border-radius: 1rem;
                font-size: 0.875rem;
            }

            .badge.bg-success {
                background: linear-gradient(135deg, #059669, #10b981) !important;
                color: white !important;
            }

            .badge.bg-secondary {
                background: linear-gradient(135deg, #6b7280, #9ca3af) !important;
                color: white !important;
            }

            /* Amélioration des boutons */
            .btn-outline-pink {
                border: 2px solid #ec4899;
                color: #ec4899;
                background: transparent;
                font-weight: 600;
                padding: 0.5rem 1.5rem;
                border-radius: 1rem;
                transition: all 0.3s ease;
            }

            .btn-outline-pink:hover {
                background: linear-gradient(135deg, #ec4899, #f472b6);
                border-color: #ec4899;
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(236, 72, 153, 0.3);
            }

            /* Amélioration des inputs et éléments de formulaire */
            .form-control, .form-select {
                border: 2px solid rgba(236, 72, 153, 0.2);
                border-radius: 1rem;
                padding: 0.75rem 1rem;
                font-weight: 500;
                color: #1a1a1a;
                background: rgba(255, 255, 255, 0.9);
                transition: all 0.3s ease;
            }

            .form-control:focus, .form-select:focus {
                border-color: #ec4899;
                box-shadow: 0 0 0 0.2rem rgba(236, 72, 153, 0.15);
                background: white;
            }

            /* Amélioration des liens */
            a {
                text-decoration: none;
                transition: all 0.3s ease;
            }

            a:hover {
                text-decoration: none;
            }

            /* Amélioration des animations */
            .animate-fade-in {
                animation: fadeIn 0.8s ease-out;
            }

            .animate-fade-in-up {
                animation: fadeInUp 0.8s ease-out;
            }

            .animate-fade-in-left {
                animation: fadeInLeft 0.8s ease-out;
            }

            .animate-fade-in-right {
                animation: fadeInRight 0.8s ease-out;
            }

            .animate-slide-in {
                animation: slideIn 0.6s ease-out;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @keyframes fadeInLeft {
                from { opacity: 0; transform: translateX(-30px); }
                to { opacity: 1; transform: translateX(0); }
            }

            @keyframes fadeInRight {
                from { opacity: 0; transform: translateX(30px); }
                to { opacity: 1; transform: translateX(0); }
            }

            @keyframes slideIn {
                from { opacity: 0; transform: translateX(-100%); }
                to { opacity: 1; transform: translateX(0); }
            }

            /* Amélioration de l'espacement et de la hiérarchie */
            .section-spacing {
                margin-bottom: 3rem;
            }

            .card-spacing {
                margin-bottom: 2rem;
            }

            /* Amélioration des icônes */
            .icon-enhanced {
                transition: all 0.3s ease;
            }

            .icon-enhanced:hover {
                transform: scale(1.1);
                color: #ec4899 !important;
            }

            /* Amélioration des éléments interactifs */
            .interactive-element {
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .interactive-element:hover {
                transform: translateY(-2px);
            }

            /* Amélioration des ombres */
            .shadow-enhanced {
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1), 0 4px 10px rgba(0, 0, 0, 0.05);
            }

            .shadow-enhanced:hover {
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), 0 8px 16px rgba(0, 0, 0, 0.1);
            }

            .btn-magic {
                background: linear-gradient(135deg, #ec4899, #f472b6);
                border: none;
                border-radius: 1rem;
                color: white;
                font-weight: 600;
                padding: 0.75rem 1.5rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3);
            }

            .btn-magic:hover {
                background: linear-gradient(135deg, #db2777, #ec4899);
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(236, 72, 153, 0.4);
                color: white;
            }

            .badge-magic {
                background: linear-gradient(135deg, #a855f7, #ec4899);
                color: white;
                border-radius: 1rem;
                padding: 0.5rem 1rem;
                box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3);
            }

            .floating-elements {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: -1;
                overflow: hidden;
            }

            .floating-elements::before,
            .floating-elements::after {
                content: '';
                position: absolute;
                border-radius: 50%;
                background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(168, 85, 247, 0.1));
                animation: float 6s ease-in-out infinite;
            }

            .floating-elements::before {
                width: 300px;
                height: 300px;
                top: 10%;
                left: 10%;
                animation-delay: 0s;
            }

            .floating-elements::after {
                width: 200px;
                height: 200px;
                bottom: 20%;
                right: 15%;
                animation-delay: 3s;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(5deg); }
            }

            .pulse-magic {
                animation: pulseMagic 2s ease-in-out infinite;
            }

            @keyframes pulseMagic {
                0%, 100% {
                    box-shadow: 0 0 20px rgba(236, 72, 153, 0.3), 0 0 40px rgba(236, 72, 153, 0.1);
                }
                50% {
                    box-shadow: 0 0 30px rgba(236, 72, 153, 0.5), 0 0 60px rgba(236, 72, 153, 0.2);
                }
            }

            .text-gradient {
                background: linear-gradient(135deg, #ec4899, #f472b6, #a855f7);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .glass-effect {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .hover-lift:hover {
                transform: translateY(-5px) scale(1.02);
                transition: all 0.3s ease;
            }

            .hover-glow:hover {
                box-shadow: 0 0 30px rgba(168, 85, 247, 0.4);
                transition: all 0.3s ease;
            }

            .text-shadow {
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .gradient-border {
                position: relative;
                background: linear-gradient(45deg, #831843, #f472b6);
                padding: 3px;
                border-radius: 1rem;
            }

            .gradient-border::before {
                content: '';
                position: absolute;
                top: 3px;
                left: 3px;
                right: 3px;
                bottom: 3px;
                background: white;
                border-radius: calc(1rem - 3px);
                z-index: 1;
            }

            .gradient-border > * {
                position: relative;
                z-index: 2;
            }
        </style>
    </head>
    <body class="font-['Inter'] antialiased">
        <div class="floating-elements"></div>
        <div class="min-h-screen relative">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="relative z-10 py-4">
                    <div class="container-fluid px-4">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="relative z-10">
                {{ $slot }}
            </main>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
