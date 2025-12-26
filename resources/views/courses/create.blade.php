<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-8">
     <!-- Back Link -->
     <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-[#284fa4] hover:text-[#284fa4] font-medium">← Retour au tableau de bord</a>
     </div>

     <div class="bg-white rounded-lg shadow-lg p-8">
      <h2 class="text-2xl font-bold text-gray-900 mb-6">Nouvelle Classe</h2>
      <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
       @csrf
       <div>
           <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Nom de la classe *</label> 
           <input type="text" id="title" name="title" required class="input-field w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Ex: Mathématiques Avancées">
           <x-input-error :messages="$errors->get('title')" class="mt-2" />
       </div>
       <div>
           <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label> 
           <textarea id="description" name="description" rows="4" class="input-field w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Description de la classe..."></textarea>
           <x-input-error :messages="$errors->get('description')" class="mt-2" />
       </div>
       
       <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition"> Créer la classe </button>
      </form>
     </div>
    </div>
</x-app-layout>
