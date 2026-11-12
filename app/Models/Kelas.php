<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;


class Kelas extends Model
{
    protected $fillable = [
        'nama_kelas',
        'kompetensi_keahlian',
    ];
}
