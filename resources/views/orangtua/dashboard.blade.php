@extends('layouts.orangtua')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-gray-700">Selamat datang, <strong>{{ $orangtua?->nama_orangtua ?? auth()->user()->name }}</strong>!</p>
        <p class="text-sm text-gray-500 mt-1">Peran: Orang Tua</p>
    </div>

    @if($pembayaranTerakhir)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm text-gray-500 font-medium mb-3">Pembayaran Terakhir</p>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-lg font-bold text-[#1e3a8a]">Rp {{ number_format($pembayaranTerakhir->jumlah_bayar, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $pembayaranTerakhir->tanggal_bayar ? \Carbon\Carbon::parse($pembayaranTerakhir->tanggal_bayar)->format('d M Y') : '-' }}</p>
            </div>
            @if($pembayaranTerakhir->status_pembayaran === 'lunas')
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">Lunas</span>
            @elseif($pembayaranTerakhir->status_pembayaran === 'ditolak')
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">Ditolak</span>
            @else
                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">Pending</span>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
