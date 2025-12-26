<x-app-layout>
    <div x-data="{ 
        activeTab: 'feed', 
        showCreatePostModal: false,
        showCreateAssignmentModal: false,
        showAddResourceModal: false,
        showSubmitAssignmentModal: false,
        selectedAssignmentId: null,
        selectedAssignmentTitle: ''
    }">
        
    <!-- Class Header / Sub-Nav -->
    <nav class="gradient-bg shadow-lg">
     <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
          <div class="flex items-center text-white">
            <a href="{{ route('dashboard') }}" class="hover:text-gray-200 mr-4">← Retour</a> 
            <span class="text-xl font-bold">{{ $course->title }}</span> 
            <span class="text-sm opacity-80 ml-3 bg-white/20 px-2 py-1 rounded">{{ $course->invitation_code }}</span>
          </div>
          
      </div>
     </div>
    </nav>

    <!-- Tabs Navigation -->
    <div class="bg-white border-b sticky top-0 z-10">
     <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex space-x-8 overflow-x-auto">
         <button @click="activeTab = 'feed'" :class="activeTab === 'feed' ? 'border-blue-600 text-[#284fa4]' : 'border-transparent text-gray-600 hover:text-gray-900'" class="py-4 border-b-2 font-medium whitespace-nowrap transition-colors"> Fil d'actualité </button>
         <button @click="activeTab = 'assignments'" :class="activeTab === 'assignments' ? 'border-blue-600 text-[#284fa4]' : 'border-transparent text-gray-600 hover:text-gray-900'" class="py-4 border-b-2 font-medium whitespace-nowrap transition-colors"> Devoirs </button>
         <button @click="activeTab = 'resources'" :class="activeTab === 'resources' ? 'border-blue-600 text-[#284fa4]' : 'border-transparent text-gray-600 hover:text-gray-900'" class="py-4 border-b-2 font-medium whitespace-nowrap transition-colors"> Ressources </button>
         <button @click="activeTab = 'members'" :class="activeTab === 'members' ? 'border-blue-600 text-[#284fa4]' : 'border-transparent text-gray-600 hover:text-gray-900'" class="py-4 border-b-2 font-medium whitespace-nowrap transition-colors"> Membres </button>
      </div>
     </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 min-h-[500px]">
        
        <!-- FEED TAB -->
        <div x-show="activeTab === 'feed'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="mb-8">
                <button @click="showCreatePostModal = true" class="gradient-bg text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-md"> ➕ Publier une annonce </button>
            </div>

            <div class="space-y-6">
                @forelse($course->posts as $post)
                <div class="bg-white p-6 rounded-lg shadow-md border border-gray-100">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center">
                            <div class="bg-blue-600 rounded-full h-10 w-10 flex items-center justify-center text-white font-bold mr-3 shadow-sm">
                                {{ Str::upper(substr($post->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">{{ $post->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        
                        @if((auth()->user()->role->name === 'professeur' && auth()->id() === $course->teacher_id) || auth()->id() === $post->user_id)
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Supprimer ce post ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        @endif
                    </div>
                    <div class="text-gray-800 mb-4 whitespace-pre-wrap leading-relaxed">{{ $post->content }}</div>
                    
                    <div class="border-t pt-4 bg-gray-50 -mx-6 -mb-6 px-6 py-4 rounded-b-lg">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-3">{{ $post->comments->count() }} Commentaires</h4>
                        @foreach($post->comments as $comment)
                            <div class="bg-white rounded p-3 mb-2 shadow-sm border border-gray-100 group relative" x-data="{ editing: false, content: '{{ addslashes($comment->content) }}' }">
                                 <div class="flex justify-between items-start mb-1">
                                     <div class="font-semibold text-sm text-gray-700">{{ $comment->user->name }}</div>
                                     
                                     <!-- Actions -->
                                     <div class="flex space-x-2">
                                         @if(auth()->id() === $comment->user_id)
                                         <button @click="editing = !editing" class="text-gray-400 hover:text-[#284fa4] transition">
                                             <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                         </button>
                                         @endif

                                         @php $teacherId = $comment->commentable->course ? $comment->commentable->course->teacher_id : $comment->commentable->teacher_id; @endphp
                                         @if(auth()->id() === $comment->user_id || auth()->id() === $teacherId)
                                         <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Supprimer ce commentaire ?');">
                                             @csrf
                                             @method('DELETE')
                                             <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                                                 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                             </button>
                                         </form>
                                         @endif
                                     </div>
                                 </div>

                                 <!-- Content / Edit Form -->
                                 <div x-show="!editing" class="text-gray-600 text-sm whitespace-pre-wrap">{{ $comment->content }}</div>
                                 
                                 <div x-show="editing" x-cloak class="mt-2">
                                     <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                                         @csrf
                                         @method('PATCH')
                                         <textarea name="content" x-model="content" class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-600 focus:border-blue-600 px-3 py-2" rows="2" required></textarea>
                                         <div class="flex justify-end space-x-2 mt-2">
                                             <button type="button" @click="editing = false" class="text-gray-500 text-xs hover:underline">Annuler</button>
                                             <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-[#284fa4] transition">Enregistrer</button>
                                         </div>
                                     </form>
                                 </div>
                            </div>
                        @endforeach
                        
                        <!-- Comment Form -->
                        <form action="{{ route('comments.store') }}" method="POST" class="mt-3 flex gap-2">
                             @csrf
                             <input type="hidden" name="commentable_id" value="{{ $post->id }}">
                             <input type="hidden" name="commentable_type" value="App\Models\Post">
                             <input type="text" name="content" required class="flex-1 input-field border-gray-300 rounded-lg text-sm px-4 py-2" placeholder="Ajouter un commentaire...">
                             <button type="submit" class="bg-blue-600 text-white rounded-lg px-4 py-2 hover:bg-[#FDEFD9] transition font-medium text-sm">
                                 Envoyer
                             </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center py-12 bg-white rounded-lg border-2 border-dashed border-gray-300">
                   <div class="text-6xl mb-4 opacity-50">📢</div>
                   <p class="text-gray-500 font-medium">Aucune publication pour le moment</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- ASSIGNMENTS TAB -->
        <div x-show="activeTab === 'assignments'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             @if(auth()->user()->role->name === 'professeur' && auth()->id() === $course->teacher_id)
              <div class="mb-8">
                  <button @click="showCreateAssignmentModal = true" class="gradient-bg text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-md"> ➕ Créer un devoir </button>
              </div>
             @endif

             <div class="space-y-4">
                @forelse($course->assignments as $assignment)
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-600 hover:shadow-lg transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $assignment->title }}</h3>
                                <p class="text-gray-600 mb-3 text-sm line-clamp-2">{{ $assignment->description }}</p>
                            </div>
                            <span class="text-sm font-semibold px-3 py-1 bg-blue-50 text-blue-600 rounded-full">
                                {{ \Carbon\Carbon::parse($assignment->deadline)->format('d M H:i') }}
                            </span>
                        </div>
                        
                        @if(auth()->user()->role->name === 'professeur' && auth()->id() === $course->teacher_id)
                        <div class="flex items-center space-x-3 mt-4">
                            <a href="{{ route('assignments.submissions', $assignment->id) }}" class="flex-1 text-center bg-gray-100 text-gray-700 font-bold py-2 rounded-lg hover:bg-gray-200 transition">
                                Voir les rendus ({{ $assignment->submissions->count() }})
                            </a>
                            <div class="flex space-x-1">
                                <a href="{{ route('assignments.edit', $assignment->id) }}" class="p-2 text-gray-400 hover:text-blue-600 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('Supprimer ce devoir ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif

                        <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-100">
                             <div class="flex items-center space-x-4">
                                 @if($assignment->file)
                                     <a href="{{ asset('storage/' . $assignment->file) }}" target="_blank" class="text-[#284fa4] hover:text-blue-800 text-sm font-semibold flex items-center">
                                         <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                         Sujet
                                     </a>
                                 @endif
                                 
                                 @if(auth()->user()->role->name === 'etudiant')
                                    @if($assignment->submissions->isNotEmpty())
                                        <div class="flex items-center text-green-600 font-bold text-sm">
                                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Déjà remis
                                        </div>
                                    @else
                                        <button @click="showSubmitAssignmentModal = true; selectedAssignmentId = {{ $assignment->id }}; selectedAssignmentTitle = '{{ addslashes($assignment->title) }}'" class="text-blue-600 hover:text-blue-800 text-sm font-semibold flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                            Remettre
                                        </button>
                                    @endif
                                 @endif
                             </div>
                             <span class="text-sm text-gray-500">Note max: {{ $assignment->max_grade }}</span>
                        </div>

                        <!-- Assignment Comments (New Section) -->
                        <div class="mt-4 pt-4 border-t border-gray-50 bg-gray-50/50 rounded-b-lg -mx-6 -mb-6 px-6 py-4">
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                Commentaires sur le devoir ({{ $assignment->comments->count() }})
                            </h4>
                            
                            @foreach($assignment->comments as $comment)
                                <div class="flex space-x-2 mb-2">
                                    <div class="font-bold text-xs text-[#284fa4]">{{ $comment->user->name }}:</div>
                                    <div class="text-xs text-gray-600">{{ $comment->content }}</div>
                                </div>
                            @endforeach

                            <form action="{{ route('comments.store') }}" method="POST" class="mt-2 flex gap-2">
                                @csrf
                                <input type="hidden" name="commentable_id" value="{{ $assignment->id }}">
                                <input type="hidden" name="commentable_type" value="App\Models\Assignment">
                                <input type="text" name="content" required class="flex-1 bg-white border-gray-200 rounded-lg text-xs px-3 py-1.5 focus:ring-blue-200 focus:border-blue-300" placeholder="Ajouter un commentaire...">
                                <button type="submit" class="bg-blue-600 text-white rounded-lg px-3 py-1.5 hover:bg-[#284fa4] transition text-xs font-bold">
                                    Publier
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-lg border-2 border-dashed border-gray-300">
                       <div class="text-6xl mb-4 opacity-50">📝</div>
                       <p class="text-gray-500 font-medium">Aucun devoir pour le moment</p>
                    </div>
                @endforelse
             </div>
        </div>

        <!-- RESOURCES TAB -->
        <div x-show="activeTab === 'resources'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             @if(auth()->user()->role->name === 'professeur' && auth()->id() === $course->teacher_id)
              <div class="mb-8">
                  <button @click="showAddResourceModal = true" class="gradient-bg text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-md"> ➕ Ajouter une ressource </button>
              </div>
             @endif
             
             <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                 @foreach($course->resources as $resource)
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover group relative" x-data="{ editing: false, title: '{{ addslashes($resource->title) }}' }">
                        <div class="flex justify-between items-start mb-4">
                            <div class="text-4xl group-hover:scale-110 transition-transform duration-300">📄</div>
                            
                            @if(auth()->user()->role->name === 'professeur' && auth()->id() === $course->teacher_id)
                            <div class="flex space-x-2">
                                <button @click="editing = !editing" class="p-1 text-gray-400 hover:text-[#284fa4] transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('resources.destroy', $resource->id) }}" method="POST" onsubmit="return confirm('Supprimer cette ressource ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-gray-400 hover:text-red-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>

                        <!-- Title / Edit Form -->
                        <div x-show="!editing">
                            <h3 class="font-bold text-gray-900 mb-2 truncate" title="{{ $resource->title }}">{{ $resource->title }}</h3>
                            <a href="{{ asset('storage/' . $resource->file_path) }}" target="_blank" class="text-[#284fa4] hover:underline text-sm font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Télécharger
                            </a>
                        </div>

                        <div x-show="editing" x-cloak>
                            <form action="{{ route('resources.update', $resource->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Titre</label>
                                    <input type="text" name="title" x-model="title" class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-600 focus:border-blue-600 px-3 py-1.5" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Changer le fichier (Optionnel)</label>
                                    <input type="file" name="file" class="w-full text-xs text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-25 file:text-blue-700 hover:file:bg-blue-50">
                                </div>
                                <div class="flex justify-end space-x-2 pt-1">
                                    <button type="button" @click="editing = false" class="text-gray-500 text-xs hover:underline">Annuler</button>
                                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-[#284fa4] transition shadow-sm font-semibold">Valider</button>
                                </div>
                            </form>
                        </div>
                    </div>
                 @endforeach
                 
                 <!-- Display Course File if exists -->
                 @if($course->file)
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover group border border-blue-100 bg-blue-50">
                        <div class="text-4xl mb-4">📘</div>
                        <h3 class="font-bold text-gray-900 mb-2">Support de cours</h3>
                        <a href="{{ asset('storage/' . $course->file) }}" target="_blank" class="text-blue-600 hover:underline text-sm font-medium">Télécharger</a>
                    </div>
                 @endif
             </div>
             
             @if($course->resources->isEmpty() && !$course->file)
                <div class="text-center py-12 bg-white rounded-lg border-2 border-dashed border-gray-300">
                   <div class="text-6xl mb-4 opacity-50">📁</div>
                   <p class="text-gray-500 font-medium">Aucune ressource partagée</p>
                </div>
             @endif
        </div>

        <!-- MEMBERS TAB -->
        <div x-show="activeTab === 'members'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
             <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                 <!-- Teacher -->
                 <div class="bg-white rounded-lg shadow-md p-6 flex items-center border-l-4 border-green-600">
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        {{ Str::upper(substr($course->teacher->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $course->teacher->name }}</p>
                        <p class="text-sm text-[#284fa4] font-medium">Professeur</p>
                    </div>
                 </div>

                 <!-- Students -->
                 @foreach($course->students as $student)
                 <div class="bg-white rounded-lg shadow-md p-6 flex items-center">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        {{ Str::upper(substr($student->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $student->name }}</p>
                        <p class="text-sm text-gray-500">Étudiant</p>
                    </div>
                 </div>
                 @endforeach
             </div>
        </div>

    </div>

    <!-- MODALS -->
    
    <!-- Create Post Modal -->
    <div x-show="showCreatePostModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:block sm:p-0">
            <div x-show="showCreatePostModal" @click="showCreatePostModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showCreatePostModal" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form action="{{ route('posts.store') }}" method="POST" class="p-6">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">Nouvelle annonce</h3>
                    <div class="mb-4">
                        <textarea name="content" rows="4" class="input-field w-full border-gray-300 rounded-lg p-3" placeholder="Votre message..." required></textarea>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="showCreatePostModal = false" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="gradient-bg text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium hover:opacity-90">Publier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Assignment Modal -->
    <div x-show="showCreateAssignmentModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:block sm:p-0">
            <div x-show="showCreateAssignmentModal" @click="showCreateAssignmentModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showCreateAssignmentModal" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form action="{{ route('assignments.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    <input type="hidden" name="max_grade" value="20">
                    
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Nouveau Devoir</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Titre</label>
                            <input type="text" name="title" required class="input-field w-full mt-1 border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="3" class="input-field w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date limite</label>
                            <input type="datetime-local" name="deadline" required class="input-field w-full mt-1 border-gray-300 rounded-md shadow-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fichier joint (optionnel)</label>
                            <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition cursor-pointer group" x-data="{ fileName: null }">
                                <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" @change="fileName = $event.target.files[0].name">
                                
                                <div class="space-y-2" :class="{'opacity-50': fileName}">
                                    <div class="text-3xl">📎</div>
                                    <div class="text-sm text-gray-700 font-medium">
                                        Glissez ou <span class="text-[#284fa4] underline">cliquez</span>
                                    </div>
                                    <p class="text-xs text-gray-500">Max 10MB</p>
                                </div>

                                <div x-show="fileName" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-90 rounded-lg" x-cloak>
                                     <div class="text-center">
                                        <p class="text-[#284fa4] font-bold text-sm" x-text="fileName"></p>
                                    </div>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" @click="showCreateAssignmentModal = false" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="gradient-bg text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium hover:opacity-90">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Resource Modal -->
    <div x-show="showAddResourceModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:block sm:p-0">
            <div x-show="showAddResourceModal" @click="showAddResourceModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showAddResourceModal" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form action="{{ route('resources.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Ajouter une Ressource</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Titre</label>
                            <input type="text" name="title" required class="input-field w-full mt-1 border-gray-300 rounded-md shadow-sm" placeholder="Ex: Support de cours PDF">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fichiers du cours</label>
                            
                            <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:bg-gray-50 transition cursor-pointer group" x-data="{ fileName: null }">
                                <input type="file" name="file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" @change="fileName = $event.target.files[0].name">
                                
                                <div class="space-y-4" :class="{'opacity-50': fileName}">
                                    <div class="flex justify-center">
                                        <div class="w-16 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-8 h-8 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="text-gray-700 font-medium">
                                        Glissez vos fichiers ici ou <span class="text-[#284fa4] underline">cliquez pour sélectionner</span>
                                    </div>
                                    <p class="text-xs text-gray-500">PDF, DOC, PPT, ZIP - Max 10MB par fichier</p>
                                </div>

                                <div x-show="fileName" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-90 rounded-lg" x-cloak>
                                    <div class="text-center">
                                        <div class="text-[#284fa4] mb-2">
                                            <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <p class="text-gray-900 font-medium" x-text="fileName"></p>
                                        <p class="text-sm text-[#284fa4]">Sélectionné</p>
                                    </div>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" @click="showAddResourceModal = false" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="gradient-bg text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium hover:opacity-90">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Submit Assignment Modal -->
    <div x-show="showSubmitAssignmentModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:block sm:p-0">
            <div x-show="showSubmitAssignmentModal" @click="showSubmitAssignmentModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showSubmitAssignmentModal" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="hidden" name="assignment_id" :value="selectedAssignmentId">
                    
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Remettre le devoir : <span x-text="selectedAssignmentTitle"></span></h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Votre travail</label>
                            
                            <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:bg-gray-50 transition cursor-pointer group" x-data="{ fileName: null }">
                                <input type="file" name="file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" @change="fileName = $event.target.files[0].name">
                                
                                <div class="space-y-4" :class="{'opacity-50': fileName}">
                                    <div class="flex justify-center">
                                        <div class="w-16 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="text-gray-700 font-medium">
                                        Déposez votre devoir ici ou <span class="text-blue-600 underline">cliquez</span>
                                    </div>
                                    <p class="text-xs text-gray-500">Tous types de fichiers acceptés</p>
                                </div>

                                <div x-show="fileName" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-90 rounded-lg" x-cloak>
                                    <div class="text-center">
                                        <div class="text-blue-600 mb-2">
                                            <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <p class="text-gray-900 font-medium" x-text="fileName"></p>
                                        <p class="text-sm text-blue-600">Prêt à envoyer</p>
                                    </div>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" @click="showSubmitAssignmentModal = false" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="gradient-bg text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium hover:opacity-90">Envoyer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
