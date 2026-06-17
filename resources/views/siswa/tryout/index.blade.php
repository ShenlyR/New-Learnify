@extends('layouts.siswa')

@section('title', 'Tryout')
@section('subtitle', 'Pilih tryout sesuai kelasmu')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

    @forelse($tryouts as $tryout)
        @php
            $hasil = $tryout->mengerjakan->first();
            $sudah = !is_null($hasil);
        @endphp

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col gap-4">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="font-semibold text-gray-800 text-base">{{ $tryout->nama_tryout }}</h3>
                    <p class="text-xs text-gray-400 mt-1">
                        <i class="ti ti-calendar mr-1"></i>
                        {{ \Carbon\Carbon::parse($tryout->tanggal_tryout)->translatedFormat('d F Y') }}
                    </p>
                </div>

                @if($sudah)
                    <span class="bg-green-100 text-green-700 text-xs font-medium px-2.5 py-1 rounded-full">
                        Selesai
                    </span>
                @else
                    <span class="bg-yellow-100 text-yellow-700 text-xs font-medium px-2.5 py-1 rounded-full">
                        Belum
                    </span>
                @endif
            </div>

            @if($sudah)
                <div class="bg-blue-50 rounded-lg px-4 py-3 flex items-center justify-between">
                    <span class="text-sm text-gray-600">Nilai terakhir</span>
                    <span class="text-xl font-bold text-[#1E3A8A]">{{ $hasil->nilai }}</span>
                </div>
            @endif

            <a href="{{ route('siswa.tryout.show', $tryout->id_tryout) }}"
                class="flex items-center justify-center gap-2 w-full py-2 rounded-lg text-sm font-medium transition
                    {{ $sudah
                        ? 'bg-white border border-[#1E3A8A] text-[#1E3A8A] hover:bg-blue-50'
                        : 'bg-[#1E3A8A] text-white hover:bg-blue-800' }}">
                <i class="ti {{ $sudah ? 'ti-refresh' : 'ti-player-play' }}"></i>
                {{ $sudah ? 'Kerjakan Ulang' : 'Mulai Tryout' }}
            </a>
        </div>
    @empty
        <div class="col-span-3 py-16 text-center text-gray-400">
            <i class="ti ti-clipboard-list text-5xl block mb-3"></i>
            <p>Belum ada tryout untuk kelasmu.</p>
        </div>
    @endforelse

</div>
@endsection
