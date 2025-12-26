<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('courses.show', $assignment->course_id) }}" class="text-[#284fa4] hover:text-blue-800 font-medium flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Retour au cours
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="gradient-bg px-6 py-8">
                <h2 class="text-2xl font-bold text-white mb-2">Rendus : {{ $assignment->title }}</h2>
                <p class="text-white opacity-90">{{ $assignment->course->title }} • {{ $submissions->count() }} étudiant(s) ont rendu leur travail</p>
            </div>

            <div class="p-6">
                @if($submissions->isEmpty())
                    <div class="text-center py-12">
                        <div class="text-6xl mb-4 opacity-30">📁</div>
                        <p class="text-gray-500 font-medium">Aucun étudiant n'a encore rendu ce devoir.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de rendu</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note / {{ $assignment->max_grade }}</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($submissions as $submission)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-8 w-8 rounded-full bg-blue-50 flex items-center justify-center text-[#284fa4] font-bold mr-3">
                                                    {{ Str::upper(substr($submission->student->name, 0, 1)) }}
                                                </div>
                                                <div class="text-sm font-medium text-gray-900">{{ $submission->student->name }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                            @if($submission->submitted_at->gt($assignment->deadline))
                                                <span class="ml-2 px-2 py-0.5 bg-red-100 text-red-600 text-xs rounded-full font-semibold italic">En retard</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div x-data="{ editing: false, grade: '{{ $submission->grade }}' }">
                                                <div @click="editing = true" class="cursor-pointer">
                                                    @if($submission->grade !== null)
                                                        <span class="text-sm font-bold text-[#284fa4] hover:bg-blue-25 px-2 py-1 rounded transition">{{ $submission->grade }} / {{ $assignment->max_grade }}</span>
                                                    @else
                                                        <span class="text-sm text-gray-400 italic hover:text-blue-600 transition">Cliquer pour noter</span>
                                                    @endif
                                                </div>

                                                <!-- Grading Form -->
                                                <div x-show="editing" x-cloak @click.away="editing = false" class="mt-2 flex items-center space-x-2">
                                                    <form action="{{ route('submissions.grade', $submission->id) }}" method="POST" class="flex items-center space-x-1">
                                                        @csrf
                                                        <input type="number" name="grade" x-model="grade" step="0.5" min="0" max="{{ $assignment->max_grade }}" class="w-16 text-xs border-gray-300 rounded focus:ring-blue-600 focus:border-blue-600 px-1 py-1" required>
                                                        <button type="submit" class="bg-blue-600 text-white p-1 rounded hover:bg-blue-700 transition">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ asset('storage/' . $submission->file) }}" target="_blank" class="text-[#284fa4] hover:text-blue-900 flex items-center justify-end">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                Télécharger
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
