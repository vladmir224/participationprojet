<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des Utilisateurs') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ openModal() { $dispatch('open-modal', 'user-modal'); } }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border border-gray-100">
                
                <!-- Header -->
                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:16px; margin-bottom:40px;">
                    <div>
                        <h3 style="font-size:clamp(1rem,3vw,1.25rem); font-weight:900; color:#1b1464; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:4px;">Utilisateurs du Système</h3>
                        <p style="font-size:0.75rem; color:#6b7280;">Gérez les accès administratifs et agents</p>
                    </div>
                    <button @click="openModal()" style="display:inline-flex; align-items:center; gap:8px; background-color:#1b1464; color:white; padding:12px 20px; border-radius:12px; font-size:11px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em; border:none; cursor:pointer; box-shadow:0 4px 15px rgba(27,20,100,0.3); white-space:nowrap;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                        Ajouter un compte
                    </button>
                </div>

                <!-- Table -->
                <div style="overflow-x:auto; border:1px solid #e5e7eb; border-radius:12px; -webkit-overflow-scrolling:touch;">
                    <table style="width:100%; border-collapse:collapse; background:white; font-size:13px;">
                        <thead>
                            <tr style="background:#0f172a; color:white;">
                                <th style="padding:16px 24px; text-align:left; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Utilisateur</th>
                                <th style="padding:16px 24px; text-align:left; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Email</th>
                                <th style="padding:16px 24px; text-align:center; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Rôle</th>
                                <th style="padding:16px 24px; text-align:right; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr style="border-top:1px solid #f3f4f6; transition:background 0.15s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                                <td style="padding:20px 24px;">
                                    <div style="display:flex; align-items:center; gap:12px;">
                                        <div style="width:40px; height:40px; border-radius:10px; background:#1b1464; color:white; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:900; flex-shrink:0;">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <span style="font-weight:800; color:#111827; text-transform:uppercase; letter-spacing:0.05em;">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td style="padding:20px 24px; color:#6b7280; font-weight:500;">{{ $user->email }}</td>
                                <td style="padding:20px 24px; text-align:center;">
                                    @if($user->isAdmin())
                                        <span style="display:inline-block; background:#1b1464; color:white; padding:5px 14px; border-radius:999px; font-size:9px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em;">Admin</span>
                                    @else
                                        <span style="display:inline-block; background:#fcc419; color:#1b1464; padding:5px 14px; border-radius:999px; font-size:9px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em;">Utilisateur</span>
                                    @endif
                                </td>
                                <td style="padding:20px 24px; text-align:right;">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirmer la suppression ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" style="padding:8px 16px; background:transparent; color:#f87171; border:1px solid #fecaca; border-radius:8px; font-size:9px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em; cursor:pointer;" onmouseover="this.style.background='#fef2f2';this.style.color='#dc2626'" onmouseout="this.style.background='transparent';this.style.color='#f87171'">
                                                Supprimer
                                            </button>
                                        </form>
                                    @else
                                        <span style="display:inline-flex; align-items:center; gap:6px; font-size:9px; color:#059669; font-weight:900; text-transform:uppercase; letter-spacing:0.15em;">
                                            <span style="width:8px; height:8px; border-radius:50%; background:#10b981; display:inline-block; animation:pulse 2s infinite;"></span>
                                            Connecté
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <!-- Modal -->
        <x-modal name="user-modal" focusable>
            <div class="p-10">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:32px; padding-bottom:24px; border-bottom:1px solid #f3f4f6;">
                    <div style="padding:14px; background:rgba(27,20,100,0.05); border-radius:16px; border:1px solid rgba(27,20,100,0.1);">
                        <svg width="32" height="32" fill="none" stroke="#1b1464" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    </div>
                    <div>
                        <h2 style="font-size:1.5rem; font-weight:900; color:#111827; text-transform:uppercase; letter-spacing:0.04em;">Créer un Accès</h2>
                        <p style="font-size:12px; color:#9ca3af;">Définissez les privilèges du nouvel utilisateur</p>
                    </div>
                </div>

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div style="display:flex; flex-direction:column; gap:20px;">
                        <div>
                            <x-input-label for="name" value="Nom Complet" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full !rounded-2xl" placeholder="Ex: Jean Paul" required />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full !rounded-2xl" placeholder="agent@forum.com" required />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="password" value="Mot de passe" />
                                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full !rounded-2xl" required />
                            </div>
                            <div>
                                <x-input-label for="password_confirmation" value="Confirmation" />
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full !rounded-2xl" required />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="role" value="Niveau d'autorisation" />
                            <select id="role" name="role" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl shadow-sm" required style="padding:12px 16px;">
                                <option value="user">Utilisateur (Ajout de participants)</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-top:36px; display:flex; justify-content:flex-end; gap:16px; align-items:center;">
                        <button type="button" x-on:click="$dispatch('close')" style="padding:12px 24px; font-size:11px; font-weight:900; color:#9ca3af; text-transform:uppercase; letter-spacing:0.15em; background:none; border:none; cursor:pointer;">
                            Annuler
                        </button>
                        <button type="submit" style="padding:14px 36px; background:#1b1464; color:white; border-radius:12px; font-size:11px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em; border:none; cursor:pointer; box-shadow:0 8px 24px rgba(27,20,100,0.25);">
                            Créer le compte
                        </button>
                    </div>
                </form>
            </div>
        </x-modal>
    </div>

    <style>
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
    </style>
</x-app-layout>
