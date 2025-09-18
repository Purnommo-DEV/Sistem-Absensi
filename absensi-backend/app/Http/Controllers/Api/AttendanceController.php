<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\AttendanceHistory;
use Illuminate\Support\Str;
use Carbon\Carbon;
use DB;

class AttendanceController extends Controller
{
    // POST /api/attendance/clock-in
    public function clockIn(Request $r) {
        $r->validate([
            'employee_id'=>'required|exists:employee,employee_id',
            'description'=>'nullable|string'
        ]);

        $employee = Employee::where('employee_id',$r->employee_id)->firstOrFail();
        $today = Carbon::now()->toDateString();

        DB::beginTransaction();
        try {
            $attendance = Attendance::where('employee_id',$employee->employee_id)->where('date',$today)->first();

            if ($attendance && $attendance->clock_in) {
                return response()->json(['message'=>'Already clocked in today','attendance_id'=>$attendance->attendance_id], 422);
            }

            if (!$attendance) {
                $attendance = Attendance::create([
                    'employee_id'=>$employee->employee_id,
                    'attendance_id'=>Str::uuid()->toString(),
                    'date'=>$today,
                    'clock_in'=>Carbon::now(),
                ]);
            } else {
                $attendance->update(['clock_in'=>Carbon::now()]);
            }

            AttendanceHistory::create([
                'employee_id'=>$employee->employee_id,
                'attendance_id'=>$attendance->attendance_id,
                'date_attendance'=>Carbon::now(),
                'attendance_type'=>1,
                'description'=>$r->description,
            ]);

            DB::commit();
            return response()->json(['message'=>'clock in saved','attendance_id'=>$attendance->attendance_id,'clock_in'=>$attendance->clock_in],201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message'=>'error','error'=> $e->getMessage()],500);
        }
    }

    // PUT /api/attendance/clock-out/{attendance_id}
    public function clockOutByAttendanceId($attendance_id, Request $r) {
        $attendance = Attendance::where('attendance_id',$attendance_id)->first();
        if (!$attendance) return response()->json(['message'=>'attendance not found'],404);
        if ($attendance->clock_out) return response()->json(['message'=>'Already clocked out'],422);

        DB::transaction(function() use ($attendance,$r){
            $attendance->update(['clock_out'=>Carbon::now()]);
            AttendanceHistory::create([
                'employee_id'=>$attendance->employee_id,
                'attendance_id'=>$attendance->attendance_id,
                'date_attendance'=>Carbon::now(),
                'attendance_type'=>2,
                'description'=>$r->description ?? null,
            ]);
        });

        return response()->json(['message'=>'clock out saved','clock_out'=>$attendance->clock_out]);
    }

    // PUT /api/attendance/clock-out (body: employee_id) - convenience
    public function clockOutByEmployee(Request $r) {
        $r->validate([
            'employee_id'=>'required|exists:employee,employee_id',
            'description'=>'nullable|string'
        ]);
        
        $employee_id = $r->employee_id;
        $today = Carbon::now()->toDateString();

        $attendance = Attendance::where('employee_id',$employee_id)->where('date',$today)->first();
        if (!$attendance) return response()->json(['message'=>"Today's attendance not found for employee"],404);
        if ($attendance->clock_out) return response()->json(['message'=>'Already clocked out'],422);

        DB::transaction(function() use ($attendance,$r){
            $attendance->update(['clock_out'=>Carbon::now()]);
            AttendanceHistory::create([
                'employee_id'=>$attendance->employee_id,
                'attendance_id'=>$attendance->attendance_id,
                'date_attendance'=>Carbon::now(),
                'attendance_type'=>2,
                'description'=>$r->description ?? null,
            ]);
        });

        return response()->json(['message'=>'clock out saved','clock_out'=>$attendance->clock_out]);
    }

    // GET /api/attendance/today/{employee_id} - return today's attendance (if any)
    public function todayAttendance($employee_id) {
        $today = Carbon::now()->toDateString();
        $attendance = Attendance::where('employee_id',$employee_id)->where('date',$today)->first();
        if (!$attendance) return response()->json(null,204);
        return response()->json($attendance);
    }
}
