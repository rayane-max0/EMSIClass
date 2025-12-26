<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Détails du Module</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow rounded p-6">
        <p><strong>ID :</strong> {{ $module->id }}</p>
        <p><strong>Nom :</strong> {{ $module->name }}</p>
        <p><strong>Filière :</strong> {{ $module->filiere->name }}</p>
        <p><strong>Professeur :</strong> {{ $module->teacher->name }}</p>

        <div class="mt-4">
            <a href="{{ route('modules.index') }}" class="text-blue-500 hover:text-blue-700">Retour à la liste</a>
        </div>
    </div>
</x-app-layout>
