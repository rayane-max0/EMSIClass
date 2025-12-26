<x-guest-layout>
   <div class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
     <div class="text-center mb-8">
      <h1 class="text-3xl font-bold text-[#284fa4] mb-2">EMSIClass</h1>
      <p class="text-gray-600">Réinitialiser votre mot de passe</p>
     </div>
     
     <div class="mb-4 text-sm text-gray-600">
        {{ __('Mot de passe oublié? Pas de souci. Indiquez votre email et nous vous enverrons un lien de réinitialisation.') }}
     </div>

     <!-- Session Status -->
     <x-auth-session-status class="mb-4" :status="session('status')" />

     <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
      @csrf
      <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label> 
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="input-field w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="votre@email.com">
          <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition"> Envoyer le lien de réinitialisation </button>
     </form>
     <div class="mt-6 text-center">
         <a href="{{ route('login') }}" class="text-[#284fa4] hover:underline text-sm">Retour à la connexion</a>
     </div>
    </div>
   </div>
</x-guest-layout>
