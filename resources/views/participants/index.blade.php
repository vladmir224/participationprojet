<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des Participants') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ 
        isEdit: false,
        actionUrl: '{{ route('participants.store') }}',
        participant: { id: '', type: 'candidat', name: '', firstname: '', email: '', project_name: '', project_description: '', category: '', function: '' },
        openModal(mode, data = null) {
            this.isEdit = mode === 'edit';
            if (this.isEdit && data) {
                this.participant = { ...data };
                this.actionUrl = '/participants/' + data.id;
            } else {
                this.participant = { id: '', type: 'candidat', name: '', firstname: '', email: '', project_name: '', project_description: '', category: '', function: '' };
                this.actionUrl = '{{ route('participants.store') }}';
            }
            $dispatch('open-modal', 'participant-modal');
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border border-gray-100">
                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:16px; margin-bottom:32px;">
                    <div>
                        <h3 style="font-size:clamp(1rem, 3vw, 1.25rem); font-weight:900; color:#1b1464; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:4px;">Gestion des Entrées</h3>
                        <p style="font-size:0.75rem; color:#6b7280;">Inscrivez les candidats et les visiteurs du forum</p>
                    </div>
                    <button @click="openModal('add')" style="display:inline-flex; align-items:center; gap:8px; background-color:#1b1464; color:white; padding:12px 20px; border-radius:12px; font-size:11px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em; border:none; cursor:pointer; box-shadow:0 4px 15px rgba(27,20,100,0.3); white-space:nowrap;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                        Nouveau Participant
                    </button>
                </div>

                <div style="overflow-x:auto; border:1px solid #e5e7eb; border-radius:12px; -webkit-overflow-scrolling:touch;">
                    <table id="participants-table" style="width:100%; border-collapse:collapse; background:white; font-size:13px;">
                        <thead>
                            <tr style="background:#0f172a; color:white;">
                                <th style="padding:16px 24px; text-align:left; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Type</th>
                                <th style="padding:16px 24px; text-align:left; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Nom / Contact</th>
                                <th style="padding:16px 24px; text-align:left; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Détails / Projet</th>
                                <th style="padding:16px 24px; text-align:center; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Présences</th>
                                <th style="padding:16px 24px; text-align:center; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">QR Code</th>
                                <th style="padding:16px 24px; text-align:right; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($participants as $participant)
                                <tr style="border-top:1px solid #f3f4f6;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                                    <td style="padding:18px 24px;">
                                        @if($participant->type === 'candidat')
                                            <span style="display:inline-block; background:rgba(27,20,100,0.07); color:#1b1464; padding:5px 12px; border-radius:8px; font-size:9px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em; border:1px solid rgba(27,20,100,0.15);">Candidat</span>
                                        @else
                                            <span style="display:inline-block; background:rgba(252,196,25,0.15); color:#b45309; padding:5px 12px; border-radius:8px; font-size:9px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em; border:1px solid rgba(252,196,25,0.4);">Visiteur</span>
                                        @endif
                                    </td>
                                    <td style="padding:18px 24px;">
                                        <div style="font-weight:800; color:#111827;">{{ $participant->name }} {{ $participant->firstname }}</div>
                                        <div style="font-size:11px; color:#9ca3af; margin-top:2px;">{{ $participant->email ?? 'Sans email' }}</div>
                                    </td>
                                    <td style="padding:18px 24px; color:#6b7280;">
                                        @if($participant->type === 'candidat')
                                            <div style="font-weight:800; color:#374151; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $participant->project_name }}</div>
                                            <div style="margin-top:4px;"><span style="background:#f3f4f6; color:#6b7280; font-size:8px; padding:2px 8px; border-radius:4px; font-weight:900; text-transform:uppercase; letter-spacing:0.1em; border:1px solid #e5e7eb;">{{ $participant->category }}</span></div>
                                        @else
                                            <div style="color:#1b1464; font-weight:900; font-size:10px; text-transform:uppercase; letter-spacing:0.1em; font-style:italic;">{{ $participant->function }}</div>
                                        @endif
                                    </td>
                                    <td style="padding:18px 24px; text-align:center;">
                                        @if($participant->attendances_count > 0)
                                            <span style="display:inline-block; background:#d1fae5; color:#065f46; padding:5px 14px; border-radius:999px; font-size:9px; font-weight:900; text-transform:uppercase; letter-spacing:0.12em; border:1px solid #a7f3d0;">Présent ({{ $participant->attendances_count }})</span>
                                        @else
                                            <span style="display:inline-block; background:#f9fafb; color:#9ca3af; padding:5px 14px; border-radius:999px; font-size:9px; font-weight:900; text-transform:uppercase; letter-spacing:0.12em; border:1px solid #e5e7eb;">Absent</span>
                                        @endif
                                    </td>
                                    <td style="padding:18px 24px; text-align:center;">
                                        <a href="{{ route('participants.show', $participant) }}" style="display:inline-block; padding:4px; background:white; border:1px solid #e5e7eb; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.06); transition:transform 0.2s;">
                                            {!! QrCode::size(35)->margin(1)->generate(route('scan', $participant->qr_token)) !!}
                                        </a>
                                    </td>
                                    <td style="padding:18px 24px; text-align:right;">
                                        <div style="display:flex; justify-content:flex-end; align-items:center; gap:8px;">
                                            @if(auth()->user()->isAdmin())
                                            <button @click="openModal('edit', {{ json_encode($participant) }})" style="padding:8px; background:transparent; border:1px solid #ddd6fe; border-radius:8px; cursor:pointer; color:#1b1464;" title="Modifier">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>
                                            <form action="{{ route('participants.destroy', $participant) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce participant ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" style="padding:8px; background:transparent; border:1px solid #fecaca; border-radius:8px; cursor:pointer; color:#f87171;" title="Supprimer">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                            @else
                                            <span style="font-size:9px; color:#d1d5db; font-style:italic;">Lecture seule</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Ajout/Modification -->
        <x-modal name="participant-modal" focusable>
            <div style="padding:clamp(1.25rem, 4vw, 2.5rem); max-height:90vh; overflow-y:auto;">
                <div class="flex items-center gap-4 mb-8">
                    <div class="p-3 bg-primary/10 text-primary rounded-2xl border border-primary/20">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight" x-text="isEdit ? 'Modifier' : 'Nouvelle Inscription'"></h2>
                        <p class="text-sm text-gray-400 font-medium">Choisissez le type de profil pour continuer</p>
                    </div>
                </div>
                
                <form :action="actionUrl" method="POST">
                    @csrf
                    <template x-if="isEdit"><input type="hidden" name="_method" value="PATCH"></template>

                    <div class="space-y-8">
                        <!-- Type Selection -->
                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; color:#374151; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.08em;">Type de participant</label>
                            <select name="type" x-model="participant.type" style="width:100%; padding:12px 16px; border:1px solid #e5e7eb; border-radius:12px; background:#f9fafb; font-size:13px; font-weight:700; color:#111827; appearance:none; cursor:pointer; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='#1b1464'" onblur="this.style.borderColor='#e5e7eb'">
                             <option value="">Selectionnez le type de participant</option>   
                            <option value="candidat">📌 Candidat</option>
                                <option value="visiteur">👤 Visiteur</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label x-show="participant.type === 'candidat'" for="name" value="Nom Complet" />
                                <x-input-label x-show="participant.type === 'visiteur'" for="name" value="Nom" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full !rounded-2xl border-gray-100 bg-gray-50 focus:bg-white transition-all shadow-sm" x-model="participant.name" required />
                            </div>
                            <!-- Field for Visitor Only -->
                            <div x-show="participant.type === 'visiteur'">
                                <x-input-label for="firstname" value="Prénom" />
                                <x-text-input id="firstname" name="firstname" type="text" class="mt-1 block w-full !rounded-2xl border-gray-100 bg-gray-50 focus:bg-white transition-all shadow-sm" x-model="participant.firstname" ::required="participant.type === 'visiteur'" />
                            </div>
                            <!-- Field for Candidate or Visitior (Optional) -->
                            <div x-show="participant.type === 'candidat' || participant.type === 'visiteur'">
                                <x-input-label x-show="participant.type === 'candidat'" for="email" value="Email" />
                                <x-input-label x-show="participant.type === 'visiteur'" for="email" value="Email (Optionnel)" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full !rounded-2xl border-gray-100 bg-gray-50 focus:bg-white transition-all shadow-sm" x-model="participant.email" ::required="participant.type === 'candidat'" />
                            </div>
                        </div>

                        <!-- Candidate Specific Fields -->
                        <div x-show="participant.type === 'candidat'" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="project_name" value="Nom du Projet" />
                                    <x-text-input id="project_name" name="project_name" type="text" class="mt-1 block w-full !rounded-2xl border-gray-100 bg-gray-50 focus:bg-white transition-all shadow-sm" x-model="participant.project_name" ::required="participant.type === 'candidat'" />
                                </div>
                                <div>
                                    <x-input-label for="category" value="Catégorie du Projet" />
                                    <x-text-input id="category" name="category" type="text" class="mt-1 block w-full !rounded-2xl border-gray-100 bg-gray-50 focus:bg-white transition-all shadow-sm" x-model="participant.category" ::required="participant.type === 'candidat'" />
                                </div>
                            </div>
                            <div>
                                <x-input-label for="project_description" value="Description du Projet" />
                                <textarea id="project_description" name="project_description" rows="3" class="mt-1 block w-full border-gray-100 bg-gray-50 focus:bg-white transition-all focus:border-primary focus:ring-primary rounded-2xl shadow-sm text-sm" x-model="participant.project_description"></textarea>
                            </div>
                        </div>

                        <!-- Visitor Specific Fields -->
                        <div x-show="participant.type === 'visiteur'">
                            <x-input-label for="function" value="Fonction / Organisation" />
                            <x-text-input id="function" name="function" type="text" class="mt-1 block w-full !rounded-2xl border-gray-100 bg-gray-50 focus:bg-white transition-all shadow-sm" x-model="participant.function" ::required="participant.type === 'visiteur'" />
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end gap-4">
                        <button type="button" x-on:click="$dispatch('close')" class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors uppercase tracking-widest">
                            Annuler
                        </button>
                        <x-primary-button class="px-10 py-4 !rounded-2xl shadow-xl shadow-primary/20 bg-primary hover:opacity-90 active:bg-primary" x-text="isEdit ? 'Mettre à jour' : 'Enregistrer'"></x-primary-button>
                    </div>
                </form>
            </div>
        </x-modal>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <style>
            .dataTables_wrapper .dataTables_length select { padding-right: 2rem !important; }
            .dataTables_wrapper .dataTables_filter input { border-radius: 0.375rem; border: 1px solid #d1d5db; }
        </style>
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#participants-table').DataTable({
                    "language": {
                        "url": "/js/datatables-fr.json"
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
