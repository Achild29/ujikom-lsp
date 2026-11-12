<?php

namespace App\Livewire\Siswa;

use App\Models\Kelas;
use App\Models\Siswa;
use DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Faker\Factory as Faker;

class Tambah extends Component
{
    public $name;
    public $nisn;
    public $nis;
    public $email;
    public $kelas_name;
    public $alamat;
    public $no_telp;
    public $spp;

    public function render()
    {
        $faker = Faker::create('id_ID');
        return view('livewire.siswa.tambah', compact('faker'));
    }

    public function back()
    {
        return redirect()->route('siswa.index');
    }

    #[Computed()]
    public function kelas()
    {
        return Kelas::all();
    }

    public function save() {
        // dd($this->kelas_name);
        $this->validate([
            'name' => 'required',
            'nisn' => 'required|numeric|digits:10|unique:siswas,nisn',
            'nis' => 'required|numeric|digits:8|unique:siswas,nis',
            'kelas_name' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required|numeric|digits_between:10,15',
            'spp' => 'required|numeric',
        ]);
        DB::beginTransaction();
        try {
            Siswa::create([
                'nama' => $this->name,
                'nisn' => $this->nisn,
                'nis' => $this->nis,
                'id_kelas' => $this->kelas_name,
                'nama_kelas' => Kelas::find($this->kelas_name)->nama_kelas,
                'alamat' => $this->alamat,
                'no_telp' => $this->no_telp,
                'id_spp' => $this->spp,
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }
        return redirect()->route('siswa.index');
    }
}
