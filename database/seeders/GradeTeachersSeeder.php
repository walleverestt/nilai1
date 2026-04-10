<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeTeachersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assignments = [
            ['grade_id' => 1, 'teacher_id' => 1], // 10A: Budi
            ['grade_id' => 1, 'teacher_id' => 2], // 10A: Siti
            ['grade_id' => 2, 'teacher_id' => 2], // 10B: Siti
            ['grade_id' => 2, 'teacher_id' => 3], // 10B: Ahmad
            ['grade_id' => 3, 'teacher_id' => 3], // 10C: Ahmad
            ['grade_id' => 3, 'teacher_id' => 4], // 10C: Dewi
            ['grade_id' => 4, 'teacher_id' => 4], // 10D: Dewi
            ['grade_id' => 4, 'teacher_id' => 5], // 10D: Eko
            ['grade_id' => 5, 'teacher_id' => 5], // 10E: Eko
            ['grade_id' => 5, 'teacher_id' => 1], // 10E: Budi
        ];

        DB::table('grade_teachers')->insert($assignments);
    }
}
