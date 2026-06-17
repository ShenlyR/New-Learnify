@extends('layouts.siswa')

@section('title', $tryout->nama_tryout)
@section('subtitle', 'Jawab semua soal lalu klik Submit di akhir')

@section('content')

@if(session('success'))
    <div class="mb-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
        <i class="ti ti-circle-check text-green-600 text-lg"></i>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2">
        <i class="ti ti-alert-circle text-red-600 text-lg"></i>
        {{ session('error') }}
    </div>
@endif
<form action="{{ route('siswa.tryout.submit', $tryout->id_tryout) }}" method="POST">
    @csrf

    <div class="space-y-5">
        @foreach($tryout->soal as $no => $soal)
            @php $jawabanDipilih = $jawabanLama[$soal->id_soal] ?? null; @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <p class="text-sm font-semibold text-[#1E3A8A] mb-1">Soal {{ $no + 1 }}</p>
                <p class="text-gray-800 text-sm leading-relaxed mb-4">{{ $soal->pertanyaan }}</p>

                <div class="space-y-2">
                    @foreach(['a' => $soal->opsi_a, 'b' => $soal->opsi_b, 'c' => $soal->opsi_c, 'd' => $soal->opsi_d] as $key => $opsi)
                        <label class="flex items-start gap-3 p-3 rounded-lg border cursor-pointer transition
                            {{ $jawabanDipilih === $key ? 'border-[#1E3A8A] bg-blue-50' : 'border-gray-200 hover:bg-gray-50' }}">
                            <input type="radio" name="jawaban[{{ $soal->id_soal }}]" value="{{ $key }}"
                                {{ $jawabanDipilih === $key ? 'checked' : '' }}
                                class="mt-0.5 accent-[#1E3A8A]">
                            <span class="text-sm text-gray-700">
                                <span class="font-medium uppercase">{{ $key }}.</span> {{ $opsi }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- Submit --}}
    <div class="mt-6 flex justify-end">
        <button type="submit"
            class="flex items-center gap-2 bg-[#FACC15] text-[#1E3A8A] font-bold px-8 py-3 rounded-full shadow hover:bg-yellow-400 transition">
            <i class="ti ti-send"></i>
            Submit Jawaban
        </button>
    </div>
</form>

@endsection
