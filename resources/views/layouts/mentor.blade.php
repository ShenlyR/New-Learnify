<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans">
<div class="flex min-h-screen">

    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col fixed h-full z-10">
        <div class="px-6 py-6">
            <span class="text-2xl font-bold text-[#1e3a8a]">Learni<span class="text-[#facc15]">fy</span></span>
            <p class="text-xs text-gray-500 mt-1">Bimbel SMA — Mentor</p>
        </div>

        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-md bg-blue-300 flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-black truncate w-32">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">Mentor</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            @php
                $menus = [
                    ['route' => 'mentor.dashboard',  'icon' => 'ti-layout-dashboard', 'label' => 'Dashboard'],
                    ['route' => 'mentor.kelas',      'icon' => 'ti-school',           'label' => 'Daftar Kelas'],
                    ['route' => 'mentor.materi',     'icon' => 'ti-book',             'label' => 'Daftar Materi'],
                    ['route' => 'mentor.tryout',     'icon' => 'ti-clipboard-list',   'label' => 'Daftar Tryout'],
                    ['route' => 'mentor.pembayaran', 'icon' => 'ti-cash',             'label' => 'Daftar Pembayaran'],
                ];
            @endphp
            @foreach($menus as $menu)
                <a href="{{ route($menu['route']) }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                        {{ request()->routeIs($menu['route'])
                            ? 'bg-blue-100 text-[#1e3a8a] shadow-sm'
                            : 'text-gray-700 hover:bg-blue-50' }}">
                    <i class="ti {{ $menu['icon'] }} text-lg"></i>
                    {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="px-4 py-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-2.5 w-full rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 transition">
                    <i class="ti ti-logout text-lg"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#1e3a8a]">{{ $title ?? 'Dashboard' }}</h1>
                <p class="text-sm text-gray-500">{{ $subtitle ?? '' }}</p>
            </div>
            <span class="text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="ti ti-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="ti ti-circle-x"></i> {{ session('error') }}
            </div>
        @endif

        {{ $slot ?? '' }}
        @yield('content')
    </main>
</div>
@livewireScripts
</body>
</html>
