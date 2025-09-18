<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Carbon\Carbon;

class LogController extends Controller
{
    public function index(Request $request) 
    {
        $start_date = $request->query('start_date');
        $end_date = $request->query('end_date');
        $department_id = $request->query('department_id');

        // Validasi input
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'department_id' => 'nullable|exists:department,id',
        ]);

        // Query dasar untuk data absensi
        $query = Attendance::query()
            ->join('employee', 'attendance.employee_id', '=', 'employee.employee_id')
            ->join('department', 'employee.departement_id', '=', 'department.id')
            ->leftJoin('attendance_history as in_history', function ($join) {
                $join->on('attendance.attendance_id', '=', 'in_history.attendance_id')
                     ->where('in_history.attendance_type', '=', 1);
            })
            ->leftJoin('attendance_history as out_history', function ($join) {
                $join->on('attendance.attendance_id', '=', 'out_history.attendance_id')
                     ->where('out_history.attendance_type', '=', 2);
            })
            ->select(
                'attendance.date',
                'employee.name as employee_name',
                'department.departement_name as department',
                'attendance.clock_in',
                'attendance.clock_out',
                'department.max_clock_in_time',
                'department.max_clock_out_time',
                'in_history.description as in_description',
                'out_history.description as out_description'
            );

        // Filter berdasarkan tanggal
        if ($start_date) {
            $query->where('attendance.date', '>=', $start_date);
        }
        if ($end_date) {
            $query->where('attendance.date', '<=', $end_date);
        }

        // Filter berdasarkan departemen
        if ($department_id) {
            $query->where('employee.departement_id', '=', $department_id);
        }

        $data = $query->get()->map(function ($item) {
            // Hitung status Clock In
            $clockInStatus = $item->clock_in && $item->max_clock_in_time
                ? (Carbon::parse($item->clock_in)->lte(Carbon::parse($item->date . ' ' . $item->max_clock_in_time))
                    ? 'Tepat'
                    : 'Terlambat')
                : '-';

            // Hitung status Clock Out
            $clockOutStatus = $item->clock_out && $item->max_clock_out_time
                ? (Carbon::parse($item->clock_out)->gte(Carbon::parse($item->date . ' ' . $item->max_clock_out_time))
                    ? 'Tepat'
                    : 'Pulang Cepat')
                : '-';

            return [
                'date' => $item->date, // Perbaikan dari 'lte' menjadi 'date'
                'employee_name' => $item->employee_name,
                'department' => $item->department,
                'clock_in' => $item->clock_in ? Carbon::parse($item->clock_in)->format('H:i:s') : '-',
                'in_status' => $clockInStatus,
                'in_description' => $item->in_description ?? '-',
                'clock_out' => $item->clock_out ? Carbon::parse($item->clock_out)->format('H:i:s') : '-',
                'out_status' => $clockOutStatus,
                'out_description' => $item->out_description ?? '-',
            ];
        });

        return response()->json(['data' => $data], 200);
    }

public function getLogs(Request $request)
{
    $date = $request->query('date', now()->format('Y-m-d'));

    $logs = Attendance::whereDate('date', $date)
        ->with(['employee' => function ($query) {
            $query->select('id', 'name', 'departement_id')
                  ->with(['departement' => function ($q) {
                      $q->select('id', 'departement_name');
                  }]);
        }])
        ->get()
        ->map(function ($log) {
            // Jika date, clock_in, clock_out adalah string, gunakan as-is atau parse ke Carbon jika perlu format ulang
            $date = is_string($log->date) ? $log->date : $log->date->format('Y-m-d');
            $clockIn = $log->clock_in ? (is_string($log->clock_in) ? $log->clock_in : $log->clock_in->format('H:i:s')) : null;
            $clockOut = $log->clock_out ? (is_string($log->clock_out) ? $log->clock_out : $log->clock_out->format('H:i:s')) : null;

            // Hitung status berdasarkan waktu (sesuaikan dengan aturan bisnis)
            $inStatus = $clockIn && \Carbon\Carbon::parse($clockIn)->lte(\Carbon\Carbon::today()->setTime(9, 0)) ? 'Tepat' : 'Terlambat';
            $outStatus = $clockOut && \Carbon\Carbon::parse($clockOut)->gte(\Carbon\Carbon::today()->setTime(17, 0)) ? 'Tepat' : 'Cepat';

            return [
                'date' => $date,
                'employee_name' => $log->employee->name ?? '-',
                'department' => $log->employee->departement->departement_name ?? '-',
                'clock_in' => $clockIn,
                'in_description' => $log->in_description ?? '-',
                'in_status' => $inStatus,
                'clock_out' => $clockOut,
                'out_description' => $log->out_description ?? '-',
                'out_status' => $outStatus
            ];
        });

    return response()->json(['data' => $logs]);
}
}
