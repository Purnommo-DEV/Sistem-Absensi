<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Departement;
use App\Models\Attendance;
use App\Models\AttendanceHistory;

class Employee extends Model
{
    use HasFactory;
    protected $table = 'employee';
    protected $fillable = ['employee_id','departement_id','name','address'];

    public function departement() {
        return $this->belongsTo(Department::class, 'departement_id');
    }

    public function attendances() {
        return $this->hasMany(Attendance::class, 'employee_id','employee_id');
    }

    public function histories() {
        return $this->hasMany(AttendanceHistory::class, 'employee_id','employee_id');
    }
}
