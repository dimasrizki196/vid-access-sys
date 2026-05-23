<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 sm:h-20 items-center">

            {{-- BAGIAN KIRI: LOGO & MENU DESKTOP --}}
            <div class="flex items-center h-full">

                {{-- Logo & Role Badge --}}
                <div class="flex items-center gap-3 shrink-0 mr-8">
                    <a href="{{ route('dashboard') }}"
                        class="text-xl sm:text-2xl font-black tracking-tighter text-gray-900">
                        MEDIATAMA<span class="text-blue-600">.</span>
                    </a>

                    {{-- Indikator Role --}}
                    @if (Auth::user()->isAdmin())
                        <span
                            class="hidden sm:inline-block px-2 py-0.5 bg-red-50 text-red-600 text-[9px] font-black uppercase tracking-widest rounded border border-red-100">Admin</span>
                    @else
                        <span
                            class="hidden sm:inline-block px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] font-black uppercase tracking-widest rounded border border-blue-100">Customer</span>
                    @endif
                </div>

                {{-- Menu Desktop (Garis Bawah / Tab Style) --}}
                <div class="hidden sm:flex items-center space-x-6 h-full">

                    <a href="{{ route('dashboard') }}"
                        class="inline-flex items-center h-full px-1 border-b-2 text-sm transition-colors duration-200
                              {{ request()->routeIs('dashboard') ? 'border-black text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:text-gray-900 hover:border-gray-300' }}">
                        Dashboard
                    </a>

                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.videos.index') }}"
                            class="inline-flex items-center h-full px-1 border-b-2 text-sm transition-colors duration-200
                                  {{ request()->routeIs('admin.videos.*') ? 'border-black text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:text-gray-900 hover:border-gray-300' }}">
                            Kelola Video
                        </a>
                        <a href="{{ route('admin.requests.index') }}"
                            class="inline-flex items-center h-full px-1 border-b-2 text-sm transition-colors duration-200
                                  {{ request()->routeIs('admin.requests.*') ? 'border-black text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:text-gray-900 hover:border-gray-300' }}">
                            Persetujuan
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                            class="inline-flex items-center h-full px-1 border-b-2 text-sm transition-colors duration-200
                                  {{ request()->routeIs('admin.users.*') ? 'border-black text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:text-gray-900 hover:border-gray-300' }}">
                            Manajemen User
                        </a>
                    @else
                        <a href="{{ route('catalog.index') }}"
                            class="inline-flex items-center h-full px-1 border-b-2 text-sm transition-colors duration-200
                                  {{ request()->routeIs('catalog.*') ? 'border-black text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:text-gray-900 hover:border-gray-300' }}">
                            Katalog Video
                        </a>
                        <a href="{{ route('access.my-requests') }}"
                            class="inline-flex items-center h-full px-1 border-b-2 text-sm transition-colors duration-200
                                  {{ request()->routeIs('access.*') ? 'border-black text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:text-gray-900 hover:border-gray-300' }}">
                            Pengajuan Saya
                        </a>
                    @endif
                </div>
            </div>

            {{-- BAGIAN KANAN: PROFIL DROPDOWN (DESKTOP) --}}
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-2 pr-2 pl-1.5 py-1.5 rounded-full text-sm font-bold text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition group focus:outline-none">
                            <div
                                class="w-8 h-8 bg-gray-100 border border-gray-200 rounded-full flex items-center justify-center text-[11px] text-gray-800 font-black uppercase group-hover:bg-gray-200 transition-colors">
                                {{ substr(Auth::user()->name, 0, 2) }}
                            </div>
                            <span class="text-xs truncate max-w-[120px]">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50 rounded-t-md">
                            <p class="text-xs font-black text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-bold text-gray-500 truncate mt-0.5">{{ Auth::user()->email }}
                            </p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')"
                            class="text-xs font-bold text-gray-700 hover:bg-gray-50 hover:text-black py-2.5">
                            Pengaturan Profil
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-xs font-bold text-red-600 hover:bg-red-50 py-2.5">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- TOMBOL HAMBURGER (MOBILE) --}}
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-gray-900 hover:bg-gray-50 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MENU MOBILE (SLIDE DOWN STYLE) --}}
    <div :class="{ 'block': open, 'hidden': !open }"
        class="sm:hidden bg-white border-b border-gray-100 shadow-lg absolute w-full z-40">
        <div class="pt-2 pb-4 space-y-1">

            <a href="{{ route('dashboard') }}"
                class="block pl-4 pr-4 py-3 border-l-4 text-sm transition-colors
                      {{ request()->routeIs('dashboard') ? 'border-black bg-gray-50 text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 hover:border-gray-300' }}">
                Dashboard
            </a>

            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.videos.index') }}"
                    class="block pl-4 pr-4 py-3 border-l-4 text-sm transition-colors
                          {{ request()->routeIs('admin.videos.*') ? 'border-black bg-gray-50 text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 hover:border-gray-300' }}">
                    Kelola Video
                </a>
                <a href="{{ route('admin.requests.index') }}"
                    class="block pl-4 pr-4 py-3 border-l-4 text-sm transition-colors
                          {{ request()->routeIs('admin.requests.*') ? 'border-black bg-gray-50 text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 hover:border-gray-300' }}">
                    Persetujuan
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="block pl-4 pr-4 py-3 border-l-4 text-sm transition-colors
                          {{ request()->routeIs('admin.users.*') ? 'border-black bg-gray-50 text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 hover:border-gray-300' }}">
                    Manajemen User
                </a>
            @else
                <a href="{{ route('catalog.index') }}"
                    class="block pl-4 pr-4 py-3 border-l-4 text-sm transition-colors
                          {{ request()->routeIs('catalog.*') ? 'border-black bg-gray-50 text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 hover:border-gray-300' }}">
                    Katalog Video
                </a>
                <a href="{{ route('access.my-requests') }}"
                    class="block pl-4 pr-4 py-3 border-l-4 text-sm transition-colors
                          {{ request()->routeIs('access.*') ? 'border-black bg-gray-50 text-gray-900 font-black' : 'border-transparent text-gray-500 font-bold hover:bg-gray-50 hover:text-gray-900 hover:border-gray-300' }}">
                    Pengajuan Saya
                </a>
            @endif
        </div>

        {{-- Profil Mobile --}}
        <div class="pt-4 pb-3 border-t border-gray-100 bg-gray-50/50">
            <div class="flex items-center px-4 gap-3 mb-4">
                <div
                    class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-sm text-black font-black uppercase shadow-sm">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div>
                    <div class="font-black text-sm text-gray-900">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] font-bold text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}"
                    class="block pl-4 pr-4 py-2.5 text-xs font-bold text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                    Pengaturan Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left pl-4 pr-4 py-2.5 text-xs font-bold text-red-600 hover:text-red-800 hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
