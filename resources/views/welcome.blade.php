<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Money Pool System - Welcome</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-br from-slate-50 to-emerald-50 dark:from-[#0a0a0a] dark:to-[#051a14] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#065f4635] hover:border-[#065f46] border text-[#065f46] dark:border-[#3E3E3A] rounded-sm text-sm font-medium">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] hover:text-emerald-700 rounded-sm text-sm font-medium">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 bg-emerald-600 text-white hover:bg-emerald-700 rounded-sm text-sm font-medium transition-colors">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row shadow-2xl rounded-lg overflow-hidden">
                
                <div class="flex-1 p-6 pb-12 lg:p-20 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] border-r border-emerald-100 dark:border-emerald-900/30">
                    <h1 class="text-3xl font-bold text-emerald-900 dark:text-emerald-400 mb-2">Money Pool System</h1>
                    <p class="mb-6 text-[#706f6c] dark:text-[#A1A09A] text-base">A secure and collaborative platform for managing group finances and pooled resources. <br>Track, save, and grow together.</p>
                    
                    <ul class="flex flex-col mb-8 space-y-4">
                        <li class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                            <span>Real-time pool contribution tracking</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                            <span>Automated financial distribution</span>
                        </li>
                    </ul>

                    <a href="{{ url('/dashboard') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-md font-semibold transition-all shadow-lg shadow-emerald-200 dark:shadow-none">
                        Start Pooling Now
                    </a>
                </div>

                <div class="bg-emerald-100 dark:bg-[#1D0002] relative aspect-[335/376] lg:aspect-auto w-full lg:w-[438px] shrink-0 overflow-hidden">
                    <img 
                        src="{{ asset('images/logo.jpg') }}" 
                        alt="Money Pool System Hero" 
                        class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition-all duration-500"
                    />
                    <div class="absolute inset-0 bg-emerald-900/10 mix-blend-overlay"></div>
                </div>
            </main>
        </div>

        <footer class="mt-8 text-xs text-emerald-800/50 dark:text-gray-500">
            &copy; 2026 Money Pool System Architecture. All rights reserved.
        </footer>
    </body>
</html>