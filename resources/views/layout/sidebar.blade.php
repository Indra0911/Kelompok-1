<aside id="sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0 mr-9">

    <div class="h-full px-3 py-4 overflow-y-auto bg-white">
        <!-- Logo -->
        <style>
            /* Efek bergetar untuk teks */
            .hover-shake:hover {
                animation: shake 0.4s ease-in-out;
            }

            @keyframes shake {
                0% {
                    transform: translate(0, 0);
                }

                20% {
                    transform: translate(-2px, 0);
                }

                40% {
                    transform: translate(2px, 0);
                }

                60% {
                    transform: translate(-2px, 0);
                }

                80% {
                    transform: translate(2px, 0);
                }

                100% {
                    transform: translate(0, 0);
                }
            }

            /* Efek muter smooth untuk logo */
            .hover-rotate:hover {
                animation: rotateSmooth 0.6s ease-in-out;
            }

            @keyframes rotateSmooth {
                0% {
                    transform: rotate(0deg);
                }

                50% {
                    transform: rotate(-15deg);
                }

                100% {
                    transform: rotate(0deg);
                }
            }
        </style>

        <a href="#" class="flex items-center ps-2.5 mb-5 gap-x-3">
            @php
                $sidebarLogo = \App\Models\Setting::get('app_logo')
                    ? asset('storage/' . \App\Models\Setting::get('app_logo'))
                    : asset('default-logo.png');
            @endphp
            <!-- Logo muter -->
            <img src="{{ $sidebarLogo }}" alt="Stockify Logo"
                class="h-16 w-auto object-contain rounded-full hover-rotate">

            <!-- Teks bergetar -->
            <span class="font-bold text-4xl hover-shake">
                {{ cache()->rememberForever('app_name', fn() => \App\Models\Setting::get('app_name', 'Stockify')) }}
            </span>
        </a>





        <!-- Menu untuk Admin -->
        @if (Auth::check() && Auth::user()->role == 'admin')
            <ul class="space-y-2 font-medium">

                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->routeIs('admin.dashboard')
                            ? 'bg-gray-200 text-black font-semibold'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="home" class="w-5 h-5"></i>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                {{-- Pengguna --}}
                <li>
                    <a href="{{ route('admin.pengguna.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->routeIs('admin.pengguna.index')
                            ? 'bg-gray-200 text-black font-semibold'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="users" class="w-5 h-5"></i>
                        <span class="ms-3">Kelola Pengguna</span>
                    </a>
                </li>

                {{-- Kategori Produk --}}
                <li>
                    <a href="{{ route('admin.kategori.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->routeIs('admin.kategori.index')
                            ? 'bg-gray-200 text-black font-semibold'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="grid" class="w-5 h-5"></i>
                        <span class="ms-3">Kategori Produk</span>
                    </a>
                </li>

                {{-- Atribut Produk --}}
                <li>
                    <a href="{{ route('admin.atribut.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->routeIs('admin.atribut.index')
                            ? 'bg-gray-200 text-black font-semibold'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="sliders" class="w-5 h-5"></i>
                        <span class="ms-3">Atribut Produk</span>
                    </a>
                </li>

                {{-- Produk --}}
                <li>
                    <a href="{{ route('admin.produk.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->routeIs('admin.produk.index')
                            ? 'bg-gray-200 text-black font-semibold'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="shopping-bag" class="w-5 h-5"></i>
                        <span class="ms-3">Produk</span>
                    </a>
                </li>

                {{-- Supplier --}}
                <li>
                    <a href="{{ route('admin.supplier.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->routeIs('admin.supplier.index')
                            ? 'bg-gray-200 text-black font-semibold'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="truck" class="w-5 h-5"></i>
                        <span class="ms-3">Supplier</span>
                    </a>
                </li>

                {{-- Laporan --}}
                <li x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center w-full p-2 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200">
                        <i data-feather="file-text" class="w-4 h-4 mr-2"></i>
                        <span class="flex-1 text-left">Laporan</span>
                        <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform duration-300 transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <ul x-show="open" x-transition class="pl-6 mt-1 space-y-1 text-sm text-gray-600">
                        <li>
                            <a href="{{ route('admin.laporan.transaksi') }}"
                                class="flex items-center p-2 rounded group transition-all duration-200 ease-out
                                       hover:bg-gray-100 hover:-translate-y-[2px]
                                       hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                <i data-feather="repeat"
                                    class="w-4 h-4 mr-2 text-blue-800 text-opacity-60 group-hover:text-opacity-100 transition"></i>
                                <span
                                    class="text-blue-800 text-opacity-60 group-hover:text-opacity-100 transition">Transaksi</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.laporan.stok') }}"
                                class="flex items-center p-2 rounded transition-all duration-200 ease-out
                                       hover:bg-gray-100 hover:-translate-y-[2px]
                                       hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                <i data-feather="box" class="w-4 h-4 mr-2 text-red-800"></i>
                                <span class="text-red-800">Stok Barang</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.aktivitas.index') }}"
                                class="flex items-center p-2 rounded transition-all duration-200 ease-out
                                       hover:bg-gray-100 hover:-translate-y-[2px]
                                       hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                <i data-feather="activity" class="w-4 h-4 mr-2 text-green-800"></i>
                                <span class="text-green-800">Aktivitas</span>
                            </a>
                        </li>


                    </ul>
                </li>

                {{-- Stok Barang --}}
                <li x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center w-full p-2 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200">
                        <i data-feather="layers" class="w-4 h-4 mr-2"></i>
                        <span class="flex-1 text-left">Stok</span>
                        <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform duration-300 transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <ul x-show="open" x-transition class="pl-6 mt-1 space-y-1 text-sm text-gray-600">
                        <li>
                            <a href="{{ route('admin.stok.riwayat') }}"
                                class="flex items-center p-2 rounded group transition-all duration-200 ease-out
                                       hover:bg-gray-100 hover:-translate-y-[2px]
                                       hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                <i data-feather="list"
                                    class="w-4 h-4 mr-2 text-purple-800 text-opacity-60 group-hover:text-opacity-100 transition"></i>
                                <span class="text-purple-800 text-opacity-60 group-hover:text-opacity-100 transition">
                                    Riwayat Transaksi
                                </span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.opname.index') }}"
                                class="flex items-center p-2 rounded transition-all duration-200 ease-out
                                       hover:bg-gray-100 hover:-translate-y-[2px]
                                       hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                <i data-feather="clipboard" class="w-4 h-4 mr-2 text-teal-800"></i>
                                <span class="text-teal-1000">Stok Opname</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.stok.minimum') }}"
                                class="flex items-center p-2 rounded transition-all duration-200 ease-out
                                       hover:bg-gray-100 hover:-translate-y-[2px]
                                       hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                <i data-feather="alert-triangle" class="w-4 h-4 mr-2 text-yellow-800"></i>
                                <span class="text-yellow-800">Atur Stok Minimum</span>
                            </a>
                        </li>

                    </ul>
                </li>
        @endif















        <!-- Menu untuk Manajer Gudang -->
        @if (auth()->user()->role === 'manajer')
            <ul class="space-y-2 font-medium">

                <li>
                    <a href="{{ route('manajer.dashboard') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                               {{ request()->routeIs('manajer.dashboard')
                                   ? 'bg-gray-200 text-black font-semibold'
                                   : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="home" class="w-5 h-5"></i>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('manajer.produk.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                               {{ request()->is('manajer/produk*')
                                   ? 'bg-gray-200 text-black font-semibold'
                                   : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="shopping-bag" class="w-5 h-5"></i>
                        <span class="ms-3">Lihat Produk</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('manajer.supplier.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                               {{ request()->is('manajer/supplier*')
                                   ? 'bg-gray-200 text-black font-semibold'
                                   : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="truck" class="w-5 h-5"></i>
                        <span class="ms-3">Lihat Supplier</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('manajer.transaksi.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                               {{ request()->is('manajer/transaksi*')
                                   ? 'bg-gray-200 text-black font-semibold'
                                   : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="repeat" class="w-5 h-5"></i>
                        <span class="ms-3">Transaksi Stok</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('manajer.opname.index') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                    {{ request()->is('manajer/opname*')
                        ? 'bg-gray-200 text-black font-semibold'
                        : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="clipboard" class="w-5 h-5"></i>
                        <span class="ms-3">Stok Opname</span>
                    </a>
                </li>


                {{-- Laporan --}}
                <ul x-show="open" x-transition class="pl-6 mt-1 space-y-1 text-sm text-gray-600 list-none">
                    <li x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center w-full p-2 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200">
                            <i data-feather="file-text" class="w-4 h-4 mr-2"></i>
                            <span class=" text-left">Laporan</span>
                            <svg :class="{ 'rotate-180': open }"
                                class="w-4 h-4 transition-transform duration-300 transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <ul x-show="open" x-transition class="pl-6 mt-1 space-y-1 text-sm text-gray-600 list-none">
                            <li>
                                <a href="{{ route('manajer.laporan.stokbarang') }}"
                                    class="flex items-center p-2 rounded group transition-all duration-200 ease-out
                                    hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                    <i data-feather="box"
                                        class="w-4 h-4 mr-2 text-red-800 text-opacity-60 group-hover:text-opacity-100 transition"></i>
                                    <span class="text-red-800 text-opacity-60 group-hover:text-opacity-100 transition">
                                        Stok Barang
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('manajer.laporan.trx') }}"
                                    class="flex items-center p-2 rounded group transition-all duration-200 ease-out
                                    hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                                    <div class="flex items-center mr-2 gap: 2px;">
                                        <i data-feather="arrow-up-circle"
                                            class="w-4 h-4 text-blue-800 text-opacity-60 group-hover:text-opacity-100 transition"></i>
                                        <i data-feather="arrow-down-circle"
                                            class="w-4 h-4 text-blue-800 text-opacity-60 group-hover:text-opacity-100 transition"></i>
                                    </div>
                                    <span
                                        class="text-blue-800 text-opacity-60 group-hover:text-opacity-100 transition">
                                        Barang Masuk/Keluar
                                    </span>
                                </a>
                            </li>

                        </ul>
                    </li>
                </ul>
        @endif











        <!-- Menu untuk Staff Gudang -->
        @if (auth()->user()->role === 'staff')
            <ul class="space-y-2 font-medium">

                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('staff.dashboard') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->is('staff/dashboard*')
                            ? 'bg-gray-200 text-black font-semibold cursor-default pointer-events-none'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="home" class="w-5 h-5"></i>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                {{-- Stok Konfirmasi --}}
                <li>
                    <a href="{{ route('staff.konfirmasi') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->is('staff/konfirmasi*')
                            ? 'bg-gray-200 text-black font-semibold cursor-default pointer-events-none'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="check-circle" class="w-5 h-5"></i>
                        <span class="ms-3 flex items-center gap-2">
                            Stok Konfirmasi
                            @if (isset($pendingCount) && $pendingCount > 0)
                                <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                    {{ $pendingCount }}
                                </span>
                            @endif
                        </span>
                    </a>
                </li>

                {{-- Opname --}}
                <li>
                    <a href="{{ route('staff.opname') }}"
                        class="flex items-center p-2 rounded-lg transition-all duration-200 ease-out
                        {{ request()->is('staff/opname*')
                            ? 'bg-gray-200 text-black font-semibold cursor-default pointer-events-none'
                            : 'text-gray-900 hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]' }}">
                        <i data-feather="clipboard" class="w-5 h-5"></i>
                        <span class="ms-3">Opname</span>
                    </a>
                </li>





        @endif
        </ul>
    </div>
</aside>
