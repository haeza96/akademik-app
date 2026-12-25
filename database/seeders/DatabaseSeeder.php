<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@akademik.test'],
            [
                'name' => 'Admin Akademik',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@akademik.test'],
            [
                'name' => 'User Akademik',
                'password' => 'password',
                'role' => 'user',
            ]
        );

        $prodis = [
            ['kode' => 'TI', 'nama' => 'Teknik Informatika'],
            ['kode' => 'SI', 'nama' => 'Sistem Informasi'],
            ['kode' => 'MI', 'nama' => 'Manajemen Informatika'],
        ];

        foreach ($prodis as $prodi) {
            ProgramStudi::firstOrCreate(['nama' => $prodi['nama']], $prodi);
        }

        if (Mahasiswa::count() === 0) {
            $ti = ProgramStudi::where('nama', 'Teknik Informatika')->first();
            $si = ProgramStudi::where('nama', 'Sistem Informasi')->first();

            $samples = [
                ['nim' => '422231001', 'nama' => 'Budi Santoso', 'email' => 'budi@akademik.test', 'telepon' => '081234567801', 'prodi' => 'Teknik Informatika', 'program_studi_id' => $ti?->id, 'semester' => 4],
                ['nim' => '422231002', 'nama' => 'Siti Rahma', 'email' => 'siti@akademik.test', 'telepon' => '081234567802', 'prodi' => 'Sistem Informasi', 'program_studi_id' => $si?->id, 'semester' => 2],
                ['nim' => '422231003', 'nama' => 'Andi Pratama', 'email' => 'andi@akademik.test', 'telepon' => '081234567803', 'prodi' => 'Teknik Informatika', 'program_studi_id' => $ti?->id, 'semester' => 6],
            ];

            foreach ($samples as $sample) {
                Mahasiswa::create($sample);
            }
        }
    }
}
