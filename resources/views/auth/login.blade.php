<x-guest-layout>
   <div class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
     <div class="text-center mb-10">
      <a href="{{ url('/') }}" class="inline-block mb-2 group">
          <h1 class="text-5xl font-black text-gray-900 tracking-tight transition group-hover:scale-105">EMSI<span class="text-[#284fa4]">Class</span></h1>
      </a>
      <p class="text-gray-500 font-medium">Connexion à votre compte</p>
     </div>
     
     <!-- Session Status -->
     <x-auth-session-status class="mb-4" :status="session('status')" />

     <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf
      <div>
          <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email professionnel</label> 
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 transition" placeholder="votre@email.com">
          <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>
      <div>
          <div class="flex justify-between mb-2">
            <label for="password" class="text-sm font-semibold text-gray-700">Mot de passe</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-[#284fa4] hover:underline">Oublié ?</a>
            @endif
          </div>
          <input type="password" id="password" name="password" required class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 transition" placeholder="••••••••">
          <x-input-error :messages="$errors->get('password')" class="mt-2" />
      </div>
      
      <!-- Remember Me -->
      <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="rounded-md border-gray-300 text-[#284fa4] shadow-sm focus:ring-[#284fa4]" name="remember">
            <label for="remember_me" class="ml-2 text-sm text-gray-600 cursor-pointer">Se souvenir de moi</label>
      </div>

      <button type="submit" class="w-full bg-[#284fa4] text-white py-4 rounded-xl font-bold hover:bg-blue-800 transition shadow-lg shadow-blue-200"> 
          Se connecter 
      </button>
     </form>
     <div class="mt-10 pt-6 border-t border-gray-50 text-center">
      <p class="text-gray-600 text-sm">Pas encore de compte ? <a href="{{ route('register') }}" class="text-[#284fa4] hover:underline font-bold">S'inscrire gratuitement</a></p>
     </div>
    </div>
   </div>
</x-guest-layout>
