<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal')->insert([
    [
        'kode_matakuliah' => 'MK001',
        'nidn' => 'D001',
        'kelas' => 'A',
        'hari' => 'Senin',
        'jam' => '2026-03-14 08:00:00'
    ]
]);
    }
}
