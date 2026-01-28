<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Mini Blog - @yield('title', 'Accueil')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Design Glassmorphism épuré - Couleurs douces */
            * {
                transition: all 0.3s ease;
            }
            
            body {
                background: linear-gradient(135deg, #f5f7fa 0%, #f0f3f8 100%);
                min-height: 100vh;
                position: relative;
                overflow-x: hidden;
            }
            
            /* Effet de fond subtil */
            body::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: radial-gradient(ellipse at 20% 50%, rgba(229, 231, 235, 0.3) 0%, transparent 50%),
                            radial-gradient(ellipse at 80% 80%, rgba(243, 232, 255, 0.2) 0%, transparent 50%);
                pointer-events: none;
                z-index: -1;
            }
            
            /* Glassmorphism effect - Plus blanc */
            .glass {
                background: rgba(255, 255, 255, 0.85) !important;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(229, 231, 235, 0.5);
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            }
            
            .glass-light {
                background: rgba(255, 255, 255, 0.8) !important;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(229, 231, 235, 0.4);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            }
            
            /* Hover effect pour les cartes */
            .card-hover {
                transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
            }
            
            .card-hover:hover {
                transform: translateY(-6px);
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
            }
            
            /* Boutons avec style doux */
            .btn-glass {
                background: linear-gradient(135deg, #e8f0f7 0%, #f0f4f8 100%);
                color: #5b7c99;
                border: 1px solid rgba(139, 152, 170, 0.2);
                border-radius: 12px;
                padding: 10px 20px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 2px 8px rgba(139, 152, 170, 0.1);
            }
            
            .btn-glass:hover {
                background: linear-gradient(135deg, #dce8f2 0%, #e8eff6 100%);
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(139, 152, 170, 0.15);
                color: #4a6584;
            }
            
            .btn-glass-secondary {
                background: rgba(255, 255, 255, 0.6);
                color: #7c8fa8;
                border: 1px solid rgba(139, 152, 170, 0.15);
                border-radius: 12px;
                padding: 10px 20px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            
            .btn-glass-secondary:hover {
                background: rgba(255, 255, 255, 0.8);
                border-color: rgba(139, 152, 170, 0.3);
                transform: translateY(-2px);
            }
            
            /* Input styles */
            .input-glass {
                background: rgba(255, 255, 255, 0.7) !important;
                border: 1px solid rgba(139, 152, 170, 0.2) !important;
                border-radius: 12px !important;
                color: #333 !important;
                backdrop-filter: blur(10px);
            }
            
            .input-glass::placeholder {
                color: rgba(0, 0, 0, 0.3);
            }
            
            .input-glass:focus {
                outline: none;
                background: rgba(255, 255, 255, 0.9) !important;
                border: 1px solid rgba(139, 152, 170, 0.4) !important;
                box-shadow: 0 0 16px rgba(139, 152, 170, 0.15) !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        {{-- Navigation Header --}}
        <nav class="glass sticky top-0 z-50 mb-8 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between items-center h-16">
                    <a href="{{ route('posts.index') }}" class="text-3xl font-bold text-gray-700 hover:text-gray-900 transition-colors">
                        ✨ Mini Blog
                    </a>
                    <div class="text-gray-500 text-sm font-medium">Design minimaliste</div>
                </div>
            </div>
        </nav>

        {{-- Main Content --}}
        <main class="min-h-screen">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="glass mt-20 mb-8 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 py-12 text-center">
                <p class="text-gray-600 font-medium">✨ Mini Blog © 2026 - Épuré et minimaliste</p>
            </div>
        </footer>
    </body>
</html>


