<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class master extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Petugas TU',
                'email' => 'user@example.com',
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
        Kelas::insert([
            [
                'nama_kelas' => 'X RPL 1',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'X RPL 2',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'XI RPL 1',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'XI RPL 2',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'XII RPL 1',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'XII RPL 2',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
        Siswa::insert([
            [
                'nama' => 'John Doe',
                'nisn' => '1234567890',
                'nis' => '12345678',
                'id_kelas' => 1,
                'nama_kelas' => 'X RPL 1',
                'alamat' => 'Jl. Contoh Alamat No. 1',
                'no_telp' => '081234567890',
                'id_spp' => 100000,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama' => 'Jane Smith',
                'nisn' => '0987654321',
                'nis' => '87654321',
                'id_kelas' => 2,
                'nama_kelas' => 'X RPL 2',
                'alamat' => 'Jl. Contoh Alamat No. 2',
                'no_telp' => '089876543210',
                'id_spp' => 120000,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama' => 'Alice Johnson',
                'nisn' => '1122334455',
                'nis' => '11223344',
                'id_kelas' => 3,
                'nama_kelas' => 'XI RPL 1',
                'alamat' => 'Jl. Contoh Alamat No. 3',
                'no_telp' => '081122334455',
                'id_spp' => 110000,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama' => 'Bob Williams',
                'nisn' => '5566778899',
                'nis' => '55667788',
                'id_kelas' => 4,
                'nama_kelas' => 'XI RPL 2',
                'alamat' => 'Jl. Contoh Alamat No. 4',
                'no_telp' => '085566778899',
                'id_spp' => 130000,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama' => 'Charlie Brown',
                'nisn' => '6677889900',
                'nis' => '66778899',
                'id_kelas' => 5,
                'nama_kelas' => 'XII RPL 1',
                'alamat' => 'Jl. Contoh Alamat No. 5',
                'no_telp' => '086677889900',
                'id_spp' => 140000,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
