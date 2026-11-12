<?php

namespace App\Livewire\Kelas;

use App\Models\Kelas;
use DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Tambah extends Component
{
    public $kelas;
    public $kompetensi;

    public function render()
    {
        return view('livewire.kelas.tambah');
    }

    public function back()
    {
        return redirect()->route('kelas.index');
    }

    public function save()
    {
        $this->validate([
            'kelas' => 'required',
            'kompetensi' => 'required',
        ]);
        DB::beginTransaction();
        try {
            Kelas::create([
                'nama_kelas' => $this->kelas,
                'kompetensi_keahlian' => $this->kompetensi,
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }
        return redirect()->route('kelas.index');
    }

    #[Computed()]
    public function kelas()
    {
        return Kelas::all();
    }
}
