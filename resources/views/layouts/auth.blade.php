<!DOCTYPE html>
<html lang="de" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GoLap' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        dark: {
                            bg: '#0f172a',
                            surface: '#1e293b',
                            surface2: '#334155',
                            border: '#334155',
                            text: '#f8fafc',
                            text2: '#94a3b8',
                        }
                    },
                    boxShadow: {
                        'card': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                        'card-hover': '0 10px 15px -3px rgba(0, 0, 0, 0.2), 0 4px 6px -2px rgba(0, 0, 0, 0.1)',
                        'glow': '0 0 20px rgba(59, 130, 246, 0.15)',
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            },
            plugins: [
                require('@tailwindcss/forms')({
                    strategy: 'class',
                }),
            ],
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Animated background */
        .animated-bg {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 25%, #1e293b 50%, #0f172a 75%, #1e293b 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Glass effect */
        .glass {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Glow effect */
        .glow-primary {
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.3);
        }
        
        /* Form inputs styling */
        .form-input, .form-select, .form-textarea {
            @apply bg-gray-800/50 border-gray-700 text-gray-100 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all duration-300;
        }
        .form-checkbox {
            @apply text-blue-600 bg-gray-800/50 border-gray-700 focus:ring-2 focus:ring-blue-500/50;
        }
        
        /* Ensure scrolling works */
        body {
            overflow-y: auto;
            min-height: 100vh;
        }
        
        /* Fix for mobile scrolling */
        html, body {
            -webkit-overflow-scrolling: touch;
        }
    </style>
    @livewireStyles
</head>
<body class="animated-bg min-h-screen p-4 relative overflow-hidden">
    <!-- Animated background elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 w-80 h-80 bg-indigo-500/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-float" style="animation-delay: 4s;"></div>
    </div>
    
    <!-- Main container -->
    <div class="w-full h-screen flex items-center justify-center p-4 relative z-10">
        <!-- Glass Card -->
        <div class="glass rounded-3xl shadow-2xl p-6 border border-gray-700/50 transform transition-all duration-300 hover:scale-[1.02] w-full max-w-sm">
            <!-- Logo Section -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-600 rounded-3xl mb-4 shadow-2xl glow-primary p-4 transform transition-all duration-300 hover:scale-105 mx-auto">
                    <img src="{{ asset('images/GoLap-logo.svg') }}" alt="GoLap Logo" class="w-full h-auto filter brightness-0 invert">
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 via-blue-500 to-indigo-500 bg-clip-text text-transparent mb-2">GoLap</h1>
                <p class="text-gray-400 text-sm font-medium">Ihre Lernplattform für technische Berufe</p>
            </div>
            
            <!-- Form Content -->
            <div class="w-full">
                @yield('content')
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-6 text-xs text-gray-500">
                <p class="flex items-center justify-center gap-2">
                    <span>© {{ date('Y') }} GoLap</span>
                    <span class="text-gray-600">•</span>
                    <span class="flex items-center gap-1">
                        entwickelt von <a href="https://aoestudios.at" target="_blank" class="text-blue-400 hover:text-blue-300 transition-colors">aoestudios.at</a>
                    </span>
                </p>
            </div>
        </div>
    </div>
    
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.2/dist/alpine.min.js" defer></script>
</body>
</html>
