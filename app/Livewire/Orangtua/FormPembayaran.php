<?php

namespace App\Livewire\Orangtua;

use Livewire\Component;
use App\Models\Orangtua;
use App\Models\Siswa;
use App\Models\Pembayaran;

class FormPembayaran extends Component
{
    public $id_siswa = '', $jumlah_bayar = '', $metode_pembayaran = '';
    public $showSuccess = false;

    protected $rules = [
        'id_siswa'         => 'required|exists:siswa,id_siswa',
        'jumlah_bayar'     => 'required|numeric|min:1',
        'metode_pembayaran'=> 'required|string',
    ];

    public function submit()
    {
        $this->validate();

        $orangtua = Orangtua::where('user_id', auth()->id())->firstOrFail();

        Pembayaran::create([
            'id_orangtua'       => $orangtua->id_orangtua,
            'tanggal_bayar'     => now()->toDateString(),
            'jumlah_bayar'      => $this->jumlah_bayar,
            'metode_pembayaran' => $this->metode_pembayaran,
            'status_pembayaran' => 'pending',
        ]);

        $this->reset(['id_siswa', 'jumlah_bayar', 'metode_pembayaran']);
        $this->showSuccess = true;
    }

    public function render()
    {
        $orangtua = Orangtua::where('user_id', auth()->id())->first();
        $siswaList = $orangtua
            ? Siswa::where('id_orangtua', $orangtua->id_orangtua)->get()
            : collect();

        return view('livewire.orangtua.form-pembayaran', compact('siswaList'))
            ->layout('layouts.orangtua', ['title' => 'Pembayaran']);
    }
}
