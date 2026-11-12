<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'nisn')]
class Siswa extends Model
{
    protected $primaryKey = 'nisn';
    protected $fillable = [
        'nisn',
        'nis',
        'nama',
        'id_kelas',
        'nama_kelas',
        'alamat',
        'no_telp',
        'id_spp',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
}
