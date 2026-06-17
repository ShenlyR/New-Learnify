<div>
    <div class="flex justify-end mb-4">
        <button wire:click="openCreate" class="bg-[#1e3a8a] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition flex items-center gap-2">
            <i class="ti ti-plus"></i> Tambah Tryout
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#1e3a8a] text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">No</th>
                    <th class="px-4 py-3 text-left font-semibold">Nama Tryout</th>
                    <th class="px-4 py-3 text-left font-semibold">Kelas</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal Pelaksanaan</th>
                    <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tryouts as $i => $t)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50 transition">
                    <td class="px-4 py-3 text-gray-600">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $t->nama_tryout }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $t->kelas->first()?->nama_kelas ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ \Carbon\Carbon::parse($t->tanggal_tryout)->translatedFormat('d M Y, H:i') }}</td>
                    <td class="px-4 py-3 flex justify-center gap-2">
                        <button wire:click="openEdit({{ $t->id_tryout }})" class="bg-yellow-400 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-yellow-500 transition">Edit</button>
                        <button wire:click="confirmDelete({{ $t->id_tryout }})" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-red-600 transition">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada tryout.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Create/Edit --}}
    @if($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
            <h2 class="text-lg font-bold text-[#1e3a8a] mb-4">{{ $editId ? 'Edit Tryout' : 'Tambah Tryout' }}</h2>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tryout</label>
                    <input wire:model="nama_tryout" type="text" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    @error('nama_tryout') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <select wire:model="id_kelas" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                        <option value="">Pilih Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                    @error('id_kelas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelaksanaan</label>
                    <input wire:model="tanggal_tryout" type="datetime-local" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    @error('tanggal_tryout') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
            <h2 class="text-lg font-bold text-gray-800 mb-1">Hapus Tryout?</h2>
            <p class="text-sm text-gray-500 mb-5">Data tryout akan dihapus permanen.</p>
            <div class="flex justify-center gap-3">
                <button wire:click="$set('showDeleteModal', false)" class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button wire:click="delete" class="px-4 py-2 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600 transition">Ya, Hapus</button>
            </div>
        </div>
    </div>
    @endif
</div>
