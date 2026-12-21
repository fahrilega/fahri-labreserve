<?php

namespace Database\Seeders;

use App\Models\Lab;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@labreserve.com')->first();
        $labs = Lab::pluck('id', 'nama_lab');

        $data = [
            ['Lab Rekayasa Perangkat Lunak', '+2 days', 'Praktikum Pemrograman Web', 'Pending'],
            ['Lab Jaringan Komputer',        '+3 days', 'Praktikum Konfigurasi Router', 'Disetujui'],
            ['Lab Multimedia',               '+5 days', 'Workshop Desain Grafis', 'Ditolak'],
            ['Lab Basis Data',               '+7 days', 'Ujian Praktik Basis Data', 'Pending'],
        ];

        foreach ($data as [$lab, $tanggal, $keperluan, $status]) {
            if (!isset($labs[$lab])) {
                continue;
            }

            Peminjaman::updateOrCreate(
                ['lab_id' => $labs[$lab], 'keperluan' => $keperluan],
                [
                    'user_id'        => $user?->id,
                    'nama_peminjam'  => $user?->name ?? 'Mahasiswa Contoh',
                    'tanggal_pinjam' => now()->modify($tanggal)->toDateString(),
                    'status'         => $status,
                ]
            );
        }
    }
}
