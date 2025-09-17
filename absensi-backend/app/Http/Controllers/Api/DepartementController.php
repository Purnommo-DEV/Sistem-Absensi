<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use Illuminate\Http\JsonResponse;

class DepartementController extends Controller
{
    /**
     * Display a listing of all departments.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Department::query();

        // Handle search
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('departement_name', 'like', "%{$search}%");
        }

        // Handle sorting
        if ($request->has('order')) {
            $column = $request->columns[$request->order[0]['column']]['data'];
            $direction = $request->order[0]['dir'];
            $query->orderBy($column, $direction);
        }

        // Paginate results
        $data = $query->paginate($request->input('length', 50));

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $data->total(),
            'recordsFiltered' => $data->total(),
            'data' => $data->items(),
        ]);
    }

    /**
     * Store a new department in the database.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validate input
        $validated = $request->validate([
            'departement_name' => 'required|string|max:255',
            'max_clock_in_time' => 'nullable|date_format:H:i:s',
            'max_clock_out_time' => 'nullable|date_format:H:i:s',
        ]);

        // Create new department
        $department = Department::create([
            'departement_name' => $validated['departement_name'],
            'max_clock_in_time' => $validated['max_clock_in_time'],
            'max_clock_out_time' => $validated['max_clock_out_time'],
        ]);

        // Return success response
        return response()->json([
            'message' => 'Department created successfully',
            'data' => $department,
        ], 201);
    }

    /**
     * Display the specified department.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        // Fetch department
        $department = Department::findOrFail($id);

        return response()->json([
            'data' => $department,
        ]);
    }

    /**
     * Update the specified department in the database.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        // Fetch department
        $department = Department::findOrFail($id);

        // Validate input
        $validated = $request->validate([
            'departement_name' => 'required|string|max:255',
            'max_clock_in_time' => 'nullable|date_format:H:i:s',
            'max_clock_out_time' => 'nullable|date_format:H:i:s',
        ]);

        // Update department
        $department->update([
            'departement_name' => $validated['departement_name'],
            'max_clock_in_time' => $validated['max_clock_in_time'],
            'max_clock_out_time' => $validated['max_clock_out_time'],
        ]);

        // Return success response
        return response()->json([
            'message' => 'Department updated successfully',
            'data' => $department,
        ]);
    }

    /**
     * Remove the specified department from the database.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        // Delete department
        Department::destroy($id);

        // Return success response
        return response()->json([
            'message' => 'Department deleted successfully',
        ], 200);
    }
}
