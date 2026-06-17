<div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#1e3a8a] text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">No</th>
                    <th class="px-4 py-3 text-left font-semibold">Nama Orang Tua</th>
                    <th class="px-4 py-3 text-left font-semibold">Nama Siswa</th>
                    <th class="px-4 py-3 text-left font-semibold">Nominal</th>
                    <th class="px-4 py-3 text-left font-semibold">Metode</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $i => $p)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50 transition">
                    <td class="px-4 py-3 text-gray-600">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $p->orangtua?->nama_orangtua ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $p->orangtua?->siswa->first()?->nama_siswa ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $p->metode_pembayaran ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $p->tanggal_bayar ? \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') : '-' }}</td>
                    <td class="px-4 py-3">
                        @if($p->status_pembayaran === 'lunas')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Lunas</span>
                        @elseif($p->status_pembayaran === 'ditolak')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">Ditolak</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-medium">Pending</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 flex justify-center gap-2">
                        @if($p->status_pembayaran === 'pending')
                            <button wire:click="confirmSetujui({{ $p->id_pembayaran }})" class="bg-green-500 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-green-600 transition">Setujui</button>
                            <button wire:click="confirmTolak({{ $p->id_pembayaran }})" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-red-600 transition">Tolak</button>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Setujui --}}
    @if($showSetujuiModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm text-center">
            <i class="ti ti-circle-check text-4xl text-green-500 mb-3"></i>
            <h2 class="text-lg font-bold text-gray-800 mb-1">Setujui Pembayaran?</h2>
            <p class="text-sm text-gray-500 mb-5">Status akan berubah menjadi <strong>Lunas</strong>.</p>
            <div class="flex justify-center gap-3">
                <button wire:click="$set('showSetujuiModal', false)" class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button wire:click="setujui" class="px-4 py-2 text-sm bg-green-500 text-white rounded-lg hover:bg-green-600 transition">Ya, Setujui</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Tolak --}}
    @if($showTolakModal)
    <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm text-center">
            <i class="ti ti-circle-x text-4xl text-red-500 mb-3"></i>
            <h2 class="text-lg font-bold text-gray-800 mb-1">Tolak Pembayaran?</h2>
            <p class="text-sm text-gray-500 mb-5">Status akan berubah menjadi <strong>Ditolak</strong>.</p>
            <div class="flex justify-center gap-3">
                <button wire:click="$set('showTolakModal', false)" class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button wire:click="tolak" class="px-4 py-2 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600 transition">Ya, Tolak</button>
            </div>
        </div>
    </div>
    @endif
</div>
