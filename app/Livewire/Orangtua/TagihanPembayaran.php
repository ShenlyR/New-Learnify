<?php

namespace App\Livewire\Orangtua;

use Livewire\Component;
use App\Models\Orangtua;
use App\Models\Pembayaran;

class TagihanPembayaran extends Component
{
    public function render()
    {
        $orangtua = Orangtua::where('user_id', auth()->id())->first();
        $tagihan  = $orangtua
            ? Pembayaran::with('orangtua.siswa')
                ->where('id_orangtua', $orangtua->id_orangtua)
                ->latest()->get()
            : collect();

        return view('livewire.orangtua.tagihan-pembayaran', compact('tagihan'))
            ->layout('layouts.orangtua', ['title' => 'Tagihan Pembayaran']);
    }
}
