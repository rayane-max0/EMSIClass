<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-8">
     <!-- Back Link -->
     <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-[#284fa4] hover:textbg-[#284fa4] font-medium">← Retour au tableau de bord</a>
     </div>

     <div class="bg-white rounded-lg shadow-lg p-8">
      <h2 class="text-2xl font-bold text-gray-900 mb-6">Rejoindre avec un code</h2>
      <form method="POST" action="{{ route('courses.join') }}" class="space-y-6">
       @csrf
       <div>
           <label for="invitation_code" class="block text-sm font-medium text-gray-700 mb-2">Code de la classe *</label> 
           <input type="text" id="invitation_code" name="invitation_code" required class="input-field w-full px-4 py-2 border border-gray-300 rounded-lg text-center text-2xl tracking-wider" placeholder="ABC123" maxlength="8">
           <p class="text-gray-500 text-sm mt-2">Demandez le code à votre professeur</p>
           <x-input-error :messages="$errors->get('invitation_code')" class="mt-2" />
       </div>
       
       <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition"> Rejoindre </button>
      </form>
     </div>
    </div>
</x-app-layout>
