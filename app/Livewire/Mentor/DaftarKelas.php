<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Mentor;

class DaftarKelas extends Component
{
    public $nama_kelas = '', $kapasitas = 30;
    public $hari = '', $jam_mulai = '', $jam_selesai = '';
    public $editId = null;
    public $showModal = false;
    public $deleteId = null, $showDeleteModal = false;

    protected $rules = [
        'nama_kelas' => 'required|string|max:100',
        'kapasitas'  => 'required|integer|min:1',
        'hari'       => 'required|date',
        'jam_mulai'  => 'required',
        'jam_selesai'=> 'required',
    ];

    public function openCreate()
    {
        $this->reset(['nama_kelas','kapasitas','hari','jam_mulai','jam_selesai','editId']);
        $this->kapasitas = 30;
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $kelas = Kelas::with('jadwal')->findOrFail($id);
        $this->editId     = $id;
        $this->nama_kelas = $kelas->nama_kelas;
        $this->kapasitas  = $kelas->kapasitas;
        $this->hari       = $kelas->jadwal->hari;
        $this->jam_mulai  = $kelas->jadwal->jam_mulai;
        $this->jam_selesai= $kelas->jadwal->jam_selesai;
        $this->showModal  = true;
    }

    public function save()
    {
        $this->validate();
        $mentor = Mentor::where('user_id', auth()->id())->firstOrFail();

        if ($this->editId) {
            $kelas  = Kelas::findOrFail($this->editId);
            $jadwal = Jadwal::findOrFail($kelas->id_jadwal);
            $jadwal->update(['hari' => $this->hari, 'jam_mulai' => $this->jam_mulai, 'jam_selesai' => $this->jam_selesai]);
            $kelas->update(['nama_kelas' => $this->nama_kelas, 'kapasitas' => $this->kapasitas]);
        } else {
            $jadwal = Jadwal::create(['hari' => $this->hari, 'jam_mulai' => $this->jam_mulai, 'jam_selesai' => $this->jam_selesai]);
            Kelas::create(['id_jadwal' => $jadwal->id_jadwal, 'id_mentor' => $mentor->id_mentor, 'nama_kelas' => $this->nama_kelas, 'kapasitas' => $this->kapasitas]);
        }

        $this->showModal = false;
        session()->flash('success', 'Kelas berhasil disimpan.');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $kelas = Kelas::findOrFail($this->deleteId);
        Jadwal::find($kelas->id_jadwal)?->delete();
        $kelas->delete();
        $this->showDeleteModal = false;
        session()->flash('success', 'Kelas berhasil dihapus.');
    }

    public function render()
    {
        $mentor = Mentor::where('user_id', auth()->id())->first();
        $kelas  = $mentor ? Kelas::with('jadwal')->where('id_mentor', $mentor->id_mentor)->latest()->get() : collect();

        return view('livewire.mentor.daftar-kelas', compact('kelas'))
            ->layout('layouts.mentor');
    }
}
