<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Bienvenue sur EMSIClass</h1>
            <p class="text-gray-600">Voici vos classes et activités récentes</p>
        </div>

        <!-- Role Actions -->
        <div class="mb-8">
            @if(auth()->user()->role->name === 'professeur')
                <a href="{{ route('courses.create') }}" class="inline-block gradient-bg text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition shadow-md">
                    <span class="mr-2 text-xl">➕</span> Créer un cours
                </a>
            @else
                <a href="{{ route('courses.joinForm') }}" class="inline-block gradient-bg text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition shadow-md">
                    <span class="mr-2 text-xl">🔗</span> Rejoindre un cours
                </a>
            @endif
        </div>

        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Mes Classes</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $course)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover cursor-pointer group relative">
                        <!-- Action Icons (Shown on hover for teachers) -->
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

                        <div onclick="window.location='{{ route('courses.show', $course->id) }}'">
                            <div class="h-32 gradient-bg p-6">
                                <h3 class="text-xl font-bold text-white mb-2 line-clamp-1">{{ $course->title }}</h3>
                                <p class="text-blue-50 text-sm line-clamp-1">{{ $course->teacher->name }}</p>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-600 text-sm mb-6 line-clamp-2 h-10">{{ $course->description ?? 'Aucune description' }}</p>
                                <div class="flex justify-between items-center text-sm font-bold">
                                    <span class="text-[#284fa4] bg-[#e8f0fe] px-2 py-1 rounded">{{ $course->invitation_code }}</span>
                                    <span class="text-[#284fa4]">Accéder →</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-6xl mb-4">📚</div>
                        <p class="text-gray-600 text-lg">Aucune classe pour le moment</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
