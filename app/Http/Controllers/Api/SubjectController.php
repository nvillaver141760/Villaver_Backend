<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Program;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * GET /api/subjects
     * List all subjects with optional filters
     */
    public function index(Request $request)
    {
        $query = Subject::with('program:id,code,name');

        // Filter by semester
        if ($request->filled('semester') && $request->semester !== '0') {
            $semesterMap = ['1' => '1st Semester', '2' => '2nd Semester', '3' => 'Summer'];
            $semester = $semesterMap[$request->semester] ?? $request->semester;
            $query->where('semester', $semester);
        }

        // Filter by program
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        // Filter by program code
        if ($request->filled('program_code')) {
            $query->whereHas('program', function ($q) use ($request) {
                $q->where('code', $request->program_code);
            });
        }

        // Filter by term
        if ($request->filled('term') && $request->term !== 'All Terms') {
            $query->where('term', $request->term);
        }

        // Filter by units
        if ($request->filled('units') && $request->units !== '0') {
            $query->where('units', $request->units);
        }

        // Filter has prerequisites
        if ($request->filled('has_prereqs')) {
            if ($request->has_prereqs === 'true') {
                $query->whereNotNull('prerequisites')
                      ->where('prerequisites', '!=', '[]')
                      ->where('prerequisites', '!=', 'null');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('prerequisites')
                      ->orWhere('prerequisites', '[]');
                });
            }
        }

        // Search by code or title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $subjects = $query->orderBy('code')->get();

        // Enrich with prerequisite details
        $subjects = $subjects->map(function ($subject) {
            $subject->prerequisite_details = $subject->prerequisiteDetails;
            return $subject;
        });

        return response()->json([
            'success' => true,
            'data'    => $subjects,
            'total'   => $subjects->count(),
        ]);
    }

    /**
     * POST /api/subjects
     * Create a new subject
     */
    public function store(Request $request)
    {
        $request->validate([
            'code'          => 'required|string|unique:subjects,code|max:20',
            'title'         => 'required|string|max:255',
            'units'         => 'required|integer|min:1|max:10',
            'semester'      => 'required|in:1st Semester,2nd Semester,Summer',
            'term'          => 'nullable|in:Per Semester,Per Term,Both',
            'program_id'    => 'required|exists:programs,id',
            'prerequisites' => 'nullable|array',
            'prerequisites.*' => 'exists:subjects,id',
            'description'   => 'nullable|string',
        ]);

        $subject = Subject::create([
            'code'          => strtoupper($request->code),
            'title'         => $request->title,
            'units'         => $request->units,
            'semester'      => $request->semester,
            'term'          => $request->term ?? 'Per Semester',
            'program_id'    => $request->program_id,
            'prerequisites' => $request->prerequisites ?? [],
            'description'   => $request->description ?? '',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subject created successfully.',
            'data'    => $subject->load('program:id,code,name'),
        ], 201);
    }

    /**
     * GET /api/subjects/{id}
     * Get single subject with prerequisites
     */
    public function show($id)
    {
        $subject = Subject::with('program')->find($id);

        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found.',
            ], 404);
        }

        $subject->prerequisite_details = $subject->prerequisiteDetails;

        return response()->json([
            'success' => true,
            'data'    => $subject,
        ]);
    }

    /**
     * PUT /api/subjects/{id}
     * Update a subject
     */
    public function update(Request $request, $id)
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found.',
            ], 404);
        }

        $request->validate([
            'code'          => 'sometimes|string|unique:subjects,code,' . $id . '|max:20',
            'title'         => 'sometimes|string|max:255',
            'units'         => 'sometimes|integer|min:1|max:10',
            'semester'      => 'sometimes|in:1st Semester,2nd Semester,Summer',
            'term'          => 'nullable|in:Per Semester,Per Term,Both',
            'program_id'    => 'sometimes|exists:programs,id',
            'prerequisites' => 'nullable|array',
            'prerequisites.*' => 'exists:subjects,id',
            'description'   => 'nullable|string',
        ]);

        if ($request->filled('code')) {
            $request->merge(['code' => strtoupper($request->code)]);
        }

        $subject->update($request->only([
            'code', 'title', 'units', 'semester', 'term',
            'program_id', 'prerequisites', 'description'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Subject updated successfully.',
            'data'    => $subject->fresh()->load('program:id,code,name'),
        ]);
    }

    /**
     * DELETE /api/subjects/{id}
     * Delete a subject
     */
    public function destroy($id)
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found.',
            ], 404);
        }

        // Check if this subject is a prerequisite for others
        $dependents = Subject::whereJsonContains('prerequisites', (int)$id)->get();
        if ($dependents->count() > 0) {
            $codes = $dependents->pluck('code')->join(', ');
            return response()->json([
                'success' => false,
                'message' => "Cannot delete: subject is a prerequisite for {$codes}.",
            ], 409);
        }

        $subject->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subject deleted successfully.',
        ]);
    }
}
