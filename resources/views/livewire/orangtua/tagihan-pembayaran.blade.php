<div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#1e3a8a] text-white">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">No</th>
                    <th class="px-4 py-3 text-left font-semibold">Nama Siswa</th>
                    <th class="px-4 py-3 text-left font-semibold">Nominal</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihan as $i => $t)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50 transition">
                    <td class="px-4 py-3 text-gray-600">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $t->orangtua?->siswa->first()?->nama_siswa ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">Rp {{ number_format($t->jumlah_bayar, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        @if($t->status_pembayaran === 'lunas')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Lunas</span>
                        @elseif($t->status_pembayaran === 'ditolak')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">Ditolak</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-medium">Pending</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada tagihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
