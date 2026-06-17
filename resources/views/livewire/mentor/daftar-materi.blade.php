<div>
    <div class="flex justify-end mb-4">
        <button wire:click="openCreate" class="bg-[#1e3a8a] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition flex items-center gap-2">
            <i class="ti ti-plus"></i> Tambah Materi
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#1e3a8a] text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">No</th>
                    <th class="px-4 py-3 text-left font-semibold">Judul Materi</th>
                    <th class="px-4 py-3 text-left font-semibold">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left font-semibold">Tingkat</th>
                    <th class="px-4 py-3 text-left font-semibold">Link Video</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal Upload</th>
                    <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materi as $i => $m)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50 transition">
                    <td class="px-4 py-3 text-gray-600">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $m->judul_materi }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $m->mata_pelajaran }}</td>
                    <td class="px-4 py-3 text-gray-600">Kelas {{ $m->tingkat_kelas }}</td>
                    <td class="px-4 py-3">
                        @if($m->link_video)
                            <a href="{{ $m->link_video }}" target="_blank" class="text-blue-600 hover:underline text-xs">Lihat Video</a>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ \Carbon\Carbon::parse($m->tanggal_upload)->format('d M Y') }}</td>
                    <td class="px-4 py-3 flex justify-center gap-2">
                        <button wire:click="openEdit({{ $m->id_materi }})" class="bg-yellow-400 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-yellow-500 transition">Edit</button>
                        <button wire:click="confirmDelete({{ $m->id_materi }})" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-red-600 transition">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada materi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Create/Edit --}}
    @if($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-lg">
            <h2 class="text-lg font-bold text-[#1e3a8a] mb-4">{{ $editId ? 'Edit Materi' : 'Tambah Materi' }}</h2>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Materi</label>
                    <input wire:model="judul_materi" type="text" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    @error('judul_materi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                        <input wire:model="mata_pelajaran" type="text" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                        @error('mata_pelajaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kelas</label>
                        <select wire:model="tingkat_kelas" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                            <option value="">Pilih Kelas</option>
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
                        @error('tingkat_kelas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea wire:model="deskripsi" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none"></textarea>
                    @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Link Video (opsional)</label>
                    <input wire:model="link_video" type="url" placeholder="https://youtube.com/..." class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    @error('link_video') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Upload</label>
                    <input wire:model="tanggal_upload" type="date" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    @error('tanggal_upload') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-5">
                <button wire:click="$set('showModal', false)" class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button wire:click="save" class="px-4 py-2 text-sm bg-[#1e3a8a] text-white rounded-lg hover:bg-blue-800 transition">Simpan</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Hapus --}}
    @if($showDeleteModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm text-center">
            <i class="ti ti-alert-triangle text-4xl text-red-500 mb-3"></i>
            <h2 class="text-lg font-bold text-gray-800 mb-1">Hapus Materi?</h2>
            <p class="text-sm text-gray-500 mb-5">Data materi akan dihapus permanen.</p>
            <div class="flex justify-center gap-3">
                <button wire:click="$set('showDeleteModal', false)" class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button wire:click="delete" class="px-4 py-2 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600 transition">Ya, Hapus</button>
            </div>
        </div>
    </div>
    @endif
</div>
