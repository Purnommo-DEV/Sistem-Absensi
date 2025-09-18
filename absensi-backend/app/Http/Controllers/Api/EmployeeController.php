<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $recordsTotal = Employee::count();

        $query = Employee::with('departement');
        
        // Pencarian
        $searchValue = $request->input('search.value');
        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('employee_id', 'like', "%{$searchValue}%")
                  ->orWhere('name', 'like', "%{$searchValue}%")
                  ->orWhereHas('departement', function ($q) use ($searchValue) {
                      $q->where('departement_name', 'like', "%{$searchValue}%");
                  });
            });
        }

        $recordsFiltered = $query->count();

        // Urutan
        if ($request->has('order')) {
            $columnIndex = $request->order[0]['column'];
            $column = $request->columns[$columnIndex]['data'];
            $direction = $request->order[0]['dir'];
            
            if ($column === 'departement.departement_name') {
                $query->join('departement', 'employee.departement_id', '=', 'departement.id')
                      ->orderBy('departement.departement_name', $direction);
            } else {
                $query->orderBy($column, $direction);
            }
        }

        $start = $request->input('start', 0);
        $length = $request->input('length', 50);
        $data = $query->skip($start)->take($length)->get();

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');

        $employees = Employee::where('employee_id', 'like', "%{$query}%")
            ->orWhere('name', 'like', "%{$query}%")
            ->with('departement')
            ->limit(10)
            ->get();

        return response()->json([
            'data' => $employees
        ]);
    }
    
    public function store(Request $request): JsonResponse
    {
        // Validasi input
        $validated = $request->validate([
            'employee_id' => 'required|unique:employee,employee_id',
            'name' => 'required|string|max:255',
            'departement_id' => 'nullable|exists:department,id',
            'address' => 'nullable|string',
        ]);

        // Buat karyawan baru
        $employee = Employee::create([
            'employee_id' => $validated['employee_id'],
            'name' => $validated['name'],
            'departement_id' => $validated['departement_id'],
            'address' => $validated['address'],
        ]);

        // Kembalikan respons JSON
        return response()->json([
            'message' => 'Employee created successfully',
            'data' => $employee,
        ], 201);
    }

    /**
     * Display the specified employee.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id)
    {
        // Ambil data karyawan dengan relasi departemen
        $employee = Employee::with('departement')->findOrFail($id);

        return response()->json([
            'data' => $employee,
        ]);
    }

    /**
     * Update the specified employee in the database.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        // Ambil data karyawan
        $employee = Employee::findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'departement_id' => 'nullable|exists:department,id',
            'address' => 'nullable|string',
        ]);

        // Perbarui data karyawan
        $employee->update([
            'name' => $validated['name'],
            'departement_id' => $validated['departement_id'],
            'address' => $validated['address'],
        ]);

        // Kembalikan respons JSON
        return response()->json([
            'message' => 'Employee updated successfully',
            'data' => $employee,
        ]);
    }

    /**
     * Remove the specified employee from the database.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        // Hapus karyawan berdasarkan ID
        Employee::destroy($id);

        return response()->json([
            'message' => 'Employee deleted successfully',
        ], 200);
    }
}
