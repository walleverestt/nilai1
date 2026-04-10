<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $scores = [];
        $studentsStart = 1; // First student id from seed
        $subjectsStart = 1; // First subject id
        $teachersStart = 1; // First teacher id

        // Generate scores using only teacher_id 1-5 (5 teachers available)
        // Subject-to-teacher mapping from SubjectTeachersSeeder
        $subjectTeachers = [1, 2, 3, 4, 5, 1]; // subjects 1-6 map to teachers 1,2,3,4,5,1
        
        for ($s = $studentsStart; $s <= 20; $s++) { // Use all 20 students
            for ($sub = $subjectsStart; $sub <= 6; $sub++) {
                $teacherId = $subjectTeachers[$sub - 1];
                $scores[] = [
                    'id_siswa' => $s,
                    'id_mapel' => $sub,
                    'id_guru' => $teacherId,
                    'nilai' => rand(60, 100),
                ];
            }
        }

        DB::table('scores')->insert($scores);
    }
}
