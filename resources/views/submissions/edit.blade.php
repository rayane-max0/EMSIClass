<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Détails de la Soumission</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow rounded p-6">
        <p><strong>ID :</strong> {{ $submission->id }}</p>
        <p><strong>Assignment :</strong> {{ $submission->assignment->title }}</p>
        <p><strong>Étudiant :</strong> {{ $submission->student->name }}</p>
        <p><strong>Fichier :</strong> <a href="{{ asset('storage/'.$submission->file) }}" class="text-blue-500 hover:underline" target="_blank">Télécharger</a></p>
        <p><strong>Soumis le :</strong> {{ $submission->submitted_at }}</p>
        <p><strong>Note :</strong> {{ $submission->grade ?? 'Non noté' }}</p>

        <div class="mt-4">
            <a href="{{ route('submissions.index') }}" class="text-blue-500 hover:text-blue-700">Retour à la liste</a>
        </div>
    </div>
</x-app-layout>
