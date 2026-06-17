@extends('layouts.siswa')

@section('title', 'Tanya Mentor')
@section('subtitle', 'Pilih mentor untuk mulai belajar')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($mentors as $mentor)
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">

            {{-- Foto Mentor --}}
            <div class="flex items-center gap-4 mb-4">
                @if($mentor->foto)
                    <img src="{{ Storage::url($mentor->foto) }}"
                         class="w-14 h-14 rounded-full object-cover border-2 border-[#FACC15]">
                @else
                    <div class="w-14 h-14 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white font-bold text-lg">
                        {{ strtoupper(substr($mentor->nama_mentor, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <p class="font-semibold text-[#111827]">{{ $mentor->nama_mentor }}</p>
                    <span class="inline-block bg-[#FEF9C3] text-[#92400E] text-xs px-2 py-0.5 rounded-full">
                        {{ $mentor->mata_pelajaran ?? 'Umum' }}
                    </span>
                </div>
            </div>

            {{-- Jadwal Mentor --}}
            <div class="border-t border-gray-100 pt-3 mb-4">
                <p class="text-xs text-gray-500 mb-2 font-medium">Jadwal Mengajar:</p>
                @forelse($mentor->kelas as $kelas)
                    @if($kelas->jadwal)
                        <div class="flex items-center gap-2 text-xs text-gray-600 mb-1">
                            <i class="ti ti-clock text-[#1E3A8A]"></i>
                            {{ \Carbon\Carbon::parse($kelas->jadwal->hari)->translatedFormat('l, d F Y') }}
                            — {{ $kelas->jadwal->jam_mulai }} s/d {{ $kelas->jadwal->jam_selesai }}
                        </div>
                    @endif
                @empty
                    <p class="text-xs text-gray-400">Belum ada jadwal</p>
                @endforelse
            </div>

            {{-- Tombol Pilih --}}
            @if($siswa->id_kelas && $mentor->kelas->contains('id_kelas', $siswa->id_kelas))
                <span class="w-full inline-block text-center bg-green-50 text-green-700 text-sm py-2 rounded-lg font-medium">
                    <i class="ti ti-check"></i> Mentor Kamu
                </span>
            @else
                <form method="POST" action="{{ route('siswa.mentor.pilih', $mentor->id_mentor) }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-[#1E3A8A] text-white text-sm py-2 rounded-lg hover:bg-[#60A5FA] transition">
                        Pilih Mentor
                    </button>
                </form>
            @endif
        </div>
    @empty
        <div class="col-span-3 bg-white rounded-xl p-10 text-center text-gray-400 shadow-sm">
            <i class="ti ti-users-off text-4xl mb-2"></i>
            <p>Belum ada mentor tersedia</p>
        </div>
    @endforelse
</div>

@endsection