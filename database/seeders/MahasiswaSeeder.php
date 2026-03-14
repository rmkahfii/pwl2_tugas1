<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      DB::table('mahasiswa')->insert([
    [
        'npm' => '210001',
        'nidn' => 'D001',
        'nama' => 'Ahmad'
    ],
    [
        'npm' => '210002',
        'nidn' => 'D002',
        'nama' => 'Budi'
    ]
]);
    }
}
