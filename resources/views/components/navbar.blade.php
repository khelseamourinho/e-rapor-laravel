<nav class="bg-white sticky top-0 z-30 w-full shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-gray-800 hover:text-[#0057e7] transition-colors">
                    E-Rapor
                </a>
            </div>

            <div class="flex items-center space-x-2 sm:space-x-4">
                @auth
                    {{-- Menu khusus siswa --}}
                    @if (auth()->user()->isSiswa())
                        <a href="{{ route('daftar_rapor') }}"
                           class="px-3.5 py-1.5 text-sm font-medium rounded-md transition-colors duration-200 {{ request()->routeIs('daftar_rapor') || request()->routeIs('rapor.show') ? 'text-[#0057e7] bg-blue-50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Daftar Rapor
                        </a>
                    @endif

                    {{-- Menu khusus guru --}}
                    @if (auth()->user()->isGuru())
                        <a href="{{ route('kelola_rapor.index') }}"
                           class="px-3.5 py-1.5 text-sm font-medium rounded-md transition-colors duration-200 {{ request()->routeIs('kelola_rapor.*') ? 'text-[#0057e7] bg-blue-50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Kelola Rapor
                        </a>
                    @endif

                    {{-- Menu khusus admin --}}
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('kelola_user.index') }}"
                           class="px-3.5 py-1.5 text-sm font-medium rounded-md transition-colors duration-200 {{ request()->routeIs('kelola_user.*') ? 'text-[#0057e7] bg-blue-50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Kelola User
                        </a>
                        <a href="{{ route('kelola_penempatan.index') }}"
                           class="px-3.5 py-1.5 text-sm font-medium rounded-md transition-colors duration-200 {{ request()->routeIs('kelola_penempatan.*') ? 'text-[#0057e7] bg-blue-50 font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            Penempatan Rapor
                        </a>
                    @endif

                    <span class="hidden sm:inline-block text-xs text-gray-500 border-l border-gray-200 pl-3">
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3.5 py-1.5 text-sm font-medium rounded-md text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-1.5 text-sm font-medium rounded-md transition-colors duration-200 {{ request()->routeIs('login') ? 'text-[#0057e7] bg-blue-50 font-semibold' : 'text-white bg-[#0057e7] hover:bg-blue-700' }}">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="grid grid-cols-4 h-[3px] w-full">
        <div class="bg-[#0057e7]"></div>
        <div class="bg-[#d62d20]"></div>
        <div class="bg-[#ffa700]"></div>
        <div class="bg-[#008744]"></div>
    </div>
</nav>
