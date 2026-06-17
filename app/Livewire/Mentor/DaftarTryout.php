<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use App\Models\Tryout;
use App\Models\Kelas;
use App\Models\Mentor;

class DaftarTryout extends Component
{
    public $nama_tryout = '', $tanggal_tryout = '', $id_kelas = '';
    public $editId = null, $showModal = false;
    public $deleteId = null, $showDeleteModal = false;

    protected $rules = [
        'nama_tryout'    => 'required|string|max:50',
        'tanggal_tryout' => 'required|date',
        'id_kelas'       => 'required|exists:kelas,id_kelas',
    ];

    public function openCreate()
    {
        $this->reset(['nama_tryout','tanggal_tryout','id_kelas','editId']);
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $t = Tryout::findOrFail($id);
        $this->editId        = $id;
        $this->nama_tryout   = $t->nama_tryout;
        $this->tanggal_tryout= \Carbon\Carbon::parse($t->tanggal_tryout)->format('Y-m-d\TH:i');
        $this->id_kelas      = $t->kelas->first()?->id_kelas ?? '';
        $this->showModal     = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editId) {
            $tryout = Tryout::findOrFail($this->editId);
            $tryout->update(['nama_tryout' => $this->nama_tryout, 'tanggal_tryout' => $this->tanggal_tryout]);
            $tryout->kelas()->sync([$this->id_kelas]);
        } else {
            $tryout = Tryout::create(['nama_tryout' => $this->nama_tryout, 'tanggal_tryout' => $this->tanggal_tryout]);
            $tryout->kelas()->attach($this->id_kelas);
        }

        $this->showModal = false;
        session()->flash('success', 'Tryout berhasil disimpan.');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $tryout = Tryout::findOrFail($this->deleteId);
        $tryout->kelas()->detach();
        $tryout->delete();
        $this->showDeleteModal = false;
        session()->flash('success', 'Tryout berhasil dihapus.');
    }

    public function render()
    {
        $mentor  = Mentor::where('user_id', auth()->id())->first();
        $kelasList = $mentor ? Kelas::where('id_mentor', $mentor->id_mentor)->get() : collect();

        $tryouts = $mentor
            ? Tryout::whereHas('kelas', fn($q) => $q->where('kelas.id_mentor', $mentor->id_mentor))
                ->with('kelas')->latest()->get()
            : collect();

        return view('livewire.mentor.daftar-tryout', compact('tryouts', 'kelasList'))
            ->layout('layouts.mentor', ['title' => 'Daftar Tryout']);
    }
}
