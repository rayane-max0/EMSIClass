<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Mes Devoirs Rendus</h2>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100">
            @if($submissions->isEmpty())
                <div class="text-center py-12">
                    <div class="text-6xl mb-4 opacity-30">📝</div>
                    <p class="text-gray-500 font-medium">Vous n'avez pas encore rendu de devoirs.</p>
                    <a href="{{ route('dashboard') }}" class="mt-4 inline-block text-[#284fa4] hover:underline">Accéder à mes cours</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Devoir</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cours</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de rendu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($submissions as $submission)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $submission->assignment->title }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-600">{{ $submission->assignment->course->title }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($submission->grade !== null)
                                            <span class="px-3 py-1 bg-blue-50 text-[#284fa4] text-xs rounded-full font-bold">
                                                {{ $submission->grade }} / {{ $submission->assignment->max_grade }}
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-gray-100 text-gray-500 text-xs rounded-full">En attente</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ asset('storage/' . $submission->file) }}" target="_blank" class="text-[#284fa4] hover:text-blue-800 font-semibold">Télécharger</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
