<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier la Filière</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('filieres.update', $filiere->id) }}" method="POST" class="bg-white shadow p-6 rounded">
            @csrf
            @method('PUT')

            <!-- Nom -->
            <div class="mb-4">
                <label class="block text-gray-700">Nom de la filière</label>
                <input type="text" name="name" value="{{ $filiere->name }}" class="mt-1 block w-full border rounded px-3 py-2" required>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Mettre à jour
            </button>
        </form>
    </div>
</x-app-layout>
