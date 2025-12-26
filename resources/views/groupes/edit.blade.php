<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier le Groupe</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('groupes.update', $groupe->id) }}" method="POST" class="bg-white shadow p-6 rounded">
            @csrf
            @method('PUT')

            <!-- Nom -->
            <div class="mb-4">
                <label class="block text-gray-700">Nom du groupe</label>
                <input type="text" name="name" value="{{ $groupe->name }}" class="mt-1 block w-full border rounded px-3 py-2" required>
            </div>

            <!-- Filière -->
            <div class="mb-4">
                <label class="block text-gray-700">Filière</label>
                <select name="filiere_id" class="mt-1 block w-full border rounded px-3 py-2" required>
                    @foreach($filieres as $filiere)
                        <option value="{{ $filiere->id }}" {{ $groupe->filiere_id == $filiere->id ? 'selected' : '' }}>
                            {{ $filiere->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Mettre à jour
            </button>
        </form>
    </div>
</x-app-layout>
