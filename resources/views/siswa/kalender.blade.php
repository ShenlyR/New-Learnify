@extends('layouts.siswa')

@section('title', 'Kalender')
@section('subtitle', 'Jadwal belajar kamu')

@section('content')

@if($jadwals->isEmpty() && $tryouts->isEmpty())
    <div class="bg-white rounded-xl p-10 text-center text-gray-400 shadow-sm">
        <i class="ti ti-calendar-off text-4xl mb-2"></i>
        <p class="mb-3">Belum ada jadwal. Pilih mentor terlebih dahulu!</p>
        <a href="{{ route('siswa.mentor') }}"
           class="inline-block bg-[#1E3A8A] text-white text-sm px-5 py-2 rounded-full hover:bg-[#60A5FA] transition">
            Pilih Mentor
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Jadwal Kelas --}}
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <i class="ti ti-calendar text-lg"></i> Jadwal Kelas
            </h3>
            @forelse($jadwals as $jadwal)
                <div class="flex items-center gap-4 p-3 rounded-lg bg-blue-50 mb-2">
                    <div class="text-center min-w-[40px]">
                        <p class="text-xl font-bold text-[#1E3A8A]">
                            {{ \Carbon\Carbon::parse($jadwal->hari)->format('d') }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($jadwal->hari)->translatedFormat('M') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#1E3A8A]">
                            {{ $siswa->kelas?->nama_kelas ?? 'Kelas' }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $jadwal->jam_mulai }} – {{ $jadwal->jam_selesai }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada jadwal kelas</p>
            @endforelse
        </div>

        {{-- Jadwal Tryout --}}
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <i class="ti ti-clipboard-list text-lg"></i> Jadwal Tryout
            </h3>
            @forelse($tryouts as $tryout)
                <div class="flex items-center gap-4 p-3 rounded-lg bg-yellow-50 mb-2">
                    <div class="text-center min-w-[40px]">
                        <p class="text-xl font-bold text-[#92400E]">
                            {{ \Carbon\Carbon::parse($tryout->tanggal_tryout)->format('d') }}
                        </p>
                        <p class="text-xs text-[#92400E]">
                            {{ \Carbon\Carbon::parse($tryout->tanggal_tryout)->translatedFormat('M') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-[#92400E]">{{ $tryout->nama_tryout }}</p>
                        <p class="text-xs text-gray-500">
                            Nilai: {{ $tryout->pivot->nilai ?? 'Belum dikerjakan' }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada tryout</p>
            @endforelse
        </div>
    </div>
@endif

@endsection