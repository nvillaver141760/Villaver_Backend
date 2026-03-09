<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Subject;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard
     * Return all stats for the dashboard
     */
    public function index()
    {
        $programs = Program::all();
        $subjects = Subject::all();

        // ── Summary Stats ──────────────────────────────────────────────────────
        $totalPrograms     = $programs->count();
        $totalSubjects     = $subjects->count();
        $activePrograms    = $programs->where('status', 'active')->count();
        $inactivePrograms  = $programs->where('status', 'inactive')->count();
        $withPrerequisites = $subjects->filter(fn($s) =>
            !empty($s->prerequisites) && $s->prerequisites !== []
        )->count();
        $standalone = $totalSubjects - $withPrerequisites;

        // ── Subjects by Semester ───────────────────────────────────────────────
        $subjectsBySemester = [
            ['semester' => '1st Sem', 'count' => $subjects->where('semester', '1st Semester')->count()],
            ['semester' => '2nd Sem', 'count' => $subjects->where('semester', '2nd Semester')->count()],
            ['semester' => 'Summer',  'count' => $subjects->where('semester', 'Summer')->count()],
        ];

        // ── Term Distribution ──────────────────────────────────────────────────
        $termDistribution = [
            'Both'        => $subjects->where('term', 'Both')->count(),
            'PerSemester' => $subjects->where('term', 'Per Semester')->count(),
            'PerTerm'     => $subjects->where('term', 'Per Term')->count(),
        ];

        // ── Programs by Type ───────────────────────────────────────────────────
        $programsByType = $programs->groupBy('type')->map(fn($g, $type) => [
            'type'  => $type,
            'count' => $g->count(),
        ])->values();

        // ── Program Status Summary ─────────────────────────────────────────────
        $programStatusSummary = $programs->groupBy('status')->map(fn($g, $status) => [
            'status'     => $status,
            'count'      => $g->count(),
            'percentage' => $totalPrograms > 0
                ? round(($g->count() / $totalPrograms) * 100)
                : 0,
        ])->values();

        // ── Recently Added Programs ────────────────────────────────────────────
        $recentPrograms = Program::orderBy('created_at', 'desc')
            ->limit(5)
            ->get(['id', 'code', 'name', 'status', 'created_at']);

        return response()->json([
            'success'       => true,
            'academic_year' => '2024-2025',
            'data'          => [
                'stats' => [
                    'total_programs'     => $totalPrograms,
                    'total_subjects'     => $totalSubjects,
                    'active_programs'    => $activePrograms,
                    'inactive_programs'  => $inactivePrograms,
                    'with_prerequisites' => $withPrerequisites,
                    'standalone'         => $standalone,
                ],
                'charts' => [
                    'subjects_by_semester' => $subjectsBySemester,
                    'term_distribution'    => $termDistribution,
                    'programs_by_type'     => $programsByType,
                ],
                'program_status_summary'   => $programStatusSummary,
                'recently_added_programs'  => $recentPrograms,
            ],
        ]);
    }
}
