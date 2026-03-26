<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails du Participant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-1 flex flex-col items-center justify-center bg-gray-50 p-6 rounded-lg border border-dashed border-gray-300">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Badge QR Code</h3>
                        <div class="bg-white p-4 shadow-md rounded-lg">
                            {!! QrCode::size(200)->generate(route('scan', $participant->qr_token)) !!}
                        </div>
                        <p class="mt-4 text-xs text-center text-gray-400">Scannez ce code pour marquer la présence du jour.</p>
                        <div class="mt-4">
                            <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white rounded text-xs hover:bg-gray-700">Imprimer le Badge</button>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $participant->name }}</h3>
                        <p class="text-indigo-600 font-medium mb-6">{{ $participant->category }}</p>

                        <div class="space-y-4">
                            <div>
                                <h4 class="text-xs font-semibold text-gray-500 uppercase">Email</h4>
                                <p class="text-gray-800">{{ $participant->email }}</p>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-gray-500 uppercase">Projet</h4>
                                <p class="text-gray-800 text-lg font-medium">{{ $participant->project_name }}</p>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-gray-500 uppercase">Description</h4>
                                <p class="text-gray-600 mt-1 italic">
                                    {{ $participant->project_description ?: 'Aucune description fournie.' }}
                                </p>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-gray-500 uppercase mb-2">Statut des Présences</h4>
                                <div class="flex gap-2">
                                    @for($i=1; $i<=3; $i++)
                                        @php $present = $participant->attendances->where('day', $i)->first(); @endphp
                                        <div class="flex-1 text-center p-2 rounded {{ $present ? 'bg-green-100 border border-green-200 text-green-700' : 'bg-gray-100 border border-gray-200 text-gray-400' }}">
                                            <p class="text-xs font-bold uppercase">Jour {{ $i }}</p>
                                            <p class="text-[10px]">{{ $present ? $present->scanned_at->format('H:i') : 'Absent' }}</p>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100">
                             <a href="{{ route('participants.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">← Retour à la liste</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
