<nav
    class="fixed top-0 left-0 right-0 z-40 bg-white border-b border-gray-200 shadow px-6 py-3 flex justify-between items-center h-16 pl-64">

    {{-- Greeting --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">👋 Selamat Datang, {{ auth()->user()->name }}</h1>
    </div>

    {{-- Dropdown Avatar --}}
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
            <img src="{{ asset('storage/profile/' . Auth::user()->profile_photo) }}"
                class="w-8 h-8 rounded-full object-cover" alt="Foto Profil">
        </button>

        {{-- Dropdown Menu --}}
        <div x-show="open" @click.away="open = false"
            class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg z-50 divide-y divide-gray-100 border border-gray-200">

            {{-- User Info --}}
            <div class="px-4 py-3">
                <span class="block text-sm font-medium text-gray-900">{{ Auth::user()->name }}</span>
                <span class="block text-sm text-gray-500 truncate">{{ Auth::user()->email }}</span>
            </div>

            {{-- Menu List --}}
            <ul class="py-2 text-sm text-gray-700">
                <li>
                    <a href="{{ route('profile') }}"
                       class="block px-4 py-2 bg-white shadow-sm rounded transition-all duration-300 ease-out transform hover:translate-x-1 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-300/40 hover:scale-105">
                       Profil
                    </a>
                </li>

                @if(Auth::user()->role === 'manajer')
                    <li>
                        <a href="{{ route('manajer.dashboard') }}"
                           class="block px-4 py-2 bg-white shadow-sm rounded transition-all duration-300 ease-out transform hover:translate-x-1 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-300/40 hover:scale-105">
                           Dashboard Manajer
                        </a>
                    </li>
                @elseif(Auth::user()->role === 'staff')
                    <li>
                        <a href="{{ route('staff.dashboard') }}"
                           class="block px-4 py-2 bg-white shadow-sm rounded transition-all duration-300 ease-out transform hover:translate-x-1 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-300/40 hover:scale-105">
                           Dashboard Staff
                        </a>
                    </li>
                @else
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="block px-4 py-2 bg-white shadow-sm rounded transition-all duration-300 ease-out transform hover:translate-x-1 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-300/40 hover:scale-105">
                           Dashboard
                        </a>
                    </li>
                @endif

                @if (Auth::user()->role === 'admin')
                    <li>
                        <a href="{{ route('settings.index') }}"
                           class="block px-4 py-2 bg-white shadow-sm rounded transition-all duration-300 ease-out transform hover:translate-x-1 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-300/40 hover:scale-105">
                           Settings
                        </a>
                    </li>
                @endif

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-red-600 w-full text-left block px-4 py-2 bg-white shadow-sm rounded transition-all duration-300 ease-out transform hover:translate-x-1 hover:-translate-y-1 hover:shadow-lg hover:shadow-red-300/40 hover:scale-105">
                            Log out
                        </button>
                    </form>
                </li>
            </ul>

        </div>
    </div>
</nav>
