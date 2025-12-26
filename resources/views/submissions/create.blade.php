<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Soumettre un TP</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('submissions.store', $assignment->id) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow p-6 rounded">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Assignment</label>
                <input type="text" value="{{ $assignment->title }}" disabled class="mt-1 block w-full border rounded px-3 py-2 bg-gray-100">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Fichier à soumettre</label>
                <input type="file" name="file" class="mt-1 block w-full" required>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Soumettre</button>
        </form>
    </div>
</x-app-layout>
