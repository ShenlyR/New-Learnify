@extends('layouts.siswa')

@section('title', 'Profil Saya')
@section('subtitle', 'Kelola informasi akun kamu')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Header Profil --}}
        <div class="bg-[#1E3A8A] p-6 flex items-center gap-5">
            @if($siswa->foto)
                <img src="{{ Storage::url($siswa->foto) }}"
                     class="w-20 h-20 rounded-full object-cover border-4 border-[#FACC15]">
            @else
                <div class="w-20 h-20 rounded-full bg-[#FACC15] flex items-center justify-center text-[#1E3A8A] font-bold text-3xl">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <p class="text-white font-bold text-xl">{{ $siswa->nama_siswa }}</p>
                <p class="text-blue-200 text-sm">ID: {{ $siswa->id_siswa }}</p>
                <span class="inline-block mt-1 bg-[#FACC15] text-[#1E3A8A] text-xs font-semibold px-2 py-0.5 rounded-full">
                    Kelas {{ $siswa->tingkat_kelas ?? '-' }}
                </span>
            </div>
        </div>

        {{-- Form Edit --}}
        <form method="POST" action="{{ route('siswa.profil.update') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf @method('PUT')

            {{-- Foto --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
                <input type="file" name="foto" accept="image/*"
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-[#1E3A8A] hover:file:bg-blue-100">
            </div>

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]">
            </div>

            {{-- ID Siswa (read only) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ID Siswa</label>
                <input type="text" value="{{ $siswa->id_siswa }}" disabled
                       class="w-full border border-gray-100 bg-gray-50 rounded-lg px-3 py-2 text-sm text-gray-400">
            </div>

            <div class="grid grid-cols-2 gap-4">
                {{-- Tingkat Kelas --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kelas</label>
                    <select name="tingkat_kelas"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]">
                        <option value="">-- Pilih --</option>
                        @foreach(['10', '11', '12'] as $k)
                            <option value="{{ $k }}" {{ $siswa->tingkat_kelas == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- No HP --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]">
                </div>
            </div>

            {{-- Asal Sekolah --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah</label>
                <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $siswa->asal_sekolah) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]">
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]">{{ old('alamat', $siswa->alamat) }}</textarea>
            </div>

            <button type="submit"
                    class="w-full bg-[#1E3A8A] text-white py-2.5 rounded-lg font-medium hover:bg-[#60A5FA] transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

@endsection