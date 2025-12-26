<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Créer un TP</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('assignments.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow p-6 rounded">
            @csrf

            <!-- Titre -->
            <div class="mb-4">
                <label class="block text-gray-700">Titre</label>
                <input type="text" name="title" class="mt-1 block w-full border rounded px-3 py-2" required>
            </div>

            <!-- Cours -->
            <div class="mb-4">
                <label class="block text-gray-700">Cours</label>
                <select name="course_id" class="mt-1 block w-full border rounded px-3 py-2" required>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="block text-gray-700">Description</label>
                <textarea name="description" class="mt-1 block w-full border rounded px-3 py-2" rows="4"></textarea>
            </div>

            <!-- Deadline -->
             <div class="mb-4">
                <label class="block text-gray-700">Date limite</label>
                <input type="datetime-local" name="deadline" class="mt-1 block w-full border rounded px-3 py-2" required>
            </div>

            <!-- Note Max -->
            <div class="mb-4">
                <label class="block text-gray-700">Note Maximale</label>
                <input type="number" name="max_grade" class="mt-1 block w-full border rounded px-3 py-2" value="20" required>
            </div>

            <!-- Fichier -->
            <div class="mb-4">
                <label class="block text-gray-700">Fichier joint (optionnel)</label>
                <input type="file" name="file" class="mt-1 block w-full">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Créer
            </button>
        </form>
    </div>
</x-app-layout>
