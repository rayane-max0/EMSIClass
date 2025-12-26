<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes Cours</h2>
            @if(auth()->user()->role->name === 'professeur')
                <a href="{{ route('courses.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Créer un cours
                </a>
            @else
                <a href="{{ route('courses.joinForm') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Rejoindre un cours
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('successMsg'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('successMsg') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
            <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition group relative">
                @if(auth()->id() === $course->teacher_id)
                <div class="absolute top-2 right-2 flex space-x-2 z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('courses.edit', $course->id) }}" class="p-2 bg-white/20 backdrop-blur-md rounded-lg text-white hover:bg-white/40 transition" title="Modifier">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </a>
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce cours ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 bg-white/20 backdrop-blur-md rounded-lg text-white hover:bg-red-500/80 transition" title="Supprimer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
                @endif

                <div class="h-32 bg-blue-500 flex items-center justify-center text-white text-2xl font-bold">
                    {{ Str::upper(substr($course->title, 0, 1)) }}
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        <a href="{{ route('courses.show', $course->id) }}" class="hover:underline">{{ $course->title }}</a>
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">{{ Str::limit($course->description, 100) }}</p>
                    
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>{{ $course->teacher->name }}</span>
                    </div>

                    @if(auth()->user()->id === $course->teacher_id)
                        <div class="mt-4 pt-4 border-t text-sm">
                            <span class="font-semibold text-gray-700">Code Invitation:</span>
                            <span class="font-mono bg-gray-100 px-2 py-1 rounded select-all">{{ $course->invitation_code }}</span>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if($courses->isEmpty())
        <div class="text-center py-12 text-gray-500">
            Aucun cours trouvé.
        </div>
        @endif
    </div>
</x-app-layout>
