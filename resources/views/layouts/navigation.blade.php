<nav x-data="{ open: false }" style="background:#0f172a; border-bottom:1px solid rgba(255,255,255,0.08);">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-white" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('dashboard') }}"
                       style="padding:6px 16px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:all 0.2s;
                              {{ request()->routeIs('dashboard') ? 'background:rgba(255,255,255,0.15); color:white;' : 'color:rgba(255,255,255,0.6);' }}"
                       onmouseover="if(!this.dataset.active) this.style.color='white'; this.style.background='rgba(255,255,255,0.1)'"
                       onmouseout="if(!this.dataset.active) { this.style.color='rgba(255,255,255,0.6)'; this.style.background='transparent'; }"
                       {{ request()->routeIs('dashboard') ? 'data-active=true' : '' }}>
                        Tableau de bord
                    </a>
                    <a href="{{ route('participants.index') }}"
                       style="padding:6px 16px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:all 0.2s;
                              {{ request()->routeIs('participants.*') ? 'background:rgba(255,255,255,0.15); color:white;' : 'color:rgba(255,255,255,0.6);' }}"
                       onmouseover="if(!this.dataset.active) this.style.color='white'; this.style.background='rgba(255,255,255,0.1)'"
                       onmouseout="if(!this.dataset.active) { this.style.color='rgba(255,255,255,0.6)'; this.style.background='transparent'; }"
                       {{ request()->routeIs('participants.*') ? 'data-active=true' : '' }}>
                        Participants
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('users.index') }}"
                       style="padding:6px 16px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:all 0.2s;
                              {{ request()->routeIs('users.*') ? 'background:rgba(255,255,255,0.15); color:white;' : 'color:rgba(255,255,255,0.6);' }}"
                       onmouseover="if(!this.dataset.active) this.style.color='white'; this.style.background='rgba(255,255,255,0.1)'"
                       onmouseout="if(!this.dataset.active) { this.style.color='rgba(255,255,255,0.6)'; this.style.background='transparent'; }"
                       {{ request()->routeIs('users.*') ? 'data-active=true' : '' }}>
                        Utilisateurs
                    </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button style="display:inline-flex; align-items:center; gap:8px; padding:8px 16px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.15); border-radius:10px; color:white; font-size:13px; font-weight:600; cursor:pointer; transition:all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.18)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                            <div>{{ Auth::user()->name }}</div>
                            <div>
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Déconnexion') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" style="display:inline-flex; align-items:center; justify-content:center; padding:8px; border-radius:8px; color:rgba(255,255,255,0.6); background:transparent; border:none; cursor:pointer;">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" style="background:#0f172a; border-top:1px solid rgba(255,255,255,0.08);">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('dashboard') }}" style="display:block; padding:10px 14px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; color:{{ request()->routeIs('dashboard') ? 'white' : 'rgba(255,255,255,0.6)' }}; background:{{ request()->routeIs('dashboard') ? 'rgba(255,255,255,0.12)' : 'transparent' }};">
                Tableau de bord
            </a>
            <a href="{{ route('participants.index') }}" style="display:block; padding:10px 14px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; color:{{ request()->routeIs('participants.*') ? 'white' : 'rgba(255,255,255,0.6)' }}; background:{{ request()->routeIs('participants.*') ? 'rgba(255,255,255,0.12)' : 'transparent' }};">
                Participants
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}" style="display:block; padding:10px 14px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; color:{{ request()->routeIs('users.*') ? 'white' : 'rgba(255,255,255,0.6)' }}; background:{{ request()->routeIs('users.*') ? 'rgba(255,255,255,0.12)' : 'transparent' }};">
                Utilisateurs
            </a>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div style="padding:16px; border-top:1px solid rgba(255,255,255,0.08);">
            <div style="padding:0 14px 12px;">
                <div style="font-weight:700; font-size:14px; color:white;">{{ Auth::user()->name }}</div>
                <div style="font-size:12px; color:rgba(255,255,255,0.5);">{{ Auth::user()->email }}</div>
            </div>

            <div class="space-y-1">
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
