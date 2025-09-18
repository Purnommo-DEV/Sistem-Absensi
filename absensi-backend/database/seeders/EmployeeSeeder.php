<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Employee;
use Faker\Factory as Faker;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $totalDepartments = Department::count();

        for ($i = 1; $i <= 50; $i++) {
            Employee::create([
                'employee_id'   => 'EMP' . str_pad($i, 3, '0', STR_PAD_LEFT), // EMP001, EMP002, dst
                'name'          => $faker->name,
                'address'         => $faker->address,
                'departement_id' => $faker->numberBetween(1, $totalDepartments),
            ]);
        }
    }
}
