@extends('layouts.siswa')

@section('title', 'Catatan Saya')
@section('subtitle', 'Kelola catatan belajar kamu')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Form Tambah Catatan --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 sticky top-6">
            <h3 class="font-semibold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <i class="ti ti-notes text-lg"></i> Tambah Catatan
            </h3>

            <form method="POST" action="{{ route('siswa.catatan.store') }}">
                @csrf

                {{-- Judul --}}
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Catatan</label>
                    <input type="text" name="judul_note"
                           value="{{ old('judul_note') }}"
                           placeholder="Judul catatan..."
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]"
                           required>
                    @error('judul_note')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Isi --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Isi Catatan</label>
                    <textarea name="isi_note" rows="6"
                              placeholder="Tulis catatanmu di sini..."
                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]"
                              required>{{ old('isi_note') }}</textarea>
                    @error('isi_note')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-[#1E3A8A] text-white py-2.5 rounded-lg text-sm font-medium hover:bg-[#60A5FA] transition">
                    <i class="ti ti-plus"></i> Simpan Catatan
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Catatan --}}
    <div class="lg:col-span-2">

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="ti ti-circle-check text-green-500"></i>
                {{ session('success') }}
            </div>
        @endif

        @forelse($notes as $note)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">

                {{-- Header Note --}}
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h4 class="font-semibold text-[#111827]">{{ $note->judul_note }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs text-gray-400">
                                <i class="ti ti-clock"></i>
                                {{ $note->created_at->translatedFormat('d F Y, H:i') }}
                            </span>
                            @if($note->materi)
                                <span class="text-xs bg-[#FEF9C3] text-[#92400E] px-2 py-0.5 rounded-full">
                                    {{ $note->materi->judul_materi }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex items-center gap-2">
                        {{-- Edit Toggle --}}
                        <button onclick="toggleEdit({{ $note->id_note }})"
                                class="text-[#1E3A8A] hover:text-[#60A5FA] transition">
                            <i class="ti ti-edit text-lg"></i>
                        </button>

                        {{-- Hapus --}}
                        <form method="POST"
                              action="{{ route('siswa.notes.destroy', $note->id_note) }}"
                              onsubmit="return confirm('Hapus catatan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 transition">
                                <i class="ti ti-trash text-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Isi Note (tampilan) --}}
                <div id="view-{{ $note->id_note }}">
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $note->isi_note }}</p>
                </div>

                {{-- Form Edit (tersembunyi) --}}
                <div id="edit-{{ $note->id_note }}" class="hidden">
                    <form method="POST" action="{{ route('siswa.notes.update', $note->id_note) }}">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                            <input type="text" name="judul_note"
                                   value="{{ $note->judul_note }}"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Isi Catatan</label>
                            <textarea name="isi_note" rows="4"
                                      class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-[#60A5FA] focus:border-[#60A5FA]"
                                      required>{{ $note->isi_note }}</textarea>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="bg-[#1E3A8A] text-white text-sm px-4 py-2 rounded-lg hover:bg-[#60A5FA] transition">
                                <i class="ti ti-check"></i> Simpan
                            </button>
                            <button type="button"
                                    onclick="toggleEdit({{ $note->id_note }})"
                                    class="bg-gray-100 text-gray-600 text-sm px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        @empty
            <div class="bg-white rounded-xl p-10 text-center text-gray-400 shadow-sm border border-gray-100">
                <i class="ti ti-notes-off text-4xl mb-3 block"></i>
                <p class="text-sm">Belum ada catatan.</p>
                <p class="text-xs text-gray-300 mt-1">Tambah catatan pertamamu di sebelah kiri!</p>
            </div>
        @endforelse

    </div>
</div>

<script>
function toggleEdit(id) {
    const view = document.getElementById('view-' + id);
    const edit = document.getElementById('edit-' + id);
    view.classList.toggle('hidden');
    edit.classList.toggle('hidden');
}
</script>

@endsection