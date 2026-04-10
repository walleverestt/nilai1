<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grades = [
            ['name' => '10A', 'capacity' => 35, 'term' => 1],
            ['name' => '10B', 'capacity' => 32, 'term' => 1],
            ['name' => '10C', 'capacity' => 34, 'term' => 1],
            ['name' => '10D', 'capacity' => 33, 'term' => 1],
            ['name' => '10E', 'capacity' => 30, 'term' => 1],
        ];

        DB::table('grades')->insert($grades);
    }
}
