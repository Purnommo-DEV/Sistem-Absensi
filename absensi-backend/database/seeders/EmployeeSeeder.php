<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder {
    public function run() {
        Employee::create(['employee_id'=>'EMP001','departement_id'=>1,'name'=>'Andi','address'=>'Jakarta']);
        Employee::create(['employee_id'=>'EMP002','departement_id'=>2,'name'=>'Budi','address'=>'Bandung']);
        Employee::create(['employee_id'=>'EMP003','departement_id'=>3,'name'=>'Citra','address'=>'Surabaya']);
    }
}