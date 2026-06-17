@extends('layouts.siswa')

@section('title', 'Dashboard')
@section('subtitle', '')

@section('content')

<div class="flex gap-6">

    {{-- KONTEN UTAMA (kiri) --}}
    <div class="flex-1 space-y-6">

        {{-- Hero Banner --}}
        <div class="relative w-full rounded-2xl overflow-hidden p-7"
             style="background: linear-gradient(135deg, #1E3A8A 0%, #3B5FBF 50%, #60A5FA 100%);">
            <div class="relative z-10">
                <span class="inline-block bg-white/20 text-white text-xs font-medium px-3 py-1 rounded-full mb-3">
                    Platform Bimbel SMA
                </span>
                <h2 class="text-2xl font-bold text-white leading-tight mb-2">
                    Tingkatkan Kemampuan Belajar Kamu. Bersama Learnify! 🚀
                </h2>
                <p class="text-blue-100 text-sm mb-5">
                    Belajar lebih mudah dengan video, latihan soal, dan mentor terbaik.
                </p>
                <a href="{{ route('siswa.kursus') }}"
                   class="inline-flex items-center gap-2 bg-[#FACC15] text-[#1E3A8A] text-sm font-bold px-5 py-2.5 rounded-full hover:bg-yellow-300 transition shadow">
                    <i class="ti ti-book-open"></i> Mulai Belajar
                </a>
            </div>

            {{-- Dekorasi lingkaran --}}
            <div class="absolute -right-8 -top-8 w-48 h-48 bg-white/5 rounded-full"></div>
            <div class="absolute -right-4 -bottom-12 w-64 h-64 bg-white/5 rounded-full"></div>
            <div class="absolute right-24 top-4 w-20 h-20 bg-white/10 rounded-full"></div>
        </div>

        {{-- 3 Kartu Statistik --}}
        <div class="grid grid-cols-3 gap-4">

            {{-- Total Materi --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Total Materi</span>
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                        <i class="ti ti-book text-[#1E3A8A] text-lg"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-[#1E3A8A]">{{ $totalMateri }}</p>
                <p class="text-xs text-gray-400 mt-1">
                    Kelas {{ auth()->user()->siswa?->tingkat_kelas ?? '-' }}
                </p>
            </div>

            {{-- Nilai Tertinggi --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Nilai Tertinggi</span>
                    <div class="w-9 h-9 bg-yellow-50 rounded-xl flex items-center justify-center">
                        <i class="ti ti-trophy text-[#FACC15] text-lg"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-[#1E3A8A]">
                    {{ $nilaiTertinggi ?? '-' }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $tryoutTertinggi ?? 'Belum ada tryout' }}
                </p>
            
            </div>

            {{-- Materi Terselesaikan --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Materi Selesai</span>
                    <div class="w-9 h-9 bg-green-50 rounded-xl flex items-center justify-center">
                        <i class="ti ti-circle-check text-[#22C55E] text-lg"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-[#1E3A8A]">{{ $materiSelesai }}</p>
                <p class="text-xs text-gray-400 mt-1">dari {{ $totalMateri }} materi</p>
                {{-- Progress Bar --}}
                <div class="mt-3 bg-gray-100 rounded-full h-1.5">
                    <div class="bg-[#22C55E] h-1.5 rounded-full transition-all"
                         style="width: {{ $totalMateri > 0 ? round(($materiSelesai / $totalMateri) * 100) : 0 }}%">
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $totalMateri > 0 ? round(($materiSelesai / $totalMateri) * 100) : 0 }}% selesai
                </p>
            </div>
        </div>

        {{-- Semua Bimbel --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-[#111827] text-base">Semua Bimbel</h3>
                <a href="{{ route('siswa.kursus') }}"
                   class="text-xs text-[#1E3A8A] font-medium hover:underline flex items-center gap-1">
                    Lihat Semua <i class="ti ti-chevron-right"></i>
                </a>
            </div>

            @if($materis->isEmpty())
                <div class="text-center py-8 text-gray-400">
                    <i class="ti ti-book-off text-3xl mb-2 block"></i>
                    <p class="text-sm">Belum ada materi tersedia</p>
                </div>
            @else
                <div class="grid grid-cols-3 gap-4">
                    @foreach($materis->take(3) as $materi)
                        <a href="{{ route('siswa.kursus.show', $materi->id_materi) }}"
                           class="group block rounded-xl overflow-hidden border border-gray-100 hover:shadow-md transition">

                            {{-- Thumbnail --}}
                            @php
                                preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $materi->link_video ?? '', $matches);
                                $videoId = $matches[1] ?? null;
                            @endphp
                            <div class="relative">
                                @if($videoId)
                                    <img src="https://img.youtube.com/vi/{{ $videoId }}/hqdefault.jpg"
                                         class="w-full h-28 object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    {{-- Gambar default sesuai mata pelajaran --}}
                                    <div class="w-full h-28 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                                        <i class="ti ti-book text-3xl text-[#1E3A8A]"></i>
                                    </div>
                                @endif
                                {{-- Play button overlay --}}
                                <div class="absolute inset-0 bg-black/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <div class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center">
                                        <i class="ti ti-player-play text-[#1E3A8A] text-lg"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3">
                                <span class="inline-block bg-[#FEF9C3] text-[#92400E] text-xs font-medium px-2 py-0.5 rounded-full mb-1.5">
                                    {{ $materi->mata_pelajaran ?? 'Umum' }}
                                </span>
                                <p class="text-sm font-semibold text-[#111827] line-clamp-2 leading-snug">
                                    {{ $materi->judul_materi }}
                                </p>
                                <div class="flex items-center gap-1.5 mt-2">
                                    <div class="w-5 h-5 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white text-xs font-bold">
                                        {{ strtoupper(substr($materi->mentor?->nama_mentor ?? 'M', 0, 1)) }}
                                    </div>
                                    <p class="text-xs text-gray-400 truncate">{{ $materi->mentor?->nama_mentor ?? '-' }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    </div>
</div>

@endsection