<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['nama_mapel' => 'Matematika', 'sks' => 4],
            ['nama_mapel' => 'Bahasa Indonesia', 'sks' => 4],
            ['nama_mapel' => 'Bahasa Inggris', 'sks' => 4],
            ['nama_mapel' => 'IPA', 'sks' => 3],
            ['nama_mapel' => 'IPS', 'sks' => 3],
            ['nama_mapel' => 'Penjasorkes', 'sks' => 2],
        ];

        DB::table('subjects')->insert($subjects);
    }
}
