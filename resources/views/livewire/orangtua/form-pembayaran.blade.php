<div>
    {{-- Alert Success --}}
    @if($showSuccess)
    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-4 rounded-xl flex items-center gap-3">
        <i class="ti ti-circle-check text-2xl text-green-500"></i>
        <div>
            <p class="font-semibold">Pembayaran berhasil dikirim!</p>
            <p class="text-sm text-green-600">Menunggu konfirmasi dari mentor.</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-lg">
        <h2 class="text-base font-semibold text-[#1e3a8a] mb-4">Form Pembayaran</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Siswa</label>
                <select wire:model="id_siswa" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswaList as $s)
                        <option value="{{ $s->id_siswa }}">{{ $s->nama_siswa }}</option>
                    @endforeach
                </select>
                @error('id_siswa') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nominal Pembayaran</label>
                <input wire:model="jumlah_bayar" type="number" min="1" placeholder="Contoh: 500000" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                @error('jumlah_bayar') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                <select wire:model="metode_pembayaran" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-300 focus:outline-none">
                    <option value="">-- Pilih Metode --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="Gopay">Gopay</option>
                    <option value="OVO">OVO</option>
                    <option value="ShopeePay">ShopeePay</option>
                    <option value="E-wallet Lainnya">E-wallet Lainnya</option>
                </select>
                @error('metode_pembayaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button wire:click="submit" class="w-full bg-[#1e3a8a] text-white py-2.5 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                Kirim Pembayaran
            </button>
        </div>
    </div>
</div>
