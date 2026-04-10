<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TeachersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            [
                'nip' => '196912121994031001',
                'nama' => 'Budi Santoso',
                'jk' => 'L',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1970-12-12',
                'telepon' => '081234567890',
                'foto' => null,
            ],
            [
                'nip' => '197105151998022001',
                'nama' => 'Siti Aminah',
                'jk' => 'P',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1975-05-15',
                'telepon' => '081234567891',
                'foto' => null,
            ],
            [
                'nip' => '198001011999032002',
                'nama' => 'Ahmad Fauzi',
                'jk' => 'L',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1982-01-01',
                'telepon' => '081234567892',
                'foto' => null,
            ],
            [
                'nip' => '198308101994012003',
                'nama' => 'Dewi Sartika',
                'jk' => 'P',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1985-08-10',
                'telepon' => '081234567893',
                'foto' => null,
            ],
            [
                'nip' => '199002051998043004',
                'nama' => 'Eko Prasetyo',
                'jk' => 'L',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '1991-02-05',
                'telepon' => '081234567894',
                'foto' => null,
            ],
        ];

        DB::table('teachers')->insert($teachers);
    }
}
