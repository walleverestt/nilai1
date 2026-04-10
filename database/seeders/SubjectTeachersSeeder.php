<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectTeachersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assignments = [
            ['subject_id' => 1, 'teacher_id' => 1], // Matematika: Budi
            ['subject_id' => 2, 'teacher_id' => 2], // Bahasa Indonesia: Siti
            ['subject_id' => 3, 'teacher_id' => 3], // Bahasa Inggris: Ahmad
            ['subject_id' => 4, 'teacher_id' => 4], // IPA: Dewi
            ['subject_id' => 5, 'teacher_id' => 5], // IPS: Eko
            ['subject_id' => 6, 'teacher_id' => 1], // Penjas: Budi
        ];

        DB::table('subject_teachers')->insert($assignments);
    }
}
