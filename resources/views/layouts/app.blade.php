<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EMSIClass') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            box-sizing: border-box;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #adc1eb 0%, #8ab4f8 100%);
        }
        
        .bg-eggshell {
            background-color: #FDEFD9;
        }
        
        .text-eggshell-dark {
            color: #D4A373;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .input-field {
            transition: border-color 0.3s ease;
        }
        
        .input-field:focus {
            border-color: #adc1eb;
            outline: none;
            ring: 2px;
            ring-color: rgba(173, 193, 235, 0.2);
        }
        
        .btn-loading {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .modal-backdrop {
            background: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.2s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        [x-cloak] { display: none !important; }
    </style>
    <style>@view-transition { navigation: auto; }</style>
</head>
<body class="font-sans antialiased h-full bg-gray-50">
    <div class="min-h-screen">
        {{-- Navbar --}}
        <nav x-data="{ open: false }" class="gradient-bg shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                            <span class="text-2xl font-bold text-white tracking-normal">EMSI<span class="text-[#284fa4] font-extrabold">Class</span></span>
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex space-x-4">
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:text-blue-100 px-3 py-2 rounded-md text-sm font-medium border-none !text-white !opacity-100">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('submissions.index')" :active="request()->routeIs('submissions.index')" class="text-white hover:text-blue-100 px-3 py-2 rounded-md text-sm font-medium border-none !text-white !opacity-100">
                            {{ auth()->user()->role->name === 'etudiant' ? 'Mes Devoirs' : 'Tous les rendus' }}
                        </x-nav-link>
                    </div>

                    <!-- User Menu -->
                    <div class="hidden md:flex items-center space-x-4">
                        <span class="text-white font-medium">{{ Auth::user()->name }}</span>
                        <span class="px-3 py-1 bg-white text-[#284fa4] rounded-full text-sm font-semibold">
                            {{ Auth::user()->role->name === 'professeur' ? 'Professeur' : 'Étudiant' }}
                        </span>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-white text-[#284fa4] px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-50 transition border border-blue-100">
                                Déconnexion
                            </button>
                        </form>
                    </div>

                    <!-- Hamburger -->
                    <div class="-mr-2 flex items-center md:hidden">
                        <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-gray-200 focus:outline-none transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden bg-[#284fa4]">
                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                </div>

                <div class="pt-4 pb-1 border-t border-blue-400">
                    <div class="px-4">
                        <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-blue-100">{{ Auth::user()->email }}</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-responsive-nav-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="text-white">
                                {{ __('Log Out') }}
                            </x-responsive-nav-link>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
