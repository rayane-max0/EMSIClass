<x-guest-layout>
   <div class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
     <div class="text-center mb-10">
      <a href="{{ url('/') }}" class="inline-block mb-2 group">
          <h1 class="text-5xl font-black text-gray-900 tracking-tight transition group-hover:scale-105">EMSI<span class="text-[#284fa4]">Class</span></h1>
      </a>
      <p class="text-gray-500 font-medium">Rejoignez la communauté EMSI</p>
     </div>
     
     <form method="POST" action="{{ route('register') }}" class="space-y-4">
       @csrf
       
       <!-- Name -->
       <div>
           <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nom complet</label> 
           <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus class="input-field w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 transition" placeholder="Prénom Nom">
           <x-input-error :messages="$errors->get('name')" class="mt-1" />
       </div>

       <!-- Email -->
       <div>
           <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email professionnel</label> 
           <input type="email" id="email" name="email" value="{{ old('email') }}" required class="input-field w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 transition" placeholder="nom@emsi.ma">
           <x-input-error :messages="$errors->get('email')" class="mt-1" />
       </div>

       <div class="grid grid-cols-2 gap-4">
           <!-- Password -->
           <div>
               <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Mot de passe</label> 
               <input type="password" id="password" name="password" required class="input-field w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 transition" placeholder="••••••••">
               <x-input-error :messages="$errors->get('password')" class="mt-1" />
           </div>

           <!-- Confirm Password -->
           <div>
             <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Confirmation</label> 
             <input type="password" id="password_confirmation" name="password_confirmation" required class="input-field w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 transition" placeholder="••••••••">
           </div>
       </div>
       
       <!-- Role -->
       <div>
           <label for="role" class="block text-sm font-semibold text-gray-700 mb-1">Votre rôle</label> 
           <select id="role_id" name="role_id" required class="input-field w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 transition appearance-none"> 
               <option value="">Sélectionner</option> 
               <option value="1" {{ old('role_id') == 1 ? 'selected' : '' }}>🎓 Étudiant</option> 
               <option value="2" {{ old('role_id') == 2 ? 'selected' : '' }}>👨‍🏫 Professeur</option> 
           </select>
           <x-input-error :messages="$errors->get('role_id')" class="mt-1" />
       </div>
       
       <button type="submit" class="w-full bg-[#284fa4] text-white py-4 rounded-xl font-bold hover:bg-blue-800 transition shadow-lg shadow-blue-200 mt-4"> 
           Créer mon compte 
       </button>
     </form>
     <div class="mt-8 pt-6 border-t border-gray-50 text-center">
      <p class="text-gray-600 text-sm">Déjà membre ? <a href="{{ route('login') }}" class="text-[#284fa4] hover:underline font-bold">Se connecter</a></p>
     </div>
    </div>
   </div>
</x-guest-layout>
