<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;
use App\Models\AttendanceHistory;

class Attendance extends Model
{
    use HasFactory;
    protected $table = 'attendance';
    protected $fillable = ['employee_id','attendance_id','date','clock_in','clock_out'];

    public function employee() {
        return $this->belongsTo(Employee::class, 'employee_id','employee_id');
    }

    public function histories() {
        return $this->hasMany(AttendanceHistory::class, 'attendance_id','attendance_id');
    }
}
