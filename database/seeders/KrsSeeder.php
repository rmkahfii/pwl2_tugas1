<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('krs')->insert([
    [
        'npm' => '210001',
        'kode_matakuliah' => 'MK001'
    ],
    [
        'npm' => '210002',
        'kode_matakuliah' => 'MK002'
    ]
]);
    }
}
