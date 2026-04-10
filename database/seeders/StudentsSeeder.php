<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            ['nis' => '12345678', 'name' => 'Ahmad Rizky', 'gender' => 'L', 'grade_id' => 1, 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-01-15', 'foto' => null],
            ['nis' => '12345679', 'name' => 'Sari Nurhaliza', 'gender' => 'P', 'grade_id' => 1, 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2008-03-10', 'foto' => null],
            ['nis' => '12345680', 'name' => 'Bambang Wijaya', 'gender' => 'L', 'grade_id' => 1, 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2008-05-22', 'foto' => null],
            ['nis' => '12345681', 'name' => 'Rina Kartika', 'gender' => 'P', 'grade_id' => 1, 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2008-08-17', 'foto' => null],
            ['nis' => '23456789', 'name' => 'Citra Dewi', 'gender' => 'P', 'grade_id' => 2, 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2009-02-01', 'foto' => null],
            ['nis' => '23456790', 'name' => 'Dedi Setiawan', 'gender' => 'L', 'grade_id' => 2, 'tempat_lahir' => 'Cirebon', 'tanggal_lahir' => '2009-04-11', 'foto' => null],
            ['nis' => '23456791', 'name' => 'Elok Permata', 'gender' => 'P', 'grade_id' => 2, 'tempat_lahir' => 'Sukabumi', 'tanggal_lahir' => '2009-06-29', 'foto' => null],
            ['nis' => '23456792', 'name' => 'Fajar Nugroho', 'gender' => 'L', 'grade_id' => 2, 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2009-09-08', 'foto' => null],
            ['nis' => '34567890', 'name' => 'Gita Rahayu', 'gender' => 'P', 'grade_id' => 3, 'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2010-01-04', 'foto' => null],
            ['nis' => '34567891', 'name' => 'Hendra Kurniawan', 'gender' => 'L', 'grade_id' => 3, 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2010-02-20', 'foto' => null],
            ['nis' => '34567892', 'name' => 'Indah Lestari', 'gender' => 'P', 'grade_id' => 3, 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2010-06-12', 'foto' => null],
            ['nis' => '34567893', 'name' => 'Joko Susilo', 'gender' => 'L', 'grade_id' => 3, 'tempat_lahir' => 'Solo', 'tanggal_lahir' => '2010-09-23', 'foto' => null],
            ['nis' => '45678901', 'name' => 'Kiki Amelia', 'gender' => 'P', 'grade_id' => 4, 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2011-03-18', 'foto' => null],
            ['nis' => '45678902', 'name' => 'Luki Prayogo', 'gender' => 'L', 'grade_id' => 4, 'tempat_lahir' => 'Pekalongan', 'tanggal_lahir' => '2011-05-21', 'foto' => null],
            ['nis' => '45678903', 'name' => 'Maya Anggraini', 'gender' => 'P', 'grade_id' => 4, 'tempat_lahir' => 'Banyuwangi', 'tanggal_lahir' => '2011-08-02', 'foto' => null],
            ['nis' => '45678904', 'name' => 'Nanda Pratama', 'gender' => 'L', 'grade_id' => 4, 'tempat_lahir' => 'Madiun', 'tanggal_lahir' => '2011-11-29', 'foto' => null],
            ['nis' => '56789012', 'name' => 'Oki Ramadhan', 'gender' => 'L', 'grade_id' => 5, 'tempat_lahir' => 'Palembang', 'tanggal_lahir' => '2012-01-19', 'foto' => null],
            ['nis' => '56789013', 'name' => 'Puti Sari', 'gender' => 'P', 'grade_id' => 5, 'tempat_lahir' => 'Bangka', 'tanggal_lahir' => '2012-04-14', 'foto' => null],
            ['nis' => '56789014', 'name' => 'Qori Andini', 'gender' => 'P', 'grade_id' => 5, 'tempat_lahir' => 'Palembang', 'tanggal_lahir' => '2012-07-07', 'foto' => null],
            ['nis' => '56789015', 'name' => 'Rudi Hartono', 'gender' => 'L', 'grade_id' => 5, 'tempat_lahir' => 'Bandar Lampung', 'tanggal_lahir' => '2012-10-30', 'foto' => null],
        ];

        DB::table('students')->insert($students);
    }
}
