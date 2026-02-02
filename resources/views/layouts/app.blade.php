<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full dark" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#121212">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="color-scheme" content="dark">
    <title>{{ config('app.name', 'GoLap') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/GoLap-logo.svg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite([
        'resources/css/app.css',
        'resources/css/theme.css',
        'resources/js/app.js'
    ])
    @livewireStyles
    @stack('styles')

    <!-- Theme Script -->
    <script>
        // Check for saved theme preference or use system preference
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.setAttribute('data-theme', 'light');
        }
    </script>

    <!-- Custom Styles -->
    <style>
        /* Simple gradient background */
        body {
            @apply antialiased;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: #f8fafc;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        html {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        }
        
        /* Glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Ensure scrolling works */
        main {
            overflow-y: auto;
            position: relative;
        }
        
        .prose {
            @apply max-w-none;
        }
        .prose :where(h1, h2, h3, h4, h5, h6) {
            @apply text-white;
        }
        .prose :where(p, li, strong, blockquote) {
            @apply text-gray-300;
        }
        .prose a {
            @apply text-blue-400 hover:text-blue-300 transition-colors;
        }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen text-white transition-colors duration-200">
    <!-- Mobile Navigation -->
    @auth
        <header class="fixed top-0 left-0 right-0 z-50 bg-gray-900/80 backdrop-blur-md border-b border-gray-700/50 pt-[env(safe-area-inset-top)] shadow-sm">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('home') }}" class="text-xl font-bold bg-gradient-to-r from-blue-400 via-blue-500 to-indigo-500 bg-clip-text text-transparent">
                        GoLap
                    </a>
                    
                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-md text-gray-300 hover:text-white focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" 
             class="fixed inset-0 z-40 bg-gray-900/95 backdrop-blur-sm pt-24 px-4 lg:hidden" 
             style="display: none;">
            <div class="flex flex-col space-y-4 p-4">
                <a href="{{ route('home') }}" class="block px-4 py-3 text-lg font-medium text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-home mr-3"></i> Home
                </a>
                <a href="{{ route('quiz', ['mode' => 'training']) }}" class="block px-4 py-3 text-lg font-medium text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-question-circle mr-3"></i> Quiz
                </a>
                <a href="{{ route('statistics') }}" class="block px-4 py-3 text-lg font-medium text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-chart-bar mr-3"></i> Statistik
                </a>
                <div class="border-t border-gray-700/50 my-2"></div>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 text-lg font-medium text-gray-300 hover:text-red-400 transition-colors">
                        <i class="fas fa-sign-out-alt mr-3"></i> Abmelden
                    </button>
                </form>
            </div>
        </div>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:block fixed top-0 left-0 right-0 z-50 bg-gray-900/80 backdrop-blur-md border-b border-gray-700/50 pt-[env(safe-area-inset-top)] shadow-sm">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('home') }}" class="text-xl font-bold bg-gradient-to-r from-blue-400 via-blue-500 to-indigo-500 bg-clip-text text-transparent">
                        GoLap
                    </a>
                    
                    <div class="flex items-center space-x-8">
                        <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors font-medium">
                            <i class="fas fa-home mr-2"></i> Home
                        </a>
                        <a href="{{ route('quiz', ['mode' => 'training']) }}" class="text-gray-300 hover:text-white transition-colors font-medium">
                            <i class="fas fa-question-circle mr-2"></i> Quiz
                        </a>
                        <a href="{{ route('statistics') }}" class="text-gray-300 hover:text-white transition-colors font-medium">
                            <i class="fas fa-chart-bar mr-2"></i> Statistik
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-red-400 transition-colors font-medium">
                                <i class="fas fa-sign-out-alt mr-2"></i> Abmelden
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <!-- Main Content -->
    <main class="min-h-screen pt-20 lg:pt-16">
        {{ $slot }}
    </main>

    @auth
        <!-- Bottom Navigation (Mobile) -->
        <nav class="fixed bottom-0 left-0 right-0 bg-gray-900/95 backdrop-blur-md border-t border-gray-700/50 lg:hidden z-40">
            <div class="flex justify-around items-center h-16">
                <a href="{{ route('home') }}" class="flex flex-col items-center justify-center flex-1 text-center text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-home text-xl"></i>
                    <span class="text-xs mt-1">Home</span>
                </a>
                <a href="{{ route('quiz', ['mode' => 'training']) }}" class="flex flex-col items-center justify-center flex-1 text-center text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-question-circle text-xl"></i>
                    <span class="text-xs mt-1">Quiz</span>
                </a>
                <a href="{{ route('statistics') }}" class="flex flex-col items-center justify-center flex-1 text-center text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-chart-bar text-xl"></i>
                    <span class="text-xs mt-1">Statistik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex flex-col items-center justify-center flex-1 text-center">
                    @csrf
                    <button type="submit" class="text-gray-300 hover:text-red-400 transition-colors">
                        <i class="fas fa-sign-out-alt text-xl"></i>
                        <span class="text-xs mt-1">Abmelden</span>
                    </button>
                </form>
            </div>
        </nav>
    @endauth

    @livewireScripts
    <script>
        // Mobile menu toggle
        document.addEventListener('alpine:init', () => {
            Alpine.data('app', () => ({
                mobileMenuOpen: false,
                init() {
                    // Initialize any app-wide functionality here
                }
            }));
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
