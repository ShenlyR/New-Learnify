@extends('layouts.siswa')

@section('title', 'Kursus')
@section('subtitle', 'Pilih materi sesuai kelas kamu')

@section('content')

    {{-- Filter Kelas --}}
    <div class="flex gap-3 mb-6">
        @foreach (['10', '11', '12'] as $kelas)
            <a href="{{ route('siswa.kursus', ['kelas' => $kelas]) }}"
                class="px-5 py-2 rounded-full text-sm font-medium transition
                  {{ $tingkatKelas == $kelas
                      ? 'bg-[#1E3A8A] text-white shadow'
                      : 'bg-white text-[#1E3A8A] border border-[#1E3A8A] hover:bg-blue-50' }}">
                Kelas {{ $kelas }}
            </a>
        @endforeach
    </div>

    {{-- Grid Materi --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
            $mapelPerKelas = [
                '10' => [
                ['nama' => 'Matematika', 'icon' => 'ti-ruler-2', 'warna' => 'bg-blue-300', 'id_materi' => 1],
                ['nama' => 'Bahasa Indonesia', 'icon' => 'ti-message-circle', 'warna' => 'bg-blue-300', 'id_materi' => 2],
                ['nama' => 'Bahasa Inggris', 'icon' => 'ti-language', 'warna' => 'bg-blue-300', 'id_materi' => 3],
            ],
            '11' => [
                ['nama' => 'Matematika', 'icon' => 'ti-ruler-2', 'warna' => 'bg-blue-300', 'id_materi' => 4],
                ['nama' => 'Fisika ', 'icon' => 'ti-message-circle', 'warna' => 'bg-blue-300', 'id_materi' => 5],
                ['nama' => 'Kimia', 'icon' => 'ti-atom', 'warna' => 'bg-blue-300', 'id_materi' => 6],
            ],
             '12' => [
                ['nama' => 'Biologi', 'icon' => 'ti-ruler-2', 'warna' => 'bg-blue-300', 'id_materi' => 7],
                ['nama' => 'Fisika ', 'icon' => 'ti-message-circle', 'warna' => 'bg-blue-300', 'id_materi' => 8],
                ['nama' => 'Matematika', 'icon' => 'ti-heart', 'warna' => 'bg-blue-300', 'id_materi' => 9],
             ],
        ];

            $daftarMapel = $mapelPerKelas[$tingkatKelas] ?? [];
        @endphp

        @if(empty($daftarMapel))
            <div class="col-span-full bg-white rounded-xl p-10 text-center text-gray-400 shadow-sm">
                <i class="ti ti-book-off text-4xl mb-2"></i>
                <p>Belum ada materi kelas {{ $tingkatKelas }}</p>
            </div>
        @else
            @foreach ($daftarMapel as $mapel )
            <a href="{{ route('siswa.kursus.show', $mapel['id_materi']) }}"
                class="rounded-2xl border p-6 flex flex-col items-start justify-center gap-3 hover:opacity-90 transition {{ $mapel['warna'] }} text-black h-32">
                <i class="ti {{ $mapel['icon'] }} text-3xl"></i>
                <span class="font-semibold text-base text-5x1 leading-snug">{{ $mapel['nama'] }}</span>
            </a>
        @endforeach
    @endif
</div>

@endsection
