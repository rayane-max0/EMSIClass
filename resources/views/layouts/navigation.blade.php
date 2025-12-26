<nav x-data="{ open: false }" class="bg-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
     <div class="flex items-center space-x-2">
    <a href="{{ route('dashboard') }}">
        <img src="{{ asset('.jpg') }}" alt="Logo" class="h-12 w-auto object-contain">
    </a>
    <span class="text-white font-bold">Plateforme Cours</span>
</div>



            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-4">
                <a href="{{ route('dashboard') }}" class="hover:bg-gray-700 px-3 py-2 rounded">Dashboard</a>
                <a href="{{ route('filieres.index') }}" class="hover:bg-gray-700 px-3 py-2 rounded">Filières</a>
                <a href="{{ route('groupes.index') }}" class="hover:bg-gray-700 px-3 py-2 rounded">Groupes</a>
                <a href="{{ route('modules.index') }}" class="hover:bg-gray-700 px-3 py-2 rounded">Modules</a>
                <a href="{{ route('courses.index') }}" class="hover:bg-gray-700 px-3 py-2 rounded">Cours</a>
                <a href="{{ route('assignments.index') }}" class="hover:bg-gray-700 px-3 py-2 rounded">Travaux</a>
            </div>

            <!-- User Menu -->
            <div class="hidden md:flex items-center space-x-4">
                <span>{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hover:bg-gray-700 px-3 py-2 rounded">Logout</button>
                </form>
            </div>

            <!-- Hamburger -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden bg-gray-700">
        <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-600">Dashboard</a>
        <a href="{{ route('filieres.index') }}" class="block px-4 py-2 hover:bg-gray-600">Filières</a>
        <a href="{{ route('groupes.index') }}" class="block px-4 py-2 hover:bg-gray-600">Groupes</a>
        <a href="{{ route('modules.index') }}" class="block px-4 py-2 hover:bg-gray-600">Modules</a>
        <a href="{{ route('courses.index') }}" class="block px-4 py-2 hover:bg-gray-600">Cours</a>
        <a href="{{ route('assignments.index') }}" class="block px-4 py-2 hover:bg-gray-600">Travaux</a>
        <div class="border-t border-gray-600 mt-2">
            <span class="block px-4 py-2">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-600">Logout</button>
            </form>
        </div>
    </div>
</nav>
