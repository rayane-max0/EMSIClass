<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier le TP</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('assignments.update', $assignment->id) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow p-6 rounded">
            @csrf
            @method('PUT')

            <!-- Titre -->
            <div class="mb-4">
                <label class="block text-gray-700">Titre</label>
                <input type="text" name="title" value="{{ $assignment->title }}" class="mt-1 block w-full border rounded px-3 py-2" required>
            </div>

            <!-- Cours -->
            <div class="mb-4">
                <label class="block text-gray-700">Cours</label>
                <select name="course_id" class="mt-1 block w-full border rounded px-3 py-2" required>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ $assignment->course_id == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="block text-gray-700">Description</label>
                <textarea name="description" class="mt-1 block w-full border rounded px-3 py-2" rows="4">{{ $assignment->description }}</textarea>
            </div>

            <!-- Deadline -->
             <div class="mb-4">
                <label class="block text-gray-700">Date limite</label>
                <input type="datetime-local" name="deadline" value="{{ $assignment->deadline instanceof \DateTime ? $assignment->deadline->format('Y-m-d\TH:i') : date('Y-m-d\TH:i', strtotime($assignment->deadline)) }}" class="mt-1 block w-full border rounded px-3 py-2" required>
            </div>

            <!-- Note Max -->
            <div class="mb-4">
                <label class="block text-gray-700">Note Maximale</label>
                <input type="number" name="max_grade" value="{{ $assignment->max_grade }}" class="mt-1 block w-full border rounded px-3 py-2" required>
            </div>

            <!-- Fichier -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Fichier joint (optionnel)</label>
                
                <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:bg-gray-50 transition cursor-pointer group" x-data="{ fileName: null }">
                    <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" @change="fileName = $event.target.files[0].name">
                    
                    <div class="space-y-4" :class="{'opacity-50': fileName}">
                        <div class="flex justify-center">
                             @if($assignment->file)
                                <div class="w-16 h-12 bg-blue-50 rounded-lg flex items-center justify-center border border-blue-100">
                                    <span class="text-xs text-blue-600 font-bold">ACTUEL</span>
                                </div>
                            @else
                                <div class="w-16 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                </div>
                            @endif
                        </div>
                        <div class="text-gray-700 font-medium">
                            <span class="text-blue-600 underline">Cliquez pour remplacer</span> le fichier
                        </div>
                        <p class="text-xs text-gray-500">Max 10MB</p>
                    </div>

                    <div x-show="fileName" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-90 rounded-lg" x-cloak>
                        <div class="text-center">
                            <div class="text-blue-600 mb-2">
                                <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-gray-900 font-medium" x-text="fileName"></p>
                            <p class="text-sm text-blue-600">Sélectionné</p>
                        </div>
                    </div>
                </div>
                <x-input-error :messages="$errors->get('file')" class="mt-2" />
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Mettre à jour
            </button>
        </form>
    </div>
</x-app-layout>
