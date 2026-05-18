<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'name' => 'Rut Naomi',
                'student_id_number' => 'F55123057',
                'email' => 'rutnaomi@example.com',
                'phone_number' => '085348203913',
                'birth_date' => '2004-12-22',
                'gender' => 'Female',
                'status' => 'Active',
                'major_id' => 1, // Anggap S1 Teknik Informatika id-nya 1
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Budi Santoso',
                'student_id_number' => 'F55123058',
                'email' => 'budisantoso@example.com',
                'phone_number' => '081234567890',
                'birth_date' => '2003-05-15',
                'gender' => 'Male',
                'status' => 'Active',
                'major_id' => 2, // Anggap S1 Sistem Informasi id-nya 2
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}