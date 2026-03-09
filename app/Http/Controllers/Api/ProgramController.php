<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * GET /api/programs
     * List all programs with optional filters
     */
    public function index(Request $request)
    {
        $query = Program::query();

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->filled('type') && $request->type !== 'All Types') {
            $query->where('type', $request->type);
        }

        // Search by code or name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $programs = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success'  => true,
            'data'     => $programs,
            'total'    => $programs->count(),
        ]);
    }

    /**
     * POST /api/programs
     * Create a new program
     */
    public function store(Request $request)
    {
        $request->validate([
            'code'        => 'required|string|unique:programs,code|max:20',
            'name'        => 'required|string|max:255',
            'type'        => 'required|string|max:50',
            'duration'    => 'required|max:20',
            'total_units' => 'nullable|integer|min:0',
            'status'      => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $program = Program::create([
            'code'        => strtoupper($request->code),
            'name'        => $request->name,
            'type'        => $request->type,
            'duration'    => $request->duration,
            'total_units' => $request->total_units ?? 0,
            'status'      => $request->status ?? 'active',
            'description' => $request->description ?? '',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Program created successfully.',
            'data'    => $program,
        ], 201);
    }

    /**
     * GET /api/programs/{id}
     * Get single program with its subjects
     */
    public function show($id)
    {
        $program = Program::with('subjects')->find($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Program not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $program,
        ]);
    }

    /**
     * PUT /api/programs/{id}
     * Update a program
     */
    public function update(Request $request, $id)
    {
        $program = Program::find($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Program not found.',
            ], 404);
        }

        $request->validate([
            'code'        => 'sometimes|string|unique:programs,code,' . $id . '|max:20',
            'name'        => 'sometimes|string|max:255',
            'type'        => 'sometimes|string|max:50',
            'duration'    => 'sometimes|max:20',
            'total_units' => 'sometimes|integer|min:0',
            'status'      => 'sometimes|string',
            'description' => 'nullable|string',
        ]);

        if ($request->filled('code')) {
            $request->merge(['code' => strtoupper($request->code)]);
        }

        $program->update($request->only([
            'code', 'name', 'type', 'duration', 'total_units', 'status', 'description'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Program updated successfully.',
            'data'    => $program->fresh(),
        ]);
    }

    /**
     * DELETE /api/programs/{id}
     * Delete a program
     */
    public function destroy($id)
    {
        $program = Program::find($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Program not found.',
            ], 404);
        }

        // Check if program has subjects
        if ($program->subjects()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete program with existing subjects. Remove subjects first.',
            ], 409);
        }

        $program->delete();

        return response()->json([
            'success' => true,
            'message' => 'Program deleted successfully.',
        ]);
    }
}
