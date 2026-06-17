@extends('layouts.siswa')

@section('title', 'Leaderboard')
@section('subtitle', 'Rekap nilai & peringkat siswa')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Leaderboard --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-[#1E3A8A]">Peringkat Siswa</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-[#1E3A8A] text-white">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Nama Siswa</th>
                    <th class="px-4 py-3 text-center">Tryout</th>
                    <th class="px-4 py-3 text-center">Total Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaderboard as $i => $s)
                    <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}
                               {{ $s->id_siswa === auth()->user()->siswa->id_siswa ? 'ring-2 ring-inset ring-[#FACC15]' : '' }}">
                        <td class="px-4 py-3">
                            @if($i === 0)
                                <span class="text-yellow-500 font-bold text-lg">🥇</span>
                            @elseif($i === 1)
                                <span class="text-gray-400 font-bold text-lg">🥈</span>
                            @elseif($i === 2)
                                <span class="text-orange-400 font-bold text-lg">🥉</span>
                            @else
                                <span class="text-gray-500">{{ $i + 1 }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-[#111827]">
                            {{ $s->nama_siswa }}
                            @if($s->id_siswa === auth()->user()->siswa->id_siswa)
                                <span class="ml-1 text-xs bg-[#FEF9C3] text-[#92400E] px-1.5 py-0.5 rounded-full">Kamu</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-gray-500">{{ $s->total_tryout }}</td>
                        <td class="px-4 py-3 text-center font-bold text-[#1E3A8A]">{{ $s->total_nilai }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Rekap Nilai Saya --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-[#1E3A8A]">Rekap Nilai Saya</h3>
        </div>
        <div class="p-4 space-y-3">
            @forelse($nilai_saya as $tryout)
                <div class="p-3 rounded-lg bg-blue-50">
                    <p class="text-sm font-medium text-[#1E3A8A]">{{ $tryout->nama_tryout }}</p>
                    <div class="flex items-center justify-between mt-1">
                        <p class="text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($tryout->tanggal_tryout)->translatedFormat('d F Y') }}
                        </p>
                        <span class="text-lg font-bold text-[#1E3A8A]">{{ $tryout->pivot->nilai ?? '-' }}</span>
                    </div>
                    {{-- Progress Bar --}}
                    <div class="mt-2 bg-white rounded-full h-1.5">
                        <div class="bg-[#22C55E] h-1.5 rounded-full"
                             style="width: {{ min($tryout->pivot->nilai ?? 0, 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-6">Belum ada nilai tryout</p>
            @endforelse
        </div>
    </div>
</div>

@endsection