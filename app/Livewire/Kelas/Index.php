<?php

namespace App\Livewire\Kelas;

use App\Models\Kelas;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public $kelas_name;
    public $kompetensi;
    public $kelas_id;
    public function render()
    {
        return view('livewire.kelas.index');
    }

    public function create()
    {
        return redirect()->route('kelas.create');
    }

    #[Computed]
    public function kelas()
    {
        return \App\Models\Kelas::all();
    }

    public function edit($id)
    {
        $this->dispatch('editKelas', $id);
        // Flux::modal('edit-kelas')->show();
        // return redirect()->route('kelas.create');
    }

    #[On('editKelas')]
    public function setUpdate($id) {
        $this->kelas_id = $id;
        $kelas = Kelas::find($id);
        $this->kelas_name = $kelas->nama_kelas;
        $this->kompetensi = $kelas->kompetensi_keahlian;
        Flux::modal('edit-kelas')->show();
    }

    /**
     * Fungsi untuk update data kelas
     * mengambil data dari form edit kelas dan menyimpannya ke database
     * menggunakan model Kelas
     */
    public function update()
    {
        $kelas = Kelas::find($this->kelas_id);
        $kelas->nama_kelas = $this->kelas_name;
        $kelas->kompetensi_keahlian = $this->kompetensi;
        $kelas->save();

        Flux::modal('edit-kelas')->close();
    }

    public function delete($id)
    {
        $this->dispatch('deleteKelas', $id);
    }

    #[On('deleteKelas')]
    public function setDelete($id) {
        $this->kelas_id = $id;
        // Kelas::find($id)->delete();
        Flux::modal('delete-kelas')->show();
    }

    public function destroy()
    {
        Kelas::find($this->kelas_id)->delete();
        Flux::modal('delete-kelas')->close();
    }
}
