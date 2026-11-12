<?php

use App\Livewire\Dashboard;
use App\Livewire\Kelas\Index;
use App\Livewire\Kelas\Tambah;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/kelas', Index::class)->name('kelas.index');
Route::get('/kelas/create', Tambah::class)->name('kelas.create');

Route::get('/test', Dashboard::class)->name('test');
Route::get('/Siswa', \App\Livewire\Siswa\Index::class)->name('siswa.index');
Route::get('/Siswa/create', \App\Livewire\Siswa\Tambah::class)->name('siswa.create');
