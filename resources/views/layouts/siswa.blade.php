<!DoCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>Learnify - @yield('title', 'Dashboard')</title> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>

<body class="bg-gray- font-sans">
    <div class="flex min-h-screen">

        {{-- sidebar --}}
        <aside class="w-64 bg-white border-r border-gray flex flex-col fixed h-full z-10">

        {{-- logo --}}
    <div class="px-6 py-6">
        <span class="text-2xl font-bold text-[#1e3a8a]">Learni<span class="text-[#facc15]">fy</span></span>
        <p class="text-xs text-gray-500 mt-1">Bimbel SMA</p>
    </div>

    {{-- profile --}}
    <div class="px-6 py-4 border-">
        <div class="flex items-center gap-3">
            @if(Auth::user()->siswa?->foto)
                <img src="{{ Storage::url(Auth::user()->siswa->foto) }}"
                    class="w-10 h-10 rounded-full object-cover border-2 border-[#facc15]">
            @else
                <div class="w-10 h-10 rounded-md bg-blue-300 flex items-center justify-center text-black font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <p class="text-sm font-semibold text-black truncate w-32">{{ Auth::user()->name }}</p>
                {{-- <p class="text-xs text-gray-500">Kelas{{ Auth::user()->siswa?->tingkat_kelas ?? '-' }}</p> --}}
            </div>
        </div>
    </div>

    {{-- menu --}}
    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        @php
            $menus = [
                ['route' => 'siswa.dashboard',   'icon' => 'ti-layout-dashboard',  'label' => 'Dashboard'], 
                ['route' => 'siswa.kursus',      'icon' => 'ti-book',              'label' => 'Materi'], 
                ['route' => 'siswa.tryout',      'icon' => 'ti-book',              'label' => 'Tryout'], 
                ['route' => 'siswa.mentor',      'icon' => 'ti-users',              'label' => 'Tanya Mentor'], 
                ['route' => 'siswa.leaderboard', 'icon' => 'ti-trophy',            'label' => 'Leaderboard'], 
            ]
        @endphp

        @foreach ( $menus as $menu )
            <a href="{{ route($menu['route']) }}"
                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs($menu['route']) 
                        ? 'bg-blue-400 text-white shadow'
                        : 'text-black hover:bg-blue-400' }}"> 
                <i class="ti {{ $menu['icon'] }} text-lg"></i>
                {{ $menu['label'] }}
            </a>
        @endforeach
        </nav>

        {{-- logout button --}}
        <div class="px-4 py-4 border-t border-white">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 px-4 py-2.5 w-full rounded-lg text-sm font-medium text-red-500 transition">
                    <i class="ti ti-logout text-lg"></i>
                    Keluar
                </button>
            </form> 
        </div>
    </aside>

    {{-- main --}}
    <main class="flex-1 ml-64 p-6">

        {{-- top bar --}}
        <div class="flex items-center justify-between  mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#1e3a8a]">@yield('title', 'Dashboard')</h1>
                <p class="text-sm text-gray-500">@yield('subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
            
        {{-- messages --}}
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-black px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="ti ti-circle-check text-black"></i>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
        </main>
    </div>

</body>
