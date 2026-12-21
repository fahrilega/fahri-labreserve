<?php

namespace Database\Seeders;

use App\Models\Lab;
use Illuminate\Database\Seeder;

class LabSeeder extends Seeder
{
    public function run(): void
    {
        $labs = [
            ['nama_lab' => 'Lab Rekayasa Perangkat Lunak', 'lokasi' => 'Gedung B Lantai 2', 'kapasitas' => 40, 'fasilitas' => 'PC Spek Tinggi, AC, Proyektor, Whiteboard'],
            ['nama_lab' => 'Lab Jaringan Komputer',        'lokasi' => 'Gedung B Lantai 3', 'kapasitas' => 35, 'fasilitas' => 'Router, Switch, Server Rack, AC'],
            ['nama_lab' => 'Lab Multimedia',               'lokasi' => 'Gedung A Lantai 1', 'kapasitas' => 30, 'fasilitas' => 'PC Editing, Graphic Tablet, Studio Mini'],
            ['nama_lab' => 'Lab Basis Data',               'lokasi' => 'Gedung B Lantai 1', 'kapasitas' => 32, 'fasilitas' => 'PC, Server Database, Proyektor'],
        ];

        foreach ($labs as $lab) {
            Lab::updateOrCreate(['nama_lab' => $lab['nama_lab']], $lab);
        }
    }
}
