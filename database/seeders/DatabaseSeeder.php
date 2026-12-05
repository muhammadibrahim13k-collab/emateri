<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::firstOrCreate(
            ['email' => 'guru@uinbukittinggi.ac.id'],
            [
                'name' => 'Muhammad Ibrahim',
                'password' => Hash::make('password123'),
            ]
        );

        Kategori::insert([
            ['nama_kategori' => 'Modul Praktikum', 'warna_badge' => 'primary'],
            ['nama_kategori' => 'Slide Presentasi', 'warna_badge' => 'success'],
            ['nama_kategori' => 'Bahan Bacaan / E-Book', 'warna_badge' => 'warning'],
        ]);
    }
}