<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['departement_name' => 'Human Resource', 'max_clock_in_time' => '08:30:00', 'max_clock_out_time' => '17:00:00'],
            ['departement_name' => 'Finance',        'max_clock_in_time' => '08:30:00', 'max_clock_out_time' => '17:00:00'],
            ['departement_name' => 'IT Support',     'max_clock_in_time' => '09:00:00', 'max_clock_out_time' => '18:00:00'],
            ['departement_name' => 'Marketing',      'max_clock_in_time' => '08:00:00', 'max_clock_out_time' => '16:30:00'],
            ['departement_name' => 'Sales',          'max_clock_in_time' => '08:00:00', 'max_clock_out_time' => '17:30:00'],
            ['departement_name' => 'Production',     'max_clock_in_time' => '07:30:00', 'max_clock_out_time' => '16:00:00'],
            ['departement_name' => 'Research & Dev', 'max_clock_in_time' => '09:00:00', 'max_clock_out_time' => '18:00:00'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}
