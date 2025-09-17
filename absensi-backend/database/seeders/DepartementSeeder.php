<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartementSeeder extends Seeder {
    public function run() {
        Department::create(['departement_name'=>'IT','max_clock_in_time'=>'08:30:00','max_clock_out_time'=>'17:00:00']);
        Department::create(['departement_name'=>'HR','max_clock_in_time'=>'09:00:00','max_clock_out_time'=>'17:00:00']);
        Department::create(['departement_name'=>'Sales','max_clock_in_time'=>'08:00:00','max_clock_out_time'=>'16:30:00']);
    }
}
