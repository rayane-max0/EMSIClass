<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Détails de l'Assignment</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow rounded p-6">
        <p><strong>ID :</strong> {{ $assignment->id }}</p>
        <p><strong>Titre :</strong> {{ $assignment->title }}</p>
        <p><strong>Description :</strong> {{ $assignment->description }}</p>
        <p><strong>Cours :</strong> {{ $assignment->course->title }}</p>
        <p><strong>Deadline :</strong> {{ $assignment->deadline }}</p>
        @if($assignment->file)
            <p><strong>Fichier :</strong> <a href="{{ asset('storage/'.$assignment->file) }}" class="text-blue-500 hover:underline" target="_blank">Télécharger</a></p>
        @endif

        <div class="mt-4">
            <a href="{{ route('assignments.index') }}" class="text-blue-500 hover:text-blue-700">Retour à la liste</a>
        </div>
    </div>
</x-app-layout>
