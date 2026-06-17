<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use App\Models\Materi;
use App\Models\Mentor;

class DaftarMateri extends Component
{
    public $judul_materi = '', $mata_pelajaran = '', $deskripsi = '', $link_video = '', $tingkat_kelas = '', $tanggal_upload = '';
    public $editId = null, $showModal = false;
    public $deleteId = null, $showDeleteModal = false;

    protected $rules = [
        'judul_materi'   => 'required|string|max:100',
        'mata_pelajaran' => 'required|string|max:100',
        'deskripsi'      => 'required|string',
        'link_video'     => 'nullable|url|max:255',
        'tingkat_kelas'  => 'required|in:10,11,12',
        'tanggal_upload' => 'required|date',
    ];

    public function openCreate()
    {
        $this->reset(['judul_materi','mata_pelajaran','deskripsi','link_video','tingkat_kelas','tanggal_upload','editId']);
        $this->tanggal_upload = now()->format('Y-m-d');
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $m = Materi::findOrFail($id);
        $this->editId        = $id;
        $this->judul_materi  = $m->judul_materi;
        $this->mata_pelajaran= $m->mata_pelajaran;
        $this->deskripsi     = $m->deskripsi;
        $this->link_video    = $m->link_video;
        $this->tingkat_kelas = $m->tingkat_kelas;
        $this->tanggal_upload= $m->tanggal_upload;
        $this->showModal     = true;
    }

    public function save()
    {
        $this->validate();
        $mentor = Mentor::where('user_id', auth()->id())->firstOrFail();

        $data = [
            'id_mentor'      => $mentor->id_mentor,
            'judul_materi'   => $this->judul_materi,
            'mata_pelajaran' => $this->mata_pelajaran,
            'deskripsi'      => $this->deskripsi,
            'link_video'     => $this->link_video,
            'tingkat_kelas'  => $this->tingkat_kelas,
            'tanggal_upload' => $this->tanggal_upload,
        ];

        $this->editId ? Materi::findOrFail($this->editId)->update($data) : Materi::create($data);

        $this->showModal = false;
        session()->flash('success', 'Materi berhasil disimpan.');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        Materi::findOrFail($this->deleteId)->delete();
        $this->showDeleteModal = false;
        session()->flash('success', 'Materi berhasil dihapus.');
    }

    public function render()
    {
        $mentor = Mentor::where('user_id', auth()->id())->first();
        $materi = $mentor ? Materi::where('id_mentor', $mentor->id_mentor)->latest()->get() : collect();

        return view('livewire.mentor.daftar-materi', compact('materi'))
            ->layout('layouts.mentor', ['title' => 'Daftar Materi']);
    }
}
