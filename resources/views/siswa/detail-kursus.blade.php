@extends('layouts.siswa')

@section('title', $materi->judul_materi)
@section('subtitle', 'Detail Materi')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kiri: Video & Info & Soal --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Video YouTube --}}
        @if($materi->link_video)
            @php
                preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $materi->link_video, $matches);
                $videoId = $matches[1] ?? null;
            @endphp
            @if($videoId)
                <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                    <div class="relative" style="padding-top: 56.25%;">
                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                class="absolute top-0 left-0 w-full h-full"
                                frameborder="0"
                                allowfullscreen></iframe>
                    </div>
                </div>
            @endif
        @endif

        {{-- Info Materi --}}
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <span class="inline-block bg-[#FEF9C3] text-[#92400E] text-xs font-medium px-2 py-0.5 rounded-full mb-3">
                {{ $materi->mata_pelajaran ?? 'Umum' }}
            </span>
            <h2 class="text-xl font-bold text-[#1E3A8A] mb-1">{{ $materi->judul_materi }}</h2>
            <p class="text-sm text-gray-500 mb-3">oleh {{ $materi->mentor?->nama_mentor ?? '-' }}</p>
            <p class="text-sm text-gray-600 leading-relaxed">{{ $materi->deskripsi }}</p>

            {{-- Link YouTube --}}
            @if($materi->link_video)
                <div class="mt-3 flex items-center gap-2">
                    <i class="ti ti-brand-youtube text-red-500 text-lg"></i>
                    <a href="{{ $materi->link_video }}" target="_blank"
                       class="text-sm text-[#1E3A8A] hover:underline">
                        Tonton di YouTube
                    </a>
                </div>
            @endif
        </div>

</div>

@endsection