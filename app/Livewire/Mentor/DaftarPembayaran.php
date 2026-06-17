<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use App\Models\Pembayaran;

class DaftarPembayaran extends Component
{
    public $confirmId = null, $showSetujuiModal = false;
    public $tolakId = null, $showTolakModal = false;

    public function confirmSetujui($id)
    {
        $this->confirmId = $id;
        $this->showSetujuiModal = true;
    }

    public function setujui()
    {
        Pembayaran::findOrFail($this->confirmId)->update(['status_pembayaran' => 'lunas']);
        $this->showSetujuiModal = false;
        session()->flash('success', 'Pembayaran berhasil disetujui.');
    }

    public function confirmTolak($id)
    {
        $this->tolakId = $id;
        $this->showTolakModal = true;
    }

    public function tolak()
    {
        Pembayaran::findOrFail($this->tolakId)->update(['status_pembayaran' => 'ditolak']);
        $this->showTolakModal = false;
        session()->flash('success', 'Pembayaran berhasil ditolak.');
    }

    public function render()
    {
        $pembayaran = Pembayaran::with(['orangtua.siswa', 'orangtua.user'])
            ->latest()
            ->get();

        return view('livewire.mentor.daftar-pembayaran', compact('pembayaran'))
            ->layout('layouts.mentor', ['title' => 'Daftar Pembayaran']);
    }
}
