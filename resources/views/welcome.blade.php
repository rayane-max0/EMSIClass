<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenue sur EMSIClass</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #F9D7D9 0%, #F8B4B8 100%);
        }
        .hero-title {
            background: linear-gradient(to right, #1a1a1a, #e11d48);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="h-full bg-white flex flex-col">
    <!-- Navigation -->
    <nav class="w-full p-6 flex justify-between items-center bg-white/80 backdrop-blur-md sticky top-0 z-50 px-12">
        <div class="flex items-center">
            <a href="{{ url('/') }}" class="flex items-center space-x-2">
                <span class="text-2xl font-extrabold text-gray-900 tracking-normal">EMSI<span class="text-[#284fa4]">Class</span></span>
            </a>
        </div>
        <div class="flex items-center space-x-8">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="font-bold text-gray-700 hover:text-[#284fa4] transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="font-bold text-gray-700 hover:text-[#284fa4] transition text-lg">Connexion</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-[#284fa4] text-white px-8 py-3 rounded-2xl font-bold hover:bg-blue-800 transition shadow-lg shadow-blue-200 text-lg">S'inscrire</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Simple Hero -->
    <main class="flex-1 flex flex-col items-center justify-center p-6 bg-white relative overflow-hidden">
        <div class="absolute top-20 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-blue-100/30 blur-[120px] rounded-full"></div>
        
        <div class="text-center z-10 max-w-5xl">
            <h1 class="text-7xl md:text-9xl font-extrabold text-gray-900 mb-12 tracking-tighter leading-none">
                Bienvenue sur <span class="text-[#284fa4]">EMSIClass</span>
            </h1>
            

            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-12 py-5 bg-[#284fa4] text-white font-bold rounded-2xl shadow-2xl hover:bg-blue-800 transition transform hover:scale-105 text-xl">
                        Accéder à mon espace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-12 py-5 bg-[#284fa4] text-white font-bold rounded-2xl shadow-2xl hover:bg-blue-800 transition transform hover:scale-105 text-xl">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="px-12 py-5 bg-white text-gray-900 border-2 border-gray-100 font-bold rounded-2xl shadow-xl hover:bg-gray-50 transition transform hover:scale-105 text-xl">
                        Créer un compte
                    </a>
                @endauth
            </div>
        </div>
    </main>

    <!-- Subtle Footer -->
    <footer class="py-8 text-center text-gray-400 text-sm font-medium">
        &copy; {{ date('Y') }} • École Marocaine des Sciences de l'Ingénieur
    </footer>
</body>
</html>
