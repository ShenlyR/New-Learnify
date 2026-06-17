@extends('layouts.mentor')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl shadow-sm p-5 flex flex-col gap-1 border border-gray-100">
        <span class="text-xs text-gray-500 font-medium">Total Kelas</span>
        <span class="text-3xl font-bold text-[#1e3a8a]">{{ $totalKelas }}</span>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 flex flex-col gap-1 border border-gray-100">
        <span class="text-xs text-gray-500 font-medium">Total Materi</span>
        <span class="text-3xl font-bold text-[#1e3a8a]">{{ $totalMateri }}</span>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 flex flex-col gap-1 border border-gray-100">
        <span class="text-xs text-gray-500 font-medium">Total Tryout</span>
        <span class="text-3xl font-bold text-[#1e3a8a]">{{ $totalTryout }}</span>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 flex flex-col gap-1 border border-gray-100">
        <span class="text-xs text-gray-500 font-medium">Pembayaran Pending</span>
        <span class="text-3xl font-bold text-yellow-500">{{ $pembayaranPending }}</span>
    </div>
</div>
@endsection
