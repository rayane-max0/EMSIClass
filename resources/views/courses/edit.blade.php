<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-12">

        <div class="bg-white rounded-xl shadow-lg p-10 border border-gray-100">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Modifier la Classe</h2>

            <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Nom de la classe -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Nom de la classe *</label>
                    <input type="text" id="title" name="title" value="{{ $course->title }}" required 
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#284fa4] focus:border-transparent transition" 
                        placeholder="Ex: Mathématiques Avancées">
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="5" 
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#284fa4] focus:border-transparent transition" 
                        placeholder="Description de la classe...">{{ $course->description }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full gradient-bg text-white py-4 rounded-xl font-bold text-lg hover:opacity-95 transition shadow-lg transform hover:-translate-y-0.5 active:scale-95">
                    Enregistrer les modifications
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
