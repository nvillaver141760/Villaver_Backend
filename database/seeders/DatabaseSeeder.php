<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ─────────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@acadportal.edu'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('admin123'),
            ]
        );

        // ── Programs ───────────────────────────────────────────────────────────
        $programs = [
            ['code' => 'BSIT',  'name' => 'Bachelor of Science in Information Technology',  'type' => "Bachelor's", 'duration' => 4, 'total_units' => 148, 'status' => 'active',       'description' => 'A program designed to equip students with the knowledge and skills in software development, networking, and IT infrastructure.'],
            ['code' => 'BSCS',  'name' => 'Bachelor of Science in Computer Science',        'type' => "Bachelor's", 'duration' => 4, 'total_units' => 152, 'status' => 'active',       'description' => 'Focuses on computing theory, algorithm design, artificial intelligence, and advanced software engineering.'],
            ['code' => 'BSIS',  'name' => 'Bachelor of Science in Information Systems',     'type' => "Bachelor's", 'duration' => 4, 'total_units' => 145, 'status' => 'active',       'description' => 'Bridges business and technology, focusing on information systems analysis, design, and management.'],
            ['code' => 'DIT',   'name' => 'Diploma in Information Technology',              'type' => 'Diploma',    'duration' => 2, 'total_units' => 72,  'status' => 'active',       'description' => 'A condensed program providing foundational IT competencies for technical support and basic development.'],
            ['code' => 'BSECE', 'name' => 'Bachelor of Science in Electronics Engineering', 'type' => "Bachelor's", 'duration' => 5, 'total_units' => 176, 'status' => 'under-review', 'description' => 'Covers analog and digital electronics, communications, and embedded systems.'],
            ['code' => 'BSDA',  'name' => 'Bachelor of Science in Data Analytics',          'type' => "Bachelor's", 'duration' => 4, 'total_units' => 140, 'status' => 'phased-out',   'description' => 'Focuses on data mining, machine learning, statistical analysis, and business intelligence.'],
        ];

        foreach ($programs as $data) {
            Program::firstOrCreate(['code' => $data['code']], $data);
        }

        // ── Subjects ───────────────────────────────────────────────────────────
        $bsit = Program::where('code', 'BSIT')->first();
        $bscs = Program::where('code', 'BSCS')->first();
        $bsis = Program::where('code', 'BSIS')->first();
        $dit  = Program::where('code', 'DIT')->first();

        $subjectsData = [
            // BSIT
            ['code' => 'IT101', 'title' => 'Introduction to Computing',      'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT102', 'title' => 'Computer Programming 1',         'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT103', 'title' => 'Web Development Fundamentals',   'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT201', 'title' => 'Data Structures and Algorithms', 'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT202', 'title' => 'Database Management Systems',    'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT203', 'title' => 'Object-Oriented Programming',    'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT204', 'title' => 'Computer Networks',              'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT301', 'title' => 'System Analysis and Design',     'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT302', 'title' => 'Advanced Web Development',       'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT303', 'title' => 'Mobile Application Development', 'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT401', 'title' => 'Software Engineering',           'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT402', 'title' => 'Capstone Project 1',             'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            ['code' => 'IT403', 'title' => 'Capstone Project 2',             'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bsit->id, 'prerequisites' => []],
            // BSCS
            ['code' => 'CS101', 'title' => 'Fundamentals of Programming',    'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bscs->id, 'prerequisites' => []],
            ['code' => 'CS102', 'title' => 'Discrete Mathematics',           'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bscs->id, 'prerequisites' => []],
            ['code' => 'CS201', 'title' => 'Data Structures',                'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bscs->id, 'prerequisites' => []],
            ['code' => 'CS202', 'title' => 'Algorithm Design',               'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bscs->id, 'prerequisites' => []],
            ['code' => 'CS301', 'title' => 'Operating Systems',              'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bscs->id, 'prerequisites' => []],
            ['code' => 'CS302', 'title' => 'Artificial Intelligence',        'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bscs->id, 'prerequisites' => []],
            ['code' => 'CS401', 'title' => 'Machine Learning',               'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bscs->id, 'prerequisites' => []],
            // BSIS
            ['code' => 'IS101', 'title' => 'Information Systems Fundamentals', 'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsis->id, 'prerequisites' => []],
            ['code' => 'IS201', 'title' => 'Systems Analysis',               'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsis->id, 'prerequisites' => []],
            ['code' => 'IS202', 'title' => 'Enterprise Architecture',        'units' => 3, 'semester' => '2nd Semester', 'term' => 'Per Semester', 'program_id' => $bsis->id, 'prerequisites' => []],
            ['code' => 'IS301', 'title' => 'IT Project Management',          'units' => 3, 'semester' => '1st Semester', 'term' => 'Per Semester', 'program_id' => $bsis->id, 'prerequisites' => []],
            // DIT
            ['code' => 'DT101', 'title' => 'IT Essentials',                  'units' => 3, 'semester' => '1st Semester', 'term' => 'Both', 'program_id' => $dit->id, 'prerequisites' => []],
            ['code' => 'DT102', 'title' => 'Networking Fundamentals',        'units' => 3, 'semester' => '2nd Semester', 'term' => 'Both', 'program_id' => $dit->id, 'prerequisites' => []],
        ];

        foreach ($subjectsData as $data) {
            Subject::firstOrCreate(['code' => $data['code']], $data);
        }

        // Now set prerequisites using actual IDs
        $it103 = Subject::where('code', 'IT103')->first();
        $it102 = Subject::where('code', 'IT102')->first();
        $it201 = Subject::where('code', 'IT201')->first();
        $it202 = Subject::where('code', 'IT202')->first();
        $it203 = Subject::where('code', 'IT203')->first();
        $it301 = Subject::where('code', 'IT301')->first();
        $it302 = Subject::where('code', 'IT302')->first();
        $it303 = Subject::where('code', 'IT303')->first();
        $it401 = Subject::where('code', 'IT401')->first();
        $it402 = Subject::where('code', 'IT402')->first();
        $it403 = Subject::where('code', 'IT403')->first();
        $cs201 = Subject::where('code', 'CS201')->first();
        $cs202 = Subject::where('code', 'CS202')->first();
        $cs301 = Subject::where('code', 'CS301')->first();
        $cs302 = Subject::where('code', 'CS302')->first();
        $cs401 = Subject::where('code', 'CS401')->first();
        $is201 = Subject::where('code', 'IS201')->first();
        $is202 = Subject::where('code', 'IS202')->first();
        $dt102 = Subject::where('code', 'DT102')->first();
        $dt101 = Subject::where('code', 'DT101')->first();

        $it103->update(['prerequisites' => [$it102->id]]);
        $it201->update(['prerequisites' => [$it102->id]]);
        $it202->update(['prerequisites' => [$it102->id]]);
        $it203->update(['prerequisites' => [$it102->id]]);
        $it301->update(['prerequisites' => [$it201->id, $it202->id]]);
        $it302->update(['prerequisites' => [$it103->id, $it203->id]]);
        $it303->update(['prerequisites' => [$it203->id]]);
        $it401->update(['prerequisites' => [$it301->id]]);
        $it402->update(['prerequisites' => [$it301->id, $it302->id]]);
        $it403->update(['prerequisites' => [$it402->id]]);
        $cs201->update(['prerequisites' => [$cs201->id]]);
        $cs202->update(['prerequisites' => [$cs201->id]]);
        $cs301->update(['prerequisites' => [$cs201->id]]);
        $cs302->update(['prerequisites' => [$cs202->id]]);
        $cs401->update(['prerequisites' => [$cs302->id]]);
        $is201->update(['prerequisites' => [$is201->id]]);
        $is202->update(['prerequisites' => [$is201->id]]);
        $dt102->update(['prerequisites' => [$dt101->id]]);
    }
}
