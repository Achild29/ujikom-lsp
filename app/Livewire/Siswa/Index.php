<?php

namespace App\Livewire\Siswa;

use Flux\Flux;
use Illuminate\Support\Facades\Redirect;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public $siswa_name;
    public $nisn;
    public $nis;
    public $alamat;
    public $no_telp;
    public $id_spp;
    public $siswa_id;
    public $kelas_name;
    public function render()
    {
        return view('livewire.siswa.index');
    }

    public function create()
    {
        return Redirect::route('siswa.create');
    }

    #[Computed()]
    public function siswa()
    {
        return \App\Models\Siswa::with('kelas')->get();
    }

    public function edit($id)
    {
        $this->dispatch('editSiswa', $id);
    }

    #[On('editSiswa')]
    public function setEdit($id){
        $this->siswa_id = $id;
        $siswa = \App\Models\Siswa::where('nisn', $id)->first();
        $this->siswa_name = $siswa->nama;
        $this->nisn = $siswa->nisn;
        $this->nis = $siswa->nis;
        $this->alamat = $siswa->alamat;
        $this->no_telp = $siswa->no_telp;
        $this->id_spp = $siswa->id_spp;
        $this->kelas_name = $siswa->kelas->nama_kelas ?? '-';
        Flux::modal('edit-siswa')->show();
    }


    #[Computed()]
    public function kelas() {
        return \App\Models\Kelas::all();
    }

    public function update() {
        $this->validate([
            'siswa_name' => 'required',
            'nisn' => 'required|numeric|digits:10|unique:siswas,nisn,' . $this->siswa_id . ',nisn',
            'nis' => 'required|numeric|digits:8',
            'alamat' => 'required',
            'no_telp' => 'required|numeric|digits_between:10,15',
            'id_spp' => 'required|numeric',
        ]);

        \App\Models\Siswa::where('nisn', $this->siswa_id)->updateOrCreate([
            'nama' => $this->siswa_name,
            'nisn' => $this->nisn,
            'nis' => $this->nis,
            'alamat' => $this->alamat,
            'no_telp' => $this->no_telp,
            'id_spp' => $this->id_spp,
            'id_kelas' => $this->kelas_name,
        ]);

        Flux::modal('edit-siswa')->close();
    }

    public function delete($id)
    {
        $this->dispatch('deleteSiswa', $id);
    }

    #[On('deleteSiswa')]
    public function setDelete($id){
        $this->siswa_id = $id;
        Flux::modal('delete-siswa')->show();
    }

    public function destroy() {
        \App\Models\Siswa::where('nisn', $this->siswa_id)->delete();
        Flux::modal('delete-siswa')->hide();
    }
}
